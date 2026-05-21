<?php
include "config.php";

$id = $_POST['id'];
$msg = $_POST['msg'];

$conn->query("UPDATE messages SET message='$msg' WHERE id=$id");

header("Location: chat.php");
?>