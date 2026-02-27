<div>
    <div style="width: 600px; height: 400px; margin: auto;">
        <canvas id="{{ $uniqueId }}"></canvas>

    </div>
    <div style="text-align: right; margin-bottom: 10px;">
        <button id="download-chart" onclick="downloadChart();" style="margin-right: 5px;">Download as PNG</button>
        <button id="export-chart-data" onclick="exportChartData();">Export Data to Excel</button>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('{{ $uniqueId }}').getContext('2d');
            const chartData = @json($chartData);
            new Chart(ctx, {
                type: 'doughnut',
                data: chartData,
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                        },
                    },
                    animation: {
                        animateScale: true,
                        animateRotate: true
                    }
                }
            });
        });
    </script>
</div>
