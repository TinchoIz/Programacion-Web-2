<?php

$esHttp = (
    isset($_SERVER["HTTPS"]) &&
    $_SERVER["HTTPS"] !== "off"
);

session_set_cookie_params([
    "lifetime" => 0,
    "path" => "/",
    "secure" => $esHttp,
    "httponly" => true,
    "samesite" => "Lax"
]);

session_start();