        @extends('frontend.layouts.main')
        @section('content')

            <div>
                <div class="max-w-6xl mx-auto px-4 py-16">
                    <h1 class="text-4xl font-bold text-gray-800 mb-12 text-center">Our Blog</h1>
                    
<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
    @foreach ($blogs as $bg)
        <div class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col h-full">
            <!-- Image -->
            <div class="h-48 bg-gradient-to-r from-blue-400 to-blue-600">
                <img src="{{ asset('storage/' . $bg->image) }}" 
                     alt="Blog Image" 
                     class="w-full h-full object-cover">
            </div>

            <!-- Content -->
            <div class="p-6 flex flex-col flex-grow">
                <span class="text-sm text-green-500 font-semibold">{{ $bg->user->name }}</span>
                <h3 class="text-xl font-bold mt-2 mb-3 text-gray-800 line-clamp-2">{{ $bg->title }}</h3>
                <p class="text-gray-600 mb-4 flex-grow line-clamp-3">{{ $bg->body }}</p>

                <a href="#" 
                   class="text-blue-600 hover:text-blue-700 font-semibold mt-auto">
                   Read More →
                </a>
            </div>
        </div>
    @endforeach
</div>
<div class="mt-8">
    {{ $blogs->links() }}
</div>

                </div>
            </div>
            
        @endsection