<?php // File này cho trang chi tiết khóa học
/*
* Template Name: Trang chi tiết khóa học
*/
?>
<?php 

global $wp_query;
$slug = $wp_query->query_vars['slug'];
$id = $wp_query->query_vars['id'];
//echo $slug.'-'.$id;
//
if($slug==""){
	wp_redirect(home_url('/khoa-hoc'));
}
$header = [];
$data = [];

$apidata =callAPI('GET',DOMAIN_LMS.'/api/get_course_detail/'.$id,$data,$header);

$apiDataCourseType =callAPI('GET',DOMAIN_LMS.'/api/get_course_type/'.$id,$data,$header);

$data_course = $apidata['response'];
$data_course_type = $apiDataCourseType['response'];
if (count($data_course_type) == 0){
    redirectTo('/khoa-hoc');
    return false;
}
 ?>
<?php get_header(); ?>
    <style>

        .choose_course_type {
            display: flex;
            /* justify-content: space-between; */
            gap: 10px;
            flex-wrap: wrap;
        }

        .item_course_type {
            display: flex;
            gap: 10px;
            border: solid 1px #ccc;
            border-radius: 20px;
            padding: 5px 20px;
            position: relative;
            cursor: pointer;
        }

        .item_course_type input[type="checkbox"] {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
            top: 0;
            left: 0;

        }

        .item_course_type.active {
            background-color: #004AB4;
            color: #fff;
        }

        .item_course_type span {
            font-size: 14px;
        }
    </style>
<div class="full-row full-content">
	<div id="primary" class="content">
		<main id="main" class="content-wrap single-khoahoc-wrap" role="main">
			<div class="singleKhoahoc-head singleKhoahoc-box">
				<div class="main-head">
					<div class="container">
					<div class="singleKhoahoc-head-wrap text-white">
						<div id="breadcrumbs" class="mb-lg-4 mb-3">
							<span>
								<span><a href="" class="text-white">Trang chủ </a></span> 
								/
								<span><a href="" class="text-white">Khoá học</a></span> 
								/
								<span class="breadcrumb_last fw-bold" style="color: #004AB4;"><?= $data_course['name'] ?></span>
							</span>
						</div>
						<h1 class="fw-normal text-white"><?= $data_course['name'] ?></h1>
						<div class="mb-lg-4 mb-3"><?= $data_course['meta_description'] ?></div>
						<?php if(!empty($data_course['lecturers']) && isset($data_course['lecturers'][0]['full_name'])): ?>
						<p><img src="<?= get_template_directory_uri().'/css/images/hugeicons_teacher.png' ?>" alt="icon"> Giảng viên: <?= $data_course['lecturers'][0]['full_name'] ?></p>
						<?php endif ?>
					</div>
					</div>
				</div>
			</div>
			<div class="singleKhoahoc-box2">
				<div class="container">
					<div class="row flex-class">
						<div class="col-mb col-lg-8">
							<div class="singleKhoahoc-left">
								<div class="content-khoahoc">
									<div class="item-tab">
										<div class="khoahoc-title">
											<h2 class="title">Giới thiệu khoá học</h2>
										</div>
										<div class="content-tab-text">
											<?= $data_course['description'] ?>
										</div>
									</div>
									<div class="item-tab d-none">
										<div class="khoahoc-title">
											<h2 class="title">Kết quả đạt được</h2>
										</div>
										<div class="content-tab-text">
											<?= $data_course['benefits'] ?>
										</div>
									</div>
									<div class="item-tab d-none">
										<div class="khoahoc-title">
											<h2 class="title">Thông tin giảng viên</h2>
										</div>
										<div class="content-tab-text">
											<?php if(!empty($data_course['lecturers']) && isset($data_course['lecturers'][0]['full_name'])): ?>
											<p><img src="<?= get_template_directory_uri().'/css/images/hugeicons_teacher.png' ?>" alt="icon"> Giảng viên: <?= $data_course['lecturers'][0]['full_name'] ?></p>
										<?php endif ?>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-mb col-lg-4">
							<div class="singleKhoahoc-sidebar">
								<div class="singleKhoahoc-right">
									<div class="singleKhoahoc-video-nb">
										<div class="zoom-img">
											<img src="<?= DOMAIN_LMS.'/images/'.$data_course['img']  ?>" alt="<?= $data_course['name'] ?>">
										</div>
									</div>
									<div class="single-info-khoahoc">
                                        <?php $i = 0;
                                        foreach ($data_course_type as $rowCourseTypes): ?>
                                            <div class="price mb-2 text" data-type="<?= $rowCourseTypes['course_type_id'] ?>" <?= ($i != 0) ? 'style="display:none"' : '' ?>>
                                                <?php if ($rowCourseTypes['price_old']): ?>
                                                    <del>
                                                        <span><?= number_format($rowCourseTypes['price_old'], 0, ',', '.') ?> ₫</span>
                                                    </del>
                                                <?php endif ?>
                                                <ins>
                                                    <span class="amount"><?= number_format($rowCourseTypes['price'], 0, ',', '.') ?> ₫</span>
                                                </ins>
                                            </div>
                                            <?php $i++; ?>
                                        <?php endforeach; ?> 
                                        <div class="d-flex  justify-content-between align-items-center w-100">
                                            <div class="star-box mb-lg-2 mb-1">
                                                <?php for ($i=1; $i <=$data_course['rating']; $i++) { ?>
                                                    <i class="fa-solid fa-star"></i>
                                                <?php } ?>
                                                <?php for ($i=1; $i <= (5-$data_course['rating']); $i++) { ?>
                                                    <i class="fa-regular fa-star"></i>
                                                <?php } ?>
                                                <?= $data_course['rating'] ?>
                                            </div>
                                            <div>
                                                <small>Lượt mua: <b><?= $data_course['cnt_buy'] ?></b></small>
                                            </div>
                                        </div>
                                        <form action="<?= home_url() ?>/add-product" method="post">
                                            <div class="course-price mb-4 ">
                                                <div class="choose_course_type">
                                                    <?php $i = 0;
                                                    foreach ($data_course_type as $rowCourseType): ?>
                                                        <div class="item_course_type <?= ($i == 0) ? 'active' : '' ?> ">
                                                            <input type="checkbox" name="course_type_id"
                                                                   value="<?= $rowCourseType['course_type_id'] ?>"
                                                                   class="single-checkbox" <?= ($i == 0) ? 'checked' : '' ?>>
                                                            <span><?= $rowCourseType['course_type_name'] ?></span>
                                                        </div>
                                                        <?php $i++; ?>
                                                    <?php endforeach; ?>
                                                </div>

                                                <script>
                                                    jQuery(document).ready(function($) {
                                                        $('.item_course_type').click(function() {
                                                            var checkbox = $(this).find('.single-checkbox');
                                                            checkbox.prop('checked', true);
                                                            $('.single-checkbox').not(checkbox).prop('checked', false);
                                                            $('.text').hide();
                                                            var value = checkbox.val();
                                                            console.log(value)
                                                            $('.text[data-type="' + value + '"]').show();
                                                            $('.item_course_type').removeClass('active');
                                                            $(this).addClass('active');
                                                        });
                                                    });
                                                </script>
                                            </div>
                                            <div class="w-100">

                                                <input type="hidden" name="id" value="<?= $data_course['id'] ?>">
                                                <input type="hidden" name="qty" value="1">
                                                <button class="addtocart-khoahoc btn-khoahoc w-100" >
                                                    <a class="addtocart-khoahoc btn-khoahoc">
                                                        Thêm giỏ hàng
                                                    </a>
                                                </button>
                                            </div>
                                        </form>
										<?php if($id==91||$id==89||$id==90): ?>
										<a href="<?= home_url('/khao-sat-giao-vien')  ?>" class="justify-content-center w-100 btn btn-hvg">
											Phiếu khảo sát
										</a>
										<?php endif ?>
										<div class="singleKhoahoc-attr">
											<strong>Nội dung khoá học:</strong>
											<?= $data_course['content'] ?>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="related_khoahoc related-post">
				<div class="container">
					<h2 class="related-title text-center mb-lg-4 mb-3">
						<span>Các khoá học khác</span>
					</h2>
					<?php 
					$apidata_course_related = callAPI('GET',DOMAIN_LMS.'/api/get_course?category_id[]='.$data_course['category_id'],$data,$header);
					$data_related_courses = $apidata_course_related['response'];
					 ?>
					<div class="main-related-khoahoc main-sw position-relative">
						<div class="swiper-container">
							<div class="swiper-wrapper">
								<?php foreach ($data_related_courses as $key=>$row) :
									if($key<=7&&$row['id']!=$id):
								  ?>
									<div class="swiper-slide">
										<div class="item-khoahoc h-100">
											<a href="<?= home_url().'/chi-tiet-khoa-hoc/'.$row['slug'].'-'.$row['id']  ?>">
												<div class="img-khoahoc zoom-img">
													<img src="<?= DOMAIN_LMS.'/images/'.$row['img']  ?>" alt="<?= $row['name'] ?>">
												</div>
												<div class="info-khoahoc">
													<h2 class="title">
														<?= $row['name'] ?>
													</h2>
													<p class=""><?= !empty($row['lecturers']) && isset($row['lecturers'][0]['full_name']) ? $row['lecturers'][0]['full_name'] : '' ?></p>
													<div class="star-box mb-lg-2 mb-1">
														<?php for ($i=1; $i <=$row['rating']; $i++) { ?>
														<i class="fa-solid fa-star"></i>
														<?php } ?>
														<?php for ($i=1; $i <= (5-$row['rating']); $i++) { ?>
														<i class="fa-regular fa-star"></i>
														<?php } ?>
														<?= $row['rating'] ?>
													</div>
													<div class="price mb-lg-3 mb-2">
														<?php if($row['price_old']): ?>
														<del>	
															<span><?= number_format($row['price_old'],0,',','.')?>đ</span>
														</del> 
														<?php endif ?>
														<ins>
															<span class="amount"><?= number_format($row['price'],0,',','.')?>đ</span>
														</ins>
													</div>
												</div>
                                                <span class="btn btn-outline-dark">Mua ngay - &nbsp;<ins><span class="amount"><?= number_format($row['price'],0,',','.')?>đ</span></ins></span>
											</a>
										</div>
									</div>
								<?php endif ?>
								<?php endforeach ?>
							</div>
						</div>
						<!-- <div class="swiper-button-next"></div>
						<div class="swiper-button-prev"></div> -->
						<script>
							jQuery(document).ready(function($) {
								var swiper = new Swiper('.main-related-khoahoc .swiper-container', {
									slidesPerView: 4,
									spaceBetween: 20,
									loop: true,
									breakpoints: {
										500: {slidesPerView: 1, spaceBetween: 10,},
										768: {slidesPerView: 2, spaceBetween: 10,},
									},
									// navigation: {
									// 	nextEl: '.main-related-khoahoc .swiper-button-next',
									// 	prevEl: '.main-related-khoahoc .swiper-button-prev',
									// },
								});
							});
						</script>
					</div>
				</div>
			</div>
		</main>
	</div>
</div>
<script type="text/javascript">
	jQuery(document).ready(function($) {
		jQuery('input[name="course_id"]').val('<?= $id ?>');
	});
</script>
<?php get_footer(); ?>