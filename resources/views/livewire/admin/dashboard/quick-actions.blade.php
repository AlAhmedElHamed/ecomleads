<div class="bg-card rounded-lg shadow-sm p-6">
    <h3 class="text-lg font-semibold text-foreground mb-6">Quick Actions</h3>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        @foreach($this->actions as $action)
            <a 
                href="{{ route($action['route']) }}"
                class="relative flex items-center space-x-3 rounded-lg border border-muted bg-background px-6 py-5 shadow-sm hover:border-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
            >
                <div class="flex-shrink-0">
                    @svg('heroicon-o-' . $action['icon'], 'h-6 w-6 text-' . $action['color'] . '-500')
                </div>
                <div class="min-w-0 flex-1">
                    <div class="focus:outline-none">
                        <p class="text-sm font-medium text-foreground">{{ $action['title'] }}</p>
                        <p class="truncate text-sm text-muted-foreground">{{ $action['description'] }}</p>
                    </div>
                </div>
                <div class="flex-shrink-0">
                    @svg('heroicon-m-chevron-right', 'h-5 w-5 text-muted-foreground')
                </div>
            </a>
        @endforeach
    </div>
</div>
