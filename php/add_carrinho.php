<?php
session_start();
require 'db.php';
if(!isset($_SESSION['user_id'])) die('Faça login!');
$u=$_SESSION['user_id'];
$p=$_POST['produto_id'];
$conn->query("INSERT INTO carrinho(usuario_id,produto_id) VALUES('$u','$p')");
echo 'Item adicionado!';
?>