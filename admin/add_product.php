<?php
include '../connect.php';

if (isset($_POST['submit'])) {
    $name        = $_POST['name'];
    $price       = $_POST['price'];
    $category    = $_POST['category'];
    $description = $_POST['description'];

    $image_name = $_FILES['image']['name'];
    $image_tmp  = $_FILES['image']['tmp_name'];
    move_uploaded_file($image_tmp, "../images/" . $image_name);

    $sql = "INSERT INTO products (name, price, image, description, category) 
            VALUES ('$name', '$price', '$image_name', '$description', '$category')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('تم إضافة المنتج بنجاح!');</script>";
    } else {
        echo "خطأ: " . mysqli_error($conn);
    }
}
?>

<?php 
include 'inc/header.php'; 
include 'inc/sidebar.php'; 
?>

<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <div class="col-lg-12">
            <h2>إضافة منتج جديد للمتجر</h2>
            <hr>
            <!-- هنا كود الـ <form> بتاعك زي ما هو بالظبط -->
        <h2>إضافة منتج جديد للمتجر</h2>
        <hr>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>اسم المنتج:</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>سعر المنتج:</label>
                <input type="text" name="price" class="form-control" required>
            </div>
            <div class="form-group">
                <label>القسم (Category):</label>
                <input type="text" name="category" class="form-control" placeholder="Search" required>
            </div>
            <div class="form-group">
                <label>صورة المنتج:</label>
                <input type="file" name="image" class="form-control" required>
            </div>
            <div class="form-group">
                <label>وصف المنتج:</label>
                <textarea name="description" class="form-control" rows="3"></textarea>
            </div>
            <button type="submit" name="submit" class="btn btn-primary">حفظ المنتج</button>
        </form>
    
           </div>
         </div>
       </div>   
       <?php include 'inc/footer.php'; ?>