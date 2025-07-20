<div>
    <form wire:submit="updateTeam">
        <div class="space-y-4">
            <div>
                <label for="team" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Select Team</label>
                <select wire:model="teamId" id="team" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 shadow-sm focus:border-primary focus:ring-primary sm:text-sm">
                    @foreach($teams as $team)
                        <option value="{{ $team->id }}">{{ $team->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                    Switch Team
                </button>
            </div>
        </div>
    </form>
</div>
