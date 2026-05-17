@extends('layouts.index')
@section('content')

<div class="container">
    <h2 class="mb-3 fw-bold">Detail Staff</h2>

    <div class="card" style="max-width: 500px;">
        <div class="card-body">

            <div class="text-center mb-3">
                @if ($staff->foto)
                    <img src="{{ asset('storage/' . $staff->foto) }}" width="120" height="120"
                        style="object-fit:cover; border-radius:50%;">
                @else
                    <img src="{{ asset('images/profile.jpg') }}" width="120" height="120"
                        style="object-fit:cover; border-radius:50%;">
                @endif
            </div>

            <table class="table table-bordered">
                <tr>
                    <th>NIP</th>
                    <td>{{ $staff->nip }}</td>
                </tr>
                <tr>
                    <th>Nama</th>
                    <td>{{ $staff->name }}</td>
                </tr>
                <tr>
                    <th>Gender</th>
                    <td>{{ $staff->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td>{{ $staff->alamat ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $staff->email ?? '-' }}</td>
                </tr>
            </table>

            <a href="{{ route('staff.index') }}" class="btn btn-secondary">Kembali</a>
            <a href="{{ route('staff.edit', $staff->id) }}" class="btn btn-warning">Edit</a>
        </div>
    </div>
</div>

@endsection