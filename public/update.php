<?php
require_once "../src/ProductRepository.php";

$repo = new ProductRepository();

if(!isset($_GET['id'])){
    echo "Produk tidak ditemukan.";
    exit;
}

$product = $repo->getById($_GET['id']);
if(!$product){
    echo "Produk tidak ditemukan.";
    exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $status = $_POST['status'];

    $image_path = $product['image_path'];
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $targetDir = "uploads/";
        $filename = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], $targetDir.$filename);
        $image_path = $targetDir.$filename;
    }

    $repo->update($product['id'], [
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
<h2>Edit Produk</h2>
<form method="POST" enctype="multipart/form-data" style="max-width:400px;margin:auto;">
    <input type="text" name="name" placeholder="Nama Produk" value="<?=$product['name']?>" required><br><br>
    <input type="text" name="category" placeholder="Kategori" value="<?=$product['category']?>" required><br><br>
    <input type="number" name="price" placeholder="Harga" value="<?=$product['price']?>" required><br><br>
    <input type="number" name="stock" placeholder="Stok" value="<?=$product['stock']?>" required><br><br>
    <select name="status" required>
        <option value="active" <?= $product['status']=='active'?'selected':'' ?>>Active</option>
        <option value="inactive" <?= $product['status']=='inactive'?'selected':'' ?>>Inactive</option>
    </select><br><br>
    <input type="file" name="image" accept="image/*"><br><br>
    <?php if($product['image_path']): ?>
        <img src="<?=$product['image_path']?>" alt="Gambar Produk" style="max-width:150px;"><br><br>
    <?php endif; ?>
    <button type="submit" class="button">Update</button>
</form>
<br>
<a href="index.php" class="button">Kembali</a>
