<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PaymentController extends Controller
{
    /**
     * Display a listing of payments with statistics.
     */
    public function index(Request $request)
    {
        $query = Payment::with(['customer', 'provider', 'booking.serviceRequest']);
        
        // Status filter
        if ($request->has('status') && $request->status != 'all' && $request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Payment method filter
        if ($request->has('method') && $request->method != 'all' && $request->filled('method')) {
            $query->where('payment_method', $request->method);
        }
        
        // Date range filter
        if ($request->has('from_date') && $request->from_date) {
            $query->whereDate('payment_date', '>=', $request->from_date);
        }
        if ($request->has('to_date') && $request->to_date) {
            $query->whereDate('payment_date', '<=', $request->to_date);
        }
        
        // Amount range filter (INR)
        if ($request->has('min_amount') && $request->min_amount) {
            $query->where('amount', '>=', $request->min_amount);
        }
        if ($request->has('max_amount') && $request->max_amount) {
            $query->where('amount', '<=', $request->max_amount);
        }
        
        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->whereNested(function($q) use ($search) {
                $q->where('transaction_id', 'like', '%' . $search . '%')
                  ->orWhere('booking_id', 'like', '%' . $search . '%')
                  ->orWhereHas('customer', function($cq) use ($search) {
                      $cq->where('name', 'like', '%' . $search . '%');
                  });
            });
        }
        
        $payments = $query->latest('payment_date')->paginate(15)->withQueryString();
        
        // Statistics (INR)
        $stats = [
            'total_revenue' => Payment::where('status', 'completed')->sum('amount'),
            'total_transactions' => Payment::count(),
            'completed_count' => Payment::where('status', 'completed')->count(),
            'pending_count' => Payment::where('status', 'pending')->count(),
            'failed_count' => Payment::where('status', 'failed')->count(),
            'refunded_count' => Payment::where('status', 'refunded')->count(),
            'refunded_amount' => Payment::where('status', 'refunded')->sum('refund_amount'),
            'today_revenue' => Payment::where('status', 'completed')
                ->whereDate('payment_date', today())
                ->sum('amount'),
            'monthly_revenue' => Payment::where('status', 'completed')
                ->whereMonth('payment_date', now()->month)
                ->whereYear('payment_date', now()->year)
                ->sum('amount')
        ];
        
        // Payment methods distribution
        $paymentMethods = Payment::select('payment_method', 
            DB::raw('count(*) as count'),
            DB::raw('sum(amount) as total_amount'))
            ->groupBy('payment_method')
            ->get();
        
        return view('admin.payments.index', compact('payments', 'stats', 'paymentMethods'));
    }

    /**
     * Display payment details.
     */
    public function show($id)
    {
        $payment = Payment::with(['booking.serviceRequest.category', 'customer', 'provider'])->findOrFail($id);
        return view('admin.payments.show', compact('payment'));
    }

    /**
     * Process refund (INR)
     */
    public function refund(Request $request, $id)
    {
        $request->validate([
            'refund_amount' => 'required|numeric|min:0',
            'refund_reason' => 'required|string|max:500',
            'process_refund' => 'nullable|boolean'
        ]);
        
        $payment = Payment::with(['booking', 'customer', 'provider'])->findOrFail($id);
        
        // Check if payment can be refunded
        if ($payment->status != 'completed') {
            return redirect()->back()
                ->with('error', 'Only completed payments can be refunded');
        }
        
        if ($payment->refund_status == 'completed' && $payment->status == 'refunded') {
            return redirect()->back()
                ->with('error', 'Payment already fully refunded');
        }
        
        $refundAmount = (float)$request->refund_amount;
        $maxRefund = (float)($payment->amount - ($payment->refund_amount ?? 0));
        
        if ($refundAmount > $maxRefund) {
            return redirect()->back()
                ->with('error', "Refund amount cannot exceed remaining balance: ₹" . number_format($maxRefund, 2));
        }
        
        // Update payment record
        $payment->update([
            'refund_status' => 'processing',
            'refund_amount' => ($payment->refund_amount ?? 0) + $refundAmount,
            'refund_reason' => $request->refund_reason,
            'notes' => ($payment->notes ? $payment->notes . "\n" : "") . "Refund of ₹{$refundAmount} requested on " . now()->format('Y-m-d H:i')
        ]);
        
        // Process refund via payment gateway (Placeholder)
        $refundProcessed = true; // $this->processRefundViaGateway($payment, $refundAmount);
            
        if ($refundProcessed) {
            $totalRefunded = $payment->refund_amount;
            
            if ($totalRefunded >= $payment->amount) {
                $payment->update([
                    'status' => 'refunded',
                    'refund_status' => 'completed',
                    'refunded_at' => now()
                ]);
            } else {
                $payment->update(['refund_status' => 'completed']);
            }
            
            return redirect()->back()
                ->with('success', "Refund of ₹" . number_format($refundAmount, 2) . " processed successfully");
        } else {
            $payment->update(['refund_status' => 'failed']);
            return redirect()->back()
                ->with('error', 'Refund processing failed. Please try again.');
        }
    }

    /**
     * Export payments (INR)
     */
    public function export(Request $request, $format)
    {
        $query = Payment::with(['customer', 'provider', 'booking']);
        
        // Apply filters
        if ($request->has('from_date') && $request->from_date) {
            $query->whereDate('payment_date', '>=', $request->from_date);
        }
        if ($request->has('to_date') && $request->to_date) {
            $query->whereDate('payment_date', '<=', $request->to_date);
        }
        
        $payments = $query->get();
        
        if ($format == 'csv') {
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="payments_' . date('Y-m-d') . '.csv"',
            ];
            
            $callback = function() use ($payments) {
                $file = fopen('php://output', 'w');
                fputcsv($file, ['Transaction ID', 'Booking ID', 'Customer', 'Provider', 'Amount (₹)', 'Method', 'Status', 'Date']);
                
                foreach ($payments as $payment) {
                    fputcsv($file, [
                        $payment->transaction_id,
                        $payment->booking_id,
                        $payment->customer->name,
                        $payment->provider->name,
                        '₹' . number_format($payment->amount, 2),
                        $payment->payment_method,
                        $payment->status,
                        $payment->payment_date ? $payment->payment_date->format('Y-m-d H:i:s') : $payment->created_at->format('Y-m-d H:i:s')
                    ]);
                }
                fclose($file);
            };
            
            return response()->stream($callback, 200, $headers);
        }
 
        return back()->with('info', 'Export to ' . strtoupper($format) . ' is not yet implemented.');
    }
 
    /**
     * Stats (INR)
     */
    public function stats()
    {
        return response()->json([
            'total_revenue' => Payment::where('status', 'completed')->sum('amount'),
            'today_revenue' => Payment::where('status', 'completed')->whereDate('payment_date', today())->sum('amount'),
            'monthly_revenue' => Payment::where('status', 'completed')->whereMonth('payment_date', now()->month)->sum('amount'),
        ]);
    }
}
