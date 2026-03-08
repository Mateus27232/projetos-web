<?php

$host = "localhost";
$user = "root";
$pass = "";
$db = "livry";

$conn = new mysqli($host, $user, $pass, $db);

if($conn->connect_error){
    die("Erro na conexão");
}

?>