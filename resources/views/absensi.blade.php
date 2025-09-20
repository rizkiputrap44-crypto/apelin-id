<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Absensi - 3 Kartu</title>
<style>
body{margin:0;font-family:Inter,Arial;background:linear-gradient(180deg,#eef6ff,#ffffff);min-height:100vh;padding:36px}
.grid{display:flex;gap:18px;flex-wrap:wrap;justify-content:center}
.card{width:320px;background:#fff;padding:18px;border-radius:12px;box-shadow:0 18px 40px rgba(2,6,23,0.06);animation:fadeIn .6s}
h3{margin:0 0 8px;color:#0f172a}
.input,select{width:100%;padding:10px;border-radius:8px;border:1px solid #e2e8f0;margin-top:8px;font-size:14px}
.btn{width:100%;padding:10px;border-radius:10px;border:none;background:#2563eb;color:#fff;font-weight:700;margin-top:12px;cursor:pointer}
.hint{font-size:13px;color:#64748b;margin-top:8px}
@keyframes fadeIn{from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:none}}
.small{font-size:13px;color:#94a3b8;margin-top:10px;text-align:center}
.hidden{display:none}
</style>
</head>
<body>
<h1 style="text-align:center;color:#0f172a">Pilih Kartu Absensi</h1>
<p style="text-align:center;color:#475569">Klik kartu lalu isi form. Nama diketik manual oleh admin.</p>

<div class="grid">
    {{-- Apel Mingguan --}}
    <div class="card">
        <h3>📅 Apel Mingguan</h3>
        <form method="POST" action="{{ route('absensi.submit') }}">
            @csrf
            <input type="hidden" name="type" value="Apel Mingguan">
            <label>Nama</label>
            <input name="nama" class="input" placeholder="Masukkan nama" required>
            <label>Keterangan</label>
            <select name="keterangan" class="input" onchange="toggleReason(this,this.dataset.target)" data-target="reason-mingguan">
                <option value="Hadir">✅ Hadir</option>
                <option value="Izin">📝 Izin</option>
                <option value="Sakit">🤒 Sakit</option>
            </select>
            <input id="reason-mingguan" name="alasan" class="input hidden" placeholder="Tuliskan alasan (Izin/Sakit)">
            <button class="btn" type="submit">Submit Apel Mingguan</button>
        </form>
    </div>

    {{-- Apel Bulanan --}}
    <div class="card">
        <h3>📅 Apel Bulanan</h3>
        <form method="POST" action="{{ route('absensi.submit') }}">
            @csrf
            <input type="hidden" name="type" value="Apel Bulanan">
            <label>Nama</label>
            <input name="nama" class="input" placeholder="Masukkan nama" required>
            <label>Keterangan</label>
            <select name="keterangan" class="input" onchange="toggleReason(this,this.dataset.target)" data-target="reason-bulanan">
                <option value="Hadir">✅ Hadir</option>
                <option value="Izin">📝 Izin</option>
                <option value="Sakit">🤒 Sakit</option>
            </select>
            <input id="reason-bulanan" name="alasan" class="input hidden" placeholder="Tuliskan alasan (Izin/Sakit)">
            <button class="btn" type="submit">Submit Apel Bulanan</button>
        </form>
    </div>

    {{-- Jumsih --}}
    <div class="card">
        <h3>🧹 Jumat Bersih (Jumsih)</h3>
        <form method="POST" action="{{ route('absensi.submit') }}">
            @csrf
            <input type="hidden" name="type" value="Jumsih">
            <label>Nama</label>
            <input name="nama" class="input" placeholder="Masukkan nama" required>
            <label>Keterangan</label>
            <select name="keterangan" class="input" onchange="toggleReason(this,this.dataset.target)" data-target="reason-jumsih">
                <option value="Hadir">✅ Hadir</option>
                <option value="Izin">📝 Izin</option>
                <option value="Sakit">🤒 Sakit</option>
            </select>
            <input id="reason-jumsih" name="alasan" class="input hidden" placeholder="Tuliskan alasan (Izin/Sakit)">
            <button class="btn" type="submit">Submit Jumsih</button>
        </form>
    </div>
</div>

<div class="small">© 2025 Rizki Putra Pratama</div>

<script>
function toggleReason(select, targetId){
    const sel = select.value;
    const el = document.getElementById(targetId);
    if(sel === 'Izin' || sel === 'Sakit'){
        el.classList.remove('hidden');
        el.required = true;
    } else {
        el.classList.add('hidden');
        el.required = false;
    }
}
</script>
</body>
</html>
