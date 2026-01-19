@extends('layouts.admin')

@section('title', 'Detail Mading')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.mading.index') }}" class="text-decoration-none">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Mading
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">{{ $mading->judul }}</h5>
                </div>
                <div class="card-body">
                    @if ($mading->gambar)
                        <div class="mb-4">
                            <img src="{{ Storage::url($mading->gambar) }}" alt="{{ $mading->judul }}" 
                                 class="img-fluid rounded" style="max-width: 100%; height: auto;">
                        </div>
                    @endif
                    
                    <div class="mb-4">
                        {!! nl2br(e($mading->konten)) !!}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h6 class="mb-0">Informasi Mading</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Status</strong>
                        <br>
                        @if ($mading->status == 'published')
                            <span class="badge bg-success"><i class="fas fa-check me-1"></i>Publish</span>
                        @elseif ($mading->status == 'draft')
                            <span class="badge bg-warning"><i class="fas fa-file me-1"></i>Draft</span>
                        @else
                            <span class="badge bg-secondary"><i class="fas fa-archive me-1"></i>Arsip</span>
                        @endif
                    </div>

                    <div class="mb-3">
                        <strong>Penulis</strong>
                        <br>
                        {{ $mading->user->name ?? 'Admin' }}
                    </div>

                    <div class="mb-3">
                        <strong>Views</strong>
                        <br>
                        <span class="badge bg-info">{{ $mading->views }}</span>
                    </div>

                    <div class="mb-3">
                        <strong>Dibuat</strong>
                        <br>
                        {{ $mading->created_at->format('d M Y H:i') }}
                    </div>

                    <div class="mb-3">
                        <strong>Diperbarui</strong>
                        <br>
                        {{ $mading->updated_at->format('d M Y H:i') }}
                    </div>

                    @if ($mading->published_at)
                        <div class="mb-3">
                            <strong>Dipublikasi</strong>
                            <br>
                            {{ $mading->published_at->format('d M Y H:i') }}
                        </div>
                    @endif

                    <hr>

                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.mading.edit', $mading->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i>Edit
                        </a>
                        <form action="{{ route('admin.mading.destroy', $mading->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100" 
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus?')">
                                <i class="fas fa-trash me-2"></i>Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
