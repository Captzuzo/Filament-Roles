@extends('layouts.app')

@section('content')
    <div class="container">
        <a href="{{ route('siswa.tugas.index') }}" class="btn btn-secondary mb-4">← Kembali</a>

        <div class="card">
            <div class="card-body">
                <h3>{{ $tugas->judul }}</h3>
                <p class="text-muted">{{ $tugas->mapel->nama_mapel }} — {{ $tugas->guru->nama }}</p>
                <div class="mb-3">{{ $tugas->deskripsi }}</div>
                <p>Deadline: <strong>{{ $tugas->deadline->format('d M Y H:i') }}</strong></p>

                @if ($submission)
                    <div class="alert alert-info">
                        <p><strong>Anda sudah mengumpulkan tugas.</strong></p>
                        @if ($submission->file)
                            <p>File: <a href="{{ asset('storage/' . $submission->file) }}" target="_blank">Download</a></p>
                        @endif
                        @if ($submission->nilai !== null)
                            <p>Nilai: <strong>{{ $submission->nilai }}</strong></p>
                        @else
                            <p>Nilai: <em>Belum dinilai</em></p>
                        @endif
                    </div>
                @else
                    @livewire('tugas-submit', ['tugas' => $tugas])
                @endif
            </div>
        </div>
    </div>
@endsection
