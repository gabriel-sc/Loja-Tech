<?php
require 'db.php';
$nome=$_POST['nome'];
$email=$_POST['email'];
$senha=password_hash($_POST['senha'],PASSWORD_DEFAULT);
$conn->query("INSERT INTO usuarios(nome,email,senha) VALUES('$nome','$email','$senha')");
echo 'Cadastro ok!';
?>