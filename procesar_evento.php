<?php
// Autor: Marco Antonio Ochavo Fernández
// Página de recibo del formulario de RegistroEventos

// Compruebo que el formulario se ha enviado por POST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    // Si alguien entra directo a esta página, lo mando al formulario
    header("Location: index.php");
    exit;
}

// Cojo todos los datos que vienen del formulario
$nombre       = $_POST["nombre"] ?? "";
$email        = $_POST["email"] ?? "";
$telefono     = $_POST["telefono"] ?? "";
$nacimiento   = $_POST["nacimiento"] ?? "";
$genero       = $_POST["genero"] ?? "";

$fechaEvento  = $_POST["fecha_evento"] ?? "";
$entrada      = $_POST["entrada"] ?? "";
$comida       = $_POST["comida"] ?? [];

$usuario      = $_POST["usuario"] ?? "";
$password     = $_POST["password"] ?? "";
$password2    = $_POST["password2"] ?? "";

$notificaciones = isset($_POST["notificaciones"]) ? "Sí" : "No";
$terminos       = isset($_POST["terminos"]) ? "Aceptados" : "No aceptados";

$valoracion   = $_POST["valoracion"] ?? "";
$comentarios  = $_POST["comentarios"] ?? "";

// Mensajes de error básicos
$errores = [];

// Compruebo contraseñas
if ($password !== $password2) {
    $errores[] = "Las contraseñas no coinciden.";
}

// Compruebo que ha aceptado los términos (por si acaso)
if (!isset($_POST["terminos"])) {
    $errores[] = "Debes aceptar los términos y condiciones.";
}

// Preparar texto de preferencias de comida
if (!empty($comida)) {
    // Uno el array en una cadena separada por comas
    $textoComida = implode(", ", $comida);
} else {
    $textoComida = "Sin preferencias indicadas";
}

// Gestión sencilla del archivo subido
$nombreArchivoSubido = "No se ha subido ningún archivo";

if (isset($_FILES["archivo"]) && $_FILES["archivo"]["error"] === UPLOAD_ERR_OK) {
    // Nombre original del archivo
    $nombreOriginal = $_FILES["archivo"]["name"];

    // Carpeta donde se guardarán los archivos (dentro del proyecto)
    $carpetaSubidas = __DIR__ . "/uploads";

    // Si la carpeta no existe, la creo
    if (!is_dir($carpetaSubidas)) {
        mkdir($carpetaSubidas, 0777, true);
    }

    // Ruta final del archivo
    $rutaDestino = $carpetaSubidas . "/" . basename($nombreOriginal);

    // Muevo el archivo temporal a la carpeta "uploads"
    if (move_uploaded_file($_FILES["archivo"]["tmp_name"], $rutaDestino)) {
        $nombreArchivoSubido = $nombreOriginal;
    } else {
        $nombreArchivoSubido = "Hubo un problema al guardar el archivo.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resumen del registro</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

    <!-- Encabezado con el mismo verde pistacho -->
    <header class="py-4 mb-4" style="background-color: #b8f5a2;">
        <div class="container">
            <h1 class="mb-0 text-dark">Registro de asistentes al evento</h1>
            <p class="mb-0 text-dark">Resumen de datos enviados</p>
        </div>
    </header>

    <div class="container bg-white p-5 rounded shadow-sm mb-5">

        <?php if (!empty($errores)): ?>
            <!-- Si hay errores los muestro arriba -->
            <div class="alert alert-danger">
                <h5 class="alert-heading">Se han encontrado algunos problemas:</h5>
                <ul class="mb-0">
                    <?php foreach ($errores as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php else: ?>
            <div class="alert alert-success">
                Formulario enviado correctamente. Este es el resumen de tu registro.
            </div>
        <?php endif; ?>

        <!-- Datos personales -->
        <h4 class="mb-3">1. Información personal</h4>
        <ul>
            <li><strong>Nombre:</strong> <?php echo htmlspecialchars($nombre); ?></li>
            <li><strong>Correo electrónico:</strong> <?php echo htmlspecialchars($email); ?></li>
            <li><strong>Teléfono:</strong> <?php echo htmlspecialchars($telefono); ?></li>
            <li><strong>Fecha de nacimiento:</strong> <?php echo htmlspecialchars($nacimiento); ?></li>
            <li><strong>Género:</strong> <?php echo htmlspecialchars($genero); ?></li>
        </ul>

        <hr>

        <!-- Datos del evento -->
        <h4 class="mb-3">2. Información del evento</h4>
        <ul>
            <li><strong>Fecha del evento:</strong> <?php echo htmlspecialchars($fechaEvento); ?></li>
            <li><strong>Tipo de entrada:</strong> <?php echo htmlspecialchars($entrada); ?></li>
            <li><strong>Preferencias de comida:</strong> <?php echo htmlspecialchars($textoComida); ?></li>
        </ul>

        <hr>

        <!-- Acceso -->
        <h4 class="mb-3">3. Información de acceso</h4>
        <ul>
            <li><strong>Usuario elegido:</strong> <?php echo htmlspecialchars($usuario); ?></li>
            <!-- Por seguridad, la contraseña no la muestro tal cual -->
            <li><strong>Contraseña:</strong> (guardada, no se muestra por pantalla)</li>
        </ul>

        <hr>

        <!-- Preferencias y encuesta -->
        <h4 class="mb-3">4. Preferencias y encuesta</h4>
        <ul>
            <li><strong>Notificaciones por correo:</strong> <?php echo htmlspecialchars($notificaciones); ?></li>
            <li><strong>Términos y condiciones:</strong> <?php echo htmlspecialchars($terminos); ?></li>
            <li><strong>Valoración de eventos anteriores:</strong> <?php echo htmlspecialchars($valoracion); ?> / 10</li>
            <li><strong>Comentarios adicionales:</strong> <?php echo nl2br(htmlspecialchars($comentarios)); ?></li>
        </ul>

        <hr>

        <!-- Archivo -->
        <h4 class="mb-3">5. Archivo adjunto</h4>
        <p><strong>Nombre del archivo:</strong> <?php echo htmlspecialchars($nombreArchivoSubido); ?></p>

        <!-- Botón para volver al formulario -->
        <a href="index.php" class="btn btn-secondary mt-3">Volver al formulario</a>
    </div>

</body>
</html>
