<?php
session_start();
session_destroy(); // fermer une session
header('Location: logincinecards.php'); // rediriger vers la page de connection
exit;
?>