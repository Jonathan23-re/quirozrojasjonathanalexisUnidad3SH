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

if ($user === "" || $pass === "") {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Completa todos los campos"
    ]);
    exit();
}

if (strlen($user) > 100 || strlen($pass) < 6) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "El usuario es demasiado largo o la contraseña es muy corta"
    ]);
    exit();
}

$verificar = $conexion->prepare(
    "SELECT id FROM users WHERE username = ?"
);

$verificar->bind_param("s", $user);
$verificar->execute();

$resultado = $verificar->get_result();

if ($resultado->num_rows > 0) {
    echo json_encode([
        "success" => false,
        "message" => "El usuario ya existe"
    ]);
    $verificar->close();
    $conexion->close();
    exit();
}

$verificar->close();

$passwordHash = password_hash($pass, PASSWORD_DEFAULT);
$rol = "usuario";

$insertar = $conexion->prepare(
    "INSERT INTO users (username, password, role) VALUES (?, ?, ?)"
);

$insertar->bind_param("sss", $user, $passwordHash, $rol);

if ($insertar->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Registro exitoso"
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "No se pudo registrar el usuario"
    ]);
}

$insertar->close();
$conexion->close();
?>
