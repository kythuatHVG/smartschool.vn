<?php // File này cho trang khảo sát
/*
* Template Name: Trang khảo sát
*/
?>
<?php get_header(); ?>
<div class="full-row full-content">
	<div id="primary" class="inner-content">
		<main id="main" class="content-wrap content-about-wrap" role="main">
			<h1 class="d-none"><?= _opt('about_box1_title')  ?></h1>
			<div class="container">
			<div class="page_df-content pt-lg-5 pt-4 pb-lg-5 pb-4">
			<div class="entry-content">
				<?php
				if ( have_posts() ) : while ( have_posts() ) : the_post();

					the_content();
				endwhile; endif;
				?>
			</div>
			</div>
			</div>
		</main>
	</div>
</div>
<?php get_footer(); ?>