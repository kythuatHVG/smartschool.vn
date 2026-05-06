<?php 

add_action('all_admin_notices','custum_admin_hvg');
function custum_admin_hvg()
{
    $screen = get_current_screen();
    if ($screen -> id == "dashboard") {
    ?>
        <style type="text/css">
            .hvg-admin-header {
                max-width: 442px;
                background-color: #fff;
                padding: 10px;
                border: 1;
                position: relative;
                min-width: 255px;
                border: 1px solid #c3c4c7;
                box-shadow: 0 1px 1px rgba(0,0,0,.04);
                background: #fff;
                margin-top: 10px;
                color: #333;
            }
            .hvg-admin-header img {
                width: 32px;
                height: 32px;
                object-fit: contain;
            }
            .mxh-icon a {
                display: inline-flex;
                background-color: #fff;
                width: 36px;
                height: 36px;
                justify-content: center;
                align-items: center;
                line-height: 36px;
                margin-right: 10px;
            }
        </style>
        <div class="hvg-admin-header">
            <div><b>Trân trọng cảm ơn quý khách hàng đã sử dụng dịch vụ của chúng tôi!</b><br>
                Hệ thống phát triển bởi: <b>Công ty TNHH Đầu tư và công nghệ Hoàng Vũ</b><br>
                Địa chỉ:<b> 33 Trung Kính, Cầu Giấy, Hà Nội</b><br>
                <p></p>
                <em>Thông tin hỗ trợ khách hàng:</em><br>
                <b>Hotline:</b> <a style="color: red;" href="tel:0886 033 487">0886 033 487</a> - <b>Email:</b><a style="color: red;" href="mailto:hotro@hoangvugroup.net"> hotro@hoangvugroup.net</a>
            </div>
            <p></p>
            <div class="mxh-icon">
                <a target="_blank" href="https://www.facebook.com/HVG.Thiet.Ke.Website/"><img src="https://hvg.edu.vn/wp-content/themes/hvetheme/css/images/facebook.png" alt=""></a>
                <a target="_blank" href="https://zalo.me/253567364583486338"><img src="https://hvg.edu.vn/wp-content/themes/hvetheme/css/images/zalo.png" alt=""></a>
            </div>
        </div>
    <?php
    }
}
?>