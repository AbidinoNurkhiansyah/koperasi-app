@extends('layouts.app')

@section('title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="row">
    <!-- Stat Widgets -->
    <div class="col-xl-6 col-md-6 col-12">
        <div class="box bg-primary-light">
            <div class="box-body">
                <div class="d-flex align-items-center">
                    <div class="me-15 bg-primary h-60 w-60 l-h-70 rounded text-center">
                        <i class="fa fa-download fs-24 text-white"></i>
                    </div>
                    <div>
                        <h3 class="mb-0">{{ $totalBarangMasuk ?? 0 }}</h3>
                        <p class="text-muted mb-0">Total Barang Masuk</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-6 col-md-6 col-12">
        <div class="box bg-info-light">
            <div class="box-body">
                <div class="d-flex align-items-center">
                    <div class="me-15 bg-info h-60 w-60 l-h-70 rounded text-center">
                        <i class="fa fa-upload fs-24 text-white"></i>
                    </div>
                    <div>
                        <h3 class="mb-0">{{ $totalBarangKeluar ?? 0 }}</h3>
                        <p class="text-muted mb-0">Total Barang Keluar</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-4 col-md-4 col-12">
        <div class="box bg-danger-light">
            <div class="box-body">
                <div class="d-flex align-items-center">
                    <div class="me-15 bg-danger h-60 w-60 l-h-70 rounded text-center">
                        <i class="fa fa-times-circle fs-24 text-white"></i>
                    </div>
                    <div>
                        <h3 class="mb-0">{{ $stokHabis ?? 0 }}</h3>
                        <p class="text-muted mb-0">Stok Barang 0 (Habis)</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-4 col-12">
        <div class="box bg-warning-light">
            <div class="box-body">
                <div class="d-flex align-items-center">
                    <div class="me-15 bg-warning h-60 w-60 l-h-70 rounded text-center">
                        <i class="fa fa-exclamation-triangle fs-24 text-white"></i>
                    </div>
                    <div>
                        <h3 class="mb-0">{{ $stokMenipis ?? 0 }}</h3>
                        <p class="text-muted mb-0">Stok Barang < 50</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-4 col-12">
        <div class="box bg-success-light">
            <div class="box-body">
                <div class="d-flex align-items-center">
                    <div class="me-15 bg-success h-60 w-60 l-h-70 rounded text-center">
                        <i class="fa fa-check-circle fs-24 text-white"></i>
                    </div>
                    <div>
                        <h3 class="mb-0">{{ $stokAman ?? 0 }}</h3>
                        <p class="text-muted mb-0">Stok Barang > 50</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Drilldown Chart -->
<div class="row">
    <div class="col-12">
        <div class="box">
            <div class="box-header with-border">
                <h4 class="box-title">📊 Grafik Transaksi Keluar - Drilldown 2 Level</h4>
                <div class="box-controls pull-right">
                    <select id="yearSelect" class="form-control form-control-sm d-inline-block w-auto">
                        @for($y = date('Y'); $y >= date('Y') - 3; $y--)
                            <option value="{{ $y }}">{{ $y }}</option>
                        @endfor
                    </select>
                    <button id="btnBack" class="btn btn-sm btn-secondary" style="display:none;">
                        <i class="fa fa-arrow-left"></i> Kembali ke Bulanan
                    </button>
                </div>
            </div>
            <div class="box-body">
                <p class="text-muted" id="chartHint">💡 Klik batang bulan untuk melihat data harian (drilldown).</p>
                <canvas id="drilldownChart" height="120"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Transaksi Terbaru -->
    <div class="col-xl-12 col-12">
        <div class="box">
            <div class="box-header with-border">
                <h4 class="box-title">📋 Transaksi Terbaru</h4>
            </div>
            <div class="box-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Barang</th>
                                <th>Qty</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaksiTerbaru as $t)
                            <tr>
                                <td>{{ $t->tanggal->format('d/m/Y') }}</td>
                                <td>{{ $t->barang->nama_barang ?? '-' }}</td>
                                <td>{{ $t->qty }}</td>
                                <td><strong>Rp {{ number_format($t->total, 0, ',', '.') }}</strong></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let drilldownChart = null;
    let currentLevel = 'monthly';

    const ctx1 = document.getElementById('drilldownChart').getContext('2d');
    const yearSelect = document.getElementById('yearSelect');
    const btnBack = document.getElementById('btnBack');
    const chartHint = document.getElementById('chartHint');

    // ===== DRILLDOWN CHART =====
    function loadMonthlyChart(year) {
        fetch(`{{ url('/api/laporan/monthly') }}?year=${year}&_t=${new Date().getTime()}`)
            .then(res => res.json())
            .then(data => {
                if (drilldownChart) drilldownChart.destroy();
                currentLevel = 'monthly';
                btnBack.style.display = 'none';
                chartHint.textContent = '💡 Klik batang bulan untuk melihat data harian (drilldown).';

                drilldownChart = new Chart(ctx1, {
                    type: 'bar',
                    data: {
                        labels: data.map(d => d.bulan),
                        datasets: [{
                            label: 'Total Transaksi',
                            data: data.map(d => d.total),
                            backgroundColor: '#0056b3',
                        }]
                    },
                    options: {
                        responsive: true,
                        onClick: function(evt, elements) {
                            if (elements.length > 0) {
                                let idx = elements[0].index;
                                let monthNum = data[idx].bulan_num;
                                loadDailyChart(year, monthNum, data[idx].bulan);
                            }
                        },
                        plugins: {
                            legend: { display: false },
                            title: {
                                display: true,
                                text: 'Total Transaksi Keluar Tahun ' + year,
                                color: '#002f6c',
                                font: { size: 18 }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(ctx) {
                                        return new Intl.NumberFormat('en-US').format(ctx.raw);
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(val) {
                                        return new Intl.NumberFormat('en-US').format(val);
                                    }
                                }
                            }
                        }
                    }
                });
            });
    }

    function loadDailyChart(year, month, monthName) {
        fetch(`{{ url('/api/laporan/daily') }}/${month}?year=${year}&_t=${new Date().getTime()}`)
            .then(res => res.json())
            .then(data => {
                if (drilldownChart) drilldownChart.destroy();
                currentLevel = 'daily';
                btnBack.style.display = 'inline-block';
                chartHint.textContent = `📅 Data harian bulan ${monthName} ${year}`;

                drilldownChart = new Chart(ctx1, {
                    type: 'bar',
                    data: {
                        labels: data.map(d => d.hari),
                        datasets: [{
                            label: 'Total Transaksi',
                            data: data.map(d => d.total),
                            backgroundColor: '#0056b3',
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { display: false },
                            title: {
                                display: true,
                                text: 'Total Transaksi Keluar Harian ' + monthName + ' ' + year,
                                color: '#002f6c',
                                font: { size: 18 }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(ctx) {
                                        return new Intl.NumberFormat('en-US').format(ctx.raw);
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(val) {
                                        return new Intl.NumberFormat('en-US').format(val);
                                    }
                                }
                            }
                        }
                    }
                });
            });
    }

    btnBack.addEventListener('click', function() {
        loadMonthlyChart(yearSelect.value);
    });

    yearSelect.addEventListener('change', function() {
        loadMonthlyChart(this.value);
    });

    // Initial load
    loadMonthlyChart(yearSelect.value);
});
</script>
@endpush
