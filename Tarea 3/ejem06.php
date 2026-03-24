<?php
session_start();

$usuarios = [
    "admin" => "1234",
    "user" => "abcd"
];

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST["usuario"];
    $pass = $_POST["password"];

    if (isset($usuarios[$user]) && $usuarios[$user] == $pass) {
        $_SESSION["usuario"] = $user;
        $mensaje = "Bienvenido " . $user;
    } else {
        $mensaje = "Datos incorrectos";
    }
}
?>

<form method="post">
    Usuario: <input type="text" name="usuario"><br><br>
    Contraseña: <input type="password" name="password"><br><br>
    <button type="submit">Login</button>
</form>

<p><?php echo $mensaje; ?></p>