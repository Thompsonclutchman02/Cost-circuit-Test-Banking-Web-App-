<?php
// Include the database connection
include 'db_connect.php';

// Function to get an overview of the database
function getOverviewStats($conn) {
    $stats = [];

    // Get total number of booths
    $result = $conn->query("SELECT COUNT(*) as total FROM booths");
    $stats['booths'] = $result->fetch_assoc()['total'];

    // Get total number of services
    $result = $conn->query("SELECT COUNT(*) as total FROM services");
    $stats['services'] = $result->fetch_assoc()['total'];

    // Get total number of transactions
    $result = $conn->query("SELECT COUNT(*) as total FROM transactions");
    $stats['transactions'] = $result->fetch_assoc()['total'];

    return $stats;
}

// Function to get total money transacted for different time periods
function getTotalTransactions($conn) {
    $totals = [];

    // Total for today
    $result = $conn->query("SELECT SUM(transaction_amount) as total FROM transactions WHERE DATE(transaction_date) = CURDATE()");
    $totals['today'] = $result->fetch_assoc()['total'] ?: 0;

    // Total for the week (last 7 days)
    $result = $conn->query("SELECT SUM(transaction_amount) as total FROM transactions WHERE transaction_date >= CURDATE() - INTERVAL 7 DAY");
    $totals['week'] = $result->fetch_assoc()['total'] ?: 0;

    // Total for the month
    $result = $conn->query("SELECT SUM(transaction_amount) as total FROM transactions WHERE MONTH(transaction_date) = MONTH(CURDATE()) AND YEAR(transaction_date) = YEAR(CURDATE())");
    $totals['month'] = $result->fetch_assoc()['total'] ?: 0;

    // Total for the year
    $result = $conn->query("SELECT SUM(transaction_amount) as total FROM transactions WHERE YEAR(transaction_date) = YEAR(CURDATE())");
    $totals['year'] = $result->fetch_assoc()['total'] ?: 0;

    return $totals;
}

// Function to get the service usage data
function getServiceUsage($conn) {
    $sql = "SELECT services.service_name, COUNT(transactions.transaction_id) as usage_count
            FROM transactions
            JOIN services ON transactions.service_id = services.id
            GROUP BY services.service_name";
    $result = $conn->query($sql);

    $data = [];
    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    return $data;
}

// Function to get transaction counts for the last 7 days
function getWeeklyTransactionData($conn) {
    $sql = "SELECT 
                DAYNAME(transaction_date) as day, 
                COUNT(transaction_id) as transaction_count 
            FROM transactions
            WHERE transaction_date >= CURDATE() - INTERVAL 7 DAY
            GROUP BY DAYOFWEEK(transaction_date)";
    $result = $conn->query($sql);

    $data = [];
    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    return $data;
}

// Function to get transaction counts by booth ID
function getBoothActivity($conn) {
    $sql = "SELECT booths.id, COUNT(transactions.transaction_id) as transaction_count
            FROM transactions
            JOIN booths ON transactions.booth_id = booths.id
            GROUP BY booths.id";
    $result = $conn->query($sql);

    $data = [];
    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    return $data;
}

// Get overview stats
$stats = getOverviewStats($conn);

// Get total transaction amounts
$totals = getTotalTransactions($conn);

// Get service usage data
$serviceUsageData = getServiceUsage($conn);

// Get weekly transaction data
$weeklyTransactionData = getWeeklyTransactionData($conn);

// Get booth activity data
$boothActivityData = getBoothActivity($conn);

// Close the database connection
$conn->close();
?>

<!-- Link to external stylesheet -->
<link rel="stylesheet" href="style.css">

<!-- Page Styling -->
<style>
    /* General Styles */
    body {
        font-family: Arial, sans-serif;
        background-color: #fefbec;
        color: #401212;
        margin: 0;
        padding: 0;
    }

    h1, h2 {
        color: #110f03;
    }

    /* Sidebar Menu */
    .sidebar {
        height: 100%;
        width: 120px;
        position: fixed;
        top: 0;
        left: 0;
        background-color: #110f03;
        padding-top: 20px;
        padding-left: 20px;
        box-shadow: 2px 0px 5px rgba(0,0,0,0.1);
    }

    .sidebar a {
        padding: 10px 15px;
        text-decoration: none;
        font-size: 18px;
        color: #fefbec;
        display: block;
        margin-bottom: 15px;
        border-radius: 5px;
    }

    .sidebar:hover {
        background-color: #110f03;
        color: #110f03;
        width: 240px;
        transition: 0.5s;
    }

    /* Main Content */
    .main-content {
        margin-left: 270px;
        padding: 20px;
    }

    .dashboard-overview {
        background-color: #fcf2ee;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        margin-bottom: 30px;
    }

    .chart-container {
        display: flex;
        justify-content: space-around;
        margin-bottom: 20px;
    }

    canvas {
        max-width: 400px;
        max-height: 400px;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
    }

    .data-table th, .data-table td {
        padding: 10px;
        border: 1px solid #707070;
        text-align: left;
    }

    .data-table th {
        background-color: #110f03;
        color: #fefbec;
    }

    .sidebar button {
        position: absolute;
        bottom: 50px; /* Adjust distance from the bottom */
        left: 10px;  /* Adjust distance from the left */
        text-decoration: none;
        color: #fefbec; /* Light text on dark background */
        font-weight: bold;
        background-color: #110f03;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }
</style>

<!-- Sidebar Navigation Menu -->
<div class="sidebar">
    <h2>ADMIN</h2>
    <a href="dashboard.php">Overview</a>
    <a href="tables.php">Tables</a>
    <a href="admin.php">Feedback</a> 
    <a href="tracking.php">Tracking</a> 
    <button onclick="window.location.href='index.php'">Logout</button>
</div>

<!-- Main Content Area -->
<div class="main-content">
    <h1>ADMIN DASHBOARD</h1>

    <!-- Overview Section -->
    <div id="overview" class="dashboard-overview">
        <h2>Overview</h2>
        <p><strong>Total Booths:</strong> <?php echo $stats['booths']; ?></p>
        <p><strong>Total Services:</strong> <?php echo $stats['services']; ?></p>
        <p><strong>Total Transactions:</strong> <?php echo $stats['transactions']; ?></p>
    </div>

    <!-- Total Money Transacted Section -->
    <div class="dashboard-overview">
        <h2>Total Money Transacted</h2>
        <p><strong>Today:</strong> K<?php echo number_format($totals['today'], 2); ?></p>
        <p><strong>Last 7 Days:</strong> K<?php echo number_format($totals['week'], 2); ?></p>
        <p><strong>This Month:</strong> K<?php echo number_format($totals['month'], 2); ?></p>
        <p><strong>This Year:</strong> K<?php echo number_format($totals['year'], 2); ?></p>
    </div>

    <!-- Pie Chart for Service Usage -->
    <h2>Service Usage Chart</h2>
    <div class="chart-container">
        <canvas id="serviceUsageChart" width="400" height="400"></canvas>
    </div>
        <!-- Pie Chart for Booth Activity -->
        <h2>Booth Activity</h2>
    <div class="chart-container">
        <canvas id="boothActivityChart" width="400" height="400"></canvas>
    </div>
    <!-- Bar Chart for Weekly Transaction Activity -->
    <h2>Transaction Activity</h2>
    <div class="chart-container">
        <canvas id="weeklyTransactionChart" width="400" height="400"></canvas>
    </div>
    </div>

<!-- Chart.js Integration -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Data for Pie Chart (Service Usage)
    const serviceData = <?php echo json_encode($serviceUsageData); ?>;

    const serviceNames = serviceData.map(item => item.service_name);
    const serviceUsageCounts = serviceData.map(item => item.usage_count);

    const ctxService = document.getElementById('serviceUsageChart').getContext('2d');
    const serviceUsageChart = new Chart(ctxService, {
        type: 'pie',
        data: {
            labels: serviceNames,
            datasets: [{
                label: 'Service Usage',
                data: serviceUsageCounts,
                backgroundColor: ['#3c382f', '#a0a0a0', '#803434', '#A69888', '#707070', '#fefbec']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                }
            }
        }
    });
        // Data for Pie Chart (Booth Activity)
        const boothData = <?php echo json_encode($boothActivityData); ?>;

const boothIds = boothData.map(item => 'Wina bwangu ' + item.id);
const boothTransactionCounts = boothData.map(item => item.transaction_count);

const ctxBooth = document.getElementById('boothActivityChart').getContext('2d');
const boothActivityChart = new Chart(ctxBooth, {
    type: 'pie',
    data: {
        labels: boothIds,
        datasets: [{
            label: 'Booth Activity',
            data: boothTransactionCounts,
            backgroundColor: ['#3c382f', '#a0a0a0', '#803434', '#A69888', '#707070', '#fefbec']
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top',
            }
        }
    }
});

    // Data for Bar Chart (Weekly Transactions)
    const weeklyData = <?php echo json_encode($weeklyTransactionData); ?>;

    const weeklyDays = weeklyData.map(item => item.day);
    const weeklyCounts = weeklyData.map(item => item.transaction_count);

    const ctxWeekly = document.getElementById('weeklyTransactionChart').getContext('2d');
    const weeklyTransactionChart = new Chart(ctxWeekly, {
        type: 'bar',
        data: {
            labels: weeklyDays,
            datasets: [{
                label: 'Transaction Activity',
                data: weeklyCounts,
                backgroundColor: 'black',
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

</script>
