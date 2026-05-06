<?php // File này cho trang post ?>
<?php get_header(); ?>
<div class="full-row full-content pt-lg-5 pt-3">
	<div id="primary" class="inner-content inner-container">	
		
			<main id="main" class="content-wrap" role="main">		
				<div class="blog_area">
					<header class="entry-header page-head">
						<?php the_title( '<h1 class="page-heading titledetail">', '</h1>' ); ?>
					</header>
					<div class="page_df-content">
						<div class="entry-content">
							<?php
							if ( have_posts() ) : while ( have_posts() ) : the_post();
								
								the_content();
							endwhile; endif;
							?>
						</div>
					</div>
					<script>
						jQuery(function(){
							jQuery(".entry-content figure").each(function() {
								if(typeof jQuery(this).children('img').attr('src')!=='undefined'){
									jQuery(this).attr('href', jQuery(this).children('img').attr('src'));
									jQuery(this).attr('data-fancybox', 'imgHd');
									jQuery(this).addClass('fancybox_wrap');
								}
							});
							jQuery('figure[data-fancybox="imgHd"]').fancybox({});
						});
					</script>
				</div>
			</main>
	

	</div>
</div>	
<?php get_footer(); ?>