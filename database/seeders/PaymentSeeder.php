<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\ServiceCategory;
use App\Models\ServiceRequest;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Ensure Categories exist
        $category = ServiceCategory::firstOrCreate(['slug' => 'plumbing'], [
            'name' => 'Plumbing',
            'description' => 'All types of plumbing repairs and installations.',
            'is_active' => true,
        ]);

        // 2. Ensure Provider exists
        $provider = User::firstOrCreate(['email' => 'provider@example.com'], [
            'name' => 'Expert Plumber',
            'password' => bcrypt('password'),
            'role' => 'provider',
            'company_name' => 'QuickFix Plumbing Ltd',
        ]);

        // 3. Ensure Customer exists
        $customer = User::where('email', 'test@example.com')->first();
        if (!$customer) {
            $customer = User::create([
                'name' => 'Alice Customer',
                'email' => 'test@example.com',
                'password' => bcrypt('password'),
                'role' => 'customer',
            ]);
        }

        // 4. Create Service Request
        $request = ServiceRequest::create([
            'customer_id' => $customer->id,
            'category_id' => $category->id,
            'title' => 'Fix leaking pipe in kitchen',
            'description' => 'Water is dripping from under the sink.',
            'location' => 'Andheri East, Mumbai',
            'status' => 'assigned',
            'assigned_provider_id' => $provider->id,
        ]);

        // 5. Create Booking
        $booking = Booking::create([
            'service_request_id' => $request->id,
            'customer_id' => $customer->id,
            'provider_id' => $provider->id,
            'booking_date' => Carbon::today(),
            'start_time' => '10:00:00',
            'end_time' => '11:00:00',
            'status' => 'confirmed',
            'total_amount' => 1500.00,
            'payment_status' => 'paid',
        ]);

        // 6. Create Payments (INR)
        
        // Payment 1: Large Completed Payment (to test Lakhs formatting)
        Payment::create([
            'booking_id' => $booking->id,
            'customer_id' => $customer->id,
            'provider_id' => $provider->id,
            'amount' => 125000.50, // 1.25 Lakhs
            'transaction_id' => 'TXN' . strtoupper(uniqid()),
            'payment_method' => 'upi',
            'status' => 'completed',
            'currency' => 'INR',
            'payment_date' => Carbon::now(),
        ]);

        // Payment 2: Today's Revenue
        Payment::create([
            'booking_id' => $booking->id,
            'customer_id' => $customer->id,
            'provider_id' => $provider->id,
            'amount' => 5400.00,
            'transaction_id' => 'TXN' . strtoupper(uniqid()),
            'payment_method' => 'card',
            'status' => 'completed',
            'currency' => 'INR',
            'payment_date' => Carbon::now(),
        ]);

        // Payment 3: Pending
        Payment::create([
            'booking_id' => $booking->id,
            'customer_id' => $customer->id,
            'provider_id' => $provider->id,
            'amount' => 3200.00,
            'transaction_id' => 'TXN' . strtoupper(uniqid()),
            'payment_method' => 'netbanking',
            'status' => 'pending',
            'currency' => 'INR',
        ]);

        // Payment 4: Partially Refunded
        Payment::create([
            'booking_id' => $booking->id,
            'customer_id' => $customer->id,
            'provider_id' => $provider->id,
            'amount' => 10000.00,
            'transaction_id' => 'TXN' . strtoupper(uniqid()),
            'payment_method' => 'wallet',
            'status' => 'completed',
            'refund_status' => 'processing',
            'refund_amount' => 2500.00,
            'refund_reason' => 'Service partially completed',
            'currency' => 'INR',
            'payment_date' => Carbon::yesterday(),
        ]);
    }
}
