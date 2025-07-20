<?php

namespace App\Http\Controllers\Assets;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AssetController extends Controller
{
    public function index()
    {
        $assets = Asset::query()
            ->where('team_id', auth()->user()->currentTeam->id)
            ->latest()
            ->paginate(12);

        return view('assets.index', compact('assets'));
    }

    public function create()
    {
        return view('assets.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'required|file|max:10240', // 10MB max
            'type' => 'required|string|in:image,video,document,other',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:50'
        ]);

        $path = $request->file('file')->store('assets', 'public');

        $asset = Asset::create([
            'team_id' => auth()->user()->currentTeam->id,
            'name' => $validated['name'],
            'description' => $validated['description'],
            'file_path' => $path,
            'file_name' => $request->file('file')->getClientOriginalName(),
            'file_size' => $request->file('file')->getSize(),
            'mime_type' => $request->file('file')->getMimeType(),
            'type' => $validated['type'],
            'tags' => $validated['tags'] ?? [],
            'uploaded_by' => auth()->id()
        ]);

        return redirect()->route('assets.index')
            ->with('success', 'Asset uploaded successfully.');
    }

    public function edit(Asset $asset)
    {
        $this->authorize('update', $asset);

        return view('assets.edit', compact('asset'));
    }

    public function update(Request $request, Asset $asset)
    {
        $this->authorize('update', $asset);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|string|in:image,video,document,other',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:50'
        ]);

        $asset->update($validated);

        return redirect()->route('assets.index')
            ->with('success', 'Asset updated successfully.');
    }

    public function destroy(Asset $asset)
    {
        $this->authorize('delete', $asset);

        // Delete the file from storage
        if (Storage::disk('public')->exists($asset->file_path)) {
            Storage::disk('public')->delete($asset->file_path);
        }

        $asset->delete();

        return back()->with('success', 'Asset deleted successfully.');
    }
}
