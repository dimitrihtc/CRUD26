<?php

$host = 'localhost';
$db   = 'bancodedados';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die('Erro de conexão: ' . htmlspecialchars($e->getMessage()));
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$action = $_POST['action'] ?? $_GET['action'] ?? 'list';
$msg = $_GET['msg'] ?? '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if ($action === 'save_brand') {
            $nome = trim($_POST['NomeMarca'] ?? '');
            if ($nome === '') throw new Exception('Informe o nome da marca.');

            $stmt = $pdo->prepare('INSERT INTO marcas (NomeMarca) VALUES (?)');
            $stmt->execute([$nome]);
            header('Location: ?msg=marca_criada');
            exit;
        }

        if ($action === 'save_model') {
            $nome = trim($_POST['NomeModelo'] ?? '');
            $marca_id = (int)($_POST['MarcaID'] ?? 0);
            if ($nome === '') throw new Exception('Informe o nome do modelo.');
            if ($marca_id <= 0) throw new Exception('Selecione uma marca.');

            $stmt = $pdo->prepare('INSERT INTO modelos (NomeModelo, MarcaID) VALUES (?, ?)');
            $stmt->execute([$nome, $marca_id]);
            header('Location: ?msg=modelo_criado');
            exit;
        }

        if ($action === 'save_car') {
            $modelo_id = (int)($_POST['ModeloID'] ?? 0);
            $motor = trim($_POST['Motor'] ?? '');
            $ano = trim($_POST['Ano'] ?? '');
            $cor = trim($_POST['Cor'] ?? '');
            $preco = str_replace(',', '.', $_POST['Preco'] ?? 0);

            if ($modelo_id <= 0) throw new Exception('Selecione um modelo.');
            if ($motor === '') throw new Exception('Informe o motor.');
            if ($ano === '') throw new Exception('Informe o ano.');
            if (!is_numeric($preco) || $preco < 0) {
                throw new Exception('Informe um preço válido.');
            }

            $stmt = $pdo->prepare('INSERT INTO carros (ModeloID, Motor, Ano, Cor, Preco) VALUES (?, ?, ?, ?, ?,?)');
            $stmt->execute([$modelo_id, $motor, $ano, $cor, $preco]);
            header('Location: ?msg=carro_criado');
            exit;
        }

        if ($action === 'update_brand') {
            $id = (int)($_POST['MarcaID'] ?? 0);
            $nome = trim($_POST['NomeMarca'] ?? '');
            if ($id <= 0) throw new Exception('Marca inválida.');
            if ($nome === '') throw new Exception('Informe o nome da marca.');

            $stmt = $pdo->prepare('UPDATE marcas SET NomeMarca = ? WHERE MarcaID = ?');
            $stmt->execute([$nome, $id]);
            header('Location: ?msg=marca_atualizada');
            exit;
        }

        if ($action === 'update_model') {
            $id = (int)($_POST['ModeloID'] ?? 0);
            $nome = trim($_POST['NomeModelo'] ?? '');
            $marca_id = (int)($_POST['MarcaID'] ?? 0);
            if ($id <= 0) throw new Exception('Modelo inválido.');
            if ($nome === '') throw new Exception('Informe o nome do modelo.');
            if ($marca_id <= 0) throw new Exception('Selecione uma marca.');

            $stmt = $pdo->prepare('UPDATE modelos SET NomeModelo = ?, MarcaID = ? WHERE ModeloID = ?');
            $stmt->execute([$nome, $marca_id, $id]);
            header('Location: ?msg=modelo_atualizado');
            exit;
        }

        if ($action === 'update_car') {
            $id = (int)($_POST['CarroID'] ?? 0);
            $modelo_id = (int)($_POST['ModeloID'] ?? 0);
            $motor = trim($_POST['Motor'] ?? '');
            $ano = trim($_POST['Ano'] ?? '');
            $cor = trim($_POST['Cor'] ?? '');
            $preco = str_replace(',', '.', $_POST['Preco'] ?? 0);

            

            if ($id <= 0) throw new Exception('Carro inválido.');
            if ($modelo_id <= 0) throw new Exception('Selecione um modelo.');
            if ($motor === '') throw new Exception('Informe o motor.');
            if ($ano === '') throw new Exception('Informe o ano.');
            if (!is_numeric($preco)) {
                throw new Exception('Informe um preço válido.');
            }
        

            $stmt = $pdo->prepare(
                'UPDATE carros 
                 SET ModeloID = ?, Motor = ?, Ano = ?, Cor = ?, Preco = ?
                 WHERE CarroID = ?'
            );
        
            $stmt->execute([
                $modelo_id,
                $motor,
                $ano,
                $cor,
                $preco,
                $id
            ]);
            header('Location: ?msg=carro_atualizado');
            exit;
        }
    } catch (Throwable $e) {
        $err = $e->getMessage();
    }
}

if ($action === 'delete_brand') {
    try {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) throw new Exception('ID inválido.');
        $stmt = $pdo->prepare('DELETE FROM marcas WHERE MarcaID = ?');
        $stmt->execute([$id]);
        header('Location: ?msg=marca_excluida');
        exit;
    } catch (Throwable $e) {
        $err = $e->getMessage();
    }
}
if ($action === 'delete_model') {
    try {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) throw new Exception('ID inválido.');
        $stmt = $pdo->prepare('DELETE FROM modelos WHERE ModeloID = ?');
        $stmt->execute([$id]);
        header('Location: ?msg=modelo_excluido');
        exit;
    } catch (Throwable $e) {
        $err = $e->getMessage();
    }
}
if ($action === 'delete_car') {
    try {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) throw new Exception('ID inválido.');
        $stmt = $pdo->prepare('DELETE FROM carros WHERE CarroID = ?');
        $stmt->execute([$id]);
        header('Location: ?msg=carro_excluido');
        exit;
    } catch (Throwable $e) {
        $err = $e->getMessage();
    }
}

$search = trim($_GET['q'] ?? '');

$brands = $pdo->query('SELECT * FROM marcas ORDER BY NomeMarca')->fetchAll();
$models = $pdo->query('SELECT m.*, ma.NomeMarca FROM modelos m JOIN marcas ma ON ma.MarcaID = m.MarcaID ORDER BY ma.NomeMarca, m.NomeModelo')->fetchAll();

$sqlCars = 'SELECT c.*, mo.NomeModelo, ma.NomeMarca, c.Preco
            FROM carros c
            JOIN modelos mo ON mo.ModeloID = c.ModeloID
            JOIN marcas ma ON ma.MarcaID = mo.MarcaID';
$params = [];
if ($search !== '') {
    $sqlCars .= ' WHERE ma.NomeMarca LIKE ? OR mo.NomeModelo LIKE ? OR c.Motor LIKE ? OR c.Cor LIKE ? OR c.Chassi LIKE ? OR c.Ano LIKE ?';
    $like = "%$search%";
    $params = [$like, $like, $like, $like, $like, $like];
}
$sqlCars .= ' ORDER BY c.CarroID DESC';
$stmt = $pdo->prepare($sqlCars);
$stmt->execute($params);
$cars = $stmt->fetchAll();

$editBrand = null;
$editModel = null;
$editCar = null;

if ($action === 'edit_brand') {
    $id = (int)($_GET['id'] ?? 0);
    $stmt = $pdo->prepare('SELECT * FROM marcas WHERE MarcaID = ?');
    $stmt->execute([$id]);
    $editBrand = $stmt->fetch();
}
if ($action === 'edit_model') {
    $id = (int)($_GET['id'] ?? 0);
    $stmt = $pdo->prepare('SELECT * FROM modelos WHERE ModeloID = ?');
    $stmt->execute([$id]);
    $editModel = $stmt->fetch();
}
if ($action === 'edit_car') {
    $id = (int)($_GET['id'] ?? 0);
    $stmt = $pdo->prepare('SELECT * FROM carros WHERE CarroID = ?');
    $stmt->execute([$id]);
    $editCar = $stmt->fetch();
}

function badge($text, $color = 'secondary') {
    return '<span class="badge text-bg-' . h($color) . '">' . h($text) . '</span>';
}

$flash = [
    'marca_criada' => ['success', 'Marca cadastrada com sucesso!'],
    'modelo_criado' => ['success', 'Modelo cadastrado com sucesso!'],
    'carro_criado' => ['success', 'Carro cadastrado com sucesso!'],
    'marca_atualizada' => ['primary', 'Marca atualizada com sucesso!'],
    'modelo_atualizado' => ['primary', 'Modelo atualizado com sucesso!'],
    'carro_atualizado' => ['primary', 'Carro atualizado com sucesso!'],
    'marca_excluida' => ['danger', 'Marca excluída com sucesso!'],
    'modelo_excluido' => ['danger', 'Modelo excluído com sucesso!'],
    'carro_excluido' => ['danger', 'Carro excluído com sucesso!'],
];

?><!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toffoli Auto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/x-icon" href="img/iconregistro.svg">

</head>
<script>
if (window.location.search.includes('msg=')) {
    const url = new URL(window.location);
    url.searchParams.delete('msg');
    window.history.replaceState({}, document.title, url.pathname);
}
</script>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-topbar shadow-sm">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-semibold" href="#"></i>Toffoli Auto - Sistema de Registro de Seminovos </a>
    </div>

    <a href="galeria.php" class="btn btn-outline-light" target="_blank">galeria de carros</a>
</nav>


           <div class="card align-items-md-center gap-3 mb-3">
            <div class="col-lg-4">
                <img src="IMG/TOFFOLILOGO.svg" alt="Logo da Toffoli Auto" class="img-fluid">
            </div>
        </div>
    </div>
</div>

    <?php if ($err): ?>
        <div class="alert alert-danger shadow-sm"><?= h($err) ?></div>
    <?php endif; ?>

    <?php if ($msg && isset($flash[$msg])): ?>
        <div class="alert alert-<?= h($flash[$msg][0]) ?> shadow-sm"><?= h($flash[$msg][1]) ?></div>
    <?php endif; ?>

    <div class="row g-4 mb-4">
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title mb-0 section-title">Marcas</h5>
                    </div>

                    <form method="post" class="mb-3">
                        <input type="hidden" name="action" value="<?= $editBrand ? 'update_brand' : 'save_brand' ?>">
                        <?php if ($editBrand): ?>
                            <input type="hidden" name="MarcaID" value="<?= h($editBrand['MarcaID']) ?>">
                        <?php endif; ?>
                        <div class="mb-3">
                            <label class="form-label">Nome da marca</label>
                            <input type="text" name="NomeMarca" class="form-control" placeholder="Ex: Mercedes-Benz" value="<?= h($editBrand['NomeMarca'] ?? '') ?>" required>
                        </div>
                        <button class="btn btn-primary w-100"></i><?= $editBrand ? 'Atualizar' : 'Salvar' ?></button>
                        <?php if ($editBrand): ?><a href="?" class="btn btn-outline-secondary w-100 mt-2">Cancelar edição</a><?php endif; ?>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead><tr><th>ID</th><th>Marca</th><th></th></tr></thead>
                            <tbody>
                            <?php foreach ($brands as $brand): ?>
                                <tr>
                                    <td><?= h($brand['MarcaID']) ?></td>
                                    <td><?= h($brand['NomeMarca']) ?></td>
                                    <td class="text-end action-btns">
                                        <a class="btn btn-sm btn-outline-primary" href="?action=edit_brand&id=<?= h($brand['MarcaID']) ?>"><i class="bi bi-pencil"></i></a>
                                        <a class="btn btn-sm btn-outline-danger" href="?action=delete_brand&id=<?= h($brand['MarcaID']) ?>" onclick="return confirm('Excluir esta marca?')"><i class="bi bi-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title section-title mb-3">Modelos</h5>

                    <form method="post" class="mb-3">
                        <input type="hidden" name="action" value="<?= $editModel ? 'update_model' : 'save_model' ?>">
                        <?php if ($editModel): ?>
                            <input type="hidden" name="ModeloID" value="<?= h($editModel['ModeloID']) ?>">
                        <?php endif; ?>
                        <div class="mb-3">
                            <label class="form-label">Nome do modelo</label>
                            <input type="text" name="NomeModelo" class="form-control" placeholder="Ex: GLA 2018" value="<?= h($editModel['NomeModelo'] ?? '') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Marca</label>
                            <select name="MarcaID" class="form-select" required>
                                <option value="">Selecione</option>
                                <?php foreach ($brands as $brand): ?>
                                    <option value="<?= h($brand['MarcaID']) ?>" <?= (($editModel['MarcaID'] ?? '') == $brand['MarcaID']) ? 'selected' : '' ?>><?= h($brand['NomeMarca']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button class="btn btn-primary w-100"><?= $editModel ? 'Atualizar' : 'Salvar' ?></button>
                        <?php if ($editModel): ?><a href="?" class="btn btn-outline-secondary w-100 mt-2">Cancelar edição</a><?php endif; ?>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Modelo</th>
                                    <th>Marca</th>
                                    <th></th>
                                </tr></thead>
                            <tbody>
                            <?php foreach ($models as $model): ?>
                                <tr>
                                    <td><?= h($model['ModeloID']) ?></td>
                                    <td><?= h($model['NomeModelo']) ?></td>
                                    <td><?= h($model['NomeMarca']) ?></td>
                                    <td class="text-end action-btns">
                                        <a class="btn btn-sm btn-outline-primary" href="?action=edit_model&id=<?= h($model['ModeloID']) ?>"><i class="bi bi-pencil"></i></a>
                                        <a class="btn btn-sm btn-outline-danger" href="?action=delete_model&id=<?= h($model['ModeloID']) ?>" onclick="return confirm('Excluir este modelo?')"><i class="bi bi-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
             
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title section-title mb-3">Carros</h5>

                    <form method="post" class="mb-3">
                        <input type="hidden" name="action" value="<?= $editCar ? 'update_car' : 'save_car' ?>">
                        <?php if ($editCar): ?>
                            <input type="hidden" name="CarroID" value="<?= h($editCar['CarroID']) ?>">
                        <?php endif; ?>
                        <div class="mb-3">
                            <label class="form-label">Modelo</label>
                            <select name="ModeloID" class="form-select" required>
                                <option value="">Selecione</option>
                                <?php foreach ($models as $model): ?>
                                    <option value="<?= h($model['ModeloID']) ?>" <?= (($editCar['ModeloID'] ?? '') == $model['ModeloID']) ? 'selected' : '' ?>><?= h($model['NomeMarca']) ?> - <?= h($model['NomeModelo']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Motor</label>
                            <input type="text" name="Motor" class="form-control" placeholder="Ex: 1.6 Turbo Flex" value="<?= h($editCar['Motor'] ?? '') ?>" required>
                        </div>
                        <div class="row g-2">
                            <div class="col-6 mb-3">
                                <label class="form-label">Ano</label>
                                <input type="number" name="Ano" min="1900" max="2100" class="form-control" value="<?= h($editCar['Ano'] ?? '') ?>" required>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label">Cor</label>
                                <input type="text" name="Cor" class="form-control" value="<?= h($editCar['Cor'] ?? '') ?>">
                            </div>
                        </div>
                       <div class="mb-3">
                        <label class="form-label">Preço</label>
                        <input type="number" name="Preco" class="form-control"value="<?= h($editCar['Preco'] ?? '') ?>"
       step="0.01" min="0" required>
                        </div>
                        <button class="btn btn-primary w-100"></i><?= $editCar ? 'Atualizar' : 'Salvar' ?></button>
                        <?php if ($editCar): ?><a href="?" class="btn btn-outline-secondary w-100 mt-2">Cancelar edição</a><?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
                <div>
                    <h5 class="card-title section-title mb-1"></i>Lista de carros</h5>
                </div>
                <form class="d-flex gap-2" method="get">
                    <input type="text" name="q" value="<?= h($search) ?>" class="form-control" placeholder="Buscar por marca, modelo, cor...">
                    <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Marca</th>
                            <th>Modelo</th>
                            <th>Motor</th>
                            <th>Ano</th>
                            <th>Cor</th>
                            <th>Preço</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$cars): ?>
                            <tr><td colspan="8" class="text-center py-4 text-muted">Nenhum carro encontrado.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($cars as $car): ?>
                            <tr>
                                <td><?= h($car['CarroID']) ?></td>
                                <td><?= h($car['NomeMarca']) ?></td>
                                <td><?= h($car['NomeModelo']) ?></td>
                                <td><?= h($car['Motor']) ?></td>
                                <td><?= h($car['Ano']) ?></td>
                                <td><?= h($car['Cor']) ?></td>
                                <td><?= isset($car['Preco']) ? 'R$ ' . number_format($car['Preco'], 2, ',', '.') : '' ?></td>
                                <td class="text-end action-btns">
                                    <a class="btn btn-sm btn-outline-primary" href="?action=edit_car&id=<?= h($car['CarroID']) ?>"><i class="bi bi-pencil"></i> Editar</a>
                                    <a class="btn btn-sm btn-outline-danger" href="?action=delete_car&id=<?= h($car['CarroID']) ?>" onclick="return confirm('Excluir este carro?')"><i class="bi bi-trash"></i> Excluir</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
