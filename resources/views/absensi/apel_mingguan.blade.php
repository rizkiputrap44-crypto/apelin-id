<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Apel Mingguan</title>
<style>
body{font-family:Arial,sans-serif;background:#f0f4f8;margin:0;padding:0;}
.container{max-width:900px;margin:50px auto;padding:20px;background:white;border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,0.2);animation:slideUp 1s;}
h1{color:#1e40af;margin-bottom:20px;text-align:center;}
table{width:100%;border-collapse:collapse;}
th,td{padding:12px;text-align:center;border-bottom:1px solid #cbd5e1;}
th{background:#2563eb;color:white;}
tr:hover{background:#f1f5f9;transition:0.3s;}
button{padding:8px 15px;border:none;border-radius:8px;background:#3b82f6;color:white;cursor:pointer;transition:0.3s;}
button:hover{background:#1d4ed8;transform:scale(1.05);}
@keyframes slideUp{0%{opacity:0;transform:translateY(50px);}100%{opacity:1;transform:translateY(0);}}
input, select{padding:8px;border-radius:6px;border:1px solid #cbd5e1;}
</style>
</head>
<body>

<div class="container">
<h1>Apel Mingguan</h1>
<form method="POST" action="{{ route('absensi.apel-mingguan.submit') }}">
@csrf
<table>
<tr>
<th>No</th>
<th>Nama</th>
<th>Status</th>
<th>Alasan (jika Izin/Sakit)</th>
</tr>
<tr>
<td>1</td>
<td>Rizki</td>
<td>
<select name="status">
<option value="Hadir">✅ Hadir</option>
<option value="Izin">📝 Izin</option>
<option value="Sakit">🤒 Sakit</option>
</select>
</td>
<td><input type="text" name="alasan" placeholder="Isi alasan jika ada"></td>
</tr>
<tr>
<td>2</td>
<td>Putra</td>
<td>
<select name="status">
<option value="Hadir">✅ Hadir</option>
<option value="Izin">📝 Izin</option>
<option value="Sakit">🤒 Sakit</option>
</select>
</td>
<td><input type="text" name="alasan" placeholder="Isi alasan jika ada"></td>
</tr>
</table>
<br>
<button type="submit">Submit Absensi</button>
</form>
</div>

</body>
</html>
<div class="footer" style="text-align:center;color:#888;margin-top:50px;font-size:14px;">
© 2025 Rizki Putra Pratama
</div>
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