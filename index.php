<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inicio | Sistema de Reportes Escolares</title>
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #eef2f5;
    margin: 0;
    padding: 0;
}
nav {
    background: #003366;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 40px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
}
nav h1 {
    font-size: 22px;
    letter-spacing: 1px;
}
nav ul {
    list-style: none;
    display: flex;
    gap: 20px;
}
nav ul li a {
    color: white;
    text-decoration: none;
    padding: 8px 15px;
    border-radius: 8px;
    transition: 0.3s;
}
nav ul li a:hover {
    background: #0056b3;
}
.main {
    text-align: center;
    margin-top: 100px;
}
.main h2 {
    color: #003366;
    font-size: 28px;
}
.main p {
    font-size: 18px;
    color: #333;
}
.btn {
    background: #003366;
    color: white;
    padding: 12px 20px;
    text-decoration: none;
    border-radius: 6px;
    margin: 10px;
    display: inline-block;
    transition: 0.3s;
}
.btn:hover {
    background: #0056b3;
}
</style>
</head>

<body>
<nav>
    <h1>INSTITUTO TECNOLÓGICO ESCOLAR</h1>
    <ul>
        <li><a href="index.php">Inicio</a></li>
        <li><a href="reporte.php">Nuevo Reporte</a></li>
        <li><a href="ver_reportes.php">Ver Reportes</a></li>
    </ul>
</nav>

<div class="main">
    <h2>Bienvenido al Sistema de Reportes Escolares</h2>
    <p>Seleccione una opción para continuar:</p>
    <a class="btn" href="reporte.php">📝 Crear Reporte</a>
    <a class="btn" href="ver_reportes.php">📊 Ver Reportes</a>
</div>

</body>
</html>
