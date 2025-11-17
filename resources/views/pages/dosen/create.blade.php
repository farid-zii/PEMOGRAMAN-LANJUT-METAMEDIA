<x-layout>
    <div class="content-wrapper">

        <section class="content">
            <div class="container-fluid">
                <div class="card card-primary shadow-sm">

                    <div class="card-header">
                        <h3 class="card-title fw-bold">Tambah Data Dosen</h3>
                    </div>

                    <form action="{{ route('dosen.store') }}" method="POST">
                        @csrf

                        <div class="card-body">

                            {{-- NIDN --}}
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">NIDN</label>
                                <div class="col-md-9">
                                    <input type="text"
                                           name="nidn"
                                           class="form-control @error('nidn') is-invalid @enderror"
                                           value="{{ old('nidn') }}"
                                           placeholder="Masukkan NIDN">

                                    @error('nidn')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- Nama Lengkap --}}
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">Nama Lengkap</label>
                                <div class="col-md-9">
                                    <input type="text"
                                           name="nama_lengkap"
                                           class="form-control @error('nama_lengkap') is-invalid @enderror"
                                           value="{{ old('nama_lengkap') }}"
                                           placeholder="Masukkan nama lengkap">

                                    @error('nama_lengkap')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- Jenis Kelamin --}}
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">Jenis Kelamin</label>
                                <div class="col-md-9">
                                    <select name="jenis_kelamin"
                                            class="form-select @error('jenis_kelamin') is-invalid @enderror">
                                        <option value="">-- Pilih Jenis Kelamin --</option>
                                        <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                    </select>

                                    @error('jenis_kelamin')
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
                                              rows="3"
                                              placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>

                                    @error('alamat')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- Program Studi --}}
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">Program Studi</label>
                                <div class="col-md-9">
                                    <input type="text"
                                           name="program_studi"
                                           class="form-control @error('program_studi') is-invalid @enderror"
                                           value="{{ old('program_studi') }}"
                                           placeholder="Masukkan program studi">

                                    @error('program_studi')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- No HP --}}
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">No HP</label>
                                <div class="col-md-9">
                                    <input type="text"
                                           name="no_hp"
                                           class="form-control @error('no_hp') is-invalid @enderror"
                                           value="{{ old('no_hp') }}"
                                           placeholder="Masukkan nomor HP">

                                    @error('no_hp')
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
