<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start the session
session_start();

// Assuming you have a MySQL database connection
$conn = new mysqli("localhost", "root", "", "project");

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $action = $_GET["action"];
    $companyId = $_GET["companyId"];
    $studentId = $_GET["studentId"];
    $firstName = urldecode($_GET["firstName"]);
    $email = urldecode($_GET["email"]);

    // Additional validation if needed

    if ($action == "select") {
        // Retrieve Student_Id from the student table based on First Name
        $selectSql = "SELECT Student_Id FROM student WHERE `First Name` = ?";
        $selectStmt = $conn->prepare($selectSql);

        if ($selectStmt) {
            $selectStmt->bind_param("s", $firstName);
            $selectStmt->execute();
            $selectResult = $selectStmt->get_result();

            if ($selectResult && $selectResult->num_rows > 0) {
                $row = $selectResult->fetch_assoc();
                $selectedStudentId = $row["Student_Id"];

                // Insert the selected Student_Id into your select database
                $insertSql = "INSERT INTO `select` (company_id, Student_Id) VALUES (?, ?)";
                $insertStmt = $conn->prepare($insertSql);

                if ($insertStmt) {
                    $insertStmt->bind_param("ii", $companyId, $selectedStudentId);
                    $insertStmt->execute();
                    echo "Student selected successfully!";
                } else {
                    echo "Error preparing insert statement: " . $conn->error;
                }
            } else {
                echo "No student found with the given First Name.";
            }

            $selectStmt->close();
        } else {
            echo "Error preparing select statement: " . $conn->error;
        }
    }

    // Close the connection
    $conn->close();
}
?>
