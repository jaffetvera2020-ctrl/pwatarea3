<?php
$imagenes = glob("*.*");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<style>
img {
    width: 200px;
    margin: 10px;
    border-radius: 10px;
}
</style>
</head>

<body>

<h1>Galería</h1>

<?php foreach ($imagenes as $img): ?>
    <img src="<?php echo $img; ?>">
<?php endforeach; ?>

</body>
</html>