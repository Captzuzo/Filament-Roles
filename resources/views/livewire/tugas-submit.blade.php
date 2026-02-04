<div>
    @if (session()->has('success'))
        <div class="alert alert-success mb-3">{{ session('success') }}</div>
    @endif

    <form wire:submit.prevent="submit">
        <div class="mb-3">
            <label class="form-label">Jawaban (teks)</label>
            <textarea wire:model.defer="jawaban_teks" class="form-control" rows="5"></textarea>
            @error('jawaban_teks')
                <span class="text-sm text-red-600">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Upload file (opsional)</label>
            <input type="file" wire:model="file" class="form-control" />
            <div wire:loading wire:target="file">Uploading...</div>
            @error('file')
                <span class="text-sm text-red-600">{{ $message }}</span>
            @enderror
        </div>

        <button class="btn btn-primary" type="submit">Kumpulkan Tugas</button>
    </form>
</div>
