<?php
session_start();
if(!isset($_SESSION['admin'])){
  header("Location: login.php");
}

include "../config.php";
?>

<h1>Admin Dashboard 🔥</h1>

<a href="users.php">👤 Utilisateurs</a><br>
<a href="messages.php">💬 Messages</a><br>
<a href="prieres.php">🙏 Prières</a><br>
<a href="contenu.php">✏️ Modifier site</a><br>
<a href="logout.php">🚪 Déconnexion</a>