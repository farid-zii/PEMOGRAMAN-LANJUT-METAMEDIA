<x-layout>
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <h4 class="mb-4">Tambah Data Dosen</h4>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="card card-primary shadow-sm">
                    <div class="card-header">
                        <h3 class="card-title">Form Input Dosen</h3>
                    </div>
                    <form action="{{ route('dosen.store') }}" method="POST">
                        @csrf
                        <div class="card-body">
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">NIDN</label>
                                <div class="col-md-9">
                                    <input type="text" name="nidn" class="form-control" placeholder="Masukkan NIDN" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">Nama Lengkap</label>
                                <div class="col-md-9">
                                    <input type="text" name="nama_lengkap" class="form-control" placeholder="Masukkan nama lengkap" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">Jenis Kelamin</label>
                                <div class="col-md-9">
                                    <select name="jenis_kelamin" class="form-select" required>
                                        <option value="">-- Pilih Jenis Kelamin --</option>
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">Alamat</label>
                                <div class="col-md-9">
                                    <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap"></textarea>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">Program Studi</label>
                                <div class="col-md-9">
                                    <input type="text" name="program_studi" class="form-control" placeholder="Masukkan program studi">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">No HP</label>
                                <div class="col-md-9">
                                    <input type="text" name="no_hp" class="form-control" placeholder="Masukkan nomor HP">
                                </div>
                            </div>
                        </div>

                        <div class="card-footer text-end">
                            <button type="reset" href="" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Batal
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
</x-layout>
