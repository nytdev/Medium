<x-app-layout>
    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class=" max-h-11/12 bg-white overflow-hidden shadow-sm sm:rounded-lg px-8 text-6xl">

                {{-- Title --}}
                <h1 class="mb-2 text-2xl font-bold tracking-tight text-black mt-4">{{ $post->title }}</h1>

                {{-- User Avatar --}}
                <div class="flex gap-6 mb-2 mt-8">
                    @if ($post->user->image)
                        <img src=" {{ $post->user->imageUrl() }}" alt="{{ $post->user->name }}"
                            class="w-15 h-15 rounded-full">
                    @else
                        <img src="https://ctmirror.org/wp-content/uploads/2021/01/dummy-man-570x570-1.png"
                            alt="If no image fetch" class="w-12 h-12 rounded-full">
                    @endif

                    {{-- User Info --}}
                    <div>
                        <div class="flex gap-1 text-sm">
                            <h3>{{ $post->user->name}}</h3>
                            <a href="" class="text-emerald-800 font-bold">Follow</a>
                        </div>
                        <div class="flex gap-2 text-gray-500 text-sm">
                            {{ $post->readTime() }} min read
                            &middot;
                            {{ $post->created_at->format('M d, Y')}}
                        </div>
                    </div>
                </div>

                {{-- Like Section --}}
                <div class="mt-4 py-4 border-t-1 border-b-1 border-gray-300 flex justify-start
                ">
                <x-clap-button></x-clap-button>
                </div>

                {{-- Content --}}
                <div class="mt-2">
                    <img src="{{ $post->imageUrl() }}" alt="{{ $post->title }}" class="w-full">
                </div>

                <div class="mt-4 mb-8 text-2xl">
                    {{ $post->content }}
                </div>

                <div class="mt-8 mb-9 text-sm">
                    <span class="px-4 py-2 bg-gray-200 rounded-xl">{{ $post->category->name}}</span>
                </div>

                {{-- Like Section --}}
                <div class="mt-4 py-4 border-t-1 border-b-1 border-gray-300 flex justify-start">
                    <x-clap-button></x-clap-button>
                </div>

            </div>
        </div>
</x-app-layout>