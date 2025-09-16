<?php
session_start();
// Adatbázis adatok betöltése
require_once 'sql.php';

$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Hiba a kapcsolódásban: " . $conn->connect_error);
    }

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT accountID, password, adminLevel FROM accounts WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $stored_password = $row['password'];
        $accountID = $row['accountID'];
        $adminLevel = $row['adminLevel'];

        if (strpos($stored_password, '$') === 0 && strlen($stored_password) > 9) {
            $parts = explode('$', $stored_password);
            $salt = $parts[1]; 
            $stored_hash = $parts[2]; 

            $md5_salt = strtoupper(md5($salt));
            $md5_password = strtoupper(md5($password));
            
            $string_to_hash = "SARP#PW" . $md5_salt . $md5_password;
            $generated_hash = hash("sha512", $string_to_hash);

            if ($generated_hash === $stored_hash) {
                $_SESSION['username'] = $username;
                $_SESSION['accountID'] = $accountID;
                $_SESSION['adminLevel'] = $adminLevel;
                header("Location: dashboard");
                exit();
            } else {
                $error_message = "Helytelen felhasználónév vagy jelszó.";
            }
        } else {
            $error_message = "Helytelen felhasználónév vagy jelszó.";
        }
    } else {
        $error_message = "Helytelen felhasználónév vagy jelszó.";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>FallenMTA - UCP</title>
    <link rel="shortcut icon" href="logo.png" type="image/x-icon">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-container">
        <img src="logo.png" alt="FallenMTA Logo" class="logo">
        <h2>Bejelentkezés</h2>
        <form method="post" action="login.php">
            <?php if ($error_message): ?>
                <p class="error-message"><?php echo $error_message; ?></p>
            <?php endif; ?>
            <div class="input-group">
                <label for="username">Felhasználónév</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="input-group">
                <label for="password">Jelszó</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Bejelentkezés</button>
        </form>
    </div>
</body>
</html>