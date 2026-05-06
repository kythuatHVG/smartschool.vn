<?php
function customizer_lienhe( $wp_customize ) {
  $wp_customize->add_panel( 'opt_lienhe', array(
    'title' => __( 'Liên hệ'),
    'priority' => 120,
  ) );

  $wp_customize->add_section ('section_lienhe_head', array(
    'panel' => 'opt_lienhe',
    'title' => 'Liên hệ head',
  ));
  $wp_customize->add_setting ('lh_head_bg',array(
    'default' => ''
  ));
  $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,'lh_head_bg',array(
    'label'      => 'Ảnh nền box',
    'description' => 'Chọn ảnh',
    'section'    => 'section_lienhe_head',
    'settings'   => 'lh_head_bg',
  )));
  $wp_customize->add_setting ('lh_title_head',array(
    'default' => 'Liên hệ với chúng tôi'
  ));
  $wp_customize->add_control('lh_title_head',array(
    'label'      => 'Tiêu đề box',
    'description' => 'Nhập nội dung',
    'section'    => 'section_lienhe_head',
    'settings'   => 'lh_title_head',
    'type' => 'text',
  ));
  $wp_customize->selective_refresh->add_partial('lh_title_head',array(
    'selector'        => '.lh_title_head',
  ));

  $wp_customize->add_setting ('lh_desc_head',array(
    'default' => 'Với bất kỳ dự án viết luận văn nào chúng tôi đều tư vấn bằng toàn bộ tâm sức của mình để đảm bảo giá trị khách hàng nhận được là tốt nhất'
  ));
  $wp_customize->add_control('lh_desc_head',array(
    'label'      => 'Mô tả',
    'description' => 'Nhập nội dung',
    'section'    => 'section_lienhe_head',
    'settings'   => 'lh_desc_head',
    'type' => 'textarea',
  ));
  //
  $wp_customize->add_section ('section_lienhe_box1', array(
    'panel' => 'opt_lienhe',
    'title' => 'Box 1',
  ));
  $wp_customize->add_setting ('lh_title_box1',array(
    'default' => 'ARES SMART SCHOOL'
  ));
  $wp_customize->add_control('lh_title_box1',array(
    'label'      => 'Tiêu đề box',
    'description' => 'Nhập nội dung',
    'section'    => 'section_lienhe_box1',
    'settings'   => 'lh_title_box1',
    'type' => 'text',
  ));
  $wp_customize->selective_refresh->add_partial('lh_title_box1',array(
    'selector'        => '.lh_title_box1',
  ));

  $wp_customize->add_setting ('lienhe_box1_diachi',array(
    'default' => '<b>Trụ sở chính</b> 33 Trung Kính, Trung Hoà, Cầu giấy, Hà Nội'
  ));
  $wp_customize->add_control('lienhe_box1_diachi',array(
    'label'      => 'Địa chỉ ',
    'description' => 'Nhập nội dung',
    'section'    => 'section_lienhe_box1',
    'settings'   => 'lienhe_box1_diachi',
    'type'       => 'textarea',
  ));
  $wp_customize->add_setting ('lienhe_box1_email',array(
    'default' => '<b>Email</b> 12345HVG@gmail.com'
  ));
  $wp_customize->add_control('lienhe_box1_email',array(
    'label'      => 'Email',
    'description' => 'Nhập nội dung',
    'section'    => 'section_lienhe_box1',
    'settings'   => 'lienhe_box1_email',
    'type'       => 'textarea',
  ));
  $wp_customize->add_setting ('lienhe_box1_phone',array(
    'default' => '<b>Số điện thoại</b>0846020703'
  ));
  $wp_customize->add_control('lienhe_box1_phone',array(
    'label'      => 'Điện thoại',
    'description' => 'Nhập nội dung',
    'section'    => 'section_lienhe_box1',
    'settings'   => 'lienhe_box1_phone',
    'type'       => 'textarea',
  ));


  $wp_customize->add_setting ('lh_mxh_title',array(
    'default' => 'Follow các trang của ARES!'
  ));
  $wp_customize->add_control('lh_mxh_title',array(
    'label'      => 'Tiêu đề mạng xã hội',
    'description' => 'Nhập nội dung',
    'section'    => 'section_lienhe_box1',
    'settings'   => 'lh_mxh_title',
    'type' => 'text',
  ));
  $wp_customize->selective_refresh->add_partial('lh_mxh_title',array(
    'selector'        => '.lh_mxh_title',
  ));
  $wp_customize->add_setting ('lh_mxh_fb',array(
    'default' => '#'
  ));
  $wp_customize->add_control('lh_mxh_fb',array(
    'label'      => 'Link Facebook',
    'description' => 'Nhập link',
    'section'    => 'section_lienhe_box1',
    'settings'   => 'lh_mxh_fb',
  ));
  $wp_customize->selective_refresh->add_partial('lh_mxh_fb',array(
    'selector'        => '.lh_mxh_fb',
  ));
  $wp_customize->add_setting ('lh_mxh_yt',array(
    'default' => '#'
  ));
  $wp_customize->add_control('lh_mxh_yt',array(
    'label'      => 'Link Youtube',
    'description' => 'Nhập link',
    'section'    => 'section_lienhe_box1',
    'settings'   => 'lh_mxh_yt',
  ));
  $wp_customize->add_setting ('lh_mxh_in',array(
    'default' => '#'
  ));
  $wp_customize->add_control('lh_mxh_in',array(
    'label'      => 'Link Linkedin',
    'description' => 'Nhập link',
    'section'    => 'section_lienhe_box1',
    'settings'   => 'lh_mxh_in',
  ));
  $wp_customize->add_setting ('lh_mxh_x',array(
    'default' => '#'
  ));
  $wp_customize->add_control('lh_mxh_x',array(
    'label'      => 'Link X',
    'description' => 'Nhập link',
    'section'    => 'section_lienhe_box1',
    'settings'   => 'lh_mxh_x',
  ));

  $wp_customize->add_setting ('lh_form_title',array(
    'default' => 'Để lại thông tin của bạn ở đây!'
  ));
  $wp_customize->add_control('lh_form_title',array(
    'label'      => 'Tiêu đề Form liên hệ',
    'description' => 'Nhập nội dung',
    'section'    => 'section_lienhe_box1',
    'settings'   => 'lh_form_title',
    'type' => 'text',
  ));
  $wp_customize->selective_refresh->add_partial('lh_form_title',array(
    'selector'        => '.lh_form_title',
  ));
  // Map
  $wp_customize->add_section ('section_lh_map', array(
    'panel' => 'opt_lienhe',
    'title' => 'Box 2',
  ));

  $wp_customize->add_setting ('lh_map_iframe',array(
    'default' => ''
  ));
  $wp_customize->add_control('lh_map_iframe',array(
    'label'      => 'Iframe google map',
    'description' => 'Nhập iframe',
    'section'    => 'section_lh_map',
    'settings'   => 'lh_map_iframe',
    'type' => 'textarea',
  ));

}
add_action( 'customize_register', 'customizer_lienhe' );
?>