<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conan System Dashboard (Database Mode)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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
        .status-card {
            transition: transform 0.2s;
        }
        .status-card:hover {
            transform: translateY(-5px);
        }
        .status-badge {
            font-size: 0.85rem;
            padding: 0.4rem 0.6rem;
        }
        .status-up {
            background-color: #28a745;
            color: white;
        }
        .status-down {
            background-color: #dc3545;
            color: white;
        }
        .response-time {
            font-size: 0.9rem;
            color: #666;
        }
        .last-updated {
            font-size: 0.8rem;
            color: #999;
            margin-top: 10px;
        }
        .table-striped tbody tr:hover {
            background-color: #f5f5f5;
        }
        .info-box {
            background-color: #e7f3ff;
            border-left: 4px solid #2196F3;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .refresh-btn {
            margin-bottom: 15px;
        }
        .status-indicator {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-right: 8px;
        }
        .status-indicator.up {
            background-color: #28a745;
        }
        .status-indicator.down {
            background-color: #dc3545;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Conan Dashboard</a>
    <span class="navbar-text text-light">Database Mode - Offline Compatible</span>
  </div>
</nav>

<div class="container dashboard-header">
    <div class="row">
        <div class="col-md-8">
            <h1>System Monitoring Dashboard</h1>
            <p class="text-muted">Real-time system and server status overview (from database)</p>
        </div>
        <div class="col-md-4 text-end">
            <button class="btn btn-primary refresh-btn" onclick="location.reload()">🔄 Refresh</button>
            <button class="btn btn-secondary refresh-btn" onclick="manualCheck()">⚙️ Check Now</button>
        </div>
    </div>
</div>

<div class="info-box">
    <strong>ℹ️ Info:</strong> Data is fetched from the database. Status was last updated 1 hour ago. To manually trigger an update, click "Check Now".
</div>

<div class="container">
    <div class="row g-4 mb-5">
        <div class="col-md-6">
            <div class="card shadow-sm bg-light">
                <div class="card-body">
                    <h5 class="card-title">📊 Total Websites</h5>
                    <h3 id="total-sites">--</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">✅ Online</h5>
                    <h3 id="online-count">--</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm bg-danger text-white">
                <div class="card-body">
                    <h5 class="card-title">❌ Offline</h5>
                    <h3 id="offline-count">--</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-12">
            <h3 class="mb-4">🌐 Website Status Monitor</h3>
            <div class="card shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>Website Name</th>
                                <th>URL</th>
                                <th>Status</th>
                                <th>HTTP Code</th>
                                <th>Response Time</th>
                                <th>Last Checked</th>
                            </tr>
                        </thead>
                        <tbody id="status-table">
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    <div class="spinner-border spinner-border-sm" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    Loading data...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Fetch latest website status from database
function loadWebsiteStatus() {
    fetch('get_website_status_db.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayStatus(data.websites);
                updateStats(data.websites);
            } else {
                console.error('Error:', data.message);
                document.getElementById('status-table').innerHTML = 
                    '<tr><td colspan="6" class="text-center text-danger">Error loading data</td></tr>';
            }
        })
        .catch(error => {
            console.error('Fetch error:', error);
            document.getElementById('status-table').innerHTML = 
                '<tr><td colspan="6" class="text-center text-danger">Connection error</td></tr>';
        });
}

// Display status in table
function displayStatus(websites) {
    let html = '';
    
    websites.forEach(site => {
        const statusClass = site.status == '1' ? 'status-up' : 'status-down';
        const statusText = site.status == '1' ? 'UP' : 'DOWN';
        const statusIcon = site.status == '1' ? '✅' : '❌';
        const httpCode = site.http_code || 'N/A';
        const responseTime = site.response_time ? site.response_time + ' ms' : 'N/A';
        const lastChecked = formatDateTime(site.last_checked);
        
        html += `
            <tr>
                <td><strong>${site.website_name}</strong></td>
                <td><small>${site.website_url}</small></td>
                <td>
                    <span class="badge ${statusClass}">
                        ${statusIcon} ${statusText}
                    </span>
                </td>
                <td><code>${httpCode}</code></td>
                <td><span class="response-time">${responseTime}</span></td>
                <td><small>${lastChecked}</small></td>
            </tr>
        `;
    });
    
    document.getElementById('status-table').innerHTML = html;
}

// Update statistics
function updateStats(websites) {
    const total = websites.length;
    const online = websites.filter(w => w.status == '1').length;
    const offline = total - online;
    
    document.getElementById('total-sites').textContent = total;
    document.getElementById('online-count').textContent = online;
    document.getElementById('offline-count').textContent = offline;
}

// Format date time
function formatDateTime(datetime) {
    const date = new Date(datetime);
    return date.toLocaleString('en-US', {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    });
}

// Manual status check
function manualCheck() {
    if (confirm('This will manually update all website statuses in the database. Continue?')) {
        const btn = event.target;
        btn.disabled = true;
        btn.textContent = '⏳ Checking...';
        
        fetch('api_trigger_check.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            }
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok: ' + response.status);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    alert('✓ Website status check completed!\n\n' + (data.output || 'Check complete'));
                    setTimeout(() => {
                        loadWebsiteStatus();
                    }, 1000);
                } else {
                    alert('✗ Error: ' + (data.message || 'Unknown error'));
                }
                btn.disabled = false;
                btn.textContent = '⚙️ Check Now';
            })
            .catch(error => {
                console.error('Error:', error);
                alert('✗ Error triggering check: ' + error.message);
                btn.disabled = false;
                btn.textContent = '⚙️ Check Now';
            });
    }
}

// Auto-refresh every 60 seconds
setInterval(loadWebsiteStatus, 60000);

// Load on page load
document.addEventListener('DOMContentLoaded', loadWebsiteStatus);
</script>

</body>
</html>
