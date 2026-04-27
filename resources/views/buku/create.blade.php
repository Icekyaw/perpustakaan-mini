@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">📖 Tambah Buku Baru</h5>
                </div>
                <div class="card-body">
                    
                    {{-- Error Validation --}}
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- ✅ PENTING: enctype="multipart/form-data" --}}
                    <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- Field Judul --}}
                        <div class="mb-3">
                            <label class="form-label">Judul Buku</label>
                            <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul') }}" required>
                            @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Field Pengarang --}}
                        <div class="mb-3">
                            <label class="form-label">Pengarang</label>
                            <input type="text" name="pengarang" class="form-control @error('pengarang') is-invalid @enderror" value="{{ old('pengarang') }}" required>
                            @error('pengarang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Field Tahun & Stok --}}
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tahun Terbit</label>
                                <input type="number" name="tahun_terbit" class="form-control @error('tahun_terbit') is-invalid @enderror" value="{{ old('tahun_terbit') }}" min="1900" max="2099" required>
                                @error('tahun_terbit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Stok</label>
                                <input type="number" name="stok" class="form-control @error('stok') is-invalid @enderror" value="{{ old('stok') }}" min="0" required>
                                @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        {{-- ✅ INPUT COVER: TARUH DI SINI --}}
                        <div class="mb-3">
                            <label class="form-label">Cover Buku (Opsional)</label>
                            <input type="file" name="cover" class="form-control @error('cover') is-invalid @enderror" accept="image/*">
                            @error('cover') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <small class="text-muted">Format: jpg, png, gif. Maksimal 2MB.</small>
                        </div>

                        {{-- Tombol Submit --}}
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">💾 Simpan</button>
                            <a href="{{ route('buku.index') }}" class="btn btn-secondary">↩ Kembali</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection