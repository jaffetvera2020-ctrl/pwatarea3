<?php
session_start();

if (!isset($_SESSION['numero'])) {
    $_SESSION['numero'] = rand(1, 10);
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $intento = $_POST["numero"];

    if ($intento == $_SESSION['numero']) {
        $mensaje = "¡Correcto!";
        session_destroy();
    } else {
        $mensaje = "Incorrecto, intenta otra vez";
    }
}
?>

<form method="post">
    Adivina el número (1-10):
    <input type="number" name="numero">
    <button type="submit">Intentar</button>
</form>

<p><?php echo $mensaje; ?></p>