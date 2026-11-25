</main>
<footer>SISVO &bull; Panel de administración &bull; Todas las acciones quedan registradas en la bitácora</footer>
<script src="/SISVOX/js/theme.js"></script>
<?php
    $widgetPath = __DIR__ . '/../COMPONENTS/chatbot_widget.php';
    if (file_exists($widgetPath)) {
        include $widgetPath;
    }
?>
</body>
</html>
