<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Apelin.ID - Menu Absensi</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
<style>
@keyframes fadeInUp { from {opacity:0; transform:translateY(20px);} to {opacity:1; transform:translateY(0);} }
.animate-fadeInUp { animation: fadeInUp 0.8s ease-in-out; }
.glow { box-shadow: 0 0 20px rgba(99,102,241,0.6); }
body { background: linear-gradient(135deg,#0f172a,#1e1b4b,#312e81); font-family:'Inter',sans-serif; min-height:100vh;}
</style>
</head>
<body class="text-gray-100 relative">

<!-- Navbar -->
<nav class="flex items-center justify-between px-6 py-4 bg-gradient-to-r from-indigo-900 to-indigo-700 text-white shadow-lg z-50">
    <div class="flex items-center space-x-3">
        <button id="menuBtn" class="text-2xl hover:text-indigo-300 flex items-center z-50"><i class="bx bx-menu"></i></button>
        <h1 class="text-xl font-bold tracking-wide flex items-center space-x-2">
            <i class="bx bx-building-house text-2xl"></i>
            <span>Apelin.ID</span>
        </h1>
    </div>
</nav>

<!-- Sidebar -->
<div id="sidebar" class="fixed left-0 top-0 w-64 h-full bg-indigo-950 text-white shadow-2xl transform -translate-x-full transition-transform z-50">
    <div class="p-6 text-center font-bold text-xl border-b border-indigo-800">
        <i class="bx bx-grid-alt mr-2"></i> Menu Utama
    </div>
    <ul class="p-4 space-y-4">
        <!-- Back -->
        <li>
            <a href="javascript:void(0)" id="backBtn" class="flex items-center space-x-3 px-3 py-2 rounded-lg hover:bg-indigo-800 transition">
                <i class="bx bx-arrow-back text-xl"></i>
                <span>Back</span>
            </a>
        </li>
        <!-- Rekap Absensi -->
        <li>
            <a href="{{ route('rekap.index') }}" class="flex items-center space-x-3 px-3 py-2 rounded-lg hover:bg-indigo-800 transition">
                <i class="bx bx-bar-chart-alt-2 text-xl"></i>
                <span>Rekap Absensi</span>
            </a>
        </li>
        <!-- Logout -->
        <li>
            <a href="{{ route('logout') }}" class="flex items-center space-x-3 px-3 py-2 rounded-lg hover:bg-red-600 transition">
                <i class="bx bx-log-out text-xl"></i>
                <span>Logout</span>
            </a>
        </li>
    </ul>
</div>

<!-- Overlay -->
<div id="overlay" class="fixed inset-0 bg-black bg-opacity-40 hidden z-40"></div>

<!-- Konten Utama -->
<div class="flex flex-col items-center justify-center min-h-screen text-center px-4">
    <h2 class="text-3xl md:text-4xl font-bold mb-4 animate-fadeInUp">Selamat Datang di Apelin.ID</h2>
    <p class="text-lg mb-8 animate-fadeInUp">Silakan mulai absensi Anda sekarang</p>

    <!-- Tombol Mulai Absensi -->
    <button id="startBtn" 
        class="px-12 py-4 bg-gradient-to-r from-indigo-600 to-indigo-500 hover:from-indigo-500 hover:to-indigo-400 text-white font-semibold rounded-xl shadow-lg glow transition transform hover:scale-110 flex items-center justify-center space-x-2 animate-fadeInUp">
        <i class="bx bx-play-circle text-2xl"></i>
        <span>Mulai Absensi</span>
    </button>

    <!-- Kartu Absensi -->
    <div id="cards" class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-14 hidden">
        @foreach (['apel_mingguan'=>'Apel Mingguan','apel_bulanan'=>'Apel Bulanan','jumsih'=>'Jumat Bersih'] as $jenis=>$label)
        <form action="{{ route('absensi.submit') }}" method="POST" class="animate-fadeInUp">
            @csrf
            <input type="hidden" name="jenis" value="{{ $jenis }}">
            <input type="hidden" name="nama" value="{{ Auth::user()->name }}">
            <input type="hidden" name="keterangan" value="Hadir">
            <button type="submit" 
                    class="w-72 h-48 flex flex-col items-center justify-center bg-gradient-to-br from-white to-gray-100 text-indigo-800 rounded-2xl shadow-xl hover:scale-105 transition">
                <i class="bx bx-check-shield text-5xl mb-3 text-indigo-600"></i>
                <span class="text-lg font-semibold">{{ $label }}</span>
            </button>
        </form>
        @endforeach
    </div>
</div>

<!-- JS Sidebar + Absensi + Back -->
<script>
const menuBtn = document.getElementById("menuBtn");
const sidebar = document.getElementById("sidebar");
const overlay = document.getElementById("overlay");
const backBtn = document.getElementById("backBtn");
const startBtn = document.getElementById("startBtn");
const cards = document.getElementById("cards");

// Toggle sidebar
menuBtn.addEventListener("click",()=>{
    sidebar.classList.toggle("-translate-x-full");
    overlay.classList.toggle("hidden");
});
overlay.addEventListener("click",()=>{
    sidebar.classList.add("-translate-x-full");
    overlay.classList.add("hidden");
});

// Tombol Back → kembali ke halaman sebelumnya kecuali login
backBtn.addEventListener("click",()=>{
    const prevPage = sessionStorage.getItem('prevPage');
    if(prevPage && !prevPage.includes("/login")){
        window.location.href = prevPage;
    } else {
        alert("Tombol Back tidak bisa kembali ke halaman login. Gunakan Logout untuk keluar.");
    }
});

// Simpan halaman sebelumnya di sessionStorage
if(!window.location.href.includes("/login")){
    sessionStorage.setItem('prevPage', window.location.href);
}

// Tombol Mulai Absensi → tampilkan kartu
startBtn.addEventListener("click",()=>{
    cards.classList.remove("hidden");
    startBtn.style.display="none";
});
</script>

</body>
</html>
