			<div class="home-box3 home-box pt-lg-5 pt-4 pb-lg-5 pb-4">
				<div class="container">
					<div class="row-title text-center mb-lg-5 mb-4">
						<h2 class="title home_box3_title"><?= _opt('home_box3_title')  ?></h2>
						<div class="desc">
							<?= _opt('home_box3_desc')  ?>
						</div>
					</div>
					<div class="main-sw position-relative">
					<div class="swiper-container">
						<div class="swiper-wrapper">
							<?php for ($i=1; $i <= _opt('home_box3_num') ; $i++) {
								if(_opt('home_box3_item_banner_'.$i)):
							 ?>
								<div class="swiper-slide">
									<div class="item-gv">
										<div class="gv-banner">
											<img class="banner" src="<?= _opt('home_box3_item_banner_'.$i)  ?>" alt="<?= _opt('home_box3_item_title_'.$i)  ?>">
											<img class="gvlogo" src="<?= _opt('header_logo') ?>" alt="<?php bloginfo('name') ?>">
										</div>
										<div class="gv-content">
											<h3><?= _opt('home_box3_item_title_'.$i)  ?></h3>
											<div class="desc">
												<?= _opt('home_box3_item_desc_'.$i)  ?>
											</div>
										</div>
									</div>
								</div>
							<?php endif ?>
							<?php } ?>
						</div>
					</div>
					<div class="swiper-button-next"></div>
					<div class="swiper-button-prev"></div>
					</div>
				</div>
				<script type="text/javascript">
						jQuery(document).ready(function($) {
							var swiper = new Swiper('.home-box3 .swiper-container', {
								spaceBetween: 20,
								slidesPerView: 3,
								loop: true,
								breakpoints: {
									500: {slidesPerView: 1, spaceBetween: 10,},
								},
								navigation: {
									nextEl: '.home-box3 .swiper-button-next',
									prevEl: '.home-box3 .swiper-button-prev',
								},
							});
						});
					</script>
			</div>