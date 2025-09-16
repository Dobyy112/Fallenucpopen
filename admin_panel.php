<?php
// Munkamenet (session) indítása
session_start();
// Adatbázis adatok betöltése
require_once 'sql.php';

// Ellenőrzés, hogy a felhasználó be van-e jelentkezve
if (!isset($_SESSION['username'])) {
    header("Location: login");
    exit();
}

// Ellenőrzés, hogy a felhasználó legalább 5-ös admin szintű-e
if ($_SESSION['adminLevel'] < 5) {
    header("Location: dashboard");
    exit();
}
$adminLevel = $_SESSION['adminLevel'];


$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Kapcsolódási hiba: " . $conn->connect_error);
}

// Kérelem feldolgozása (Elfogad / Elutasít)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
    $action = $_POST['action'];
    $requestID = $_POST['request_id'];
    $requestType = $_POST['request_type']; // serial vagy name

    if ($action == 'accept') {
        if ($requestType == 'serial') {
            $sql_get_request = "SELECT accountID, newSerial FROM ucp_serialchange WHERE requestID = ?";
            $stmt_get = $conn->prepare($sql_get_request);
            $stmt_get->bind_param("i", $requestID);
            $stmt_get->execute();
            $result = $stmt_get->get_result();
            $request = $result->fetch_assoc();
            $stmt_get->close();

            if ($request) {
                $sql_update_account = "UPDATE accounts SET serial = ? WHERE accountID = ?";
                $stmt_update = $conn->prepare($sql_update_account);
                $stmt_update->bind_param("si", $request['newSerial'], $request['accountID']);
                $stmt_update->execute();
                $stmt_update->close();

                $sql_update_status = "UPDATE ucp_serialchange SET status = 'accepted' WHERE requestID = ?";
                $stmt_status = $conn->prepare($sql_update_status);
                $stmt_status->bind_param("i", $requestID);
                $stmt_status->execute();
                $stmt_status->close();
            }
        } elseif ($requestType == 'name') {
            $sql_get_request = "SELECT accountID, newName FROM ucp_namechange WHERE requestID = ?";
            $stmt_get = $conn->prepare($sql_get_request);
            $stmt_get->bind_param("i", $requestID);
            $stmt_get->execute();
            $result = $stmt_get->get_result();
            $request = $result->fetch_assoc();
            $stmt_get->close();

            if ($request) {
                $sql_update_character = "UPDATE characters SET name = ? WHERE accID = ?";
                $stmt_update = $conn->prepare($sql_update_character);
                $stmt_update->bind_param("si", $request['newName'], $request['accountID']);
                $stmt_update->execute();
                $stmt_update->close();

                $sql_update_status = "UPDATE ucp_namechange SET status = 'accepted' WHERE requestID = ?";
                $stmt_status = $conn->prepare($sql_update_status);
                $stmt_status->bind_param("i", $requestID);
                $stmt_status->execute();
                $stmt_status->close();
            }
        }
    } elseif ($action == 'deny') {
        if ($requestType == 'serial') {
            $sql_update_status = "UPDATE ucp_serialchange SET status = 'denied' WHERE requestID = ?";
        } elseif ($requestType == 'name') {
            $sql_update_status = "UPDATE ucp_namechange SET status = 'denied' WHERE requestID = ?";
        }
        $stmt_status = $conn->prepare($sql_update_status);
        $stmt_status->bind_param("i", $requestID);
        $stmt_status->execute();
        $stmt_status->close();
    }
    header("Location: admin_panel");
    exit();
}

$sql_serial_requests = "SELECT * FROM ucp_serialchange WHERE status = 'pending' ORDER BY requestTime DESC";
$serial_requests = $conn->query($sql_serial_requests);

$sql_name_requests = "SELECT * FROM ucp_namechange WHERE status = 'pending' ORDER BY requestTime DESC";
$name_requests = $conn->query($sql_name_requests);

$conn->close();
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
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
            <h2>Függőben lévő Serial változtatások</h2>
            <?php if ($serial_requests->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Felhasználó ID</th>
                        <th>Régi Serial</th>
                        <th>Új Serial</th>
                        <th>Indoklás</th>
                        <th>Kérés ideje</th>
                        <th>Műveletek</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $serial_requests->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['requestID']) ?></td>
                        <td><?= htmlspecialchars($row['accountID']) ?></td>
                        <td><?= htmlspecialchars($row['oldSerial']) ?></td>
                        <td><?= htmlspecialchars($row['newSerial']) ?></td>
                        <td><?= htmlspecialchars($row['reason']) ?></td>
                        <td><?= htmlspecialchars($row['requestTime']) ?></td>
                        <td>
                            <form method="POST" action="admin_panel" style="display:inline;">
                                <input type="hidden" name="request_id" value="<?= $row['requestID'] ?>">
                                <input type="hidden" name="request_type" value="serial">
                                <button type="submit" name="action" value="accept" class="btn-accept">Elfogad</button>
                            </form>
                            <form method="POST" action="admin_panel" style="display:inline;">
                                <input type="hidden" name="request_id" value="<?= $row['requestID'] ?>">
                                <input type="hidden" name="request_type" value="serial">
                                <button type="submit" name="action" value="deny" class="btn-deny">Elutasít</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <p>Nincsenek függőben lévő sorozatszám-változtatási kérelmek.</p>
            <?php endif; ?>
        </div>
        
        <div class="profile-card">
            <h2>Függőben lévő Névváltoztatások</h2>
            <?php if ($name_requests->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Felhasználó ID</th>
                        <th>Régi Név</th>
                        <th>Új Név</th>
                        <th>Indoklás</th>
                        <th>Kérés ideje</th>
                        <th>Műveletek</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $name_requests->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['requestID']) ?></td>
                        <td><?= htmlspecialchars($row['accountID']) ?></td>
                        <td><?= htmlspecialchars($row['oldName']) ?></td>
                        <td><?= htmlspecialchars($row['newName']) ?></td>
                        <td><?= htmlspecialchars($row['reason']) ?></td>
                        <td><?= htmlspecialchars($row['requestTime']) ?></td>
                        <td>
                            <form method="POST" action="admin_panel" style="display:inline;">
                                <input type="hidden" name="request_id" value="<?= $row['requestID'] ?>">
                                <input type="hidden" name="request_type" value="name">
                                <button type="submit" name="action" value="accept" class="btn-accept">Elfogad</button>
                            </form>
                            <form method="POST" action="admin_panel" style="display:inline;">
                                <input type="hidden" name="request_id" value="<?= $row['requestID'] ?>">
                                <input type="hidden" name="request_type" value="name">
                                <button type="submit" name="action" value="deny" class="btn-deny">Elutasít</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <p>Nincsenek függőben lévő névváltoztatási kérelmek.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>