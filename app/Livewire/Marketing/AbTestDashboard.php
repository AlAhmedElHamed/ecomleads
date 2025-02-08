<?php

namespace App\Livewire\Marketing;

use App\Models\Team;
use App\Models\AbTest;
use App\Models\AbTestVariant;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

class AbTestDashboard extends Component
{
    use WithPagination;

    public Team $team;
    public ?AbTest $editingTest = null;
    public array $variants = [];
    public array $filters = [
        'status' => '',
        'campaign_id' => '',
        'dateRange' => '',
    ];

    protected $rules = [
        'editingTest.name' => 'required|string|max:255',
        'editingTest.campaign_id' => 'required|exists:campaigns,id',
        'editingTest.metric' => 'required|in:clicks,conversions,engagement',
        'editingTest.start_date' => 'required|date',
        'editingTest.end_date' => 'required|date|after:start_date',
        'editingTest.status' => 'required|in:draft,running,completed,stopped',
        'variants.*.name' => 'required|string|max:255',
        'variants.*.content' => 'required|string',
        'variants.*.traffic_percentage' => 'required|integer|min:1|max:100',
    ];

    public function mount(Team $team)
    {
        $this->team = $team;
    }

    public function createTest()
    {
        $this->editingTest = new AbTest();
        $this->editingTest->team_id = $this->team->id;
        $this->variants = [
            ['name' => '', 'content' => '', 'traffic_percentage' => 50],
            ['name' => '', 'content' => '', 'traffic_percentage' => 50],
        ];
        $this->dispatch('open-modal', 'ab-test-form');
    }

    public function editTest(AbTest $test)
    {
        $this->editingTest = $test;
        $this->variants = $test->variants->map(function ($variant) {
            return [
                'id' => $variant->id,
                'name' => $variant->name,
                'content' => $variant->content,
                'traffic_percentage' => $variant->traffic_percentage,
            ];
        })->toArray();
        $this->dispatch('open-modal', 'ab-test-form');
    }

    public function addVariant()
    {
        $this->variants[] = ['name' => '', 'content' => '', 'traffic_percentage' => 0];
    }

    public function removeVariant($index)
    {
        unset($this->variants[$index]);
        $this->variants = array_values($this->variants);
    }

    public function saveTest()
    {
        $this->validate();

        // Validate total traffic percentage is 100%
        $totalPercentage = array_sum(array_column($this->variants, 'traffic_percentage'));
        if ($totalPercentage !== 100) {
            $this->addError('variants', __('Total traffic percentage must equal 100%'));
            return;
        }

        DB::transaction(function () {
            $this->editingTest->save();

            // Handle variants
            $existingVariantIds = [];
            foreach ($this->variants as $variantData) {
                $variant = isset($variantData['id'])
                    ? AbTestVariant::find($variantData['id'])
                    : new AbTestVariant();
                
                $variant->ab_test_id = $this->editingTest->id;
                $variant->name = $variantData['name'];
                $variant->content = $variantData['content'];
                $variant->traffic_percentage = $variantData['traffic_percentage'];
                $variant->save();

                if (isset($variantData['id'])) {
                    $existingVariantIds[] = $variantData['id'];
                }
            }

            // Delete removed variants
            if (!empty($existingVariantIds)) {
                AbTestVariant::where('ab_test_id', $this->editingTest->id)
                    ->whereNotIn('id', $existingVariantIds)
                    ->delete();
            }
        });

        $this->dispatch('close-modal', 'ab-test-form');
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('A/B test saved successfully'),
        ]);
    }

    public function toggleTestStatus(AbTest $test)
    {
        if ($test->status === 'running') {
            $test->status = 'stopped';
        } elseif ($test->status === 'stopped' || $test->status === 'draft') {
            $test->status = 'running';
        }
        
        $test->save();
        
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('Test status updated'),
        ]);
    }

    public function render()
    {
        $tests = AbTest::query()
            ->where('team_id', $this->team->id)
            ->when($this->filters['status'], fn($query, $status) => 
                $query->where('status', $status)
            )
            ->when($this->filters['campaign_id'], fn($query, $campaignId) => 
                $query->where('campaign_id', $campaignId)
            )
            ->when($this->filters['dateRange'], function($query, $dateRange) {
                [$start, $end] = explode(' - ', $dateRange);
                return $query->whereBetween('start_date', [$start, $end]);
            })
            ->with(['variants', 'campaign'])
            ->withCount(['conversions', 'variants'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $metrics = [
            'total_tests' => DB::table('ab_tests')
                ->where('team_id', $this->team->id)
                ->count(),
            'active_tests' => DB::table('ab_tests')
                ->where('team_id', $this->team->id)
                ->where('status', 'running')
                ->count(),
            'completed_tests' => DB::table('ab_tests')
                ->where('team_id', $this->team->id)
                ->where('status', 'completed')
                ->count(),
        ];

        $campaigns = Campaign::where('team_id', $this->team->id)
            ->where('status', 'active')
            ->select('id', 'name')
            ->get();

        return view('livewire.marketing.ab-test-dashboard', [
            'tests' => $tests,
            'metrics' => $metrics,
            'campaigns' => $campaigns,
        ]);
    }
}
