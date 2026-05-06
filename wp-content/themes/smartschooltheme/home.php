<?php // File này cho trang home ?>
<?php get_header(); ?>
<div class="full-row full-content">
	<div id="primary" class="inner-content">
		<main id="main" class="content-wrap" role="main">
			<div id="home-box1" class="home-box1 home-box pt-lg-5 pt-4" style="background-image:url(<?= _opt('home_box1_bg')  ?>)">
				<div class="container">
					<div class="row align-items-center">
						<div class="col-lg-5">
							<div class="hbox1-content">
								<label class="text-white mb-lg-4 mb-2"><img src="<?= get_template_directory_uri().'/css/images/icon-title.png'  ?>" alt="icon"> <?= _opt('home_box1_sub_title')  ?></label>
								<h2 class="title home_box1_title"><?= _opt('home_box1_title')  ?></h2>
								<h3 class="text-white mb-lg-4 mb-3"><?= _opt('home_box1_title2')  ?></h3>
								<div class="desc text-white mb-lg-5 mb-3">
									<?= _opt('home_box1_desc')  ?>
								</div>
								<div class="hbox1-btn">
									<a class="btn btn-hvg me-3" href="<?= _opt('home_box1_btn1') ?>" onclick="call_form_dki_khoahoc()">Đăng ký ngay &nbsp<img src="<?= get_template_directory_uri().'/css/images/sign-in-duotone.png' ?>" alt=""></a>
									<a class="btn btn-hvg-white" href="<?= _opt('home_box1_btn2') ?>">Tìm hiểu thêm &nbsp<i class="fa-solid fa-arrow-right"></i></a>
								</div>
							</div>
						</div>
						<div class="col-lg-7">
							<div class="position-relative hbox1-banner text-end">
								<img class="banner" src="<?= _opt('home_box1_banner') ?>" alt="<?= _opt('home_box1_title') ?>">
								<?php for ($i=1; $i <=2 ; $i++) { ?>
									<div class="item-tk item-tk<?= $i ?>	">
										<img src="<?= _opt('home_box1_tk_item'.$i.'_icon')  ?>" alt="icon">
										<div class="content-tk">
											<label><?= _opt('home_box1_tk_item'.$i.'_num')  ?></label><br>
											<span><?= _opt('home_box1_tk_item'.$i.'_desc')  ?></span>
										</div>
									</div>
								<?php } ?>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="home-box2 home-box pt-lg-5 pb-lg-5 pt-4 pb-4">
				<div class="container">
					<div class="main-hbox2">
						<?php for ($i=1; $i <=_opt('home_box2_num') ; $i++) { ?>
							<div class="item-dichvu <?= $i % 2 != 0 ? 'item-dichvu-le' : '' ?>">
								<div class="row align-items-center <?= $i % 2 == 0 ? 'flex-lg-row-reverse' : '' ?>">
									<div class="col-lg-6 ">
										<div class="dv-content <?= $i % 2 == 0 ? 'ps-lg-5' : '' ?>">
											<h2 class="title mb-lg-4"><?= _opt('home_box2_item_title_'.$i) ?></h2>
											<div class="desc mb-lg-5 mb-2">
												<?= _opt('home_box2_item_desc_'.$i)  ?>
											</div>
											<a class="btn btn-hvg" href="<?= _opt('home_box2_item_link_'.$i)  ?>">Khám phá &nbsp<i class="fa-solid fa-arrow-right"></i></a>
										</div>
									</div>
									<div class="col-lg-6">
										<div class="dv-banner">
											<img src="<?= _opt('home_box2_item_banner_'.$i) ?>" alt="<?= _opt('home_box2_item_title_'.$i) ?>">
										</div>
									</div>
								</div>
							</div>
						<?php } ?>
					</div>
				</div>
			</div>
			<?php get_template_part('box-giaovien') ?>
		</main>
	</div>	
</div>	
<?php get_footer(); ?>