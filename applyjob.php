<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Assuming you have a MySQL database connection
$conn = new mysqli("localhost", "root", "", "project");
// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Start the session
session_start();
$company_id = $_GET['company_id']; // Assuming company_id is passed via GET parameter
// Store company ID in session
$_SESSION['company_id'] = $company_id;
// Debug statement: Print Company ID in Session
echo "Company ID in Session: " . $_SESSION['company_id'];

// Check if Student_Id is set in the session
if (isset($_SESSION['user_email'])) {
    $user_email = $_SESSION['user_email'];

    // Query to retrieve the student's id based on their email
    $sql = "SELECT `Student_Id` FROM student WHERE Email = '$user_email'";
    $result = $conn->query($sql);

    if ($result !== false && $result->num_rows > 0) {
        // Output data of the first row (assuming email is unique)
        $row = $result->fetch_assoc();
        $student_id = $row['Student_Id'];

        // Set Student_ID in the session
        $_SESSION['student_id'] = $student_id;
    } else {
        // Handle the case where the email is not found
        // Optionally, you can set a default or redirect to login
        die("Student ID not found.");
    }

    // Debug statement: Print Student ID in Session
    echo "Student ID in Session: " . $_SESSION['student_id'];

    // Handle form submission
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Validate and sanitize user input
        $name = mysqli_real_escape_string($conn, htmlspecialchars($_POST["name"]));
        $email = filter_var($_POST["email"], FILTER_VALIDATE_EMAIL);
        $department = mysqli_real_escape_string($conn, htmlspecialchars($_POST["department"]));
        $passing_out_year = mysqli_real_escape_string($conn, htmlspecialchars($_POST["pass"]));
        $cgpa = mysqli_real_escape_string($conn, htmlspecialchars($_POST["cgpa"]));
        $role = mysqli_real_escape_string($conn, htmlspecialchars($_POST["role"]));
        
        // Retrieve company_id and student_id from the session
        $company_id = $_SESSION['company_id'];
        $student_id = $_SESSION['student_id'];

        // Debug statement: Print retrieved Company ID and Student ID
       // echo "Retrieved Company ID: " . $company_id;
         //echo "Retrieved Student ID: " . $student_id;

        // Validate form data
        if (empty($name) || $email === false || empty($department) || empty($passing_out_year) || empty($cgpa) || empty($company_id)) {
            echo '<script>  alert ("All fields are required and email should be valid");</script>';
        } else {
            // Insert data into the database using prepared statements for security
            $sql_apply_job = "INSERT INTO applyjob (`company_id`, `student_id`, `First Name`, `Email`, `Department`, `Passing_out_year`, `Cgpa`, `Role`) VALUES (?, ?, ?, ?, ?, ? ,?, ?)";
            $stmt_apply_job = $conn->prepare($sql_apply_job);

            if ($stmt_apply_job) {
                $stmt_apply_job->bind_param("iissssss", $company_id, $student_id, $name, $email, $department, $passing_out_year, $cgpa, $role);

                if ($stmt_apply_job->execute()) {
                    // Redirect to applyjob.php with company_id in the URL
                    header("Location: applyjob.php?company_id=" . $company_id);
                    exit();
                } else {
                    echo "Error executing apply job query: " . $stmt_apply_job->error;
                }

                $stmt_apply_job->close();
            } else {
                echo "Error preparing apply job statement: " . $conn->error;
            }
        }
    }
} else {
    // Handle the case where the session variable is not set
    die("User email is not set in the session.");
}

// Close the connection
$conn->close();
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply Job</title>
 
    <script>
        function performApplication() {
            var name = document.getElementById("name").value;
            var email = document.getElementById("email").value;
            var department = document.getElementById("department").value;
            var passing_out_year = document.getElementById("pass").value;
            var cgpa = document.getElementById("cgpa").value;
            var cgpa = document.getElementById("role").value;
            if (!name || !email || !department || !passing_out_year || !cgpa) {
                alert("Please fill in all the fields");
                return;
            }

            // Add your logic for form submission or AJAX request if needed

            alert("Application submitted successfully!");
        }

        function navigateTocompanydashboard() {
            window.location.href = 'companydashboard.php';
        }
 
             function capitalizeFirstLetter(input) {
        // Get the input value
        var value = input.value;

        // Convert the first character to uppercase
        value = value.charAt(0).toUpperCase() + value.slice(1);

        // Update the input value
        input.value = value;
    }

    </script>
</head>
<body>

<div id="add-company-content" class="content">
    <center>
        <h1> APPLY JOB </h1><br>

        <form id="student-form" method="post" action="">
            <table width="400">
                <tr>
                    <td height="30"><br>First Name<font color="red"> * </font> </br></td>
                   <td><input type="text" id="name" name="name" oninput="capitalizeFirstLetter(this)" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || event.charCode == 32;"></td>

                </tr>
                <tr>
                    <td><br>Email<font color="red"> * </font></br></td>
                    <td><input type="text" name="email"  id="email" pattern=".+@wcc\.edu\.in"></td>
                </tr>
                <tr>
                    <td><br>Department<font color="red"> * </font></br></td>
                    <td><input type="text" id="department" name="department" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || event.charCode == 32;"></td>
                </tr>
                <tr>
                    <td><br>Passing out year<font color="red"> * </font></br></td>
                    <td><input type="number" id="pass" name="pass" min="1000" max="9999"></td>
                </tr>
                <tr>
    <td><br>Cgpa<font color="red"> * </font></br></td>
    <td><input type="text" name="cgpa" id="cgpa" oninput="validateCGPA(this)" pattern="[0-9]+(\.[0-9]{1,3})?" title="Please enter a valid CGPA (up to 3 decimal places)"></td>
</tr>

                <td><br>Role<font color="red"> * </font></br></td>
                    <td><input type="text" id="role" name="role" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || event.charCode == 32;"></td>
                </tr>
            </table>
            <div style="margin-top: 30px;"></div>
            <div style="display: flex; gap: 10px; justify-content: center;">
                <center><input type="submit" value="SAVE" onclick="performApplication()" style="margin-left: 40%"></center><br><br>
                <center><input type="button" value="EXIT" onclick="navigateTocompanydashboard()" style="margin-left: 10px"></center><br><br>
            </div>
        </form>
    </center>
</div>

<script>
    function navigateTocompanydashboard() {
        window.location.href = 'studentdashboard.php';
    }
</script>
</body>
</html>
