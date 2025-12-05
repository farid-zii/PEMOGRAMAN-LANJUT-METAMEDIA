<x-layout>
    <div class="content-wrapper">

        <!-- Content -->
        <section class="content">
            <div class="container-fluid">

                <!-- Card -->
                <div class="card shadow-sm">

                    <!-- Header Card -->
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title fw-bold">Data Penjualan</h3>

                            <!-- Tombol Tambah -->
                            <div>
                                <a href="{{ route('penjualan.create') }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus"></i> Tambah Penjualan
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Body Card -->
                    <div class="card-body">

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped text-nowrap">
                                <thead class="table-primary text-center">
                                    <tr>
                                        <th style="width: 5%">No</th>
                                        <th>Nama Produk</th>
                                        <th>Harga (Satuan)</th>
                                        <th>Jumlah</th>
                                        <th>Total Harga</th>
                                        <th>Tanggal Penjualan</th>
                                        <th style="width: 12%">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($datas as $jual)
                                    <tr>
                                        <td class="text-center">
                                            {{ ($datas->currentPage() - 1) * $datas->perPage() + $loop->iteration }}
                                        </td>

                                        <td>{{ $jual->product->nama_produk ?? '-' }}</td>

                                        <td class="text-end">
                                            Rp {{ number_format($jual->product->harga ?? 0, 0, ',', '.') }}
                                        </td>

                                        <td class="text-center">{{ $jual->jumlah }}</td>

                                        <td class="text-end">
                                            <strong>Rp {{ number_format($jual->total_harga, 0, ',', '.') }}</strong>
                                        </td>

                                        <td class="text-center">
                                            {{ \Carbon\Carbon::parse($jual->tanggal_penjualan)->format('d M Y') }}
                                        </td>

                                        <td class="text-center">

                                            <!-- EDIT -->
                                            <a href="{{ route('penjualan.edit', $jual->id) }}"
                                                class="btn btn-warning btn-sm">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            <!-- DELETE -->
                                            <form action="{{ route('penjualan.destroy', $jual->id) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus data penjualan ini?');">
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
                                        <td colspan="7" class="text-center py-3 text-muted">
                                            <i class="bi bi-info-circle"></i> Tidak ada data penjualan
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                    </div>

                    <!-- Pagination -->
                    <div class="card-footer clearfix">
                        <div class="float-end">
                            {{ $datas->links('pagination::bootstrap-5') }}
                        </div>
                    </div>

                </div>
            </div>
        </section>

    </div>
</x-layout>
