<x-layout>
    <div class="content-wrapper">

        <section class="content">
            <div class="container-fluid">

                <div class="card shadow-sm">

                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title fw-bold">Data Pembelian</h3>
                            <a href="{{ route('pembelian.create') }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-plus"></i> Tambah Pembelian
                            </a>
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped text-nowrap">
                                <thead class="table-primary text-center">
                                    <tr>
                                        <th>No</th>
                                        <th>Produk</th>
                                        <th>Harga Beli</th>
                                        <th>Jumlah</th>
                                        <th>Total</th>
                                        <th>Tanggal Beli</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($datas as $item)
                                    <tr>
                                        <td class="text-center">
                                            {{ ($datas->currentPage()-1)*$datas->perPage() + $loop->iteration }}
                                        </td>
                                        <td>{{ $item->product->nama_produk ?? '-' }}</td>
                                        <td class="text-end">Rp {{ number_format($item->harga_beli,0,',','.') }}</td>
                                        <td class="text-center">{{ $item->jumlah_beli }}</td>
                                        <td class="text-end fw-bold">Rp {{ number_format($item->total,0,',','.') }}</td>
                                        <td class="text-center">
                                            {{ \Carbon\Carbon::parse($item->tgl_beli)->format('d M Y') }}
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('pembelian.edit',$item->id) }}"
                                               class="btn btn-warning btn-sm">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <form action="{{ route('pembelian.destroy',$item->id) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Yakin hapus data ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger btn-sm">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">
                                            Tidak ada data pembelian
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                    </div>

                    <div class="card-footer text-end">
                        {{ $datas->links('pagination::bootstrap-5') }}
                    </div>

                </div>

            </div>
        </section>

    </div>
</x-layout>
