<x-dynamic-component :component="$getFieldWrapperView()" :id="$getId()" :label="$getLabel()" :label-sr-only="$isLabelHidden()" :helper-text="$getHelperText()"
    :hint="$getHint()" :hint-action="$getHintAction()" :hint-color="$getHintColor()" :hint-icon="$getHintIcon()" :required="$isRequired()" :state-path="$getStatePath()">
    <div x-data="{
        state: $wire.entangle('{{ $getStatePath() }}').defer,
        open: false
    }" class="relative w-fit">
        <div
            class="flex items-center border border-gray-300 dark:border-gray-700 rounded-lg overflow-hidden shadow-sm bg-white dark:bg-gray-800">
            @foreach (range(0, 4) as $i)
                <button type="button" x-on:click="state = '{{ $i }}'; open = false"
                    :class="state == '{{ $i }}' ? 'bg-primary-600 text-white' :
                        'bg-white text-gray-700 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700'"
                    class="px-4 py-2 text-sm font-medium border-r border-gray-300 dark:border-gray-700 focus:outline-none transition-colors">
                    {{ $i }}
                </button>
            @endforeach

            <button type="button" @click="open = !open"
                :class="state >= 5 ? 'bg-primary-600 text-white' :
                    'bg-white text-gray-700 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700'"
                class="px-4 py-2 text-sm font-medium flex items-center gap-1 transition-colors h-full focus:outline-none">
                <span x-text="state >= 5 ? state : '5'"></span>
                <svg :class="state >= 5 ? 'text-white' : 'text-gray-500'" class="w-3 h-3" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>
        </div>

        <div x-show="open" x-cloak @click.away="open = false" x-transition:enter="transition ease-out duration-100"
            x-transition:enter-start="transform opacity-0 scale-95"
            x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75"
            x-transition:leave-start="transform opacity-100 scale-100"
            x-transition:leave-end="transform opacity-0 scale-95"
            class="absolute right-0 top-full mt-1 z-50 min-w-[5rem] bg-white dark:bg-gray-800 rounded-md shadow-lg border border-gray-200 dark:border-gray-700 max-h-48 overflow-y-auto">
            @foreach (range(5, 20) as $i)
                <button type="button" @click="state = '{{ $i }}'; open = false"
                    class="block w-full text-left px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none"
                    :class="state == '{{ $i }}' ?
                        'bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400' :
                        'text-gray-700 dark:text-gray-200'">
                    {{ $i }}
                </button>
            @endforeach
        </div>
    </div>
</x-dynamic-component>
