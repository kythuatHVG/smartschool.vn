<?php // File này cho trang cảm ơn
/*
* Template Name: Trang cảm ơn
*/ ?>
<?php get_header(); ?>
<?php
$total = 0;
$post = $_POST;
$pattern = '/^[0-9]{10}+$/';
$carts = (isset($_SESSION['cart'])) ? $_SESSION['cart'] : [];

if (count($carts) < 1) {
    header('Location: ' . home_url('khoa-hoc'));
    exit;
}
if (!isset($post['is_submit'])) {
    header('Location: ' . home_url('gio-hang'));
    exit;
}
$flag = true;
$errors = [];
if (!isset($post['email']) || $post['email'] == '') {
    $flag = false;
    $errors['email'] = "Bạn phải nhập email";
}
if (!isset($post['fullname']) || $post['fullname'] == '') {
    $flag = false;
    $errors['fullname'] = "Bạn phải nhập Họ và tên";
}
if (!isset($post['phone']) || $post['phone'] == '') {
    $flag = false;
    $errors['phone'] = "Bạn phải nhập số điện thoại";
} elseif (!preg_match($pattern, $post['phone'])) {
    $flag = false;
    $errors['phone'] = "Số điện thoại không hợp lệ";
}
if (!isset($post['course_type_id']) || !is_array($post['course_type_id'])) {
    $flag = false;
    $errors['course_type_id'] = "Không có khóa học nào được chọn";
}
if (!isset($post['type_payment'])) {
    $flag = false;
    $errors['type_payment'] = "Bạn chưa chọn phương thức thanh toán";
}
if (!$flag) {
    $_SESSION["error_checkout"] = $errors;
    $_SESSION["value_checkout"] = $post;
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit;
}

$url = 'https://lms.smartschool.vn/api/cart';
$posted_data = [
    'email' => $post['email'],
    'phone' => $post['phone'],
    'fullname' => $post['fullname'],
    'note' => $post['note'],
    'type_payment' => $post['type_payment'],
    'promo_code' => $post['promo_code'],
    'course_type_id' => implode(',', $post['course_type_id']),
    'totalMoney' => $post['totalMoney'],
];

$body = wp_json_encode($posted_data);
$options = [
    'body' => $body,
    'headers' => [
        'Token' => 'Token123456789pvt',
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
if ($response_data['type'] != 'success') {
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit;
    die;
}

unset($_SESSION['cart']);
$customer = $response_data['data']['customer'];
$promo_code_value = $response_data['data']['promo_code_value'];
$orders = $response_data['data']['orders'];
$order_id = $response_data['data']['order_id'];

$token  = $response_data['data']['token'];
setcookie('remember_me_customer', $token, [
    'expires' => time() + 604800,
    'path' => '/',
    'domain' => '.smartschool.vn',
    'secure' => true,
    'httponly' => true,
    'samesite' => 'None',
]);

?>

    <div class="thank_you-page">
        <div class="container">
            <section class="container cart-area uk-margin-top uk-padding-top pt-4">
                <div class="uk-container uk-margin-top uk-padding-top">
                    <div class="section-title mt-4">
                        <h1 style="font-size: 28px; font-weight: bold">Thông tin đơn hàng</h1>
                        <p class="mt-3 mb-3" style="font-size: 20px;">Cảm ơn bạn. Đơn đặt hàng của bạn đã được nhận</p>
                    </div>
                    <div class="woocommerce-order-overview order_details">
                        <?php foreach ($orders['order_detail'] as $k => $row_detail):
                            $total += $row_detail['price'];
                            ?>
                            <div class="row">
                                <div class="col-12 col-sm-6 col-md-1 col-lg-1 mb-3">
                                    <div class="woocommerce-order-overview__order order d-flex flex-column">
                                        ID
                                        <strong><?= $row_detail['order_detail_id'] ?></strong>
                                    </div>
                                </div>

                                <div class="col-12 col-sm-6 col-md-4 col-lg-4 mb-3">
                                    <div class="woocommerce-order-overview__order order d-flex flex-column">
                                        Khóa học
                                        <strong><?= $row_detail['name'] ?></strong>
                                    </div>
                                </div>

                                <div class="col-12 col-sm-6  col-md-3 col-lg-3 mb-3">
                                    <div class="woocommerce-order-overview__order order d-flex flex-column">
                                        Hình thức học
                                        <strong><?= $row_detail['setting_course_type_name'] ?></strong>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-6 col-md-2 col-lg-2 mb-3">
                                    <div class="woocommerce-order-overview__date date d-flex flex-column">
                                        Ngày đặt:
                                        <strong><?= $row_detail['created_at'] ?></strong>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-6 col-md-2 col-lg-2 mb-3">
                                    <div class="woocommerce-order-overview__total total d-flex flex-column">
                                        Tổng tiền:
                                        <strong><?= number_format($row_detail['price']) ?> ₫</strong>
                                    </div>
                                </div>
                            </div>
                            <hr style="opacity:0.1">
                        <?php endforeach; ?>
                        <?php $total = $total - $promo_code_value; ?>
                        <?php $total = ($total < 0) ? 0 : $total; ?>
                    </div>
                </div>
                <div class="order-details">
                    <div class="cart-totals" style="max-width: 100%;">
                        <h3>Thông tin đơn hàng</h3>
                        <ul>
                            <?php foreach ($orders['order_detail'] as $k => $row_detail): ?>
                                <li>
                                    <b>  <?= $row_detail['name'] ?> </b>
                                    <span class="text-danger">1 x <?= number_format($row_detail['price']) ?>₫</span>
                                </li>
                            <?php endforeach; ?>
                            <li>Mã giảm giá <span id="promo_code_value"><?= number_format($promo_code_value) ?></span>
                            </li>
                            <li>Tổng tiền <span class="text-black" id="total_price"
                                                data_total="<?= $total ?>"><b><?= number_format($total) ?>₫</b></span>
                            </li>
                        </ul>
                    </div>
                    <div class="cart-totals" style="margin-top: 40px; max-width: 100%;">
                        <h3>Thông tin chuyển khoản</h3>
                        <ul>
                            <p><img style="width: 100%;max-width: 400px;margin: auto;display: block;" id="imageQr"  src="" ></p>
                        </ul>
                    </div>
                </div>
            </section>
        </div>

    </div><link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.26.2/dist/sweetalert2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        let ws; // khai báo biến toàn cục để các function khác dùng

        document.addEventListener('DOMContentLoaded', function() {
            var customerId = localStorage.getItem('customer_id');
            var total = <?= (float)$total ?>;
            var orderId = '<?= $order_id ?>';
            var addInfo = `SMSK${orderId} WEBLT${customerId}`;
            var src = `https://img.vietqr.io/image/970418-V3CASS123919-compact2.png?amount=${total}&addInfo=${encodeURIComponent(addInfo)}`;

            document.getElementById('imageQr').src = src;
        });

        async function startWS() {
            try {
                // 1. Lấy token từ API CI4
                const userId = localStorage.getItem('customer_id');
                const res = await fetch("<?= DOMAIN_LMS . '/auth/token?site='.SOCKET_SITE.'&role=customer&userId=' ?>" + userId);
                const { token } = await res.json();

                // 2. Kết nối WebSocket
                ws = new WebSocket('<?= SOCKET_URL?>');

                ws.onopen = () => {
                    console.log("✅ WS connected");

                    // --- REGISTER ---
                    ws.send(JSON.stringify({
                        event: "register",
                        site: "<?= SOCKET_SITE?>",
                        type: "customer", // user, customer, teachers
                        id: userId,
                        token
                    }));
                };

                // ws.onmessage = (e) => console.log("<<", e.data);

                ws.onmessage = (e) => {
                    const data = JSON.parse(e.data);

                    if(data.event === 'registered'){
                        console.log('Login thành công uid '+data.uid);
                    }else if(data.event === 'notification'){
                        // console.log(data);
                    }else if (data.event === 'chat') {

                    }else if(data.event === 'broadcast'){
                        // console.log(data);
                    }else if(data.event === 'qr_casso'){
                        Swal.fire({
                            title: "Thanh toán",
                            content: "Cảm ơn bạn đã thanh toán!",
                            confirmButtonText: "OK",
                            icon: "success",
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = "<?= home_url('khoa-hoc') ?>"
                            }
                        });
                    }
                };

                ws.onclose = () => {
                    console.log("❌ Disconnected from server");
                    startWS();
                };
                ws.onerror = (err) => console.error("⚠️ WS error", err);
            } catch (error) {
                console.error("Lỗi khi startWS:", error);
            }
        }

         startWS();
        </script>
    <?php get_footer(); ?>