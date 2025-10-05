
@props(['title', 'action', 'link'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Log In</title>
    @vite(['resources/js/app.js', 'resources/css/app.css'])
</head>
<body>
    <div class="flex justify-center items-center flex-col max-w-sm mx-auto mt-20">
        <h3 class="font-bold text-2xl text-gray-600 mb-6">
            <span class="text-blue-500">{{ $title }}</span>
            Log In
        </h3>

        <form class="mx-auto w-full" method="POST" action="/{{ $action }}">
            @csrf
            <div class="mb-4">
                <label for="email" class="block mb-2 text-sm font-medium text-gray-900 ">Your email</label>
                <input type="email" id="email" name="email" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="name@flowbite.com" required />
            </div>
            @error('email')
                <span class="italic text-sm text-red-500">{{$message}}</span>
            @enderror
            <div class="mb-2">
                <label for="password" class="block mb-2 text-sm font-medium text-gray-900 ">Your password</label>
                <input type="password" id="password" name="password" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required />
            </div>
            @error('password')
                <span class="mt-2 italic text-sm text-red-500">{{$message}}</span>
            @enderror
            <a href="/{{ $link }}" class="block text-blue-400 underline mb-3">Login as {{ $title == "Admin" ? "Doctor" : "Admin"  }}?</a>
            <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Log In</button>
        </form>

    </div>
<script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>

</body>
</html>