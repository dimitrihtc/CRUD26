<?php
$sql = "SELECT c.*, m.NomeModelo, ma.NomeMarca
        FROM carros c
        JOIN modelos m ON c.ModeloID = m.ModeloID
        JOIN marcas ma ON m.MarcaID = ma.MarcaID";

$result = $conn->query($sql);

while($row = $result->fetch_assoc()) {
    echo $row['NomeMarca'] . " - " . $row['NomeModelo'] . " - " . $row['Cor'] . "<br>";
}
?>