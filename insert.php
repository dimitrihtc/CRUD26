<?php $preco = str_replace(',', '.', $_POST['Preco'] ?? 0);

$stmt = $pdo->prepare(
    'INSERT INTO carros (ModeloID, Motor, Ano, Cor, Chassi, Preco) 
     VALUES (?, ?, ?, ?, ?, ?)'
);
$stmt->execute([$modelo_id, $motor, $ano, $cor, $chassi, $preco]);

?>