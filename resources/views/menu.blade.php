<!-- resources/views/menu.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Apelin.ID - Menu Absensi</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

<style>
    @keyframes fadeInUp { 
        from { opacity:0; transform: translateY(20px);} 
        to {opacity:1; transform: translateY(0);} 
    }
    .animate-fadeInUp { animation: fadeInUp 0.8s ease-in-out; }

    body { 
        background: linear-gradient(135deg, #0f172a, #1e1b4b, #312e81); 
        font-family:'Inter',sans-serif; 
        min-height:100vh;
        position: relative;
        overflow-x: hidden;
    }

    /* Ornamen ala WhatsApp */
    body::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: url("data:image/svg+xml,%3Csvg width='80' height='80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%23ffffff' stroke-opacity='0.12' stroke-width='1'%3E%3Ccircle cx='20' cy='20' r='6'/%3E%3Ccircle cx='60' cy='30' r='4'/%3E%3Ccircle cx='40' cy='60' r='5'/%3E%3Cpath d='M70 70 l8 8'/%3E%3Cpath d='M75 25 l-6 6'/%3E%3C/g%3E%3C/svg%3E");
        background-repeat: repeat;
        background-size: 120px 120px;
        opacity: 0.35;
        z-index: 0;
    }

    /* Glassmorphism */
    .glass {
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(14px);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .glow-hover:hover {
        box-shadow: 0 0 25px rgba(99,102,241,0.5);
        transform: scale(1.05);
    }
</style>
</head>
<body class="text-gray-100 relative">

<!-- Navbar -->
<nav class="flex items-center justify-between px-6 py-4 bg-gradient-to-r from-indigo-900/80 to-indigo-700/80 glass shadow-lg fixed top-0 left-0 w-full z-50">
    <div class="flex items-center space-x-3">
        <button id="menuBtn" class="focus:outline-none text-2xl hover:text-indigo-300 transition flex items-center">
            <i class="bx bx-menu"></i>
        </button>
        <h1 class="text-xl font-bold tracking-wide flex items-center space-x-2">
            <i class="bx bx-building-house text-2xl"></i>
            <span>Apelin.ID</span>
        </h1>
    </div>
</nav>

<!-- Sidebar -->
<div id="sidebar" class="fixed left-0 top-0 w-64 h-full glass text-white shadow-2xl transform -translate-x-full transition-transform z-50">
    <div class="p-6 text-center font-bold text-xl border-b border-indigo-700/40">
        <i class="bx bx-grid-alt mr-2"></i> Menu Utama
    </div>
    <ul class="p-4 space-y-4">
        <li>
            <a href="{{ route('menu') }}" class="flex items-center space-x-3 px-3 py-2 rounded-lg hover:bg-indigo-700/50 transition">
                <i class="bx bx-arrow-back text-xl"></i>
                <span>Back</span>
            </a>
        </li>
        <li class="font-semibold">Rekap Absensi:</li>
        <li>
            <a href="{{ route('rekap.index', ['jenis' => 'apel_mingguan']) }}" class="flex items-center space-x-3 px-3 py-2 rounded-lg hover:bg-indigo-700/50 transition">
                <i class="bx bx-calendar text-xl"></i>
                <span>Apel Mingguan</span>
            </a>
        </li>
        <li>
            <a href="{{ route('rekap.index', ['jenis' => 'apel_bulanan']) }}" class="flex items-center space-x-3 px-3 py-2 rounded-lg hover:bg-indigo-700/50 transition">
                <i class="bx bx-calendar-check text-xl"></i>
                <span>Apel Bulanan</span>
            </a>
        </li>
        <li>
            <a href="{{ route('rekap.index', ['jenis' => 'jumsih']) }}" class="flex items-center space-x-3 px-3 py-2 rounded-lg hover:bg-indigo-700/50 transition">
                <i class="bx bx-refresh text-xl"></i>
                <span>Jumat Bersih</span>
            </a>
        </li>
        <li>
            <a href="{{ route('logout') }}" class="flex items-center space-x-3 px-3 py-2 rounded-lg hover:bg-red-600/70 transition">
                <i class="bx bx-log-out text-xl"></i>
                <span>Logout</span>
            </a>
        </li>
    </ul>
</div>

<!-- Overlay -->
<div id="overlay" class="fixed inset-0 bg-black bg-opacity-40 hidden z-40"></div>

<!-- Konten Utama -->
<div class="flex flex-col items-center justify-center min-h-screen text-center px-4 relative z-10">
    <h2 class="text-4xl md:text-5xl font-bold mb-4 animate-fadeInUp">Selamat Datang di <span class="text-indigo-400">Apelin.ID</span></h2>
    <p class="text-lg mb-8 animate-fadeInUp opacity-90">Silakan mulai absensi Anda sekarang</p>

    <!-- Tombol Mulai Absensi -->
    <button id="startBtn" class="px-12 py-4 bg-gradient-to-r from-indigo-600 to-indigo-500 hover:from-indigo-500 hover:to-indigo-400 text-white font-semibold rounded-xl shadow-lg glow-hover transition transform flex items-center justify-center space-x-2 animate-fadeInUp">
        <i class="bx bx-play-circle text-2xl"></i>
        <span>Mulai Absensi</span>
    </button>

    <!-- Kartu Absensi -->
    <div id="cards" class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-14 hidden">
        @php
            $absensiItems = [
                'apel_mingguan' => 'Apel Mingguan',
                'apel_bulanan' => 'Apel Bulanan',
                'jumsih' => 'Jumat Bersih'
            ];
        @endphp
        @foreach ($absensiItems as $jenis => $label)
        <form action="{{ route('absensi.form', $jenis) }}" method="GET" class="animate-fadeInUp">
            <button type="submit" class="w-72 h-48 flex flex-col items-center justify-center glass rounded-2xl shadow-xl glow-hover transition">
                <i class="bx bx-check-shield text-5xl mb-3 text-indigo-400"></i>
                <span class="text-lg font-semibold">{{ $label }}</span>
            </button>
        </form>
        @endforeach
    </div>
</div>

<script>
const menuBtn = document.getElementById("menuBtn");
const sidebar = document.getElementById("sidebar");
const overlay = document.getElementById("overlay");
const startBtn = document.getElementById("startBtn");
const cards = document.getElementById("cards");

// Toggle sidebar
menuBtn.addEventListener("click", () => {
    sidebar.classList.toggle("-translate-x-full");
    overlay.classList.toggle("hidden");
});

// Klik overlay → tutup sidebar
overlay.addEventListener("click", () => {
    sidebar.classList.add("-translate-x-full");
    overlay.classList.add("hidden");
});

// Tombol Mulai Absensi → tampilkan kartu
startBtn.addEventListener("click", () => {
    cards.classList.remove("hidden");
    startBtn.style.display = "none";
});
</script>

</body>
</html>
