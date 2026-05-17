@extends('layouts.index')
@section('content')

<div class="container">
    <h2 class="mb-3 fw-bold">Edit Data Staff</h2>

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('staff.update', $staff->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">NIP</label>
            <input type="text" name="nip" class="form-control" value="{{ old('nip', $staff->nip) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $staff->name) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Gender</label><br>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="gender" id="genderL" value="L"
                    {{ old('gender', $staff->gender) == 'L' ? 'checked' : '' }} required>
                <label class="form-check-label" for="genderL">Laki-laki</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="gender" id="genderP" value="P"
                    {{ old('gender', $staff->gender) == 'P' ? 'checked' : '' }}>
                <label class="form-check-label" for="genderP">Perempuan</label>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $staff->alamat) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $staff->email) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Foto Saat Ini</label><br>
            @if ($staff->foto)
                <img src="{{ asset('storage/' . $staff->foto) }}" width="80" height="80"
                    style="object-fit:cover; border-radius:4px;" class="mb-2">
            @else
                <span class="text-muted">Tidak ada foto</span>
            @endif
            <input type="file" name="foto" class="form-control mt-2" accept="image/*">
            <small class="text-muted">Kosongkan jika tidak ingin mengganti foto</small>
        </div>

        <a href="{{ route('staff.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>

@endsection