<html>
<body>
<h1> circle  </h1>
<form >
enter radius: 
<input type= "number"  name = "radius">
<input type= "submit" name= "insert">
</form>
<form>
<input type= "number" name="id">
<input type="number"  name="radius">
<input type="submit" name="update">
</form>
<form>
<input type = "number" name = "id">
<input type = "submit" name="delete">
</form>

<?php

$conn = new mysqli("localhost","root",'',"demo");
if($conn->connect_error){
die("connection failed");
}

if(SERVER ['REQUEST METHOD'] == POST){
if(isset['insert']{
$r= $_POST[radius];
$result1=$r * $r;
$result2= 2* $r * $r;
echo "radius ",.$r;
echo "area ".$result1;
echo "circumference ".$result2;

$sql="INSERT INTO circle (id,arear,circumference) VALUES ($r,$result1,$result2)
$conn->query($sql);
}
}

