@extends('layouts.admin')

@section('title', 'Edit Mading')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.mading.index') }}" class="text-decoration-none">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Mading
        </a>
    </div>

    <div class="form-card">
        <h5 class="mb-4"><i class="fas fa-edit me-2 text-warning"></i>Edit Mading</h5>
        
        <form action="{{ route('admin.mading.update', $mading->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-lg-8">
                    <div class="mb-4">
                        <label class="form-label">Judul Mading <span class="text-danger">*</span></label>
                        <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" 
                               value="{{ old('judul', $mading->judul) }}" placeholder="Masukkan judul mading" required>
                        @error('judul')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Konten Mading <span class="text-danger">*</span></label>
                        <textarea name="konten" class="form-control @error('konten') is-invalid @enderror" 
                                  rows="15" placeholder="Tulis konten mading di sini" required>{{ old('konten', $mading->konten) }}</textarea>
                        @error('konten')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="mb-4">
                        <label class="form-label">Gambar</label>
                        @if($mading->gambar)
                            <div class="mb-3">
                                <img src="{{ Storage::url($mading->gambar) }}" alt="{{ $mading->judul }}" class="img-thumbnail" style="max-width: 100%; height: auto;">
                                <small class="d-block mt-2 text-muted">Gambar saat ini</small>
                            </div>
                        @endif
                        <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror" 
                               accept="image/*">
                        <small class="form-text text-muted">Format: JPG, PNG, GIF. Maksimal 2 MB (Kosongkan jika tidak ingin mengubah)</small>
                        @error('gambar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="">Pilih Status</option>
                            <option value="draft" {{ old('status', $mading->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ old('status', $mading->status) == 'published' ? 'selected' : '' }}>Publish</option>
                            <option value="archived" {{ old('status', $mading->status) == 'archived' ? 'selected' : '' }}>Arsip</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <button type="submit" class="btn btn-warning w-100">
                            <i class="fas fa-save me-2"></i>Update Mading
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
