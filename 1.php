<?php
// Your database connection code
$conn = new mysqli("localhost", "root", '', "project");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to fetch the total number of students
$result = $conn->query("SELECT COUNT(*) AS total_students FROM register1");

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $totalStudents = $row['total_students'];
} else {
    $totalStudents = 0;
}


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
    /* Add your additional styles here */
    
  </style>
</head>

<body>
  <div class="container">
    <aside>
      <div class="top">
        <div class="logo">
          <h5 class="dashboard-title"> <span class="danger"> PRIME CAREER-CONNECT </span> </h5>
        </div>
        <div class="close">
          <span class="material-symbols-outlined"> close </span>
        </div>
       
      </div>

      <div class="sidebar">
        <a href="#" class="active" onclick="showContent('dashboard')" data-content="dashboard">
          <span class="material-symbols-outlined"> grid_view </span>
          <h3> DASHBOARD </h3>
        </a>
        <a href="#" onclick="showContent('students')" data-content="students">
          <span class="material-symbols-outlined"> person </span>
          <h3> STUDENTS </h3>
        </a>
        <a href="#" onclick="showContent('company')" data-content="company">
          <span class="material-symbols-outlined"> corporate_fare </span>
          <h3> COMPANY </h3>
        </a>
        <a href="#" onclick="showContent('mails')" data-content="mails">
          <span class="material-symbols-outlined"> mail </span>
          <h3> MAILS </h3>
        </a>

        <a href="#" onclick="showContent('logout')" data-content="logout">
          <span class="material-symbols-outlined"> logout </span>
          <h3> LOGOUT </h3>
        </a>
      </div>
     </aside>



    <main>
      <!-- Dashboard Content -->
      <div id="dashboard-content" class="content active">
        <h1> DASHBOARD </h1>
        <div class="date">
          <input type="date" value="">
        </div>


        <div class="insights">
        <div class="total">
          <!-- Your insight sections go here -->
          
          
         <span class="material-symbols-outlined"> groups </span>
         <div class="middle">
        <div class="left">
            <h2> TOTAL NO OF STUDENTS</h2>
            <h1><?php echo $totalStudents; ?></h1>
        </div>
        <div class="progress">
            <svg>
                <circle r="30" cy="40" cx="40" ></circle>
            </svg>
            <div class="number">
                <p><?php echo $totalStudents; ?></p>
            </div>
        </div>
    </div>
    <small> LAST 24 HOURS</small>
</div>






          <div class="placed">
            <span class="material-symbols-outlined"> verified </span>
            <div class="middle">
              <div class="left">
                <h2> NO OF STUDENTS PLACED</h2>
                <h1> 200</h1>
              </div>
              <div class="progress">
                <svg>
                  <circle r="30" cy="40" cx="40"></circle>
                </svg>
                <div class="number">80%</div>
              </div>
            </div>
            <small> LAST 24 HOURS</small>
          </div>






          <div class="placement">
            <span class="material-symbols-outlined"> trending_up </span>
            <div class="middle">
              <div class="left">
                <h2> NO OF STUDENTS APPLIED FOR JOB</h2>
                <h1> 250</h1>
              </div>
              <div class="progress">
                <svg>
                  <circle r="30" cy="40" cx="40"></circle>
                </svg>
                <div class="number">90%</div>
              </div>
            </div>
            <small> LAST 24 HOURS</small>
          </div>



           <div class="company">
            <span class="material-symbols-outlined"> assistant_navigation </span>
            <div class="middle">
              <div class="left">
                <h2> TOTAL NO OF COMPANIES</h2>
                <h1> 32</h1>
              </div>
              <div class="progress">
                <svg>
                  <circle r="30" cy="40" cx="40"></circle>
                </svg>
                <div class="number">85%</div>
              </div>
            </div>
            <small> LAST 24 HOURS</small>
          </div>



          <!-- Vacancy Table -->
          <div class="recent_vacancy">
            <h1> VACANCY</h1>
            <table>
              <thead>
                <tr>
                  <th> COMPANY NAME</th>
                  <th> POST NAME</th>
                  <th> POST DESCRIPTION</th>
                  <th> ELIGIBILITY</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td> TCS </td>
                  <td> SOFTWARE ENGINEERING</td>
                  <td> TO BE RESPONSIBLE FOR DEVELOPING A WHOLE SOFTWARE</td>
                  <td> MASTERS IN ANY COMPUTER RELATED DEGREE</td>
                </tr>
                <tr>
                  <td> TCS </td>
                  <td> SOFTWARE TESTING</td>
                  <td> TO BE RESPONSIBLE FOR TESTING A SOFTWARE</td>
                  <td> MASTERS IN ANY COMPUTER RELATED DEGREE</td>
                </tr>
                <tr>
                  <td> WIPRO </td>
                  <td> SOFTWARE ENGINEERING</td>
                  <td> TO BE RESPONSIBLE FOR DEVELOPING A WHOLE SOFTWARE</td>
                  <td> MASTERS IN ANY COMPUTER RELATED DEGREE</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>




      <!-- Students Content -->
<div id="students-content" class="content">
  <h1> STUDENTS </h1>
  <div class="date">
      <input type="date" value="">
  </div>
    <button class="add-button" onclick=""> Add Student</button>
  <table>
    <thead>
      <tr>
        <th>NAME</th>
        <th>EMAIL</th>
        <th>PHONE NUMBER</th>
        <th>REGISTER NUMBER</th>
        
        <!-- Add more headers as needed -->
      </tr>
    </thead>
    <tbody>
      
    </tbody>
  </table>
</div>



       <!-- Company Content -->
      <div id="company-content" class="content">
        <h1> COMPANY </h1>
        <div class="date">
          <input type="date" value="">
        </div>
        <!-- Add your content for companies here -->
        <table>
          <thead>
            <tr>
              <th> Company Name </th>
              <th> Company Type </th>
              <th> Posting </th>
              <th> Eligibility </th>
              
              <!-- Add more headers as needed -->
            </tr>
          </thead>
          <tbody>
            <!-- Add rows with students' details -->
            
        </table>
      </div>



      <!-- Mails Content -->
      <div id="mails-content" class="content">
        <h1> MAILS </h1>
        <div class="date">
          <input type="date" value="">
        </div>
        <!-- Add your content for mails here -->
      </div>

      <!-- Logout Content -->
      <div id="logout-content" class="content">
        <h1> LOGOUT </h1>
        <div class="date">
          <input type="date" value="">
        </div>
        <!-- Add your content for logout here -->
      </div>
    </main>
  </div>

  <script>
   document.addEventListener('DOMContentLoaded', function () {
      // Get the current date
      const currentDate = new Date();

      // Format the date as YYYY-MM-DD (matching the input type)
      const formattedDate = currentDate.toISOString().split('T')[0];

      // Set the formatted date as the input value for all content sections
      document.querySelectorAll('.content .date input[type="date"]').forEach(input => {
        input.value = formattedDate;
      });
    });

    function showContent(contentType) {
      // If Logout is clicked, redirect to the login page
      if (contentType === 'logout') {
        window.location.href = 'login.html'; // Replace 'login.html' with your actual login page URL
        return;
      }



      // Hide all content sections
      const contentSections = document.querySelectorAll('.content');
      contentSections.forEach(section => section.classList.remove('active'));

      // Show the specific content section based on the clicked link
      document.getElementById(`${contentType}-content`).classList.add('active');

      // Remove the 'active' class from all sidebar links
      const sidebarLinks = document.querySelectorAll('.sidebar a');
      sidebarLinks.forEach(link => link.classList.remove('active'));

      // Add the 'active' class to the clicked sidebar link
      const clickedLink = document.querySelector(`.sidebar a[data-content="${contentType}"]`);
      clickedLink.classList.add('active');
    }

    document.addEventListener('DOMContentLoaded', function () {
      const sidebarToggle = document.querySelector('.top .close');

      // Toggle sidebar when the close button is clicked
      sidebarToggle.addEventListener('click', function () {
        const aside = document.querySelector('aside');
        aside.classList.toggle('closed');
      });
    });

    function toggleSidebar() {
      const aside = document.querySelector('aside');
      aside.classList.toggle('closed');
    }
   
  </script>
</body>

</html>

	










