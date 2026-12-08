document.addEventListener("DOMContentLoaded", function() {

    // BAR CHART SPAREPART (optional kalau dipakai)
    const sparepartCanvas = document.getElementById("sparepartChart");
    if (sparepartCanvas) {
        fetch("chartdata.php")
            .then(response => response.json())
            .then(data => {
                const ctx = sparepartCanvas.getContext("2d");

                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: data.labels.slice(0, 10),
                        datasets: [{
                            label: 'Available Stock',
                            data: data.available_stock.slice(0, 10),
                            backgroundColor: 'rgba(150, 50, 50)'
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { position: 'top' },
                            title: {
                                display: true,
                                text: 'Jumlah Sparepart'
                            }
                        },
                        scales: {
                            y: { beginAtZero: true }
                        }
                    }
                });
            })
            .catch(error => console.error('Error loading chart data:', error));
    }

    // LINE CHART: Log Barang Masuk dan Keluar
    const logChartCanvas = document.getElementById("logKeluarChart");
    if (logChartCanvas) {
        fetch("chartlog.php")
            .then(response => response.json())
            .then(data => {
                const ctx = logChartCanvas.getContext("2d");

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: data.labels,
                        datasets: [{
                                label: 'Barang Keluar',
                                data: data.data_out,
                                borderColor: 'rgba(255, 99, 132, 1)',
                                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                                fill: true,
                                tension: 0.3
                            },
                            {
                                label: 'Barang Masuk',
                                data: data.data_in,
                                borderColor: 'rgba(54, 162, 235, 1)',
                                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                                fill: true,
                                tension: 0.3
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            title: {
                                display: true,
                                text: 'Log Barang Masuk & Keluar per Tanggal'
                            }
                        },
                        scales: {
                            y: { beginAtZero: true }
                        }
                    }
                });
            });
    }

    // PIE CHART
    const pieChartCanvas = document.getElementById("PieChart");
    if (pieChartCanvas) {
        fetch("chartlog.php")
            .then(response => response.json())
            .then(data => {
                const ctx = pieChartCanvas.getContext("2d");

                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Barang Masuk', 'Barang Keluar'],
                        datasets: [{
                            data: [data.row_total_in, data.row_total_out],
                            backgroundColor: ['#28a745', '#dc3545'],
                            hoverOffset: 10
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { position: 'bottom' },
                            title: {
                                display: true,
                                text: 'Perbandingan Total Barang Masuk dan Keluar'
                            }
                        }
                    }
                });
            })
            .catch(error => console.error('Error loading pie chart:', error));
    }

    // Resize chart after sidebar toggle
    const sidebarToggle = document.getElementById("sidebarToggle");
    if (sidebarToggle) {
        sidebarToggle.addEventListener("click", () => {
            setTimeout(() => {
                if (window.mySparepartChart) window.mySparepartChart.resize();
                if (window.myLogChart) window.myLogChart.resize();
            }, 400);
        });
    }
});