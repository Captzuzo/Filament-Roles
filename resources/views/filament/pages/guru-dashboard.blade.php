<x-filament::page>
    <h2>Dashboard Guru</h2>
    <p>Quick links: Buat Materi, Buat Tugas, Input Nilai (placeholder).</p>

    <div class="grid grid-cols-3 gap-4">
        <div class="card p-4">Materi: {{ \App\Models\Materi::where('guru_id', auth()->user()->guru?->id)->count() }}
        </div>
        <div class="card p-4">Tugas aktif: {{ \App\Models\Tugas::where('guru_id', auth()->user()->guru?->id)->count() }}
        </div>
        <div class="card p-4">Ujian mendatang:
            {{ \App\Models\Ujian::where('guru_id', auth()->user()->guru?->id)->where('mulai', '>', now())->count() }}
        </div>
    </div>
</x-filament::page>
