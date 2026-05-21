<?php
session_start();
include "../config.php";

if($_POST){
  $email = $_POST['email'];
  $pass = md5($_POST['password']);

  $res = $conn->query("SELECT * FROM users WHERE email='$email' AND password='$pass'");

  if($res->num_rows > 0){
    $_SESSION['admin'] = true;
    header("Location: dashboard.php");
  } else {
    echo "Erreur";
  }
}
?>

<form method="POST">
<input name="email" placeholder="Email">
<input type="password" name="password" placeholder="Mot de passe">
<button>Connexion</button>
</form>