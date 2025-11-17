<x-layout>
    <div class="content-wrapper">
        <section class="content-header">
            <h4>Hasil Input Data Dosen</h4>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="card card-success shadow-sm">
                    <div class="card-header">
                        <h3 class="card-title">Data Dosen Berhasil Disimpan</h3>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            @foreach($data as $key => $value)
                                <tr>
                                    <th style="width: 200px;">{{ $key }}</th>
                                    <td>{{ $value ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </table>
                    </div>
                    <div class="card-footer text-end">
                        <a href="{{ route('dosen.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-layout>
