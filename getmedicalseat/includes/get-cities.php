<?php
// Prevent any session conflicts
if (session_status() === PHP_SESSION_NONE) {
    @ini_set('session.cookie_httponly', 1);
    @ini_set('session.use_only_cookies', 1);
    @ini_set('session.cookie_secure', 0);
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

header('Content-Type: application/json');

$state_id = isset($_GET['state_id']) ? intval($_GET['state_id']) : 0;

if ($state_id > 0) {
    $db = getDB();
    $stmt = $db->prepare("SELECT id, name FROM cities WHERE state_id = ? ORDER BY name");
    $stmt->bind_param("i", $state_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $cities = [];
    while ($row = $result->fetch_assoc()) {
        $cities[] = $row;
    }
    
    echo json_encode($cities);
} else {
    echo json_encode([]);
}
?>
