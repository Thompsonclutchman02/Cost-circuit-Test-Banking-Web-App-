<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cost Circuit | Transactions</title>
    <link rel="stylesheet" href="style.css"> <!-- Linking to the external CSS file -->
    <style>
        /* Styles */
        #message {
            display: none;
            position: fixed;
            bottom: 20px;
            left: 20px;
            padding: 10px;
            background-color: #f0f0f0;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }
        form {
            background-color: #ffffff;
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }
        input[type="text"],
        input[type="number"],
        input[type="datetime-local"],
        select {
            width: calc(100% - 20px);
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
        }
        input[type="submit"] {
            background-color: #110f03;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        input[type="submit"]:hover {
            background-color: #110f03;
        }
    </style>

    <script>
        function generateTransactionID() {
            const timestamp = Date.now();
            const randomNum = Math.floor(Math.random() * 10000);
            const transactionID = `Auto-Generated-${timestamp}-${randomNum}`;
            document.getElementById('transaction_id').value = transactionID;
        }

        function setTaxAmount() {
            const serviceSelect = document.getElementById('service_id');
            const taxInput = document.getElementById('tax_amount');
            switch (serviceSelect.value) {
                case '1': taxInput.value = 2.4; break;
                case '2': taxInput.value = 3.2; break;
                case '3': taxInput.value = 5.0; break;
                case '4': taxInput.value = 1.7; break;
                default: taxInput.value = 0;
            }
        }

        window.onload = function() {
            generateTransactionID();
            setTaxAmount();
        };
    </script>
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

    <section class="transaction-form">
        <div class="container">
            <form action="submit_transactions.php" method="post" onsubmit="submitForm(event)">
                <!-- Transaction ID (auto-generated) -->
                <label for="transaction_id">Transaction ID:</label>
                <input type="text" id="transaction_id" name="transaction_id" readonly>

                <!-- Booth ID (Dropdown with 6 choices) -->
                <label for="booth_id">Booth ID:</label>
                <select id="booth_id" name="booth_id" required>
                    <option value="1">wina 1</option>
                    <option value="2">wina 2</option>
                    <option value="3">wina 3</option>
                    <option value="4">wina 4</option>
                    <option value="5">wina 5</option>
                    <option value="6">wina 6</option>
                </select>

                <!-- Service ID (Dropdown) -->
                <label for="service_id">Service Provider:</label>
                <select id="service_id" name="service_id" required onchange="setTaxAmount()">
                    <option value="1">FNB</option>
                    <option value="2">Airtel</option>
                    <option value="3">MTN</option>
                    <option value="4">ZANACO</option>
                </select>

                <!-- Transaction Amount -->
                <label for="transaction_amount">Transaction Amount:</label>
                <input type="number" step="0.01" id="transaction_amount" name="transaction_amount" required>

                <!-- Tax Amount -->
                <label for="tax_amount">Tax Amount:</label>
                <input type="number" step="0.01" id="tax_amount" name="tax_amount" readonly>

                <!-- Transaction Date -->
                <label for="transaction_date">Transaction Date:</label>
                <input type="datetime-local" id="transaction_date" name="transaction_date" required>

                <input type="submit" value="Submit Transaction">
            </form>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2024 Wina bwangu. All Rights Reserved.</p>
        </div>
    </footer>
</body>
</html>
