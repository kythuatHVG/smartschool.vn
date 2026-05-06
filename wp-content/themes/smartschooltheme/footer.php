	<div class="full-row full-tuvan" style="background-image:url(<?= get_template_directory_uri().'/css/images/bgform.jpg' ?>);">
		<div class="container">
			<div class="row justify-content-between">
				<div class="col-lg-6 pe-lg-5">
					<div class="pe-lg-5">
						<div class="row-title mb-lg-5 mb-3 pb-lg-5 border-bottom">
							<h2 class="title form_tuvan_title text-white"><?= _opt('form_tuvan_title') ?></h2>
							<p class="text-white"><?= _opt('form_tuvan_desc')  ?></p>
						</div>
						<div>
							<div class="line-tt mb-lg-4 mb-2"><img src="<?= get_template_directory_uri().'/css/images/icon-map.png'  ?>" alt="icon">
								<div class="desc"><?= _opt('form_tuvan_diachi') ?></div>
							</div>
							<div class="line-tt mb-lg-4 mb-2"><img src="<?= get_template_directory_uri().'/css/images/icon-phone.png'  ?>" alt="icon">
								<div class="desc"><?= _opt('form_tuvan_phone') ?></div>
							</div>
							<div class="line-tt mb-lg-4 mb-2"><img src="<?= get_template_directory_uri().'/css/images/icon-email.png'  ?>" alt="icon">
								<div class="desc"><?= _opt('form_tuvan_email') ?></div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-6">
					<div class="ps-lg-5">
						<div class="form-tuvan">
							<?= do_shortcode('[contact-form-7 id="4b0d30a" title="Đăng ký tư vấn"]') ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<footer class="full-row full-footer pt-lg-5 pt-4" style="background-image: url(<?= _opt('ft_bg')  ?>);">
		<div class="container">
			<div class="ft-logo ft_logo mb-lg-4 mb-2">
				<img src="<?= _opt('ft_logo') ?>" alt="<?= bloginfo('name')  ?>">
			</div>
			<div class="row">
				<div class="col-lg-8">
					<div class="footer-box pe-lg-5">
						<h3 class="ft-title ft_col1_title"><?= _opt('ft_col1_title')  ?></h3>
						<div class="mb-lg-4 mb-3 text-white">
							VIỆN NGHIÊN CỨU ỨNG DỤNG KHOA HỌC GIÁO DỤC THĂNG LONG
							<br>- Mã số thuế: 0110869970
							<br>-Địa điểm: Số 14, dịch vụ 1, Mỗ Lao, Hà Đông, Hà Nội. 
							<br>-Giấy chứng nhận đăng kí kinh doanh: số A – 2713, ngày 15 tháng 10 năm 2024 do Bộ Khoa học và Công nghệ cấp.
							<br>-Nơi cấp: Bộ Khoa học và Công nghệ
						</div>
						<div class="footer-content">
							<div class="line-tt mb-lg-4 mb-2"><img src="<?= get_template_directory_uri().'/css/images/icon-map.png'  ?>" alt="icon">
								<div class="desc"><?= _opt('ft_col1_diachi') ?></div>
							</div>
							<div class="line-tt mb-lg-4 mb-2"><img src="<?= get_template_directory_uri().'/css/images/icon-phone.png'  ?>" alt="icon">
								<div class="desc"><?= _opt('ft_col1_phone') ?></div>
							</div>
							<div class="line-tt mb-lg-4 mb-2"><img src="<?= get_template_directory_uri().'/css/images/icon-email.png'  ?>" alt="icon">
								<div class="desc"><?= _opt('ft_col1_email') ?></div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-4">
					<div class="footer-box">
						<h3 class="ft-title ft_col2_title"><?= _opt('ft_col2_title')  ?></h3>
						<div class="ft-content mb-4">
							<?= do_shortcode('[contact-form-7 id="502b8a1" title="Form footer"]')  ?>
						</div>
						<div class="ft-mxh ft_mxh_fb">
							<a href="<?= _opt('ft_mxh_fb') ?>"><img src="<?= get_template_directory_uri().'/css/images/ft-fb.png'  ?>" alt="facebook"></a>
							<a href="<?= _opt('ft_mxh_yt') ?>"><img src="<?= get_template_directory_uri().'/css/images/ft-yt.png'  ?>" alt="youtube"></a>
							<a href="<?= _opt('ft_mxh_in') ?>"><img src="<?= get_template_directory_uri().'/css/images/ft-in.png'  ?>" alt="Linkedin"></a>
							<a href="<?= _opt('ft_mxh_x') ?>"><img src="<?= get_template_directory_uri().'/css/images/ft-x.png'  ?>" alt="X"></a>
						</div>
					</div>
				</div>	
			</div>
			<div class="ft_copyright_text text-center pt-2 pb-2 border-top mt-lg-5" style="border-color: #ffffffa8 !important;">
				<span class="ft_copyright text-white"><?= _opt('ft_copyright_text')  ?></span>
			</div>
		</div>
	</footer>
	<script type="text/javascript">
		jQuery(document).ready(function($) {
			// 
			$('.header-logo,.main-homebox1,.home-title,.main-hbox2,.item-diemmanh,.item-hbox4,.item-hbox5,.item_post_home,.item-camnhan,.item-doitac,.footer-box').addClass('wow').addClass('fadeInUp');
			$('.home_box3_title,.home-form-left img,.ft_copyright,.header-top-text').addClass('wow').addClass('bounceInLeft');
			$('.main-homebox3 img,.home-form-right,.ft_mxh,.header-top-right,.header-lang,.header-search').addClass('wow').addClass('bounceInRight');
			$('.main-homebox3 img,.main-menu').addClass('wow').addClass('bounceInDown');
			$('.main-tintuc .item_post_home:first-child').addClass('wow').addClass('bounceInDown');
			// 
			if(jQuery(window).width()>1000){
				setTimeout(function(){
					new WOW().init();
				},500);
			}
		});
	</script>

<div class="modal modal-hvg fade" id="dangky-khoahoc" tabindex="-1">
	<div class="modal-dialog modal-dialog-centered ">
		<div class="modal-content">
			<div class="modal-body ">
				<div class="text-end">
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<h3>Thông tin đăng ký</h3>
				<?= do_shortcode('[contact-form-7 id="7f60541" title="Đăng ký khóa học"]')  ?>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
	function call_form_dki_khoahoc() {
		jQuery('#dangky-khoahoc').modal('show');
	}
</script>

	<!-- Popper.js -->	
	<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
	<!-- Bootstrap JS -->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.min.js"></script>
	<?php get_template_part('zkw_addon'); ?>
	<?php wp_footer(); ?> 
</body>
</html>