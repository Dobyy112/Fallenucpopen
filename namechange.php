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
    $newName = $_POST['new_name'];
    $reason = $_POST['reason'];

    $sql_old_name = "SELECT name FROM characters WHERE accID = ?";
    $stmt_old = $conn->prepare($sql_old_name);
    $stmt_old->bind_param("i", $accountID);
    $stmt_old->execute();
    $stmt_old->bind_result($oldName);
    $stmt_old->fetch();
    $stmt_old->close();

    $sql = "INSERT INTO ucp_namechange (accountID, oldName, newName, reason, status) VALUES (?, ?, ?, ?, 'pending')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isss", $accountID, $oldName, $newName, $reason);

    if ($stmt->execute()) {
        $message = "A névváltoztatási kérelmedet sikeresen elküldtük. Az adminisztrátorok elbírálják.";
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
    <title>Névváltoztatás</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="shortcut icon" href="logo.png" type="image/x-icon">
</head>
<body>
    <header class="header-container">
        <div class="logo-text">UCP</div>
        <?php require_once 'nav.php'; ?>
    </header>

    <div class="container">
        <div class="profile-card">
            <h2>Névváltoztatási kérelem</h2>
            <?php if ($message): ?>
                <p class="error-message"><?= $message ?></p>
            <?php endif; ?>
            <form method="POST" action="namechange">
                <div class="input-group">
                    <label for="new_name">Új karakternév:</label>
                    <input type="text" id="new_name" name="new_name" required>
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