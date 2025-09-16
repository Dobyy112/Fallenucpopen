<?php
session_start();
// Adatbázis adatok betöltése
require_once 'sql.php';

// Ellenőrizzük, hogy a felhasználó be van-e jelentkezve és van-e accountID a sessionben
if (!isset($_SESSION['username']) || !isset($_SESSION['accountID'])) {
    header("Location: login.php");
    exit();
}

$accountID = $_SESSION['accountID'];
$adminLevel = isset($_SESSION['adminLevel']) ? $_SESSION['adminLevel'] : 0;

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Kapcsolódási hiba: " . $conn->connect_error);
}

// Fiókadatok lekérdezése
$sql_account = "SELECT * FROM accounts WHERE accountID = ?";
$stmt_account = $conn->prepare($sql_account);
$stmt_account->bind_param("i", $accountID);
$stmt_account->execute();
$result_account = $stmt_account->get_result();
$account = $result_account->fetch_assoc();
$stmt_account->close();

// Karakternév, pénz és banki egyenleg lekérdezése a characters táblából
$sql_character = "SELECT name, money, bankMoney FROM characters WHERE accID = ?";
$stmt_character = $conn->prepare($sql_character);
$stmt_character->bind_param("i", $accountID);
$stmt_character->execute();
$result_character = $stmt_character->get_result();
$character = $result_character->fetch_assoc();
$stmt_character->close();

// A kapcsolat bezárása itt megszűnt.
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UCP Dashboard</title>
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
            <h2>Üdvözöllek, <?= htmlspecialchars($account['username']) ?>!</h2>
            <div class="profile-info">
                <p><strong>Név:</strong> <?= htmlspecialchars($character['name']) ?></p>
                <p><strong>Fiók ID:</strong> <?= htmlspecialchars($account['accountID']) ?></p>
                <p><strong>Serial:</strong> <?= htmlspecialchars($account['serial']) ?></p>
                <p><strong>Készpénz:</strong> <?= htmlspecialchars($character['money']) ?>$</p>
                <p><strong>Bank:</strong> <?= htmlspecialchars($character['bankMoney']) ?>$</p>
                <p><strong>Admin szint:</strong> <?= htmlspecialchars($adminLevel) ?></p>
            </div>
        </div>

        <?php require_once 'vehicles_list.php'; ?>
    </div>
</body>
</html>
<?php
// A kapcsolat bezárása az oldal tartalmának befejezése után történik.
$conn->close();
?>