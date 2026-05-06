<?php // File này cho các trang, category, achive, tag ?>
<?php get_header(); ?>
<div class="full-row full-head-page">
	<img src="<?= _opt('head_post_bg')  ?>" alt="<?= bloginfo('name') ?>">
	<div class="head-page-wrap position-absolute top-0 left-0 d-flex align-items-center w-100 h-100 text-center">
		<div class="container">
			<h2 class="head_post_title head-page-title"><?= _opt('head_post_title')  ?></h2>
			<p class="desc"><?= _opt('head_post_desc') ?></p>
		</div>
	</div>
</div>
<div class="full-row full-content">
	<div class="category-wrap">
		<div id="primary" class="inner-content">
			<main id="main" class="content-wrap content-post-wrap" role="main">
				<div class="blogs-cat-menu">
					<div class="container">
						<?php wp_nav_menu(array('theme_location' => 'menu_chuyen_muc', 'container' => 'false', 'menu_id' => 'menu_chuyen_muc', 'menu_class' => 'menu')); ?>
					</div>
				</div>
				<div class="blog_area blog_area_archive pt-md-5 pt-3 pb-md-5 pb-3" style="background-color:#F8F7F6">
					<div class="container">
						<?php the_archive_title( '<h1 class="archive-heading titledetail ">', '</h1>' ); ?>
						<?php if(have_posts()){ ?>
							<div class="container">
								<div class="entry-content list-post-cat">
									<div class="row">
										<?php 
										while ( have_posts() ) : the_post(); 
											?>
											<div class="col-lg-4">
												<?php get_template_part('content-post') ?>
											</div>
										<?php endwhile; ?>
									</div>
								</div>
							</div>
							<?php
							the_posts_pagination( array(
								'mid_size'  => 1,
								'prev_text' => __( '<img src="'.get_template_directory_uri().'/css/images/iconPostLeft.png">', 'hvg' ),
								'next_text' => __( '<img src="'.get_template_directory_uri().'/css/images/iconPostRight.png">', 'hvg' ),
							) );
						}else{
							echo 'No post';
						}
						?>
					</div>
				</div>
			</main>
		</div>
	</div>	
</div>	
<?php get_footer(); ?>