@extends('frontend.layouts.main')

@section('content')
    <div id="home" class="page">
        <div class="max-w-6xl mx-auto px-4 py-16">
            <div class="text-center mb-16">
                <h1 class="text-5xl font-bold text-gray-800 mb-4">Welcome to MyWebsite</h1>
                <p class="text-xl text-gray-600 mb-8">Your trusted partner for amazing solutions</p>
                <button onclick="showPage('contact')" class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 transition">Get Started</button>
            </div>

            <div class="grid md:grid-cols-3 gap-8 mt-16">
                <div class="bg-white p-8 rounded-lg shadow-md text-center">
                    <div class="text-4xl mb-4">🚀</div>
                    <h3 class="text-xl font-bold mb-2">Fast Performance</h3>
                    <p class="text-gray-600">Lightning-fast loading times for the best user experience</p>
                </div>
                <div class="bg-white p-8 rounded-lg shadow-md text-center">
                    <div class="text-4xl mb-4">🔒</div>
                    <h3 class="text-xl font-bold mb-2">Secure</h3>
                    <p class="text-gray-600">Top-notch security to protect your data</p>
                </div>
                <div class="bg-white p-8 rounded-lg shadow-md text-center">
                    <div class="text-4xl mb-4">💡</div>
                    <h3 class="text-xl font-bold mb-2">Innovative</h3>
                    <p class="text-gray-600">Cutting-edge solutions for modern problems</p>
                </div>
            </div>
        </div>
    </div>
@endsection