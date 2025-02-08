<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportsController extends Controller
{
    /**
     * Display a listing of the reports.
     */
    public function index()
    {
        return view('admin.reports.index');
    }

    /**
     * Generate a new report.
     */
    public function generate(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string|in:leads,campaigns,performance,revenue',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'team_id' => 'nullable|exists:teams,id',
            'format' => 'required|string|in:pdf,csv,excel',
        ]);

        // Queue the report generation
        $report = Report::create([
            'type' => $validated['type'],
            'parameters' => $validated,
            'status' => 'pending',
            'user_id' => auth()->id(),
        ]);

        // Dispatch job to generate report
        dispatch(new \App\Jobs\GenerateReportJob($report));

        return redirect()->route('admin.reports.show', $report)
            ->with('success', 'Report generation started. You will be notified when it\'s ready.');
    }

    /**
     * Display the specified report.
     */
    public function show(Report $report)
    {
        return view('admin.reports.show', compact('report'));
    }

    /**
     * Download the specified report.
     */
    public function download(Report $report)
    {
        if (!$report->is_completed) {
            return back()->with('error', 'Report is not ready for download.');
        }

        return response()->download(
            storage_path("app/reports/{$report->file_path}"),
            $report->download_name
        );
    }

    /**
     * Remove the specified report from storage.
     */
    public function destroy(Report $report)
    {
        $report->delete();

        return redirect()->route('admin.reports.index')
            ->with('success', 'Report deleted successfully.');
    }
}
