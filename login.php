<?php
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(200);
    exit();
}

require_once "db_config.php";

try {
    $conexion = new mysqli($host, $usuario, $password, $baseDatos);
    $conexion->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Error de conexión a la base de datos"
    ]);
    exit();
}

$data = json_decode(file_get_contents("php://input"), true);

if (
    !is_array($data) ||
    !isset($data["username"]) ||
    !isset($data["password"])
) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Faltan datos en la petición"
    ]);
    exit();
}

$user = trim($data["username"]);
$pass = $data["password"];

$sql = $conexion->prepare(
    "SELECT username, password, role FROM users WHERE username = ?"
);

$sql->bind_param("s", $user);
$sql->execute();

$resultado = $sql->get_result();

if ($resultado->num_rows === 1) {
    $fila = $resultado->fetch_assoc();

    if (password_verify($pass, $fila["password"])) {
        echo json_encode([
            "success" => true,
            "username" => $fila["username"],
            "rol" => $fila["role"],
            "role" => $fila["role"],
            "message" => "Autenticación exitosa"
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Usuario o contraseña incorrectos"
        ]);
    }
} else {
    echo json_encode([
        "success" => false,
        "message" => "Usuario o contraseña incorrectos"
    ]);
}

$sql->close();
$conexion->close();
?>
