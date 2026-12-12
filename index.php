<?php
require_once './classes/app.php';
include 'inc/header.php';
$products=$products->selectall();
?>

<div class="container my-5">
    <h2 class="page-title">All Products</h2>
    <p class="page-sub">Browse, edit or remove your products</p>
    <div class="row">
<?php if(empty($products)){?>
    <div class="empty-box">no data</div>
<?php }?>
<?php foreach ($products as $product){?>
    <div class="col-md-6 col-lg-4 mb-4">
            <div class="card product-card h-100">
            <img src="./images/<?php echo $product['image_name'];?>" class="card-img-top product-img">
            <div class="card-body d-flex flex-column">
            <h5 class="card-title"><?php echo htmlspecialchars(Str::limit($product['name']));?></h5>
            <p class="price"><?php echo $product['price'];?> EGP</p>
            <p class="card-text text-muted"><?php echo htmlspecialchars(Str::limit($product['desc']));?></p>
            <div class="mt-auto d-flex gap-2">
            <a href="show.php?id=<?php echo $product['id'] ;?>" class="btn btn-sm btn-primary">Show</a>

            <a href="edit.php?id=<?php echo $product['id'] ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
            <a href="handlers/deleteProduct.php?id=<?php echo $product['id'] ?>" class="btn btn-sm btn-outline-danger ms-auto" onclick="return confirm('Are you sure?')">Delete</a>
            </div>
            </div>
        </div>
    </div>
<?php }?>
    </div>
</div>

<?php include 'inc/footer.php'; ?>
