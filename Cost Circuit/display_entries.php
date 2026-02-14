<?php
// Include the database connection
include 'db_connect.php';

// Function to display table data
function displayTableData($conn, $tableName, $columns) {
    $sql = "SELECT * FROM $tableName";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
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

// Display entries for each table
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Transaction Summary</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* General Styling */
        body {
            font-family: Arial, sans-serif;
            background-color: #fefbec;
            color: #401212;
            margin: 0;
            padding: 0;
        }

        h1 {
            color: #110f03;
            text-align: center;
            font-size: 24px;
            margin-bottom: 40px;
        }

        /* Header and Navbar Styling */
        header {
            background-color: #110f03;
            padding: 10px 0;
            position: sticky;
            top: 0;
            width: 100%;
            z-index: 1000;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }

        .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 80%;
            margin: auto;
        }

        .logo img {
            height: 40px;
            width: auto;
        }

        
        /* Table Styling */
        .data-table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            background-color: #fcf2ee;
        }

        .data-table th, .data-table td {
            padding: 12px 15px;
            border: 1px solid #707070;
            text-align: center;
            font-size: 16px;
        }

        .data-table th {
            background-color: #110f03;
            color: #fefbec;
        }

        .data-table tr:nth-child(even) {
            background-color: #fefbec;
        }

        .data-table tr:nth-child(odd) {
            background-color: #fcf2ee;
        }

        .data-table td {
            color: #401212;
        }

        .data-table td, .data-table th {
            border-left: 1px solid #707070;
            border-top: 1px solid #707070;
        }

        .data-table td:first-child, .data-table th:first-child {
            border-left: none;
        }

        .data-table td:last-child, .data-table th:last-child {
            border-right: none;
        }
    </style>
</head>
<body>

<header>
    <div class="container">
        <nav>
            <ul>
                <li><a href="home.php">Home</a></li>
                <li><a href="FORM.php">Transact</a></li>
                <li><a href="display_entries.php">Summary</a></li>
                <li><a href="client.php">Contact</a></li>
                <li><button onclick="window.location.href='index.php'">Logout</button></li>
            </ul>
        </nav>
    </div>
</header>

<main>
    <h1>Transaction Summary</h1>

    <?php
    // Transactions Table
    displayTableData($conn, 'transactions', ['transaction_id', 'booth_id', 'service_id', 'transaction_amount', 'tax_amount', 'transaction_date']);

    // Close the database connection
    $conn->close();
    ?>
</main>

</body>
</html>
