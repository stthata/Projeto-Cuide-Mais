<?php
require 'conexao.php';

// Receber dados do ESP8266 via POST
echo $satelite      = isset($_POST['satelite']) ? intval($_POST['satelite']) : 0;
echo $latitude      = isset($_POST['latitude']) ? floatval($_POST['latitude']) : null;
echo $longitude     = isset($_POST['longitude']) ? floatval($_POST['longitude']) : null;
echo $data_hora     = isset($_POST['data_hora']) ? $_POST['data_hora'] : date('Y-m-d H:i:s');
echo $frequencia    = isset($_POST['frequencia']) ? floatval($_POST['frequencia']) : 0;
echo $queda         = isset($_POST['queda']) ? intval($_POST['queda']) : 0;
//$quedecho a_confirm = isset($_POST['queda_confirm']) ? intval($_POST['queda_confirm']) : 0;
/*
// Montar a localização como string "lat,lon"
$localizacao = ($latitude !== null && $longitude !== null) ? $latitude . "," . $longitude : null;

// Preparar e executar INSERT
$stmt = $conn->prepare("INSERT INTO quedas (satelite, localizacao, data_hora, frequencia, queda, queda_confirm) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("issdii", $satelite, $localizacao, $data_hora, $frequencia, $queda, $queda_confirm);

if ($stmt->execute()) {
    echo "✅ Dados salvos com sucesso!";
} else {
    echo "❌ Erro ao salvar: " . $stmt->error;
}

*/

?>