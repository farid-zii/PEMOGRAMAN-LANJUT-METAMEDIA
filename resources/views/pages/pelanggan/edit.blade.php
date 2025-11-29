<x-layout>
    <div class="content-wrapper">

        <section class="content">
            <div class="container-fluid">

                <div class="card card-primary shadow-sm">

                    <div class="card-header">
                        <h3 class="card-title fw-bold">Edit Data Pelanggan PLN</h3>
                    </div>

                    <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="card-body">

                            {{-- ID Pelanggan --}}
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">ID Pelanggan</label>
                                <div class="col-md-9">
                                    <input type="text"
                                           name="id_pel"
                                           class="form-control"
                                           value="{{ $pelanggan->id_pel }}"
                                           readonly>
                                </div>
                            </div>

                            {{-- Nama --}}
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">Nama</label>
                                <div class="col-md-9">
                                    <input type="text"
                                           name="nama"
                                           class="form-control @error('nama') is-invalid @enderror"
                                           value="{{ old('nama', $pelanggan->nama) }}"
                                           placeholder="Masukkan Nama">

                                    @error('nama')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- Tanggal Daftar --}}
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">Tanggal Daftar</label>
                                <div class="col-md-9">
                                    <input type="date"
                                           name="tgl_daftar"
                                           class="form-control @error('tgl_daftar') is-invalid @enderror"
                                           value="{{ old('tgl_daftar', $pelanggan->tgl_daftar) }}"
                                           readonly>

                                    @error('tgl_daftar')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- Alamat --}}
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">Alamat</label>
                                <div class="col-md-9">
                                    <textarea name="alamat"
                                              class="form-control @error('alamat') is-invalid @enderror"
                                              placeholder="Masukkan Alamat">{{ old('alamat', $pelanggan->alamat) }}</textarea>

                                    @error('alamat')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- Jenis --}}
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">Jenis</label>
                                <div class="col-md-9">
                                    <select name="jenis" class="form-control">
                                        <option value="Rumah" {{ $pelanggan->jenis == 'Rumah' ? 'selected' : '' }}>Rumah</option>
                                        <option value="Bisnis" {{ $pelanggan->jenis == 'Bisnis' ? 'selected' : '' }}>Bisnis</option>
                                        <option value="Industri" {{ $pelanggan->jenis == 'Industri' ? 'selected' : '' }}>Industri</option>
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
                                    <select name="daya" class="form-control">
                                        <option value="900"  {{ $pelanggan->daya == 900  ? 'selected' : '' }}>900 VA / 1250/KWH</option>
                                        <option value="1300" {{ $pelanggan->daya == 1300 ? 'selected' : '' }}>1300 VA / 1750/KWH</option>
                                        <option value="2200" {{ $pelanggan->daya == 2200 ? 'selected' : '' }}>2200 VA / 2250/KWH</option>
                                        <option value="3500" {{ $pelanggan->daya == 3500 ? 'selected' : '' }}>3500 VA / 2750/KWH</option>
                                        <option value="4400" {{ $pelanggan->daya == 4400 ? 'selected' : '' }}>4400 VA / 3250/KWH</option>
                                        <option value="6600" {{ $pelanggan->daya == 6600 ? 'selected' : '' }}>6600 VA / 3750/KWH</option>
                                    </select>

                                    @error('daya')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                        </div>

                        <div class="card-footer text-end">
                            <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Update
                            </button>
                        </div>

                    </form>

                </div>

            </div>
        </section>

    </div>
</x-layout>
