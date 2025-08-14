<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Recruitment Portal</title>
    <link rel="stylesheet" href="styles.css">
    <!-- Add any additional CSS or Bootstrap if needed -->
    <style>
        /* Custom styles for sidebar */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .sidebar {
            height: 100%;
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #333;
            padding-top: 20px;
            color: #fff;
        }
        .sidebar ul {
            padding-left: 0;
            list-style-type: none;
        }
        .sidebar li {
            padding: 10px 15px;
            border-bottom: 1px solid #555;
            cursor: pointer;
        }
        .sidebar li:hover {
            background-color: #555;
        }
        .content {
            margin-left: 250px;
            padding: 20px;
        }
        /* Add your additional CSS styles here */
        .dashboard-content {
            text-align: center;
            margin-bottom: 20px;
        }
        .company-info {
            background-color: #f5f5f5;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        .company-info h2 {
            margin-bottom: 10px;
            color: #333;
        }
        .company-info p {
            color: #666;
        }
        .register-form {
            display: none;
            background-color: #f5f5f5;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        .register-form h2 {
            margin-bottom: 10px;
            color: #333;
        }
        .register-form label {
            color: #666;
        }
        .register-form input {
            margin-bottom: 10px;
        }
    </style>
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>Company Dashboard</h2>
    <ul>
        <li onclick="showDashboard()">Dashboard</li>
        <li onclick="showCompanies()">Companies</li>
        <li onclick="showSettings()">Settings</li>
    </ul>
</div>

<!-- Page content -->
<div class="content">
    <!-- Dashboard content -->
    <div id="dashboard" class="dashboard-content">
        <img src="logo 2.jpg" alt="Company Logo" width="200">
        <h1>Welcome to the Company Portal</h1>
    </div>

    <!-- Companies info -->
    <div id="companies" style="display: none;">
        <div class="company-info">
            <h2>Accenture</h2>
            <p>Industry: Industry X</p>
            <p>Location: Chennai, Tamilnadu</p>
            <button onclick="showRegisterForm()">Register Now</button>
        </div>

        <!-- Registration form -->
        <div id="registrationForm" class="register-form">
            <h2></h2>
            <form action="#" method="post">
                <label for="fullName">Full Name:</label><br>
                <input type="text" id="fullName" name="fullName" required><br>
                <label for="email">Email:</label><br>
                <input type="email" id="email" name="email" required><br>
                <label for="phone">Phone:</label><br>
                <input type="tel" id="phone" name="phone" required><br>
                <button type="submit">Submit</button>
            </form>
        </div>
    </div>

    <!-- Settings section -->
    <div id="settings" style="display: none;">
        <h2>Settings</h2>
        <p>Customize your portal settings here.</p>
        <ul>
            <li><label><input type="checkbox"> Enable email notifications</label></li>
            <li><label><input type="checkbox"> Enable SMS notifications</label></li>
            <li><label><input type="radio" name="theme"> Light Theme</label></li>
            <li><label><input type="radio" name="theme"> Dark Theme</label></li>
            <!-- Add more settings options as needed -->
        </ul>
    </div>
</div>

<!-- JavaScript -->
<script>
    function showDashboard() {
        document.getElementById('dashboard').style.display = 'block';
        document.getElementById('companies').style.display = 'none';
        document.getElementById('settings').style.display = 'none';
    }

    function showCompanies() {
        document.getElementById('dashboard').style.display = 'none';
        document.getElementById('companies').style.display = 'block';
        document.getElementById('settings').style.display = 'none';
    }

    function showSettings() {
        document.getElementById('dashboard').style.display = 'none';
        document.getElementById('companies').style.display = 'none';
        document.getElementById('settings').style.display = 'block';
    }

    function showRegisterForm() {
        document.getElementById('registrationForm').style.display = 'block';
    }
</script>

</body>

</html>
