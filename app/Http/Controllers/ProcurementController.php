<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Procurement;
use Illuminate\Support\Facades\Storage;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
class ProcurementController extends Controller
{
    public function index()
    {
        $procurements = Procurement::latest()->paginate(10);

        return view('admin.procurements.index', compact('procurements'));
    }

    public function create()
    {
        return view('admin.procurements.create');
    }



public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'reference' => 'required|string|max:100|unique:procurements,reference',
        'title' => 'required|string|max:255',
        'description' => 'required|string|min:10',
        'type' => 'required|in:RFP,RFQ,ITB,EOI,OTHER',
        'publish_date' => 'required|date',
        'closing_date' => 'required|date|after_or_equal:publish_date',
        'pdf_file' => 'nullable|mimes:pdf|max:10000',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'errors' => $validator->errors()
        ]);
    }

    $data = $request->all();

    // ✅ user
    $data['user_id'] = Auth::id();

    // ✅ file upload (IMPORTANT)
    if ($request->hasFile('pdf_file')) {
        $data['pdf_file'] = $request->file('pdf_file')->store('procurements', 'public');
    }

    // ✅ create
    Procurement::create($data);

    return response()->json([
        'success' => true,
        'message' => 'Procurement created successfully'
    ]);
}

    public function show(Procurement $procurement)
    {
        return view('admin.procurements.show', compact('procurement'));
    }

    public function edit(Procurement $procurement)
    {
        return view('admin.procurements.edit', compact('procurement'));
    }


public function update(Request $request, Procurement $procurement)
{
    $validator = Validator::make($request->all(), [
        'reference' => 'required|string|max:100|unique:procurements,reference,' . $procurement->id,
        'title' => 'required|string|max:255',
        'description' => 'required|string|min:10',
        'type' => 'required|in:RFP,RFQ,ITB,EOI,OTHER',
        'publish_date' => 'required|date',
        'closing_date' => 'required|date|after_or_equal:publish_date',
        'pdf_file' => 'nullable|mimes:pdf|max:10000',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'errors' => $validator->errors()
        ]);
    }

    $data = $request->all();

    // ✅ file replace
    if ($request->hasFile('pdf_file')) {

        // delete old file
        if ($procurement->pdf_file && Storage::disk('public')->exists($procurement->pdf_file)) {
            Storage::disk('public')->delete($procurement->pdf_file);
        }

        $data['pdf_file'] = $request->file('pdf_file')->store('procurements', 'public');
    }

    // ✅ update
    $procurement->update($data);

    return response()->json([
        'success' => true,
        'message' => 'Procurement updated successfully'
    ]);
}
    public function destroy(Procurement $procurement)
    {
        if ($procurement->pdf_file) {
            Storage::disk('public')->delete($procurement->pdf_file);
        }

        $procurement->delete();

        return back()->with('success', 'Procurement deleted successfully.');
    }
}
