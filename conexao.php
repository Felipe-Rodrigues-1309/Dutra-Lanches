<?php
$host = "sql312.infinityfree.com";
$user = "if0_40431457";
$pass = "h1uWr5KZOzAUBz";
$banco = "if0_40431457_du";

$conn = new mysqli($host, $user, $pass, $banco);

if ($conn->connect_errno) {
    die("Erro ao conectar: " . $conn->connect_error);
}
?>
