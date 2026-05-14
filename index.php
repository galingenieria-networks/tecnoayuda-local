<!DOCTYPE html> 
<!-- Indica que el documento usa HTML5 -->

<html lang="es">
<!-- Raíz del documento HTML, con idioma español -->

<head>
    <!-- Cabecera del documento (metadatos, título, CSS, etc.) -->

    <meta charset="UTF-8">
    <!-- Define la codificación de caracteres como UTF-8, necesario para acentos y eñes -->

    <title>Solicitud de servicio - Tecno Ayuda Local</title>
    <!-- Título que se muestra en la pestaña del navegador -->

    <link rel="stylesheet" href="style.css">
    <!-- Enlace al archivo de estilos externos (CSS) que dará la apariencia al formulario -->
</head>

<body>
    <!-- Cuerpo del documento, todo lo visible para el usuario -->

    <div class="form-container">
        <!-- Contenedor principal del formulario, se usa para centrarlo y darle estilo de tarjeta -->

        <h2>Solicitud de servicio técnico</h2>
        <!-- Título principal de la página -->

        <p>Diligencia el formulario y Tecno Ayuda Local te contactará para confirmar tu solicitud.</p>
        <!-- Breve descripción o instrucción para el usuario -->

        <form action="registrar.php" method="POST">
            <!-- Inicio del formulario.
                 action="registrar.php" indica que los datos se enviarán a ese archivo PHP.
                 method="POST" indica que enviará los datos usando el método POST. -->

            <!-- Datos personales -->
            <fieldset>
                <!-- Agrupa campos relacionados (datos personales) con un borde -->

                <legend>Datos personales</legend>
                <!-- Título del grupo de campos -->

                <label for="nombre_completo">Nombre completo:</label>
                <!-- Etiqueta asociada al campo de nombre, mejora accesibilidad -->
                <input type="text" id="nombre_completo" name="nombre_completo" required>
                <!-- Campo de texto para el nombre completo.
                     id="nombre_completo" lo vincula con el label.
                     name="nombre_completo" será la clave que PHP recibirá en $_POST.
                     required obliga al usuario a llenarlo. -->

                <label for="correo">Correo electrónico:</label>
                <!-- Etiqueta del campo de correo -->
                <input type="email" id="correo" name="correo" required>
                <!-- Campo para correo electrónico, valida formato básico de email en el navegador -->

                <label for="telefono">Teléfono:</label>
                <!-- Etiqueta del campo de teléfono -->
                <input type="tel" id="telefono" name="telefono" required>
                <!-- Campo para teléfono, se usará para contactar al usuario -->
            </fieldset>

            <!-- Detalles del servicio -->
            <fieldset>
                <!-- Segundo grupo de campos, ahora para los detalles del servicio -->

                <legend>Detalles del servicio</legend>
                <!-- Título del grupo -->

                <label for="tipo_servicio">Tipo de servicio:</label>
                <!-- Etiqueta del campo "tipo de servicio" -->
                <select id="tipo_servicio" name="tipo_servicio" required>
                    <!-- Lista desplegable para que el usuario elija un servicio.
                         name="tipo_servicio" se guardará en la BD. -->
                    <option value="">Selecciona una opción</option>
                    <!-- Opción vacía inicial (obliga a elegir una válida) -->

                    <option value="Mantenimiento PC/celular">Mantenimiento PC/celular</option>
                    <!-- Opción de mantenimiento -->

                    <option value="Soporte remoto">Soporte remoto</option>
                    <!-- Opción de soporte remoto -->

                    <option value="Capacitación básica">Capacitación básica</option>
                    <!-- Opción de capacitaciones -->

                    <option value="PC a medida">PC a medida</option>
                    <!-- Opción de computadores a medida -->
                </select>

                <p>Preferencia de contacto:</p>
                <!-- Texto explicativo para las opciones de contacto -->

                <div class="radio-group">
                    <!-- Contenedor para agrupar los radios y poder alinearlos con CSS -->

                    <label>
                        <!-- Cada label envuelve un radio + texto -->
                        <input type="radio" name="preferencia_contacto" value="WhatsApp" checked>
                        <!-- Radio button para seleccionar WhatsApp como método de contacto.
                             name="preferencia_contacto" hace que todos los radios formen un mismo grupo.
                             value="WhatsApp" será lo que se enviará a PHP si se elige.
                             checked indica que viene seleccionado por defecto. -->
                        WhatsApp
                    </label>

                    <label>
                        <input type="radio" name="preferencia_contacto" value="Llamada">
                        <!-- Opción de llamada telefónica -->
                        Llamada
                    </label>

                    <label>
                        <input type="radio" name="preferencia_contacto" value="Correo">
                        <!-- Opción de contacto por correo electrónico -->
                        Correo
                    </label>
                </div>

                <label for="descripcion">Descripción del problema o necesidad:</label>
                <!-- Etiqueta de la caja de texto grande -->
                <textarea id="descripcion" name="descripcion" rows="5" cols="40" required></textarea>
                <!-- Área de texto para que el usuario explique su problema.
                     rows y cols definen el tamaño visible.
                     required obliga a escribir algo. -->
            </fieldset>

            <!-- Envío -->
            <button type="submit">Enviar solicitud</button>
            <!-- Botón que envía el formulario a registrar.php -->

            <p><small>Tecno Ayuda Local se pondrá en contacto contigo en las próximas horas.</small></p>
            <!-- Mensaje informativo que da tranquilidad al usuario sobre el siguiente paso -->

        </form>
        <!-- Fin del formulario -->
    </div>
    <!-- Fin del contenedor principal -->

</body>
</html>
<!-- Fin del documento HTML -->