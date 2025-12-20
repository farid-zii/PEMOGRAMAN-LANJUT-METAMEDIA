<x-layout>
    <div class="content-wrapper">

        <section class="content">
            <div class="container-fluid">

                <div class="card shadow-sm">
                    <div class="card-header">
                        <h3 class="card-title fw-bold">Edit Pembelian</h3>
                    </div>

                    <div class="card-body">

                        <form action="{{ route('pembelian.update',$pembelian->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="form-label">Produk</label>
                                <select name="id_product" class="form-control">
                                    @foreach(\App\Models\Product::all() as $p)
                                        <option value="{{ $p->id }}"
                                            {{ $p->id == $pembelian->id_product ? 'selected' : '' }}>
                                            {{ $p->nama_produk }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tanggal Beli</label>
                                <input type="date" name="tgl_beli"
                                       value="{{ $pembelian->tgl_beli }}"
                                       class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Harga Beli</label>
                                <input type="number" name="harga_beli"
                                       value="{{ $pembelian->harga_beli }}"
                                       class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Jumlah Beli</label>
                                <input type="number" name="jumlah_beli"
                                       value="{{ $pembelian->jumlah_beli }}"
                                       class="form-control">
                            </div>

                            {{-- <div class="mb-3">
                                <label class="form-label">Total</label>
                                <input type="number" name="total"
                                       value="{{ $pembelian->total }}"
                                       class="form-control">
                            </div> --}}

                            <button class="btn btn-primary">Update</button>
                            <a href="{{ route('pembelian.index') }}" class="btn btn-secondary">Kembali</a>
                        </form>

                    </div>
                </div>

            </div>
        </section>

    </div>
</x-layout>
