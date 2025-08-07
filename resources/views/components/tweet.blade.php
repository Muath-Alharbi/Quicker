@props([
    'tweet',
    'profileUser',
])

<div class="card">
    {{-- Tweet Content --}}
    <div class="card-body py-4 px-9">
        <p>{{ $tweet->content }}</p>
    </div>

    {{-- Actions Row --}}
    <div class="card-actions p-4 flex justify-between items-center" dir="ltr">
        {{-- Profile on far left --}}
        <div class="flex items-center">
            <a class="flex items-center gap-2 btn btn-text" href="{{ route('profile', $tweet->user->id) }}">
                <div class="avatar">
                    <div class="size-8 rounded-full">
                        <img src="/storage/{{ $tweet->user->avatar }}" alt="avatar"/>
                    </div>
                </div>
                <div>{{ $tweet->user->name }}</div>
            </a>
        </div>

        {{-- Empty middle space --}}
        <div class="flex-1"></div>

        {{-- Action buttons on far right --}}
        <div class="flex items-center gap-4">
            {{-- Dislikes --}}
            <div>
                <livewire:like-dislike :tweet="$tweet" />
            </div>
            {{-- Comment Button --}}
            <div>
                @if (request()->routeIs('home'))
                    <a href="{{ route('tweet.view', $tweet->baseTweet->id) }}" class="btn btn-text flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                             class="icon icon-tabler icons-tabler-outline icon-tabler-message-circle">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path
                                d="M3 20l1.3 -3.9c-2.324 -3.437 -1.426 -7.872 2.1 -10.374c3.526 -2.501 8.59 -2.296 11.845 .48c3.255 2.777 3.695 7.266 1.029 10.501c-2.666 3.235 -7.615 4.215 -11.574 2.293l-4.7 1"/>
                        </svg>
                        <span class="hidden sm:inline"></span>
                    </a>
                @else
                    <button onclick="document.querySelector(`input[name='parent_tweet_id']`).value = {{ $tweet->id }}"
                            class="btn btn-text flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                             class="icon icon-tabler icons-tabler-outline icon-tabler-message-circle">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path
                                d="M3 20l1.3 -3.9c-2.324 -3.437 -1.426 -7.872 2.1 -10.374c3.526 -2.501 8.59 -2.296 11.845 .48c3.255 2.777 3.695 7.266 1.029 10.501c-2.666 3.235 -7.615 4.215 -11.574 2.293l-4.7 1"/>
                        </svg>
                        <span class="hidden sm:inline"></span>
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Replies Section (Only on tweet.view page) --}}
@if (request()->routeIs('tweet.view'))
    <div class="ms-6 ps-2 border-s-2 border-grey-100 space-y-2">
        @foreach ($tweet->childTweets as $childTweet)
            <x-tweet :tweet="$childTweet" />
        @endforeach
    </div>
@endif