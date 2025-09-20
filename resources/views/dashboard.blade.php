<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs" defer></script>
</head>
<body class="bg-blue-900 text-white font-sans">

    <!-- Sidebar -->
    <div x-data="{ open: false }" class="flex">
        <!-- Tombol menu -->
        <button @click="open = !open" class="p-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        <!-- Sidebar -->
        <div x-show="open" x-transition
             class="fixed top-0 left-0 w-64 h-full bg-blue-800 shadow-lg p-6">
            <h2 class="text-xl font-bold mb-6">Menu</h2>
            <ul>
                <li class="mb-4">
                    <a href="{{ route('rekap.index') }}" class="block p-2 rounded hover:bg-blue-700">Rekap Absensi</a>
                </li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left p-2 rounded hover:bg-red-600">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>

    <!-- Konten utama -->
    <div class="flex flex-col items-center justify-center h-screen -mt-20">
        <h1 class="text-3xl font-bold mb-4 animate-pulse">Selamat Datang di Absensi Pengadaan 🎉</h1>
        <p id="date-time" class="mb-6"></p>
        <a href="{{ route('absensi.index') }}" 
           class="px-6 py-3 bg-green-500 text-lg rounded-lg shadow hover:bg-green-600 transition">
           Mulai Absensi
        </a>
    </div>

    <script>
        function updateTime() {
            const now = new Date();
            document.getElementById('date-time').innerText =
                now.toLocaleDateString('id-ID', { weekday:'long', year:'numeric', month:'long', day:'numeric' }) +
                ' ' + now.toLocaleTimeString('id-ID');
        }
        setInterval(updateTime, 1000);
        updateTime();
    </script>

</body>
</html>
