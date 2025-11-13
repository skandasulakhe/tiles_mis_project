<?php
// import_csv.php — Clean version for Star Ceramics MIS

require_once __DIR__ . "/db_connect.php";  // Database connection

$csvFile = __DIR__ . "/tiles_showroom_dataset.csv";

// Ensure file exists
if (!file_exists($csvFile)) {
    die("❌ CSV file not found: $csvFile");
}

try {
    // Create table if it doesn't exist
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            product_name VARCHAR(255) NOT NULL,
            category VARCHAR(100),
            brand VARCHAR(100),
            size VARCHAR(50),
            price DECIMAL(10,2),
            stock INT DEFAULT 0,
            description TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    // Open CSV file
    $file = fopen($csvFile, "r");
    if (!$file) {
        die("❌ Failed to open the CSV file.");
    }

    // Skip header
    fgetcsv($file);

    $insert = $pdo->prepare("
        INSERT INTO products (product_name, category, brand, size, price, stock, description)
        VALUES (:product_name, :category, :brand, :size, :price, :stock, :description)
    ");

    $count = 0;
    while (($row = fgetcsv($file, 1000, ",")) !== false) {
        $insert->execute([
            ':product_name' => $row[0] ?? '',
            ':category' => $row[1] ?? '',
            ':brand' => $row[2] ?? '',
            ':size' => $row[3] ?? '',
            ':price' => isset($row[4]) ? (float)$row[4] : 0,
            ':stock' => isset($row[5]) ? (int)$row[5] : 0,
            ':description' => $row[6] ?? '',
        ]);
        $count++;
    }

    fclose($file);
    echo "✅ Successfully imported $count rows into 'products' table of 'tiles_mis' database.";

} catch (PDOException $e) {
    echo "❌ Database error: " . $e->getMessage();
}
?>
