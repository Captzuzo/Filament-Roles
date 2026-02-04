<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\TugasPengumpulan;
use Illuminate\Http\Request;

class TugasGradingController extends Controller
{
    public function grade(Request $request, TugasPengumpulan $submission)
    {
        if (! $request->user() || ! $request->user()->can('grade tugas')) {
            abort(403);
        }

        $request->validate([
            'nilai' => 'required|integer|min:0|max:100',
            'keterangan' => 'nullable|string',
        ]);

        $submission->nilai = $request->input('nilai');
        $submission->save();

        return back()->with('success', 'Nilai berhasil disimpan.');
    }
}
