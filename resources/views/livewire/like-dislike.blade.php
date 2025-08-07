<div class="flex gap-2 items-center">
    {{-- Like Button --}}

    {{-- Dislike Button --}}
    @auth
        <button wire:click="react(false)" class="group transition duration-300 ease-in-out flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="transition-all duration-300 group-hover:scale-110
                        {{ $userReaction === 0 ? 'text-red-500 scale-110' : 'text-gray-600 hover:text-red-500' }}">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path
                    d="M17 14v-8a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v7a1 1 0 0 1 -1 1h-3a4 4 0 0 0 -4 4v1a2 2 0 0 1 -4 0v-5H7a2 2 0 0 1 -2-2l1-5a2 3 0 0 1 2-2h7a3 3 0 0 1 3 3" />
            </svg>
        </button>
        <span class="text-sm">{{ $dislikes }}</span>
        @endauth
        @auth
        <button wire:click="react(true)" class="group transition duration-300 ease-in-out flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="transition-all duration-300 group-hover:scale-110
                        {{ $userReaction === 1 ? 'text-blue-600 scale-110' : 'text-gray-600 hover:text-blue-600' }}">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path
                    d="M7 11v8a1 1 0 0 1 -1 1h-2a1 1 0 0 1 -1 -1v-7a1 1 0 0 1 1 -1h3a4 4 0 0 0 4 -4v-1a2 2 0 0 1 4 0v5h3a2 2 0 0 1 2 2l-1 5a2 3 0 0 1 -2 2h-7a3 3 0 0 1 -3 -3" />
            </svg>
        </button>
        <span class="text-sm">{{ $likes }}</span>
    @endauth

</div>