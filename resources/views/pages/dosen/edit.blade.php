<x-layout>
    <div class="content-wrapper">

        <section class="content">
            <div class="container-fluid">

                <div class="card card-warning shadow-sm">
                    <div class="card-header">
                        <h3 class="card-title fw-bold">Edit Data Dosen</h3>
                    </div>

                    <form action="{{ route('dosen.update', $dosen) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="card-body">

                            {{-- NIDN (readonly) --}}
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">NIDN</label>
                                <div class="col-md-9">
                                    <input type="text" value="{{ $dosen->nidn }}" class="form-control" readonly>
                                </div>
                            </div>

                            {{-- Nama Lengkap --}}
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">Nama Lengkap</label>
                                <div class="col-md-9">
                                    <input type="text" name="nama_lengkap"
                                           value="{{ old('nama_lengkap', $dosen->nama_lengkap) }}"
                                           class="form-control @error('nama_lengkap') is-invalid @enderror"
                                           placeholder="Masukkan nama lengkap">

                                    @error('nama_lengkap')
                                        <small class="text-danger">{{ $message }}</small>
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

                                        <option value="L"
                                            {{ old('jenis_kelamin', $dosen->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>
                                            Laki-laki
                                        </option>

                                        <option value="P"
                                            {{ old('jenis_kelamin', $dosen->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>
                                            Perempuan
                                        </option>

                                    </select>

                                    @error('jenis_kelamin')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- Alamat --}}
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">Alamat</label>
                                <div class="col-md-9">
                                    <textarea name="alamat"
                                              class="form-control @error('alamat') is-invalid @enderror"
                                              rows="3">{{ old('alamat', $dosen->alamat) }}</textarea>

                                    @error('alamat')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- Program Studi --}}
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">Program Studi</label>
                                <div class="col-md-9">
                                    <input type="text" name="program_studi"
                                           value="{{ old('program_studi', $dosen->program_studi) }}"
                                           class="form-control @error('program_studi') is-invalid @enderror"
                                           placeholder="Masukkan program studi">

                                    @error('program_studi')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- No HP --}}
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">No HP</label>
                                <div class="col-md-9">
                                    <input type="text" name="no_hp"
                                           value="{{ old('no_hp', $dosen->no_hp) }}"
                                           class="form-control @error('no_hp') is-invalid @enderror"
                                           placeholder="Masukkan nomor HP">

                                    @error('no_hp')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                        </div>

                        <div class="card-footer text-end">
                            <a href="{{ route('dosen.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>

                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-save"></i> Update
                            </button>
                        </div>

                    </form>

                </div>

            </div>
        </section>

    </div>
</x-layout>
