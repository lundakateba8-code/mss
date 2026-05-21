<?php
include "../config.php";

$id = $_GET['id'];
$type = $_GET['type'];

if($type=="user"){
  $conn->query("DELETE FROM users WHERE id=$id");
}
if($type=="msg"){
  $conn->query("DELETE FROM messages WHERE id=$id");
}
if($type=="priere"){
  $conn->query("DELETE FROM prieres WHERE id=$id");
}

header("Location: dashboard.php");
?>