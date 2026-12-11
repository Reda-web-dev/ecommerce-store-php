<?php
include '../connect.php';

// نتأكد إن الـ id مبعوت في الرابط وإنه رقم صحيح
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    // كويري حذف المنتج من الداتابيز
    $delete = "DELETE FROM products WHERE id = $id";
    $query = mysqli_query($conn, $delete);

    // بعد الحذف يرجع لصفحة المنتجات تاني
    if ($query) {
        header("Location: products.php");
        exit();
    } else {
        echo "حدث خطأ أثناء الحذف: " . mysqli_error($conn);
    }
} else {
    header("Location: products.php");
    exit();
}
?>