<x-filament::page>
    <h2>Laporan & Statistik Akademik</h2>
    <p>Ringkasan statistik (placeholder) — ganti dengan chart & filter semester/tahun ajaran.</p>

    <div class="grid grid-cols-3 gap-4">
        <div class="card p-4">Total siswa: {{ \App\Models\Siswa::count() }}</div>
        <div class="card p-4">Rata-rata nilai (demo): {{ \App\Models\Nilai::avg('total') ?? '-' }}</div>
        <div class="card p-4">Absensi hari ini: {{ \App\Models\Absensi::where('tanggal', today())->count() }}</div>
    </div>
</x-filament::page>
