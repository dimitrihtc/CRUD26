<?php
$id = $_POST['id'];
$cor = $_POST['cor'];

$sql = "UPDATE carros SET Cor='$cor' WHERE CarroID=$id";
$preco = $_POST['Preco'] ?? null;

$preco = str_replace(',', '.', $_POST['Preco'] ?? 0);

$stmt = $pdo->prepare(
    'UPDATE carros 
     SET ModeloID = ?, Motor = ?, Ano = ?, Cor = ?, Chassi = ?, Preco = ? 
     WHERE CarroID = ?'
);
$stmt->execute([$modelo_id, $motor, $ano, $cor, $chassi, $preco, $id]);
?>