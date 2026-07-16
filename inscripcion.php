<?php 
require_once 'database.php'; 
$becas = $pdo->query("SELECT id_tipo, nombre, monto_mensual FROM tipos_beca WHERE activo = 1")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="estilos.css">
    <title>Inscripción Beca 2026</title>
</head>
<body>
<div class="contenedor-formulario">
    <header>
        <h1>Beca Joven Lourdes 2026</h1>
        <p>Completa tus datos para inscribirte.</p>
    </header>
    
    <form action="procesar_inscripcion.php" method="POST">
        <fieldset>
            <legend>DATOS PERSONALES</legend>
            <label>DUI *</label>
            <input type="text" name="dui" pattern="\d{8}-\d" required placeholder="00000000-0">
            <small>Formato: 00000000-0</small>
            
            <div class="fila">
                <div class="columna"><label>Nombres *</label><input type="text" name="nombres" required></div>
                <div class="columna"><label>Apellidos *</label><input type="text" name="apellidos" required></div>
            </div>
            
            <div class="fila">
                <div class="columna">
                    <label>Fecha de nacimiento *</label>
                    <input type="date" name="fecha_nacimiento" required 
                           min="<?php echo date('Y-m-d', strtotime('-30 years')); ?>" 
                           max="<?php echo date('Y-m-d', strtotime('-15 years')); ?>">
                </div>
                <div class="columna">
                    <label>Sexo *</label>
                    <div class="radio-group">
                        <input type="radio" name="sexo" value="F" required> Femenino 
                        <input type="radio" name="sexo" value="M"> Masculino
                    </div>
                </div>
            </div>
        </fieldset>

        <fieldset>
            <legend>CONTACTO</legend>
            <label>Teléfono *</label>
            <input type="tel" name="telefono" pattern="[67]\d{3}-\d{4}" required placeholder="0000-0000">
            <label>Correo electrónico</label>
            <input type="email" name="correo" placeholder="aspirante@correo.com">
        </fieldset>

        <fieldset>
            <legend>DATOS ACADÉMICOS Y ECONÓMICOS</legend>
            <label>Institución *</label>
            <input type="text" name="institucion_estudio" required>
            
            <div class="fila">
                <div class="columna">
                    <label>Promedio *</label>
                    <input type="number" name="promedio" step="0.01" min="6" max="10" required placeholder="8.50">
                    <small>Rango: 6.00 — 10.00</small>
                </div>
                <div class="columna">
                    <label>Ingreso familiar *</label>
                    <input type="number" name="ingreso_familiar" step="0.01" min="0" required placeholder="300.00">
                    <small>USD mensuales</small>
                </div>
            </div>

            <label>Tipo de beca *</label>
            <select name="id_tipo" required>
                <option value="">-- Seleccione una opción --</option>
                <?php foreach ($becas as $beca): ?>
                    <option value="<?= $beca['id_tipo'] ?>">
                        <?= htmlspecialchars($beca['nombre']) ?> — $<?= number_format($beca['monto_mensual'], 2) ?>/mes
                    </option>
                <?php endforeach; ?>
            </select>
        </fieldset>

        <div class="botones">
            <button type="reset">Limpiar</button>
            <button type="submit">⚡ Enviar inscripción</button>
        </div>
    </form>
</div>
</body>
</html>