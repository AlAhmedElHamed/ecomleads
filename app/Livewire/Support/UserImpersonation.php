<?php

namespace App\Livewire\Support;

use App\Models\Team;
use App\Models\User;
use App\Models\Activity;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class UserImpersonation extends Component
{
    use WithPagination;

    public Team $team;
    public ?string $search = '';
    public ?string $activeSession = null;
    public array $recordedSessions = [];
    public array $userContext = [];
    protected $queryString = ['search'];

    public function mount(Team $team)
    {
        $this->team = $team;
        $this->loadRecordedSessions();
        $this->checkActiveSession();
    }

    public function startImpersonation(User $user)
    {
        // Store original user ID for later restoration
        if (!Session::has('original_user_id')) {
            Session::put('original_user_id', Auth::id());
        }

        // Start session recording
        $sessionId = now()->timestamp . '_' . $user->id;
        Session::put('impersonation_session', $sessionId);
        
        // Log impersonation start
        Activity::create([
            'team_id' => $this->team->id,
            'causer_id' => Auth::id(),
            'subject_id' => $user->id,
            'subject_type' => User::class,
            'type' => 'impersonation',
            'description' => 'started_impersonation',
            'properties' => [
                'session_id' => $sessionId,
                'impersonated_user' => $user->only(['id', 'name', 'email']),
                'context' => $this->captureUserContext($user),
            ],
        ]);

        // Switch to impersonated user
        Auth::login($user);
        Session::put('impersonator_id', Session::get('original_user_id'));

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('Now impersonating :name', ['name' => $user->name]),
        ]);

        // Redirect to dashboard with user context
        return redirect()->route('dashboard', ['team' => $this->team->id]);
    }

    public function stopImpersonation()
    {
        if (Session::has('original_user_id')) {
            $originalUser = User::find(Session::get('original_user_id'));
            $impersonatedUser = Auth::user();
            $sessionId = Session::get('impersonation_session');

            // Log impersonation end
            Activity::create([
                'team_id' => $this->team->id,
                'causer_id' => $originalUser->id,
                'subject_id' => $impersonatedUser->id,
                'subject_type' => User::class,
                'type' => 'impersonation',
                'description' => 'ended_impersonation',
                'properties' => [
                    'session_id' => $sessionId,
                    'impersonated_user' => $impersonatedUser->only(['id', 'name', 'email']),
                    'duration' => now()->diffInSeconds(Activity::where('properties->session_id', $sessionId)
                        ->where('description', 'started_impersonation')
                        ->first()->created_at),
                ],
            ]);

            // Restore original user
            Auth::login($originalUser);
            Session::forget(['original_user_id', 'impersonator_id', 'impersonation_session']);

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => __('Impersonation ended'),
            ]);

            return redirect()->route('support.impersonation', ['team' => $this->team->id]);
        }
    }

    public function playbackSession(string $sessionId)
    {
        $this->activeSession = $sessionId;
        $this->recordedSessions = $this->loadSessionEvents($sessionId);
    }

    public function stopPlayback()
    {
        $this->activeSession = null;
        $this->recordedSessions = [];
    }

    protected function loadRecordedSessions()
    {
        $this->recordedSessions = Activity::query()
            ->where('team_id', $this->team->id)
            ->where('type', 'impersonation')
            ->where('description', 'started_impersonation')
            ->with(['causer', 'subject'])
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($activity) {
                $endActivity = Activity::query()
                    ->where('team_id', $this->team->id)
                    ->where('type', 'impersonation')
                    ->where('description', 'ended_impersonation')
                    ->where('properties->session_id', $activity->properties['session_id'])
                    ->first();

                return [
                    'id' => $activity->properties['session_id'],
                    'impersonator' => $activity->causer->name,
                    'impersonated' => $activity->subject->name,
                    'started_at' => $activity->created_at,
                    'ended_at' => $endActivity?->created_at,
                    'duration' => $endActivity ? $endActivity->properties['duration'] : null,
                    'events' => $this->loadSessionEvents($activity->properties['session_id']),
                ];
            })
            ->toArray();
    }

    protected function loadSessionEvents(string $sessionId): array
    {
        return Activity::query()
            ->where('team_id', $this->team->id)
            ->where('properties->session_id', $sessionId)
            ->orderBy('created_at')
            ->get()
            ->map(function ($activity) {
                return [
                    'type' => $activity->type,
                    'description' => $activity->description,
                    'timestamp' => $activity->created_at,
                    'properties' => $activity->properties,
                ];
            })
            ->toArray();
    }

    protected function captureUserContext(User $user): array
    {
        return [
            'roles' => $user->roles->pluck('name')->toArray(),
            'permissions' => $user->getAllPermissions()->pluck('name')->toArray(),
            'preferences' => $user->preferences,
            'settings' => $user->settings,
            'last_login' => $user->last_login_at,
            'browser_info' => request()->userAgent(),
            'ip_address' => request()->ip(),
        ];
    }

    protected function checkActiveSession()
    {
        if (Session::has('impersonator_id')) {
            $this->userContext = [
                'original_user' => User::find(Session::get('original_user_id'))->only(['id', 'name', 'email']),
                'impersonated_user' => Auth::user()->only(['id', 'name', 'email']),
                'session_id' => Session::get('impersonation_session'),
                'started_at' => Activity::where('properties->session_id', Session::get('impersonation_session'))
                    ->where('description', 'started_impersonation')
                    ->first()
                    ->created_at,
            ];
        }
    }

    public function render()
    {
        $users = User::query()
            ->where('team_id', $this->team->id)
            ->where('id', '!=', Auth::id())
            ->when($this->search, function ($query) {
                $query->where(function ($query) {
                    $query->where('name', 'like', "%{$this->search}%")
                        ->orWhere('email', 'like', "%{$this->search}%");
                });
            })
            ->orderBy('name')
            ->paginate(10);

        return view('livewire.support.user-impersonation', [
            'users' => $users,
        ]);
    }
}
