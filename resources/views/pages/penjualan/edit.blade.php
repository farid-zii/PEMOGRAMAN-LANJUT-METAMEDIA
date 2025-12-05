<x-layout>
    <div class="content-wrapper">

        <section class="content">
            <div class="container-fluid">

                <div class="card shadow-sm">

                    <div class="card-header">
                        <h3 class="card-title fw-bold">Edit Penjualan</h3>
                    </div>

                    <div class="card-body">

                        <form action="{{ route('penjualan.update', $penjualan->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <!-- Produk -->
                            <div class="mb-3">
                                <label class="form-label">Produk</label>
                                <select name="id_product" class="form-control @error('id_product') is-invalid @enderror">
                                    <option value="">-- Pilih Produk --</option>
                                    @foreach($products as $p)
                                        <option value="{{ $p->id }}"
                                            {{ $p->id == $penjualan->id_product ? 'selected' : '' }}>
                                            {{ $p->nama_produk }} - Rp. {{ $p->harga }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_product') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <!-- Tanggal -->
                            <div class="mb-3">
                                <label class="form-label">Tanggal Penjualan</label>
                                <input type="date"
                                       name="tanggal_penjualan"
                                       class="form-control @error('tanggal_penjualan') is-invalid @enderror"
                                       value="{{ $penjualan->tanggal_penjualan }}">
                                @error('tanggal_penjualan') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <!-- Jumlah -->
                            <div class="mb-3">
                                <label class="form-label">Jumlah</label>
                                <input type="number"
                                       name="jumlah"
                                       class="form-control @error('jumlah') is-invalid @enderror"
                                       value="{{ $penjualan->jumlah }}">
                                @error('jumlah') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <button class="btn btn-primary">Update</button>
                            <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Kembali</a>

                        </form>

                    </div>

                </div>

            </div>
        </section>

    </div>
</x-layout>
