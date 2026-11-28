<?php
require_once __DIR__ . '/../Configuracion/sesion.php';

$_SESSION = [];

if(ini_get("session.use_cookies")) {
    $parametros = session_get_cookie_params();

    setcookie(
        session_name(),
        "",
        [
            "expires" => time() - 3600,
            "path" => $parametros["path"],
            "domain" => $parametros["domain"],
            "secure" => $parametros["secure"],
            "httponly" => $parametros["httponly"],
            "samesite" => $parametros["samesite"]
        ]
    );
}




session_destroy();

header("Location: ./login.php");
exit;