<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Posts</h2>
            @auth
                <a href="{{ route('posts.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                    + New Post
                </a>
            @endauth
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 rounded border border-green-200 bg-green-50 text-green-800 p-3">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @forelse ($posts as $post)
                        <article class="mb-6 pb-6 border-b last:border-b-0 last:mb-0 last:pb-0">

              @if ($post->image)
                                <img src="{{ asset('storage/' . $post->image) }}" alt="Post Image" class="w-48 h-auto mt-2 rounded shadow">
                            @else
                                <p class="text-gray-500 mt-2">No image uploaded yet.</p>
                            @endif

                            <h3 class="text-2xl font-bold">
            

                                <a href="" class="text-indigo-700 hover:underline">
                                    {{ $post->title }}
                                </a>
                            </h3>
                            <p class="text-sm text-gray-500">
                                By {{ $post->user->name ?? 'Unknown' }} • {{ $post->created_at->diffForHumans() }}
                                @if($post->published_at)
                                    • Published
                                @else
                                    • Draft
                                @endif
                            </p>
                            <p class="mt-2 text-gray-700">{{ \Illuminate\Support\Str::limit(strip_tags($post->body), 200) }}</p>

                            @auth
                                @if (auth()->id() === $post->user_id)
                                    <div class="mt-3 flex gap-3">
                                        <a href="{{ route('posts.edit', $post) }}" class="text-sm text-indigo-600 hover:underline">Edit</a>
                                        <form method="POST" action="{{ route('posts.destroy', $post) }}" onsubmit="return confirm('Delete this post?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-sm text-red-600 hover:underline">Delete</button>
                                        </form>
                                    </div>
                                @endif
                            @endauth
                        </article>
                    @empty
                        <p>No posts yet.</p>
                    @endforelse

                    <div class="mt-6">
                        {{ $posts->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
