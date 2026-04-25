<?php 
  $conn = new mysqli('localhost:3308' , 'root' , '', 'food_order');

  if(!$conn){
    die(mysqli_error($conn));
  }

?>