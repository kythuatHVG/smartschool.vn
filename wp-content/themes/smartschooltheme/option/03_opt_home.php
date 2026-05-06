<?php
function customizer_home( $wp_customize ) {
  $wp_customize->add_panel( 'opt_home', array(
    'title' => __( 'Trang chủ'),
    'priority' => 120,
  ) );

  $wp_customize->add_section ('section_home_box1', array(
    'panel' => 'opt_home',
    'title' => 'Box 1',
  ));
  $wp_customize->add_setting ('home_box1_bg',array(
    'default' => ''
  ));
  $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,'home_box1_bg',array(
    'label'      => 'Ảnh nền box',
    'description' => 'Chọn ảnh',
    'section'    => 'section_home_box1',
    'settings'   => 'home_box1_bg',
  )));

  $wp_customize->add_setting ('home_box1_sub_title',array(
    'default' => 'Khai phá tiềm năng của mỗi người'
  ));
  $wp_customize->add_control('home_box1_sub_title',array(
    'label'      => 'Tiêu đề phụ',
    'description' => 'Nhập nội dung',
    'section'    => 'section_home_box1',
    'settings'   => 'home_box1_sub_title',
    'type'       => 'text'
  ));
  $wp_customize->add_setting ('home_box1_title',array(
    'default' => 'Nơi học tập '
  ));
  $wp_customize->add_control('home_box1_title',array(
    'label'      => 'Tiêu đề box',
    'description' => 'Nhập nội dung',
    'section'    => 'section_home_box1',
    'settings'   => 'home_box1_title',
    'type'       => 'text'
  ));
  $wp_customize->selective_refresh->add_partial('home_box1_title',array(
    'selector'        => '.home_box1_title',
  ));
  $wp_customize->add_setting ('home_box1_title2',array(
    'default' => 'Trở thành cuộc phiêu lưu thú vị'
  ));
  $wp_customize->add_control('home_box1_title2',array(
    'label'      => 'Tiêu đề box 2',
    'description' => 'Nhập nội dung',
    'section'    => 'section_home_box1',
    'settings'   => 'home_box1_title2',
    'type'       => 'text'
  ));

  $wp_customize->add_setting ('home_box1_desc',array(
    'default' => ''
  ));
  $wp_customize->add_control(new Text_Editor_Custom_Control($wp_customize,'home_box1_desc',array(
    'label'      => 'Mô tả',
    'description' => 'Nhập nội dung',
    'section'    => 'section_home_box1',
    'settings'   => 'home_box1_desc',
  )));

  $wp_customize->add_setting ('home_box1_btn1',array(
    'default' => '#'
  ));
  $wp_customize->add_control('home_box1_btn1',array(
    'label'      => 'Link đăng ký',
    'description' => 'Nhập link',
    'section'    => 'section_home_box1',
    'settings'   => 'home_box1_btn1',
    'type'       => 'text'
  ));
  $wp_customize->add_setting ('home_box1_btn2',array(
    'default' => '#'
  ));
  $wp_customize->add_control('home_box1_btn2',array(
    'label'      => 'Link tìm hiểu',
    'description' => 'Nhập link',
    'section'    => 'section_home_box1',
    'settings'   => 'home_box1_btn2',
    'type'       => 'text'
  ));

  $wp_customize->add_setting ('home_box1_banner',array(
    'default' => ''
  ));
  $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,'home_box1_banner',array(
    'label'      => 'Ảnh banner',
    'description' => 'Chọn ảnh',
    'section'    => 'section_home_box1',
    'settings'   => 'home_box1_banner',
  )));

  $wp_customize->add_setting ('home_box1_tk_item1_num',array(
    'default' => '1000+'
  ));
  $wp_customize->add_control('home_box1_tk_item1_num',array(
    'label'      => 'Số liệu 1',
    'description' => 'Nhập nội dung',
    'section'    => 'section_home_box1',
    'settings'   => 'home_box1_tk_item1_num',
    'type'       => 'text'
  ));
  $wp_customize->add_setting ('home_box1_tk_item1_desc',array(
    'default' => 'Học viên'
  ));
  $wp_customize->add_control('home_box1_tk_item1_desc',array(
    'label'      => 'Mô tả số liệu 1',
    'description' => 'Nhập nội dung',
    'section'    => 'section_home_box1',
    'settings'   => 'home_box1_tk_item1_desc',
    'type'       => 'text'
  ));

  $wp_customize->add_setting ('home_box1_tk_item1_icon',array(
    'default' => ''
  ));
  $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,'home_box1_tk_item1_icon',array(
    'label'      => 'Icon số liệu 1',
    'description' => 'Chọn icon',
    'section'    => 'section_home_box1',
    'settings'   => 'home_box1_tk_item1_icon',
  )));
//
  $wp_customize->add_setting ('home_box1_tk_item2_num',array(
    'default' => '96%'
  ));
  $wp_customize->add_control('home_box1_tk_item2_num',array(
    'label'      => 'Số liệu 2',
    'description' => 'Nhập nội dung',
    'section'    => 'section_home_box1',
    'settings'   => 'home_box1_tk_item2_num',
    'type'       => 'text'
  ));
  $wp_customize->add_setting ('home_box1_tk_item2_desc',array(
    'default' => 'Hài lòng về dịch vụ'
  ));
  $wp_customize->add_control('home_box1_tk_item2_desc',array(
    'label'      => 'Mô tả số liệu 2',
    'description' => 'Nhập nội dung',
    'section'    => 'section_home_box1',
    'settings'   => 'home_box1_tk_item2_desc',
    'type'       => 'text'
  ));

  $wp_customize->add_setting ('home_box1_tk_item2_icon',array(
    'default' => ''
  ));
  $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,'home_box1_tk_item2_icon',array(
    'label'      => 'Icon số liệu 2',
    'description' => 'Chọn icon',
    'section'    => 'section_home_box1',
    'settings'   => 'home_box1_tk_item2_icon',
  )));
// box2
  $wp_customize->add_section ('section_home_box2', array(
    'panel' => 'opt_home',
    'title' => 'Box 2',
  ));

  $wp_customize->add_setting ('home_box2_num',array(
    'default' => '5',
  ));
  $wp_customize->add_control ('home_box2_num',array(
    'label' => 'Số dịch vụ',
    'description'   => 'Liên quan đến các ô bên dưới. Lưu xong nhấn F5 để số lượng nhập bên dưới cập nhật',
    'section' => 'section_home_box2',
    'type' => 'number',
  ));
  for ( $i = 1; $i <= _opt('home_box2_num'); $i++ ) :
    $wp_customize->add_setting ('home_box2_item_title_'.$i,array(
      'default' => ''
    ));
    $wp_customize->add_control('home_box2_item_title_'.$i,array(
      'label'      => 'Tên dịch vụ '.$i,
      'description' => 'Nhập nội dung',
      'section'    => 'section_home_box2',
      'settings'   => 'home_box2_item_title_'.$i,
      'type' => 'text',  
    ));
    $wp_customize->add_setting ('home_box2_item_desc_'.$i,array(
      'default' => ''
    ));
    $wp_customize->add_control(new Text_Editor_Custom_Control($wp_customize,'home_box2_item_desc_'.$i,array(
      'label'      => 'Mô tả '.$i,
      'description' => 'Nhập nội dung',
      'section'    => 'section_home_box2',
      'settings'   => 'home_box2_item_desc_'.$i,
    )));
    $wp_customize->add_setting ('home_box2_item_link_'.$i,array(
      'default' => ''
    ));
    $wp_customize->add_control('home_box2_item_link_'.$i,array(
      'label'      => 'Link dịch vụ '.$i,
      'description' => 'Nhập link',
      'section'    => 'section_home_box2',
      'settings'   => 'home_box2_item_link_'.$i,
      'type' => 'text',  
    ));
    $wp_customize->add_setting ('home_box2_item_banner_'.$i,array(
      'default' => ''
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,'home_box2_item_banner_'.$i,array(
      'label'      => 'Ảnh banner '.$i,
      'description' => 'Chọn ảnh',
      'section'    => 'section_home_box2',
      'settings'   => 'home_box2_item_banner_'.$i,
    )));
  endfor;

  // box3
  $wp_customize->add_section ('section_home_box3', array(
    'panel' => 'opt_home',
    'title' => 'Box 3',
  ));
  $wp_customize->add_setting ('home_box3_title',array(
    'default' => 'Gặp gỡ đội ngũ chuyên gia tại ARES'
  ));
  $wp_customize->add_control('home_box3_title',array(
    'label'      => 'Tiêu đề box',
    'description' => 'Nhập nội dung',
    'section'    => 'section_home_box3',
    'settings'   => 'home_box3_title',
    'type'       => 'text'
  ));
  $wp_customize->selective_refresh->add_partial('home_box3_title',array(
    'selector'        => '.home_box3_title',
  ));
  $wp_customize->add_setting ('home_box3_desc',array(
    'default' => ''
  ));
  $wp_customize->add_control('home_box3_desc',array(
    'label'      => 'Mô tả',
    'description' => 'Nhập nội dung',
    'section'    => 'section_home_box3',
    'settings'   => 'home_box3_desc',
    'type'       => 'textarea'
  ));
  $wp_customize->add_setting ('home_box3_num',array(
    'default' => '3',
  ));
  $wp_customize->add_control ('home_box3_num',array(
    'label' => 'Số giáo viên',
    'description'   => 'Liên quan đến các ô bên dưới. Lưu xong nhấn F5 để số lượng nhập bên dưới cập nhật',
    'section' => 'section_home_box3',
    'type' => 'number',
  ));
  for ( $i = 1; $i <= _opt('home_box3_num'); $i++ ) :
    $wp_customize->add_setting ('home_box3_item_banner_'.$i,array(
      'default' => ''
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,'home_box3_item_banner_'.$i,array(
      'label'      => 'Ảnh banner '.$i,
      'description' => 'Chọn ảnh',
      'section'    => 'section_home_box3',
      'settings'   => 'home_box3_item_banner_'.$i,
    )));
    $wp_customize->add_setting ('home_box3_item_title_'.$i,array(
      'default' => ''
    ));
    $wp_customize->add_control('home_box3_item_title_'.$i,array(
      'label'      => 'Tên giáo viên '.$i,
      'description' => 'Nhập nội dung',
      'section'    => 'section_home_box3',
      'settings'   => 'home_box3_item_title_'.$i,
      'type' => 'text',  
    ));
    $wp_customize->add_setting ('home_box3_item_desc_'.$i,array(
      'default' => ''
    ));
    $wp_customize->add_control(new Text_Editor_Custom_Control($wp_customize,'home_box3_item_desc_'.$i,array(
      'label'      => 'Mô tả '.$i,
      'description' => 'Nhập nội dung',
      'section'    => 'section_home_box3',
      'settings'   => 'home_box3_item_desc_'.$i,
    )));
  endfor;

}
add_action( 'customize_register', 'customizer_home' );
?>