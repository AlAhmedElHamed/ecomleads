<div>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-semibold text-foreground">Dashboard Overview</h2>
        <select 
            wire:model.live="selectedRange"
            class="bg-background border border-input rounded-md shadow-sm pl-3 pr-10 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary"
        >
            @foreach($ranges as $value => $label)
                <option value="{{ $value }}">{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div wire:loading.delay class="w-full">
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach(range(1, 4) as $placeholder)
                <div class="animate-pulse bg-card rounded-lg shadow-sm p-6">
                    <div class="flex items-center justify-between">
                        <div class="w-1/2 h-4 bg-muted rounded"></div>
                        <div class="w-10 h-10 bg-muted rounded-full"></div>
                    </div>
                    <div class="mt-4 w-3/4 h-8 bg-muted rounded"></div>
                    <div class="mt-4 w-1/3 h-4 bg-muted rounded"></div>
                </div>
            @endforeach
        </div>
    </div>

    <div wire:loading.remove class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @foreach($this->metrics as $metric)
            <div class="bg-card rounded-lg shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-medium text-muted-foreground">{{ $metric['title'] }}</h3>
                    <div class="p-2 bg-background rounded-full">
                        <x-dynamic-component 
                            :component="'heroicon-o-' . $metric['icon']"
                            class="w-6 h-6 text-primary"
                        />
                    </div>
                </div>
                <p class="mt-4 text-2xl font-semibold text-foreground">{{ $metric['value'] }}</p>
                <div class="mt-4 flex items-center">
                    @if($metric['change']['trend'] === 'up')
                        @svg('heroicon-s-arrow-trending-up', 'w-4 h-4 text-green-500')
                    @else
                        @svg('heroicon-s-arrow-trending-down', 'w-4 h-4 text-red-500')
                    @endif
                    <span class="ml-2 text-sm font-medium {{ $metric['change']['trend'] === 'up' ? 'text-green-500' : 'text-red-500' }}">
                        {{ abs($metric['change']['value']) }}%
                    </span>
                    <span class="ml-2 text-sm text-muted-foreground">vs previous period</span>
                </div>
            </div>
        @endforeach
    </div>
</div>
