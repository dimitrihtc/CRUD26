<?php
$conn = new mysqli("localhost", "root", "", "bancodedados");

if ($conn->connect_error) {
    die("Erro: " . $conn->connect_error);
}
?>