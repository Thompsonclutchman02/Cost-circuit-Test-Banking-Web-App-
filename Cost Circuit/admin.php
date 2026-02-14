<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FEEDBACK CENTRE</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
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

<!-- Sidebar Navigation Menu -->
<div class="sidebar">
<h2>ADMIN</h2>
        <a href="dashboard.php">Overview</a>
        <a href="tables.php">Tables</a>
        <a href="admin.php">Feedback</a> 
        <a href="tracking.php">Tracking</a> 
        <button onclick="window.location.href='index.php'">Logout</button>
</div>

    <section class="main-banner">
        <div class="banner-content">
            <div class="welcome-container">
                <h2>FEEDBACK CENTRE</h2>
                <p>CUSTOMER SERVICE, PROVIDE FEEDBACK FOR CUSTOMERS</p>
            </div>
            <div class="email-links">
                <h3>CHECK YOUR EMAIL</h3>
                <ul>
                    <li><a href="https://mail.google.com/mail/u/0/#inbox">ADMIN</a></li>
                    <li><a href="https://mail.google.com/mail/u/0/#inbox">General Inquiries</a></li>
                    <li><a href="https://mail.google.com/mail/u/0/#inbox">Billing</a></li>
                    <li><a href="https://mail.google.com/mail/u/0/#inbox">TECH-Support</a></li>
                    <li><a href="https://mail.google.com/mail/u/0/#inbox">suggestions</a></li>
                    <li><a href="https://mail.google.com/mail/u/0/#inbox">Complaints</a></li>
                </ul>
            </div>
        </div>
    </section>
    
    <section class="services" id="services">
        <div class="container">
            <h2>FEEDBACK</h2>
            <div class="service-grid">
                <div class="service-item">
                    <img src="https://cdn-icons-png.flaticon.com/512/1370/1370907.png" alt="Customer Care">
                    <h3>FEEDBACK CENTRE</h3>
                    <p>Reach out to the Customers via your email addresses.</p>
                </div>
            </div>
    

</body>
</html>
