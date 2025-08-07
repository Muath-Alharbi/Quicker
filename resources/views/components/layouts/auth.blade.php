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
@keyframes soft-glow {
  0%, 100% {
    box-shadow: 0 0 8px #757940, 0 0 0 #757940;
  }
  50% {
    box-shadow: 0 0 16px #757940, 0 0 6px #757940;
  }
}

.animate-border {
  animation: soft-glow 3s ease-in-out infinite;
  border-radius: 1rem;
  will-change: box-shadow;

}

</style>


<x-layouts.default>
<div class="my-auto card px-4 py-16 max-w-sm self-center border-2 animate-border"
     style="border-color: #757940;">
<h1 class="font-bold text-4xl mb-8 text-center flex justify-center items-center gap-2" dir="ltr">
  <a href="{{ route('home') }}"
     class="shine-effect"
     role="link"
     aria-label="Go to homepage">
    <svg xmlns="http://www.w3.org/2000/svg"
         viewBox="0 0 24 24"
         fill="currentColor"
         width="100%"
         height="100%">
      <path fill-rule="evenodd"
            d="M14.615 1.595a.75.75 0 0 1 .359.852L12.982 9.75h7.268a.75.75 0 0 1 .548 1.262l-10.5 11.25a.75.75 0 0 1-1.272-.71l1.992-7.302H3.75a.75.75 0 0 1-.548-1.262l10.5-11.25a.75.75 0 0 1 .913-.143Z"
            clip-rule="evenodd" />
    </svg>
  </a>
  <span>Quicker</span>
</h1>
    <div>
      {{ $slot }}
    </div>
  </div>
</x-layouts.default>