<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <script src="https://cdn.tailwindcss.com"></script>

    <title>Register</title>
</head>
<body class="flex min-h-full flex-col px-6 py-12 lg:px-8 mt-10">
    <div class="mt-20 text-center">
        <h1 class="text-2xl font-bold text-gray-900">Register</h1>
    </div>

    <div class="mt-6 sm:mx-auto sm:w-full sm:max-w-lg">
        <a href="/"
          class="flex items-center gap-2 font-semibold sm:text-sm/6 text-blue-600 hover:text-blue-500 dark:text-indigo-400 dark:hover:text-blue-300">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
              stroke-width="1.5" stroke="currentColor" class="size-6">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
          </svg>
          Back Home
        </a>
    </div>

    <div class="mt-6 sm:mx-auto sm:w-full sm:max-w-lg bg-white shadow-lg rounded-lg p-6">
        <form action="" method="">
            <label class="block text-sm font-medium text-gray-900 mt-2">Email</label>
            <input 
                type="email"
                name="email"
                placeholder="Enter your email"
                class="mt-2 block w-full rounded-md 
                bg-white px-3 py-1.5 
                text-base text-gray-900 
                outline outline-1 outline-gray-400 
                placeholder:text-gray-400 
                hover:outline-blue-600 focus:outline-2 focus:outline-blue-600 
                sm:text-sm leading-6"
            />

            <label class="block text-sm font-medium text-gray-900 mt-4">Role</label>
            <select 
                name="name"
                class="mt-2 block w-full rounded-md 
                bg-white px-3 py-1.5 
                text-base text-gray-900 
                outline outline-1 outline-gray-400 
                hover:outline-blue-600 focus:outline-2 focus:outline-blue-600 
                sm:text-sm leading-6"
            >
                <option value="" disabled selected>Select an option</option>
                <option value="option1">Student</option>
                <option value="option2">IOJ Coordinator</option>
                <option value="option3">Company</option>
            </select>

            <label class="block text-sm font-medium text-gray-900 mt-4">Password</label>
            <input 
                type="email"
                name="password"
                placeholder="Enter your password"
                class="mt-2 block w-full rounded-md 
                bg-white px-3 py-1.5 
                text-base text-gray-900 
                outline outline-1 outline-gray-400 
                placeholder:text-gray-400 
                hover:outline-blue-600 focus:outline-2 focus:outline-blue-600 
                sm:text-sm leading-6"
            />

            <button type="submit" class="mt-6 w-full rounded-md bg-blue-600 px-3 py-1.5 text-white hover:bg-indigo-500">Register</button>
        </form>

        <div class="mt-4 text-center">
            <p class="text-gray-600">Already have an account?</p>
            <a  href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-500 dark:hover:text-blue-300">Login</a>
        </div>
    </div>
</body>
</html>