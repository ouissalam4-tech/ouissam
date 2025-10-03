<?php
function connexpdo($base)
{
    $dsn = "mysql:host=localhost;dbname=$base;charset=utf8";
    $user = "root";
    $pass = "";
    try
    {
        $idcom = new PDO($dsn, $user, $pass);
        $idcom->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $idcom;
    }
    catch (PDOException $except)
    {
        error_log("Echec de la connexion : " . $except->getMessage());
        return FALSE;
    }
}

session_start();
?>