@php
    // Get daily profit for the last 7 days
    $startDate = now()->subDays(6)->startOfDay();
    $dailyProfits = \App\Models\Pembayaran::selectRaw('DATE(created_at) as date, SUM(total_amount) as profit')
        ->where('status', 'berhasil')
        ->where('created_at', '>=', $startDate)
        ->groupBy('date')
        ->pluck('profit', 'date')
        ->toArray();

    // Fill missing days with 0
    $days = [];
    $profits = [];
    for ($i = 6; $i >= 0; $i--) {
        $date = now()->subDays($i);
        $dateKey = $date->format('Y-m-d');
        $days[] = $date->format('D');
        $profits[] = $dailyProfits[$dateKey] ?? 0;
    }
@endphp

<div class="card-body">
    <canvas id="dailyProfitChart" height="250"></canvas>
</div>

@push('scripts')
<script>
    const ctxProfit = document.getElementById('dailyProfitChart');
    new Chart(ctxProfit, {
        type: 'bar',
        data: {
            labels: {!! json_encode($days) !!},
            datasets: [{
                label: 'Keuntungan (Rp)',
                data: {!! json_encode($profits) !!},
                backgroundColor: '#22c55e',
                borderColor: '#16a34a',
                borderWidth: 2,
                borderRadius: 8,
                barThickness: 40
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
                    cornerRadius: 8,
                    callbacks: {
                        label: function(context) {
                            return 'Rp ' + new Intl.NumberFormat('id-ID').format(context.parsed.y);
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + new Intl.NumberFormat('id-ID', {
                                notation: 'compact',
                                compactDisplay: 'short'
                            }).format(value);
                        }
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
