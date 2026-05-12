<?php
require_once 'db.php';

$sqlFile = 'database/food_ordering.sql';

if (file_exists($sqlFile)) {
    $sql = file_get_contents($sqlFile);
    
    // Split SQL into individual statements
    // This is a simple split, might need improvement for complex SQL
    $statements = explode(';', $sql);
    
    $success = 0;
    $errors = 0;
    
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (!empty($statement)) {
            try {
                $pdo->exec($statement);
                $success++;
            } catch (PDOException $e) {
                // Log errors but continue
                echo "Error executing statement: " . $e->getMessage() . "<br>";
                $errors++;
            }
        }
    }
    
    echo "Database import complete. Successfully executed $success statements. Encountered $errors errors.";
} else {
    echo "SQL file not found at $sqlFile";
}
?>
