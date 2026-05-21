<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>Chat</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="chat-box" id="chat-box"></div>

<div class="input-box">
  <input id="user" placeholder="Ton nom">
  <input id="msg" placeholder="Message">
  <button onclick="send()">Envoyer</button>
</div>

<script>
function load(){
  fetch("load.php")
  .then(res => res.text())
  .then(data => document.getElementById("chat-box").innerHTML = data);
}

function send(){
  var user = document.getElementById("user").value;
  var msg = document.getElementById("msg").value;

  fetch("send.php?user="+user+"&msg="+msg);
}

setInterval(load, 1000);
</script>

</body>
</html>