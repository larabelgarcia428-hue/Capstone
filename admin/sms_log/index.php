<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ZPPSU SMS Analytics Dashboard</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background: #f8f9fa; }
        .tab-custom { margin-top: 30px; }
        .avatar {
            width: 40px; /* Set the width of the image */
            height: 40px; /* Set the height of the image */
            border-radius: 50%; /* Make the image circular */
            object-fit: cover; /* Ensure the image covers the area */
        }
    </style>
</head>
<body>
    <main class="content">
        <div class="container-fluid p-0">
            <h1 class="h3 mb-3"><strong>ZPPSU</strong> Sms Log Tracker</h1>
            <div class="row">
                <div class="col-12 col-lg-15 col-xxl-15 d-flex">
                    <div class="card flex-fill">
                        <div class="card-header">
                            <h5 class="card-title mb-0">SMS Log Tracker</h5>
                        </div>
                        <table class="table table-hover my-0">
                            <thead>
                                <tr>
                                    <th>Photo Uploaded</th>
                                    <th>Name Student</th>
                                    <th class="d-none d-xxl-table-cell">Send Date</th>
                                    <th class="d-none d-xxl-table-cell">Received Date</th>
                                    <th class="d-none d-md-table-cell">School Campus</th>
                                    <th>Department</th>
                                    <th>Academic Year & Term</th>
                                    <th>Phone Number</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><img alt="Profile" src="https://bootdey.com/img/Content/avatar/avatar7.png" class="avatar"></td>
                                    <td>Juan Dela Cruz P.</td>
                                    <td class="d-none d-xxl-table-cell">01/01/2023</td>
                                    <td class="d-none d-xxl-table-cell">31/06/2023</td>
                                    <td class="d-none d-md-table-cell">ZPPSU MAIN CAMPUS</td>
                                    <td class="d-none d-md-table-cell">Department of Information Technology</td>
                                    <td class="d-none d-md-table-cell">Freshman</td>
                                    <td class="d-none d-md-table-cell">09123456789</td>
                                    <td><span class="badge bg-success">Done</span></td>
                                </tr>
                                <tr>
                                    <td><img alt="Profile" src="https://bootdey.com/img/Content/avatar/avatar7.png" class="avatar"></td>
                                    <td>Maria Clara</td>
                                    <td class="d-none d-xxl-table-cell">01/02/2023</td>
                                    <td class="d-none d-xxl-table-cell">15/06/2023</td>
                                    <td class="d-none d-md-table-cell">ZPPSU MAIN CAMPUS</td>
                                    <td class="d-none d-md-table-cell">Department of Engineering</td>
                                    <td class="d-none d-md-table-cell">Sophomore</td>
                                    <td class="d-none d-md-table-cell">09123456780</td>
                                    <td><span class="badge bg-success">Done</span></td>
                                </tr>
                                <tr>
                                    <td><img alt="Profile" src="https://bootdey.com/img/Content/avatar/avatar7.png" class="avatar"></td>
                                    <td>Pedro Santos</td>
                                    <td class="d-none d-xxl-table-cell">01/03/2023</td>
                                    <td class="d-none d-xxl-table-cell">20/06/2023</td>
                                    <td class="d-none d-md-table-cell">Gregorio Campus</td>
                                    <td class="d-none d-md-table-cell">Department of Arts</td>
                                    <td class="d-none d-md-table-cell">Senior</td>
                                    <td class="d-none d-md-table-cell">09123456781</td>
                                    <td><span class="badge bg-success">Done</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script src="C:\xampp\htdocs\zppsu_admission\plugins\adminkit-main\src\js\app.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var ctx = document.getElementById("chartjs-dashboard-line").getContext("2d");
            var gradient = ctx.createLinearGradient(0, 0, 0, 225);
            gradient.addColorStop(0, "rgba(215, 227, 244, 1)");
            gradient.addColorStop(1, "rgba(215, 227, 244, 0)");
            // Line chart
            new Chart(document.getElementById("chartjs-dashboard-line"), {
                type: "line",
                data: {
                    labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
                    datasets: [{
                        label: "Total Send SMS",
                        fill: true,
                        backgroundColor: gradient,
                        borderColor: window.theme.primary,
                        data: [2115, 1562, 1584, 1892, 1587, 1923, 2566, 2448, 2805, 3438, 2917, 3327]
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    legend: { display: false },
                    tooltips: { intersect: false },
                    hover: { intersect: true },
                    plugins: { filler: { propagate: false } },
                    scales: {
                        xAxes: [{
                            reverse: true,
                            gridLines: { color: "rgba(0,0,0,0.0)" }
                        }],
                        yAxes: [{
                            ticks: { stepSize: 1000 },
                            display: true,
                            borderDash: [3, 3],
                            gridLines: { color: "rgba(0,0,0,0.0)" }
                        }]
                    }
                }
            });
        });
        document.addEventListener("DOMContentLoaded", function() {
            // Bar chart
            new Chart(document.getElementById("chartjs-dashboard-bar"), {
                type: "bar",
                data: {
                    labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
                    datasets: [{
                        label: "This year",
                        backgroundColor: window.theme.primary,
                        data: [54, 67, 41, 55, 62, 45, 55, 73, 60, 76, 48, 79],
                        barPercentage: .75,
                        categoryPercentage: .5
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    legend: { display: false },
                    scales: {
                        yAxes: [{ gridLines: { display: false }, ticks: { stepSize: 20 } }],
                        xAxes: [{ gridLines: { color: "transparent" } }]
                    }
                }
            });
        });
        document.addEventListener("DOMContentLoaded", function() {
            var markers = [
                { coords: [31.230391, 121.473701], name: "Shanghai" },
                { coords: [28.704060, 77.102493], name: "Delhi" },
                { coords: [6.524379, 3.379206], name: "Lagos" },
                { coords: [35.689487, 139.691711], name: "Tokyo" },
                { coords: [23.129110, 113.264381], name: "Guangzhou" },
                { coords: [40.7127837, -74.0059413], name: "New York" },
                { coords: [34.052235, -118.243683], name: "Los Angeles" },
                { coords: [41.878113, -87.629799], name: "Chicago" },
                { coords: [51.507351, -0.127758], name: "London" },
                { coords: [40.416775, -3.703790], name: "Madrid" }
            ];
            var map = new jsVectorMap({
                map: "world",
                selector: "#world_map",
                zoomButtons: true,
                markers: markers,
                markerStyle: {
                    initial: {
                        r: 9,
                        strokeWidth: 7,
                        stokeOpacity: .4,
                        fill: window.theme.primary
                    },
                    hover: {
                        fill: window.theme.primary,
                        stroke: window.theme.primary
                    }
                },
                zoomOnScroll: false
            });
            window.addEventListener("resize", () => {
                map.updateSize();
            });
        });
        document.addEventListener("DOMContentLoaded", function() {
            var date = new Date(Date.now() - 5 * 24 * 60 * 60 * 1000);
            var defaultDate = date.getUTCFullYear() + "-" + (date.getUTCMonth() + 1) + "-" + date.getUTCDate();
            document.getElementById("datetimepicker-dashboard").flatpickr({
                inline: true,
                prevArrow: "<span title=\"Previous month\">&laquo;</span>",
                nextArrow: "<span title=\"Next month\">&raquo;</span>",
                defaultDate: defaultDate
            });
        });
    </script>
</body>
</html>