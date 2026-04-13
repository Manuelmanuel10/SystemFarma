<?php
require_once 'config/db.php';

$categories = $conn->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);

if(isset($_POST['save'])){

    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $expiry = $_POST['expiry_date'];
    $category = $_POST['category_id'];
    $type = $_POST['type_id'];

    $image_name = null;

    // UPLOAD DA IMAGEM
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){

        $allowed = ['jpg','jpeg','png','webp'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        if(in_array($ext, $allowed)){

            // Nome único
            $image_name = uniqid() . "." . $ext;
            $destination = "uploads/" . $image_name;

            move_uploaded_file($_FILES['image']['tmp_name'], $destination);

        } else {
            $error = "Formato de imagem inválido!";
        }
    }

    if(!isset($error)){
        $stmt = $conn->prepare("
            INSERT INTO medicines (name, price, stock, expiry_date, category_id, type_id, image)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([$name, $price, $stock, $expiry, $category, $type, $image_name]);

        $success = "Produto cadastrado com sucesso!";
    }
}

$page_title = "Cadastrar Produto";
$page_content = "add_medicine_content.php";
include("template.php");
?>