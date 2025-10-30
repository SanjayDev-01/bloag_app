<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit our  Post</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('posts.update', $post) }}" class="space-y-6"  enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div>
                            <x-input-label for="title" value="Title" />
                            <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $post->title)" required autofocus />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>
                                
                        <div>
     <!-- Current Image Preview -->
                        <div class="mt-4">
                            <x-input-label value="Current Image" />
                            @if ($post->image)
                                <img src="{{ asset('storage/' . $post->image) }}" alt="Post Image" class="w-48 h-auto mt-2 rounded shadow">
                            @else
                                <p class="text-gray-500 mt-2">No image uploaded yet.</p>
                            @endif
                        </div>

                        <!-- Upload New Image -->
                        <div class="mt-4">
                            <x-input-label for="image" value="Replace Image" />
                            <input id="image" name="image" type="file" class="mt-1 block w-full" />
                            <x-input-error :messages="$errors->get('image')" class="mt-2" />
                        </div>

                        </div>
                        <div>
                            <x-input-label for="body" value="Body" />
                            <textarea id="body" name="body" rows="10" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('body', $post->body) }}</textarea>
                            <x-input-error :messages="$errors->get('body')" class="mt-2" />
                        </div>

                        <div class="flex items-center">
                            <input id="published" name="published" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" {{ old('published', $post->published_at) ? 'checked' : '' }}>
                            <label for="published" class="ml-2 text-sm text-gray-600">Publish now</label>
                        </div>

                        <div>
                            <x-primary-button>submit</x-primary-button>
                            <a href="{{ route('posts.index') }}" class="ml-2 text-gray-600 hover:text-gray-900">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
