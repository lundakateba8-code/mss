<?php
include "../config.php";

$res = $conn->query("SELECT * FROM messages");

while($row = $res->fetch_assoc()){
  echo "<p>".$row['nom']." : ".$row['message']."
  <a href='delete.php?id=".$row['id']."'>❌</a></p>";
}
?>