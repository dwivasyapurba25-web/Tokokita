@extends('layouts.app')
@section('title', 'Daftar Produk')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Daftar Produk Tersedia</h1>

    @can('isAdmin')
        <a href="/produk/create" class="btn btn-primary">
            Tambah Produk Baru
        </a>
    @endcan
</div>

<div class="row">
    @foreach ($data_produk as $item)
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100 border-0">

                {{-- Gambar Produk --}}
                <div class="bg-white text-center">
                    @if ($item->gambar)
                        <img src="{{ asset('storage/' . $item->gambar) }}"
                             alt="{{ $item->nama_produk }}"
                             class="img-fluid p-3"
                             style="height:250px; width:100%; object-fit:contain;">
                    @else
                        <img src="https://via.placeholder.com/400x250?text=Tidak+Ada+Foto"
                             alt="No Image"
                             class="img-fluid p-3"
                             style="height:250px; width:100%; object-fit:contain;">
                    @endif
                </div>

                <div class="card-body d-flex flex-column">

                    <h5 class="card-title fw-bold">
                        {{ $item->nama_produk }}
                    </h5>

                    <h5 class="text-primary fw-bold mb-2">
                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                    </h5>

                    @if ($item->deskripsi)
                        <p class="text-muted mb-3">
                            {{ $item->deskripsi }}
                        </p>
                    @endif

                    <p class="mb-3">
                        <strong>Stok :</strong> {{ $item->stok }}
                    </p>

                    @can('isAdmin')
                        <div class="mt-auto border-top pt-3">
                            <div class="d-grid gap-2">

                                <a href="/produk/{{ $item->id }}/edit"
                                   class="btn btn-warning">
                                    Edit
                                </a>

                                <form action="/produk/{{ $item->id }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger w-100">
                                        Hapus
                                    </button>

                                </form>

                            </div>
                        </div>
                    @endcan

                </div>

            </div>
        </div>
    @endforeach
</div>

@endsection