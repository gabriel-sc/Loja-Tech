<?php
session_start();
require 'db.php';
$u=$_SESSION['user_id'] ?? 0;
$r=$conn->query("SELECT produtos.nome, produtos.preco, carrinho.quantidade 
FROM carrinho JOIN produtos ON produtos.id=carrinho.produto_id WHERE usuario_id='$u'");
while($row=$r->fetch_assoc()){
    echo $row['nome'].' - R$ '.$row['preco'].' x '.$row['quantidade'].'<br>';
}
?>