<?php
function mytheme_add_woocommerce_support() {add_theme_support( 'woocommerce' );} add_action( 'after_setup_theme', 'mytheme_add_woocommerce_support' ); // Bật hỗ trợ woocommerce
// Đoạn này ko xóa---------------->
include_once( ABSPATH . 'wp-admin/includes/plugin.php' );
function _opt($bien){
	return get_theme_mod($bien);
}
// 
require_once 'functions_hvg.php';
require_once 'lib/customizer/dropdown-category.php';
// 
$opt_files = glob(get_stylesheet_directory()."/option/*.php");
foreach ($opt_files as $opt_file) {
	require_once 'option/'.basename($opt_file).'';
}
function nd_enqueue_scripts_styles() {	
	$files = glob(get_stylesheet_directory()."/css/*.css");
	$i=1;
	foreach ($files as $file) {
		wp_enqueue_style( 'main-style-'.$i,  get_stylesheet_directory_uri()."/css/".basename($file),array(),time());
		$i++;
	}
	wp_enqueue_script( 'customize-js', get_template_directory_uri() . '/js/customize-js.js', array('jquery'), time());
	wp_enqueue_style( 'bily-style', get_template_directory_uri() . '/style.css', array(), wp_get_theme()->get( 'Version' ) );
	wp_enqueue_script( 'nd_script_swiper', get_stylesheet_directory_uri() . '/lib/swiper/nd-swiper.js', array( 'jquery' ), '1.0', true );
	wp_register_style( 'nd_swiper', get_template_directory_uri() . '/lib/swiper/nd-swiper.css', 'all' );
	wp_enqueue_style( 'nd_swiper' );

	wp_enqueue_script( 'nd_script_fancybox', get_stylesheet_directory_uri() . '/lib/fancybox/fancybox.min.js', array( 'jquery' ), '1.0', true );
	wp_register_style( 'nd_fancybox', get_template_directory_uri() . '/lib/fancybox/fancybox.min.css', 'all' );
	wp_enqueue_style( 'nd_fancybox' );
		// 
	wp_enqueue_script( 'nd_script_wow', get_stylesheet_directory_uri() . '/lib/wow/wow.min.js', array( 'jquery' ), '1.0', true );
	wp_register_style( 'wow-css', get_template_directory_uri() . '/lib/wow/animate.css', 'all' );
	wp_enqueue_style( 'wow-css' );
	// wp_register_style( 'font-awesome-css', get_template_directory_uri() . '/lib/font-awesome-4.7.0/css/font-awesome.min.css', 'all' );
	// wp_enqueue_style( 'font-awesome-css' );
	// wp_register_style( 'font-awesome-css', get_template_directory_uri() . '/lib/font-awesome-4.7.0/css/font-awesome.min.css', 'all' );
	// wp_enqueue_style( 'font-awesome-css' );
}
add_action( 'wp_enqueue_scripts', 'nd_enqueue_scripts_styles' );
// Hết đoạn ko xóa----------------|
// Cấm xóa các trang mặc định
function modify_trash_actions( $actions, $post ) {
	$arr = array(3,6,7,8,9,18,16); // lấy danh sách các mảng trang thuộc post type page cần loại bỏ phần thùng rác (xóa bỏ). 3,6,7,8,9 là các page woocommerce
	if ( $post->post_type == "page" ) // Kiểm tra post type.
	foreach ($arr as $key => $value) {
			if ($post->ID==$value) { // Kiểm tra ID page có đúng với mảng nhập vào hay không.
				unset( $actions['trash'] ); // Loại bỏ phần thùng rác hay loại  bỏ phần (xóa bỏ).
				unset($actions['delete']);
			}
		}
	return $actions; // Trả về action.
}
add_filter( 'page_row_actions', 'modify_trash_actions', 10, 2 ); // Thay đổi action thông qua filter page_row_actions

// Khai báo thêm menu
add_action( 'init', 'register_my_menus' );
function register_my_menus(){
	register_nav_menus(
		array(
			'menu_loai_san_pham' => 'Menu Loại Sản Phẩm',
			'menu_loai_du_an' => 'Menu Loại Dự Án',
			'menu_chuyen_muc' => 'Menu Chuyên Mục',
			'footer_menu_1' => 'Menu Footer 1',
			'footer_menu_2' => 'Menu Footer 2',
		)
	);
}
// Register Custom Post Type
function custom_post_type() {

	// $labels_td = array(
	// 	'name'                  => __( 'Tuyển dụng'),
	// 	'singular_name'         => __( 'Tuyển dụng'),
	// 	'menu_name'             => __( 'Tuyển dụng'),
	// );
	// $args_td = array(
	// 	'label'                 => __( 'Tuyển dụng' ),
	// 	'labels'                => $labels_td,
	// 	'supports'              => array( 'title','thumbnail','excerpt','editor'),
	// 	'public'                => true,
	// 	'show_ui'               => true,
	// 	'show_in_menu'          => true,
	// 	'menu_position'         => 5,
	// 	'has_archive'			=> true,
	// 	'menu_icon' => 'dashicons-list-view',
	// 	'show_in_admin_bar'     => true,
	// 	'show_in_nav_menus'     => true,
	// 	'publicly_queryable'    => true,
	// 	'capability_type'       => 'post',
	// );
	// register_post_type( 'tuyen_dung', $args_td );
	// 
	add_theme_support('post-thumbnails');

}
add_action( 'init', 'custom_post_type', 0 );
// 
function tao_taxonomy() {
// Tạo taxonomy loại dự án
	// $loai_duan = array(
	// 	'name' => 'Loại dự án',
	// 	'singular' => 'Loại dự án',
	// 	'menu_name' => 'Loại dự án'
	// ); 
	// $args_loai_duan = array(
	// 	'labels'                     => $loai_duan,
	// 	'hierarchical'               => true,
	// 	'public'                     => true,
	// 	'show_ui'                    => true,
	// 	'show_admin_column'          => true,
	// 	'show_in_nav_menus'          => true,
	// 	'show_tagcloud'              => true,
	// );
	// register_taxonomy('loai_duan', 'du_an', $args_loai_duan);
}
// Hook into the 'init' action
add_action( 'init', 'tao_taxonomy', 0 );

//Xóa archive_title
add_filter( 'get_the_archive_title', function ($title) {    
	if ( is_category() ) {    
		$title = single_cat_title( '', false );    
	} elseif ( is_tag() ) {    
		$title = single_tag_title( '', false );    
	} elseif ( is_author() ) {    
		$title = '<span class="vcard">' . get_the_author() . '</span>' ;    
            } elseif ( is_tax() ) { //for custom post types
            	$title = sprintf( __( '%1$s' ), single_term_title( '', false ) );
            } elseif (is_post_type_archive()) {
            	$title = post_type_archive_title( '', false );
            }
            return $title;    
        });

// Lấy danh mục dịch vụ chính
function custom_cat_main($cat)
{
    global $post;
    if (!is_admin()) {
        $primary_term_id = yoast_get_primary_term_id($cat, $post->ID);
        if ($primary_term_id) {
            $terms_ = get_term_by('id', $primary_term_id, $cat);
        } else {
            $terms_ = !empty(get_the_terms($post->ID, $cat)) ? get_the_terms($post->ID, $cat)[0] : "";
        }
    }
    return $terms_;
}



/**
* Classic Editor.
*/
add_filter('use_block_editor_for_post', '__return_false');
// 
function prefix_tinymce_toolbar( $args ) {
    $args['fontsize_formats'] = "8px 10px 12px 13px 14px 15px 16px 18px 20px 22px 24px 28px 32px 36px 48px 60px 72px 96px";
    return $args;
}
add_filter( 'tiny_mce_before_init', 'prefix_tinymce_toolbar' );
///////////

//Xóa archive_title
add_filter( 'get_the_archive_title', function ($title) {    
	if ( is_category() ) {    
		$title = single_cat_title( '', false );    
	} elseif ( is_tag() ) {    
		$title = single_tag_title( '', false );    
	} elseif ( is_author() ) {    
		$title = '<span class="vcard">' . get_the_author() . '</span>' ;    
            } elseif ( is_tax() ) { //for custom post types
            	$title = sprintf( __( '%1$s' ), single_term_title( '', false ) );
            } elseif (is_post_type_archive()) {
            	$title = post_type_archive_title( '', false );
            }
            return $title;    
        });

add_filter('wpseo_opengraph_title', 'custom_og_title', 10, 1);
function custom_og_title($title) {
    if (is_post_type_archive('phan_mem')) {
        // Xóa chữ "Lưu trữ: " khỏi tiêu đề
        $title = str_replace('Lưu trữ', '', $title);
    }
    return $title;
}

// /////////////////////
define('DOMAIN_LMS', 'https://lms.smartschool.vn');
//
function custom_filter_wpcf7_is_tel( $result, $tel ) {
    $result = preg_match( '/^0\d{9,10}$/', $tel );
    return $result;
}
add_filter( 'wpcf7_is_tel', 'custom_filter_wpcf7_is_tel', 10, 2 );
// 
add_action('wpcf7_mail_sent','save_my_form_data_to_my_cpt');
add_action('wpcf7_mail_failed','save_my_form_data_to_my_cpt');
function save_my_form_data_to_my_cpt($contact_form){
	$submission = WPCF7_Submission::get_instance();
	if (!$submission){
		return;
	}
// 
	$form = $submission->get_contact_form();
	$posted_data = $submission->get_posted_data();

	if($form->id()=='153'){
		$endpoint = DOMAIN_LMS.'/api/register_contact';
		$token = 'ARES@1234';
	}elseif($form->id()=='79'){
		$endpoint = DOMAIN_LMS.'/api/register_contact';
		$token = 'ARES@1234';
	}elseif($form->id()=='167'){
		$endpoint = DOMAIN_LMS.'/api/register_course';
		$token = 'ARES@1234';
	}else{
	}


	$body = wp_json_encode( $posted_data );

	$options = [
		'body'        => $body,
		'headers'     => [
			'Content-Type' => 'application/json',
			'Token'     => $token,
		],
		'timeout'     => 60,
		'redirection' => 5,
		'blocking'    => true,
		'httpversion' => '1.0',
		'sslverify'   => false,
		'data_format' => 'body',
	];

	wp_remote_post( $endpoint, $options );

	return;
}

function callAPI($method, $url, $data = false, $headers = [])
{
    $curl = curl_init();

    switch (strtoupper($method)) {
        case "POST":
            curl_setopt($curl, CURLOPT_POST, 1);
            if ($data) {
                curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
            }
            break;
        case "PUT":
            curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "PUT");
            if ($data) {
                curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
            }
            break;
        case "DELETE":
            curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "DELETE");
            if ($data) {
                curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
            }
            break;
        case "GET":
            if ($data) {
                $url = sprintf("%s?%s", $url, http_build_query($data));
            }
            break;
        default:
            throw new Exception("Invalid HTTP method: " . $method);
    }

    // Set URL
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);

    // Set headers
    $defaultHeaders = [
        'Content-Type: application/json',
    ];
    curl_setopt($curl, CURLOPT_HTTPHEADER, array_merge($defaultHeaders, $headers));

    // Execute request
    $result = curl_exec($curl);

    // Check for errors
    if (curl_errno($curl)) {
        throw new Exception('cURL Error: ' . curl_error($curl));
    }

    // Get HTTP response code
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

    // Close cURL session
    curl_close($curl);

    return [
        'status_code' => $httpCode,
        'response' => json_decode($result, true)
    ];
}

// Đăng ký quy tắc tái viết cho trang động
function custom_rewrite_rule1() {
    add_rewrite_rule('^chi-tiet-khoa-hoc/([a-zA-Z0-9_-]+)-([0-9]+)$','index.php?pagename=chi-tiet-khoa-hoc&slug=$matches[1]&id=$matches[2]','top');
}
add_action('init', 'custom_rewrite_rule1');

// Thêm tham số tùy chỉnh 'custom_param' cho trang 'news'
function custom_query_vars($query_vars) {
    $query_vars[] = 'slug';
    $query_vars[] = 'id';
    return $query_vars;
}
add_filter('query_vars', 'custom_query_vars');

function redirectTo($path) {
    header('Location: ' . home_url() . $path);
    exit();
}

function checkItemInCart($id, $cart = [], $course_type_id){
    if (array_key_exists($id , $cart)){
        if ($_SESSION['cart'][$id]['course_type_id'] == $course_type_id){
            return true;
        }
        return false;
    }
    return false;
};

?>