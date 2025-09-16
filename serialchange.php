<?php
session_start();
// Adatbázis adatok betöltése
require_once 'sql.php';

// Ellenőrzés, hogy a felhasználó be van-e jelentkezve
if (!isset($_SESSION['username'])) {
    header("Location: login");
    exit();
}
$accountID = $_SESSION['accountID'];
$adminLevel = $_SESSION['adminLevel'];

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Kapcsolódási hiba: " . $conn->connect_error);
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $newSerial = $_POST['new_serial'];
    $reason = $_POST['reason'];

    $sql_old_serial = "SELECT serial FROM accounts WHERE accountID = ?";
    $stmt_old = $conn->prepare($sql_old_serial);
    $stmt_old->bind_param("i", $accountID);
    $stmt_old->execute();
    $stmt_old->bind_result($oldSerial);
    $stmt_old->fetch();
    $stmt_old->close();

    $sql = "INSERT INTO ucp_serialchange (accountID, oldSerial, newSerial, reason, status) VALUES (?, ?, ?, ?, 'pending')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isss", $accountID, $oldSerial, $newSerial, $reason);

    if ($stmt->execute()) {
        $message = "A Serial-változtatási kérelmedet sikeresen elküldtük. Az adminisztrátorok elbírálják.";
    } else {
        $message = "Hiba történt a kérelem elküldésekor: " . $stmt->error;
    }
    
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Serial változtatás</title>
        <link rel="shortcut icon" href="logo.png" type="image/x-icon">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header-container">
        <div class="logo-text">UCP</div>
        <?php require_once 'nav.php'; ?>
    </header>

    <div class="container">
        <div class="profile-card">
            <h2>Serial változtatási kérelem</h2>
            <?php if ($message): ?>
                <p class="error-message"><?= $message ?></p>
            <?php endif; ?>
            <form method="POST" action="serialchange">
                <div class="input-group">
                    <label for="new_serial">Új Serial:</label>
                    <input type="text" id="new_serial" name="new_serial" required>
                </div>
                <div class="input-group">
                    <label for="reason">Indoklás:</label>
                    <textarea id="reason" name="reason" rows="4" required></textarea>
                </div>
                <div class="input-group">
                    <button type="submit">Kérelem elküldése</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>