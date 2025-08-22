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
        body { 
            background: #f8f9fa; 
        }
        .tab-custom { 
            margin-top: 30px; 
        }
        .avatar {
            width: 40px; 
            height: 40px; 
            border-radius: 50%; 
            object-fit: cover; 
        }
        .card { 
            margin-bottom: 20px; 
        }
        @media (max-width: 768px) {
            .avatar {
                width: 30px; 
                height: 30px; 
            }
        }
    </style>
</head>
<body>
<main class="content">
    <div class="container-fluid p-0">
        <h1 class="h3 mb-3"><strong>ZPPSU Analytics</strong> Dashboard</h1>
        <div class="row">
            <div class="col-xl-6 col-xxl-5 d-flex flex-column">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col mt-0">
                                        <h5 class="card-title">Total Send Sms</h5>
                                    </div>
                                    <div class="col-auto">
                                        <div class="stat text-primary">
                                            <i class="align-middle" data-feather="truck"></i>
                                        </div>
                                    </div>
                                </div>
                                <h1 class="mt-1 mb-3">10</h1>
                                <div class="mb-0">
                                    <span class="text-success">100%</span>
                                    <span class="text-muted">Total Send Sms This Week</span>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col mt-0">
                                        <h5 class="card-title">Failed Send Message</h5>
                                    </div>
                                    <div class="col-auto">
                                        <div class="stat text-primary">
                                            <i class="align-middle" data-feather="users"></i>
                                        </div>
                                    </div>
                                </div>
                                <h1 class="mt-1 mb-3">1</h1>
                                <div class="mb-0">
                                    <span class="text-danger">1%</span>
                                    <span class="text-muted">Since last week</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col mt-0">
                                        <h5 class="card-title">Successfully Send Message</h5>
                                    </div>
                                    <div class="col-auto">
                                        <div class="stat text-primary">
                                            <i class="align-middle" data-feather="dollar-sign"></i>
                                        </div>
                                    </div>
                                </div>
                                <h1 class="mt-1 mb-3">15</h1>
                                <div class="mb-0">
                                    <span class="text-success">95%</span>
                                    <span class="text-muted">Since last week</span>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col mt-0">
                                        <h5 class="card-title">Total Student</h5>
                                    </div>
                                    <div class="col-auto">
                                        <div class="stat text-primary">
                                            <i class="align-middle" data-feather="shopping-cart"></i>
                                        </div>
                                    </div>
                                </div>
                                <h1 class="mt-1 mb-3">20</h1>
                                <div class="mb-0">
                                    <span class="text-danger"></span>
                                    <span class="text-muted">Since last week</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-xxl-7">
                <div class="card flex-fill w-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Recent Movement Sms Log Sms Log</h5>
                    </div>
                    <div class="card-body py-3">
                        <div class="chart chart-sm">
                            <canvas id="chartjs-dashboard-line"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-10 col-xxl-10 d-flex">
            <div class="card flex-fill w-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">Monthly Total Send Sms</h5>
                </div>
                <div class="card-body d-flex w-200">
                    <div class="align-self-center col-lg-12 col-xxl-12 chart chart-lg">
                        <canvas id="chartjs-dashboard-bar"></canvas>
                    </div>
                </div>
            </div>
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
</main>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var ctx = document.getElementById("chartjs-dashboard-line").getContext("2d");
        var gradient = ctx.createLinearGradient(0, 0, 0, 225);
        gradient.addColorStop(0, "rgba(215, 227, 244, 1)");
        gradient.addColorStop(1, "rgba(215, 227, 244, 0)");
        // Line chart
        new Chart(ctx, {
            type: "line",
            data: {
                labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
                datasets: [{
                    label: "Total Send Sms ($)",
                    fill: true,
                    backgroundColor: gradient,
                    borderColor: "#007bff", // Replace with your theme color
                    data: [23, 87, 45, 12, 65, 98, 34, 76, 54, 110, 7, 119]
                }]
            },
            options: {
                maintainAspectRatio: false,
                legend: { display: false },
                tooltips: { intersect: false },
                hover: { intersect: true },
                scales: {
                    xAxes: [{
                        reverse: true,
                        gridLines: { color: "rgba(0,0,0,0.0)" }
                    }],
                    yAxes: [{
                        ticks: { stepSize: 10},
                        gridLines: { color: "rgba(0,0,0,0.0)" }
                    }]
                }
            }
        });
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Bar chart
        new Chart(document.getElementById("chartjs-dashboard-bar"), {
            type: "bar",
            data: {
                labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
                datasets: [{
                    label: "This year",
                    backgroundColor: "#007bff", // Replace with your theme color
                    data: [54, 67, 41, 55, 62, 45, 55, 73, 60, 76, 48, 79],
                    barPercentage: .75,
                    categoryPercentage: .5
                }]
            },
            options: {
                maintainAspectRatio: false,
                legend: { display: false },
                scales: {
                    yAxes: [{
                        gridLines: { display: false },
                        ticks: { stepSize: 20 }
                    }],
                    xAxes: [{
                        gridLines: { color: "transparent" }
                    }]
                }
            }
        });
    });
</script>
</body>
</html>