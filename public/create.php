<?php
require_once "../src/ProductRepository.php";

$repo = new ProductRepository();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $status = $_POST['status'];

    $image_path = "";
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $targetDir = "uploads/";
        $filename = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], $targetDir.$filename);
        $image_path = $targetDir.$filename;
    }

    $repo->create([
        'name'=>$name,
        'category'=>$category,
        'price'=>$price,
        'stock'=>$stock,
        'status'=>$status,
        'image_path'=>$image_path
    ]);

    header("Location: index.php");
    exit;
}
?>

<link rel="stylesheet" href="style.css">
<h2>Tambah Produk</h2>
<form method="POST" enctype="multipart/form-data" style="max-width:400px;margin:auto;">
    <input type="text" name="name" placeholder="Nama Produk" required><br><br>
    <input type="text" name="category" placeholder="Kategori" required><br><br>
    <input type="number" name="price" placeholder="Harga" required><br><br>
    <input type="number" name="stock" placeholder="Stok" required><br><br>
    <select name="status" required>
        <option value="active">Active</option>
        <option value="inactive">Inactive</option>
    </select><br><br>
    <input type="file" name="image" accept="image/*"><br><br>
    <button type="submit" class="button">Simpan</button>
</form>
<br>
<a href="index.php" class="button">Kembali</a>
