<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Website</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
{{-- this is body content --}}
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="text-2xl font-bold text-blue-600">MyWebsite</div>
                <div class="flex space-x-6">
                    <a href="#home" onclick="showPage('home')" class="text-gray-700 hover:text-blue-600 transition">Home</a>
                    <a href="#blog" onclick="showPage('blog')" class="text-gray-700 hover:text-blue-600 transition">Blog</a>
                    <a href="#contact" onclick="showPage('contact')" class="text-gray-700 hover:text-blue-600 transition">Contact</a>
                    <a href="#login" onclick="showPage('login')" class="text-gray-700 hover:text-blue-600 transition">Login</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Home Page -->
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

    <!-- Blog Page -->
    <div id="blog" class="page hidden">
        <div class="max-w-6xl mx-auto px-4 py-16">
            <h1 class="text-4xl font-bold text-gray-800 mb-12 text-center">Our Blog</h1>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="h-48 bg-gradient-to-r from-blue-400 to-blue-600"></div>
                    <div class="p-6">
                        <span class="text-sm text-blue-600 font-semibold">Technology</span>
                        <h3 class="text-xl font-bold mt-2 mb-3">Getting Started with Web Development</h3>
                        <p class="text-gray-600 mb-4">Learn the basics of HTML, CSS, and JavaScript to start your web development journey.</p>
                        <a href="#" class="text-blue-600 hover:text-blue-700 font-semibold">Read More →</a>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="h-48 bg-gradient-to-r from-purple-400 to-purple-600"></div>
                    <div class="p-6">
                        <span class="text-sm text-purple-600 font-semibold">Design</span>
                        <h3 class="text-xl font-bold mt-2 mb-3">Modern UI/UX Principles</h3>
                        <p class="text-gray-600 mb-4">Discover the key principles that make user interfaces intuitive and beautiful.</p>
                        <a href="#" class="text-purple-600 hover:text-purple-700 font-semibold">Read More →</a>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="h-48 bg-gradient-to-r from-green-400 to-green-600"></div>
                    <div class="p-6">
                        <span class="text-sm text-green-600 font-semibold">Business</span>
                        <h3 class="text-xl font-bold mt-2 mb-3">Growing Your Online Presence</h3>
                        <p class="text-gray-600 mb-4">Essential strategies to build and expand your digital footprint effectively.</p>
                        <a href="#" class="text-green-600 hover:text-green-700 font-semibold">Read More →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Page -->
    <div id="contact" class="page hidden">
        <div class="max-w-4xl mx-auto px-4 py-16">
            <h1 class="text-4xl font-bold text-gray-800 mb-8 text-center">Contact Us</h1>
            
            <div class="grid md:grid-cols-2 gap-8">
                <div class="bg-white p-8 rounded-lg shadow-md">
                    <h2 class="text-2xl font-bold mb-6">Get in Touch</h2>
                    <form onsubmit="handleContact(event)">
                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2">Name</label>
                            <input type="text" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" placeholder="Your name">
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2">Email</label>
                            <input type="email" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" placeholder="your@email.com">
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2">Message</label>
                            <textarea required rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" placeholder="Your message"></textarea>
                        </div>
                        <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition">Send Message</button>
                    </form>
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

    <!-- Login Page -->
    <div id="login" class="page hidden">
        <div class="max-w-md mx-auto px-4 py-16">
            <div class="bg-white p-8 rounded-lg shadow-md">
                <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Login</h1>
                <form onsubmit="handleLogin(event)">
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">Email</label>
                        <input type="email" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" placeholder="your@email.com">
                    </div>
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">Password</label>
                        <input type="password" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" placeholder="••••••••">
                    </div>
                    <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition font-semibold">Login</button>
                </form>
                <div class="mt-6 text-center">
                    <p class="text-gray-600">Don't have an account? <a href="#register" onclick="showPage('register')" class="text-blue-600 hover:text-blue-700 font-semibold">Register</a></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Register Page -->
    <div id="register" class="page hidden">
        <div class="max-w-md mx-auto px-4 py-16">
            <div class="bg-white p-8 rounded-lg shadow-md">
                <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Register</h1>
                <form onsubmit="handleRegister(event)">
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">Full Name</label>
                        <input type="text" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" placeholder="John Doe">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">Email</label>
                        <input type="email" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" placeholder="your@email.com">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">Password</label>
                        <input type="password" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" placeholder="••••••••">
                    </div>
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">Confirm Password</label>
                        <input type="password" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" placeholder="••••••••">
                    </div>
                    <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition font-semibold">Register</button>
                </form>
                <div class="mt-6 text-center">
                    <p class="text-gray-600">Already have an account? <a href="#login" onclick="showPage('login')" class="text-blue-600 hover:text-blue-700 font-semibold">Login</a></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 mt-16">
        <div class="max-w-6xl mx-auto px-4 text-center">
            <p>&copy; 2025 MyWebsite. All rights reserved.</p>
        </div>
    </footer>

    <script>
        function showPage(pageId) {
            const pages = document.querySelectorAll('.page');
            pages.forEach(page => page.classList.add('hidden'));
            document.getElementById(pageId).classList.remove('hidden');
            window.scrollTo(0, 0);
        }

        function handleContact(e) {
            e.preventDefault();
            alert('Message sent successfully!');
            e.target.reset();
        }

        function handleLogin(e) {
            e.preventDefault();
            alert('Login successful!');
            showPage('home');
        }

        function handleRegister(e) {
            e.preventDefault();
            alert('Registration successful!');
            showPage('login');
        }
    </script>
</body>
</html>