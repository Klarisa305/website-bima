@extends('layouts.dashboard')

@section('title', 'Data Mitra - CV BIMA TECHNOLOGIES')
@section('page-title', 'Data Mitra')

@section('content')
    <div class="cms-page-heading">
        <div>
            <div class="page-pretitle">KERJA SAMA WEBSITE</div>
            <h1 class="page-title">Data Mitra</h1>
            <p class="text-secondary">Kelola nama, kategori, deskripsi, dan logo mitra kerja sama.</p>
        </div>
    </div>

    <details class="card mb-4 cms-create-panel">
        <summary class="card-header">
            <span class="card-title">Tambah mitra baru</span>
            <span class="text-secondary">Buka formulir</span>
        </summary>
        <div class="card-body">
            <form method="POST" action="{{ route('dashboard.partners.store') }}" enctype="multipart/form-data" class="row g-3">
                @csrf
                <div class="col-md-6">
                    <label class="form-label" for="new-partner-name">Nama mitra</label>
                    <input class="form-control" id="new-partner-name" name="name" value="{{ old('name') }}" maxlength="255" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="new-partner-category">Kategori / hubungan</label>
                    <input class="form-control" id="new-partner-category" name="category" value="{{ old('category', 'Business Partner') }}" maxlength="255">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="new-partner-sort">Urutan tampil (opsional)</label>
                    <input class="form-control" id="new-partner-sort" name="sort_order" type="number" min="0" value="{{ old('sort_order') }}">
                </div>
                <div class="col-12">
                    <label class="form-label" for="new-partner-description">Deskripsi</label>
                    <textarea class="form-control" id="new-partner-description" name="description" rows="3" maxlength="5000">{{ old('description') }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="new-partner-logo">Logo (opsional)</label>
                    <input class="form-control" id="new-partner-logo" type="file" name="logo" accept="image/*">
                    <small class="form-hint">Maksimal 5 MB. Format gambar umum.</small>
                </div>
                <div class="col-12">
                    <button class="btn btn-primary" type="submit">Tambah Mitra</button>
                </div>
            </form>
        </div>
    </details>

    <div class="d-flex align-items-center justify-content-between mb-3">
        <h2 class="h3 mb-0">Semua mitra</h2>
        <span class="text-secondary">{{ $partners->total() }} mitra</span>
    </div>

    <div class="cms-record-list">
        @forelse ($partners as $partner)
            <details class="card cms-record">
                <summary class="card-body cms-record-summary">
                    <div class="cms-record-avatar">
                        @if ($partner->logo_path)
                            @php
                                $logoUrl = str_starts_with($partner->logo_path, 'image/')
                                    ? asset($partner->logo_path)
                                    : \Illuminate\Support\Facades\Storage::disk('public')->url($partner->logo_path);
                            @endphp
                            <img src="{{ $logoUrl }}" alt="">
                        @else
                            {{ strtoupper(substr($partner->name, 0, 1)) }}
                        @endif
                    </div>
                    <div class="cms-record-info">
                        <strong>{{ $partner->name }}</strong>
                        <span>{{ $partner->category ?: 'Tanpa kategori' }}</span>
                    </div>
                    <span class="cms-record-expand">Edit</span>
                </summary>
                <div class="card-body border-top">
                    <form method="POST" action="{{ route('dashboard.partners.update', $partner) }}" enctype="multipart/form-data" class="row g-3">
                        @csrf
                        @method('PUT')
                        <div class="col-md-6">
                            <label class="form-label" for="partner-name-{{ $partner->id }}">Nama mitra</label>
                            <input class="form-control" id="partner-name-{{ $partner->id }}" name="name" value="{{ $partner->name }}" maxlength="255" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="partner-category-{{ $partner->id }}">Kategori / hubungan</label>
                            <input class="form-control" id="partner-category-{{ $partner->id }}" name="category" value="{{ $partner->category }}" maxlength="255">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="partner-sort-{{ $partner->id }}">Urutan tampil</label>
                            <input class="form-control" id="partner-sort-{{ $partner->id }}" name="sort_order" type="number" min="0" value="{{ $partner->sort_order }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="partner-description-{{ $partner->id }}">Deskripsi</label>
                            <textarea class="form-control" id="partner-description-{{ $partner->id }}" name="description" rows="3" maxlength="5000">{{ $partner->description }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="partner-logo-{{ $partner->id }}">Ganti logo (opsional)</label>
                            <input class="form-control" id="partner-logo-{{ $partner->id }}" type="file" name="logo" accept="image/*">
                        </div>
                        <div class="col-12">
                            <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
                        </div>
                    </form>
                    <form method="POST" action="{{ route('dashboard.partners.destroy', $partner) }}" class="mt-3" onsubmit="return confirm('Hapus mitra ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline-danger btn-sm" type="submit">Hapus mitra</button>
                    </form>
                </div>
            </details>
        @empty
            <div class="card card-body text-secondary">Belum ada data mitra.</div>
        @endforelse
    </div>

    <div class="mt-4">{{ $partners->links() }}</div>
@endsection
