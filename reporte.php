<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "escuela";
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Error: " . $conn->connect_error);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sql = "INSERT INTO reportes 
    (alumno_nombre, alumno_apellido, grado, grupo, especialidad, maestro_nombre, maestro_apellido, factor, observacion, estrategia)
    VALUES (
        '{$_POST['alumno_nombre']}',
        '{$_POST['alumno_apellido']}',
        '{$_POST['grado']}',
        '{$_POST['grupo']}',
        '{$_POST['especialidad']}',
        '{$_POST['maestro_nombre']}',
        '{$_POST['maestro_apellido']}',
        '{$_POST['factor']}',
        '{$_POST['observacion']}',
        '{$_POST['estrategia']}'
    )";
    $conn->query($sql);
    header("Location: ver_reportes.php");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Nuevo Reporte | Sistema Escolar</title>
<style>
body {font-family: 'Poppins', sans-serif; background:#eef2f5; margin:0;}
nav {background:#003366; color:white; display:flex; justify-content:space-between; align-items:center; padding:15px 40px;}
nav a {color:white; text-decoration:none; margin-left:15px;}
.container {width:90%; max-width:900px; margin:40px auto; background:white; padding:25px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.1);}
h2 {text-align:center; color:#003366;}
form {display:grid; grid-template-columns:repeat(2,1fr); gap:15px;}
input,select,textarea {padding:10px; border:1px solid #ccc; border-radius:6px;}
textarea {grid-column:span 2;}
button {grid-column:span 2; padding:12px; background:#003366; color:white; border:none; border-radius:6px; cursor:pointer;}
button:hover {background:#0056b3;}
</style>
</head>
<body>

<nav>
    <h1>Nuevo Reporte</h1>
    <div>
        <a href="index.php">Inicio</a>
        <a href="ver_reportes.php">Ver Reportes</a>
    </div>
</nav>

<div class="container">
    <h2>Registrar Reporte Escolar</h2>
    <form method="POST" action="">
        <input type="text" name="alumno_nombre" placeholder="Nombre del Alumno" required>
        <input type="text" name="alumno_apellido" placeholder="Apellidos del Alumno" required>
        <input type="text" name="grado" placeholder="Grado" required>
        <input type="text" name="grupo" placeholder="Grupo" required>
        <input type="text" name="especialidad" placeholder="Especialidad" required>
        <input type="text" name="maestro_nombre" placeholder="Nombre del Maestro" required>
        <input type="text" name="maestro_apellido" placeholder="Apellidos del Maestro" required>

        <select name="factor" required>
            <option value="">Seleccione factor de riesgo...</option>
            <option>No entrega actividades o tareas</option>
            <option>No asiste a clases</option>
            <option>Problemas de conducta o indisciplina</option>
            <option>Problemas socioeconómicos</option>
            <option>Problemas de salud</option>
            <option>Problemas de aprendizaje</option>
        </select>

        <select name="estrategia" required>
            <option value="">Seleccione estrategia de intervención...</option>
            <option>Asesoría académica y evaluación reguladora</option>
            <option>Recuperación de créditos parciales o finales</option>
            <option>Actividad pedagógica pertinente</option>
        </select>

        <textarea name="observacion" placeholder="Observaciones del maestro..." rows="3"></textarea>
        <button type="submit">Guardar Reporte</button>
    </form>
</div>

</body>
</html>
