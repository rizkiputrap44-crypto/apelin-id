<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Apelin.ID - Login</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
<style>
@keyframes fadeInUp { from {opacity:0; transform:translateY(20px);} to {opacity:1; transform:translateY(0);} }
.animate-fadeInUp { animation: fadeInUp 0.8s ease-in-out; }
.glow { box-shadow: 0 0 20px rgba(99,102,241,0.6); }
body { background: linear-gradient(135deg,#0f172a,#1e1b4b,#312e81); font-family:'Inter',sans-serif; min-height:100vh;}
</style>
</head>
<body class="text-gray-100 flex items-center justify-center min-h-screen">

<div class="w-full max-w-md bg-indigo-900/80 rounded-2xl shadow-xl p-8 animate-fadeInUp">
    <h1 class="text-3xl font-bold mb-6 text-center">Apelin.ID</h1>
    <p class="text-center mb-8 text-gray-200">Masukkan username & password Anda untuk memulai absensi.</p>

    @if(session('error'))
        <div class="bg-red-600 text-white px-4 py-2 rounded mb-4 text-center">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.post') }}" class="space-y-6">
        @csrf
        <div class="relative">
            <input type="text" name="username" placeholder="Username" required
                class="w-full px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-400 text-gray-900">
        </div>

        <div class="relative">
            <input type="password" name="password" placeholder="Password" id="password" required
                class="w-full px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-400 text-gray-900">
            <button type="button" id="togglePassword" class="absolute right-3 top-3 text-gray-600 hover:text-gray-900">
                <i class="bx bx-show text-xl"></i>
            </button>
        </div>

        <button type="submit"
            class="w-full px-4 py-3 bg-gradient-to-r from-indigo-600 to-indigo-500 hover:from-indigo-500 hover:to-indigo-400 text-white font-semibold rounded-xl shadow-lg glow transition transform hover:scale-105 flex items-center justify-center space-x-2">
            <i class="bx bx-log-in text-2xl"></i>
            <span>Login</span>
        </button>
    </form>

    <p class="mt-6 text-center text-gray-300 text-sm">© 2025 Rizki Putra Pratama</p>
</div>

<script>
const togglePassword = document.getElementById('togglePassword');
const password = document.getElementById('password');
togglePassword.addEventListener('click', () => {
    if(password.type === "password") {
        password.type = "text";
        togglePassword.innerHTML = '<i class="bx bx-hide text-xl"></i>';
    } else {
        password.type = "password";
        togglePassword.innerHTML = '<i class="bx bx-show text-xl"></i>';
    }
});
</script>
</body>
</html>
