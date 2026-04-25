<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: POST");

// Conexión simple
$servidor = "localhost";
$usuario = "root";
$pass = "";
$bd = "Login";

$conn = new mysqli($servidor, $usuario, $pass, $bd);

// Leer datos enviados desde Postman
$data = json_decode(file_get_contents("php://input"), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $data['email'] ?? '';
    $password = $data['password'] ?? '';

    // Consulta básica para la evidencia
    $sql = "SELECT * FROM usuarios WHERE email = '$email' AND password = '$password'";
    $resultado = $conn->query($sql);

    if ($resultado->num_rows > 0) {
        echo json_encode([
            "status" => "success",
            "message" => "Login correcto",
            "data" => $resultado->fetch_assoc()
        ]);
    } else {
        http_response_code(401);
        echo json_encode(["status" => "error", "message" => "Credenciales inválidas"]);
    }
}
?>
