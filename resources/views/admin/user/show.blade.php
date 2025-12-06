@extends( 'admin.layouts.main')
@section( 'title', 'User Detail')

@section('content')

<div class="container mt-4">
    <h2 class="mb-4">Detail Karyawan</h2>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <span>{{ $user->name }} </span>
            <a href="{{ route('admin.users.index') }}" class="btn btn-light btn-sm">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4 font-weight-bold">Nama</div>
                <div class="col-md-8">{{ $user->name }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4 font-weight-bold">Jenis Kelamin:</div>
                <div class="col-md-8">{{ $user->gender == 'M' ? 'Male' : 'Female' }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4 font-weight-bold">Tanggal Lahir:</div>
                <div class="col-md-8">
                    {{ $user->date_of_birth ? \Carbon\Carbon::parse($user->date_of_birth)->format('d M Y') : '-' }}
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 font-weight-bold">Alamat:</div>
                <div class="col-md-8">{{ $user->address }}</div>
            </div>
        </div>
        <div class="card-footer text-end">
            @if (auth()->user()->role === 'admin')
            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-warning btn-sm">
                <i class="bi bi-pencil-square"></i> Edit
            </a>
            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">
                    <i class="bi bi-trash"></i> Hapus
                </button>
            </form>
            @endif
        </div>
    </div>
</div>

@endsection
