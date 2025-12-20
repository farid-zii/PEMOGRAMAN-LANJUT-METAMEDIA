<x-layout>
    <div class="content-wrapper">

        <section class="content">
            <div class="container-fluid">

                <div class="card shadow-sm">
                    <div class="card-header">
                        <h3 class="card-title fw-bold">Tambah Pembelian</h3>
                    </div>

                    <div class="card-body">

                        <form action="{{ route('pembelian.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Produk</label>
                                <select name="id_product" class="form-control">
                                    <option value="">-- Pilih Produk --</option>
                                    @foreach($products as $p)
                                        <option value="{{ $p->id }}">
                                            {{ $p->nama_produk }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tanggal Beli</label>
                                <input type="date" name="tgl_beli" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Harga Beli</label>
                                <input type="number" name="harga_beli" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Jumlah Beli</label>
                                <input type="number" name="jumlah_beli" class="form-control">
                            </div>

                            {{-- <div class="mb-3">
                                <label class="form-label">Total</label>
                                <input type="number" name="total" class="form-control">
                            </div> --}}

                            <button class="btn btn-primary">Simpan</button>
                            <a href="{{ route('pembelian.index') }}" class="btn btn-secondary">Kembali</a>
                        </form>

                    </div>
                </div>

            </div>
        </section>

    </div>

</x-layout>
