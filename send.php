<?php
include "config.php";

$nom = $_GET['nom'];
$msg = $_GET['msg'];

$conn->query("INSERT INTO messages (nom,message)
VALUES ('$nom','$msg')");
?>