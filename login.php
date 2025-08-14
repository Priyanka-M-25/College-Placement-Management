<?php
$email = $_POST['email'];
$dob = $_POST['password'];

$con = mysqli_connect("localhost", "root", "", "project");
if (!$con) {
    die("Failed to connect to MySQL: " . mysqli_connect_error());
}

// Use mysqli_real_escape_string to prevent SQL injection
$email = mysqli_real_escape_string($con, $email);
$dob = mysqli_real_escape_string($con, $dob);

// Check if the user is registered with the provided email and dob
$sql = "SELECT Student_Id FROM student WHERE `Email` = '$email' AND `DOB` = '$dob'";
$result = mysqli_query($con, $sql);

if (!$result) {
    echo "Error executing query: " . mysqli_error($con);
    mysqli_close($con);
    exit;
}

if (mysqli_num_rows($result) == 1) {
    // Fetch the student ID
    $row = mysqli_fetch_assoc($result);
    $student_id = $row['Student_Id'];

    // Login successful, set session variables and redirect to the dashboard
    session_start();
    $_SESSION['user_email'] = $email;
    $_SESSION['student_id'] = $student_id;

    header("Location: studentdashboard.php");
} else {
    echo "Login not successful. Email or password (DOB) is incorrect.";
}

mysqli_close($con);
?>
