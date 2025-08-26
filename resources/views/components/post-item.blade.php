<div>
    <div
        class="flex bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-200 dark:border-gray-700 space-y-3 mt-3">
        <div class="p-5 flex-1">
            <a href="{{ route('post.show', [
            'username'=> $post->user->username,
            $post->slug
            ])}}">
            <h5 class="mb-2 text-2xl font-bold tracking-tight text-black">
                {{ $post->title }}
            </h5>
            <div class="font-normal text-gray-900 dark:text-gray-900">
                {{ Str::words($post->content, 20) }}
            </div>
            <x-primary-button class="mt-4 flex">
                Read more ➡️
            </x-primary-button>
            </a>
        </div>

        <a href="#" class="p-3">
            <img src="{{ $post->imageUrl() }}" alt=""  class="max-w-64 max-h-64 object-cover rounded-r-lg"/>
        </a>
    </div>

</div>