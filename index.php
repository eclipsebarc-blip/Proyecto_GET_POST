<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Proyecto GET y POST</title>

<style>

body{
font-family:Arial;
margin:30px;
background:#f4f4f4;
}

h1{
color:#003366;
}

.menu a{
padding:10px;
background:#003366;
color:white;
text-decoration:none;
margin-right:10px;
border-radius:5px;
}

.caja{
background:white;
padding:15px;
margin-top:20px;
border-radius:10px;
}

input{
width:300px;
padding:8px;
margin-top:5px;
margin-bottom:10px;
}

button{
padding:10px;
background:green;
color:white;
border:none;
}

</style>

</head>
<body>

<h1>Institución Educativa</h1>

<div class="caja">

<h2>Navegación con GET</h2>

<div class="menu">

<a href="index.php?seccion=Inicio">Inicio</a>

<a href="index.php?seccion=Unidades">Unidades</a>

<a href="index.php?seccion=Contacto">Contacto</a>

</div>

<br>

<?php

if(isset($_GET['seccion']))
{
echo "<h3>Sección seleccionada: ".$_GET['seccion']."</h3>";
}

?>

</div>

<div class="caja">

<h2>Formulario de Contacto (POST)</h2>

<form method="POST">

<label>Nombre:</label>
<br>

<input type="text" name="nombre" required>

<br>

<label>Correo Electrónico:</label>
<br>

<input type="email" name="correo" required>

<br>

<button type="submit">
Enviar
</button>

</form>

<?php

if($_SERVER["REQUEST_METHOD"]=="POST")
{

$nombre=$_POST['nombre'];
$correo=$_POST['correo'];

echo "<h3>Datos recibidos:</h3>";

echo "<p><b>Nombre:</b> $nombre</p>";

echo "<p><b>Correo:</b> $correo</p>";

}

?>

</div>

</body>
</html>