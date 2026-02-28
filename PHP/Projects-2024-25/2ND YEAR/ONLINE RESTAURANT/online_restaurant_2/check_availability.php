<?php
require_once 'config/database.php';

class TableAvailability {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAvailableTables($date, $time) {
        // Convert booking time to timestamp
        $bookingDateTime = strtotime("$date $time");
        $oneHourLater = date('H:i:s', strtotime('+1 hour', $bookingDateTime));
        
        $stmt = $this->pdo->prepare("
            SELECT t.* 
            FROM tables t
            WHERE t.id NOT IN (
                SELECT r.table_id 
                FROM reservations r 
                WHERE r.reservation_date = :date
                AND r.status = 'confirmed'
                AND (
                    (r.reservation_time <= :time AND ADDTIME(r.reservation_time, '1:00:00') > :time)
                    OR 
                    (r.reservation_time < :end_time AND ADDTIME(r.reservation_time, '1:00:00') >= :end_time)
                )
            )
            ORDER BY t.capacity
        ");

        $stmt->execute([
            ':date' => $date,
            ':time' => $time,
            ':end_time' => $oneHourLater
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

// Initialize tables with predefined capacities
$initTables = "
    INSERT INTO tables (table_number, capacity) VALUES 
    ('T1', 4),
    ('T2', 2),
    ('T3', 6),
    ('T4', 8),
    ('T5', 4)
    ON DUPLICATE KEY UPDATE capacity = VALUES(capacity)
";
