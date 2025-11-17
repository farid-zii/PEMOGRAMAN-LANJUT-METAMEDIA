{{-- resources/views/pages/tugas_p4/result.blade.php --}}
<x-layout>
    <div class="content-wrapper">
        <section class="content-header">
            <h4>Hasil Input Data Mahasiswa</h4>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h3 class="card-title">Data Mahasiswa</h3>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <tr><th>NIM</th><td>{{ $nim }}</td></tr>
                            <tr><th>Nama</th><td>{{ $nama }}</td></tr>
                            <tr><th>Alamat</th><td>{{ $alamat }}</td></tr>
                        </table>

                        <hr>
                        <h5>Daftar Mata Kuliah</h5>
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Nama Mata Kuliah</th>
                                    <th>SKS</th>
                                    <th>Hari</th>
                                    <th>Jam</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($matakuliah as $mk)
                                    <tr>
                                        <td>{{ $mk['nama'] }}</td>
                                        <td>{{ $mk['sks'] }}</td>
                                        <td>{{ $mk['hari'] }}</td>
                                        <td>{{ $mk['jam'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer text-end">
                        <a href="{{ route('tugas_p5.create') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali ke Form
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-layout>
