<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Absensi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-900 min-h-screen p-6 text-white">
    
@include('layouts.navbar')

    <!-- Content -->
    <div id="welcomeSection" class="flex flex-col items-center justify-center min-h-screen text-center animate-fadeIn">
        <h2 class="text-3xl font-bold mb-6">👋 Selamat Datang di Sistem Absensi</h2>
        <p class="mb-6 text-lg">Silakan mulai absensi Anda sekarang</p>
        <button id="startBtn" 
                class="px-8 py-4 bg-green-500 hover:bg-green-600 rounded-lg shadow-lg glow transition transform hover:scale-105 animate-bounceIn">
            🚀 Mulai Absensi
        </button>
    </div>
    <h1 class="text-2xl font-bold mb-6">📊 Rekap Absensi</h1>

    @if(isset($records) && count($records) > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white text-black rounded shadow">
                <thead>
                    <tr class="bg-blue-700 text-white">
                        <th class="py-2 px-4">Tanggal</th>
                        <th class="py-2 px-4">Waktu</th>
                        <th class="py-2 px-4">Nama</th>
                        <th class="py-2 px-4">Keterangan</th>
                        <th class="py-2 px-4">Alasan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($records as $r)
                        <tr class="border-b hover:bg-gray-100">
                            <td class="py-2 px-4">{{ $r['tanggal'] ?? '-' }}</td>
                            <td class="py-2 px-4">{{ $r['waktu'] ?? '-' }}</td>
                            <td class="py-2 px-4">{{ $r['nama'] ?? '-' }}</td>
                            <td class="py-2 px-4">{{ $r['keterangan'] ?? '-' }}</td>
                            <td class="py-2 px-4">{{ $r['alasan'] ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-gray-300">Belum ada data absensi.</p>
    @endif
</body>
</html>
