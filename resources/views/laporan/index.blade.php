@extends('layouts.app')

@section('title', 'Laporan & Grafik')

@section('breadcrumb')
    <li class="breadcrumb-item active">Laporan & Grafik</li>
@endsection

@section('content')

<!-- Combo Chart (Bonus) -->
<div class="row">
    <div class="col-12">
        <div class="box">
            <div class="box-header with-border">
                <h4 class="box-title">📈 Laporan Penjualan Harian (Combo Chart)</h4>
                <div class="box-controls pull-right">
                    <select id="comboYear" class="form-control form-control-sm d-inline-block w-auto me-2">
                        @for($y = date('Y'); $y >= date('Y') - 3; $y--)
                            <option value="{{ $y }}">{{ $y }}</option>
                        @endfor
                    </select>
                    <select id="comboMonth" class="form-control form-control-sm d-inline-block w-auto">
                        <option value="1">Januari</option>
                        <option value="2">Februari</option>
                        <option value="3">Maret</option>
                        <option value="4">April</option>
                        <option value="5">Mei</option>
                        <option value="6" selected>Juni</option>
                        <option value="7">Juli</option>
                        <option value="8">Agustus</option>
                        <option value="9">September</option>
                        <option value="10">Oktober</option>
                        <option value="11">November</option>
                        <option value="12">Desember</option>
                    </select>
                </div>
            </div>
            <div class="box-body">
                <p class="text-muted">
                    <span class="text-danger">━━ Garis Merah: Target Rp 500.000</span> &nbsp;|&nbsp;
                    <span class="text-warning">━━ Garis Kuning: Mendekati Target Rp 480.000</span>
                </p>
                <canvas id="comboChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {

    let comboChart = null;
    const ctx2 = document.getElementById('comboChart').getContext('2d');
    const comboMonth = document.getElementById('comboMonth');
    const comboYear = document.getElementById('comboYear');

    // ===== COMBO CHART (BONUS) =====
    function loadComboChart(month, year) {
        fetch(`{{ url('/api/laporan/sales') }}?month=${month}&year=${year}&_t=${new Date().getTime()}`)
            .then(res => res.json())
            .then(response => {
                if (comboChart) comboChart.destroy();
                let data = response.data;

                comboChart = new Chart(ctx2, {
                    type: 'bar',
                    data: {
                        labels: data.map(d => 'Tgl ' + d.hari),
                        datasets: [
                            {
                                type: 'bar',
                                label: 'Penjualan Harian (Rp)',
                                data: data.map(d => d.total),
                                backgroundColor: data.map(d => {
                                    if (d.total >= 500000) return 'rgba(40, 199, 111, 0.8)';
                                    if (d.total >= 480000) return 'rgba(255, 159, 67, 0.8)';
                                    return 'rgba(115, 103, 240, 0.7)';
                                }),
                                borderWidth: 1,
                                borderRadius: 3,
                                order: 2,
                            },
                            {
                                type: 'line',
                                label: 'Target Rp 500.000',
                                data: data.map(() => response.target),
                                borderColor: 'rgba(234, 84, 85, 1)',
                                borderWidth: 3,
                                borderDash: [10, 5],
                                pointRadius: 0,
                                fill: false,
                                order: 1,
                            },
                            {
                                type: 'line',
                                label: 'Mendekati Target Rp 480.000',
                                data: data.map(() => response.threshold),
                                borderColor: 'rgba(255, 159, 67, 1)',
                                borderWidth: 2,
                                borderDash: [5, 5],
                                pointRadius: 0,
                                fill: false,
                                order: 1,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { display: true },
                            tooltip: {
                                callbacks: {
                                    label: function(ctx) {
                                        return ctx.dataset.label + ': Rp ' + new Intl.NumberFormat('id-ID').format(ctx.raw);
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(val) {
                                        return 'Rp ' + new Intl.NumberFormat('id-ID').format(val);
                                    }
                                }
                            }
                        }
                    }
                });
            });
    }

    comboMonth.addEventListener('change', function() {
        loadComboChart(this.value, comboYear.value);
    });
    
    comboYear.addEventListener('change', function() {
        loadComboChart(comboMonth.value, this.value);
    });

    // Initial load
    loadComboChart(comboMonth.value, comboYear.value);
});
</script>
@endpush
