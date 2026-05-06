<?php
/**
 * My Account Dashboard
 *
 * Shows the first intro screen on the account dashboard.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/dashboard.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://docs.woocommerce.com/document/template-structure/
 * @package     WooCommerce/Templates
 * @version     2.6.0
  * @deprecated 2.6.0 this template file is no longer used. My Account shortcode uses orders.php.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}



$current_user = wp_get_current_user();
$customer_id = get_current_user_id();
$usermeta = get_user_meta( $customer_id , $meta_key = '' );
?>

<div class="row title_header_dashboard">
	<div class="col-md-12">
		<div class="page_title">
			<h1 class="title_head_account">
				Tài khoản của bạn
			</h1>
		</div>
		<p> Xin chào, <?php echo $current_user->display_name; ?></p>

<!-- <p><?php
	printf(
		__( 'From your account dashboard you can view your <a href="%1$s">recent orders</a>, manage your <a href="%2$s">shipping and billing addresses</a>, and <a href="%3$s">edit your password and account details</a>.', 'woocommerce' ),
		esc_url( wc_get_endpoint_url( 'orders' ) ),
		esc_url( wc_get_endpoint_url( 'edit-address' ) ),
		esc_url( wc_get_endpoint_url( 'edit-account' ) )
	);
	?></p> -->

</div>
</div>
<div class="row transaction_history">
	<div class="col-md-9 ">
		<div class="form_signed_up">
			<h3 class="widget-title">
				Lịch sử giao dịch
			</h3>
			<div class="recent_order">
				<?php 
				$my_orders_columns = apply_filters(
					'woocommerce_my_account_my_orders_columns',
					array(
						'order-number'  => esc_html__( 'Order', 'woocommerce' ),
						'order-date'    => esc_html__( 'Date', 'woocommerce' ),
						'order-status'  => esc_html__( 'Status', 'woocommerce' ),
						'order-total'   => esc_html__( 'Total', 'woocommerce' ),
						'order-actions' => '&nbsp;',
					)
				);

				$customer_orders = get_posts(
					apply_filters(
						'woocommerce_my_account_my_orders_query',
						array(
							
							'meta_key'    => '_customer_user',
							'meta_value'  => get_current_user_id(),
							'post_type'   => wc_get_order_types( 'view-orders' ),
							'post_status' => array_keys( wc_get_order_statuses() ),
						)
					)
				);
				if ( $customer_orders ) : ?>

					

					<table class="shop_table shop_table_responsive my_account_orders list_order">

						<thead>
							<tr>
								<?php foreach ( $my_orders_columns as $column_id => $column_name ) : ?>
									<th class="<?php echo esc_attr( $column_id ); ?>"><span class="nobr"><?php echo esc_html( $column_name ); ?></span></th>
								<?php endforeach; ?>
							</tr>
						</thead>

						<tbody>
							<?php
							foreach ( $customer_orders as $customer_order ) :
				$order      = wc_get_order( $customer_order ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.OverrideProhibited

				$item_count = $order->get_item_count();
				?>
				<tr class="order">
					<?php foreach ( $my_orders_columns as $column_id => $column_name ) : ?>
						<td class="<?php echo esc_attr( $column_id ); ?>" data-title="<?php echo esc_attr( $column_name ); ?>">
							<?php if ( has_action( 'woocommerce_my_account_my_orders_column_' . $column_id ) ) : ?>
								<?php do_action( 'woocommerce_my_account_my_orders_column_' . $column_id, $order ); ?>

								<?php elseif ( 'order-number' === $column_id ) : ?>
									<a href="<?php echo esc_url( $order->get_view_order_url() ); ?>">
										<?php echo _x( '#', 'hash before order number', 'woocommerce' ) . $order->get_order_number(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</a>

									<?php elseif ( 'order-date' === $column_id ) : ?>
										<time datetime="<?php echo esc_attr( $order->get_date_created()->date( 'c' ) ); ?>"><?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?></time>

										<?php elseif ( 'order-status' === $column_id ) : ?>
											<?php echo esc_html( wc_get_order_status_name( $order->get_status() ) ); ?>

											<?php elseif ( 'order-total' === $column_id ) : ?>
												<?php
												/* translators: 1: formatted order total 2: total order items */
								printf( _n( '%1$s for %2$s item', '%1$s for %2$s items', $item_count, 'woocommerce' ), $order->get_formatted_order_total(), $item_count ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
								?>

								<?php elseif ( 'order-actions' === $column_id ) : ?>
									<?php
									$actions = wc_get_account_orders_actions( $order );

									if ( ! empty( $actions ) ) {
									foreach ( $actions as $key => $action ) { // phpcs:ignore WordPress.WP.GlobalVariablesOverride.OverrideProhibited
										echo '<a href="' . esc_url( $action['url'] ) . '" class="view_detail_order ' . sanitize_html_class( $key ) . '">' . 'chi tiết' . '</a>';
									}
								}
								?>
							<?php endif; ?>
						</td>
					<?php endforeach; ?>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
<?php endif; ?>
</div>
</div>

</div>
<div class="col-md-3 ">
	<div class="block-account-wrap">
		<div class="block-title">
			<h3 class="widget-title">
				Thông tin tài khoản
			</h3>
		</div>
		<div class="block-content-signed-up">
			<p><i class="fa fa-user" aria-hidden="true"></i> <?php echo $usermeta['billing_first_name']['0']; ?> <?php echo $usermeta['billing_last_name']['0']; ?> </p>
			<p><i class="fa fa-map-marker" aria-hidden="true"> </i> <?php echo $usermeta['billing_address_1']['0']; ?> <?php echo $usermeta['billing_city']['0']; ?> 
		</p>
		<p><i class="fa fa-phone" aria-hidden="true"></i> <?php echo $usermeta['billing_phone']['0']; ?></p>
		<p><i class="fa fa-envelope" aria-hidden="true"></i> <?php echo $usermeta['billing_email']['0']; ?> 
	</p>
</div>
<div class="edit_account_btn">
	<a href="<?php echo esc_url( wc_get_endpoint_url( 'edit-address', 'thanh-toan' ) ); ?>" class="edit_account_address"> <i class="fa fa-book" aria-hidden="true"></i> Sổ địa chỉ</a>
	<a href="<?php echo	wc_logout_url();?>" class="logout_account"> Đăng xuất</a>
</div>
</div>
</div>
</div>
<?php

	/**
	 * My Account dashboard.
	 *
	 * @since 2.6.0
	 */
	do_action( 'woocommerce_account_dashboard' );

	/**
	 * Deprecated woocommerce_before_my_account action.
	 *
	 * @deprecated 2.6.0
	 */
	do_action( 'woocommerce_before_my_account' );

	/**
	 * Deprecated woocommerce_after_my_account action.
	 *
	 * @deprecated 2.6.0
	 */
	do_action( 'woocommerce_after_my_account' );

	/* Omit closing PHP tag at the end of PHP files to avoid "headers already sent" issues. */

