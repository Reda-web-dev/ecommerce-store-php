<?php
include '../connect.php';
include 'inc/header.php';
include 'inc/sidebar.php';

// تجهيز كويري البحث والفلترة
$where = "WHERE 1=1";

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $where .= " AND name LIKE '%$search%'";
}

if (isset($_GET['category']) && !empty($_GET['category'])) {
    $category = mysqli_real_escape_string($conn, $_GET['category']);
    $where .= " AND category = '$category'";
}
?>

<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <div class="col-lg-12">
            <h2>إدارة المنتجات</h2>
            
            <div class="row" style="margin-bottom: 15px;">
                <div class="col-md-4">
                    <a href="add_product.php" class="btn btn-primary">إضافة منتج جديد</a>
                </div>
                
                <!-- فورم البحث والفلتر -->
                <div class="col-md-8">
                    <form method="GET" class="form-inline" style="text-align: left;">
                        <input type="text" name="search" class="form-control" placeholder="ابحث باسم المنتج..." value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                        
                        <select name="category" class="form-control">
                            <option value="">كل الأقسام</option>
                            <?php
                            // جلب الأقسام الموجودة تلقائياً
                            $cat_query = mysqli_query($conn, "SELECT DISTINCT category FROM products");
                            while ($cat_row = mysqli_fetch_assoc($cat_query)) {
                                $selected = (isset($_GET['category']) && $_GET['category'] == $cat_row['category']) ? 'selected' : '';
                                echo "<option value='{$cat_row['category']}' $selected>{$cat_row['category']}</option>";
                            }
                            ?>
                        </select>
                        
                        <button type="submit" class="btn btn-success">بحث / فلتر</button>
                        <a href="products.php" class="btn btn-default">إعادة ضبط</a>
                    </form>
                </div>
            </div>

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>اسم المنتج</th>
                        <th>السعر</th>
                        <th>القسم</th>
                        <th>الوصف</th>
                        <th>الصورة</th>
                        <th>التحكم</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $select = "SELECT * FROM products $where";
                    $query = mysqli_query($conn, $select);
                    while ($row = mysqli_fetch_assoc($query)) {
                    ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td>$<?php echo $row['price']; ?></td>
                        <td><?php echo $row['category']; ?></td>
                        <td><?php echo $row['description']; ?></td>
                        <td>
                            <img src="../images/<?php echo $row['image']; ?>" width="60" height="60" style="object-fit: cover;">
                        </td>
                        <td>
                            <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">تعديل</a>
                            <a href="delete_product.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد من حذف هذا المنتج؟')">حذف</a>
                        </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'inc/footer.php'; ?>