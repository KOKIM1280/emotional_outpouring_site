<?php
$conn = mysqli_connect("localhost", "root","root");
mysqli_select_db($conn, "jinwoo");
?>
<!DOCTYPE html>
<html>
<head>
     <meta charset="utf-8">
  <link rel="stylesheet" type="text/css" href="http://localhost/style.css">
</head>
<?php 
$sql = "INSERT INTO contents VALUES('".$_POST['title']."', '".$_POST['descript']."', '".$_POST['author']."',null)";
mysqli_query($conn, $sql);
header('Location: http://localhost/index.php');
?>
 header("Location: index.php");
?>
</body>
</html>