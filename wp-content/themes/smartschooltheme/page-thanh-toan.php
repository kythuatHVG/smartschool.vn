<?php // File này cho trang thanh toán
/*
* Template Name: Trang thanh toán
*/
session_start();
$carts = (isset($_SESSION['cart'])) ? $_SESSION['cart'] : [];

if (count($carts) < 1) {
    header('Location: ' . home_url('gio-hang'));
    exit;
}
$customer_id = $full_name = $phone = $email = '';
if (isset($_COOKIE['remember_me_customer'])) {
    $url = 'https://lms.smartschool.vn/api/decode_token';
    $body = wp_json_encode(['token' => $_COOKIE['remember_me_customer'],]);
    $options = [
        'body' => $body,
        'headers' => [
            'Content-Type' => 'application/json'
        ],
        'timeout' => 60,
        'redirection' => 5,
        'blocking' => true,
        'httpversion' => '1.0',
        'sslverify' => false,
        'data_format' => 'body',
    ];

    $response = wp_remote_post($url, $options);
    $response_body = wp_remote_retrieve_body($response);
    $response_data = json_decode($response_body, true);
    if ($response_data['type'] == 'success') {
        $customer_id = $response_data['data']['customer_id'];
        $full_name = $response_data['data']['full_name'];
        $phone = $response_data['data']['phone'];
        $email = $response_data['data']['email'];
    }

}

$totalMoney = 0;
$errorsCheckOut = isset($_SESSION['error_checkout']) ? $_SESSION['error_checkout'] : [];
$valueCheckout = isset($_SESSION['value_checkout']) ? $_SESSION['value_checkout'] : [];
unset($_SESSION['error_checkout']);
unset($_SESSION['value_checkout']);
get_header();
if (isset($valueCheckout['email'])) {
    $email = $valueCheckout['email'];
}

if (isset($valueCheckout['phone'])) {
    $phone = $valueCheckout['phone'];
}

if (isset($valueCheckout['fullname'])) {
    $full_name = $valueCheckout['fullname'];
}

?>

    <style>
        .thanh-toan .au_box_1 {
            border-bottom: 1px solid #ccc;
        }

        .price {
            font-size: inherit;
            font-weight: 700;
            display: flex;
            gap: 10px;
        }

        .au_box_1 .box-text-content {
            padding: 7em 0em 7em 0em;
            max-width: 100%;
            align-items: start;
        }

        .price del {
            color: rgba(38, 38, 38, .4);
            font-size: 14px;
            font-weight: 400;
            font-style: italic;
        }

        .price .amount {
            color: #262626;
            font-size: 18px;
            font-weight: 700;
            line-height: 20px;
            color: #2fb7c5;
        }
    </style>


    <div class="thanh-toan">
        <header class="au_box_1 checkout-head">
            <div class="container">
                <div class="box-text-content">
                    <div class="maintitle-box">
                        <h1 class="maintitle fw-bold">Thanh toán đơn hàng</h1>
                        <h4>An toàn - Nhanh chóng - Bảo mật</h4>
                    </div>
                </div>

            </div>
        </header>
        <div class="container">
            <form action="<?= home_url() . '/trang-cam-on' ?>" method="post" class="main-cart">
                <div class="row justify-content-between">
                    <div class="col-mb col-lg-7">
                        <div class="customer_details pt-lg-5 pt-4">
                            <h2 class="title">Thông tin của bạn</h2>
                            <div class="billing-fields">
                                <div class="row flex-class">
                                    <div class="col-mb col-lg-6">
                                        <label>Email</label><small
                                                class="ms-2 text-danger"><?= $errorsCheckOut['email'] ?? '' ?></small>
                                        <input type="email" name="email" placeholder="nguyenvana@gmail.com"
                                               value="<?= $email ?>">

                                    </div>
                                    <div class="col-mb col-lg-6">
                                        <label>Số điện thoại*</label><small
                                                class="ms-2 text-danger"><?= $errorsCheckOut['phone'] ?? '' ?></small>
                                        <input type="tel" name="phone" placeholder="(+84) 0970003333"
                                               value="<?= $phone ?>">

                                    </div>
                                    <div class="col-mb col-lg-12">
                                        <label>Họ và tên*</label><small
                                                class="ms-2 text-danger"><?= $errorsCheckOut['fullname'] ?? '' ?></small>
                                        <input type="text" name="fullname" placeholder="Họ và tên"
                                               value="<?= $full_name ?>">

                                    </div>
                                    <div class="col-mb col-lg-12">
                                        <label>Ghi chú</label><textarea name="note"
                                                                        placeholder=""><?= isset($_GET['cartNote']) ? $_GET['cartNote'] : ''; ?></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="phuongthuc-wrap mb-lg-5 mb-4">
                                <h2 class="title">Chọn phương thức thanh toán <small
                                            class="ms-2 text-danger"><?= $errorsCheckOut['type_payment'] ?? '' ?></small>
                                </h2>
                                <div class="phuongthuc-item">

                                    <!-- <input type="checkbox" name="type_payment" checked value="qr"> -->
                                    <img data-lazyloaded="1"
                                         src="https://vientamlyhoc.vn/wp-content/themes/iepmdtheme/css/images/iconqr.png"
                                         data-src="https://vientamlyhoc.vn/wp-content/themes/iepmdtheme/css/images/iconqr.png"
                                         alt="" data-ll-status="loaded" class="entered litespeed-loaded">
                                    <span>Quét QR CODE</span>
                                    <!-- <img data-lazyloaded="1" src="https://vientamlyhoc.vn/wp-content/themes/iepmdtheme/css/images/checkout-icon.png" data-src="https://vientamlyhoc.vn/wp-content/themes/iepmdtheme/css/images/checkout-icon.png" alt="" data-ll-status="loaded" class="entered litespeed-loaded"> -->
                                    <div class="checkbox-container">
                                        <label class="checkbox">
                                            <input type="checkbox" name="type_payment" checked value="qr"/>
                                            <span class="slider">
                                        </label>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="col-mb col-lg-4">
                        <div class="cart_totals cart_totals_checkout">
                            <div class="head-order">
                                Thông tin hoá đơn
                            </div>
                            <div class="cart_order_body">
                                <ul class="list-order-product">
                                    <?php foreach ($carts as $k => $cart) {
                                        $row = $cart['data'];
                                        $totalMoney += $row['price']; ?>
                                        <li class="item-line-cart">
                                            <div class="order_product-name">
                                                <a href="javascript:void(0)"><?= $row['name'] ?></a>
                                            </div>
                                            <div class="price">
                                                <?php if ($row['price_old'] > 0): ?>
                                                    <del>
                                                        <span><?= number_format($row['price_old']) ?>₫</span>
                                                    </del>
                                                <?php endif ?>
                                                <ins>
                                                    <span class="amount"><?= number_format($row['price']) ?>₫</span>
                                                    <input type="hidden" name="course_id[]" value="<?= $row['id'] ?>">
                                                    <input type="hidden" name="course_type_id[]" value="<?= $cart['course_type_id'] ?>">
                                                </ins>
                                            </div>
                                        </li>
                                    <?php } ?>
                                    <small class="ms-2 text-danger"><?= $errorsCheckOut['course_type_id'] ?? '' ?></small>
                                </ul>
                                <div class="order-item coupon mb-3 d-none">
                                    <input type="text" name="promo_code" class="input-text coupon_input mb-0"
                                           placeholder="Mã giảm giá" id="coupon_code" value="">
                                    <div class="coupon-input position-relative">

                                        <a href="javascript:void(0);" class="button coupon_btn" id="apply_coupon_link"
                                           onclick="discountCode()">Áp dụng</a>
                                    </div>
                                </div>
                                <div class="text-danger " id="error_check_discount"></div>
                                <div class="text-success " id="success_check_discount"></div>
                                <div class="order-item order-totals pb-lg-4 pb-3">
                                    <label>Tổng:</label>
                                    <span class="order-total" id="order-total"><?= number_format($totalMoney) ?> đ</span>
                                    <input type="hidden" value="<?= $totalMoney ?>" name="totalMoney" id="totalMoney">
                                </div>
                                <div class="wcu-btn">
                                    <button type="submit"
                                            class="btnToCheckout order-btn w-100 btn-style df-btn checkout-btn text-center justify-content-center"
                                            name="is_submit">Thanh
                                        toán
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
<?php get_footer(); ?>