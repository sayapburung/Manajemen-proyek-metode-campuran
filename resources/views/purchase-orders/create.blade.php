@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Tambah Purchase Order</h1>
    <a href="{{ route('purchase-orders.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('purchase-orders.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nama_konsumen" class="form-label">Nama Konsumen</label>
                            <input type="text" class="form-control @error('nama_konsumen') is-invalid @enderror" 
                                   id="nama_konsumen" name="nama_konsumen" value="{{ old('nama_konsumen') }}" required>
                            @error('nama_konsumen')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="jenis_po" class="form-label">Jenis PO</label>
                            <input type="text" class="form-control @error('jenis_po') is-invalid @enderror" 
                                   id="jenis_po" name="jenis_po" value="{{ old('jenis_po') }}" required>
                            @error('jenis_po')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="jumlah" class="form-label">Jumlah</label>
                            <input type="number" class="form-control @error('jumlah') is-invalid @enderror" 
                                   id="jumlah" name="jumlah" value="{{ old('jumlah') }}" min="1" required>
                            @error('jumlah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="meteran" class="form-label">Meteran</label>
                            <div class="input-group">
                                <input type="number" class="form-control @error('meteran') is-invalid @enderror" 
                                       id="meteran" name="meteran" value="{{ old('meteran') }}" step="0.01" min="0" required>
                                <span class="input-group-text">m</span>
                            </div>
                            @error('meteran')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_order" class="form-label">Tanggal Order</label>
                            <input type="date" class="form-control @error('tanggal_order') is-invalid @enderror" 
                                   id="tanggal_order" name="tanggal_order" value="{{ old('tanggal_order') }}" required>
                            @error('tanggal_order')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="deadline" class="form-label">Deadline</label>
                            <input type="date" class="form-control @error('deadline') is-invalid @enderror" 
                                   id="deadline" name="deadline" value="{{ old('deadline') }}" required>
                            @error('deadline')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="file" class="form-label">File (Optional)</label>
                        <input type="file" class="form-control @error('file') is-invalid @enderror" 
                               id="file" name="file" accept=".pdf,.doc,.docx">
                        <div class="form-text">Format: PDF, DOC, DOCX. Max: 10MB</div>
                        @error('file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="gambar_desain" class="form-label">Gambar Desain</label>
                        <input type="file" class="form-control @error('gambar_desain.*') is-invalid @enderror" 
                               id="gambar_desain" name="gambar_desain[]" accept="image/*" multiple>
                        <div class="form-text">Format: JPEG, PNG, JPG, GIF. Max: 5MB per file</div>
                        @error('gambar_desain.*')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Simpan PO
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Informasi</h6>
            </div>
            <div class="card-body">
                <p class="text-muted small">
                    Setelah PO dibuat, sistem akan otomatis membuat workflow dengan 6 tahap:
                </p>
                <ol class="small text-muted">
                    <li>Desain/Layout</li>
                    <li>Printing</li>
                    <li>Press</li>
                    <li>QC</li>
                    <li>Pengiriman</li>
                    <li>Selesai</li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection