
<?php
ob_start();
session_start();
$carts = (isset($_SESSION['cart'])) ? $_SESSION['cart'] : [];
?>
<?php define('SOCKET_SITE', 'smartschool') ?>
<?php define('SOCKET_URL', 'wss://ws.hvgcloud.net') ?>
<?php define('DOMAIN_LMS', 'https://lms.smartschool.vn') ?>
<?php
/**
 * The header for our theme.
 *
 * Displays all of the <head> section and everything up till <div id="content">
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<?php if( !is_single() && _opt('header_logo') != "" ): ?>
	    <meta property="og:image" content="<?php echo _opt('header_logo'); ?>"/>
	<?php endif; ?>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<meta name="viewport" content="width=device-width" />
	<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>" />
	<title><?php is_front_page() ? _e('Trang chủ') : wp_title(''); ?> | <?php bloginfo('name'); ?></title>
	<!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
	<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.0.1/css/bootstrap.min.css" rel="stylesheet">
	
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
	<!--  -->
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<!--  -->
	<header class="full-row full-header">
		<?php if(is_home()||is_front_page()): ?>
			<h1 style="display: none;"><?php echo bloginfo('name') ?></h1>
		<?php endif ?>
		<div class="inner-header container">
			<div class="header-wrap d-flex align-items-center flex-wrap justify-content-between position-relative">
				<div class="header-logo header_logo">
					<?php
					if(_opt('header_logo')){
						$src_logo = _opt('header_logo');
					}else{
						$src_logo = get_template_directory_uri().'/css/images/no-logo.png';
					}
					?>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" title="<?php echo esc_attr(bloginfo('name')); ?>">
						<img class="site-logo" src="<?php echo $src_logo; ?>" title="<?php echo esc_attr(bloginfo('name')); ?>" alt="<?php echo esc_attr(bloginfo('name')); ?>" />
					</a>
				</div>
				<div class="main-menu">
					<?php wp_nav_menu( array( 'theme_location' => 'max_mega_menu_1' ) ); ?>
				</div>
				<div class="header-right d-flex align-items-center">
					<div class="header-tools d-flex align-items-center">
					<?php if(isset($_COOKIE['remember_me_customer'])) { ?>
						<a href="<?= DOMAIN_LMS.'/dang-nhap' ?>"><img src="<?= get_template_directory_uri().'/css/images/user-icon1.svg' ?>" alt="icon"><span class="d-none d-md-block">Xin chào, <?= $_COOKIE['full_name'] ?></span></a>
					<?php }else{ ?>
						<a href="<?= DOMAIN_LMS.'/dang-nhap' ?>"><img src="<?= get_template_directory_uri().'/css/images/user-icon1.svg' ?>" alt="icon"><span class="d-none d-md-block">Đăng ký/ Đăng nhập</span></a>
					<?php } ?>
					<a href="<?= home_url() ?>/gio-hang/"><img src="<?= get_template_directory_uri().'/css/images/cart-icon.svg' ?>" alt="icon"><span class="numCart"><?= count($carts) ?></span> Giỏ hàng</a>
					
					</div>
					<div class="header-contact ms-lg-5 ms-xl-3 d-none d-lg-block">
					<a href="<?= _opt('header_btn_link') ?>" class="btn btn-hvg d-none d-lg-inline-flex"><?= _opt('header_btn')  ?></a>
				</div>
				</div>
			</div>
		</div>
	</header>
<script type='text/javascript'>
let customerId = localStorage.getItem('customer_id');
if (!customerId) {
    customerId = Date.now() + randomString(4);
    localStorage.setItem('customer_id', customerId);
}
function randomString(length) {
    const chars = '0123456789';
    let result = '';
    for (let i = 0; i < length; i++) {
        result += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    return result;
}
jQuery(document).ready(function($) {

	jQuery(window).scroll(function() {


        if (jQuery(this).scrollTop()>80) {
			jQuery('.full-header').addClass('sticky');
		} 
		if (jQuery(this).scrollTop()<40){
			jQuery('.full-header').removeClass('sticky');
		}
	});
});
</script>
