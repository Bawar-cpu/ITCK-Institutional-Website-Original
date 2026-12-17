<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center h-screen">

    <div class="w-full max-w-md bg-white shadow-lg rounded-lg p-8">

        <h2 class="text-2xl font-semibold text-center mb-6">User Registration</h2>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            {{-- Name --}}
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">Full Name</label>
                <input type="text" name="name" required
                       class="w-full px-3 py-2 border rounded-lg focus:ring focus:ring-blue-300">
            </div>

            {{-- Email --}}
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">Email</label>
                <input type="email" name="email" required
                       class="w-full px-3 py-2 border rounded-lg focus:ring focus:ring-blue-300">
            </div>

            {{-- Phone --}}
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">Phone Number</label>
                <input type="text" name="phone"
                       class="w-full px-3 py-2 border rounded-lg focus:ring focus:ring-blue-300">
            </div>

            {{-- Password --}}
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">Password</label>
                <input type="password" name="password" required
                       class="w-full px-3 py-2 border rounded-lg focus:ring focus:ring-blue-300">
            </div>

            {{-- Confirm Password --}}
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">Confirm Password</label>
                <input type="password" name="password_confirmation" required
                       class="w-full px-3 py-2 border rounded-lg focus:ring focus:ring-blue-300">
            </div>

            {{-- Submit --}}
            <button type="submit"
                    class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 transition">
                Register Account
            </button>

        </form>

    </div>

</body>
</html>
