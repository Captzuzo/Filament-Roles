<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Tugas;
use App\Models\TugasPengumpulan;

class TugasSubmit extends Component
{
    use WithFileUploads;

    public Tugas $tugas;
    public $jawaban_teks;
    public $file;

    protected $rules = [
        'jawaban_teks' => 'nullable|string|max:5000',
        'file' => 'nullable|file|max:10240',
    ];

    public function submit()
    {
        $this->validate();

        $path = null;
        if ($this->file) {
            $path = $this->file->store('tugas', 'public');
        }

        TugasPengumpulan::updateOrCreate([
            'tugas_id' => $this->tugas->id,
            'siswa_id' => auth()->user()->siswa->id,
        ], [
            'file' => $path,
            'jawaban_teks' => $this->jawaban_teks,
            'dikumpulkan_pada' => now(),
        ]);

        session()->flash('success', 'Tugas berhasil dikumpulkan.');

        $this->reset(['jawaban_teks','file']);
        $this->emit('tugasSubmitted');
    }

    public function render()
    {
        return view('livewire.tugas-submit');
    }
}
