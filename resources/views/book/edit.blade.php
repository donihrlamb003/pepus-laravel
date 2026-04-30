@extends('book.layout')

@section('title', 'Edit Buku - Pepus')

@section('content')
<div class="mb-4">
    <a href="{{ route('book.index') }}" class="text-decoration-none text-muted-custom d-inline-flex align-items-center gap-2 mb-3 fs-6 fw-medium">
        <i class="fas fa-arrow-left"></i> Kembali ke Daftar Buku
    </a>
    <h1 class="display-6 fw-bold text-dark-custom mb-1">Edit Data Buku</h1>
    <p class="text-muted-custom fs-5">Perbarui informasi buku di bawah ini.</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-custom p-4 border-top-primary">
            <style>
                .border-top-primary {
                    border-top: 4px solid var(--primary-color) !important;
                }
            </style>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger bg-white border border-danger text-danger p-3 mb-4 rounded-3" role="alert">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-exclamation-circle fs-5 me-2"></i>
                            <strong class="fs-5">Terdapat kesalahan:</strong>
                        </div>
                        <ul class="mb-0 fs-6 ms-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('book.update', $book->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row g-4 mb-4">
                        <div class="col-12">
                            <label for="title" class="form-label">Judul Buku <span class="text-danger">*</span></label>
                            <input type="text" id="title" name="title" value="{{ old('title', $book->title) }}" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label for="author" class="form-label">Nama Penulis <span class="text-danger">*</span></label>
                            <input type="text" id="author" name="author" value="{{ old('author', $book->author) }}" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label for="publisher" class="form-label">Penerbit <span class="text-danger">*</span></label>
                            <input type="text" id="publisher" name="publisher" value="{{ old('publisher', $book->publisher) }}" class="form-control" required>
                        </div>

                        <div class="col-12">
                            <label for="genre" class="form-label">Genre <span class="text-danger">*</span></label>
                            <input type="text" id="genre" name="genre" value="{{ old('genre', $book->genre) }}" class="form-control" required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-3 pt-4 border-top">
                        <a href="{{ route('book.index') }}" class="btn btn-outline-custom">Batal</a>
                        <button type="submit" class="btn btn-primary-custom d-flex align-items-center gap-2">
                            <i class="fas fa-save"></i> Perbarui
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
