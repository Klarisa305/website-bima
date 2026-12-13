@extends('layouts.dashboard')

@section('title', 'Warna Tema - CV BIMA TECHNOLOGIES')
@section('page-title', 'Warna Tema')

@section('content')
    <div class="cms-page-heading">
        <div>
            <div class="page-pretitle">TAMPILAN WEBSITE</div>
            <h1 class="page-title">Warna Tema</h1>
            <p class="text-secondary">Atur warna utama, aksen, latar, dan permukaan untuk seluruh website.</p>
        </div>
    </div>

    <div class="row row-cards">
        <div class="col-lg-7">
            <form method="POST" action="{{ route('dashboard.theme.update') }}" enctype="multipart/form-data" class="card">
                @csrf
                @method('PUT')
                <div class="card-header">
                    <h2 class="card-title">Palet warna website</h2>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        @foreach ([
                            'primary_color' => ['Warna utama', 'Tombol dan sorotan utama'],
                            'accent_color' => ['Warna aksen', 'Teks dan elemen gelap'],
                            'background_color' => ['Warna latar', 'Latar bagian dan area halaman'],
                            'surface_color' => ['Warna permukaan', 'Latar kartu dan konten'],
                        ] as $key => [$label, $description])
                            <div class="col-sm-6">
                                <label class="form-label" for="{{ $key }}">{{ $label }}</label>
                                <div class="d-flex align-items-center gap-3">
                                    <input
                                        class="form-control form-control-color @error($key) is-invalid @enderror"
                                        type="color"
                                        id="{{ $key }}"
                                        name="{{ $key }}"
                                        value="{{ old($key, $theme->$key) }}"
                                        title="Pilih {{ strtolower($label) }}"
                                        required
                                    >
                                    <span class="text-secondary">{{ $description }}</span>
                                </div>
                                @error($key)
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        @endforeach
                        <div class="col-12">
                            <label class="form-label" for="logo">Logo website</label>
                            @if ($theme->logo_path)
                                <div class="mb-3">
                                    <img class="cms-logo-preview" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($theme->logo_path) }}" alt="Logo website saat ini">
                                </div>
                            @endif
                            <input class="form-control" type="file" id="logo" name="logo" accept="image/*">
                            <small class="form-hint">Unggah logo baru untuk mengganti logo navbar. Maksimal 5 MB.</small>
                            @if ($theme->logo_path)
                                <label class="form-check mt-3">
                                    <input class="form-check-input" type="checkbox" name="remove_logo" value="1">
                                    <span class="form-check-label">Kembali ke logo bawaan</span>
                                </label>
                            @endif
                            @error('logo')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button class="btn btn-primary" type="submit">Simpan Warna Tema</button>
                </div>
            </form>
        </div>

        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header">
                    <h2 class="card-title">Pratinjau palet</h2>
                </div>
                <div class="card-body">
                    <div class="cms-theme-preview" style="--preview-primary: {{ $theme->primary_color }}; --preview-accent: {{ $theme->accent_color }}; --preview-background: {{ $theme->background_color }}; --preview-surface: {{ $theme->surface_color }};">
                        <div class="cms-theme-preview-top">BIMA TECHNOLOGIES</div>
                        <div class="cms-theme-preview-body">
                            <span class="cms-theme-preview-label">WEBSITE PREVIEW</span>
                            <h3>Solusi digital untuk masa depan</h3>
                            <p>Warna utama dan permukaan akan digunakan pada halaman publik.</p>
                            <button type="button">Tombol utama</button>
                        </div>
                    </div>
                    <p class="text-secondary small mt-3 mb-0">Pratinjau menerapkan perubahan setelah disimpan.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
