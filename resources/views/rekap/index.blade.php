<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Rekap Absensi - {{ ucwords(str_replace('_',' ', $jenis)) }}</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
<link href="https://unpkg.com/tailwindcss@3.3.3/dist/tailwind.min.css" rel="stylesheet">
<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
<style>
body { background: linear-gradient(135deg, #0f172a, #1e1b4b, #312e81); font-family:'Inter',sans-serif; min-height:100vh; color:white; padding:2rem;}
.card { background: #1e1b4b; padding: 1.5rem; border-radius: 1rem; box-shadow: 0 5px 15px rgba(0,0,0,0.3); }
h1, h2 { text-shadow: 1px 1px 3px rgba(0,0,0,0.5);}
.animate-fadeInUp { animation: fadeInUp 0.8s ease-in-out; }
@keyframes fadeInUp { from {opacity:0; transform: translateY(20px);} to {opacity:1; transform: translateY(0);} }

/* Tombol Back */
.btn-back {
    display: inline-flex; align-items:center; gap:0.5rem;
    padding:0.5rem 1rem; font-weight:600; border-radius:0.75rem;
    background: linear-gradient(to right, #6366f1, #4f46e5);
    color:white; box-shadow:0 5px 15px rgba(0,0,0,0.3);
    transition: all 0.3s ease;
    position:absolute; top:1rem; right:1rem;
    font-size: 0.9rem;
}
.btn-back:hover {
    transform: scale(1.05);
    background: linear-gradient(to right, #4f46e5, #6366f1);
    box-shadow: 0 8px 20px rgba(0,0,0,0.5);
}

.legend-container { display:flex; flex-wrap:wrap; gap:1rem; justify-content:center; margin-bottom:1rem; }
.legend-item { display:flex; align-items:center; gap:0.5rem; font-weight:bold; font-size:0.9rem; }
.legend-color { width:15px; height:15px; display:inline-block; border-radius:3px; }

/* Pastikan canvas punya tinggi */
canvas { display:block; width:100% !important; height:300px !important; }
</style>
</head>
<body>

<a href="{{ route('menu') }}" class="btn-back">
    <i class="bx bx-arrow-back text-lg"></i> Back
</a>

<h1 class="text-3xl font-bold mb-6 animate-fadeInUp">
    Rekap Absensi: {{ ucwords(str_replace('_',' ', $jenis)) }}
</h1>

<div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
    <!-- Pie Chart -->
    <div class="card animate-fadeInUp flex flex-col items-center justify-center">
        <h2 class="text-xl font-semibold mb-2">Pie Chart Keterangan</h2>
        <div id="pieLegend" class="legend-container"></div>
        <canvas id="pieChart"></canvas>
    </div>

    <!-- Bar Chart -->
    <div class="card animate-fadeInUp flex flex-col items-center justify-center">
        <h2 class="text-xl font-semibold mb-2">Bar Chart Keterangan</h2>
        <div id="barLegend" class="legend-container"></div>
        <canvas id="barChart"></canvas>
    </div>
</div>

<div class="card animate-fadeInUp overflow-x-auto">
    <h2 class="text-xl font-semibold mb-4">📋 Detail Rekap Absensi</h2>
    <table class="min-w-full border border-gray-600 text-sm text-gray-200">
        <thead class="bg-indigo-700 text-white">
            <tr>
                <th class="px-3 py-2">No</th>
                <th class="px-3 py-2">Nama</th>
                <th class="px-3 py-2">Keterangan</th>
                <th class="px-3 py-2">Alasan</th>
                <th class="px-3 py-2">Tanggal</th>
                <th class="px-3 py-2">Hari</th>
                <th class="px-3 py-2">Jam</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rekap as $i => $r)
            <tr class="border-t border-gray-700 hover:bg-indigo-900">
                <td class="px-3 py-2 text-center">{{ $i+1 }}</td>
                <td class="px-3 py-2">{{ $r->nama }}</td>
                <td class="px-3 py-2">{{ $r->keterangan }}</td>
                <td class="px-3 py-2">{{ $r->alasan ?? '-' }}</td>
                <td class="px-3 py-2">{{ \Carbon\Carbon::parse($r->created_at)->format('d-m-Y') }}</td>
                <td class="px-3 py-2">{{ \Carbon\Carbon::parse($r->created_at)->locale('id')->translatedFormat('l') }}</td>
                <td class="px-3 py-2">{{ \Carbon\Carbon::parse($r->created_at)->format('H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
const chartData = @json($chartData);
const colors = ['#22c55e','#facc15','#ef4444'];

// PIE CHART
const pieCtx = document.getElementById('pieChart').getContext('2d');
new Chart(pieCtx,{
    type:'pie',
    data:{ labels:chartData.labels, datasets:[{ data:chartData.counts, backgroundColor:colors, borderColor:'#1e1b4b', borderWidth:2 }] },
    options:{ responsive:true, maintainAspectRatio:false, plugins:{ legend:{ display:false }, tooltip:{ callbacks:{ label:ctx=>ctx.label+': '+ctx.raw } }, datalabels:{ color:'white', font:{ weight:'bold', size:14 } } } },
    plugins:[ChartDataLabels]
});

// Pie Legend Manual
const pieLegend = document.getElementById('pieLegend');
chartData.labels.forEach((label,i)=>{
    const item=document.createElement('div');
    item.className='legend-item';
    item.innerHTML=`<span class="legend-color" style="background-color:${colors[i]}"></span> ${label} (${chartData.counts[i]})`;
    pieLegend.appendChild(item);
});

// BAR CHART
const barCtx = document.getElementById('barChart').getContext('2d');
new Chart(barCtx,{
    type:'bar',
    data:{ labels:['Absensi'], datasets: chartData.labels.map((label,i)=>({ label,label, data:[chartData.counts[i]], backgroundColor:colors[i] })) },
    options:{ responsive:true, maintainAspectRatio:false, plugins:{ legend:{ display:false }, tooltip:{ callbacks:{ label:ctx=>ctx.dataset.label+': '+ctx.raw } }, datalabels:{ anchor:'end', align:'top', color:'white', font:{weight:'bold', size:14} } }, scales:{ y:{ beginAtZero:true, ticks:{ color:'white', font:{weight:'bold'} } }, x:{ ticks:{ color:'white', font:{weight:'bold'} } } } },
    plugins:[ChartDataLabels]
});

// Bar Legend Manual
const barLegend = document.getElementById('barLegend');
chartData.labels.forEach((label,i)=>{
    const item=document.createElement('div');
    item.className='legend-item';
    item.innerHTML=`<span class="legend-color" style="background-color:${colors[i]}"></span> ${label} (${chartData.counts[i]})`;
    barLegend.appendChild(item);
});
</script>

</body>
</html>
