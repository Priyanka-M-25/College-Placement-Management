<?php
// Your database connection code
$conn = new mysqli("localhost", "root", '', "project");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to fetch the total number of students
$result = $conn->query("SELECT COUNT(*) AS total_students FROM student");

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $totalStudents = $row['total_students'];
   
} else {
    //echo "No students found.";
}

// Query to retrieve student information
$studentQuery = "SELECT * FROM student WHERE Department='it'";
$studentResult = $conn->query($studentQuery);


session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["register_no"])) {
    // Retrieve register number from the session or any other source
    $register_no = $_POST['register_no'];

    // TODO: Add code to delete the record from the database
    $query = "DELETE FROM student WHERE `Register No` = ?";
    $stmt = $conn->prepare($query);

    if ($stmt) {
        $stmt->bind_param("s", $register_no);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            echo "success";
        } else {
            echo "Error deleting student";
        }

        $stmt->close();
    } else {
        echo "Error preparing statement";
    }
}



// Close the database connection
$conn->close();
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

     table th {
            background-color: rgba(78, 78, 158, 0.868);
            color: #fff; /* Set text color to white */
             height: 70px; /* Set the desired height */
            padding: 20px; 
            border: 1px solid #ddd;
        }

table {
        width: 85%;
        border-collapse: collapse; /* Add this to remove space between cells */
    }
    
    table {
            width: 100%;
            border-collapse: collapse;
        }
   
    table tr {
            border: 1px solid #ddd;
        }

    </style>   
    </style>
</head>
<body>
     
 <!-- Students Content -->
<center> <h1> DEPARTMENT OF IT </h1></center>
    <br>
     <br>
 
  <br> 
<br>



 <table> 
            <thead>
                <tr>
                    <th>First Name</th>
                   
                    <th>Last Name</th>
                    <th>Register No</th>
                    <th>Department</th>
                    <th>DOB</th>
                    <th>PHONE NUMBER</th>
                    <th>Address</th>
                    <th>EMAIL</th>
                    
                </tr>
            </thead>
            <tbody>
                <?php
                // Loop through each row in the result set and display the data
                while ($studentRow = $studentResult->fetch_assoc()) {
                  
                    echo '<tr>';
                    echo '<td>' . $studentRow['First Name'] . '</td>';
                  
                    echo '<td>' . $studentRow['Last Name'] . '</td>';
                    echo '<td>' . $studentRow['Register No'] . '</td>';
                    echo '<td>' . $studentRow['Department'] . '</td>';
                    echo '<td>' . $studentRow['DOB'] . '</td>';
                    echo '<td>' . $studentRow['Phone Number'] . '</td>';
                    echo '<td>' . $studentRow['Address'] . '</td>';
                    echo '<td>' . $studentRow['Email'] . '</td>';
                    echo '<td> <br> <br>
                        <button onclick="editStudent(\'' . $studentRow['First Name'] . '\', \'' . $studentRow['Register No'] . '\')">Edit</button>
            <button onclick="deleteStudent(\'' . $studentRow['Register No'] . '\')">Delete</button>
          
                      </td>';
                   
               
                    echo '</tr>';
                }
                ?>
            </tbody>
            
           </table>
    
           <div style="margin-top: 30px;"></div>

  <center>
    <input type="button" value="EXIT" onclick="navigateTodashboard()" style="margin-left: 10px; width: 10%; font-size: 16px; padding: 10px;">
  </center>
           </div>
          



       
<script>

function navigateTodashboard() {
        window.location.href = 'dashboard.php';
    }

function editStudent(firstName, registerNo) {
            // Assuming you want to redirect to edit.php with the student details
            window.location.href = `edit.php?firstName=${encodeURIComponent(firstName)}&registerNo=${encodeURIComponent(registerNo)}`;
        }






function deleteStudent(registerNo) {
    // Confirm deletion with the user
    if (confirm("Are you sure you want to delete this student?")) {
        // Perform AJAX request to delete the student
        const xhr = new XMLHttpRequest();
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4) {
                if (xhr.status === 200) {
                    // Check the response from the server
                    if (xhr.responseText === "success") {
                        // Remove the deleted student row from the table
                        const rowToDelete = document.querySelector(`tr[data-register-no="${registerNo}"]`);
                        if (rowToDelete) {
                            rowToDelete.remove();
                        }
                    } else {
                        // Handle error
                        alert(" student deleted ");
                    }
                }
            }
        };

        // Replace "your_php_script.php" with the correct path to your PHP script
        xhr.open("POST", "", true);
        xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

        // Pass register_no as a parameter to the PHP script
        xhr.send(`register_no=${encodeURIComponent(registerNo)}`);
    }
}




</script>
</body>
</html>
   