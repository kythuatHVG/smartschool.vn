<?php // File này cho trang khóa học
/*
* Template Name: Trang khóa học
*/
?>
<?php 
$header = [];
$data = [];
$apidata = callAPI('GET',DOMAIN_LMS.'/api/get_course',$data,$header);
$data_courses = $apidata['response'];
// 
$apidata_lever_course = callAPI('GET',DOMAIN_LMS.'/api/get_lever_course',$data,$header);
$data_lever_courses = $apidata_lever_course['response'];
// 
$apidata_category = callAPI('GET',DOMAIN_LMS.'/api/get_category',$data,$header);
$data_categorys = $apidata_category['response'];

?>
<?php get_header(); ?>
<div class="full-row full-content">
	<div id="primary" class="content">
		<main id="main" class="content-wrap page-khoahoc-wrap" role="main">
			<div class="container">
				<div class="khoahoc-head pt-lg-5 pt-3 pb-lg-5 pb-4">
					<h1 class="mb-0">Tất cả các khoá học ở ARES</h1>
					<p>Kho tàng tri thức của bạn</p>
				</div>
				<div class="main-page-khoahoc d-flex flex-wrap">
					<div class="sidebar-one pe-lg-4">
						<div class="control-sidebar"><i class="sidebar-fa fa fa-align-right"></i></div>
						<script>
							setTimeout(function(){
								jQuery('.sidebar-one .control-sidebar').on('click', function(){
									if(jQuery(this).is('.active')) {
										jQuery(this).removeClass('active');
										jQuery(this).parent().animate({right:'-300px'},350);
									}else {
										jQuery(this).addClass('active');
										jQuery(this).parent().animate({right:'0'},350);
									}
								});
							},1000);
						</script>
						<div class="sidebar-content">
							<h2 class="border-bottom pb-lg-4 pb-2 mb-lg-4 mb-2" style="border-color: #0000008a !important"><img src="<?= get_template_directory_uri().'/css/images/icon-filter.png' ?>" alt="icon"> Bộ lọc</h2>
							<div class="filter-box">
								<h3>Cấp độ</h3>
								<div class="list-checkbox">
									<?php foreach ($data_lever_courses as $row) :  ?>
									<div class="form-check">
										<input class="form-check-input cat-check-input" type="checkbox" value="<?= $row['id'] ?>" id="<?= $row['slug'] ?>">
										<label class="form-check-label" for="<?= $row['slug'] ?>">
											<?= $row['name'] ?>
										</label>
									</div>
									<?php endforeach ?>
								</div>
							</div>
							<div class="filter-box d-none">
								<h3>Hình thức học</h3>
								<div class="list-checkbox">
									<div class="form-check">
										<input class="" name="" type="checkbox" value="" id="videobaigiang">
										<label class="form-check-label" for="videobaigiang">
											Video bài giảng
										</label>
									</div>
									<div class="form-check">
										<input class="" name="" type="checkbox" value="" id="hoconline">
										<label class="form-check-label" for="hoconline">
											Học online qua Zoom
										</label>
									</div>
									<div class="form-check">
										<input class="" name="" type="checkbox" value="" id="hoctructiep">
										<label class="form-check-label" for="hoctructiep">
											Học trực tiếp
										</label>
									</div>
								</div>
							</div>
							<div class="filter-box border-0">
								<h3>Danh mục</h3>
								<div class="list-checkbox">
									<?php foreach ($data_categorys as $row) :  ?>
									<div class="form-check">
										<input class="form-check-input category-check-input" type="checkbox" value="<?= $row['id'] ?>" id="<?= $row['slug'] ?>">
										<label class="form-check-label" for="<?= $row['slug'] ?>">
											<?= $row['name'] ?>
										</label>
									</div>
									<?php endforeach ?>
								</div>
							</div>
						</div>
					</div>
					<div class="one-sidebar">
						<div class="orderby-box mb-lg-4 mb-2">
							Sắp xếp theo: 
							<select id="sort-order" class="form-select d-inline-block w-auto">
								<option selected value="DESC">Mới nhất</option>
								<option value="ASC">Cũ nhất</option>
							</select>
						</div>
						<div class="list-page-khoahoc position-relative">
							<div class="row" id="row-khoahoc">
								<?php foreach ($data_courses as $row) :  ?>
									<div class="col-lg-4">
										<div class="item-khoahoc">
											<a href="<?= home_url().'/chi-tiet-khoa-hoc/'.$row['slug'].'-'.$row['id']  ?>">
												<div class="img-khoahoc zoom-img">
													<img src="<?= DOMAIN_LMS.'/images/'.$row['img']  ?>" alt="<?= $row['name'] ?>">
												</div>
												<div class="info-khoahoc">
													<h2 class="title">
														<?= $row['name'] ?>
													</h2>
													<p class=""><?= !empty($row['lecturers']) && isset($row['lecturers'][0]['full_name']) ? $row['lecturers'][0]['full_name'] : '' ?></p>
													<div class="d-flex  justify-content-between align-items-center w-100">
                                                        <div class="star-box mb-lg-2 mb-1">
                                                            <?php for ($i=1; $i <=$row['rating']; $i++) { ?>
                                                                <i class="fa-solid fa-star"></i>
                                                            <?php } ?>
                                                            <?php for ($i=1; $i <= (5-$row['rating']); $i++) { ?>
                                                                <i class="fa-regular fa-star"></i>
                                                            <?php } ?>
                                                            <?= $row['rating'] ?>
                                                        </div>
                                                        <div>
                                                            <small>Lượt mua: <b><?= $row['cnt_buy'] ?></b></small>
                                                        </div>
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
								<?php endforeach ?>
							</div>
							<div id="loading" class="position-absolute top-50 start-50 translate-middle" style="display: none; text-align: center; padding: 20px;">
								<div class="spinner-border text-primary" role="status">
									<span class="visually-hidden">Loading...</span>
								</div>
							</div>

						</div>
					</div>
				</div>
			</div>
		</main>
	</div>
</div>
<script type="text/javascript">
	jQuery(document).ready(function($) {
		let selectedCategories = [];
	    let selectedcategorys = [];
	    let sortOrder = 'DESC'; // Giá trị mặc định là DESC

	    // Xử lý checkbox cho danh mục (lever_course)
	    $('.cat-check-input').on('change', function() {
	        let value = $(this).val();

	        if ($(this).is(':checked')) {
	            if (!selectedCategories.includes(value)) {
	                selectedCategories.push(value);
	            }
	        } else {
	            selectedCategories = selectedCategories.filter(item => item !== value);
	        }

	        updateCourseList();
	    });

	    // Xử lý checkbox cho chủ đề (category)
	    $('.category-check-input').on('change', function() {
	        let value = $(this).val();

	        if ($(this).is(':checked')) {
	            if (!selectedcategorys.includes(value)) {
	                selectedcategorys.push(value);
	            }
	        } else {
	            selectedcategorys = selectedcategorys.filter(item => item !== value);
	        }

	        updateCourseList();
	    });

	    // Xử lý khi thay đổi sắp xếp
	    $('#sort-order').on('change', function() {
	        sortOrder = $(this).val(); // Cập nhật giá trị sắp xếp
	        updateCourseList(); // Gửi request lại
	    });

	    // Hàm gửi request và xử lý kết quả
	    function updateCourseList() {
	        let params = new URLSearchParams();

	        // Thêm giá trị của lever_course vào URL
	        selectedCategories.forEach(value => {
	            params.append('lever_course_id[]', value);
	        });

	        // Thêm giá trị của category vào URL
	        selectedcategorys.forEach(value => {
	            params.append('category_id[]', value);
	        });

	        // Thêm giá trị của sắp xếp vào URL
	        params.append('order_by', sortOrder);

	        let url = `https://lms.smartschool.vn/api/get_course?${params.toString()}`;

	        console.log('URL request:', url);
			$('#loading').show();
	        // Gửi request tới API
	        fetch(url)
	            .then(response => response.json())
	            .then(data => {
	                console.log(data); // Kiểm tra dữ liệu phản hồi từ API
	                displayCourses(data);
	            })
	            .catch(error => {
	            	$('#loading').hide();
	                console.error('Error:', error);
	        });
	    }

	        // Hàm hiển thị kết quả từ API
	    function displayCourses(data) {
			 // Hiển thị hiệu ứng loading
			$('#loading').show();
			$('#row-khoahoc').html('');
			setTimeout(() => {
		    	if (data && data.length > 0) {
		    		let html = data.map(course => `
		    			<div class="col-lg-4">
                            <div class="item-khoahoc">
                                <a href="<?= home_url()  ?>/chi-tiet-khoa-hoc/${course.slug}-${course.id}">
                                    <div class="img-khoahoc zoom-img">
                                        <img src="<?= DOMAIN_LMS ?>/images/${course.img}" alt="${course.name}">
                                    </div>
                                    <div class="info-khoahoc">
                                        <h2 class="title">${course.name}</h2>
                                        <p class="">${course.lecturers && course.lecturers.length > 0 ? course.lecturers[0].full_name : ''}</p>
                                        <div class="d-flex  justify-content-between align-items-center w-100">
                                             <div class="star-box mb-lg-2 mb-1">
                                                ${[...Array(Math.floor(course.rating))].map(() => `<i class="fa-solid fa-star"></i>`).join('')}
                                                ${[...Array(5 - Math.floor(course.rating))].map(() => `<i class="fa-regular fa-star"></i>`).join('')}
                                                ${course.rating}
                                            </div>
                                            <div>
                                                <small>Lượt mua: <b>`+course.cnt_buy+`</b></small>
                                            </div>
                                        </div>

                                    <div class="price mb-lg-3 mb-2">
                                        ${course.price_old ? `<del><span>${Number(course.price_old).toLocaleString('vi-VN')}đ</span></del>` : ''}
                                        <ins>
                                        <span class="amount">${Number(course.price).toLocaleString('vi-VN')}đ</span>
                                        </ins>
                                    </div>
                                    </div>
                                    <span class="btn btn-outline-dark">Mua ngay - &nbsp;${Number(course.price).toLocaleString('vi-VN')}đ</span>
                                </a>
                            </div>
		    			</div>
		    			`).join('');
		    		$('#row-khoahoc').html(html);
		    	} else {
		    		$('#row-khoahoc').html('<p>Không có khóa học nào phù hợp.</p>');
		    	}
	    	    // Ẩn hiệu ứng loading khi đã load xong
		        $('#loading').hide();

		    }, 500); // Thêm độ trễ nhỏ để tạo hiệu ứng mượt hơn
	    }


	    // Gọi request lần đầu để lấy dữ liệu mặc định
	    // updateCourseList();

	    $('#lever_course-<?= isset($_GET['lever_course']) ? $_GET['lever_course'] : "" ?>').trigger('click');

	});
</script>
<?php get_footer(); ?>