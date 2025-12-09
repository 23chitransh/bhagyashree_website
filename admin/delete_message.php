<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}
include('../db/connection.php');

$id = $_GET['id'];

$conn->query("DELETE FROM contact_messages WHERE id=$id");

header("Location: dashboard.php");
exit();
?>
