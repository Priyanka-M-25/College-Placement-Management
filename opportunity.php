<?php
session_start();

// Your existing database connection code
$conn = new mysqli("localhost", "root", '', "project");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if student ID is set in the session
if (isset($_SESSION['student_id'])) {
    // Retrieve the student ID from the session
    $student_id = $_SESSION['student_id'];
} else {
    echo "Student ID is not set in the session.";
    exit; // Terminate script execution if student ID is not set
}

// Your SQL query to check if the student is in the select database
$isStudentSelected = false;
$checkSelectedQuery = "SELECT * FROM `select` WHERE student_id = ?";
$checkStmt = $conn->prepare($checkSelectedQuery);

if ($checkStmt) {
    $checkStmt->bind_param("i", $student_id);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();

    // If the student_id is found in the select database, set $isStudentSelected to true
    if ($checkResult && $checkResult->num_rows > 0) {
        $isStudentSelected = true;
    }

    $checkStmt->close();
} else {
    die("Error preparing select query: " . $conn->error);
}

// Your SQL query
$query = "SELECT postjob.*, company.`Company Name` AS company_name, company.Company_Id
          FROM postjob
          JOIN company ON postjob.company_id = company.Company_Id"; // Fixed variable name

// Perform the query
$result = $conn->query($query);

// Check for errors in the query execution 
if (!$result) {
    die("Error executing query: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link rel="stylesheet" href="admin.css">
    <style>
        /* Your existing CSS styles remain unchanged */

        table th {
            background-color: rgba(78, 78, 158, 0.868);
            color: #fff;
            height: 50px;
            padding: 20px;
            border: 1px solid #ddd;
        }

        table {
            width: 85%;
            border-collapse: collapse;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table tr {
            border: 1px solid #ddd;
        }
    </style>
</head>

<body>
    <!-- Students Content -->
    <center>
        <h1> JOB OPPORTUNITY </h1>
    </center>

    <br>
    <br>
    <br>
    <br>

    <table border="1">
        <thead>
            <tr>
                <th>Company Name</th>
                <th>Role</th>
                <th>Description</th>
                <th>Eligibility</th>
                <th>Cgpa Above</th>
                <th>CTC</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Loop through each row in the result set and display the data
            while ($postJobRow = $result->fetch_assoc()) {
                // Retrieve and display company name for each row
                $companyName = $postJobRow['company_name'];
                $companyId = $postJobRow['Company_Id'];
                echo '<tr data-role="' . $postJobRow['Role'] . '">';
                echo '<td>' . $companyName . '</td>';
                echo '<td>' . $postJobRow['Role'] . '</td>';
                echo '<td>' . $postJobRow['Description'] . '</td>';
                echo '<td>' . $postJobRow['Eligibility'] . '</td>';
                echo '<td>' . $postJobRow['Cgpa_above'] . '</td>';
                echo '<td>' . $postJobRow['CTC'] . '</td>';
                echo '<td> <br> <br>';

                // Check if the student is already selected
                if ($isStudentSelected) {
                    // If already selected, display a message instead of the button
                    echo '<span style="color: red;">Already Applied</span>';
                } else {
                    // If not selected, display the Apply Job button
                    echo '<button onclick="applyJob(' . $companyId . ', \'' . $postJobRow['Role'] . '\')">Apply Job</button>';
                }

                echo '</td>';
                echo '</tr>';
            }
            ?>
        </tbody>
    </table>
    <div style="margin-top: 30px;"></div>

    <center>
        <input type="button" value="EXIT" onclick="navigateToDashboard()" style="margin-left: 10px; width: 10%; font-size: 16px; padding: 10px;">
    </center>
    </div><br><br>

    <script>
        function navigateToDashboard() {
            window.location.href = 'studentdashboard.php';
        }

        function applyJob(companyId, role) {
            // Send Company ID and Role along with the request
            window.location.href = 'applyjob.php?company_id=' + encodeURIComponent(companyId) + '&role=' + encodeURIComponent(role);
        }
    </script>
</body>

</html>
