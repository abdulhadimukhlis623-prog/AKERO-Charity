<?php

namespace App\Http\Controllers;

use App\Models\ProcurementRequest;
use App\Models\VendorProposal;
use App\Models\ProcurementOrder;
use App\Mail\ProcurementStatusNotification;
use App\Mail\VendorProposalNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class ProcurementController extends Controller
{
    // Frontend: Display procurement form
    public function showRequestForm()
    {
        return view('frontend.procurement.request-form');
    }

    // Frontend: Submit procurement request
    public function submitRequest(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'item_name' => 'required|string|max:255',
            'description' => 'required|string',
            'quantity' => 'required|integer|min:1',
            'unit' => 'required|string|in:piece,kg,meter,liter,box,set',
            'estimated_budget' => 'nullable|numeric|min:0',
            'required_by' => 'required|date|after:today',
            'urgency' => 'required|in:low,normal,high,critical',
            'special_requirements' => 'nullable|string',
            'requester_name' => 'required|string|max:255',
            'requester_email' => 'required|email|max:255',
            'requester_department' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $procurementRequest = ProcurementRequest::create([
                'request_number' => ProcurementRequest::generateRequestNumber(),
                'item_name' => $request->item_name,
                'description' => $request->description,
                'quantity' => $request->quantity,
                'unit' => $request->unit,
                'estimated_budget' => $request->estimated_budget,
                'required_by' => $request->required_by,
                'urgency' => $request->urgency,
                'special_requirements' => $request->special_requirements,
                'requester_name' => $request->requester_name,
                'requester_email' => $request->requester_email,
                'requester_department' => $request->requester_department,
                'status' => 'pending'
            ]);

            DB::commit();

            // Send email notification
            Mail::to($procurementRequest->requester_email)
                ->send(new ProcurementStatusNotification($procurementRequest, 'request_submitted'));

            return redirect()->route('procurement.track', $procurementRequest->request_number)
                ->with('success', 'Your procurement request has been submitted successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to submit request. Please try again.')
                ->withInput();
        }
    }

    // Frontend: Track request status
    public function trackRequest($requestNumber)
    {
        $procurementRequest = ProcurementRequest::where('request_number', $requestNumber)
            ->with(['proposals' => function($q) {
                $q->where('status', 'accepted');
            }, 'procurementOrder'])
            ->firstOrFail();

        return view('frontend.procurement.track', compact('procurementRequest'));
    }

    // Frontend: Vendor proposal form
    public function showProposalForm($requestNumber = null)
    {
        $request = null;
        if ($requestNumber) {
            $request = ProcurementRequest::where('request_number', $requestNumber)
                ->where('status', 'open_for_proposals')
                ->first();
        }

        return view('frontend.procurement.vendor-proposal', compact('request'));
    }

    // Frontend: Submit vendor proposal
    public function submitProposal(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'procurement_request_id' => 'required|exists:procurement_requests,id',
            'vendor_name' => 'required|string|max:255',
            'vendor_email' => 'required|email|max:255',
            'vendor_phone' => 'nullable|string|max:20',
            'vendor_company' => 'nullable|string|max:255',
            'product_description' => 'required|string',
            'unit_price' => 'required|numeric|min:0',
            'proposed_quantity' => 'required|integer|min:1',
            'total_price' => 'required|numeric|min:0',
            'currency' => 'required|string|size:3',
            'delivery_days' => 'nullable|integer|min:1',
            'delivery_terms' => 'nullable|string',
            'payment_terms' => 'nullable|string',
            'warranty_info' => 'nullable|string',
            'additional_notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $proposal = VendorProposal::create([
                'procurement_request_id' => $request->procurement_request_id,
                'vendor_name' => $request->vendor_name,
                'vendor_email' => $request->vendor_email,
                'vendor_phone' => $request->vendor_phone,
                'vendor_company' => $request->vendor_company,
                'proposal_number' => VendorProposal::generateProposalNumber(),
                'product_description' => $request->product_description,
                'unit_price' => $request->unit_price,
                'proposed_quantity' => $request->proposed_quantity,
                'total_price' => $request->total_price,
                'currency' => $request->currency,
                'delivery_days' => $request->delivery_days,
                'delivery_terms' => $request->delivery_terms,
                'payment_terms' => $request->payment_terms,
                'warranty_info' => $request->warranty_info,
                'additional_notes' => $request->additional_notes,
                'status' => 'pending',
                'expires_at' => now()->addDays(30)
            ]);

            DB::commit();

            // Send email to vendor
            Mail::to($proposal->vendor_email)
                ->send(new VendorProposalNotification($proposal, 'proposal_submitted'));

            // Notify admin (you can implement admin notification here)

            return redirect()->route('proposals.confirmation', $proposal->id)
                ->with('success', 'Your proposal has been submitted successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to submit proposal. Please try again.')
                ->withInput();
        }
    }

    // Frontend: Proposal confirmation
    public function proposalConfirmation($id)
    {
        $proposal = VendorProposal::with('procurementRequest')->findOrFail($id);
        return view('frontend.procurement.proposal-confirmation', compact('proposal'));
    }
}