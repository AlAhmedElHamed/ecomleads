<div class="bg-card rounded-lg shadow-sm p-6">
    <h3 class="text-lg font-semibold text-foreground mb-6">Recent Activity</h3>

    <div wire:loading.delay class="space-y-4">
        @foreach(range(1, 5) as $placeholder)
            <div class="animate-pulse flex items-start space-x-4">
                <div class="w-8 h-8 bg-muted rounded-full"></div>
                <div class="flex-1 space-y-2">
                    <div class="h-4 bg-muted rounded w-3/4"></div>
                    <div class="h-3 bg-muted rounded w-1/4"></div>
                </div>
            </div>
        @endforeach
    </div>

    <div wire:loading.remove>
        <div class="flow-root">
            <ul role="list" class="-mb-8">
                @foreach($this->activities as $activity)
                    <li>
                        <div class="relative pb-8">
                            @if(!$loop->last)
                                <span class="absolute left-4 top-4 -ml-px h-full w-0.5 bg-muted" aria-hidden="true"></span>
                            @endif
                            <div class="relative flex space-x-3">
                                <div>
                                    @if($activity['causer'])
                                        <img class="h-8 w-8 rounded-full bg-muted" src="{{ $activity['causer']['avatar'] }}" alt="{{ $activity['causer']['name'] }}">
                                    @else
                                        <div class="h-8 w-8 rounded-full bg-muted flex items-center justify-center">
                                            <x-dynamic-component 
                                                :component="'heroicon-s-' . $activity['icon']"
                                                class="w-5 h-5 {{ $activity['color'] }}"
                                            />
                                        </div>
                                    @endif
                                </div>
                                <div class="flex min-w-0 flex-1 justify-between space-x-4">
                                    <div>
                                        <p class="text-sm text-foreground">
                                            @if($activity['causer'])
                                                <span class="font-medium">{{ $activity['causer']['name'] }}</span>
                                            @endif
                                            {{ $activity['description'] }}
                                            @if($activity['subject_type'])
                                                <span class="text-muted-foreground">in {{ $activity['subject_type'] }}</span>
                                            @endif
                                        </p>
                                    </div>
                                    <div class="whitespace-nowrap text-sm text-muted-foreground">
                                        {{ $activity['created_at'] }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>

        @if(count($this->activities) >= $limit)
            <div class="mt-6 text-center">
                <button 
                    wire:click="loadMore"
                    type="button"
                    class="text-sm font-medium text-primary hover:text-primary/80 focus:outline-none"
                >
                    Load more
                </button>
            </div>
        @endif
    </div>
</div>
