<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <div class="contenedor">
        <h3>Formulario</h3>
        <form method="post" class="formulario">
            <input type="text" name="nombre" placeholder="Nombre">
            <input type="text" name="telefono" placeholder="Telefono">
            <input type="text" name="correo" placeholder="Email">
            <input type="submit" name="enviar">

        </form>
    </div>


    <?php
    if ($_POST) {
        $nombre = $_POST['nombre'];
        $telefono = $_POST['telefono'];
        $correo = $_POST['correo'];
        $todo = "$nombre ;$telefono; $correo \n";
        $archivo = "datos2.csv";
        $fichero = fopen($archivo, "a");
        fwrite($fichero, $todo);
    }
    ?>

</body>

</html>