<?php
include "db.php";

$name = $_POST['name'];
$email = $_POST['email'];
$vehicle = $_POST['vehicle'];
$password = $_POST['password'];

$sql = "INSERT INTO users (name,email,vehicle,password)
        VALUES ('$name','$email','$vehicle','$password')";

if($conn->query($sql)){
    echo "<script>
            alert('Registration Successful!');
            window.location='register.html';
          </script>";
} else {
    echo "Error: " . $conn->error;
}
?>