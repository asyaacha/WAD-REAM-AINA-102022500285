@extends('event.app')

@section('title', 'List Daftar Event')

@section('content')

    <h1 class="text-center mb-4">
        LIST DAFTAR EVENT
    </h1>
    {{-- FORM PENCARIAN EVENT --}}
<form action="{{ route('events.index') }}" method="GET"
      class="d-flex justify-content-center gap-2 mb-4">

    <input
        type="text"
        name="search"
        class="form-control"
        placeholder="Cari nama event..."
        value="{{ request('search') }}"
        style="max-width: 350px;"
    >

    <button type="submit"
            class="btn text-white"
            style="background-color: #960000;">
        Cari
    </button>

</form>

    <div class="d-flex justify-content-end mb-3">
    <a href="{{ route('events.create') }}"
       class="btn text-white"
       style="background-color: #960000;">
        + Tambah Event
    </a>
</div>

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead style="background-color: #960000; color: white;">
    <tr>
        <th>No</th>
        <th>Nama Event</th>
        <th>Deskripsi</th>
        <th>Kategori</th>
        <th>Silabus</th>
        <th>Durasi Sesi</th>
        <th>Aksi</th>
    </tr>
</thead>

            <tbody>
    @foreach ($events as $event)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $event->nama }}</td>
        <td>{{ $event->deskripsi }}</td>
        <td>{{ $event->kategori }}</td>
        <td>{{ $event->silabus ?: '-' }}</td>
        <td>{{ $event->durasi }} menit</td>

        <td>
            {{-- TOMBOL EDIT --}}
            <a href="{{ route('events.edit', $event->id) }}"
               class="btn btn-sm text-white mb-1"
               style="background-color: #960000;">
                Edit
            </a>

            {{-- TOMBOL HAPUS --}}
            <form action="{{ route('events.destroy', $event->id) }}"
                  method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus event ini?')">

                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-danger btn-sm">
                    Hapus
                </button>
            </form>
        </td>
    </tr>
    @endforeach
</tbody>
        </table>
    </div>

@endsection