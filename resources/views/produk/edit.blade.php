@extends('layouts.app')
@section('title', 'Edit Produk')

@section('content')
<div class="row mt-4">
    <div class="col-md-8 mx-auto">
        <div class="card shadow-sm border-warning">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0">Edit Produk: {{ $produk->nama_produk }}</h4>
            </div>

            <div class="card-body">
                <form action="{{ url('/produk/'.$produk->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Nama Produk -->
                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text"
                               name="nama_produk"
                               value="{{ old('nama_produk', $produk->nama_produk) }}"
                               class="form-control @error('nama_produk') is-invalid @enderror">

                        @error('nama_produk')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Harga -->
                    <div class="mb-3">
                        <label class="form-label">Harga (Rp)</label>
                        <input type="number"
                               name="harga"
                               value="{{ old('harga', $produk->harga) }}"
                               class="form-control @error('harga') is-invalid @enderror">

                        @error('harga')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea
                            name="deskripsi"
                            rows="3"
                            class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $produk->deskripsi) }}</textarea>

                        @error('deskripsi')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Stok -->
                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number"
                               name="stok"
                               value="{{ old('stok', $produk->stok) }}"
                               class="form-control @error('stok') is-invalid @enderror">

                        @error('stok')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Gambar Lama -->
                    <div class="mb-3">
                        <label class="form-label">Foto Produk Saat Ini</label><br>

                        @if($produk->gambar)
                            <img src="{{ asset('storage/'.$produk->gambar) }}"
                                 alt="Foto Produk"
                                 class="img-thumbnail"
                                 width="200">
                        @else
                            <p class="text-muted">Belum ada gambar.</p>
                        @endif
                    </div>

                    <!-- Upload Gambar Baru -->
                    <div class="mb-3">
                        <label class="form-label">Ganti Foto Produk</label>

                        <input type="file"
                               name="gambar"
                               class="form-control @error('gambar') is-invalid @enderror"
                               accept="image/*">

                        <div class="form-text">
                            Kosongkan jika tidak ingin mengganti gambar.
                        </div>

                        @error('gambar')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-warning">
                        Simpan Perubahan
                    </button>

                    <a href="{{ url('/produk') }}" class="btn btn-secondary">
                        Batal
                    </a>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection