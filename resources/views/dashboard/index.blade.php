@extends('layouts.dashboard')

@section('title', 'Dashboard - CV BIMA TECHNOLOGIES')
@section('page-title', 'Ringkasan')

@section('content')
    <div class="cms-page-heading">
        <div>
            <div class="page-pretitle">RINGKASAN WEBSITE</div>
            <h1 class="page-title">Selamat datang, {{ auth()->user()->name }}</h1>
            <p class="text-secondary">Kelola konten dan data website Bima Technologies dari satu tempat.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('home') }}" target="_blank" rel="noopener">Lihat Website</a>
    </div>

    <div class="row row-cards mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card dashboard-stat">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="subheader">Proyek</div>
                            <div class="h1 mb-1">{{ $projectCount }}</div>
                            <div class="text-secondary">Data portofolio website</div>
                        </div>
                        <span class="cms-stat-icon bg-blue-lt">↗</span>
                    </div>
                    <a class="stretched-link" href="{{ route('dashboard.projects.index') }}" aria-label="Kelola data proyek"></a>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card dashboard-stat">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="subheader">Mitra</div>
                            <div class="h1 mb-1">{{ $partnerCount }}</div>
                            <div class="text-secondary">Data kerja sama</div>
                        </div>
                        <span class="cms-stat-icon bg-green-lt">◎</span>
                    </div>
                    <a class="stretched-link" href="{{ route('dashboard.partners.index') }}" aria-label="Kelola data mitra"></a>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card dashboard-stat">
                <div class="card-body">
                    <div class="subheader">Konten</div>
                    <div class="h1 mb-1">{{ count(config('cms.pages')) }}</div>
                    <div class="text-secondary">Bagian website dapat diedit</div>
                    <a class="stretched-link" href="{{ route('dashboard.content.edit', 'home') }}" aria-label="Edit konten website"></a>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card dashboard-stat">
                <div class="card-body">
                    <div class="subheader">Tema</div>
                    <div class="h1 mb-1">Aktif</div>
                    <div class="text-secondary">Warna website tersimpan</div>
                    <a class="stretched-link" href="{{ route('dashboard.theme.edit') }}" aria-label="Ubah tema website"></a>
                </div>
            </div>
        </div>
    </div>

    <div class="row row-cards">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header">
                    <h2 class="card-title">Kelola Halaman Website</h2>
                </div>
                <div class="list-group list-group-flush">
                    @foreach (['home' => 'Home', 'about' => 'About', 'project' => 'Halaman Proyek', 'kerjasama' => 'Kerja Sama', 'footer' => 'Footer & Kontak'] as $page => $label)
                        <a class="list-group-item list-group-item-action d-flex align-items-center justify-content-between" href="{{ route('dashboard.content.edit', $page) }}">
                            <span>{{ $label }}</span>
                            <span class="text-secondary">Edit konten →</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header">
                    <h2 class="card-title">Akses Cepat</h2>
                </div>
                <div class="card-body d-grid gap-2">
                    <a class="btn btn-outline-primary" href="{{ route('dashboard.projects.index') }}">Tambah atau ubah proyek</a>
                    <a class="btn btn-outline-primary" href="{{ route('dashboard.partners.index') }}">Tambah atau ubah mitra</a>
                    <a class="btn btn-outline-primary" href="{{ route('dashboard.theme.edit') }}">Atur warna tema</a>
                    <a class="btn btn-outline-secondary" href="{{ route('dashboard.dokumen') }}">Buka dokumen internal</a>
                </div>
            </div>
        </div>
    </div>
@endsection
