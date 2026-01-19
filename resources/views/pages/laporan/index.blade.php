<x-layout>
    <div class="content-wrapper">
        <section class="content">
            <div class="container-fluid">

                <div class="card shadow-sm">

                    {{-- HEADER --}}
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title fw-bold">Grafik Penjualan Bulanan</h3>
                        </div>
                    </div>

                    {{-- BODY --}}
                    <div class="card-body">

                        {{-- FILTER --}}
                        <form method="GET" class="mb-3">
                            <div class="row g-2 align-items-end">
                                <div class="col-md-3">
                                    <label class="form-label">Tahun</label>
                                    <select name="tahun" class="form-control">
                                        @for ($y = date('Y'); $y >= 2020; $y--)
                                            <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>
                                                {{ $y }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>

                                <div class="col-md-3 d-flex gap-2">
                                    <button class="btn btn-primary">
                                        <i class="bi bi-bar-chart"></i> Tampilkan
                                    </button>
                                </div>
                            </div>
                        </form>

                        {{-- CHART --}}
                        <div style="min-height:300px">
                            <canvas id="bulanChart"></canvas>
                        </div>

                    </div>

                </div>
            </div>
        </section>
    </div>

    {{-- SCRIPT --}}
    {{-- <script src="{{ asset('plugins/chart.js/Chart.min.js') }}"></script>
     --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.5.0/chart.umd.min.js"></script>
    <script>
        var ctx = document.getElementById('bulanChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($labels) !!},
                datasets: [{
                    label: 'Total Penjualan Tahun {{ $year }}',
                    data: {!! json_encode($values) !!},
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>


</x-layout>
