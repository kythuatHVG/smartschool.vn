<?php
function customizer_header( $wp_customize ) {
  $wp_customize->add_panel( 'opt_header', array(
    'title' => __( 'Cấu hình đầu trang'),
    'priority' => 120,
  ) );
  $wp_customize->add_section ('section_header', array(
    'panel' => 'opt_header',
    'title' => 'Header Main',
  ));
  //
  $wp_customize->add_setting ('header_logo',array(
    'default' => ''
  ));
  $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,'header_logo',array(
    'label'      => 'Ảnh logo',
    'description' => 'Chọn ảnh kích thước 190x80px',
    'section'    => 'section_header',
    'settings'   => 'header_logo',
    'type' => 'image',
  )));
  $wp_customize->selective_refresh->add_partial('header_logo',array(
    'selector'        => '.header_logo',
  ));
  $wp_customize->add_setting ('header_btn',array(
    'default' => 'Đăng ký nhận tư vấn'
  ));
  $wp_customize->add_control('header_btn',array(
    'label'      => 'Tiêu đề nút',
    'description' => 'Nhập nội dung',
    'section'    => 'section_header',
    'settings'   => 'header_btn',
    'type' => 'text',
  ));

  $wp_customize->add_setting ('header_btn_link',array(
    'default' => '#'
  ));
  $wp_customize->add_control('header_btn_link',array(
    'label'      => 'Link liên hệ',
    'description' => 'Nhập nội dung',
    'section'    => 'section_header',
    'settings'   => 'header_btn_link',
    'type' => 'text',
  ));

}
add_action( 'customize_register', 'customizer_header' );
?>