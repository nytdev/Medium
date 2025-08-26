<x-app-layout>
    <div class="py-3">
        <div class="max-w-5xl mx-auto px-8 ">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl ">
                <div class="p-4 text-gray-900">
                    <x-category-tabs/>
                </div>
            </div>
        </div>
        <div class="max-w-5xl mx-auto px-8 overflow-hidden">
            <div class="max-w-5xl mx-auto px-8 overflow-hidden">
                <div class="p-2">
                    @forelse ($posts as $post)
                        <x-post-item :post="$post"></x-post-item>
                    @empty
                        <div class="text-center text-gray-400 py-14">No Posts Found</div>
                    @endforelse
                </div>
                {{$posts->links()}}
            </div>
        </div>
</x-app-layout>