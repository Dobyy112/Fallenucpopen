<?php
// Jármű modellek és nevek párosítása egyetlen tömbben, a megadott lista alapján
$vehicle_names = [
    541 => 'Chevrolet Camaro ZL1',
    517 => 'Chevrolet Chevelle SS \'67',
    467 => 'Chevrolet Caprice \'87',
    502 => 'Ford Focus',
    527 => 'Ford Mustang GT 2014',
    413 => 'Ford Econoline',
    543 => 'Ford F-150',
    495 => 'Ford F-150 Raptor \'17',
    445 => 'BMW M5 E60',
    492 => 'BMW 5 Series F10',
    400 => 'BMW X5',
    551 => 'BMW 750i e38',
    522 => 'BMW S 1000',
    491 => 'BMW M635 CSi e24',
    558 => 'BMW M3 e46',
    549 => 'BMW M4',
    518 => 'Dodge Viper',
    603 => 'Dodge Coronett 440',
    426 => 'Dodge Demon SRT',
    439 => 'Dodge Charger 69 R/T',
    554 => 'Dodge Ram 3500 HD',
    587 => 'Nissan GT-R',
    602 => 'Audi Sport Quattro \'83',
    585 => 'Audi 80',
    533 => 'Audi R8 Spyder',
    404 => 'Audi RS6 C7',
    405 => 'Audi A8',
    580 => 'Audi RS4 Avant',
    438 => 'Mercedes-Benz e250 Estate',
    507 => 'Mercedes-Benz e500 w124',
    466 => 'Mercedes-Benz C63 AMG',
    494 => 'Mercedes-Benz SLS AMG',
    516 => 'Mercedes-Benz SEL300',
    582 => 'Mercedes-Benz Sprinter',
    489 => 'Mercedes Benz G65',
    451 => 'Lamborghini Huracan',
    477 => 'Mazda RX-7',
    542 => 'Honda CR-X SiR \'90',
    462 => 'Honda Click',
    506 => 'McLaren P1',
    411 => 'Ferrari 488 Pista',
    555 => 'Ferrari 250GTO',
    429 => 'Lexus LFA',
    463 => 'Harley Davidson Knucklehead',
    540 => 'Subaru Impreza WRX STI',
    458 => 'Lada 2102',
    468 => 'Sanchez',
    475 => 'Toyota GT86',
    550 => 'Toyota Supra',
    496 => 'Volkswagen Scirocco TSI',
    589 => 'Volkswagen Golf 2',
    474 => 'Volkswagen Beetle 1963',
    410 => 'Volkswagen Golf 1',
    470 => 'Hummer H1',
    500 => 'Jeep Wrangler',
    418 => 'Jeep SRT8',
    415 => 'Bugatti Veyron SS',
    503 => 'Bugatti Chiron',
    401 => 'Tesla Roadster',
    521 => 'Ducati Desmosedici RR',
    480 => 'Porsche 918 Spyder',
    483 => 'Barkas B1000-1',
    481 => 'BMX'
];

// Ahhoz, hogy hozzáférjünk a $conn objektumhoz, ami a dashboard.php-ban jött létre.
global $conn;

// Járművek lekérdezése
$sql_vehicles = "SELECT vehicleID, model, health, fuel, locked, licensePlate FROM vehicles WHERE owner = ?";
$stmt_vehicles = $conn->prepare($sql_vehicles);
$stmt_vehicles->bind_param("i", $accountID);
$stmt_vehicles->execute();
$result_vehicles = $stmt_vehicles->get_result();
$stmt_vehicles->close();

?>

<div class="profile-card">
    <h2>Járműveid</h2>
    <?php if ($result_vehicles->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Jármű neve</th>
                <th>Rendszám</th>
                <th>Állapot</th>
                <th>Üzemanyag</th>
                <th>Állapot</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result_vehicles->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['vehicleID']) ?></td>
                <td><?= htmlspecialchars($vehicle_names[$row['model']] ?? 'Ismeretlen jármű') ?></td>
                <td><?= htmlspecialchars($row['licensePlate']) ?></td>
                <td><?= htmlspecialchars(number_format($row['health'] / 10, 0)) ?>%</td>
                <td><?= htmlspecialchars($row['fuel']) ?>%</td>
                <td><?= ($row['locked'] == 1) ? 'Zárt' : 'Nyitott' ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
    <p>Jelenleg nincsenek járműveid.</p>
    <?php endif; ?>
</div>