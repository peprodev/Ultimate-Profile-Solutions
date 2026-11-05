<?php
/**
 * Modern UI: single order view inside the dashboard.
 *
 * Modern variant of profile/libs/templates/dash-orders-view.php.
 */

defined( 'ABSPATH' ) || exit;

global $PeproDevUPS_Profile;

$PeproDevUPS_Profile->change_dashboard_title( _x( 'View Order', 'user-dashboard', 'peprodev-ups' ) );

if ( ! function_exists( 'wc_get_order' ) ) {
	return;
}

$mj_order_id = isset( $_GET['view'] ) ? absint( wp_unslash( $_GET['view'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$mj_order    = $mj_order_id ? wc_get_order( $mj_order_id ) : false;
$mj_user     = wp_get_current_user();
$mj_allowed  = $mj_order && $mj_order instanceof WC_Order && (
	(int) $mj_order->get_user_id() === (int) $mj_user->ID
	|| ( ! $mj_order->get_user_id() && $mj_user->user_email && strtolower( $mj_order->get_billing_email() ) === strtolower( $mj_user->user_email ) )
	|| current_user_can( 'manage_woocommerce' )
);
$mj_back = $PeproDevUPS_Profile->get_profile_page( array( 'section' => 'orders' ) );

if ( ! $mj_allowed ) {
	echo '<div class="woocommerce-error">' . esc_html__( "No valid Order found or you don't have access to given order.", 'peprodev-ups' ) . '</div>';
	echo '<p><a class="btn mj-btn-primary" href="' . esc_url( $mj_back ) . '">' . esc_html__( 'Back to orders', 'peprodev-ups' ) . '</a></p>';
	return;
}

$mj_status  = $mj_order->get_status();
$mj_paid    = in_array( $mj_status, array( 'processing', 'completed' ), true );
$mj_notes   = $mj_order->get_customer_order_notes();
$mj_actions = wc_get_account_orders_actions( $mj_order );
unset( $mj_actions['view'] );
$mj_billing = $mj_order->get_formatted_billing_address();
$mj_ship    = $mj_order->needs_shipping_address() ? $mj_order->get_formatted_shipping_address() : '';

/**
 * Output of a WooCommerce order hook, so plugins that add content to the order view (licenses,
 * download keys, players, tracking, ...) show it here too.
 *
 * @param string $hook Action name.
 * @param array  $args Arguments.
 * @return string
 */
$mj_hook = function ( $hook, array $args ) {
	ob_start();
	do_action_ref_array( $hook, $args );
	return (string) ob_get_clean();
};

/**
 * Prints what a hook produced. Nothing is printed for an empty hook, and output with nothing to
 * see (a script, a style, a comment) is printed without a box, so it still works but leaves no
 * empty box behind.
 *
 * @param string $html     Output of the hook.
 * @param string $hook     Action name.
 * @param string $position Place in the order view, also the class suffix of the box.
 * @param bool   $card     Whether the box is a card of its own.
 */
$mj_box = function ( $html, $hook, $position, $card = true ) use ( $mj_order ) {
	/**
	 * Output of an order hook in the modern order view.
	 *
	 * @param string   $html     Output of the hook.
	 * @param string   $hook     Action name.
	 * @param WC_Order $order    Order.
	 * @param string   $position Place in the order view.
	 */
	$html = trim( (string) apply_filters( 'peprodev_ui_order_hook_html', trim( (string) $html ), $hook, $mj_order, $position ) );
	if ( '' === $html ) {
		return;
	}
	// rows of the "..._order_table_items" hooks are written for WooCommerce's table
	if ( false !== stripos( $html, '<tr' ) && false === stripos( $html, '<table' ) ) {
		$html = '<table class="shop_table mj-order__hook-table"><tbody>' . $html . '</tbody></table>';
	}
	/**
	 * Whether the output of an order hook needs a box.
	 *
	 * @param bool     $visible  Whether it has something to see.
	 * @param string   $html     Output of the hook.
	 * @param string   $hook     Action name.
	 * @param WC_Order $order    Order.
	 * @param string   $position Place in the order view.
	 */
	if ( ! apply_filters( 'peprodev_ui_order_hook_has_content', peprodev_ui_html_has_content( $html ), $html, $hook, $mj_order, $position ) ) {
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- output of other plugins' order hooks
		return;
	}
	$tag   = $card ? 'section' : 'div';
	$class = ( $card ? 'mj-card ' : '' ) . 'mj-order__hooks mj-order__hooks--' . sanitize_html_class( $position ) . ' woocommerce';
	echo '<' . $tag . ' class="' . esc_attr( $class ) . '">' . $html . '</' . $tag . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- output of other plugins' order hooks
};
?>
<div class="mj-order">
	<a class="mj-back" href="<?php echo esc_url( $mj_back ); ?>">
		<svg viewBox="0 0 256 256" aria-hidden="true"><path d="M221.66,133.66l-72,72a8,8,0,0,1-11.32-11.32L196.69,136H40a8,8,0,0,1,0-16H196.69L138.34,61.66a8,8,0,0,1,11.32-11.32l72,72A8,8,0,0,1,221.66,133.66Z"/></svg>
		<?php esc_html_e( 'Back to orders', 'peprodev-ups' ); ?>
	</a>

	<section class="mj-card mj-order__head">
		<div class="mj-order__title-row">
			<h3 class="mj-page-title"><?php /* translators: %s: order number. */ echo esc_html( sprintf( __( 'Order #%s', 'peprodev-ups' ), $mj_order->get_order_number() ) ); ?></h3>
			<span class="mj-status mj-status--<?php echo esc_attr( $mj_status ); ?>"><?php echo esc_html( wc_get_order_status_name( $mj_status ) ); ?></span>
		</div>
		<dl class="mj-order__meta">
			<div>
				<dt><?php esc_html_e( 'Order date', 'peprodev-ups' ); ?></dt>
				<dd><?php echo esc_html( wc_format_datetime( $mj_order->get_date_created() ) ); ?></dd>
			</div>
			<div>
				<dt><?php echo esc_html_x( 'Total', 'order', 'peprodev-ups' ); ?></dt>
				<dd><?php echo wp_kses_post( $mj_order->get_formatted_order_total() ); ?></dd>
			</div>
			<?php if ( $mj_order->get_payment_method_title() ) : ?>
				<div>
					<dt><?php esc_html_e( 'Payment method', 'peprodev-ups' ); ?></dt>
					<dd><?php echo esc_html( $mj_order->get_payment_method_title() ); ?></dd>
				</div>
			<?php endif; ?>
		</dl>
		<?php if ( $mj_actions ) : ?>
			<div class="mj-order__actions">
				<?php foreach ( $mj_actions as $mj_key => $mj_action ) : ?>
					<a href="<?php echo esc_url( $mj_action['url'] ); ?>" class="btn <?php echo 'pay' === $mj_key ? 'mj-btn-primary' : 'mj-btn-secondary'; ?> mj-order__action--<?php echo esc_attr( $mj_key ); ?>"><?php echo esc_html( $mj_action['name'] ); ?></a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</section>

	<?php if ( $mj_notes ) : ?>
		<section class="mj-card">
			<header class="mj-card__head">
				<h4 class="mj-card__title"><?php esc_html_e( 'Order updates', 'peprodev-ups' ); ?></h4>
			</header>
			<ol class="mj-timeline">
				<?php foreach ( $mj_notes as $mj_note ) : ?>
					<li>
						<time><?php echo esc_html( date_i18n( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), strtotime( $mj_note->comment_date ) ) ); ?></time>
						<div><?php echo wp_kses_post( wpautop( wptexturize( $mj_note->comment_content ) ) ); ?></div>
					</li>
				<?php endforeach; ?>
			</ol>
		</section>
	<?php endif; ?>

	<?php
	/*
	 * The hooks run in the order of the WooCommerce order page: "woocommerce_view_order" comes
	 * first, and this view takes the place of its "woocommerce_order_details_table" callback, so
	 * callbacks before and after that one land above and under the order, as they do there. All
	 * "woocommerce_order_details_*" hooks then run inside the details, in their own order.
	 */
	global $wp_filter;
	$mj_drawn = false;
	$mj_draw  = function () use ( &$mj_drawn, $mj_order, $mj_paid, $mj_billing, $mj_ship, $mj_hook, $mj_box ) {
		$mj_drawn = true;
		$mj_box( (string) ob_get_clean(), 'woocommerce_view_order', 'view-before' );
		include __DIR__ . '/dash-orders-view-details.php';
		ob_start();
	};
	$mj_priority = has_action( 'woocommerce_view_order', 'woocommerce_order_details_table' );
	if ( false === $mj_priority ) {
		add_action( 'woocommerce_view_order', $mj_draw );
	} else {
		$mj_table = $wp_filter['woocommerce_view_order']->callbacks[ $mj_priority ]['woocommerce_order_details_table']['function'];
		$wp_filter['woocommerce_view_order']->callbacks[ $mj_priority ]['woocommerce_order_details_table']['function'] = $mj_draw;
	}
	ob_start();
	do_action( 'woocommerce_view_order', $mj_order->get_id() );
	if ( false === $mj_priority ) {
		remove_action( 'woocommerce_view_order', $mj_draw );
	} elseif ( isset( $wp_filter['woocommerce_view_order']->callbacks[ $mj_priority ]['woocommerce_order_details_table'] ) ) {
		$wp_filter['woocommerce_view_order']->callbacks[ $mj_priority ]['woocommerce_order_details_table']['function'] = $mj_table;
	}
	if ( ! $mj_drawn ) { // a callback took the table off the hook while it ran
		$mj_draw();
	}
	$mj_box( (string) ob_get_clean(), 'woocommerce_view_order', 'view-after' );
	?>
</div>
