<?php
$id = $_GET['id'];

$sql = "DELETE FROM carros WHERE CarroID=$id";
$conn->query($sql);
?>