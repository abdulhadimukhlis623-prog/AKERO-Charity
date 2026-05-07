<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ProcurementItem;
use App\Models\ProcurementProposal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Mail\ProposalSubmitted;

class ProcurementController extends Controller
{
    // Display all open procurement items
    public function index()
    {
        $items = ProcurementItem::open()
            ->withCount('proposals')
            ->orderBy('deadline', 'asc')
            ->paginate(12);
        
        return view('frontend.procurement.index', compact('items'));
    }
    
    // Show single procurement item details
    public function show(ProcurementItem $procurement)
    {
        // Check if item is open for proposals
        if ($procurement->status !== 'published' || $procurement->deadline < now() || $procurement->is_purchased) {
            return redirect()->route('frontend.procurement.index')
                ->with('error', 'This procurement request is no longer accepting proposals.');
        }
        
        return view('frontend.procurement.show', compact('procurement'));
    }
    // Submit proposal
public function submitProposal(Request $request, ProcurementItem $procurement)
{
    // Validate deadline
    if ($procurement->deadline < now()) {
        return back()->with('error', 'The deadline for this procurement has passed.');
    }
    
    $validator = Validator::make($request->all(), [
        'company_name' => 'required|string|max:200',
        'contact_person' => 'required|string|max:100',
        'email' => 'required|email|max:100',
        'phone' => 'required|string|max:20',
        'product_name' => 'required|string|max:200',
        'product_description' => 'required|string',
        'quantity_offered' => 'required|integer|min:1',
        'unit_price' => 'required|numeric|min:0.01',
        'delivery_time' => 'required|string|max:100',
        'specifications' => 'nullable|string',
        'warranty_period' => 'nullable|string|max:100',
        'terms_conditions' => 'nullable|string',
        'proposal_file' => 'nullable|file|mimes:pdf,doc,docx|max:5120' // ← ADD THIS LINE
    ]);
    
    if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
    }
    
    // Calculate total price
    $totalPrice = $request->quantity_offered * $request->unit_price;
    
    // Handle file upload (ADD THIS BLOCK)
    $filePath = null;
    if ($request->hasFile('proposal_file')) {
        $file = $request->file('proposal_file');
        $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file->getClientOriginalName());
        $filePath = $file->storeAs('procurement/proposals', $fileName, 'public');
    }
    
    // Create proposal
    $proposal = ProcurementProposal::create([
        'procurement_item_id' => $procurement->id,
        'company_name' => $request->company_name,
        'contact_person' => $request->contact_person,
        'email' => $request->email,
        'phone' => $request->phone,
        'product_name' => $request->product_name,
        'product_description' => $request->product_description,
        'quantity_offered' => $request->quantity_offered,
        'unit_price' => $request->unit_price,
        'total_price' => $totalPrice,
        'delivery_time' => $request->delivery_time,
        'specifications' => $request->specifications,
        'warranty_period' => $request->warranty_period,
        'terms_conditions' => $request->terms_conditions,
        'proposal_file' => $filePath, // ← ADD THIS LINE
        'status' => 'pending'
    ]);
    
    // Send confirmation email to submitter
    Mail::to($request->email)->send(new \App\Mail\ProposalSubmitted($proposal));
    
    return redirect()->route('frontend.procurement.show', $procurement)
        ->with('success', 'Your proposal has been submitted successfully! You will receive an email confirmation.');
}

}