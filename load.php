<?php
include "config.php";

$res = $conn->query("SELECT * FROM messages ORDER BY id DESC");

while($row = $res->fetch_assoc()){
  echo "<p><b>".$row['nom']."</b>: ".$row['message']."</p>";
}
?>