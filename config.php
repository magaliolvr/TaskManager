<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// aqui você pode colocar configurações globais,
// conexões com banco, constantes, etc.
require_once "helpers.php";
require_once "lib/Medoo.php";
?>