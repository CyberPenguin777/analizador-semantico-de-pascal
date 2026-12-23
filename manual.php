<?php
/**
 * MANUAL.PHP - Visor del Manual de Usuario
 * Muestra el contenido de docs/manual_usuario.html embebido en la interfaz.
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <title>Manual de usuario - Analizador Pascal</title>
    <?php include 'includes/head.php'; ?>
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <section class="panel">
        <button type="button" class="print-hide" onclick="window.print()">Imprimir o guardar como PDF</button>
            <?php 
            // Cargar contenido del body del HTML generado anteriormente
            $content = file_get_contents(__DIR__ . '/docs/manual_usuario.html');
            
            // Extraer solo lo que está dentro de <body>...</body> para inyectarlo aquí
            if (preg_match('/<body>(.*?)<\/body>/s', $content, $matches)) {
                echo $matches[1];
            } else {
                echo "<p>Error cargando el manual. Verifique que exista docs/manual_usuario.html</p>";
            }
            ?>
    </section>

    <?php include 'includes/footer.php'; ?>

</body>
</html>
