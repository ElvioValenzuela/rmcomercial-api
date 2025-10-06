<?php
header('Content-Type: application/json; charset=utf-8');
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 🔹 Recibir datos (y eliminar espacios)
$usuario = isset($_POST['usuario']) ? trim($_POST['usuario']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

if ($usuario === '' || $password === '') {
    echo json_encode(array("status" => "error", "message" => "Faltan datos"));
    exit;
}

// 🔹 Conexión a PostgreSQL
//$conn = pg_connect("host=127.0.0.1 port=5432 dbname=rmcomercial user=postgres password=ARCEM04312");
$conn = pg_connect("host=dpg-d3htsd15pdvs73fipmfg-a port=5432 dbname=rmcomercial user=postgres_ev password=TS9wdUpG5QFddtgEiuCPbsty2ISDyiqh sslmode=require");


if (!$conn) {
    echo json_encode(array("status" => "error", "message" => "Error de conexión a la base de datos"));
    exit;
}

// 🔹 Consulta segura — ignora mayúsculas/minúsculas y espacios
$sql = "SELECT usuario 
        FROM usuarios 
        WHERE UPPER(TRIM(usuario)) = UPPER(TRIM($1)) 
        AND password = $2";

$params = array($usuario, $password);
$res = pg_query_params($conn, $sql, $params);

if ($res && pg_num_rows($res) > 0) {
    $fila = pg_fetch_assoc($res);
    echo json_encode(array(
        "status" => "ok",
        "usuario" => $fila['usuario']
    ));
} else {
    echo json_encode(array("status" => "error", "message" => "Usuario o contraseña incorrectos"));
}

pg_close($conn);
