<x-filament::page>
    <h2>Dashboard Wali Kelas</h2>

    <p>Rekap singkat siswa di kelas Anda (placeholder).</p>

    <div class="grid grid-cols-2 gap-4">
        <div class="card p-4">Jumlah siswa: {{ \App\Models\Siswa::count() }}</div>
        <div class="card p-4">Rata-rata nilai kelas (demo): {{ \App\Models\Nilai::avg('total') ?? '-' }}</div>
    </div>
</x-filament::page>
