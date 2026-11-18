@extends('event.app')

@section('title', 'Edit Event')

@section('content')

<div class="container py-4" style="max-width: 600px;">
    <h1 class="text-center mb-4">Edit Event</h1>

    <form action="{{ route('events.update', $event->id) }}" method="POST">
        @csrf
@method('PUT')

{{-- INPUT NAMA EVENT --}}
<div class="mb-3">
    <label for="nama" class="form-label">Nama Event</label>

    <input
        type="text"
        id="nama"
        name="nama"
        class="form-control"
        value="{{ old('nama', $event->nama) }}"
        required
    >
</div>
<div class="mb-3">
    <label for="deskripsi" class="form-label">Deskripsi Event</label>

    <textarea
        id="deskripsi"
        name="deskripsi"
        class="form-control"
        required
    >{{ old('deskripsi', $event->deskripsi) }}</textarea>
</div>
<div class="mb-3">
     <label for="kategori" class="form-label">Kategori</label>

    <select id="kategori" name="kategori" class="form-select" required>
        <option value="">Pilih Kategori</option>

        <option value="Teknologi"
            {{ old('kategori', $event->kategori) == 'Teknologi' ? 'selected' : '' }}>
            Teknologi
        </option>

        <option value="Bisnis"
            {{ old('kategori', $event->kategori) == 'Bisnis' ? 'selected' : '' }}>
            Bisnis
        </option>
    </select>
</div>
<div class="mb-3">
    <label for="silabus" class="form-label">
        Silabus Event
    </label>

    <textarea
        id="silabus"
        name="silabus"
        class="form-control"
        rows="3"
    >{{ old('silabus', $event->silabus) }}</textarea>
</div>
<div class="mb-3">
    <label for="durasi" class="form-label">
        Durasi Sesi (menit)
    </label>

    <input
        type="number"
        id="durasi"
        name="durasi"
        class="form-control"
        min="1"
        value="{{ old('durasi', $event->durasi) }}"
        required
    >
</div>
        <button type="submit"
                class="btn w-100 text-white"
                style="background-color: #960000;">
            Simpan Perubahan
        </button>

        <a href="{{ route('events.index') }}"
           class="btn btn-secondary w-100 mt-2">
            Kembali ke Daftar Event
        </a>
    </form>
</div>

@endsection