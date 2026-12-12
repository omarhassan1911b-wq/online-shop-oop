<?php
require_once './classes/app.php';
$product=$products->selectone((int)$request->get("id"));
if(empty($product)){
    $session->set("errors",["Product not found"]);
    $request->redirect("index.php");
}
include 'inc/header.php';
?>

<div class="container my-5">

    <div class="detail-box">
    <div class="row g-4">

    <div class="col-lg-6">
            <img src="images/<?php echo $product['image_name'];?>" class="detail-img">
            </div>
            <div class="col-lg-6 d-flex flex-column">
            <h2 class="detail-title"><?php echo htmlspecialchars($product['name']);?></h2>
            <p class="detail-price">Price: <?php echo $product['price'];?> EGP</p>
            <p class="detail-desc"><?php echo nl2br(htmlspecialchars($product['desc']));?></p>
            <div class="mt-auto d-flex gap-2">
            <a href="index.php" class="btn btn-outline-primary">Back</a>
            <a href="edit.php?id=<?php echo $product['id'];?>" class="btn btn-brand">Edit</a>
            <a href="handlers/deleteProduct.php?id=<?php echo $product['id'];?>" class="btn btn-outline-danger ms-auto" onclick="return confirm('Are you sure?')">Delete</a>
            </div>
        </div>

    </div>
    </div>
</div>

<?php include 'inc/footer.php'; ?>
