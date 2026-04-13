<?php
require_once 'config/db.php';

// Buscar funcionários sem conta
$stmt = $conn->query("
    SELECT * FROM employees 
    WHERE id NOT IN (SELECT employee_id FROM users WHERE employee_id IS NOT NULL)
");
$employees = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Criar usuário
if(isset($_POST['save'])){

    $employee_id = $_POST['employee_id'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    // Verificar se já existe username
    $check = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $check->execute([$username]);

    if($check->rowCount() > 0){
        $error = "Nome de usuário já existe!";
    } else {

        $stmt = $conn->prepare("
            INSERT INTO users (username, password, role, employee_id)
            VALUES (?, ?, ?, ?)
        ");

        $stmt->execute([$username, $password, $role, $employee_id]);

        $success = "Credenciais atribuídas com sucesso!";
    }
}

$page_title = "Atribuir Credenciais";
$page_content = "assign_user_content.php";
include("template.php");
?>