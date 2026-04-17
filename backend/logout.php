<?php
// Iniciamos la sesión para poder destruirla
session_start();
session_unset();    // Limpiamos las variables
session_destroy();  // Destruimos la sesión por completo

// Redirigimos al usuario a la pantalla de login (que pasa por el index principal)
header("Location: ../index.php");
exit();
?>