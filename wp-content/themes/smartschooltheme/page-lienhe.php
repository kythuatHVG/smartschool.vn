<?php // File này cho trang liên hệ
/*
* Template Name: Trang liên hệ
*/
?>
<?php get_header(); ?>
<div class="full-row full-content full-contact">
	<div id="primary" class="inner-content">
		<main id="main" class="content-wrap contact-wrap" role="main">
			<div class="lien-he-box1 pt-lg-5 pb-lg-5 pt-4 pb-4" style="background-image: url(<?= _opt('lh_head_bg') ?>);">
				<div class="home-title text-center pt-lg-5">
					<h2 class="title lh_title_head text-white"><?= _opt('lh_title_head')  ?></h2>
					<p><?= _opt('lh_desc_head')  ?></p>
				</div>
			</div>
			<div class="lien-he-box2 pb-lg-5 pb-4">
				<div class="inner-container">
					<div class="main-lh-box2 mb-lg-5 mb-4">
						<div class="row">
							<div class="col-lg-5">
								<div class="lh-content position-relative">
									<div class="lh-content-wrap">
										<h2 class="lh_title_box1 mb-lg-5 mb-4"><?= _opt('lh_title_box1')  ?></h2>
										<div class="">
											<div class="lh-tt">
												<div class="line">
													<span class="icon">
														<img src="<?= get_template_directory_uri().'/css/images/lh-icon1.png'  ?>" alt="icon"> 
													</span>
													<p class="mb-0"><?= _opt('lienhe_box1_diachi')  ?></p>
												</div>
												<div class="line">
													<span class="icon">
													<img src="<?= get_template_directory_uri().'/css/images/lh-icon2.png'  ?>" alt="icon"> 
													</span>
													<p class="mb-0"><?= _opt('lienhe_box1_email')  ?></p>
												</div>
												<div class="line">
													<span class="icon">
													<img src="<?= get_template_directory_uri().'/css/images/lh-icon3.png'  ?>" alt="icon"> 
													</span>
													<p class="mb-0"><?= _opt('lienhe_box1_phone')  ?></p>
												</div>
											</div>
										</div>
										<div class="mxh-lienhe pt-lg-5 pt-4">
											<h3 class="lh_mxh_title"><?= _opt('lh_mxh_title')  ?></h3>
											<div class="ft-mxh lh_mxh_fb">
												<a href="<?= _opt('lh_mxh_fb') ?>"><img src="<?= get_template_directory_uri().'/css/images/ft-fb.png'  ?>" alt="facebook"></a>
												<a href="<?= _opt('lh_mxh_yt') ?>"><img src="<?= get_template_directory_uri().'/css/images/ft-yt.png'  ?>" alt="youtube"></a>
												<a href="<?= _opt('lh_mxh_in') ?>"><img src="<?= get_template_directory_uri().'/css/images/ft-in.png'  ?>" alt="Linkedin"></a>
												<a href="<?= _opt('lh_mxh_x') ?>"><img src="<?= get_template_directory_uri().'/css/images/ft-x.png'  ?>" alt="X"></a>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-7">
								<div class="form-lienhe">
									<h3 class="lh_form_title"><?= _opt('lh_form_title')  ?></h3>
									<?php echo do_shortcode('[contact-form-7 id="97e45ae" title="Đăng ký liên hệ"]') ?>
								</div>
							</div>
						</div>
					</div>
					<div class="main-lh-box2">
						<div class="iframe-map shadow">
							<?= _opt('lh_map_iframe')  ?>
						</div>
					</div>
				</div>
			</div>
		</main>
	</div>
</div>	
<?php get_footer(); ?>