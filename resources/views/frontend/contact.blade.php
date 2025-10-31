@extends('frontend.layouts.main')

@section('content')
<div>
    <div class="max-w-4xl mx-auto px-4 py-16">
        <h1 class="text-4xl font-bold text-gray-800 mb-8 text-center">Contact Us</h1>
        
        <div class="grid md:grid-cols-2 gap-8">
            <div class="bg-white p-8 rounded-lg shadow-md">
                <h2 class="text-2xl font-bold mb-6">Get in Touch</h2>
                
                <form action="{{ route('contact.send') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">Name</label>
                        <input type="text" name="name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" placeholder="Your name">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">Email</label>
                        <input type="email" name="email" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" placeholder="your@email.com">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">Message</label>
                        <textarea name="message" required rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" placeholder="Your message"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition">Send Message</button>
                </form>

                @if (session('success'))
                    <p class="mt-4 text-green-600 font-semibold">{{ session('success') }}</p>
                @endif
            </div>

            <div class="bg-white p-8 rounded-lg shadow-md">
                <h2 class="text-2xl font-bold mb-6">Contact Information</h2>
                <div class="space-y-4">
                    <div class="flex items-start">
                        <span class="text-2xl mr-4">📍</span>
                        <div>
                            <h3 class="font-semibold">Address</h3>
                            <p class="text-gray-600">123 Main Street, City, Country</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <span class="text-2xl mr-4">📞</span>
                        <div>
                            <h3 class="font-semibold">Phone</h3>
                            <p class="text-gray-600">+1 234 567 8900</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <span class="text-2xl mr-4">✉️</span>
                        <div>
                            <h3 class="font-semibold">Email</h3>
                            <p class="text-gray-600">contact@mywebsite.com</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <span class="text-2xl mr-4">🕐</span>
                        <div>
                            <h3 class="font-semibold">Business Hours</h3>
                            <p class="text-gray-600">Mon - Fri: 9:00 AM - 6:00 PM</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
