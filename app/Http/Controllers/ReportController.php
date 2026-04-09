<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Report;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::latest()->get();
        return view('admin.reports.index', compact('reports'));
    }

    public function create()
    {
        return view('admin.reports.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'image' => 'nullable|image',
            'document' => 'required|mimes:pdf|max:10240',
            'published_at' => 'required|date',
        ]);

        $imagePath = $request->file('image')?->store('reports/images', 'public');
        $docPath = $request->file('document')->store('reports/documents', 'public');

        Report::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $imagePath,
            'document' => $docPath,
            'published_at' => $request->published_at,
            'user_id' => Auth::id(),
            'status' => 'published',
        ]);

        return redirect()->route('admin.reports.index')
                         ->with('success', 'Report created successfully.');
    }

    public function show(Report $report)
    {
        return view('admin.reports.show', compact('report'));
    }

    public function edit(Report $report)
    {
        return view('admin.reports.edit', compact('report'));
    }

    public function update(Request $request, Report $report)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'image' => 'nullable|image',
            'document' => 'nullable|mimes:pdf|max:10240',
            'published_at' => 'required|date',
        ]);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($report->image);
            $report->image = $request->file('image')->store('reports/images', 'public');
        }

        if ($request->hasFile('document')) {
            Storage::disk('public')->delete($report->document);
            $report->document = $request->file('document')->store('reports/documents', 'public');
        }

        $report->update([
            'title' => $request->title,
            'description' => $request->description,
            'published_at' => $request->published_at,
        ]);

        return redirect()->route('admin.reports.index')
                         ->with('success', 'Report updated successfully.');
    }

    public function destroy(Report $report)
    {
        Storage::disk('public')->delete([$report->image, $report->document]);
        $report->delete();

        return back()->with('success', 'Report deleted.');
    }

    public function download(Report $report)
    {
        $report->increment('downloads');
        return response()->file(storage_path('app/public/' . $report->document));
    }
}
