<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <script src="https://cdn.tailwindcss.com"></script>

    <title>iOJT</title>
</head>
<body class="min-h-screen flex flex-col">
    <header class="bg-white shadow">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-black">iOJT</h1>
            <nav class="space-x-10">
                <a href="{{ route('login') }}" class="text-gray-600 hover:text-blue-600 font-medium">Login</a>
                <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Register</a>
            </nav>
        </div>
    </header>

    <main class="flex-1 mt-16">
        <section class="container mx-auto text-center px-6 py-6">
            <h1 class="text-5xl font-bold mb-6 mt-6">Welcome to iOJT</h1>
            <p class="max-w-2xl mx-auto mb-8 text-gray-600">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Maiores temporibus reiciendis sunt? Dolore, blanditiis architecto ad voluptatem consequatur suscipit in porro mollitia quaerat autem, impedit quae quas cupiditate reiciendis ullam!</p> 
            <button class="border border-blue-500 rounded-full text-blue-500 hover:bg-blue-500 hover:text-white transition px-12 py-4">Get Started</button>
        </section>

        <section class="container mx-auto px-6 py-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="flex items-center gap-4 w-full md:max-w-xl mx-auto p-6 rounded-xl shadow-md text-left">
                    <!-- Icon -->
                    <div class="w-10 h-10 flex-shrink-0 text-blue-500">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" 
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                d="M5 13l4 4L19 7" />
                        </svg>
                    </div>

                    <!-- Text -->
                    <div class="flex flex-col justify-center">
                        <h2 class="font-bold text-lg">Feature 1</h2>
                        <p class="text-gray-600">
                            Lorem ipsum dolor sit amet, consectetur adipisicing elit.
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-4 w-full md:max-w-xl mx-auto p-6 rounded-xl shadow-md text-left">
                    <!-- Icon -->
                    <div class="w-10 h-10 flex-shrink-0 text-blue-500">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" 
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                d="M5 13l4 4L19 7" />
                        </svg>
                    </div>

                    <!-- Text -->
                    <div class="flex flex-col justify-center">
                        <h2 class="font-bold text-lg">Feature 1</h2>
                        <p class="text-gray-600">
                            Lorem ipsum dolor sit amet, consectetur adipisicing elit.
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-4 w-full md:max-w-xl mx-auto p-6 rounded-xl shadow-md text-left">
                    <!-- Icon -->
                    <div class="w-10 h-10 flex-shrink-0 text-blue-500">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" 
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                d="M5 13l4 4L19 7" />
                        </svg>
                    </div>

                    <!-- Text -->
                    <div class="flex flex-col justify-center">
                        <h2 class="font-bold text-lg">Feature 1</h2>
                        <p class="text-gray-600">
                            Lorem ipsum dolor sit amet, consectetur adipisicing elit.
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-4 w-full md:max-w-xl mx-auto p-6 rounded-xl shadow-md text-left">
                    <!-- Icon -->
                    <div class="w-10 h-10 flex-shrink-0 text-blue-500">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" 
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                d="M5 13l4 4L19 7" />
                        </svg>
                    </div>

                    <!-- Text -->
                    <div class="flex flex-col justify-center">
                        <h2 class="font-bold text-lg">Feature 1</h2>
                        <p class="text-gray-600">
                            Lorem ipsum dolor sit amet, consectetur adipisicing elit.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-blue-800 text-gray-300">
        <div class="container mx-auto px-6 py-6 text-center">
            <p>&copy2026 Website iOJT, All rights reserved</p>
        </div>
    </footer>
</body>
</html>