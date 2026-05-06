<?php
session_start();

if (!isset($_POST['id']) || !isset($_POST['qty']) || !is_numeric($_POST['qty']) || $_POST['qty'] <= 0) {
    redirectTo('/khoa-hoc');
}


if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$id = $_POST['id'];
$qty = (int)$_POST['qty'];

$apidata = callAPI('GET', DOMAIN_LMS . '/api/check_course_type/' . $_POST['course_type_id'], [], []);
$isCourse =$apidata['response'];
 if (!$apidata['response']) {
     redirectTo('/khoa-hoc');
     return false;
 }

$itemInCart = checkItemInCart($id, $_SESSION['cart'], $_POST['course_type_id']);
if ($itemInCart) {
//    $qtyCart = (isset($_SESSION['cart'][$id]['qty'])) ? $_SESSION['cart'][$id]['qty'] : 1;
//    $qty = $qty + $qtyCart;
//    $_SESSION['cart'][$id]['qty'] = $qty;
    $_SESSION['cart'][$id]['qty'] = 1;
} else {
    $_SESSION['cart'][$id] = [
        'id' => $id,
        'qty' => $qty,
        'course_type_id' => $_POST['course_type_id'],
        'data' => $isCourse
    ];
}
//echo "<pre>";
//var_dump($_SESSION['cart']);
redirectTo('/gio-hang');