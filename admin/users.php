<?php
include "../config.php";

echo "<h2>Utilisateurs</h2>";

$res = $conn->query("SELECT * FROM users");

while($row = $res->fetch_assoc()){
  echo $row['email']." 
  <a href='delete.php?id=".$row['id']."&type=user'>❌</a><br>";
}
?>