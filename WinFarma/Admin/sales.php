<?php
require_once 'config/db.php';

// Buscar medicamentos
$medicines = $conn->query("SELECT * FROM medicines")->fetchAll(PDO::FETCH_ASSOC);

$page_title = "Vendas";
$page_content = "sales_content.php";
include("template.php");
?>