<x-layouts.app :hideTweetBar="true">

    <div class="flex justify-center items-center space-x-6 h-screen">
        <h3 class="text-3xl font-semibold" style="color: #757940;">{{ $profileUser->name }}</h3>
        <img src="/storage/{{ $profileUser->avatar }}" alt="avatar" class="h-20 w-20 rounded-full"/>
    </div>


</x-layouts.app>