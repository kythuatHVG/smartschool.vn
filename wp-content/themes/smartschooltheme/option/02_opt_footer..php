<?php
function customizer_footer( $wp_customize ) {
  $wp_customize->add_panel( 'opt_footer', array(
    'title' => __( 'Cấu hình chân trang'),
    'priority' => 120,
  ) );
  // Cột 1
  $wp_customize->add_section ('section_form_tuvan', array(
    'panel' => 'opt_footer',
    'title' => 'Thiết box tư vấn',
  ));
  $wp_customize->add_setting ('form_tuvan_bg',array(
    'default' => ''
  ));
  $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,'form_tuvan_bg',array(
    'label'      => 'Ảnh nền box',
    'description' => 'Chọn ảnh',
    'section'    => 'section_form_tuvan',
    'type' => 'image',
  )));

  $wp_customize->add_setting ('form_tuvan_title',array(
    'default' => 'Bạn có điều cần thắc mắc?'
  ));
  $wp_customize->add_control('form_tuvan_title',array(
    'label'      => 'Tiêu đề box',
    'description' => 'Nhập nội dung',
    'section'    => 'section_form_tuvan',
    'settings'   => 'form_tuvan_title',
  ));
  $wp_customize->selective_refresh->add_partial('form_tuvan_title',array(
    'selector'        => '.form_tuvan_title',
  ));
  $wp_customize->add_setting ('form_tuvan_desc',array(
    'default' => ''
  ));
  $wp_customize->add_control('form_tuvan_desc',array(
    'label'      => 'Mô tả',
    'description' => 'Nhập nội dung',
    'section'    => 'section_form_tuvan',
    'settings'   => 'form_tuvan_desc',
    'type'       => 'textarea'
  ));

  $wp_customize->add_setting ('form_tuvan_diachi',array(
    'default' => '<b>Địa chỉ:</b> 33 Trung Kính, Cầu Giấy, Hà Nội'
  ));
  $wp_customize->add_control('form_tuvan_diachi',array(
    'label'      => 'Địa chỉ',
    'description' => 'Nhập nội dung',
    'section'    => 'section_form_tuvan',
    'settings'   => 'form_tuvan_diachi',
    'type'       => 'textarea'
  ));
  $wp_customize->add_setting ('form_tuvan_phone',array(
    'default' => '<b>Hotline:</b> Mobile:(+84)846020703/Tel:(+84)12346789'
  ));
  $wp_customize->add_control('form_tuvan_phone',array(
    'label'      => 'Hotline',
    'description' => 'Nhập nội dung',
    'section'    => 'section_form_tuvan',
    'settings'   => 'form_tuvan_phone',
    'type'       => 'textarea'
  ));
  $wp_customize->add_setting ('form_tuvan_email',array(
    'default' => '<b>Hotline:</b> Mobile:(+84)846020703/Tel:(+84)12346789'
  ));
  $wp_customize->add_control('form_tuvan_email',array(
    'label'      => 'Email',
    'description' => 'Nhập nội dung',
    'section'    => 'section_form_tuvan',
    'settings'   => 'form_tuvan_email',
    'type'       => 'textarea'
  ));

  // Cột 1
  $wp_customize->add_section ('section_ft_col1', array(
    'panel' => 'opt_footer',
    'title' => 'Thiết lập Cột 1',
  ));

  $wp_customize->add_setting ('ft_bg',array(
    'default' => ''
  ));
  $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,'ft_bg',array(
    'label'      => 'Ảnh nền chân trang',
    'description' => 'Chọn ảnh',
    'section'    => 'section_ft_col1',
    'type' => 'image',
  )));

  $wp_customize->add_setting ('ft_logo',array(
    'default' => ''
  ));
  $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,'ft_logo',array(
    'label'      => 'Logo chân trang',
    'description' => 'Chọn ảnh',
    'section'    => 'section_ft_col1',
    'type' => 'image',
  )));
  $wp_customize->selective_refresh->add_partial('ft_logo',array(
    'selector'        => '.ft_logo',
  ));

  $wp_customize->add_setting ('ft_col1_title',array(
    'default' => 'Ares Smart School'
  ));
  $wp_customize->add_control('ft_col1_title',array(
    'label'      => 'Tiêu đề',
    'description' => 'Nhập nội dung',
    'section'    => 'section_ft_col1',
    'settings'   => 'ft_col1_title',
  ));
  $wp_customize->selective_refresh->add_partial('ft_col1_title',array(
    'selector'        => '.ft_col1_title',
  ));
  $wp_customize->add_setting ('ft_col1_diachi',array(
    'default' => ''
  ));
  $wp_customize->add_control(new Text_Editor_Custom_Control($wp_customize,'ft_col1_diachi',array(
    'label'      => 'Địa chỉ',
    'description' => 'Nhập nội dung',
    'section'    => 'section_ft_col1',
    'settings'   => 'ft_col1_diachi',
  )));

  $wp_customize->add_setting ('ft_col1_phone',array(
    'default' => ''
  ));
  $wp_customize->add_control(new Text_Editor_Custom_Control($wp_customize,'ft_col1_phone',array(
    'label'      => 'Điện thoại',
    'description' => 'Nhập nội dung',
    'section'    => 'section_ft_col1',
    'settings'   => 'ft_col1_phone',
  )));

  $wp_customize->add_setting ('ft_col1_email',array(
    'default' => ''
  ));
  $wp_customize->add_control(new Text_Editor_Custom_Control($wp_customize,'ft_col1_email',array(
    'label'      => 'Email',
    'description' => 'Nhập nội dung',
    'section'    => 'section_ft_col1',
    'settings'   => 'ft_col1_email',
  )));

  // Cột 2
  $wp_customize->add_section ('section_ft_col2', array(
    'panel' => 'opt_footer',
    'title' => 'Thiết lập Cột 2',
  ));
  $wp_customize->add_setting ('ft_col2_title',array(
    'default' => 'Liên hệ với chúng tôi'
  ));
  $wp_customize->add_control('ft_col2_title',array(
    'label'      => 'Tiêu đề box',
    'description' => 'Nhập nội dung',
    'section'    => 'section_ft_col2',
    'settings'   => 'ft_col2_title',
    'type'       => 'text',
  ));
  $wp_customize->add_setting ('ft_mxh_fb',array(
    'default' => '#'
  ));
  $wp_customize->add_control('ft_mxh_fb',array(
    'label'      => 'Link Facebook',
    'description' => 'Nhập link',
    'section'    => 'section_ft_col2',
    'settings'   => 'ft_mxh_fb',
  ));
  $wp_customize->selective_refresh->add_partial('ft_mxh_fb',array(
    'selector'        => '.ft_mxh_fb',
  ));
  $wp_customize->add_setting ('ft_mxh_yt',array(
    'default' => '#'
  ));
  $wp_customize->add_control('ft_mxh_yt',array(
    'label'      => 'Link Youtube',
    'description' => 'Nhập link',
    'section'    => 'section_ft_col2',
    'settings'   => 'ft_mxh_yt',
  ));
  $wp_customize->add_setting ('ft_mxh_in',array(
    'default' => '#'
  ));
  $wp_customize->add_control('ft_mxh_in',array(
    'label'      => 'Link Linkedin',
    'description' => 'Nhập link',
    'section'    => 'section_ft_col2',
    'settings'   => 'ft_mxh_in',
  ));
  $wp_customize->add_setting ('ft_mxh_x',array(
    'default' => '#'
  ));
  $wp_customize->add_control('ft_mxh_x',array(
    'label'      => 'Link X',
    'description' => 'Nhập link',
    'section'    => 'section_ft_col2',
    'settings'   => 'ft_mxh_x',
  ));

  // Bản quyền
  $wp_customize->add_section ('section_ft_copyright', array(
    'panel' => 'opt_footer',
    'title' => 'Bản quyền',
  ));

  $wp_customize->add_setting ('ft_copyright_text',array(
    'default' => '© 2025 ARES All Rights Reserved.'
  ));
  $wp_customize->add_control('ft_copyright_text',array(
    'label'      => 'Mô tả',
    'description' => 'Nhập nội dung',
    'section'   => 'section_ft_copyright',
    'type' => 'textarea',
  ));
  $wp_customize->selective_refresh->add_partial('ft_copyright_text',array(
    'selector'        => '.ft_copyright',
  ));

}
add_action( 'customize_register', 'customizer_footer' );
?>