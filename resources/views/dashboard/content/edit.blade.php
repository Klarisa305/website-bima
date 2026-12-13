@extends('layouts.dashboard')

@section('title', 'Edit '.$pageConfig['label'].' - CV BIMA TECHNOLOGIES')
@section('page-title', 'Konten '.$pageConfig['label'])

@section('content')
    <div class="cms-page-heading">
        <div>
            <div class="page-pretitle">EDITOR WEBSITE</div>
            <h1 class="page-title">Edit {{ $pageConfig['label'] }}</h1>
            <p class="text-secondary">Perubahan akan langsung ditampilkan pada website publik.</p>
        </div>
        <a class="btn btn-outline-secondary" href="{{ route('home') }}" target="_blank" rel="noopener">Lihat Website</a>
    </div>

    <form method="POST" action="{{ route('dashboard.content.update', $page) }}">
        @csrf
        @method('PUT')

        @foreach ($sections as $sectionTitle => $fields)
            <section class="card mb-3">
                <div class="card-header">
                    <h2 class="card-title">{{ $sectionTitle }}</h2>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach ($fields as $key => $field)
                            <div class="{{ $field['type'] === 'textarea' ? 'col-12' : 'col-md-6' }}">
                                <label class="form-label" for="content-{{ $key }}">{{ $field['label'] }}</label>
                                @if ($field['type'] === 'textarea')
                                    <textarea
                                        class="form-control @error('content.'.$key) is-invalid @enderror"
                                        id="content-{{ $key }}"
                                        name="content[{{ $key }}]"
                                        rows="4"
                                        maxlength="10000"
                                        required
                                    >{{ old('content.'.$key, $content[$key]) }}</textarea>
                                @else
                                    <input
                                        class="form-control @error('content.'.$key) is-invalid @enderror"
                                        type="text"
                                        id="content-{{ $key }}"
                                        name="content[{{ $key }}]"
                                        value="{{ old('content.'.$key, $content[$key]) }}"
                                        maxlength="255"
                                        required
                                    >
                                @endif
                                @error('content.'.$key)
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endforeach

        <div class="cms-form-actions">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a class="btn btn-outline-secondary" href="{{ route('dashboard') }}">Kembali ke Dashboard</a>
        </div>
    </form>
@endsection
