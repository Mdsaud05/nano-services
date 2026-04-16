<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProposalController extends Controller
{
    public function index()
    {
        $provider = auth()->user();
        $proposals = \App\Models\Proposal::where('provider_id', $provider->id)
            ->with('serviceRequest.customer', 'serviceRequest.category')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('provider.proposals.index', compact('proposals'));
    }
}
