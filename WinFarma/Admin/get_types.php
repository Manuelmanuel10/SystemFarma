<?php
require_once 'config/db.php';

if(isset($_GET['category_id'])){
    $stmt = $conn->prepare("SELECT * FROM types WHERE category_id = ?");
    $stmt->execute([$_GET['category_id']]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}