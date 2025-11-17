<x-layout title="mahasiswa">
    <div class="card">
        <div class="card-header">
            <h3>Form Input Mahasiswa</h3>
        </div>
        <div class="card-body">
            <form action="#" method="post">
                @csrf
                <div class="row mb-3">
                    <label class="col-md-2">Nama :</label>
                    <div class="col-md-10">
                        <input type="text" name="nama" class="form-control">
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-md-2">NIM :</label>
                    <div class="col-md-10">
                        <input type="text" name="nim" class="form-control">
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-md-2">Tanggal Lahir :</label>
                    <div class="col-md-10">
                        <input type="date" name="tanggal_lahir" class="form-control">
                    </div>
                </div>
                <input type="submit" value="Simpan" class="btn btn-primary">
            </form>
        </div>
    </div>
</x-layout>
