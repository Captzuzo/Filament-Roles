<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Tugas;
use App\Models\TugasPengumpulan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TugasController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $siswa = $user->siswa;

        $tugas = Tugas::where('kelas_id', $siswa->kelas_id)->with('guru','mapel')->latest()->paginate(12);

        return view('student.tugas.index', compact('tugas'));
    }

    public function show(Request $request, Tugas $tugas)
    {
        $user = $request->user();
        $siswa = $user->siswa;

        $submission = TugasPengumpulan::where('tugas_id', $tugas->id)->where('siswa_id', $siswa->id)->first();

        return view('student.tugas.show', compact('tugas', 'submission'));
    }

    public function submit(Request $request, Tugas $tugas)
    {
        $request->validate([
            'jawaban_teks' => 'nullable|string',
            'file' => 'nullable|file|max:10240',
        ]);

        $user = $request->user();
        $siswa = $user->siswa;

        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('tugas', 'public');
        } else {
            $path = null;
        }

        $submission = TugasPengumpulan::updateOrCreate([
            'tugas_id' => $tugas->id,
            'siswa_id' => $siswa->id,
        ],[
            'file' => $path,
            'jawaban_teks' => $request->input('jawaban_teks'),
            'dikumpulkan_pada' => now(),
        ]);

        return redirect()->route('siswa.tugas.show', $tugas)->with('success', 'Tugas berhasil dikumpulkan.');
    }
}
