<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Report;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::latest()->get();
        return view('admin.reports.index', compact('reports'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'document' => 'required|mimes:pdf|max:10240',
            'published_at' => 'required|date',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('reports/images', 'public');
        }

        $docPath = $request->file('document')->store('reports/documents', 'public');

        $report = Report::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $imagePath,
            'document' => $docPath,
            'published_at' => $request->published_at,
            'user_id' => Auth::id(),
            'status' => 'published',
            'views' => 0,
            'downloads' => 0,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Report created successfully',
            'report' => $report->load('user')
        ]);
    }

    public function edit($id)
    {
        $report = Report::findOrFail($id);
        return response()->json([
            'success' => true,
            'report' => $report
        ]);
    }

    public function update(Request $request, $id)
    {
        $report = Report::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'document' => 'nullable|mimes:pdf|max:10240',
            'published_at' => 'required|date',
        ]);

        $report->title = $request->title;
        $report->description = $request->description;
        $report->published_at = $request->published_at;

        if ($request->hasFile('image')) {
            if ($report->image && Storage::disk('public')->exists($report->image)) {
                Storage::disk('public')->delete($report->image);
            }
            $report->image = $request->file('image')->store('reports/images', 'public');
        }

        if ($request->hasFile('document')) {
            if ($report->document && Storage::disk('public')->exists($report->document)) {
                Storage::disk('public')->delete($report->document);
            }
            $report->document = $request->file('document')->store('reports/documents', 'public');
        }

        $report->save();

        return response()->json([
            'success' => true,
            'message' => 'Report updated successfully',
            'report' => $report->load('user')
        ]);
    }

    public function show($id)
    {
        $report = Report::with('user')->findOrFail($id);
        return response()->json([
            'success' => true,
            'report' => $report
        ]);
    }

    public function destroy($id)
    {
        $report = Report::findOrFail($id);
        
        if ($report->image && Storage::disk('public')->exists($report->image)) {
            Storage::disk('public')->delete($report->image);
        }
        if ($report->document && Storage::disk('public')->exists($report->document)) {
            Storage::disk('public')->delete($report->document);
        }
        
        $report->delete();

        return response()->json([
            'success' => true,
            'message' => 'Report deleted successfully'
        ]);
    }

    public function download($id)
    {
        $report = Report::findOrFail($id);
        $report->increment('downloads');
        
        $filePath = storage_path('app/public/' . $report->document);
        
        if (file_exists($filePath)) {
            return response()->download($filePath, $report->title . '.pdf');
        }
        
        return response()->json([
            'success' => false,
            'message' => 'File not found'
        ], 404);
    }
}