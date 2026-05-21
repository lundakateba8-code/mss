<?php
include "../config.php";

if($_POST){
  $titre = $_POST['titre'];
  $texte = $_POST['texte'];

  $conn->query("UPDATE contenu SET titre='$titre', texte='$texte' WHERE id=1");
}

$res = $conn->query("SELECT * FROM contenu WHERE id=1");
$data = $res->fetch_assoc();
?>

<form method="POST">
<input name="titre" value="<?php echo $data['titre']; ?>">
<textarea name="texte"><?php echo $data['texte']; ?></textarea>
<button>Modifier</button>
</form>