<?php
// Autor: Marco Antonio Ochavo Fernández
// Práctica DWEC – Formulario eventos
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de asistentes</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

    <!-- Encabezado principal -->
    <header class="py-4 mb-4" style="background-color: #b8f5a2;">
        <div class="container">
            <h1 class="mb-0 text-dark">Registro de asistentes al evento</h1>
            <p class="mb-0 text-dark">Autor: Marco Antonio Ochavo Fernández</p>
        </div>
    </header>

    <div class="container bg-white p-5 rounded shadow-sm">

        <!-- FORMULARIO -->
        <form action="procesar_evento.php" method="POST" enctype="multipart/form-data">

            <!-- 1. Información personal -->
            <h4 class="mb-3">1. Información personal</h4>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Nombre completo</label>
                    <input type="text" name="nombre" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Correo electrónico</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Teléfono</label>
                    <input type="tel" name="telefono" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Fecha de nacimiento</label>
                    <input type="date" name="nacimiento" class="form-control" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Género</label><br>
                <input type="radio" name="genero" value="Masculino"> Masculino
                <input type="radio" name="genero" value="Femenino" class="ms-3"> Femenino
            </div>

            <hr>

            <!-- 2. Información del evento -->
            <h4 class="mb-3">2. Información del evento</h4>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Fecha del evento</label>
                    <input type="date" name="fecha_evento" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tipo de entrada</label>
                    <select name="entrada" class="form-select" required>
                        <option value="">-- Selecciona --</option>
                        <option value="General">General</option>
                        <option value="VIP">VIP</option>
                        <option value="Estudiante">Estudiante</option>
                    </select>
                </div>
            </div>

            <label class="form-label">Preferencias de comida</label><br>
            <input type="checkbox" name="comida[]" value="Vegetariano"> Vegetariano
            <input type="checkbox" name="comida[]" value="Vegano" class="ms-3"> Vegano
            <input type="checkbox" name="comida[]" value="Sin gluten" class="ms-3"> Sin gluten
            <input type="checkbox" name="comida[]" value="Sin preferencias" class="ms-3"> Sin preferencias

            <hr>

            <!-- 3. Información de acceso -->
            <h4 class="mb-3">3. Información de acceso</h4>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Nombre de usuario</label>
                    <input type="text" name="usuario" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Contraseña</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Confirmar contraseña</label>
                    <input type="password" name="password2" class="form-control" required>
                </div>
            </div>

            <hr>

            <!-- 4. Preferencias -->
            <h4 class="mb-3">4. Preferencias de contacto</h4>

            <div class="mb-2">
                <input type="checkbox" name="notificaciones" value="Sí"> ¿Desea recibir notificaciones?
            </div>

            <div class="mb-3">
                <input type="checkbox" name="terminos" value="Sí" required> Acepto los términos y condiciones
            </div>

            <hr>

            <!-- 5. Encuesta -->
            <h4 class="mb-3">5. Encuesta adicional</h4>

            <label class="form-label">Calificación del evento anterior</label>
            <input type="range" name="valoracion" min="1" max="10" class="form-range">

            <div class="mb-4">
                <label class="form-label">Comentarios</label>
                <textarea name="comentarios" class="form-control" rows="3"></textarea>
            </div>

            <hr>

            <!-- 6. Archivo -->
            <h4 class="mb-3">6. Adjuntar archivo</h4>

            <div class="mb-3">
                <label class="form-label">Adjuntar archivo (cartel, programa...)</label>
                <input type="file" name="archivo" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">Enviar registro</button>

        </form>

    </div>

</body>
</html>
