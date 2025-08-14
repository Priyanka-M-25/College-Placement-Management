<html>
<body >
<center>
   <h2>AREA AND CIRCUMFERENCE OF THE CIRCLE</h2> <br><br>
   <form method="POST">
     Enter radius: <input type= "number" name="radius" placeholder = "Enter radius">
    <input type="submit" name="insert" value="calculate and insert">
   </form>
   <form method="POST">
     <input type="text" name="id" placeholder="ID">
     <input type="number" name="new_radius" placeholder="New radius">
     <input type="submit" name="update" value="update">
   </form>
   <form method="POST">
     <input type="text" name="id" placeholder="ID">
     <input type="submit" name="delete" value="delete">
   </form>

<?php
  $conn = new mysqli("localhost","root","","sample");
    //echo '<script> alert("DB connected"); </script>';
  if($conn ->connect_error){
     die("Connection failed");
  }
  if($_SERVER["REQUEST_METHOD"]=="POST"){
   if(isset($_POST['insert'])){
      $r= $_POST['radius'];
      $result1=3.14 * $r * $r;
      $result2=2*3.14 *$r;
      echo "<br> Radius of the circle:" .$r  ;
      echo "<br> Area of the circle:". $result1 ;
      echo "<br> Circumference of the circle:" .$result2;
      
      $sql = "insert into circle (radius,area,circumference) values ($r,$result1,$result2)";
      $conn -> query($sql);
      echo ' <script> alert("Added"); </script>';
   }
   elseif(isset($_POST['update'])){
      $id= $_POST['id'];
      $newr= $_POST['new_radius'];
      $new_result1=3.14 * $newr * $newr;
      $new_result2=2*3.14 *$newr;
      echo "<br> Radius of the circle:" .$newr  ;
      echo "<br> Area of the circle:". $new_result1 ;
      echo "<br> Circumference of the circle:" .$new_result2;
      $sql= "update circle set radius=$newr,area=$new_result1,circumference=$new_result2 where id=$id" ;
      $conn -> query($sql);
      echo ' <script> alert("Updated"); </script>';
    }
   elseif(isset($_POST['delete'])){
      $id = $_POST['id'];
      $sql =" delete from circle where id=$id";
      $conn->query($sql);
      echo ' <script> alert("Deleted"); </script>';
      }

}
?>

</center
</body>
</html>

