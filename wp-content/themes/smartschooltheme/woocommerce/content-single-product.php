<?php
/**
 * The template for displaying product content in the single-product.php template
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-single-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 3.6.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

/**
 * Hook: woocommerce_before_single_product.
 *
 * @hooked wc_print_notices - 10
 */
do_action( 'woocommerce_before_single_product' );

if ( post_password_required() ) {
	echo get_the_password_form(); // WPCS: XSS ok.
	return;
}
?>
<div id="product-<?php the_ID(); ?>" <?php wc_product_class( '', $product ); ?>>
	<div class="row">
		<div class="col-lg-9">
			<div class="summary-wrap d-flex flex-wrap justify-content-between">
				<?php woocommerce_show_product_images() ?>
				<div class="summary entry-summary">
					<?php
					/**
					 * Hook: woocommerce_single_product_summary.
					 *
					 * @hooked woocommerce_template_single_title - 5
					 * @hooked woocommerce_template_single_rating - 10
					 * @hooked woocommerce_template_single_price - 10
					 * @hooked woocommerce_template_single_excerpt - 20
					 * @hooked woocommerce_template_single_add_to_cart - 30
					 * @hooked woocommerce_template_single_meta - 40
					 * @hooked woocommerce_template_single_sharing - 50
					 * @hooked WC_Structured_Data::generate_product_data() - 60
					 */
					do_action( 'woocommerce_single_product_summary' );
					woocommerce_template_single_excerpt();
					?>
					<div class="area_action clearfix">
						<a href="javascript:void(0)" class="buy_now">
							<b>Đặt mua ngay</b>
							<span>Giao hàng toàn quốc</span>
						</a>
						<a rel="nofollow" href="javascript:void(0)" class="buy_ins">
							<b>Trả Góp Qua Thẻ</b>
							<span>Visa, Master, JCB</span>
						</a>
					</div>
					<script type="text/javascript">
						jQuery(document).ready(function($) {
							jQuery(document).on('change','.variation_id', function(){	
								$('.variation_id_tragop').val($(this).val());
							});
							$('.buy_ins').click(function(event) {
								$('.variations_form_tragop').trigger("submit");
							});
						});
					</script>
					<form class="variations_form_tragop" action="<?php echo home_url().'/tra-gop'?>" method="get">
						<input type="hidden" name="product_id_tragop" value="<?php echo get_the_ID() ?>">
						<input  name="variation_id_tragop" class="variation_id_tragop" value="0">
					</form>
					<div class="callorder">
						<a rel="nofollow" href=""><svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path fill-rule="evenodd" clip-rule="evenodd" d="M8.03832 1.33349C5.69724 1.32408 3.52337 2.538 2.30674 4.5334C1.08995 6.52905 1.00826 9.0151 2.09144 11.0861L2.21399 11.325C2.26084 11.4128 2.26988 11.5075 2.24273 11.5951C2.0677 12.0576 1.91392 12.5571 1.79121 13.0646L1.77818 13.1739C1.77818 13.6842 2.05045 14.0348 2.59081 14.0228L2.68079 14.012C3.17166 13.9036 3.65508 13.764 4.12808 13.5939C4.19078 13.5781 4.29347 13.5842 4.38615 13.6221L4.84117 13.8796C4.84219 13.8828 4.84296 13.8852 4.84773 13.888L4.87826 13.8986C7.3283 15.1869 10.3205 14.8315 12.3995 13.0053C14.4788 11.1787 15.213 8.26007 14.2447 5.66924C13.2765 3.07868 10.8073 1.35384 8.03832 1.33349ZM7.84466 2.26604L8.0319 2.26311C10.415 2.28123 12.5402 3.76576 13.3733 5.99492C14.2063 8.22383 13.5747 10.7347 11.7856 12.3064L11.6388 12.4311C9.90809 13.852 7.50514 14.1384 5.48813 13.1645L5.29631 13.0684L5.30453 13.0695L5.29239 13.0662L5.01085 12.9046C4.90947 12.8473 4.82905 12.8039 4.76424 12.7727C4.45546 12.6454 4.14203 12.6267 3.84722 12.7078L3.56814 12.8037C3.3837 12.8646 3.20215 12.9196 3.02149 12.9694L2.75811 13.0382L2.69537 13.2833C2.80913 12.8128 2.95169 12.3498 3.12226 11.8968C3.23202 11.5455 3.19845 11.1937 3.03803 10.8935L2.91742 10.6583C1.98385 8.87327 2.05412 6.73463 3.10097 5.01768C4.11525 3.35416 5.90296 2.32159 7.84466 2.26604ZM4.31607 8.00012C4.31607 7.57999 4.65691 7.2397 5.07698 7.2397C5.49704 7.2397 5.83788 7.57999 5.83788 8.00012C5.83788 8.42026 5.49704 8.76055 5.07698 8.76055C4.65691 8.76055 4.31607 8.42026 4.31607 8.00012ZM7.27403 8.00012C7.27403 7.57999 7.61486 7.2397 8.03493 7.2397C8.455 7.2397 8.79584 7.57999 8.79584 8.00012C8.79584 8.42026 8.455 8.76055 8.03493 8.76055C7.61486 8.76055 7.27403 8.42026 7.27403 8.00012ZM10.9928 7.2397C10.5727 7.2397 10.2319 7.57999 10.2319 8.00012C10.2319 8.42026 10.5727 8.76055 10.9928 8.76055C11.4129 8.76055 11.7537 8.42026 11.7537 8.00012C11.7537 7.57999 11.4129 7.2397 10.9928 7.2397Z" fill="#333333"></path>
						</svg> Chat với tư vấn</a> | 
						<a rel="nofollow" href="tel:0924966666"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path fill-rule="evenodd" clip-rule="evenodd" d="M4.31666 1.33575L4.2977 1.33449C3.4198 1.29365 2.18094 2.34923 1.72318 3.11272C1.22091 3.79877 1.21126 4.70984 1.64987 5.76368L1.71902 5.92281C2.87478 8.76916 7.21169 13.1006 10.0469 14.2865C11.1317 14.794 12.0986 14.8033 12.8603 14.2547C13.5301 13.8719 14.6284 12.5979 14.5967 11.6931C14.5665 11.3208 14.3935 11.0169 14.1247 10.7403L14.0591 10.6751L13.8765 10.5063C13.2153 9.91503 12.0705 9.07323 11.7164 8.99881C11.3007 8.91214 11.0188 8.98973 10.5741 9.2349L10.4085 9.32908C10.0923 9.51142 9.97922 9.54261 9.82944 9.48795C8.2475 8.83852 7.13198 7.71742 6.47828 6.1093C6.43578 5.99016 6.4568 5.8861 6.5943 5.63381L6.66674 5.50516C6.96645 4.98172 7.06692 4.68581 6.97252 4.23015L6.95585 4.1711C6.80101 3.72029 5.85195 2.44837 5.325 1.89465L5.24011 1.80876C4.96548 1.53905 4.6635 1.36561 4.31666 1.33575ZM4.24302 2.30932L4.27918 2.31626C4.34245 2.33412 4.41706 2.37793 4.50107 2.45012L4.56226 2.50608L4.67776 2.62767C5.1258 3.12235 5.99379 4.28894 6.0225 4.42844C6.04963 4.55939 6.01963 4.66884 5.87746 4.92676L5.80308 5.05826C5.49001 5.60645 5.39311 5.95992 5.57301 6.45979C6.33244 8.32906 7.63952 9.6427 9.48064 10.398C9.95547 10.5717 10.2921 10.5023 10.769 10.2438L10.9324 10.1515C11.256 9.96443 11.3744 9.92379 11.5187 9.95386C11.6596 9.98348 12.9207 10.93 13.3829 11.3747L13.4369 11.4284C13.5562 11.5512 13.6213 11.6657 13.6284 11.7506C13.6348 11.9491 13.436 12.322 13.0851 12.729C12.8353 13.0188 12.5109 13.315 12.3703 13.4132L12.3367 13.4349C11.8823 13.7593 11.3211 13.7732 10.5791 13.457L10.4378 13.3938C7.87442 12.3212 3.8431 8.32533 2.67878 5.69872L2.60978 5.53638C2.24901 4.73839 2.21907 4.155 2.47812 3.73054L2.53007 3.6528C2.83031 3.15565 3.73515 2.37261 4.18567 2.31234L4.24302 2.30932ZM9.61415 1.49582L9.68007 1.4987C12.2999 1.79112 14.3688 3.86866 14.6633 6.50228C14.6932 6.76998 14.5016 7.01139 14.2354 7.04148C13.9691 7.07157 13.729 6.87895 13.699 6.61125C13.4552 4.43057 11.7422 2.71039 9.57301 2.46827C9.3067 2.43854 9.11478 2.1974 9.14435 1.92966C9.16899 1.70654 9.33966 1.53537 9.54998 1.50171L9.61415 1.49582ZM9.65387 3.80062L9.71933 3.80891C11.0582 4.07129 12.1045 5.12318 12.3655 6.46928C12.4167 6.73369 12.2451 6.98982 11.9821 7.04135C11.7191 7.09289 11.4643 6.92033 11.4131 6.65592C11.2277 5.69977 10.4847 4.95279 9.5337 4.76642C9.2707 4.71488 9.09906 4.45876 9.15032 4.19435C9.19304 3.97401 9.37707 3.81745 9.58943 3.80121L9.65387 3.80062Z" fill="#333333"></path>
						</svg> Gọi cho tư vấn: 0924966666</a>
					</div>
				</div>
			</div>
			<div class="single-gall-box bg-white p-2 mt-3">
				<div class="title-gall singlepro_gall_title"><?php echo _opt('singlepro_gall_title') ?></div>
				<div class="gall-row">
				<div class="swiper-container">
				<div class="swiper-wrapper">
					<?php for ($i=1; $i <=_opt('singlepro_gall_num') ; $i++) { ?>
						<div class="swiper-slide">
							<a class="fancybox_wrap" data-fancybox="<?php the_ID() ?>" data-caption="" href="<?php echo _opt('singlepro_gall_img_'.$i) ?>" >
								<img src="<?php echo _opt('singlepro_gall_img_'.$i) ?>">
							</a>
						</div>
					<?php } ?>
				</div>
				<div class="swiper-button-next swiper-button-white"></div>
				<div class="swiper-button-prev swiper-button-white"></div>
				</div>
				</div>
				<script>
				jQuery(document).ready(function($) {
					var swiper = new Swiper('.single-gall-box  .swiper-container', {
						slidesPerView: 4,
						spaceBetween: 20,
						loop:true,
						speed: 500,
						breakpoints: {
							500: {slidesPerView: 1, spaceBetween: 10,},
							768: {slidesPerView: 2, spaceBetween: 10,},
							990: {slidesPerView: 3, spaceBetween: 10,},
						},
						pagination: {
							el: '.single-gall-box .swiper-pagination',
							clickable: true,
						},
						navigation: { 
							nextEl: '.single-gall-box .swiper-button-next', 
							prevEl: '.single-gall-box .swiper-button-prev',
						},
					});
				});
			</script>
			</div>
			<?php if(get_the_content()){ ?>
				<div class="main-content-product bg-white p-4 mt-3">
					<div class="noidung_cap1">
						<?php the_content(); ?>
					</div>
					<p class="xemthem_cap1"><a href="javascript:void(0)"><?php _e('Đọc thêm','hvg'); ?></a></p>
				</div>
			<?php } ?>
			<div class="bg-white bg-white p-4 mt-3">
				<?php comments_template();  ?>
			</div>
		</div>
		<div class="col-lg-3">
			<div class="policy bg-white p-2 mb-2">
				<?php echo get_field('thong_tin_san_pham'); ?>
			</div>
			<?php $tableparameters = get_field('thong_so_san_pham');
			if($tableparameters){
			 ?>
			<div class="tableparameter singlepro-block bg-white p-2 mb-2" >
			 	<h2><?php _e( 'Thông số sản phẩm', 'hvg' ) ?></h2>
			 	<ul class="parameter" >
			 		<?php foreach ($tableparameters as $itemtp) { ?>
			 			<li class="pro">
			 				<span><?php echo $itemtp['tieu_de'] ?></span>
			 				<span><?php echo $itemtp['mo_ta'] ?></span>
			 			</li>
			 		<?php } ?>

			 	</ul>
			 	<?php if(count($tableparameters)>=10){ ?>
			 		<div class="viewparameterfull" data-fancybox="" data-src="#tableparameter"><?php _e( 'Xem chi tiết', 'hvg' ) ?></div>
			 	<?php } ?>
			 	<div class="tableparameter singlepro-block bg-white p-2 mb-2" id="tableparameter" >
			 		<h2><?php the_title() ?></h2>
			 		<ul class="parameter" >
			 			<?php foreach ($tableparameters as $itemtp) { ?>
			 				<li class="pro">
			 					<span><?php echo $itemtp['tieu_de'] ?></span>
			 					<span><?php echo $itemtp['mo_ta'] ?></span>
			 				</li>
			 			<?php } ?>
			 		</ul>
			 	</div>
			</div>
			<?php } ?>
			<div class="singlepro-postnew singlepro-block bg-white p-2 mb-2">
				<h2><?php _e( 'Sản phẩm tương tự', 'hvg' ) ?></h2>
				<div class="singlepro-block-content block-sp-content">
					<?php 
					$args = array(
						'post_type'=>'product',
						'posts_per_page' => 5,
						'post_status' => array('publish'),
						'orderby'	=> 'date',
						'order'                => 'desc',
						'post__not_in' => array(get_the_ID()),
						'tax_query' => array(
							array(
								'taxonomy' => 'product_cat',
								'field' => 'id',
								'terms'	=> "",
							)
						),
					);
					$categories = get_the_terms(get_the_ID(),'product_cat');
					if ($categories){
						$category_ids = array();
						foreach($categories as $individual_category){
						 $category_ids[] = $individual_category->term_id;
						}	
						// 
						$args["tax_query"][0]["terms"] = $category_ids;
					}
					$loop = new WP_Query($args);
					if ( $loop-> have_posts() ):
						while ($loop-> have_posts() ) : $loop->the_post(); ?>
							<div class="product-item-nb">
								<a href="<?php echo get_permalink(); ?>">
									<div class="product-item-img">
										<?php if(has_post_thumbnail()): ?>								
											<?php echo get_the_post_thumbnail(get_the_ID(),'full');?>
										<?php else: 
											$args = array('post_type' => 'attachment','numberposts' => 5,'post_parent' => get_the_ID());
											$attachments = get_posts( $args );
											if( $attachments ){
												foreach( $attachments as $attachment ) {
													echo wp_get_attachment_image( $attachment->ID, 'full' );
													break;
												}
											}else{
												echo '<img src="'.get_bloginfo('template_url').'/css/images/no-preview-400x400.jpg" alt="no-images" >';
											}
										endif;
										?>
									</div>
									<div class="product-item-content">
										<h3><?php the_title(); ?></h3> 
										<div class="product-price">
											<?php 
											global $product; ?>
											<?php if ( $price_html = $product->get_price_html() ) { ?>
												<span class="price"><?php echo $price_html; ?></span>
											<?php }else{?>
												<span class="price"><?php _e( 'Liên hệ', 'keyweb') ?></span>
											<?php } ?>
										</div>
									</div>
								</a>
							</div>
						<?php endwhile; endif; wp_reset_postdata();?>
					</div>
				</div>
			<div class="singlepro-postnew singlepro-block bg-white p-2 mb-2">
				<h2>
					<?php _e( 'Tin tức mới nhất', 'hvg' ) ?>
				</h2>
				<?php $args = array('post_type'=>'post','posts_per_page' => 6, 'order' => 'DESC', 'orderby' => 'date');
				$post_sliebar = new WP_Query($args);
				if ($post_sliebar->have_posts()) : ?>
					<div class="singlepro-block-content">
						<?php while ($post_sliebar->have_posts()) : $post_sliebar->the_post(); ?>
							<div class="item-post">
								<a href="<?php the_permalink(); ?>">
									<div class="item-images">
										<?php if (has_post_thumbnail()) : ?>
											<img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'thumbnail'); ?>" title="<?php the_title(); ?>" alt="<?php the_title(); ?>" />
										<?php else : ?>
											<img src="<?php echo get_template_directory_uri() . '/css/images/no-preview-100x100.jpg'; ?>" alt="no-images">
										<?php endif ?>
									</div>
									<div class="item-detail">
										<span class="title"><?php the_title(); ?></span>
										<div class="getPostViews">
											<span><?php echo getPostViews(get_the_ID()); ?> <?php _e( 'lượt xem','hvg' ) ?></span>
										</div>
									</div>
								</a>
							</div>
						<?php endwhile; ?>
					</div>
				<?php endif; wp_reset_postdata();  ?>
			</div>
		</div>
</div>

<script type="text/javascript">
	jQuery(document).ready(function($) {
		$('.buy_now').click(function(event) {
			$('.single_add_to_cart_button').trigger('click');
		});
	});
</script>
<?php do_action( 'woocommerce_after_single_product' ); ?>
