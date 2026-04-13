<?php
require_once 'config/db.php';

// 🔹 VENDAS POR USUÁRIO
$sales_users = $conn->query("
    SELECT u.username, SUM(s.total_price) as total
    FROM sales s
    JOIN users u ON s.user_id = u.id
    GROUP BY u.id
")->fetchAll(PDO::FETCH_ASSOC);

// 🔹 STOCK TOTAL
$total_stock = $conn->query("
    SELECT SUM(stock) FROM medicines
")->fetchColumn();

// 🔹 PRODUTO MAIS VENDIDO
$top_product = $conn->query("
    SELECT m.name, SUM(s.quantity) as total
    FROM sales s
    JOIN medicines m ON s.medicine_id = m.id
    GROUP BY m.id
    ORDER BY total DESC LIMIT 1
")->fetch(PDO::FETCH_ASSOC);

// 🔹 FUNCIONÁRIO DO MÊS
$employee_month = $conn->query("
    SELECT e.nome, e.apelido, e.foto, SUM(s.total_price) as total
    FROM sales s
    JOIN users u ON s.user_id = u.id
    JOIN employees e ON u.employee_id = e.id
    WHERE MONTH(s.sale_date) = MONTH(CURRENT_DATE())
    GROUP BY u.id
    ORDER BY total DESC LIMIT 1
")->fetch(PDO::FETCH_ASSOC);

// 🔹 FUNCIONÁRIO DO ANO ANTERIOR
$employee_year = $conn->query("
    SELECT e.nome, e.apelido, e.foto, SUM(s.total_price) as total
    FROM sales s
    JOIN users u ON s.user_id = u.id
    JOIN employees e ON u.employee_id = e.id
    WHERE YEAR(s.sale_date) = YEAR(CURRENT_DATE()) - 1
    GROUP BY u.id
    ORDER BY total DESC LIMIT 1
")->fetch(PDO::FETCH_ASSOC);

// 🔹 LUCRO DIÁRIO
$daily_profit = $conn->query("
    SELECT SUM(total_price) FROM sales 
    WHERE DATE(sale_date) = CURDATE()
")->fetchColumn();

// 🔹 LUCRO MENSAL
$monthly_profit = $conn->query("
    SELECT SUM(total_price) FROM sales 
    WHERE MONTH(sale_date) = MONTH(CURDATE())
")->fetchColumn();

// 🔹 PRODUTOS SEM VENDA (30 dias)
$no_sales = $conn->query("
    SELECT name FROM medicines 
    WHERE id NOT IN (
        SELECT DISTINCT medicine_id FROM sales 
        WHERE sale_date >= NOW() - INTERVAL 30 DAY
    )
")->fetchAll(PDO::FETCH_ASSOC);

// 🔹 STOCK CRÍTICO
$low_stock = $conn->query("
    SELECT name, stock FROM medicines 
    WHERE stock <= stock_min
")->fetchAll(PDO::FETCH_ASSOC);

// 🔹 MEDICAMENTOS VENCENDO (30 dias)
$expiring = $conn->query("
    SELECT name, expiry_date FROM medicines 
    WHERE expiry_date <= NOW() + INTERVAL 30 DAY
")->fetchAll(PDO::FETCH_ASSOC);

$page_title = "Dashboard";
$page_content = "dashboard_content.php";
include("template.php");
?>