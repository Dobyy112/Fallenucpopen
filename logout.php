<?php
// Munkamenet (session) indítása
session_start();

// A session változók törlése
// Ezzel eltávolítjuk a bejelentkezett felhasználó adatait (pl. $_SESSION['username'])
session_unset();

// A session (munkamenet) megsemmisítése
// Ez fizikailag törli a session fájlt a szerveren
session_destroy();

// Átirányítás a bejelentkező oldalra
header("Location: login");

// A szkript futásának leállítása az átirányítás után
exit();
?>