<?php
/**
 * The Template for displaying product archives, including the main shop page which is a post type archive
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/archive-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 3.4.0
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

/**
 * Hook: woocommerce_before_main_content.
 *
 * @hooked woocommerce_output_content_wrapper - 10 (outputs opening divs for the content)
 * @hooked woocommerce_breadcrumb - 20
 * @hooked WC_Structured_Data::generate_website_data() - 30
 */
do_action( 'woocommerce_before_main_content' );

?>
<?php if(is_product_category()): ?>
<div class="">
	 <?php 
	 $tax = get_queried_object();
	 $parent_id = get_queried_object()->parent;
	 $args_check = array( 
	 	'hide_empty' => 0,
	 	'taxonomy'=>$tax->taxonomy,
	 	'parent' => $tax->term_id,
	 ); 
	 $cates_check = get_categories( $args_check ); 
	 if($cates_check){
	 	$args = array( 
	 		'hide_empty' => 0,
	 		'taxonomy'=>$tax->taxonomy,
	 		'orderby' => 'id',
	 		'order'  => 'DESC',
	 		'parent' => $tax->term_id,
	 	);
	 }else{
	 	$args = array( 
	 		'hide_empty' => 0,
	 		'taxonomy'=>$tax->taxonomy,
	 		'orderby' => 'id',
	 		'order'  => 'DESC',
	 		'parent' => $parent_id,
	 	); 
	 }
	 $cates = get_categories( $args ); 

	 if($parent_id==0){
	 	$urlAll = "";
	 }else{
	 	$urlAll = get_term_link(get_term_by('id',$parent_id,$tax->taxonomy)->slug,$tax->taxonomy);
	 }
	 ?>
	<div class="category-list">
		<?php if($cates_check){ ?>
		<?php }else{

		} ?>
		<a class="item-tax" href="<?php echo $urlAll ?>">	
			<span><?php _e('Tất cả','hvg') ?></span>
		</a>
		<?php foreach ( $cates as $cate ) { 
			?>
			<a class="item-tax" href="<?php echo get_term_link($cate->slug,$tax->taxonomy); ?>">	
				<span><?php echo $cate->name; ?></span>
			</a>
		<?php } ?>
	</div>
</div>
<header class="woocommerce-products-header">
	<div class="archive-product-header">
	<?php if ( apply_filters( 'woocommerce_show_page_title', true ) ) : ?>
		<h1 class="woocommerce-products-header__title page-title"><?php woocommerce_page_title(); ?></h1>
	<?php endif; ?>
	<div class="baner_product">
		<div class="row align-items-center">
			<div class="col-md-4">
				<?php 
				$thumbnail_id = get_term_meta( get_queried_object()->term_id, 'thumbnail_id', true );
				$image = wp_get_attachment_url( $thumbnail_id ); 
				if($image):
					?>
					<img src="<?php echo $image; ?>" alt="<?php woocommerce_page_title(); ?>">
				<?php endif ?>
			</div>
			<div class="col-md-8">
				<?php 
				$urlbanner = get_field('banner_danh_muc_sp',get_queried_object());
				if($urlbanner):
					?>
					<img src="<?php echo $urlbanner ?>" alt="<?php woocommerce_page_title(); ?>">
				<?php endif ?>
			</div>
		</div>
	</div>

	<?php
	/**
	 * Hook: woocommerce_archive_description.
	 *
	 * @hooked woocommerce_taxonomy_archive_description - 10
	 * @hooked woocommerce_	product_archive_description - 10
	 */
	//do_action( 'woocommerce_archive_description' );
	?>
	</div>
</header>
<div class="filter_pro filter_showall mb-3">
	<?php echo do_shortcode('[yith_wcan_filters slug="default-preset"]') ?>
	<?php //dynamic_sidebar( 'hvg_filter' ); ?>
	<div class="block-filter">
		<?php 
		$orderby="";
		if(isset($_GET['orderby'])){
			$orderby = $_GET['orderby'];
		} ?>
		<div class="heading_filter">Sắp xếp</div>
		<div class="fsub_sortprice">
			<a data_sort="date" <?php selected( $orderby, 'date' ); ?>>Sản phẩm Mới</a>
			<a data_sort="popularity" <?php selected( $orderby, 'popularity' ); ?>>Sản phẩm Bán chạy</a>
			<a data_sort="rating" <?php selected( $orderby, 'rating' ); ?>>Sản phẩm nổi bật</a>
			<a data_sort="price" <?php selected( $orderby, 'price' ); ?>> Giá từ thấp đến cao</a>
			<a data_sort="price-desc" <?php selected( $orderby, 'price-desc' ); ?>> Giá từ cao đến thấp</a>
		</div>
	</div>
</div>
<?php endif ?>
<script type="text/javascript">
	jQuery(document).ready(function($) {
		$('.fsub_sortprice a').click(function(event) {
			event.preventDefault();
			var dataSort = $(this).attr('data_sort');
			$('.orderby option').removeAttr('selected');
			$('.orderby').find('option[value="'+dataSort+'"]').attr('selected','selected');
			setTimeout(function() {
				$('.woocommerce-ordering').trigger("submit");
			},500);
		});
	});
</script>
<?php

if ( woocommerce_product_loop() ) {

	/**
	 * Hook: woocommerce_before_shop_loop.
	 *
	 * @hooked woocommerce_output_all_notices - 10
	 * @hooked woocommerce_result_count - 20
	 * @hooked woocommerce_catalog_ordering - 30
	 */
	do_action( 'woocommerce_before_shop_loop' );

	woocommerce_product_loop_start();

	if ( wc_get_loop_prop( 'total' ) ) {
		while ( have_posts() ) {
			the_post();

			/**
			 * Hook: woocommerce_shop_loop.
			 */
			do_action( 'woocommerce_shop_loop' );

			wc_get_template_part( 'content', 'product' );
		}
	}

	woocommerce_product_loop_end();

	/**
	 * Hook: woocommerce_after_shop_loop.
	 *
	 * @hooked woocommerce_pagination - 10
	 */
	do_action( 'woocommerce_after_shop_loop' );

} else {
	/**
	 * Hook: woocommerce_no_products_found.
	 *
	 * @hooked wc_no_products_found - 10
	 */
	do_action( 'woocommerce_no_products_found' );
}

do_action( 'woocommerce_archive_description' );
/**
 * Hook: woocommerce_after_main_content.
 *
 * @hooked woocommerce_output_content_wrapper_end - 10 (outputs closing divs for the content)
 */
do_action( 'woocommerce_after_main_content' );



/**
 * Hook: woocommerce_sidebar.
 *
 * @hooked woocommerce_get_sidebar - 10
 */
//do_action( 'woocommerce_sidebar' );

get_footer( 'shop' );
