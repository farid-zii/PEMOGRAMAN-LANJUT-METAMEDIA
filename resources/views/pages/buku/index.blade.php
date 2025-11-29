<x-layout>
    <div class="content-wrapper">

        <!-- Content -->
        <section class="content">
            <div class="container-fluid">

                <!-- Card -->
                <div class="card shadow-sm">

                    <!-- Header Card -->
                    <div class="card-header ">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title fw-bold">Daftar Buku</h3>

                            <!-- Tombol Tambah -->
                            <div class="mb-3">
                                <a href="{{ route('buku.create') }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus"></i> Tambah Buku
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Body Card -->
                    <div class="card-body">

                        <!-- Search (opsional) -->
                        <form action="{{ route('buku.index') }}" method="GET" class="mb-3">
                            <div class="input-group input-group-sm" style="max-width: 300px;">
                                <input type="text" name="search" class="form-control"
                                    placeholder="Cari judul / ISBN"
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
                                        <th>ISBN</th>
                                        <th>Judul</th>
                                        <th>Pengarang</th>
                                        <th>Penerbit</th>
                                        <th>Qty</th>
                                        <th>Tahun Terbit</th>
                                        <th>Usia Buku</th>
                                        <th style="width: 12%">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($datas as $buku)
                                    <tr>
                                        <td class="text-center">
                                            {{ ($datas->currentPage() - 1) * $datas->perPage() + $loop->iteration }}
                                        </td>

                                        <td>{{ $buku->isbn }}</td>
                                        <td>{{ $buku->judul }}</td>
                                        <td>{{ $buku->pengarang }}</td>
                                        <td>{{ $buku->penerbit }}</td>
                                        <td class="text-center">{{ $buku->qty }}</td>
                                        <td class="text-center">Tahun {{  $buku->tahun_terbit }}</td>
                                        <td class="text-center">{{ date('Y') - $buku->tahun_terbit }} Tahun</td>

                                        <td class="text-center">

                                            <!-- EDIT -->
                                            <a href="{{ route('buku.edit', $buku->id) }}"
                                                class="btn btn-warning btn-sm">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            <!-- DELETE -->
                                            <form action="{{ route('buku.destroy', $buku->id) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus data ini?');">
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
                                        <td colspan="9" class="text-center py-3 text-muted">
                                            <i class="bi bi-info-circle"></i> Tidak ada data buku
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
