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
                            <h3 class="card-title fw-bold">Daftar Produk</h3>

                            <!-- Tombol Tambah -->
                            <a href="{{ route('product.create') }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-plus"></i> Tambah Produk
                            </a>
                        </div>
                    </div>

                    <!-- Body Card -->
                    <div class="card-body">

                        <!-- Search (optional) -->
                        <form action="{{ route('product.index') }}" method="GET" class="mb-3">
                            <div class="input-group input-group-sm" style="max-width: 300px;">
                                <input type="text" name="search" class="form-control"
                                       placeholder="Cari nama produk"
                                       value="{{ request('search') }}">

                                <button class="btn btn-primary">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                        </form>

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped text-nowrap">
                                <thead class="table-primary text-center">
                                    <tr>
                                        <th style="width: 5%">No</th>
                                        <th>Nama Produk</th>
                                        <th>Harga</th>
                                        <th>Stok</th>
                                        <th style="width: 12%">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($datas as $product)
                                    <tr>
                                        <td class="text-center">
                                            {{ ($datas->currentPage() - 1) * $datas->perPage() + $loop->iteration }}
                                        </td>

                                        <td>{{ $product->nama_produk }}</td>
                                        <td>Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                                        <td class="text-center">{{ $product->stok }}</td>

                                        <td class="text-center">

                                            <!-- EDIT -->
                                            <a href="{{ route('product.edit', $product->id) }}"
                                               class="btn btn-warning btn-sm">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            <!-- DELETE -->
                                            <form action="{{ route('product.destroy', $product->id) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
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
                                        <td colspan="5" class="text-center py-3 text-muted">
                                            <i class="bi bi-info-circle"></i> Tidak ada data produk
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
                            {{ $datas->appends(request()->query())->links('pagination::bootstrap-5') }}
                        </div>
                    </div>

                </div>
            </div>
        </section>

    </div>
</x-layout>
