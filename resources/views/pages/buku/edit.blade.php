<x-layout>
    <div class="content-wrapper">
        <section class="content">
            <div class="container-fluid">
                <div class="card card-primary shadow-sm">

                    <div class="card-header">
                        <h3 class="card-title fw-bold">Edit Data Buku</h3>
                    </div>

                    <form action="{{ route('buku.update', $buku->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="card-body">

                            {{-- ISBN --}}
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">ISBN</label>
                                <div class="col-md-9">
                                    <input type="text"
                                           name="isbn"
                                           class="form-control @error('isbn') is-invalid @enderror"
                                           value="{{ old('isbn', $buku->isbn) }}"
                                           placeholder="Masukkan ISBN">

                                    @error('isbn')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- Judul --}}
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">Judul</label>
                                <div class="col-md-9">
                                    <input type="text"
                                           name="judul"
                                           class="form-control @error('judul') is-invalid @enderror"
                                           value="{{ old('judul', $buku->judul) }}"
                                           placeholder="Masukkan Judul Buku">

                                    @error('judul')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- Pengarang --}}
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">Pengarang</label>
                                <div class="col-md-9">
                                    <input type="text"
                                           name="pengarang"
                                           class="form-control @error('pengarang') is-invalid @enderror"
                                           value="{{ old('pengarang', $buku->pengarang) }}"
                                           placeholder="Masukkan Pengarang Buku">

                                    @error('pengarang')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- Penerbit --}}
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">Penerbit</label>
                                <div class="col-md-9">
                                    <input type="text"
                                           name="penerbit"
                                           class="form-control @error('penerbit') is-invalid @enderror"
                                           value="{{ old('penerbit', $buku->penerbit) }}"
                                           placeholder="Masukkan Penerbit Buku">

                                    @error('penerbit')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- Qty --}}
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">Qty</label>
                                <div class="col-md-9">
                                    <input type="number"
                                           name="qty"
                                           class="form-control @error('qty') is-invalid @enderror"
                                           value="{{ old('qty', $buku->qty) }}"
                                           min="0"
                                           placeholder="Masukkan jumlah buku">

                                    @error('qty')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- Tahun Terbit --}}
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label">Tahun Terbit</label>
                                <div class="col-md-9">
                                    <input type="number"
                                           name="tahun_terbit"
                                           class="form-control @error('tahun_terbit') is-invalid @enderror"
                                           value="{{ old('tahun_terbit', $buku->tahun_terbit) }}"
                                           min="1900"
                                           max="{{ date('Y') }}"
                                           placeholder="Masukkan Tahun Terbit (4 digit)">

                                    @error('tahun_terbit')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                        </div>

                        <div class="card-footer text-end">
                            <a href="{{ route('buku.index') }}" class="btn btn-secondary">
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
