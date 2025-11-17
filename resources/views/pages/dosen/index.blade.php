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
                            <h3 class="card-title fw-bold">Daftar Dosen</h3>
                            <!-- Tambah Dosen: between header & search -->
                            <div class="mb-3">
                                <a href="{{ route('dosen.create') }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus"></i> Tambah Dosen
                                </a>
                            </div>
                        </div>

                    </div>

                    <!-- Body Card -->
                    <div class="card-body">

                        <!-- Search Form -->
                        <form action="{{ route('dosen.index') }}" method="GET" class="mb-3">
                            <div class="input-group input-group-sm" style="max-width: 300px;">
                                <input type="text" name="search" class="form-control" placeholder="Cari nama / NIDN"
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
                                        <th>NIDN</th>
                                        <th>Nama Lengkap</th>
                                        <th>Jenis Kelamin</th>
                                        <th>Program Studi</th>
                                        <th>No HP</th>
                                        <th style="width: 12%">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($dosens as $dosen)
                                    <tr>
                                        <td class="text-center">
                                            {{ ($dosens->currentPage() - 1) * $dosens->perPage() + $loop->iteration }}
                                        </td>

                                        <td>{{ $dosen->nidn }}</td>
                                        <td>{{ $dosen->nama_lengkap }}</td>

                                        <td class="text-center">
                                            @if ($dosen->jenis_kelamin == 'Laki-laki')
                                            <span class="badge bg-primary">Laki-laki</span>
                                            @else
                                            <span class="badge bg-danger">Perempuan</span>
                                            @endif
                                        </td>

                                        <td>{{ $dosen->program_studi }}</td>
                                        <td>{{ $dosen->no_hp }}</td>

                                        <td class="text-center">

                                            <!-- EDIT -->
                                            <a href="{{ route('dosen.edit', $dosen->id) }}"
                                                class="btn btn-warning btn-sm">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            <!-- DELETE -->
                                            <form action="{{ route('dosen.destroy', $dosen->id) }}" method="POST"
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
                                        <td colspan="7" class="text-center py-3 text-muted">
                                            <i class="bi bi-info-circle"></i> Tidak ada data dosen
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
                            {{ $dosens->appends(request()->query())->links('pagination::bootstrap-5') }}
                        </div>
                    </div>


                </div>
            </div>
        </section>

    </div>
</x-layout>
