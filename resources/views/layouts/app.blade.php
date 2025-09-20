<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Apelin.ID</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</head>
<body class="text-gray-100 relative bg-gradient-to-r from-indigo-900 to-indigo-700 min-h-screen">

<nav class="flex items-center justify-between px-6 py-4 text-white shadow-lg z-50">
    <div class="flex items-center space-x-3">
        <button id="menuBtn" class="text-2xl"><i class="bx bx-menu"></i></button>
        <h1 class="text-xl font-bold flex items-center space-x-2"><i class="bx bx-building-house text-2xl"></i> <span>Apelin.ID</span></h1>
    </div>
</nav>

<div id="sidebar" class="fixed left-0 top-0 w-64 h-full bg-indigo-950 text-white shadow-2xl transform -translate-x-full transition-transform z-50">
    <div class="p-6 text-center font-bold text-xl border-b border-indigo-800">
        <i class="bx bx-grid-alt mr-2"></i> Menu Utama
    </div>
    <ul class="p-4 space-y-4">
        <li><a href="javascript:void(0)" id="backBtn" class="flex items-center space-x-3 px-3 py-2 rounded-lg hover:bg-indigo-800 transition"><i class="bx bx-arrow-back text-xl"></i><span>Back</span></a></li>
        <li><a href="{{ route('rekap.index') }}" class="flex items-center space-x-3 px-3 py-2 rounded-lg hover:bg-indigo-800 transition"><i class="bx bx-bar-chart-alt-2 text-xl"></i><span>Rekap Absensi</span></a></li>
        <li><a href="{{ route('logout') }}" class="flex items-center space-x-3 px-3 py-2 rounded-lg hover:bg-red-600 transition"><i class="bx bx-log-out text-xl"></i><span>Logout</span></a></li>
    </ul>
</div>

<div id="overlay" class="fixed inset-0 bg-black bg-opacity-40 hidden z-40"></div>

<main class="p-6">
    @yield('content')
</main>

<script>
const menuBtn = document.getElementById("menuBtn");
const sidebar = document.getElementById("sidebar");
const overlay = document.getElementById("overlay");
const backBtn = document.getElementById("backBtn");

// Toggle sidebar
menuBtn.addEventListener("click", ()=>{ sidebar.classList.toggle("-translate-x-full"); overlay.classList.toggle("hidden"); });
overlay.addEventListener("click", ()=>{ sidebar.classList.add("-translate-x-full"); overlay.classList.add("hidden"); });


</script>

</body>
</html>
