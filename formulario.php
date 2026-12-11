
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de inscripción</title>

    <!-- Estilos CSS del formulario -->
    <style>

        /* Estilos generales */
        body {
            font-family: Arial, sans-serif;
            background-color: #e8eef5;
            margin: 0;
            padding: 30px;
        }

        /* Contenedor principal */
        #contenedor {
            background-color: white;
            width: 400px;
            max-width: 90%;
            margin: auto;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px gray;
        }

        /* Título */
        h1 {
            text-align: center;
            color: #23476a;
        }

        /* Texto */
        p {
            text-align: center;
            color: #555;
        }

        /* Agrupamos los campos */
        .grupo-campo {
            margin-bottom: 15px;
        }

        /* Estilo de las etiquetas */
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        /* Estilo de los campos */
        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #aaa;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 15px;
        }

        /* Cuando seleccionamos un campo */
        input:focus, select:focus, textarea:focus {
            outline: 2px solid #2878c8;
            border-color: #2878c8;
        }

        /* Estilo del botón */
        .boton {
            width: 100%;
            padding: 12px;
            background-color: #23476a;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        /* Efecto al pasar el ratón */
        .boton:hover {
            background-color: #367db8;
        }

        /* Foco del botón */
        .boton:focus-visible {
            outline: 3px solid orange;
            outline-offset: 3px;
        }

    </style>
</head>

<body>

    <!-- Contenedor del formulario -->
    <div id="contenedor">

        <h1>Inscripción al evento</h1>
        <p>Rellena el siguiente formulario para inscribirte.</p>

        <!-- Formulario que envía los datos mediante POST -->
        <form action="#" method="POST">

            <!-- Campo del nombre -->
            <div class="grupo-campo">
                <label for="nombre">Nombre completo:</label>
                <input type="text" id="nombre" name="nombre" required>
            </div>

            <!-- Campo del correo -->
            <div class="grupo-campo">
                <label for="correo">Correo electrónico:</label>
                <input type="email" id="correo" name="correo" required>
            </div>

            <!-- Campo de la edad -->
            <div class="grupo-campo">
                <label for="edad">Edad:</label>
                <input type="number" id="edad" name="edad" min="1" max="120" required>
            </div>

            <!-- Selector del tipo de entrada -->
            <div class="grupo-campo">
                <label for="entrada">Tipo de entrada:</label>
                <select id="entrada" name="entrada" required>
                    <option value="">Selecciona una entrada</option>
                    <option value="normal">Normal</option>
                    <option value="vip">VIP</option>
                    <option value="estudiante">Estudiante</option>
                </select>
            </div>

            <!-- Campo para escribir comentarios -->
            <div class="grupo-campo">
                <label for="comentario">Comentarios:</label>
                <textarea id="comentario" name="comentario" rows="4"></textarea>
            </div>

            <!-- Botón para enviar -->
            <button type="submit" class="boton">Enviar formulario</button>

        </form>

    </div>

</body>
</html>
