<?php
require_once './classes/app.php';
$old=$session->flash("old");
include 'inc/header.php';
?>



<div class="container my-5">
    <div class="row">
        <div class="col-lg-6 offset-lg-3">

            <h2 class="page-title text-center">Add Product</h2>
            <p class="page-sub text-center">Fill in the details of the new product</p>

            <form class="form-box" action="./handlers/addProduct.php" method="post" enctype="multipart/form-data" >
                <div class="mb-3">
                <label for="name" class="form-label">Name:</label>
                <input type="text" class="form-control" id="name" name = "name" value="<?php echo htmlspecialchars($old['name'] ?? '');?>">
                </div>

                <div class="mb-3">
                    <label for="price" class="form-label">Price:</label>
                    <div class="input-group">
                    <input type="number" class="form-control" id="price" name="price" step="0.01" value="<?php echo htmlspecialchars($old['price'] ?? '');?>">
                    <span class="input-group-text">EGP</span>
                    </div>
                </div>

                <div class="mb-3">
                <label for="exampleFormControlTextarea1" class="form-label">Description:</label>
                <textarea class="form-control" id="exampleFormControlTextarea1" rows="4" name = "desc"><?php echo htmlspecialchars($old['desc'] ?? '');?></textarea>
                </div>

                <div class="mb-4">
                <label for="formFile" class="form-label">Image:</label>
                <input class="form-control" type="file" id="formFile" name="img">
                </div>

                <div class="d-grid">
                <button type="submit" class="btn btn-brand" name="submit">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>


<?php include 'inc/footer.php'; ?>
