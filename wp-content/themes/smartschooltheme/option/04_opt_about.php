<?php
function customizer_about( $wp_customize ) {
  $wp_customize->add_panel( 'opt_about', array(
    'title' => __( 'Giới thiệu'),
    'priority' => 120,
  ) );

  $wp_customize->add_section ('section_about_box1', array(
    'panel' => 'opt_about',
    'title' => 'Box 1',
  ));
  $wp_customize->add_setting ('about_box1_title',array(
    'default' => ''
  ));
  $wp_customize->add_control('about_box1_title',array(
    'label'      => 'Tiêu đề box',
    'description' => 'Nhập nội dung',
    'section'    => 'section_about_box1',
    'settings'   => 'about_box1_title',
    'type'       => 'textarea'
  ));
  $wp_customize->selective_refresh->add_partial('about_box1_title',array(
    'selector'        => '.about_box1_title',
  ));

  $wp_customize->add_setting ('about_box1_desc',array(
    'default' => ''
  ));
  $wp_customize->add_control(new Text_Editor_Custom_Control($wp_customize,'about_box1_desc',array(
    'label'      => 'Mô tả',
    'description' => 'Nhập nội dung',
    'section'    => 'section_about_box1',
    'settings'   => 'about_box1_desc',
  )));

  $wp_customize->add_setting ('about_box1_btn1',array(
    'default' => '#'
  ));
  $wp_customize->add_control('about_box1_btn1',array(
    'label'      => 'Link đăng ký',
    'description' => 'Nhập link',
    'section'    => 'section_about_box1',
    'settings'   => 'about_box1_btn1',
    'type'       => 'text'
  ));
  $wp_customize->add_setting ('about_box1_btn2',array(
    'default' => '#'
  ));
  $wp_customize->add_control('about_box1_btn2',array(
    'label'      => 'Link tìm hiểu',
    'description' => 'Nhập link',
    'section'    => 'section_about_box1',
    'settings'   => 'about_box1_btn2',
    'type'       => 'text'
  ));

  $wp_customize->add_setting ('about_box1_banner',array(
    'default' => ''
  ));
  $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,'about_box1_banner',array(
    'label'      => 'Ảnh banner',
    'description' => 'Chọn ảnh',
    'section'    => 'section_about_box1',
    'settings'   => 'about_box1_banner',
  )));
// box2
   $wp_customize->add_section ('section_about_box2', array(
    'panel' => 'opt_about',
    'title' => 'Box 2',
  ));
  $wp_customize->add_setting ('about_box2_banner',array(
    'default' => ''
  ));
  $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,'about_box2_banner',array(
    'label'      => 'Ảnh banner chính giữa',
    'description' => 'Chọn ảnh',
    'section'    => 'section_about_box2',
    'settings'   => 'about_box2_banner',
  )));

  $wp_customize->add_setting ('about_box2_tamnhin_icon',array(
    'default' => ''
  ));
  $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,'about_box2_tamnhin_icon',array(
    'label'      => 'Icon tầm nhìn',
    'description' => 'Chọn ảnh',
    'section'    => 'section_about_box2',
    'settings'   => 'about_box2_tamnhin_icon',
  )));
  $wp_customize->add_setting ('about_box2_tamnhin_title',array(
    'default' => 'Tầm nhìn'
  ));
  $wp_customize->add_control('about_box2_tamnhin_title',array(
    'label'      => 'Tiêu đề Tầm nhìn',
    'description' => 'Nhập nội dung',
    'section'    => 'section_about_box2',
    'settings'   => 'about_box2_tamnhin_title',
    'type'       => 'text'
  ));
  $wp_customize->selective_refresh->add_partial('about_box2_tamnhin_title',array(
    'selector'        => '.about_box2_tamnhin_title',
  ));

  $wp_customize->add_setting ('about_box2_tamnhin_desc',array(
    'default' => ''
  ));
  $wp_customize->add_control(new Text_Editor_Custom_Control($wp_customize,'about_box2_tamnhin_desc',array(
    'label'      => 'Mô tả tầm nhìn',
    'description' => 'Nhập nội dung',
    'section'    => 'section_about_box2',
    'settings'   => 'about_box2_tamnhin_desc',
  )));
// 
  $wp_customize->add_setting ('about_box2_sumenh_icon',array(
    'default' => ''
  ));
  $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,'about_box2_sumenh_icon',array(
    'label'      => 'Icon Sứ mệnh',
    'description' => 'Chọn ảnh',
    'section'    => 'section_about_box2',
    'settings'   => 'about_box2_sumenh_icon',
  )));
  $wp_customize->add_setting ('about_box2_sumenh_title',array(
    'default' => 'Sứ mệnh'
  ));
  $wp_customize->add_control('about_box2_sumenh_title',array(
    'label'      => 'Tiêu đề Sứ mệnh',
    'description' => 'Nhập nội dung',
    'section'    => 'section_about_box2',
    'settings'   => 'about_box2_sumenh_title',
    'type'       => 'text'
  ));
  $wp_customize->selective_refresh->add_partial('about_box2_sumenh_title',array(
    'selector'        => '.about_box2_sumenh_title',
  ));

  $wp_customize->add_setting ('about_box2_sumenh_desc',array(
    'default' => ''
  ));
  $wp_customize->add_control(new Text_Editor_Custom_Control($wp_customize,'about_box2_sumenh_desc',array(
    'label'      => 'Mô tả Sứ mệnh',
    'description' => 'Nhập nội dung',
    'section'    => 'section_about_box2',
    'settings'   => 'about_box2_sumenh_desc',
  )));

// box3
   $wp_customize->add_section ('section_about_box3', array(
    'panel' => 'opt_about',
    'title' => 'Box 3',
  ));
  $wp_customize->selective_refresh->add_partial('about_box3_num',array(
    'selector'        => '.about_box3_num',
  ));
  $wp_customize->add_setting ('about_box3_num',array(
    'default' => '4',
  ));
  $wp_customize->add_control ('about_box3_num',array(
    'label' => 'Số box số liệu',
    'description'   => 'Liên quan đến các ô bên dưới. Lưu xong nhấn F5 để số lượng nhập bên dưới cập nhật',
    'section' => 'section_about_box3',
    'type' => 'number',
  ));
  for ( $i = 1; $i <= _opt('about_box3_num'); $i++ ) :
    $wp_customize->add_setting ('about_box3_item_num_'.$i,array(
      'default' => ''
    ));
    $wp_customize->add_control('about_box3_item_num_'.$i,array(
      'label'      => 'Số liệu '.$i,
      'description' => 'Nhập nội dung',
      'section'    => 'section_about_box3',
      'settings'   => 'about_box3_item_num_'.$i,
      'type' => 'text',  
    ));
    $wp_customize->add_setting ('about_box3_item_desc_'.$i,array(
      'default' => ''
    ));
    $wp_customize->add_control('about_box3_item_desc_'.$i,array(
      'label'      => 'Mô tả '.$i,
      'description' => 'Nhập nội dung',
      'section'    => 'section_about_box3',
      'settings'   => 'about_box3_item_desc_'.$i,
      'type' => 'textarea',
    ));
  endfor;
  // box3
  $wp_customize->add_section ('section_about_box4', array(
    'panel' => 'opt_about',
    'title' => 'Box 4',
  ));
  $wp_customize->add_setting ('about_box4_title',array(
    'default' => 'Về chúng tôi'
  ));
  $wp_customize->add_control('about_box4_title',array(
    'label'      => 'Tiêu đề box',
    'description' => 'Nhập nội dung',
    'section'    => 'section_about_box4',
    'settings'   => 'about_box4_title',
    'type'       => 'text'
  ));
  $wp_customize->selective_refresh->add_partial('about_box4_title',array(
    'selector'        => '.about_box4_title',
  ));

  $wp_customize->add_setting ('about_box4_sub_title',array(
    'default' => 'Khơi dậy tiềm năng – <span>Chinh phục tri thức</span>'
  ));
  $wp_customize->add_control('about_box4_sub_title',array(
    'label'      => 'Tiêu đề box',
    'description' => 'Nhập nội dung',
    'section'    => 'section_about_box4',
    'settings'   => 'about_box4_sub_title',
    'type'       => 'textarea'
  ));

  $wp_customize->add_setting ('about_box4_desc',array(
    'default' => ''
  ));
  $wp_customize->add_control(new Text_Editor_Custom_Control($wp_customize,'about_box4_desc',array(
    'label'      => 'Mô tả',
    'description' => 'Nhập nội dung',
    'section'    => 'section_about_box4',
    'settings'   => 'about_box4_desc',
  )));

  $wp_customize->add_setting ('about_box4_btn',array(
    'default' => 'Khóa học'
  ));
  $wp_customize->add_control('about_box4_btn',array(
    'label'      => 'Tiêu đề nút',
    'description' => 'Nhập nội dung',
    'section'    => 'section_about_box4',
    'settings'   => 'about_box4_btn',
    'type'       => 'text'
  ));

  $wp_customize->add_setting ('about_box4_btn_link',array(
    'default' => '#'
  ));
  $wp_customize->add_control('about_box4_btn_link',array(
    'label'      => 'Link đăng ký',
    'description' => 'Nhập link',
    'section'    => 'section_about_box4',
    'settings'   => 'about_box4_btn_link',
    'type'       => 'text'
  ));

  $wp_customize->add_setting ('about_box4_banner',array(
    'default' => ''
  ));
  $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,'about_box4_banner',array(
    'label'      => 'Ảnh banner',
    'description' => 'Chọn ảnh',
    'section'    => 'section_about_box4',
    'settings'   => 'about_box4_banner',
  )));
}
add_action( 'customize_register', 'customizer_about' );
?>