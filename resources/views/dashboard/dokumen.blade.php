@extends('layouts.dashboard')

@section('title', 'Dokumen - CV BIMA TECHNOLOGIES')
@section('page-title', 'Dokumen')

@section('content')
    <div class="cms-page-heading">
        <div>
            <div class="page-pretitle">DOKUMEN INTERNAL</div>
            <h1 class="page-title">Dokumen perusahaan</h1>
            <p class="text-secondary">Simpan dan kelola dokumen perusahaan pada perangkat ini.</p>
        </div>
    </div>

    <div class="row row-cards">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Upload dokumen</h2>
                    <div class="card-actions text-secondary">PDF, DOC, DOCX, XLS, XLSX, JPG, PNG</div>
                </div>
                <div class="card-body">
                    <form id="documentForm" class="row g-3">
                        @csrf
                        <div class="col-md-6">
                            <label class="form-label" for="documentName">Nama dokumen</label>
                            <input class="form-control" type="text" id="documentName" placeholder="Contoh: Proposal Kerja Sama" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="documentType">Jenis dokumen</label>
                            <select class="form-select" id="documentType">
                                <option value="Proposal">Proposal</option>
                                <option value="Laporan">Laporan</option>
                                <option value="Kerja Sama">Kerja Sama</option>
                                <option value="Dokumen Lainnya">Dokumen Lainnya</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label" for="documentFile">Pilih file</label>
                            <input class="form-control" type="file" id="documentFile" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png" required>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">Simpan dokumen</button>
                        </div>
                    </form>
                    <div id="documentResult" class="document-result"></div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Dokumen tersimpan</h2>
                    <div class="card-actions d-flex align-items-center gap-3">
                        <span class="text-secondary"><strong id="documentCountLarge">0</strong> dokumen</span>
                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="clearAllDocuments()">Hapus semua</button>
                    </div>
                </div>
                <div class="card-body">
                    <div id="documentList" class="document-list"></div>
                </div>
            </div>
        </div>
    </div>
@endsection
