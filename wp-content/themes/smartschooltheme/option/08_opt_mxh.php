<?php
function customizer_mxh( $wp_customize ) {
  $wp_customize->add_panel( 'opt_mxh', array(
    'title' => __( 'Mạng xã hội'),
    'priority' => 120,
  ) );

  $wp_customize->add_section ('section_mxh_wd', array(
    'panel' => 'opt_mxh',
    'title' => 'Thiết lập liên kết',
  ));
  $wp_customize->selective_refresh->add_partial('wd_zalo',array(
    'selector'        => '.wd_zalo',
  ));
  $wp_customize->add_setting ('wd_zalo',array(
    'default' => '#'
  ));
  $wp_customize->add_control('wd_zalo',array(
    'label'      => 'Link zalo',
    'description' => 'Nhập số điện thoại',
    'section'    => 'section_mxh_wd',
    'settings'   => 'wd_zalo',
    'type' => 'text',
  ));
  $wp_customize->add_setting ('wd_mess',array(
    'default' => '#'
  ));
  $wp_customize->add_control('wd_mess',array(
    'label'      => 'Link messenger',
    'description' => 'Nhập link',
    'section'    => 'section_mxh_wd',
    'settings'   => 'wd_mess',
    'type' => 'text',
  ));
  $wp_customize->add_setting ('wd_phone',array(
    'default' => '#'
  ));
  $wp_customize->add_control('wd_phone',array(
    'label'      => 'Số hotline',
    'description' => 'Nhập số điện thoại',
    'section'    => 'section_mxh_wd',
    'settings'   => 'wd_phone',
    'type' => 'text',
  ));
}
add_action( 'customize_register', 'customizer_mxh' );
?>