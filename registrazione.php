<?php
require_once("function.php");

if(isset($_POST['nome_utente']) && !empty($_POST['nome_utente']) && isset($_POST['psw']) && !empty($_POST['psw'])){
    $array_utenti=leggiDaFile("utenti.json");
    if(!isset($array_utenti[$_POST['nome_utente']])) $array_utenti[$_POST['nome_utente']]=password_hash($_POST['psw'],PASSWORD_DEFAULT);
    if(scriviSuFile("utenti.json",$array_utenti)) echo "chill";
    else echo "no";
    exit;
} else{
    header("location: index.html");
    exit;
} 
?>