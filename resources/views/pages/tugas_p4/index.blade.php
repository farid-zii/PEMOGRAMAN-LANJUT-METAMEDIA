<x-layout>
    <div class="content-wrapper">
        <section class="content-header">
            <h4>Input Data Mahasiswa dan Mata Kuliah</h4>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="card card-primary shadow-sm">
                    <div class="card-header">
                        <h3 class="card-title">Form Input</h3>
                    </div>

                    <form action="{{ route('mahasiswa.store') }}" method="POST">
                        @csrf
                        <div class="card-body">
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">NIM</label>
                                <div class="col-md-9">
                                    <input type="text" name="nim" class="form-control" placeholder="Masukkan NIM" required>
                                    @error('nim') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">Nama</label>
                                <div class="col-md-9">
                                    <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
                                    @error('nama') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">Alamat</label>
                                <div class="col-md-9">
                                    <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap" required></textarea>
                                    @error('alamat') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>

                            <hr>
                            <h5 class="mb-3">Daftar Mata Kuliah</h5>

                            <div id="matakuliah-wrapper">
                                <div class="matakuliah-item border rounded p-3 mb-3">
                                    <div class="row g-2">
                                        <div class="col-md-3">
                                            <label>Nama Mata Kuliah</label>
                                            <input type="text" name="matakuliah[0][nama]" class="form-control" placeholder="Nama MK" required>
                                        </div>
                                        <div class="col-md-2">
                                            <label>SKS</label>
                                            <input type="number" name="matakuliah[0][sks]" class="form-control" placeholder="SKS" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Hari</label>
                                            <input type="text" name="matakuliah[0][hari]" class="form-control" placeholder="Hari" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Jam</label>
                                            <input type="text" name="matakuliah[0][jam]" class="form-control" placeholder="08:00 - 10:00" required>
                                        </div>
                                        <div class="col-md-1 d-flex align-items-end">
                                            <button type="button" class="btn btn-danger btn-sm remove-mk">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button type="button" id="add-mk" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-plus-circle"></i> Tambah Mata Kuliah
                            </button>

                        </div>

                        <div class="card-footer text-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>

    {{-- Script dinamis untuk tambah/hapus mata kuliah --}}
    <script>
        let mkIndex = 1;

        document.getElementById('add-mk').addEventListener('click', function() {
            const wrapper = document.getElementById('matakuliah-wrapper');
            const item = document.createElement('div');
            item.classList.add('matakuliah-item', 'border', 'rounded', 'p-3', 'mb-3');
            item.innerHTML = `
                <div class="row g-2">
                    <div class="col-md-3">
                        <label>Nama Mata Kuliah</label>
                        <input type="text" name="matakuliah[${mkIndex}][nama]" class="form-control" placeholder="Nama MK" required>
                    </div>
                    <div class="col-md-2">
                        <label>SKS</label>
                        <input type="number" name="matakuliah[${mkIndex}][sks]" class="form-control" placeholder="SKS" required>
                    </div>
                    <div class="col-md-3">
                        <label>Hari</label>
                        <input type="text" name="matakuliah[${mkIndex}][hari]" class="form-control" placeholder="Hari" required>
                    </div>
                    <div class="col-md-3">
                        <label>Jam</label>
                        <input type="text" name="matakuliah[${mkIndex}][jam]" class="form-control" placeholder="08:00 - 10:00" required>
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <button type="button" class="btn btn-danger btn-sm remove-mk">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            `;
            wrapper.appendChild(item);
            mkIndex++;
        });

        // hapus mata kuliah
        document.addEventListener('click', function(e) {
            if (e.target.closest('.remove-mk')) {
                e.target.closest('.matakuliah-item').remove();
            }
        });
    </script>
</x-layout>
