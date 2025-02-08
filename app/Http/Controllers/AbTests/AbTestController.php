<?php

namespace App\Http\Controllers\AbTests;

use App\Http\Controllers\Controller;
use App\Models\AbTest;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AbTestController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:campaign,landing_page,ad_creative',
            'config' => 'array',
            'metrics' => 'array',
            'control_content' => 'required|array',
            'variant_content' => 'required|array',
            'segments' => 'array',
        ]);

        $test = AbTest::create([
            ...$validated,
            'team_id' => $request->user()->currentTeam->id,
            'user_id' => $request->user()->id,
        ]);

        return response()->json($test, Response::HTTP_CREATED);
    }

    public function update(Request $request, AbTest $abTest)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'type' => 'sometimes|string|in:campaign,landing_page,ad_creative',
            'config' => 'sometimes|array',
            'metrics' => 'sometimes|array',
            'control_content' => 'sometimes|array',
            'variant_content' => 'sometimes|array',
            'segments' => 'sometimes|array',
        ]);

        $abTest->update($validated);

        return response()->json($abTest);
    }

    public function destroy(AbTest $abTest)
    {
        $abTest->delete();
        return response()->noContent();
    }

    public function start(AbTest $abTest)
    {
        $abTest->start();
        return response()->json($abTest);
    }

    public function stop(AbTest $abTest)
    {
        $abTest->stop();
        return response()->json($abTest);
    }

    public function pause(AbTest $abTest)
    {
        $abTest->pause();
        return response()->json($abTest);
    }

    public function resume(AbTest $abTest)
    {
        $abTest->resume();
        return response()->json($abTest);
    }
}
