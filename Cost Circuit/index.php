<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up / Log In</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background: linear-gradient(to bottom, #cfdee7, #575b61);
        }
        .container {
            width: 450px;
            padding: 40px;
            background-color: #264053;
            border-radius: 15px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            border: 2px solid #110f03;
        }
        h2 {
            font-size: 24px; /* Login / sign up*/
            color: #b8c9c9;
            margin-bottom: 10px;
        }
        p {
            color: #f8f4f4;     /*welcome message*/
            margin-top: -10px;
            margin-bottom: 20px;
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #a3a3a3;
            border-radius: 5px;
            font-size: 16px;
            background-color: #fcf2ee;
        }
        .button {
            width: 100%;
            padding: 10px;
            border: none;
            background-color: #101018;
            color: #fefbec;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
        }
        .button:hover {
            background-color: #601a1a;
        }
        #error-message {
            color: #601a1a;
            margin-top: 10px;
        }
        .link {
            display: block;
            margin-top: 10px;
            color: #a3a3a3;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }
        .link:hover {
            text-decoration: underline;
        }
        .logo img {
            max-width: 100%; /* Ensure the logo fits within the container */
            height: auto; /* Maintain aspect ratio */
            margin-bottom: 20px; /* Add space below the logo */
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <img src="resizedlogo.png" alt="Wina bwangu Logo">
        </div>
        <h2>Sign Up & Login</h2>
        <p>Welcome to Wina Bwangu!</p>
        <form id="authForm">
            <input type="email" id="email" placeholder="Enter your email" required>
            <input type="password" id="password" placeholder="Enter your password" required>
            <button type="button" class="button" onclick="signUp()">Join us</button>
            <button type="button" class="button" onclick="logIn()">Log In</button>
        </form>
        <p id="error-message"></p>
    </div>

    <script>
        // Save user data in localStorage for persistence
        function saveUser(email, password) {
            const users = JSON.parse(localStorage.getItem("users")) || {};
            users[email] = password;
            localStorage.setItem("users", JSON.stringify(users));
        }

        // Validate email format
        function isValidEmail(email) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        }

        // Define admin accounts with different passwords
        const adminAccounts = {
            "thompsonmuyangwa1@gmail.com": "1234",
            "kudzaimungeya@gmail.com": "1234",
            "dmbewe403@gmail.com": "1234",
            "maiwasemasiliso2@gmail.com": "1234",
            "conniehamalalaemail@gmail.com": "1234",
            "mudendadan@gmail.com": "1234"
        };

        // Function to handle signing up (registering a new account)
        function signUp() {
            const email = document.getElementById("email").value;
            const password = document.getElementById("password").value;
            const errorMessage = document.getElementById("error-message");

            if (!isValidEmail(email)) {
                errorMessage.textContent = "Please enter a valid email address.";
                return;
            }

            if (password.length < 6) {
                errorMessage.textContent = "Password should be at least 6 characters.";
                return;
            }

            const users = JSON.parse(localStorage.getItem("users")) || {};

            if (users[email]) {
                errorMessage.textContent = "Account already exists. Please log in.";
            } else {
                saveUser(email, password);
                errorMessage.textContent = "Account created successfully. You can now log in.";
            }
        }

        // Function to handle logging in (checking credentials)
        function logIn() {
            const email = document.getElementById("email").value;
            const password = document.getElementById("password").value;
            const errorMessage = document.getElementById("error-message");

            // Check if the email is an admin and if the password matches
            if (adminAccounts[email]) {
                if (adminAccounts[email] === password) {
                    localStorage.setItem("username", email);
                    window.location.href = "dashboard.php"; // Redirect to admin dashboard
                } else {
                    errorMessage.textContent = "Incorrect password for admin account.";
                }
                return;
            }

            // Standard user login
            const users = JSON.parse(localStorage.getItem("users")) || {};

            if (users[email] && users[email] === password) {
                errorMessage.textContent = "Login successful. Redirecting...";
                window.location.href = "home.php"; // Redirect to user dashboard
            } else if (users[email]) {
                errorMessage.textContent = "Incorrect password. Please try again.";
            } else {
                errorMessage.textContent = "Account not found. Please sign up first.";
            }
        }
    </script>
</body>
</html>
