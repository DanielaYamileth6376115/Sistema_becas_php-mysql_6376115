<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inscripción Exitosa</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background: #f4f4f9; }
        .card { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); text-align: center; }
        h1 { color: #4f46e5; }
        .btn { display: inline-block; margin-top: 20px; padding: 12px 24px; background: #4f46e5; color: white; text-decoration: none; border-radius: 6px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>¡Registro Exitoso!</h1>
        <p>Tu solicitud ha sido procesada correctamente.</p>
        <p>Tu número de control es: <strong>#<?php echo htmlspecialchars($_GET['id'] ?? '---'); ?></strong></p>
        <a href="inscripcion.php" class="btn">Volver al formulario</a>
    </div>
</body>
</html>