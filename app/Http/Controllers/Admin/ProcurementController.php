<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProcurementItem;
use App\Models\ProcurementProposal;
use App\Mail\ProposalStatusUpdated;
use App\Mail\ProcurementPurchased;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ProcurementController extends Controller
{
    // Display all procurement items
    public function index()
    {
        $items = ProcurementItem::withCount('proposals')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('admin.procurement.index', compact('items'));
    }
    
    // Show create form
    public function create()
    {
        return view('admin.procurement.create');
    }
    
    // Store new procurement item
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|max:100',
            'quantity_required' => 'required|integer|min:1',
            'unit' => 'required|string|max:50',
            'estimated_budget' => 'nullable|numeric|min:0',
            'deadline' => 'required|date|after:today',
            'status' => 'required|in:draft,published'
        ]);
        
        if ($validator->fails()) {
            // Check if AJAX request
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
            }
            return back()->withErrors($validator)->withInput();
        }
        
        try {
            $procurement = ProcurementItem::create([
                'title' => $request->title,
                'description' => $request->description,
                'category' => $request->category,
                'quantity_required' => $request->quantity_required,
                'unit' => $request->unit,
                'estimated_budget' => $request->estimated_budget,
                'deadline' => $request->deadline,
                'status' => $request->status,
                'created_by' => auth()->id()
            ]);
            
            // Check if AJAX request
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true, 
                    'message' => 'Procurement item created successfully!',
                    'redirect' => route('admin.procurement.index')
                ]);
            }
            
            return redirect()->route('admin.procurement.index')
                ->with('success', 'Procurement item created successfully!');
                
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Failed to create procurement item.'], 500);
            }
            return back()->with('error', 'Failed to create procurement item.')->withInput();
        }
    }
    
    // Show edit form
    public function edit(ProcurementItem $procurement)
    {
        return view('admin.procurement.edit', compact('procurement'));
    }
    
    // Update procurement item
    public function update(Request $request, ProcurementItem $procurement)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|max:100',
            'quantity_required' => 'required|integer|min:1',
            'unit' => 'required|string|max:50',
            'estimated_budget' => 'nullable|numeric|min:0',
            'deadline' => 'required|date',
            'status' => 'required|in:draft,published,cancelled'
        ]);
        
        if ($validator->fails()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
            }
            return back()->withErrors($validator)->withInput();
        }
        
        try {
            $procurement->update($request->all());
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Procurement item updated successfully!',
                    'redirect' => route('admin.procurement.index')
                ]);
            }
            
            return redirect()->route('admin.procurement.index')
                ->with('success', 'Procurement item updated successfully!');
                
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Failed to update procurement item.'], 500);
            }
            return back()->with('error', 'Failed to update procurement item.')->withInput();
        }
    }
    
    // View proposals for an item
    public function proposals(ProcurementItem $procurement)
    {
        $proposals = $procurement->proposals()->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.procurement.proposals', compact('procurement', 'proposals'));
    }
    
    // Update proposal status
    public function updateProposalStatus(Request $request, ProcurementProposal $proposal)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,under_review,accepted,rejected,awarded',
            'admin_notes' => 'nullable|string'
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        $oldStatus = $proposal->status;
        $proposal->status = $request->status;
        $proposal->admin_notes = $request->admin_notes;
        $proposal->reviewed_at = now();
        $proposal->reviewed_by = auth()->id();
        $proposal->save();
        
        // Prepare status message
        $statusMessages = [
            'accepted' => 'Congratulations! Your proposal has been accepted. Our team will contact you soon.',
            'rejected' => 'Thank you for your proposal. After careful review, we cannot accept it at this time.',
            'under_review' => 'Your proposal is currently under review by our team.',
            'awarded' => 'Great news! Your proposal has been awarded the contract.'
        ];
        
        $statusMessage = $statusMessages[$request->status] ?? 'Your proposal status has been updated.';
        
        // Send email notification
        Mail::to($proposal->email)->send(new ProposalStatusUpdated($proposal, $statusMessage));
        
        // If proposal is accepted, mark item as awarded
        if ($request->status === 'accepted') {
            $proposal->procurementItem->status = 'awarded';
            $proposal->procurementItem->save();
        }
        
        return response()->json(['success' => true, 'message' => 'Proposal status updated and email sent!']);
    }
    
    // Mark item as purchased
    public function markAsPurchased(Request $request, ProcurementItem $procurement)
    {
        $validator = Validator::make($request->all(), [
            'purchase_notes' => 'required|string|min:10'
        ]);
        
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        
        $procurement->is_purchased = true;
        $procurement->purchased_at = now();
        $procurement->purchase_notes = $request->purchase_notes;
        $procurement->status = 'completed';
        $procurement->save();
        
        // Send email to all proposal submitters
        foreach ($procurement->proposals as $proposal) {
            Mail::to($proposal->email)->queue(new ProcurementPurchased($procurement));
        }
        
        return redirect()->route('admin.procurement.index')
            ->with('success', 'Item marked as purchased. All submitters have been notified!');
    }
    
    // Delete procurement item
    public function destroy(ProcurementItem $procurement)
    {
        $procurement->delete();
        return redirect()->route('admin.procurement.index')
            ->with('success', 'Procurement item deleted successfully!');
    }
}