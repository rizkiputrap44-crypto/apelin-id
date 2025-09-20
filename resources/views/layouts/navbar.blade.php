<div class="flex items-center justify-between p-4 bg-blue-800 shadow-lg">
    <div class="flex items-center space-x-4">
        <!-- Tombol Back -->
        <a href="{{ route('menu') }}" class="text-2xl hover:text-blue-300 transition">
            ⬅️
        </a>
        <!-- Tombol Menu -->
        <button id="menuBtn" class="text-3xl">
            <i class="bx bx-menu"></i>
        </button>
    </div>
    <h1 class="text-lg font-semibold">Absensi Pengadaan</h1>
</div>

<!-- Sidebar -->
<div id="sidebar" class="fixed left-0 top-0 w-64 h-full bg-blue-900 shadow-lg transform -translate-x-full transition-transform z-20">
    <div class="p-6 text-center font-bold text-xl border-b border-blue-700">Menu</div>
    <ul class="p-4 space-y-4">
        <li>
            <a href="{{ route('rekap.index') }}" class="flex items-center space-x-2 hover:text-blue-300">
                <i class="bx bx-table"></i><span>Rekap Absensi</span>
            </a>
        </li>
        <li>
            <a href="{{ route('logout') }}" class="flex items-center space-x-2 hover:text-red-400">
                <i class="bx bx-log-out"></i><span>Logout</span>
            </a>
        </li>
    </ul>
</div>

<script>
    const menuBtn = document.getElementById("menuBtn");
    const sidebar = document.getElementById("sidebar");
    if(menuBtn){
        menuBtn.addEventListener("click", () => {
            sidebar.classList.toggle("-translate-x-full");
        });
    }
</script>
