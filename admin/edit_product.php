<?php
include '../connect.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
    $select = "SELECT * FROM products WHERE id = $id";
    $query = mysqli_query($conn, $select);
    $row = mysqli_fetch_assoc($query);

    if (!$row) {
        header("Location: products.php");
        exit();
    }
} else {
    header("Location: products.php");
    exit();
}

// تنفيذ التعديل عند الضغط على زر حفظ التعديلات
if (isset($_POST['submit'])) {
    $name        = $_POST['name'];
    $price       = $_POST['price'];
    $category    = $_POST['category'];
    $description = $_POST['description'];

    // التحقق هل المستخدم اختار صورة جديدة أم لا
    if (!empty($_FILES['image']['name'])) {
        $image_name = $_FILES['image']['name'];
        $image_tmp  = $_FILES['image']['tmp_name'];
        move_uploaded_file($image_tmp, "../images/" . $image_name);
        
        $sql = "UPDATE products SET name='$name', price='$price', image='$image_name', description='$description', category='$category' WHERE id=$id";
    } else {
        // الاحتفاظ بالصورة القديمة
        $sql = "UPDATE products SET name='$name', price='$price', description='$description', category='$category' WHERE id=$id";
    }

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('تم تعديل المنتج بنجاح!'); window.location.href='products.php';</script>";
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
            <h2>تعديل بيانات المنتج</h2>
            <hr>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>اسم المنتج:</label>
                    <input type="text" name="name" class="form-control" value="<?php echo $row['name']; ?>" required>
                </div>
                <div class="form-group">
                    <label>سعر المنتج:</label>
                    <input type="text" name="price" class="form-control" value="<?php echo $row['price']; ?>" required>
                </div>
                <div class="form-group">
                    <label>القسم (Category):</label>
                    <input type="text" name="category" class="form-control" value="<?php echo $row['category']; ?>" required>
                </div>
                <div class="form-group">
                    <label>صورة المنتج (اتركها فارغة للاحتفاظ بالصورة الحالية):</label>
                    <br>
                    <img src="../images/<?php echo $row['image']; ?>" width="80" height="80" style="margin-bottom: 10px; border-radius: 5px;">
                    <input type="file" name="image" class="form-control">
                </div>
                <div class="form-group">
                    <label>وصف المنتج:</label>
                    <textarea name="description" class="form-control" rows="3"><?php echo $row['description']; ?></textarea>
                </div>
                <button type="submit" name="submit" class="btn btn-warning">حفظ التعديلات</button>
                <a href="products.php" class="btn btn-default">إلغاء</a>
            </form>
        </div>
    </div>
</div>

<?php include 'inc/footer.php'; ?>