<div class="sidebar-one">
	<div class="control-sidebar"><i class="sidebar-fa fa fa-align-right"></i></div>
	<script>
		setTimeout(function(){
			jQuery('.sidebar-one .control-sidebar').on('click', function(){
				if(jQuery(this).is('.active')) {
					jQuery(this).removeClass('active');
					jQuery(this).parent().animate({right:'-300px'},350);
				}else {
					jQuery(this).addClass('active');
					jQuery(this).parent().animate({right:'0'},350);
				}
			});
		},1000);
	</script>
	<div class="sidebar-content">
		<?php if(is_category()): ?>
		<div class="block-sidebar category-post sb-post-bv">
			<div class="heading_box posts_xn_title"><span><?php _e( 'Bạn đọc xem nhiều', 'hvg' ) ?></span></div>
			<div class="block-content">
				<?php $args = array('posts_per_page' => 5, 'meta_key' => 'post_views_count', 'orderby' => 'meta_value_num', 'order' => 'DESC');
				$post_sliebar = new WP_Query($args);
				if ($post_sliebar->have_posts()) : ?>
					<div class="block-content">
						<?php $i=1; ?>
						<?php while ($post_sliebar->have_posts()) : $post_sliebar->the_post(); ?>
							<div class="item-postxn">
								<a href="<?php the_permalink(); ?>">
									<div class="item-stt">
										<span><?php echo $i; ?></span>
									</div>
									<div class="item-detail">
										<span class="title"><?php the_title(); ?></span>
										<span class="morecom">• <?php echo getPostViews(get_the_ID()); ?> <?php _e( 'lượt xem','hvg' ) ?></span>
									</div>
								</a>
							</div>
							<?php $i++; ?>
						<?php endwhile; ?>
					</div>
				<?php endif; wp_reset_postdata();  ?>
			</div>
		</div>
		<div class="block-sidebar category-post sb-post-new">
			<div class="heading_box posts_new_title"><span><?php _e( 'Tin mới', 'hvg' ) ?></span></div>
			<div class="block-content block-post-news">
				<?php
				global $post;
				$args = array( 'posts_per_page' => 5,'order' => 'DESC','orderby' => 'date');
				$post_sliebar = get_posts( $args );
				?>
				<?php foreach($post_sliebar as $post) :  ?>
					<?php setup_postdata($post); ?>
					<?php get_template_part('content-post-grid') ?>
				<?php endforeach; wp_reset_postdata(); ?>
			</div>
		</div>
	<?php elseif(is_page()): ?>
		<div class="sidebar_menu-wrap">
		<?php wp_nav_menu(array('theme_location' => 'sidebar_menu', 'container' => 'false', 'menu_id' => 'sidebar_menu', 'menu_class' => 'menu')); ?>
	<?php endif; ?>
		</div>
	</div>
</div>