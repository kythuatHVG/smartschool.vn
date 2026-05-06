<?php // File này cho trang giỏ hàng
/*
* Template Name: Trang giỏ hàng
*/
?>
<?php
//session_start();
get_header();
$carts = (isset($_SESSION['cart'])) ? $_SESSION['cart'] : [];
$totalMoney = 0;
if (isset($_POST['course_id']) && array_key_exists($_POST['course_id'], $carts)) {
    unset($_SESSION['cart'][$_POST['course_id']]);
    header('Location: ' . $_SERVER['HTTP_REFERER']);
}



?>
    <div class="full-row full-content pt-lg-5 pt-3">
        <div id="primary" class="inner-content inner-container">

            <main id="main" class="content-wrap" role="main">
                <div class="blog_area">
                    <header class="entry-header page-head">
                        <?php the_title('<h1 class="page-heading titledetail">', '</h1>'); ?>
                    </header>
                    <div class="page_df-content">
                        <div class="entry-content">

                        </div>
                    </div>

                </div>
            </main>

            <div class="container text-dark ">
                <div class="list-khoahoc-cart mt-5  mb-4 ">
                    <div class="row">
                        <?php
                        if (count($carts) > 0) {
                            foreach ($carts as $key => $cart) {
                                $row = $cart['data'];
                                $totalMoney += $row['price']
                                ?>
                                <div class="col-lg-4">
                                    <div class="item-khoahoc position-relative">
                                        <form action="" method="post">
                                            <input type="hidden" value="<?= $row['id'] ?>" name="course_id">
                                            <button class="remove-kh-cart position-absolute top-0 end-0" style="border: none; background: none">
                                                <a class="" style="font-size: 18px; color: #074D93"><i class="fa-solid fa-circle-xmark"></i> </a>
                                            </button>
                                        </form>
                                        <a href="<?= home_url() . '/chi-tiet-khoa-hoc/' . $row['slug'] . '-' . $row['id'] ?>">
                                            <div class="img-khoahoc zoom-img">
                                                <img src="https://lms.smartschool.vn/images/<?= $row['img'] ?>" alt="">
                                            </div>
                                            <div class="info-khoahoc">
                                                <h2 class="title"> <?= $row['name'] ?></h2>
                                                <div class="price mb-lg-3 mb-2">
                                                    <?php if ($row['price_old'] > 0): ?>
                                                        <del>
                                                            <span><?= number_format($row['price_old'], 0, ',', '.') ?>đ</span>
                                                        </del>
                                                    <?php endif ?>
                                                    <ins>
                                                        <span class="amount"><?= number_format($row['price'], 0, ',', '.') ?>đ</span>
                                                    </ins>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <?php
                            }
                        } else {
                            ?>
                            <h4 class="text-center">Giỏ Hàng Trống</h4>
                        <?php }
                        ?>
                    </div>

                </div>
                <div class="wcu-btn">
                    <a href="<?= home_url() ?>/khoa-hoc/">Mua thêm khoá học khác</a>
                </div>
                <div  class="last-khoahoc-cart pt-5 mb-lg-5 mb-4">
                    <div class="row justify-content-between">
                        <div class="col-lg-6">
                            <div class="row">
                                <div class="form-ghichu">
                                    <label class="d-block mb-3">Ghi chú đơn hàng</label>
                                    <textarea class="cart-note form-control" name="cartNote" placeholder="Nội dung ghi chú..."></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="cart_totals pt-lg-5">
                                <div class="cart_order_body">
                                    <div class="item-line-cart order-item">
                                        <label>Tạm tính:</label>
                                        <span class="order-total"><?= number_format($totalMoney) ?> đ</span>
                                    </div>
                                    <div class="order-item order-totals">
                                        <label>Tổng Giá:</label>
                                        <span class="order-total"><?= number_format($totalMoney) ?> đ</span>
                                    </div>
                                    <div class="mt-2">
                                        <a href="<?= home_url('thanh-toan') ?>" class="btnToCheckout mt-lg-4 mt-3 order-btn df-btn w-100 text-center justify-content-center addtocart-khoahoc btn-khoahoc"
                                           style="">Tiến hành thanh toán</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    </div>
<?php get_footer(); ?>