<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wina Bwangu | Online Banking</title>
    <link rel="stylesheet" href="style.css"> <!-- Linking the external CSS file -->
</head>
<body>

    <!-- Header Section -->
    <header>
        <div class="container">
            <div class="logo">

            </div>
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

    <!-- Main Banner Section -->
    <section class="main-banner">
        <div class="banner-content">
            <div class="welcome-container">
        <h2>Welcome, Service provider.</h2>
    </div>

    <script>
        // Retrieve the username from localStorage
        var username = localStorage.getItem("username");

        if (username) {
            document.getElementById("user").textContent = username;
        } else {
            // If there's no username, redirect to the login page
            window.location.href = "index.php";
        }
    </script>
            <p>Introducing our new Wina Bwangu for money transactions, designed to make managing your finances easy, fast, and secure.<br> With just a few taps, you can send money, check balances, and view transaction histories—all in real-time.</p>
            <a href="FORM.php" class="cta-button">Transact</a>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services" id="services">
        <div class="container">
            <h2>Our Services</h2>
            <div class="service-grid">
                <div class="service-item">
                    <img src="https://cdn-icons-png.flaticon.com/512/1042/1042331.png" alt="Personal Banking">
                    <h3>TRANSACTIONS</h3>
                    <p>Manage your finances with ease using our secure online banking services.</p>
                </div>
                <div class="service-item">
                    <img src="https://cdn-icons-png.flaticon.com/512/2917/2917990.png" alt="Business Banking">
                    <h3>MONITOR</h3>
                    <p>Keep track of how and when your money moves.</p>
                </div>
                <div class="service-item">
                    <img src="https://cdn-icons-png.flaticon.com/512/1370/1370907.png" alt="Corporate Banking">
                    <h3>CUSTOMER CARE</h3>
                    <p>Chat with us, we are here for you.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Section -->
    <footer>
        <div class="container">
            <p>&copy; 2024 Wina bwangu. All Rights Reserved.</p>
        </div>
    </footer>
    

</body>
</html>
