<?php
$host='sql213.byetcluster.com';
$user='if0_40161697';
$pass='ft0hMaLSyJU';
$db='if0_40161697_Lojao_tech';
$conn=new mysqli($host,$user,$pass,$db);
if($conn->connect_error){die('Erro: '.$conn->connect_error);}
?>