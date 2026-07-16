<?php
require_once 'database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fechaNacimiento = new DateTime($_POST['fecha_nacimiento']);
    $hoy = new DateTime();
    $edad = $hoy->diff($fechaNacimiento)->y;

    if ($edad < 15 || $edad > 30) {
        die("<h2>Error de registro</h2><p>La edad debe estar entre 15 y 30 años. (Tu edad calculada: $edad años).</p><a href='inscripcion.php'>Volver</a>");
    }

    try {
        $sql = "INSERT INTO aspirantes (dui, nombres, apellidos, fecha_nacimiento, sexo, telefono, correo, institucion_estudio, promedio, ingreso_familiar, id_tipo) 
                VALUES (:dui, :nombres, :apellidos, :fecha_nacimiento, :sexo, :telefono, :correo, :institucion_estudio, :promedio, :ingreso_familiar, :id_tipo)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'dui' => $_POST['dui'],
            'nombres' => $_POST['nombres'],
            'apellidos' => $_POST['apellidos'],
            'fecha_nacimiento' => $_POST['fecha_nacimiento'],
            'sexo' => $_POST['sexo'],
            'telefono' => $_POST['telefono'],
            'correo' => $_POST['correo'],
            'institucion_estudio' => $_POST['institucion_estudio'],
            'promedio' => $_POST['promedio'],
            'ingreso_familiar' => $_POST['ingreso_familiar'],
            'id_tipo' => $_POST['id_tipo']
        ]);

        $nuevoId = $pdo->lastInsertId();
        header("Location: gracias.php?id=" . $nuevoId);
        exit;

    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            die("<h2>Error:</h2><p>Ya existe una inscripción con este DUI.</p><a href='inscripcion.php'>Volver</a>");
        }
        die("Error: " . $e->getMessage());
    }
} else {
    header("Location: inscripcion.php");
}
?>