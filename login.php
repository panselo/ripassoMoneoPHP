<?php
require_once("function.php");
if(session_status()!==PHP_SESSION_ACTIVE) session_start();

if(isset($_POST['nome_utente']) && !empty($_POST['nome_utente']) && isset($_POST['psw']) && !empty($_POST['psw'])){
    $array_utenti=leggiDaFile("utenti.json");
    if(isset($array_utenti[$_POST['nome_utente']]) && password_verify($_POST['psw'],$array_utenti[$_POST['nome_utente']])){
        $_SESSION['nome_utente']=$_POST['nome_utente'];
        $_SESSION['psw']=$_POST['psw'];
        setcookie('mario',"masserini",time()+60*60*20);
        header("location: dashboard.php");
        exit;
    }else {
        unset($_SESSION['nome_utente']);
        unset($_SESSION['psw']);
        setcookie('mario',"masserini",time()-1);
        echo '<!DOCTYPE html>
            <html lang="it">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Login</title>
            </head>
            <body>
                <div>Errore Nel Login</div>
                <form action="login.php" method="post">
                    <label for="nome_utente">Nome Utente</label>
                    <input type="text" name="nome_utente" placeholder="Longo Alessandro">
                    <br>
                    <br>
                    <label for="psw">Inserisci Password</label>
                    <input type="password" name="psw">
                    <br>
                    <br>
                    <div>
                        <input type="submit" name="Accedi">
                        <input type="reset" name="Cancella">
                    </div>
                </form>
            </body>
            </html>';
        exit;
    }
} else{
    header("location: index.html");
    exit;
} 
?>