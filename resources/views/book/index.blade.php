@extends('book.layout')

@section('title', 'Daftar Buku - Pepus')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h1 class="display-5 fw-bold text-dark-custom mb-1 tracking-tight">Koleksi Buku</h1>
        <p class="text-muted-custom fs-5 mb-0">Kelola daftar buku perpustakaan Anda dengan mudah.</p>
    </div>
    <a href="{{ route('book.create') }}" class="btn btn-primary-custom d-flex align-items-center gap-2">
        <i class="fas fa-plus"></i> Tambah Buku Baru
    </a>
</div>

<!-- Table Container -->
<div class="card card-custom border-0 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-borderless mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th>Genre</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($books as $key => $item)
                    <tr>
                        <td class="ps-4 text-muted-custom fw-medium">{{ $key + 1 }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-light rounded p-2 d-flex align-items-center justify-content-center border">
                                    <i class="fas fa-book text-muted-custom fs-4"></i>
                                </div>
                                <span class="fw-semibold text-dark-custom">{{ $item->title }}</span>
                            </div>
                        </td>
                        <td class="text-dark-custom">{{ $item->author }}</td>
                        <td class="text-muted-custom">{{ $item->publisher }}</td>
                        <td>
                            <span class="badge rounded-pill bg-light text-dark border px-3 py-2 fw-medium" style="border-color: rgba(0,0,0,0.18) !important;">
                                {{ $item->genre }}
                            </span>
                        </td>
                        <td class="text-end pe-4">
                            <form action="{{ route('book.destroy', $item->id) }}" method="POST" class="d-inline-flex gap-2">
                                <a href="{{ route('book.edit', $item->id) }}" class="btn btn-sm btn-outline-warning rounded px-3 py-2" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded px-3 py-2" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center text-muted-custom py-4">
                                <i class="fas fa-inbox mb-3" style="font-size: 4rem; opacity: 0.3;"></i>
                                <h4 class="text-dark-custom fw-semibold mb-2">Belum ada buku</h4>
                                <p class="fs-5">Silakan tambahkan buku baru ke dalam koleksi perpustakaan Anda.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
