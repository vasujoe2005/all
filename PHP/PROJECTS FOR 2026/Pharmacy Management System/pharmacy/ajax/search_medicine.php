<?php
require_once '../includes/config.php';

$term = $_GET['term'] ?? '';

if (!empty($term)) {
    // Search by name, salt, or barcode
    $sql = "SELECT id, name, price, quantity, expiry_date, manufacturer 
            FROM medicines 
            WHERE (name LIKE :term OR barcode = :exact_term OR salt_name LIKE :term) 
            AND quantity > 0 AND expiry_date >= CURDATE()
            LIMIT 10";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':term' => "%$term%",
        ':exact_term' => $term
    ]);
    
    $results = $stmt->fetchAll();
    echo json_encode($results);
} else {
    echo json_encode([]);
}
?>
