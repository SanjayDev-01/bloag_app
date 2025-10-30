<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">New Post</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('posts.store') }}" class="space-y-6"  enctype="multipart/form-data" class="space-y-6">
                        @csrf

                        <div>
                            <x-input-label for="title" value="Title" />
                            <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title')" required autofocus />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>


                        
                         <div>
        <x-input-label for="image" value="Image" />
        <input id="image" name="image" type="file" class="mt-1 block w-full" required />
        <x-input-error :messages="$errors->get('image')" class="mt-2" />
    </div>
                        <div>
                            <x-input-label for="body" value="Body" />
                            <textarea id="body" name="body" rows="10" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('body') }}</textarea>
                            <x-input-error :messages="$errors->get('body')" class="mt-2" />
                        </div>

                        <div class="flex items-center">
                            <input id="published" name="published" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" {{ old('published') ? 'checked' : '' }}>
                            <label for="published" class="ml-2 text-sm text-gray-600">Publish now</label>
                        </div>

                        <div>
                            <x-primary-button>Save</x-primary-button>
                            <a href="{{ route('posts.index') }}" class="ml-2 text-gray-600 hover:text-gray-900">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
