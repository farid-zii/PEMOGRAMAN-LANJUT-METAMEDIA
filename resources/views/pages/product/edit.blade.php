<x-layout>
    <div class="content-wrapper">

        <section class="content">
            <div class="container-fluid">
                <div class="card card-primary shadow-sm">

                    <div class="card-header">
                        <h3 class="card-title fw-bold">Edit Data Produk</h3>
                    </div>

                    <form action="{{ route('product.update', $product->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="card-body">

                            {{-- Nama Produk --}}
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">Nama Produk</label>
                                <div class="col-md-9">
                                    <input type="text"
                                           name="nama_produk"
                                           class="form-control @error('nama_produk') is-invalid @enderror"
                                           value="{{ old('nama_produk', $product->nama_produk) }}"
                                           placeholder="Masukkan Nama Produk">

                                    @error('nama_produk')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- Harga --}}
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">Harga</label>
                                <div class="col-md-9">
                                    <input type="number"
                                           name="harga"
                                           class="form-control @error('harga') is-invalid @enderror"
                                           value="{{ old('harga', $product->harga) }}"
                                           min="0"
                                           placeholder="Masukkan Harga Produk">

                                    @error('harga')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- Stok --}}
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">Stok</label>
                                <div class="col-md-9">
                                    <input type="number"
                                           name="stok"
                                           class="form-control @error('stok') is-invalid @enderror"
                                           value="{{ old('stok', $product->stok) }}"
                                           min="0"
                                           placeholder="Masukkan Jumlah Stok">

                                    @error('stok')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                        </div>

                        <div class="card-footer text-end">
                            <a href="{{ route('product.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Update
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </section>

    </div>
</x-layout>
