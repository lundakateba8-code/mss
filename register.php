<?php
include "config.php";

if($_POST){
  $nom = $_POST['nom'];
  $pass = md5($_POST['password']);

  $conn->query("INSERT INTO users (nom,password)
  VALUES ('$nom','$pass')");

  echo "Compte créé";
}
?>

<form method="POST">
<input name="nom" placeholder="Nom">
<input type="password" name="password">
<button>S'inscrire</button>
</form>