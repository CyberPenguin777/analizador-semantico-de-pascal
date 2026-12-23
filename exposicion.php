<?php
/**
 * EXPOSICION.PHP - Visor de la Presentación
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <title>Presentación - Analizador Pascal</title>
    <?php include 'includes/head.php'; ?>
    <style>
        .presentation-container {
            display: grid;
            grid-template-rows: minmax(0, 1fr) auto;
            height: 85dvh;
            background: var(--surface);
            border: 1px solid var(--line);
            margin-bottom: 24px;
        }
        .presentation-container:fullscreen { height: 100dvh; }
        .presentation-frame { width: 100%; height: 100%; border: none; }
        .btn-fullscreen { justify-self: end; margin: 0 12px 10px; }
    </style>
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <div class="presentation-container" id="pres-container">
         <iframe title="Análisis semántico en Pascal" src="assets/presentation/presentacion.html" class="presentation-frame"></iframe>
         
         <button class="btn-fullscreen" onclick="toggleFullScreen()">
            <span id="fs-text">Pantalla completa</span>
         </button>
    </div>

    <?php include 'includes/footer.php'; ?>


<script>
// --- CONTROL DE PANTALLA COMPLETA ---
function toggleFullScreen() {
    var container = document.getElementById("pres-container");
    var btnText = document.getElementById("fs-text");

    if (!document.fullscreenElement && !document.mozFullScreenElement && !document.webkitFullscreenElement && !document.msFullscreenElement) {
        // Ejecutar entrada a Fullscreen en el div contenedor
        if (container.requestFullscreen) {
            container.requestFullscreen();
        } else if (container.msRequestFullscreen) {
            container.msRequestFullscreen();
        } else if (container.mozRequestFullScreen) {
            container.mozRequestFullScreen();
        } else if (container.webkitRequestFullscreen) {
            container.webkitRequestFullscreen();
        }
        btnText.innerText = "Salir del modo pantalla completa";
    } else {
        // Ejecutar salida de Fullscreen local
        if (document.exitFullscreen) {
            document.exitFullscreen();
        } else if (document.msExitFullscreen) {
            document.msExitFullscreen();
        } else if (document.mozCancelFullScreen) {
            document.mozCancelFullScreen();
        } else if (document.webkitExitFullscreen) {
            document.webkitExitFullscreen();
        }
        btnText.innerText = "Pantalla completa";
    }
}

// Escuchamos el evento nativo por si el usuario presiona la tecla ESC
const events = ['fullscreenchange', 'webkitfullscreenchange', 'mozfullscreenchange', 'MSFullscreenChange'];
events.forEach(event => document.addEventListener(event, function() {
    var btnText = document.getElementById("fs-text");
    if (!document.fullscreenElement && !document.webkitIsFullScreen && !document.mozFullScreen && !document.msFullscreenElement) {
        btnText.innerText = "Pantalla completa";
    }
}));
</script>

</body>
</html>
