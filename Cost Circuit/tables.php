<?php
// Include the database connection
include 'db_connect.php';

// Function to display table data
function displayTableData($conn, $tableName, $columns) {
    $sql = "SELECT * FROM $tableName";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<h2>$tableName Table</h2>";
        echo "<table class='data-table'>";
        echo "<thead><tr>";

        // Display table headers
        foreach ($columns as $column) {
            echo "<th>" . ucfirst($column) . "</th>";
        }
        echo "</tr></thead>";

        echo "<tbody>";
        // Display table rows
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            foreach ($columns as $column) {
                echo "<td>" . $row[$column] . "</td>";
            }
            echo "</tr>";
        }
        echo "</tbody></table>";
    } else {
        echo "<p>No data found in $tableName table.</p>";
    }
}

// Function to get an overview of the database
function getOverviewStats($conn) {
    $stats = [];
    $result = $conn->query("SELECT COUNT(*) as total FROM booths");
    $stats['booths'] = $result->fetch_assoc()['total'];
    $result = $conn->query("SELECT COUNT(*) as total FROM services");
    $stats['services'] = $result->fetch_assoc()['total'];
    $result = $conn->query("SELECT COUNT(*) as total FROM transactions");
    $stats['transactions'] = $result->fetch_assoc()['total'];

    return $stats;
}

// Get overview stats
$stats = getOverviewStats($conn);

// Display entries for each table
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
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
        margin-bottom: 30px;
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
        background-color: #110f03;
        color: #fefbec;
        border-radius: 5px;
        cursor: pointer;
        }
</style>

</head>
<body>

<div class="container">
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
        <h1>Tables</h1>

        <?php
        // Display tables for each section
        displayTableData($conn, 'booths', ['id', 'booth_name', 'name', 'location']);
        displayTableData($conn, 'services', ['id', 'service_name', 'month_limit', 'revenue_per_kwacha']);
        displayTableData($conn, 'transactions', ['transaction_id', 'booth_id', 'service_id', 'transaction_amount', 'tax_amount', 'transaction_date']);
        ?>
    </div>
</div>

</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
