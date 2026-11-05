<?php
/**
 * Modern UI: the order inside the single order view (dash-orders-view.php).
 *
 * Follows order/order-details.php and order/order-details-customer.php of WooCommerce: the same
 * hooks and filters in the same order. Runs in place of "woocommerce_order_details_table".
 *
 * @var WC_Order $mj_order
 * @var bool     $mj_paid
 * @var string   $mj_billing
 * @var string   $mj_ship
 * @var callable $mj_hook
 * @var callable $mj_box
 */

defined( 'ABSPATH' ) || exit;
?>
	<?php $mj_box( $mj_hook( 'woocommerce_order_details_before_order_table', array( $mj_order ) ), 'woocommerce_order_details_before_order_table', 'before-table' ); ?>

	<section class="mj-card">
		<header class="mj-card__head">
			<h4 class="mj-card__title"><?php esc_html_e( 'Order details', 'peprodev-ups' ); ?></h4>
		</header>
		<?php $mj_box( $mj_hook( 'woocommerce_order_details_before_order_table_items', array( $mj_order ) ), 'woocommerce_order_details_before_order_table_items', 'items-before', false ); ?>
		<ul class="mj-order__items">
			<?php
			$mj_note_statuses = apply_filters( 'woocommerce_purchase_note_order_statuses', array( 'completed', 'processing' ) );
			foreach ( $mj_order->get_items( apply_filters( 'woocommerce_purchase_order_item_types', 'line_item' ) ) as $mj_item ) :
				if ( ! apply_filters( 'woocommerce_order_item_visible', true, $mj_item ) ) {
					continue;
				}
				$mj_product = is_callable( array( $mj_item, 'get_product' ) ) ? $mj_item->get_product() : false;
				$mj_link    = apply_filters( 'woocommerce_order_item_permalink', $mj_product && $mj_product->is_visible() ? $mj_product->get_permalink( $mj_item ) : '', $mj_item, $mj_order );
				$mj_name    = $mj_link ? '<a class="mj-order__name" href="' . esc_url( $mj_link ) . '">' . esc_html( $mj_item->get_name() ) . '</a>' : '<span class="mj-order__name">' . esc_html( $mj_item->get_name() ) . '</span>';
				$mj_qty     = '<span class="mj-order__qty">' . esc_html( sprintf( /* translators: %s: item quantity. */ __( 'Quantity: %s', 'peprodev-ups' ), number_format_i18n( $mj_item->get_quantity() ) ) ) . '</span>';
				$mj_note    = $mj_product && $mj_order->has_status( $mj_note_statuses ) ? $mj_product->get_purchase_note() : '';
				$mj_courses = array();
				if ( $mj_paid && $mj_product && function_exists( 'peprodev_ui_product_courses' ) ) {
					$mj_courses = peprodev_ui_product_courses( $mj_product->get_parent_id() ? $mj_product->get_parent_id() : $mj_product->get_id() );
				}
				?>
				<li class="<?php echo esc_attr( apply_filters( 'woocommerce_order_item_class', 'mj-order__item', $mj_item, $mj_order ) ); ?>">
					<?php $mj_item_id = $mj_item->get_id(); ?>
					<span class="mj-order__thumb">
						<?php echo $mj_product ? wp_kses_post( $mj_product->get_image( 'full' ) ) : wp_kses_post( wc_placeholder_img( 'full' ) ); ?>
					</span>
					<span class="mj-order__info">
						<?php echo wp_kses_post( apply_filters( 'woocommerce_order_item_name', $mj_name, $mj_item, (bool) $mj_link ) ); ?>
						<?php echo wp_kses_post( apply_filters( 'woocommerce_order_item_quantity_html', $mj_qty, $mj_item ) ); ?>
						<?php
						do_action( 'woocommerce_order_item_meta_start', $mj_item_id, $mj_item, $mj_order, false );
						wc_display_item_meta( $mj_item, array( 'before' => '<div class="mj-order__item-meta">', 'after' => '</div>' ) );
						do_action( 'woocommerce_order_item_meta_end', $mj_item_id, $mj_item, $mj_order, false );
						?>
						<?php if ( $mj_note ) : ?>
							<div class="mj-order__purchase-note"><?php echo wp_kses_post( wpautop( do_shortcode( $mj_note ) ) ); ?></div>
						<?php endif; ?>
					</span>
					<span class="mj-order__line"><?php echo wp_kses_post( $mj_order->get_formatted_line_subtotal( $mj_item ) ); ?></span>
					<?php foreach ( $mj_courses as $mj_course ) : ?>
						<a class="btn mj-btn-secondary mj-order__course" href="<?php echo esc_url( peprodev_ui_course_url( $mj_course ) ); ?>"><?php esc_html_e( 'View course', 'peprodev-ups' ); ?></a>
					<?php endforeach; ?>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php $mj_box( $mj_hook( 'woocommerce_order_details_after_order_table_items', array( $mj_order ) ), 'woocommerce_order_details_after_order_table_items', 'items-after', false ); ?>
		<dl class="mj-order__totals">
			<?php foreach ( $mj_order->get_order_item_totals() as $mj_key => $mj_total ) : ?>
				<div class="mj-order__total mj-order__total--<?php echo esc_attr( $mj_key ); ?>">
					<dt><?php echo esc_html( rtrim( wp_strip_all_tags( $mj_total['label'] ), ':' ) ); ?></dt>
					<dd><?php echo wp_kses_post( $mj_total['value'] ); ?></dd>
				</div>
			<?php endforeach; ?>
		</dl>
		<?php if ( $mj_order->get_customer_note() ) : ?>
			<p class="mj-order__note"><strong><?php esc_html_e( 'Note:', 'peprodev-ups' ); ?></strong> <?php echo wp_kses_post( nl2br( wptexturize( $mj_order->get_customer_note() ) ) ); ?></p>
		<?php endif; ?>
		<?php $mj_box( $mj_hook( 'woocommerce_order_details_after_order_table', array( $mj_order ) ), 'woocommerce_order_details_after_order_table', 'after', false ); ?>
	</section>

	<?php
	$mj_box( $mj_hook( 'woocommerce_after_order_details', array( $mj_order ) ), 'woocommerce_after_order_details', 'after-details' );
	$mj_bill_hook = $mj_hook( 'woocommerce_order_details_after_customer_address', array( 'billing', $mj_order ) );
	$mj_ship_hook = $mj_ship ? $mj_hook( 'woocommerce_order_details_after_customer_address', array( 'shipping', $mj_order ) ) : '';
	?>

	<?php if ( $mj_billing || $mj_ship || '' !== trim( $mj_bill_hook . $mj_ship_hook ) ) : ?>
		<section class="mj-card">
			<div class="mj-order__addresses">
				<?php if ( $mj_billing || '' !== trim( $mj_bill_hook ) ) : ?>
					<div>
						<h4 class="mj-card__title"><?php esc_html_e( 'Billing address', 'peprodev-ups' ); ?></h4>
						<address><?php echo wp_kses_post( $mj_billing ); ?>
							<?php if ( $mj_order->get_billing_phone() ) : ?>
								<br><span dir="ltr"><?php echo esc_html( $mj_order->get_billing_phone() ); ?></span>
							<?php endif; ?>
							<?php if ( $mj_order->get_billing_email() ) : ?>
								<br><span dir="ltr"><?php echo esc_html( $mj_order->get_billing_email() ); ?></span>
							<?php endif; ?>
						</address>
						<?php $mj_box( $mj_bill_hook, 'woocommerce_order_details_after_customer_address', 'address-billing', false ); ?>
					</div>
				<?php endif; ?>
				<?php if ( $mj_ship ) : ?>
					<div>
						<h4 class="mj-card__title"><?php esc_html_e( 'Shipping address', 'peprodev-ups' ); ?></h4>
						<address><?php echo wp_kses_post( $mj_ship ); ?></address>
						<?php $mj_box( $mj_ship_hook, 'woocommerce_order_details_after_customer_address', 'address-shipping', false ); ?>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php $mj_box( $mj_hook( 'woocommerce_order_details_after_customer_details', array( $mj_order ) ), 'woocommerce_order_details_after_customer_details', 'customer' ); ?>
