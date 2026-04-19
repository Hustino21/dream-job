<?php
require_once 'config/db_config.php';

$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $pdo->prepare("DELETE FROM cyber_engineer_applications WHERE applicant_id = :id");
    $stmt->execute([':id' => $id]);
}

header("Location: index.php");
exit();
?>