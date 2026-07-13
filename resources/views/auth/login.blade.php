<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aplikasi Kehadiran Karyawan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="w-full max-w-sm bg-white p-8 rounded-xl shadow border border-gray-200">
        <h1 class="text-2xl font-bold text-center text-blue-600 mb-1">Kehadiran Karyawan</h1>
        <p class="text-center text-sm text-gray-500 mb-6">Silakan login untuk melanjutkan</p>

        <x-flash-message />

        <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block mb-1 text-sm font-medium text-gray-900">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label class="block mb-1 text-sm font-medium text-gray-900">Password</label>
                <input type="password" name="password" required
                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div class="flex items-center">
                <input id="remember" type="checkbox" name="remember" class="w-4 h-4 border-gray-300 rounded">
                <label for="remember" class="ms-2 text-sm text-gray-600">Ingat saya</label>
            </div>
            <button type="submit" class="w-full text-white bg-blue-600 hover:bg-blue-700 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                Masuk
            </button>
        </form>

        <div class="mt-6 text-xs text-gray-400 text-center">
            Demo Admin: admin@gmail.com / password
        </div>
    </div>
</body>
</html>
