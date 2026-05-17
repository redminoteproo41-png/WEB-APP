@extends('layouts.index')
@section('content')

<div class="container">
    <div class="row">
        <div class="col-md-12">

            <h2 class="mb-3 fw-bold">Data Staff</h2>
            <a href="{{ route('staff.create') }}" class="btn btn-primary mb-3">Tambah Data Staff</a>

            @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <table class="table table-striped table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>NO</th>
                        <th>NIP</th>
                        <th>NAMA</th>
                        <th>GENDER</th>
                        <th>FOTO</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ar_staff as $index => $row)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $row->nip }}</td>
                        <td>{{ $row->name }}</td>
                        <td>{{ $row->gender }}</td>
                        <td>
                            @if ($row->foto)
                                <img src="{{ asset('storage/' . $row->foto) }}" alt="Foto" width="50" height="50"
                                    style="object-fit:cover; border-radius:4px;">
                            @else
                                <img src="{{ asset('images/profile.jpg') }}" alt="Foto" width="50" height="50"
                                    style="object-fit:cover; border-radius:4px;">
                            @endif
                        </td>
                        <td>
                            {{-- Tombol Detail --}}
                            <a href="{{ route('staff.show', $row->id) }}" class="btn btn-info btn-sm" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>

                            {{-- Tombol Edit --}}
                            <a href="{{ route('staff.edit', $row->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>

                            {{-- Tombol Hapus --}}
                            <form action="{{ route('staff.destroy', $row->id) }}" method="POST" style="display:inline-block;"
                                onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Tidak ada data staff.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

    </div>
</div>

@endsection