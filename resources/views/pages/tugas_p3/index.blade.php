<x-layout title="Biodata">
    <div class="content-wrapper">
        <section class="content-header">
            <h4>Data Pribadi Mahasiswa</h4>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title">Profil Mahasiswa</h3>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <tr>
                                <th>Nama</th>
                                <td>{{ $data['name'] }}</td>
                            </tr>
                            <tr>
                                <th>NIM</th>
                                <td>{{ $data['nim'] }}</td>
                            </tr>
                            <tr>
                                <th>Usia</th>
                                <td>{{ $data['age'] }} tahun</td>
                            </tr>
                            <tr>
                                <th>No. Telepon</th>
                                <td>{{ $data['no_telp'] }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $data['email'] }}</td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td>{{ $data['address'] }}</td>
                            </tr>
                            <tr>
                                <th>Asal</th>
                                <td>
                                    {{ $data['asal']['city'] }},
                                    {{ $data['asal']['province'] }},
                                    {{ $data['asal']['country'] }}
                                </td>
                            </tr>
                            <tr>
                                <th>Hobi</th>
                                <td>
                                    <ul class="mb-0">
                                        @foreach($data['hobbies'] as $hobby)
                                            <li>{{ $hobby }}</li>
                                        @endforeach
                                    </ul>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="card shadow-sm mt-3">
                    <div class="card-header bg-success text-white">
                        <h3 class="card-title">Riwayat Pendidikan</h3>
                    </div>
                    <div class="card-body">
                        <table class="table table-striped">
                            <thead class="table-light">
                                <tr>
                                    <th>Tingkat</th>
                                    <th>Institusi</th>
                                    <th>Bidang</th>
                                    <th>Tahun</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data['education'] as $edu)
                                    <tr>
                                        <td>{{ $edu['level'] }}</td>
                                        <td>{{ $edu['institution'] }}</td>
                                        <td>{{ $edu['field'] ?? '-' }}</td>
                                        <td>{{ $edu['year'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </section>
    </div>
</x-layout>
