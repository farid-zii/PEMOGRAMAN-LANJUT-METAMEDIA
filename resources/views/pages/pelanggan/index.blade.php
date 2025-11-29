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
                            <h3 class="card-title fw-bold">Daftar Pelanggan (PLN)</h3>

                            <!-- Tombol Tambah -->
                            <div class="mb-3">
                                <a href="{{ route('pelanggan.create') }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus"></i> Tambah Pelanggan
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Body Card -->
                    <div class="card-body">

                        <!-- Search (opsional) -->
                        <form action="{{ route('pelanggan.index') }}" method="GET" class="mb-3">
                            <div class="input-group input-group-sm" style="max-width: 300px;">
                                <input type="text" name="search" class="form-control"
                                    placeholder="Cari Nama / ID Pelanggan"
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
                                        <th>ID Pelanggan</th>
                                        <th>Nama</th>
                                        <th>Tanggal Daftar</th>
                                        <th>Alamat</th>
                                        <th>Jenis</th>
                                        <th>Daya</th>
                                        <th>Tarif</th>
                                        <th>Lama Langganan (th:bl:hr)</th>
                                        <th style="width: 12%">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($datas as $item)
                                    <tr>
                                        <td class="text-center">
                                            {{ ($datas->currentPage() - 1) * $datas->perPage() + $loop->iteration }}
                                        </td>

                                        <td>{{ $item->id_pel }}</td>
                                        <td>{{ $item->nama }}</td>
                                        <td>{{ $item->tgl_daftar }}</td>
                                        <td>{{ $item->alamat }}</td>
                                        <td class="text-center">{{ $item->jenis }}</td>
                                        <td class="text-center"> {{  $item->daya }} VA </td>

                                        @php
                                        $tarif = [
                                            900 => '1250 / KWH',
                                            1300 => '1750 / KWH',
                                            2200 => '2250 / KWH',
                                            3500 => '2750 / KWH',
                                            4400 => '3250 / KWH',
                                            6600 => '3750 / KWH',
                                        ];
                                        @endphp
                                        <td class="text-center">{{ $tarif[$item->daya] ?? '-' }}</td>
                                        <td class="text-center">
                                            {{ Carbon\Carbon::parse($item->tgl_daftar)->diff(now())->format('%y Th %m Bl %d Hr') }}
                                        </td>


                                        <td class="text-center">

                                            <!-- EDIT -->
                                            <a href="{{ route('pelanggan.edit', $item->id) }}"
                                                class="btn btn-warning btn-sm">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            <!-- DELETE -->
                                            <form action="{{ route('pelanggan.destroy', $item->id) }}"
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
                                        <td colspan="10" class="text-center py-3 text-muted">
                                            <i class="bi bi-info-circle"></i> Tidak ada data Pelanggan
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
