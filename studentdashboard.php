<?php


$conn = new mysqli("localhost", "root","", "project");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Start the session
session_start();

// Assuming you have a session variable storing the logged-in user's email
if (isset($_SESSION['user_email'])) {
    $user_email = $_SESSION['user_email'];

    // Query to retrieve the student's name based on their email
    $sql = "SELECT `Student_Id`,`First Name` FROM student WHERE Email = '$user_email'";
    $result = $conn->query($sql);

    if ($result !== false && $result->num_rows > 0) {
        // Output data of the first row (assuming email is unique)
        $row = $result->fetch_assoc();
         $student_id = $row['Student_Id'];
        $student_name = $row['First Name'];
    } else {
        // Handle the case where the email is not found
        $student_name = "Unknown";
    }
} else {
    // Handle the case where the session variable is not set
    $student_name = "Unknown";
}

$conn->close();
?>





<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Student Dashboard</title>
</head>
<style>



.logout-button {
            background-color: #243b55;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease, color 0.3s ease;
        }  

</style>

<body>

    <!-- Dashboard Header -->
    <header>
        <h1>Welcome <?php echo $student_name; ?></h1>
                 
        <p>View and apply to job opportunities.</p>
    </header>

   
    <div class="dashboard-cards">
        <a href="profile.php" class="dashboard-card">
            <h2>Profile</h2>
            <p> your profile details</p>
        </a>

        <a href="opportunity.php" class="dashboard-card">
            <h2>Job Opportunities</h2>
            <p>Explore and apply for available positions</p>
        </a>

       

        <a href="contact.php" class="dashboard-card">
            <h2>Contact</h2>
            <p>Contact in case of any help!!</p>
        </a>

       <button class="logout-button" onclick="showContent('logout')">Logout</button>
        
    </div>


    <footer>
        <p>&copy; CPMS. All rights reserved.</p>
    </footer>


<script>

  function showContent(contentType) {
            // If Logout is clicked, redirect to the login page
            if (contentType === 'logout') {
                window.location.href = 'login.html'; 
                return;
            }
        } 

</script>
</body>

</html>