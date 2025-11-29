<x-layout>
    <div class="content-wrapper">

        <section class="content">
            <div class="container-fluid">
                <div class="card card-primary shadow-sm">

                    <div class="card-header">
                        <h3 class="card-title fw-bold">Tambah Data Pelanggan PLN</h3>
                    </div>

                    <form action="{{ route('pelanggan.store') }}" method="POST">
                        @csrf
                        <div class="card-body">

                            {{-- ISBN --}}
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">ID Pelanggan</label>
                                <div class="col-md-9">
                                    <input type="text" name="id_pel"
                                        class="form-control @error('id_pel') is-invalid @enderror"
                                        value="{{ $newId }}" placeholder="Masukkan ID Pel"  readonly>

                                    @error('id_pel')
                                    <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- Nama --}}
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">Nama</label>
                                <div class="col-md-9">
                                    <input type="text" name="nama"
                                        class="form-control @error('nama') is-invalid @enderror"
                                        value="{{ old('nama') }}" placeholder="Masukkan Nama">

                                    @error('nama')
                                    <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- Pengarang --}}
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">Tanggal Daftar</label>
                                <div class="col-md-9">
                                    <input type="date" name="tgl_daftar"
                                        class="form-control @error('tgl_daftar') is-invalid @enderror"
                                        value="{{ date('Y-m-d') }}"  readonly>

                                    @error('tgl_daftar')
                                    <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- Alamat --}}
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">Alamat</label>
                                <div class="col-md-9">
                                    <textarea name="alamat" id="" class="form-control @error('alamat') is-invalid @enderror"
                                        value="{{ old('alamat') }}" placeholder="Masukkan Alamat Buku"></textarea>

                                    @error('alamat')
                                    <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- Jenis --}}
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">Jenis</label>
                                <div class="col-md-9">
                                    <select name="jenis" class="form-control" id="">
                                        <option value="Industri">Industri</option>
                                        <option value="Rumah">Rumah</option>
                                        <option value="Bisnis">Bisnis</option>
                                    </select>
                                    @error('jenis')
                                    <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- Daya --}}
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">Daya</label>
                                <div class="col-md-9">
                                    <select name="daya" class="form-control" id="">
                                        <option value="900">900 VA / 1250/KWH</option>
                                        <option value="1300">1300 VA / 1750/KWH</option>
                                        <option value="2200">2200 VA / 2250/KWH</option>
                                        <option value="3500">3500 VA / 2750/KWH</option>
                                        <option value="4400">4400 VA / 3250/KWH</option>
                                        <option value="6600">6600 VA / 3750/KWH</option>
                                    </select>
                                    @error('daya')
                                    <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                        </div>

                        <div class="card-footer text-end">
                            <button type="reset" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Batal
                            </button>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Simpan
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </section>

    </div>
</x-layout>
