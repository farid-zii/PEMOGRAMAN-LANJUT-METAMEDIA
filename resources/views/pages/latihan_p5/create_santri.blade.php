<x-layout title="Santri">
    <div class="card">
        <div clas="card-header">
            <h3>Form Pendaftaran Santri Baru</h3>
        </div>
        <div class="card-body">
        <form action="pendaftaran/proses" method="post">
            {{csrf_field()}}
            <div class="row mb-3">
                <label class="col-md-2">Nama Lengkap :</label>
                <div class="col-md-10">
                    <input type="text" name="nama" class="form-control">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-md-2">Alamat :</label>
                <div class="col-md-10">
                    <input type="text" name="alamat" class="form-control">
                </div>
            </div>
            <input type="submit" value="Simpan" class="btn btn-primary">
        </form>
        </div>
    </div>
</x-layout>
