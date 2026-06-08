
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conan System Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card-title {
            font-weight: 600;
        }
        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
        }
        .dashboard-header {
            margin-top: 30px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Conan Dashboard</a>
  </div>
</nav>

<div class="container dashboard-header text-center">
    <h1>System Monitoring Dashboard</h1>
    <p class="text-muted">Real-time system and server status overview</p>
</div>

<div class="container">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Ping Status</h5>
                    <p class="card-text">Server is <strong>Online</strong>.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">CPU Usage</h5>
                    <p class="card-text">42%</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Memory Usage</h5>
                    <p class="card-text">68%</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-12">
            <h3 class="mb-4">Website Status Monitor</h3>
            <div id="site-monitor">
                <div class="text-center">
                    <img src="msl_loading.gif" alt="Loading Animation" class="img-fluid" style="max-height: 150px;">
                    <p class="text-muted mt-3">Loading data...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/dashboard.js"></script>
</body>
</html>
