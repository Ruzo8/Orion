<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "escuela";
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Error: " . $conn->connect_error);
$result = $conn->query("SELECT * FROM reportes ORDER BY fecha DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reportes Registrados</title>
<style>
body {font-family:'Poppins',sans-serif;background:#eef2f5;margin:0;}
nav {background:#003366;color:white;display:flex;justify-content:space-between;align-items:center;padding:15px 40px;}
nav a {color:white;text-decoration:none;margin-left:15px;}
.container {width:95%;max-width:1100px;margin:30px auto;background:white;padding:25px;border-radius:10px;box-shadow:0 5px 15px rgba(0,0,0,0.1);}
h2 {text-align:center;color:#003366;}
table {width:100%;border-collapse:collapse;margin-top:20px;}
th,td {border:1px solid #ddd;padding:10px;text-align:center;}
th {background:#003366;color:white;}
tr:nth-child(even){background:#f2f2f2;}
</style>
</head>
<body>
<nav>
    <h1>Reportes Registrados</h1>
    <div>
        <a href="index.php">Inicio</a>
        <a href="reporte.php">Nuevo Reporte</a>
    </div>
</nav>

<div class="container">
    <h2>Listado de Reportes Escolares</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Alumno</th>
            <th>Grado</th>
            <th>Grupo</th>
            <th>Especialidad</th>
            <th>Maestro</th>
            <th>Factor</th>
            <th>Estrategia</th>
            <th>Observación</th>
            <th>Fecha</th>
        </tr>
        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['alumno_nombre']." ".$row['alumno_apellido']) ?></td>
            <td><?= htmlspecialchars($row['grado']) ?></td>
            <td><?= htmlspecialchars($row['grupo']) ?></td>
            <td><?= htmlspecialchars($row['especialidad']) ?></td>
            <td><?= htmlspecialchars($row['maestro_nombre']." ".$row['maestro_apellido']) ?></td>
            <td><?= htmlspecialchars($row['factor']) ?></td>
            <td><?= htmlspecialchars($row['estrategia']) ?></td>
            <td><?= htmlspecialchars($row['observacion']) ?></td>
            <td><?= $row['fecha'] ?></td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
<?php $conn->close(); ?>
