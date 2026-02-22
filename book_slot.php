<?php
include "db.php";

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $conn->query("UPDATE slots SET status='Occupied' WHERE id=$id");
}
?>