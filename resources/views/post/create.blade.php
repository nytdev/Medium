<x-app-layout>
    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg px-8">

                <form action="{{ route('post.store') }}" enctype="multipart/form-data" method="post">
                    @csrf
                    {{-- @dump($errors) --}}

                    {{-- Image --}}
                    <div class="mt-4">
                        <x-input-label for="image" :value="__('Image ')" />
                        <x-text-input
                            class="block w-full h-auto mt-4 text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none white:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400"
                            type="file" id="image" name="image" :value="old('image')" autofocus />
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-900" id="image">SVG, PNG, JPG or
                            GIF
                            (MAX. 800x400px).</p>
                        <x-input-error class="mt-2" :messages="$errors->get('image')" />
                    </div>

                    {{-- Category --}}
                    <div class="mt-4">
                        <x-input-label for="category_id" :value="__('Category')" />
                        <select id="category_id" name="category_id"
                            class="block w-full mt-4 h-10 text-sm text-gray-900 rounded-lg cursor-pointer bg-gray-50 dark:text-black-900 focus:outline-none white:bg-gray-700 border border-gray-500">
                            <option value="">Select a Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                    {{$category->name}}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('category_id')" />
                    </div>

                    {{-- Title --}}
                    <div class="mt-4">
                        <x-input-label for="title" :value="__('Title')" />
                        <x-text-input id="title" title="title" type="text" name="title"
                            class="mt-4 block h-10 max-h-40 w-full border border-gray-500"
                            :value="old('title')"></x-text-input>
                        <x-input-error class="mt-2" :messages="$errors->get('title')" />
                    </div>

                    {{-- Content --}}
                    <div class="mt-4 mb-4">
                        <x-input-label for="content" :value="__('Content')" />
                        <x-input-textarea id="content" content="content" type="text" name="content"
                            :value="old('content')"
                            class="mt-4 block m-h-90 w-full border border-gray-500"></x-text-input>
                            <x-input-error class="mt-2" :messages="$errors->get('content')" />
                    </div>

                    <x-primary-button class=" my-6">
                        Submit
                    </x-primary-button>
                </form>
            </div>
        </div>
</x-app-layout>