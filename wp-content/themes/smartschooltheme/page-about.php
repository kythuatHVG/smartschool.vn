<?php // File này cho trang giới thiệu	
/*
* Template Name: Trang giới thiệu	
*/
?>
<?php get_header(); ?>
<div class="full-row full-content">
	<div id="primary" class="inner-content">
		<main id="main" class="content-wrap content-about-wrap" role="main">
			<h1 class="d-none"><?= _opt('about_box1_title')  ?></h1>
			<div class="about-box1 about-box pt-4 pb-lg-4 pb-2">
				<div class="container">
					<div class="row align-items-center">
						<div class="col-lg-7 ps-lg-5">
							<div class="ps-lg-5">
								<h2 class="title about_box1_title mb-lg-5 mb-3"><?= _opt('about_box1_title')  ?></h2>
								<div class="desc mb-lg-5 mb-3"><?= _opt('about_box1_desc')  ?></div>
								<div class="hbox1-btn">
									<a class="btn btn-hvg me-3" href="<?= _opt('about_box1_btn1') ?>" onclick="call_form_dki_khoahoc()">Đăng ký ngay &nbsp<img src="<?= get_template_directory_uri().'/css/images/sign-in-duotone.png' ?>" alt=""></a>
									<a class="btn btn-hvg-white" href="<?= _opt('about_box1_btn2') ?>">Tìm hiểu thêm &nbsp<i class="fa-solid fa-arrow-right"></i></a>
								</div>
							</div>
						</div>
						<div class="col-lg-5">
							<img src="<?= _opt('about_box1_banner')  ?>" alt="<?= _opt('about_box1_title')  ?>">
						</div>
					</div>
				</div>
			</div>
			<div class="about-box2 about-box pt-lg-5 pt-4 pb-lg-5 pb-4">
				<div class="container">
					<div class="about-box2-wrap position-relative">
						<div class="manin-abbox2">
							<div class="row align-items-center">
								<div class="col-lg-4">
									<div class="tamnhin-box abbox2-box">
										<h3 class="about_box2_tamnhin_title title mb-lg-4 mb-2"><img src="<?= _opt('about_box2_tamnhin_icon') ?>" alt="<?= _opt('about_box2_tamnhin_title')  ?>">&nbsp<?= _opt('about_box2_tamnhin_title')  ?></h3>
										<div class="desc"><?= _opt('about_box2_tamnhin_desc')  ?></div>
									</div>
								</div>
								<div class="col-lg-4">
									<img class="banner" src="<?= _opt('about_box2_banner') ?>" alt="<?php bloginfo('name') ?>">
								</div>
								<div class="col-lg-4">
									<div class="sumenh-box abbox2-box">
										<h3 class="about_box2_sumenh_title title mb-lg-4 mb-2"><img src="<?= _opt('about_box2_sumenh_icon') ?>" alt="<?= _opt('about_box2_sumenh_title')  ?>">&nbsp<?= _opt('about_box2_sumenh_title')  ?></h3>
										<div class="desc"><?= _opt('about_box2_sumenh_desc')  ?></div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="about-box3 about-box mb-lg-5 mb-4">
				<div class="container">
					<div class="row about_box3_num">
						<?php for ($i=1; $i <=_opt('about_box3_num'); $i++) { ?>
							<div class="col-lg-3">
								<div class="ab-item-tk text-center">
									<span class="num"><?= _opt('about_box3_item_num_'.$i)  ?></span>
									<p class="m-0"><?= _opt('about_box3_item_desc_'.$i)  ?></p>
								</div>
							</div>
						<?php } ?>
					</div>
				</div>
			</div>
			<div class="about-box4 about-box pt-3 pb-3">
				<div class="container">
					<div class="manin-abbox4">
						<div class="row align-items-center">
							<div class="col-lg-5 pe-0">
								<div class="content-box">
									<h2 class="title about_box4_title"><?= _opt('about_box4_title') ?></h2>
									<h3 class="sub-title mb-lg-4"><?= _opt('about_box4_sub_title')  ?></h3>
									<div class="desc mb-lg-5">
										<?= _opt('about_box4_desc') ?>
									</div>
									<a class="btn btn-hvg" href="<?= _opt('about_box4_btn_link')  ?>"><?= _opt('about_box4_btn') ?>&nbsp <img src="<?= get_template_directory_uri().'/css/images/ab-icon-right.png' ?>" alt="icon"></a>
								</div>
							</div>
							<div class="col-lg-7 ps-lg-0">
								<img src="<?= _opt('about_box4_banner')  ?>" alt="<?= _opt('about_box4_title')  ?>">
							</div>
						</div>
					</div>
				</div>
			</div>
			<?php get_template_part('box-giaovien') ?>
		</main>
	</div>
</div>
<?php get_footer(); ?>