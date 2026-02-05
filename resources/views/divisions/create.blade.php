<x-app-layout>

<x-slot name="title">
    Tambah Divisi
</x-slot>

<div class="card shadow-sm">

    <div class="card-header">
        <h5 class="mb-0">Form Tambah Divisi</h5>
    </div>

    <div class="card-body">

        <form method="POST" action="{{ route('divisions.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Divisi</label>

                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name') }}"
                       required>

                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button class="btn btn-primary">
                Simpan
            </button>

            <a href="{{ route('divisions.index') }}"
               class="btn btn-secondary">
               Kembali
            </a>

        </form>

    </div>
</div>

</x-app-layout>
