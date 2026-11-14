<?php
require_once 'includes/header.php';
?>

<h2>Contacto</h2>

<section>
    <p>Dejanos tu comentario o consulta sobre la película:</p>
    
    <!-- Formulario enviado por POST a confirmacion.php -->
    <form action="confirmacion.php" method="POST">
        <fieldset>
            <legend><span>Formulario de Consulta</span></legend>
            
            <p>
                <label for="nombre">Nombre *</label>
                <input type="text" id="nombre" name="nombre" required placeholder="Ej: Wade" autocomplete="off">
            </p>

            <p>
                <label for="apellido">Apellido *</label>
                <input type="text" id="apellido" name="apellido" required placeholder="Ej: Wilson" autocomplete="off">
            </p>

            <p>
                <label for="email">Correo Electrónico *</label>
                <input type="email" id="email" name="email" required placeholder="wade@mercenario.com" autocomplete="off">
            </p>

            <p>
                <label for="motivo">Motivo de Contacto *</label>
                <select id="motivo" name="motivo" required>
                    <option value="" selected disabled>Seleccioná una opción...</option>
                    <option value="fan_club">Club de Fans / Comunidad</option>
                    <option value="merchandising">Consultas de Merchandising y Cómics</option>
                    <option value="prensa">Prensa / Entrevistas</option>
                    <option value="critica">Crítica y opinión del film</option>
                </select>
            </p>

            <p>
                <label for="mensaje">Mensaje o Consulta *</label>
                <textarea id="mensaje" name="mensaje" rows="4" required placeholder="Escribí acá tu comentario sobre la película..."></textarea>
            </p>

            <p>
                <button type="submit">Enviar Mensaje</button>
            </p>
        </fieldset>
    </form>
</section>

<section>
    <h3>Redes Sociales Oficiales</h3>
    <ul style="margin-left: 20px;">
        <li><a href="https://www.instagram.com/deadpoolmovie/" target="_blank">Instagram Oficial</a></li>
        <li><a href="https://twitter.com/deadpoolmovie" target="_blank">Twitter Oficial</a></li>
    </ul>
</section>

<?php
require_once 'includes/footer.php';
?>