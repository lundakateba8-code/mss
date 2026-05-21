<?php
include "../config.php";

echo "<h2>Prières</h2>";

$res = $conn->query("SELECT * FROM prieres");

while($row = $res->fetch_assoc()){
  echo $row['nom']." : ".$row['priere']."
  <a href='delete.php?id=".$row['id']."&type=priere'>❌</a><br>";
}
?>