<?php
include "../config.php";

echo "<h2>Messages</h2>";

$res = $conn->query("SELECT * FROM messages");

while($row = $res->fetch_assoc()){
  echo $row['nom']." : ".$row['message']."
  <a href='delete.php?id=".$row['id']."&type=msg'>❌</a><br>";
}
?>