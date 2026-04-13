<?php
$host = 'localhost';
$db   = 'bancodedados';
$user = 'root';
$pass = '';

$pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);

$stmt = $pdo->query("
    SELECT c.*, mo.NomeModelo, ma.NomeMarca
    FROM carros c
    JOIN modelos mo ON mo.ModeloID = c.ModeloID
    JOIN marcas ma ON ma.MarcaID = mo.MarcaID
    ORDER BY c.CarroID DESC
");

$carros = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Galeria de Carros</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style2.css">

</head>

<body>
    <navbar class="navbar bg-black text-white d-flex py-3">
<img src="IMG/TOFFOLILOGO.svg" alt="Logo Toffoli" class=" " style="width: 150px;">
</navbar>

<div class="container py-5">
    <h1 id="menuh1" class="mb-4"> Catálogo de Carros</h1>

    <div class="row g-4">
        <?php foreach ($carros as $car): ?>
            <div class="col-md-4">
                <div class="card bg-light text-black">

                    <img src="https://via.placeholder.com/400x200?text=Carro" class="car-img">

                    <div class="card-body">
                        <h5>
                            <?= $car['NomeMarca'] ?> - <?= $car['NomeModelo'] ?>
                        </h5>

                        <p class="mb-1"> Ano: <?= $car['Ano'] ?></p>
                        <p class="mb-1"> Motor: <?= $car['Motor'] ?></p>

                        <h4 class="text-success">
                            R$ <?= number_format($car['Preco'], 2, ',', '.') ?>
                        </h4>

                        <button class="btn btn-outline-light w-100 mt-2">
                            Ver detalhes
                        </button>
                    </div>

                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>