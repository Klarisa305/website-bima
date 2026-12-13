@extends('layouts.dashboard')

@section('title', 'Data Proyek - CV BIMA TECHNOLOGIES')
@section('page-title', 'Data Proyek')

@section('content')
    <div class="cms-page-heading">
        <div>
            <div class="page-pretitle">PORTOFOLIO WEBSITE</div>
            <h1 class="page-title">Data Proyek</h1>
            <p class="text-secondary">Tambah, perbarui, dan hapus proyek yang ditampilkan pada website.</p>
        </div>
    </div>

    <details class="card mb-4 cms-create-panel">
        <summary class="card-header">
            <span class="card-title">Tambah proyek baru</span>
            <span class="text-secondary">Buka formulir</span>
        </summary>
        <div class="card-body">
            <form method="POST" action="{{ route('dashboard.projects.store') }}" enctype="multipart/form-data" class="row g-3">
                @csrf
                <div class="col-md-6">
                    <label class="form-label" for="new-project-title">Nama proyek</label>
                    <input class="form-control" id="new-project-title" name="title" value="{{ old('title') }}" maxlength="255" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="new-project-category">Kategori</label>
                    <select class="form-select" id="new-project-category" name="category" required>
                        <option value="web">Web & Sistem Informasi</option>
                        <option value="digital">Digital System</option>
                        <option value="monitoring">Smart Monitoring</option>
                        <option value="support">IT Support & Infrastruktur</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="new-project-client">Klien / fokus</label>
                    <input class="form-control" id="new-project-client" name="client" value="{{ old('client') }}" maxlength="255">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="new-project-year">Tahun / keterangan</label>
                    <input class="form-control" id="new-project-year" name="year" value="{{ old('year') }}" maxlength="24">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="new-project-sort">Urutan tampil (opsional)</label>
                    <input class="form-control" id="new-project-sort" name="sort_order" type="number" min="0" value="{{ old('sort_order') }}">
                </div>
                <div class="col-12">
                    <label class="form-label" for="new-project-description">Deskripsi</label>
                    <textarea class="form-control" id="new-project-description" name="description" rows="3" maxlength="10000" required>{{ old('description') }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="new-project-image">Gambar proyek (opsional)</label>
                    <input class="form-control" id="new-project-image" type="file" name="image" accept="image/*">
                    <small class="form-hint">Maksimal 5 MB. Format gambar umum.</small>
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <label class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_featured" value="1">
                        <span class="form-check-label">Tampilkan sebagai proyek unggulan di Home</span>
                    </label>
                </div>
                <div class="col-12">
                    <button class="btn btn-primary" type="submit">Tambah Proyek</button>
                </div>
            </form>
        </div>
    </details>

    <div class="d-flex align-items-center justify-content-between mb-3">
        <h2 class="h3 mb-0">Semua proyek</h2>
        <span class="text-secondary">{{ $projects->total() }} proyek</span>
    </div>

    <div class="cms-record-list">
        @forelse ($projects as $project)
            <details class="card cms-record">
                <summary class="card-body cms-record-summary">
                    <div class="cms-record-avatar">
                        @if ($project->image_path)
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($project->image_path) }}" alt="">
                        @else
                            {{ strtoupper(substr($project->title, 0, 1)) }}
                        @endif
                    </div>
                    <div class="cms-record-info">
                        <strong>{{ $project->title }}</strong>
                        <span>{{ strtoupper($project->category) }} · {{ $project->client ?: 'Tanpa klien' }}</span>
                    </div>
                    @if ($project->is_featured)
                        <span class="badge bg-blue-lt">Unggulan</span>
                    @endif
                    <span class="cms-record-expand">Edit</span>
                </summary>
                <div class="card-body border-top">
                    <form method="POST" action="{{ route('dashboard.projects.update', $project) }}" enctype="multipart/form-data" class="row g-3">
                        @csrf
                        @method('PUT')
                        <div class="col-md-6">
                            <label class="form-label" for="project-title-{{ $project->id }}">Nama proyek</label>
                            <input class="form-control" id="project-title-{{ $project->id }}" name="title" value="{{ $project->title }}" maxlength="255" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="project-category-{{ $project->id }}">Kategori</label>
                            <select class="form-select" id="project-category-{{ $project->id }}" name="category" required>
                                @foreach (['web' => 'Web & Sistem Informasi', 'digital' => 'Digital System', 'monitoring' => 'Smart Monitoring', 'support' => 'IT Support & Infrastruktur'] as $value => $label)
                                    <option value="{{ $value }}" @selected($project->category === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="project-client-{{ $project->id }}">Klien / fokus</label>
                            <input class="form-control" id="project-client-{{ $project->id }}" name="client" value="{{ $project->client }}" maxlength="255">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="project-year-{{ $project->id }}">Tahun / keterangan</label>
                            <input class="form-control" id="project-year-{{ $project->id }}" name="year" value="{{ $project->year }}" maxlength="24">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="project-sort-{{ $project->id }}">Urutan tampil</label>
                            <input class="form-control" id="project-sort-{{ $project->id }}" name="sort_order" type="number" min="0" value="{{ $project->sort_order }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="project-description-{{ $project->id }}">Deskripsi</label>
                            <textarea class="form-control" id="project-description-{{ $project->id }}" name="description" rows="3" maxlength="10000" required>{{ $project->description }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="project-image-{{ $project->id }}">Ganti gambar (opsional)</label>
                            <input class="form-control" id="project-image-{{ $project->id }}" type="file" name="image" accept="image/*">
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <label class="form-check">
                                <input type="hidden" name="is_featured" value="0">
                                <input class="form-check-input" type="checkbox" name="is_featured" value="1" @checked($project->is_featured)>
                                <span class="form-check-label">Proyek unggulan di Home</span>
                            </label>
                        </div>
                        <div class="col-12 d-flex flex-wrap gap-2">
                            <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
                        </div>
                    </form>
                    <form method="POST" action="{{ route('dashboard.projects.destroy', $project) }}" class="mt-3" onsubmit="return confirm('Hapus proyek ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline-danger btn-sm" type="submit">Hapus proyek</button>
                    </form>
                </div>
            </details>
        @empty
            <div class="card card-body text-secondary">Belum ada data proyek.</div>
        @endforelse
    </div>

    <div class="mt-4">{{ $projects->links() }}</div>
@endsection
