<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3307;charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS travelit");
    $pdo->exec("USE travelit");
    
    // Read SQL file
    $sql = file_get_contents(__DIR__ . '/travelit.sql');
    
    // Execute SQL
    $pdo->exec($sql);
    
    // Add some packages
    $packages = [
        ['destination_id' => 1, 'days' => '3 Days', 'transport' => 'Flight + Resort + Meals', 'price' => 18000, 'featured' => 1],
        ['destination_id' => 3, 'days' => '2 Days', 'transport' => 'Bus + Hotel', 'price' => 4500, 'featured' => 0],
        ['destination_id' => 2, 'days' => '5 Days', 'transport' => 'Flight + Toy Train + Resort', 'price' => 25000, 'featured' => 1]
    ];
    
    $stmt = $pdo->prepare("INSERT IGNORE INTO packages (destination_id, days, transport, price, featured) VALUES (?, ?, ?, ?, ?)");
    foreach ($packages as $pkg) {
        $stmt->execute([$pkg['destination_id'], $pkg['days'], $pkg['transport'], $pkg['price'], $pkg['featured']]);
    }
    
    echo "Database imported successfully and new packages added!\n";
} catch (Exception $e) {
    echo "Error during setup: " . $e->getMessage() . "\n";
}
?>
