<!-- resources/views/absensi/create.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Isi Absensi</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
<style>
body { 
    background: linear-gradient(135deg, #0f172a, #1e1b4b, #312e81); 
    font-family: 'Inter', sans-serif; 
    min-height: 100vh; 
}
.animate-fadeInUp { animation: fadeInUp 0.8s ease-in-out; }
@keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
.glow { box-shadow: 0 0 20px rgba(99, 102, 241, 0.6); }

/* Tombol Back */
.btn-back {
    position: fixed; top: 1rem; right: 1rem;
    display: inline-flex; align-items:center; gap:0.4rem;
    padding:0.5rem 1rem; font-size:0.9rem; font-weight:600; border-radius:0.75rem;
    background: linear-gradient(to right, #6366f1, #4f46e5);
    color:white; box-shadow:0 4px 10px rgba(0,0,0,0.3);
    transition: all 0.3s ease; z-index: 50;
}
.btn-back:hover {
    transform: scale(1.05);
    background: linear-gradient(to right, #4f46e5, #6366f1);
    box-shadow: 0 6px 15px rgba(0,0,0,0.5);
}
</style>
</head>
<body class="text-gray-100">

<!-- Tombol Back -->
<a href="{{ route('menu') }}" class="btn-back">
    <i class="bx bx-arrow-back text-lg"></i> Back
</a>

<div class="flex flex-col items-center justify-center min-h-screen px-4">
    <h2 class="text-3xl font-bold mb-4 animate-fadeInUp">
        Isi Absensi: {{ ucwords(str_replace('_', ' ', $jenis)) }}
    </h2>

    <form action="{{ route('absensi.submit') }}" method="POST" class="flex flex-col gap-6 mt-6 w-full max-w-lg animate-fadeInUp card p-6 rounded-xl shadow-xl">
        @csrf
        <input type="hidden" name="jenis" value="{{ $jenis }}">

        <!-- Pilih Nama -->
        <div>
            <label class="block mb-1 font-semibold">Nama</label>
            <select name="nama" class="w-full px-4 py-2 rounded-lg text-indigo-900" required>
                @php
                    $namaList = ['Rizki', 'RIZKI', 'Reifan', 'REIFAN', 'Kakang', 'KAKANG'];
                @endphp
                @foreach($namaList as $nama)
                    <option value="{{ $nama }}">{{ $nama }}</option>
                @endforeach
            </select>
        </div>

        <!-- Keterangan -->
        <div>
            <label class="block mb-1 font-semibold">Keterangan</label>
            <select name="keterangan" id="keterangan" class="w-full px-4 py-2 rounded-lg text-indigo-900" required>
                <option value="Hadir">Hadir</option>
                <option value="Izin">Izin</option>
                <option value="Sakit">Sakit</option>
            </select>
        </div>

        <!-- Alasan jika Izin/Sakit -->
        <div id="alasanContainer" class="hidden">
            <label class="block mb-1 font-semibold">Alasan</label>
            <textarea name="alasan" id="alasan" rows="3" class="w-full px-4 py-2 rounded-lg text-indigo-900" placeholder="Tuliskan alasan..."></textarea>
        </div>

        <button type="submit" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold rounded-xl shadow-lg glow transition transform hover:scale-105">
            Submit Absensi
        </button>
    </form>
</div>

<script>
const keterangan = document.getElementById('keterangan');
const alasanContainer = document.getElementById('alasanContainer');

keterangan.addEventListener('change', () => {
    if(keterangan.value === 'Sakit' || keterangan.value === 'Izin') {
        alasanContainer.classList.remove('hidden');
        document.getElementById('alasan').required = true;
    } else {
        alasanContainer.classList.add('hidden');
        document.getElementById('alasan').required = false;
    }
});
</script>

</body>
</html>
