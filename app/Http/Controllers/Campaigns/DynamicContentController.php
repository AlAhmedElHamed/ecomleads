<?php

namespace App\Http\Controllers\Campaigns;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use Illuminate\Http\Request;

class DynamicContentController extends Controller
{
    public function index(Campaign $campaign)
    {
        $this->authorize('view', $campaign);

        return view('campaigns.dynamic-content.index', [
            'campaign' => $campaign,
            'dynamicContent' => $campaign->dynamicContent()->paginate(10)
        ]);
    }

    public function store(Request $request, Campaign $campaign)
    {
        $this->authorize('update', $campaign);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'content' => 'required|string',
            'conditions' => 'required|array',
            'conditions.*.field' => 'required|string',
            'conditions.*.operator' => 'required|string|in:equals,not_equals,contains,not_contains,starts_with,ends_with',
            'conditions.*.value' => 'required|string',
        ]);

        $campaign->dynamicContent()->create($validated);

        return back()->with('success', 'Dynamic content created successfully.');
    }

    public function update(Request $request, Campaign $campaign, $dynamicContentId)
    {
        $this->authorize('update', $campaign);

        $dynamicContent = $campaign->dynamicContent()->findOrFail($dynamicContentId);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'content' => 'required|string',
            'conditions' => 'required|array',
            'conditions.*.field' => 'required|string',
            'conditions.*.operator' => 'required|string|in:equals,not_equals,contains,not_contains,starts_with,ends_with',
            'conditions.*.value' => 'required|string',
        ]);

        $dynamicContent->update($validated);

        return back()->with('success', 'Dynamic content updated successfully.');
    }

    public function destroy(Campaign $campaign, $dynamicContentId)
    {
        $this->authorize('update', $campaign);

        $dynamicContent = $campaign->dynamicContent()->findOrFail($dynamicContentId);
        $dynamicContent->delete();

        return back()->with('success', 'Dynamic content deleted successfully.');
    }
}
