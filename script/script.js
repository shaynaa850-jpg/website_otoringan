document.addEventListener("DOMContentLoaded", function () {

    fetch("../admin/get_booking_count.php")
        .then(res => res.json())
        .then(data => {

            const labels = data.map(item => item.label);
            const totals = data.map(item => item.total);

            const ctx = document.getElementById("myChart");

            new Chart(ctx, {
                type: "line",
                data: {
                    labels: labels,
                    datasets: [{
                        label: "Total Booking ",
                        data: totals,
                        borderColor: "rgba(100, 170, 255, 1)",
                        backgroundColor: "rgba(100, 170, 255, 0.3)",
                        borderWidth: 2,
                        fill: true,
                        tension: 0.3,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        },
                        x: {
                            grid: { display: false }
                        }
                    }
                }
            });
        })
        .catch(err => console.log("Error:", err));
});
