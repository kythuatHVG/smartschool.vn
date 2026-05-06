	<!-- Khu vực code các chức năng bổ sung !-->
<script type='text/javascript'>
jQuery(function() {
	jQuery(window).scroll(function() {
		if (jQuery(this).scrollTop() != 0) {
			jQuery('#bttop').fadeIn();
		} else {
			jQuery('#bttop').fadeOut();
		}
	});
   jQuery('#bttop').click(function() {
		jQuery('body,html').animate({
			scrollTop: 0
		}, 600);
	});
});
</script>
<!--  -->
	<div class="fixed-bottom wd_dki">
		<div class="phonering-mess fixed-item wd_zalo">
			<div class="phonering-alo-ph-circle-fill"></div>
			<a class="pps-btn-img" href="<?php echo _opt('wd_zalo') ?>">
				<div class="phonering-alo-ph-img-circle">	
					<img src="<?php echo get_template_directory_uri() ?>/css/images/zalo-white.png" alt="icon">
				</div>
				<div class="label-head">Liên hệ Zalo</div>
			</a>
		</div>
		<div class="phonering-mess fixed-item">
			<div class="phonering-alo-ph-circle-fill"></div>
			<a class="pps-btn-img" href="<?php echo _opt('wd_mess') ?>">
				<div class="phonering-alo-ph-img-circle">	
					<img src="<?php echo get_template_directory_uri() ?>/css/images/fixed-icon-mess.png" alt="icon">
				</div>
				<div class="label-head">Chat hỗ trợ</div>
			</a>
		</div>
		<div class="phonering-dki-ts fixed-item">
			<div class="phonering-alo-ph-circle-fill"></div>
			<a class="pps-btn-img" href="tel:<?php echo _opt('wd_dki') ?>">
				<div class="phonering-alo-ph-img-circle">	
					<img src="<?php echo get_template_directory_uri() ?>/css/images/goi_ngay.png" alt="icon">
				</div>
				<div class="label-head">Gọi ngay</div>
			</a>
		</div>
		<div id="bttop" title="Lên đầu trang" class="fa fa-chevron-up"></div>
	</div>
	<style type="text/css">
		#bttop {
			display: none;
			z-index: 299;
			width: 50px;
			height: 50px;
			font-size: 18px;
			text-align: center;
			color: #fff;
			display: flex;
			align-items: center;
			justify-content: center;
			cursor: pointer;
			border-radius: 100%;
			background-color: #B82930;
			-webkit-transform: translateZ(0);
			-ms-transform: translateZ(0);
			-o-transform: translateZ(0);
			transform: translateZ(0);
		}
	</style>
	<style type="text/css">
		.fixed-bottom {
			right: 0 !important;
			left: auto !important;
			bottom: 50px !important;
			position: fixed;
			z-index: 9;
			display: flex;
			flex-direction: column;
			align-items: center;
		}
		.fixed-item {
			position: relative;
			width: 70px;
			height: 70px;
		}
		.fixed-item a.pps-btn-img {
			background-color: #4CAF50;
			display: flex;
			width: 50px;
			height: 50px;
			border-radius: 100%;
			justify-content: center;
			align-items: center;
			position: absolute;
			top: 50%;
			left: 50%;
			transform: translate(-50%,-50%);
		}
		.fixed-item a.pps-btn-img img{
			width: 27px;
			height: 27px;
			object-fit: contain;
			display: inline-block;
		}
		.label-head {
			position: absolute;
			background-color: #4CAF50;
			color: #fff;
			right: 0;
			height: 40px;
			display: flex;
			/* align-items: center; */
			padding: 0 30px;
			width: auto;
			white-space: nowrap;
			filter: drop-shadow(0px 2px 4px rgba(0, 0, 0, 0.12));
			border-radius: 32px;
			opacity: 0;
			visibility: hidden;
			padding-right: 70px;
			font-weight: 500;
			line-height: 35px;
		}
/*		.label-head::after {
			content: "";
			width: 0px;
			height: 0px;
			border-bottom: 5px solid transparent;
			border-top: 5px solid transparent;
			border-left: 5px solid #4CAF50;
			position: absolute;
			right: -5px;
		}*/
		.fixed-item:hover .label-head{
			opacity: 1;
			visibility: visible;
		}
		/*.fixed-item:hover a.pps-btn-img{
			border: 1px solid #fff;
		}*/
		.phonering-phone .phonering-alo-ph-circle-fill{
			background-color: #4CAF50;
		}
		/*mess*/
		.phonering-mess a.pps-btn-img{
			background: linear-gradient(#0653EA, #00B2FF);
		}
		.phonering-mess .label-head,
		.phonering-mess .phonering-alo-ph-circle-fill{
			background-color: #0660ED;
		}
		.phonering-mess .label-head::after {
			border-left-color: #0660ED;
		}
		/*dki ts*/
		.phonering-dki-ts a.pps-btn-img,
		.phonering-dki-ts .label-head,
		.phonering-dki-ts .phonering-alo-ph-circle-fill{
			background-color: #4CAF50;
		}
		.phonering-dki-ts .label-head::after {
			border-left-color: #4CAF50;
		}
		/*dki ts*/
		.phonering-dki-test a.pps-btn-img,
		.phonering-dki-test .label-head,
		.phonering-dki-test .phonering-alo-ph-circle-fill{
			background-color: #E07B37;
		}
		.phonering-dki-test .label-head::after {
			border-left-color: #E07B37;
		}
		/**/
		.phonering-alo-ph-img-circle {
			display: flex;
			align-items: center;
			justify-content: center;
			z-index: 2;
		}
		.phonering-alo-ph-circle-fill {
			width: 70px;
			height: 70px;
			background-color: #000;
			border-radius: 100%;
			border: 2px solid transparent;
			-webkit-animation: phonering-alo-circle-fill-anim 2.3s infinite ease-in-out;
			animation: phonering-alo-circle-fill-anim 2.3s infinite ease-in-out;
			transition: all .5s;
			-webkit-transform-origin: 50% 50%;
			-ms-transform-origin: 50% 50%;
			transform-origin: 50% 50%;
		}
		@-webkit-keyframes phonering-alo-circle-fill-anim {
			0% {
				-webkit-transform: rotate(0) scale(.7) skew(1deg);
				transform: rotate(0) scale(.7) skew(1deg);
				opacity: .5
			}
			50% {
				-webkit-transform: rotate(0) scale(1) skew(1deg);
				transform: rotate(0) scale(1) skew(1deg);
				opacity: .5
			}
			100% {
				-webkit-transform: rotate(0) scale(.7) skew(1deg);
				transform: rotate(0) scale(.7) skew(1deg);
				opacity: .5
			}
		}
		@keyframes phonering-alo-circle-fill-anim {
			0% {
				-webkit-transform: rotate(0) scale(.7) skew(1deg);
				transform: rotate(0) scale(.7) skew(1deg);
				opacity: .5
			}
			50% {
				-webkit-transform: rotate(0) scale(1) skew(1deg);
				transform: rotate(0) scale(1) skew(1deg);
				opacity: .5
			}
			100% {
				-webkit-transform: rotate(0) scale(.7) skew(1deg);
				transform: rotate(0) scale(.7) skew(1deg);
				opacity: .5
			}
		}
		@-webkit-keyframes phonering-alo-circle-img-anim {
			0% {
				-webkit-transform: rotate(0) scale(1) skew(1deg);
				transform: rotate(0) scale(1) skew(1deg)
			}
			10% {
				-webkit-transform: rotate(-25deg) scale(1) skew(1deg);
				transform: rotate(-25deg) scale(1) skew(1deg)
			}
			20% {
				-webkit-transform: rotate(25deg) scale(1) skew(1deg);
				transform: rotate(25deg) scale(1) skew(1deg)
			}
			30% {
				-webkit-transform: rotate(-25deg) scale(1) skew(1deg);
				transform: rotate(-25deg) scale(1) skew(1deg)
			}
			40% {
				-webkit-transform: rotate(25deg) scale(1) skew(1deg);
				transform: rotate(25deg) scale(1) skew(1deg)
			}
			50% {
				-webkit-transform: rotate(0) scale(1) skew(1deg);
				transform: rotate(0) scale(1) skew(1deg)
			}
			100% {
				-webkit-transform: rotate(0) scale(1) skew(1deg);
				transform: rotate(0) scale(1) skew(1deg)
			}
		}
		@keyframes phonering-alo-circle-img-anim {
			0% {
				-webkit-transform: rotate(0) scale(1) skew(1deg);
				transform: rotate(0) scale(1) skew(1deg)
			}
			10% {
				-webkit-transform: rotate(-25deg) scale(1) skew(1deg);
				transform: rotate(-25deg) scale(1) skew(1deg)
			}
			20% {
				-webkit-transform: rotate(25deg) scale(1) skew(1deg);
				transform: rotate(25deg) scale(1) skew(1deg)
			}
			30% {
				-webkit-transform: rotate(-25deg) scale(1) skew(1deg);
				transform: rotate(-25deg) scale(1) skew(1deg)
			}
			40% {
				-webkit-transform: rotate(25deg) scale(1) skew(1deg);
				transform: rotate(25deg) scale(1) skew(1deg)
			}
			50% {
				-webkit-transform: rotate(0) scale(1) skew(1deg);
				transform: rotate(0) scale(1) skew(1deg)
			}
			100% {
				-webkit-transform: rotate(0) scale(1) skew(1deg);
				transform: rotate(0) scale(1) skew(1deg)
			}
		}
		@media only screen and (max-width: 990px) {
			#bttop{
				width: 40px;
				height: 40px;
				font-size: 15px;
			}
			.fixed-item,
			.phonering-alo-ph-circle-fill {
				width: 50px;
				height: 50px;
			}
			.fixed-item a.pps-btn-img{
				width: 40px;
				height: 40px;
			}
			.fixed-item a.pps-btn-img img {
				width: 20px;
				height: 20px;
			}
		}
	</style>