<?php
session_start();

if (!isset($_SESSION['user_email'])) {
    // Redirect or handle the case where the session variable is not set
    header("Location: login.php"); // Redirect to the login page, for example
    exit();
}

$user_email = $_SESSION['user_email'];

$con = mysqli_connect("localhost", "root", "", "project");
if (!$con) {
    die("Failed to connect to MySQL: " . mysqli_connect_error());
}

// Use mysqli_real_escape_string to prevent SQL injection
$user_email = mysqli_real_escape_string($con, $user_email);

// Retrieve student details from the database based on email
$sql = "SELECT * FROM student WHERE `Email` = '$user_email'";
$result = mysqli_query($con, $sql);

if (!$result) {
    echo "Error executing query: " . mysqli_error($con);
    mysqli_close($con);
    exit;
}

if (mysqli_num_rows($result) == 1) {
    // Fetch and display student details
    $row = mysqli_fetch_assoc($result);

    // Display details in the input fields (you can also use spans or other HTML elements)
    $first_name = $row['First Name'];
    $last_name = $row['Last Name'];
    $register_no = $row['Register No'];
    $department = $row['Department'];
    $dob = $row['DOB'];
    $phone_number = $row['Phone Number'];
    $address = $row['Address'];
    $email = $row['Email'];
} else {
    // Handle the case where no or multiple students are found with the same email
    echo "Error: Student not found or multiple students with the same email.";
}

mysqli_close($con);
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .navbar {
            background-color: #343a40;
            color: #ffffff;
        }

        .nav-item {
            margin-right: 15px;
        }

        .profile-form {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }

        .btn-success {
            background-color: #28a745;
            border-color: #28a745;
        }

        .btn-success:hover {
            background-color: #218838;
            border-color: #218838;
        }

        #successMessage {
            display: none;
        }
    </style>
    <title>Student Profile</title>
</head>

<body>

    
        <div class="container">
       <center><h1> <img src="person.png" alt="Person Image" height = "50px">
 <a class="navbar-brand" href="#">Profile</a>
        </h1>
    </div></center>
       
   

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">

                <div class="profile-form">
                    <form action="#" method="post" id="studentForm">
            
                         <div class="form-group">
                        <label for="firstname">First Name</label>
                        <input type="text" class="form-control" id="fname" name="first_name" value="<?php echo $first_name; ?>" disabled>
                    </div>

                    <div class="form-group">
                        <label for="lastname">Last Name</label>
                        <input type="text" class="form-control" id="lname" name="last_name" value="<?php echo $last_name; ?>" disabled>
                    </div>

                    <div class="form-group">
                        <label for="registerno">Register No</label>
                        <input type="text" class="form-control" id="registerno" name="register_no" value="<?php echo $register_no; ?>" disabled>
                    </div>

                    <div class="form-group">
                        <label for="department">Department</label>
                        <input type="text" class="form-control" id="department" name="department" value="<?php echo $department; ?>" disabled>
                    </div>

                    <div class="form-group">
                        <label for="dob">DOB</label>
                        <input type="text" class="form-control" id="dob" name="dob" value="<?php echo $dob; ?>" disabled>
                    </div>

                    <div class="form-group">
                        <label for="phonenumber">Phone Number</label>
                        <input type="tel" class="form-control" id="phonenumber" name="phone_number" value="<?php echo $phone_number; ?>" disabled>
                    </div>

                    <div class="form-group">
                        <label for="address">Address</label>
                        <input type="text" class="form-control" id="address" name="address" value="<?php echo $address; ?>" disabled>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?php echo $email; ?>" disabled>
                    </div>

                       
                        <center>
    <input type="button" value="EXIT" onclick="navigateToDashboard()" style="margin-left: 10px; width: 10%; font-size: 16px; padding: 10px;">
</center>


                        

                        
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
function navigateToDashboard() {
    window.location.href = 'studentdashboard.php';
}
</script>
</body>

</html>
