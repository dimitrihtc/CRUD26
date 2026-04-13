<?php
$modelo = $_POST['modelo'];
$motor = $_POST['motor'];
$ano = $_POST['ano'];
$cor = $_POST['cor'];
$chassi = $_POST['chassi'];
$preco = $_POST['preco'];


$sql = "INSERT INTO carros (ModeloID, Motor, Ano, Cor, Chassi, Preco)
        VALUES ('$modelo', '$motor', '$ano', '$cor', '$chassi', '$preco')";

$conn->query($sql);
?>