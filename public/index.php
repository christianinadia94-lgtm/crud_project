<?php
require_once "../src/ProductRepository.php";

function formatRupiah($angka){
    return "Rp " . number_format($angka,0,",",".");
}

$repo = new ProductRepository();
$products = $repo->getAll();
?>
<link rel="stylesheet" href="style.css">

<h2>Daftar Produk</h2>
<a href="create.php" class="button">Tambah Produk</a>

<div class="product-grid">
<?php foreach($products as $p): ?>
    <div class="product-card">
        <?php if($p['image_path']): ?>
            <img src="<?=$p['image_path']?>" alt="<?=$p['name']?>">
        <?php else: ?>
            <img src="https://via.placeholder.com/150" alt="No Image">
        <?php endif; ?>
        <h3><?=$p['name']?></h3>
        <p>Kategori: <?=$p['category']?></p>
        <p>Harga: <?= formatRupiah($p['price']) ?></p>
        <p>Stok: <?=$p['stock']?></p>
        <p>Status: <?=$p['status']?></p>
        <div>
            <a href="update.php?id=<?=$p['id']?>" class="edit-btn">Edit</a>
            <a href="delete.php?id=<?=$p['id']?>" onclick="return confirm('Yakin hapus?')" class="delete-btn">Delete</a>
        </div>
    </div>
<?php endforeach; ?>
</div>
