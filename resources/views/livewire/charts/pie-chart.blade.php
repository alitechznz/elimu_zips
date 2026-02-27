<div>
    <div style="width: 600px; height: 400px; margin: auto;">

        <canvas id="{{ $uniqueId }}"></canvas>

        <!-- Button to download the chart -->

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
                    type: 'pie',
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
                        }
                    }
                });

                window.downloadChart = function() {
                    const url = myChart.toBase64Image();
                    const link = document.createElement('a');
                    link.href = url;
                    link.download = 'doughnut-chart.png';
                    link.click();
                };

                window.exportChartData = function() {
                    const ws = XLSX.utils.json_to_sheet(myChart.data.datasets[0].data.map((value, index) => {
                        return { Label: myChart.data.labels[index], Value: value };
                    }));
                    const wb = XLSX.utils.book_new();
                    XLSX.utils.book_append_sheet(wb, ws, "ChartData");
                    XLSX.writeFile(wb, "ChartData.xlsx");
                };
            });




        </script>




    @push('scripts')
        <script src="{{ asset('assets/js/chart/chatiyangu.js') }}"></script>
    @endpush

</div>
