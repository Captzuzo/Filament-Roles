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
                    <form action="{{ route('siswa.tugas.submit', $tugas) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Jawaban (teks)</label>
                            <textarea name="jawaban_teks" class="form-control" rows="5"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Upload file (opsional)</label>
                            <input type="file" name="file" class="form-control" />
                        </div>
                        <button class="btn btn-primary">Kumpulkan Tugas</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection
