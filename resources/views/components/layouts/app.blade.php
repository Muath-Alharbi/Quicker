<style>
  @keyframes shine {
    0% {
      transform: translateX(-100%) rotate(25deg);
      opacity: 0;
    }

    50% {
      opacity: 1;
    }

    100% {
      transform: translateX(200%) rotate(25deg);
      opacity: 0;
    }
  }

  .shine-effect {
    position: relative;
    display: inline-block;
    width: 1.5em;
    height: 1.5em;
    color: #fcd34d;
    cursor: pointer;
    transition: color 0.3s ease, transform 0.3s ease;
    filter: drop-shadow(2px 2px 0 #facc15);
  }

  .shine-effect:hover {
    color: #fbbf24;
    transform: scale(1.05);
  }

  .shine-effect:focus-visible {
    outline: 2px solid #fbbf24;
    outline-offset: 2px;
  }
</style>


<x-layouts.default>
  <nav class="navbar bg-base-100 rounded-box shadow-base-300/20 shadow-sm sticky top-4 z-50 border-b-2" style="border-bottom-color: #757940;">
    <div class="flex flex-1 items-center justify-end gap-1" dir="ltr">
      <a href="{{ route('home') }}" class="shine-effect" role="link" aria-label="Go to homepage" >
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="100%" height="100%">
          <path fill-rule="evenodd"
            d="M14.615 1.595a.75.75 0 0 1 .359.852L12.982 9.75h7.268a.75.75 0 0 1 .548 1.262l-10.5 11.25a.75.75 0 0 1-1.272-.71l1.992-7.302H3.75a.75.75 0 0 1-.548-1.262l10.5-11.25a.75.75 0 0 1 .913-.143Z"
            clip-rule="evenodd" />
        </svg>
      </a>
      <span>Quicker</span>
    </div>
    <div class="navbar-end flex items-center gap-4">
      @if(Auth::check())
      <div class="dropdown relative inline-flex [--auto-close:inside] [--offset:8] [--placement:bottom-end]">
      <button id="dropdown-scrollable" type="button" class="dropdown-toggle flex items-center" aria-haspopup="menu"
        aria-expanded="false" aria-label="Dropdown">
        <div class="avatar">
        <div class="size-9.5 rounded-box">
          <img src="/storage/{{ Auth::user()->avatar }}" alt="avatar 1" />
        </div>
        </div>
      </button>
      <ul class="dropdown-menu dropdown-open:opacity-100 hidden min-w-60" role="menu" aria-orientation="vertical"
        aria-labelledby="dropdown-avatar">
        <li>
        <a class="dropdown-item" href="{{ route('profile', Auth::user()->id) }}">
          <span class="icon-[tabler--user]"></span>
          حسابي الشخصي
        </a>
        </li>
        <li class="dropdown-footer gap-2">
        <form method="post" action="{{ route('logout') }}" class="w-full">
          @csrf
          <button type="submit" class="btn btn-error btn-soft btn-block">
          <span class="icon-[tabler--logout]"></span>
          تسجيل خروج
          </button>
        </form>
        </li>
      </ul>
      </div>
    @else
      <a href="{{ route('login') }}">
      <button class="btn btn-text btn-square">
        <span class="icon-[tabler--login] size-6"></span>
      </button>
      </a>
    @endif
    </div>
  </nav>

  <div class="my-8 flex-1">
    {{ $slot }}
  </div>
  @auth
  <form method="post" action="{{ route('tweet.create') }}"
    class="border border-base-200 border-t-2 rounded-field sticky bottom-4 drop-shadow-2xl bg-base-100" style="border-top-color: #757940;">
    @csrf
    <input type="hidden" name="parent_tweet_id" value="{{ request()->tweet?->id }}" />
    <div class="textarea-floating">
      <textarea required class="textarea border-0 resize-none" placeholder="شارك افكارك" id="content"
        name="content"></textarea>
      <label class="textarea-floating-label" for="content">اكتب تغريدة</label>
    </div>
    <div class="p-2 pt-0">
      @error('content')
      <div>
      {{ $message }}
      </div>
    @enderror
      <button type="submit" class="btn btn-primary btn-square">
        <span class="icon-[tabler--send]"></span>
      </button>
    </div>
  </form> 
  @endauth
</x-layouts.default>
