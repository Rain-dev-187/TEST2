@extends('layouts.admin')

@section('title', 'Daftar Mading')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0"><i class="fas fa-newspaper me-2 text-primary"></i>Daftar Mading</h4>
        <a href="{{ route('admin.mading.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Tambah Mading
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-hover table-bordered">
            <thead class="table-light">
                <tr>
                    <th style="width: 5%">No</th>
                    <th>Judul</th>
                    <th style="width: 10%">Penulis</th>
                    <th style="width: 10%">Status</th>
                    <th style="width: 10%">Views</th>
                    <th style="width: 12%">Tanggal</th>
                    <th style="width: 15%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($madings as $mading)
                    <tr>
                        <td>{{ ($madings->currentPage() - 1) * $madings->perPage() + $loop->iteration }}</td>
                        <td>
                            <strong>{{ $mading->judul }}</strong>
                            <br>
                            <small class="text-muted">{{ Str::limit($mading->konten, 50) }}</small>
                        </td>
                        <td>{{ $mading->user->name ?? 'Admin' }}</td>
                        <td>
                            @if ($mading->status == 'published')
                                <span class="badge bg-success"><i class="fas fa-check me-1"></i>Publish</span>
                            @elseif ($mading->status == 'draft')
                                <span class="badge bg-warning"><i class="fas fa-file me-1"></i>Draft</span>
                            @else
                                <span class="badge bg-secondary"><i class="fas fa-archive me-1"></i>Arsip</span>
                            @endif
                        </td>
                        <td><span class="badge bg-info">{{ $mading->views }}</span></td>
                        <td>
                            <small>{{ $mading->created_at->format('d M Y') }}</small>
                            <br>
                            <small class="text-muted">{{ $mading->created_at->format('H:i') }}</small>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('admin.mading.show', $mading->id) }}" 
                                   class="btn btn-info" title="Lihat">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.mading.edit', $mading->id) }}" 
                                   class="btn btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.mading.destroy', $mading->id) }}" 
                                      method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" 
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus?')" 
                                            title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <i class="fas fa-inbox text-muted" style="font-size: 3rem;"></i>
                            <p class="mt-3 text-muted">Tidak ada data mading</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($madings->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-4">
            <div>
                Menampilkan {{ $madings->firstItem() }} hingga {{ $madings->lastItem() }} 
                dari {{ $madings->total() }} data
            </div>
            {{ $madings->render() }}
        </div>
    @endif
@endsection
