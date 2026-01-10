<x-layout>
    <div class="content-wrapper">

        <section class="content">
            <div class="container-fluid">

                <div class="card shadow-sm">

                    {{-- HEADER --}}
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title fw-bold">Laporan Penjualan</h3>
                        </div>
                    </div>

                    {{-- BODY --}}
                    <div class="card-body">

                        {{-- FILTER --}}
                        <form method="GET" action="{{ route('laporan_penjualan.index') }}" class="mb-3">
                            <div class="row g-2 align-items-end">
                                <div class="col-md-3">
                                    <label class="form-label">Tanggal Mulai</label>
                                    <input type="date"
                                           name="mulai"
                                           class="form-control"
                                           value="{{ request('mulai') }}">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Tanggal Akhir</label>
                                    <input type="date"
                                           name="akhir"
                                           class="form-control"
                                           value="{{ request('akhir') }}">
                                </div>

                                <div class="col-md-6 d-flex gap-2">
                                    <button class="btn btn-primary">
                                        <i class="bi bi-search"></i> Filter
                                    </button>

                                    <a href="{{ route('laporan_penjualan.cetak_pdf', [
                                            'mulai' => request('mulai'),
                                            'akhir' => request('akhir')
                                        ]) }}"
                                       class="btn btn-danger">
                                        <i class="bi bi-file-earmark-pdf"></i> Cetak PDF
                                    </a>
                                </div>
                            </div>
                        </form>

                        {{-- TABLE --}}
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped text-nowrap">
                                <thead class="table-primary text-center">
                                    <tr>
                                        <th>No</th>
                                        <th>Tanggal</th>
                                        <th>Nama Produk</th>
                                        <th>Harga</th>
                                        <th>Jumlah</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @php $grandTotal = 0; @endphp

                                    @forelse($datas as $jual)
                                        @php $grandTotal += $jual->total_harga; @endphp
                                        <tr>
                                            <td class="text-center">
                                                {{ ($datas->currentPage() - 1) * $datas->perPage() + $loop->iteration }}
                                            </td>
                                                                                        <td class="text-center">
                                                {{ \Carbon\Carbon::parse($jual->tanggal_penjualan)->format('d M Y') }}
                                            </td>

                                            <td>{{ $jual->product->nama_produk ?? '-' }}</td>

                                            <td class="text-end">
                                                Rp {{ number_format($jual->product->harga ?? 0, 0, ',', '.') }}
                                            </td>

                                            <td class="text-center">{{ $jual->jumlah }}</td>

                                            <td class="text-end fw-bold">
                                                Rp {{ number_format($jual->total_harga, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-3">
                                                Tidak ada data penjualan
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>

                                {{-- FOOTER TOTAL --}}
                                <tfoot>
                                    <tr>
                                        <th colspan="5" class="text-end">Grand Total</th>
                                        <th class="text-end">
                                            Rp {{ number_format($grandTotal, 0, ',', '.') }}
                                        </th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    {{-- PAGINATION --}}
                    <div class="card-footer clearfix">
                        <div class="float-end">
                            {{ $datas->withQueryString()->links('pagination::bootstrap-5') }}
                        </div>
                    </div>

                </div>
            </div>
        </section>

    </div>
</x-layout>
