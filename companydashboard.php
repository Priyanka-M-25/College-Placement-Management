<?php
// Assuming you have a MySQL database connection
$conn = new mysqli("localhost", "root", "", "project");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

session_start();

// Initialize variables
$company_id = $company_name = $email = $phone_number = "";

// Assuming you have a session variable storing the logged-in user's email
if (isset($_SESSION['user_email'])) {
    $user_email = $_SESSION['user_email'];

    // Query to retrieve company information based on email
    $sql = "SELECT `Company_Id`, `Company Name`, Email, `Phone Number` FROM company WHERE Email = '$user_email'";
    $result = $conn->query($sql);

    if ($result !== false && $result->num_rows > 0) {
        // Output data of the first row (assuming email is unique)
        $row = $result->fetch_assoc();
        $company_id = $row['Company_Id'];
        $company_name = $row['Company Name'];
        $email = $row['Email'];
        $phone_number = $row['Phone Number'];

        // Store the Company_Id in the session
        $_SESSION['company_id'] = $company_id;
    } else {
        // Handle the case where the email is not found
        $company_id = "Unknown";
        $company_name = "Unknown";
        $email = "Unknown";
        $phone_number = "Unknown";
    }
} else {
    // Handle the case where the session variable is not set
    $company_id = "Unknown";
    $company_name = "Unknown";
    $email = "Unknown";
    $phone_number = "Unknown";
}

$conn->close();
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Recruitment Portal</title>
    <style>
        :root {
            --background-color-light: #f5f5f5;
            --text-color-light: #333;
            --background-color-dark: #333;
            --text-color-dark: #fff;
            --current-background-color: var(--background-color-light);
            --current-text-color: var(--text-color-light);
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--current-background-color);
            color: var(--current-text-color);
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .header {
            background-color: #243b55;
            color: #fff;
            text-align: center;
            padding: 40px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .sections {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 20px;
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section {
            flex: 1 1 300px;
            padding: 20px;
            background-color: #fff;
            border-radius: 4px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .section h2 {
            color: #333;
        }

        .theme-switch {
            text-align: center;
            margin-top: 20px;
        }

        .theme-switch input[type="checkbox"] {
            display: none;
        }

        .theme-switch label {
            cursor: pointer;
            font-size: 18px;
            color: var(--current-text-color);
        }

         .logout-button {
            background-color: #243b55;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease, color 0.3s ease;
        }     
        
    </style>
</head>

<body>

    <!-- Header -->
    <div class="header">
        <h2><?php echo $company_name; ?></h2>
        <p>View and manage your information and settings.</p>
    </div>

    <!-- Sections -->
    <div class="sections">
        <!-- Company Information Section -->
        <div class="section">
            <h2>Company Information</h2>
            <p>Company Id: <?php echo $company_id; ?></p>
            <p>Company Name: <?php echo $company_name; ?></p>
            <p>Email: <?php echo $email; ?></p>
            <p>Phone Number: <?php echo $phone_number; ?></p>
        </div>

        <!-- Post Job Section -->
        <div class="section">
            <h2>Post Job</h2>
            <p>Post job openings for applicants.</p>
            <a href="postjob.php">Post Job</a>
        </div>

                 <!-- Applied student Section -->
        <div class="section">
            <h2>Applied Student</h2>
            <p>Post job openings for applicants.</p>
            <a href="appliedstudent.php">View</a>
        </div>
      
        <!-- Settings Section -->
         <button class="logout-button" onclick="showContent('logout')">Logout</button>
        
    </div>

    <script>
        function toggleTheme() {
            const themeSwitch = document.getElementById('themeSwitch');
            const isDarkMode = themeSwitch.checked;
            if (isDarkMode) {
                document.documentElement.style.setProperty('--current-background-color', 'var(--background-color-dark)');
                document.documentElement.style.setProperty('--current-text-color', 'var(--text-color-dark)');
            } else {
                document.documentElement.style.setProperty('--current-background-color', 'var(--background-color-light)');
                document.documentElement.style.setProperty('--current-text-color', 'var(--text-color-light)');
            }
        }

        function showContent(contentType) {
            // If Logout is clicked, redirect to the login page
            if (contentType === 'logout') {
                window.location.href = 'company_login.html'; 
                return;
            }
        }

    </script>

</body>

</html>
