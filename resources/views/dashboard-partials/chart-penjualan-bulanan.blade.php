@php
    // Get monthly sales data for the current year
    $monthlySales = \App\Models\Pembayaran::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
        ->where('status', 'berhasil')
        ->whereYear('created_at', date('Y'))
        ->groupBy('month')
        ->pluck('total', 'month')
        ->toArray();

    // Fill missing months with 0
    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $salesData = [];
    for ($i = 1; $i <= 12; $i++) {
        $salesData[] = $monthlySales[$i] ?? 0;
    }
@endphp

<div class="card-body">
    <canvas id="monthlySalesChart" height="250"></canvas>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    const ctx = document.getElementById('monthlySalesChart');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($months) !!},
            datasets: [{
                label: 'Total Barang Terjual',
                data: {!! json_encode($salesData) !!},
                borderColor: '#f97316',
                backgroundColor: 'rgba(249, 115, 22, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointRadius: 5,
                pointHoverRadius: 7,
                pointBackgroundColor: '#f97316',
                pointBorderColor: '#fff',
                pointBorderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                },
                tooltip: {
                    backgroundColor: '#1e293b',
                    padding: 12,
                    cornerRadius: 8
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    },
                    grid: {
                        color: '#e2e8f0'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>
@endpush
