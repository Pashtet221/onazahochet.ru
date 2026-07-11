<?php
// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

// BEGIN ENQUEUE PARENT ACTION
// AUTO GENERATED - Do not modify or remove comment markers above or below:

if ( !function_exists( 'chld_thm_cfg_locale_css' ) ):
    function chld_thm_cfg_locale_css( $uri ){
        if ( empty( $uri ) && is_rtl() && file_exists( get_template_directory() . '/rtl.css' ) )
            $uri = get_template_directory_uri() . '/rtl.css';
        return $uri;
    }
endif;
add_filter( 'locale_stylesheet_uri', 'chld_thm_cfg_locale_css' );

if ( !function_exists( 'chld_thm_cfg_parent_css' ) ):
    function chld_thm_cfg_parent_css() {
        wp_enqueue_style( 'chld_thm_cfg_parent', trailingslashit( get_template_directory_uri() ) . 'style.css', array( 'bootstrap','woodmart-style','wd-widget-price-filter','wd-widget-nav-mega-menu','wd-widget-nav','wd-widget-layered-nav-stock-status','wd-widget-product-list','wd-widget-slider-price-filter','wd-wp-gutenberg','wd-base-deprecated','wd-elementor-base','wd-woocommerce-base','wd-mod-star-rating','wd-woo-el-track-order','wd-woo-gutenberg','wd-woo-opt-hide-larger-price','wd-header-base','wd-mod-tools','wd-header-elements-base','wd-social-icons','wd-dropdown-aside','wd-mod-nav-menu-label','wd-header-search','wd-header-cart-side','wd-header-cart','wd-widget-shopping-cart','wd-section-title','wd-woo-categories-loop-layout-masonry','wd-categories-loop','wd-tabs','wd-product-tabs','wd-product-loop','wd-product-loop-standard','wd-woo-mod-add-btn-replace','wd-lazy-loading','wd-bordered-product','wd-woo-opt-stretch-cont','wd-owl-carousel','wd-mfp-popup','wd-woo-mod-product-labels','wd-woo-mod-product-labels-round','wd-info-box','wd-text-block','wd-banner','wd-slider','wd-animations','wd-widget-collapse','wd-footer-base','wd-scroll-top','wd-wd-search-results','wd-wd-search-form','wd-header-search-fullscreen','wd-header-search-fullscreen-1','wd-bottom-toolbar' ), '1.0' );
    }
endif;
add_action( 'wp_enqueue_scripts', 'chld_thm_cfg_parent_css', 10 );
         
if ( !function_exists( 'child_theme_configurator_css' ) ):
    function child_theme_configurator_css() {
        wp_enqueue_style( 'chld_thm_cfg_child', trailingslashit( get_stylesheet_directory_uri() ) . 'style.css', array(), '1.0' );
        wp_enqueue_script( 'customJs2', trailingslashit( get_stylesheet_directory_uri() ) . 'custom.js', array('jquery'), gelikon_checkout_assets_version(), true );
    }
endif;
add_action( 'wp_enqueue_scripts', 'child_theme_configurator_css', 10 );
// END ENQUEUE PARENT ACTION


/**
 * Checkout tweaks: pickup flow and order review layout.
 */
function gelikon_checkout_assets_version() {
	return '1.56';
}

function gelikon_is_pickup_from_posted_data( $posted_data = null ) {
	if ( null === $posted_data ) {
		$posted_data = $_POST;
	}

	$shipping_methods = array();

	if ( isset( $posted_data['shipping_method'] ) ) {
		$shipping_methods = (array) wp_unslash( $posted_data['shipping_method'] );
	}

	foreach ( $shipping_methods as $shipping_method ) {
		$shipping_method = wc_clean( $shipping_method );

		if ( false !== strpos( $shipping_method, 'local_pickup' ) ) {
			return true;
		}
	}

	$possible_fields = array(
		'billing_delivery_type',
		'billing_delivery_method',
		'billing__delivery',
		'billing_delivery',
		'delivery_type',
		'delivery_method',
		'order_delivery_type',
	);

	foreach ( $possible_fields as $field_name ) {
		if ( empty( $posted_data[ $field_name ] ) ) {
			continue;
		}

		$field_value = mb_strtolower( wc_clean( wp_unslash( $posted_data[ $field_name ] ) ) );

		if (
			false !== strpos( $field_value, 'самовывоз' ) ||
			false !== strpos( $field_value, 'samovyvoz' ) ||
			false !== strpos( $field_value, 'pickup' ) ||
			false !== strpos( $field_value, 'local_pickup' )
		) {
			return true;
		}
	}

	return false;
}

function gelikon_checkout_make_delivery_address_optional_for_pickup( $fields ) {
	$posted_data = $_POST;

	if ( isset( $_POST['post_data'] ) ) {
		parse_str( wp_unslash( $_POST['post_data'] ), $posted_data );
	}

	if ( ! gelikon_is_pickup_from_posted_data( $posted_data ) ) {
		return $fields;
	}

	$address_fields = array( 'billing_address_1', 'billing_address_2', 'shipping_address_1', 'shipping_address_2' );

	foreach ( $address_fields as $field_name ) {
		$field_group = 0 === strpos( $field_name, 'shipping_' ) ? 'shipping' : 'billing';

		if ( isset( $fields[ $field_group ][ $field_name ] ) ) {
			$fields[ $field_group ][ $field_name ]['required'] = false;
		}
	}

	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'gelikon_checkout_make_delivery_address_optional_for_pickup', 20 );

function gelikon_checkout_validate_delivery_method_and_address( $data, $errors ) {
	$chosen_shipping_methods = isset( $data['shipping_method'] ) ? array_filter( (array) $data['shipping_method'] ) : array();
	$has_delivery_choice     = ! empty( $chosen_shipping_methods );

	foreach ( $data as $field_name => $field_value ) {
		if ( ! is_string( $field_name ) || empty( $field_value ) ) {
			continue;
		}

		if ( preg_match( '/(delivery|shipping).*(type|method)|billing__delivery/', $field_name ) ) {
			$has_delivery_choice = true;
			break;
		}
	}

	if ( ! $has_delivery_choice ) {
		$errors->add( 'delivery_method_required', 'Пожалуйста, выберите способ получения заказа.' );
	}

	if ( gelikon_is_pickup_from_posted_data( $data ) ) {
		foreach ( array( 'billing_address_1', 'shipping_address_1' ) as $address_field ) {
			$error_code = 'required-field';
			if ( method_exists( $errors, 'remove' ) ) {
				$errors->remove( $error_code );
			}
		}
	}
}
add_action( 'woocommerce_after_checkout_validation', 'gelikon_checkout_validate_delivery_method_and_address', 20, 2 );

require get_theme_file_path() . '/woocommerce-order-status.php';

function add_php_data() { ?>
    <script>
    document.addEventListener('DOMContentLoaded', function(){ 
        let el = document.querySelectorAll('#order_data .order_data_column > h3');
        el.forEach(el => {
            if(el.innerText.replace(/\n/g, "") == 'ДоставкаИзменить') {
                el.classList.add('custom-class--249');
                //el.textContent = 'Заполняется менеджером';
            }
        });
		
		//let el2 = document.querySelector('[for="customer_note"]');
		//el2.innerText = 'ЗОНА ДОСТАВКИ:';
		
		// ----
		let el3 = document.querySelector('._billing__manager_field');
		let el4 = document.querySelector('#_billing__manager');
		console.log(el4.value)
		if(el4.value == '') {
		    el3.innerHTML = `
		        <label for="_billing__manager">Статус оплаты</label>
		        <select name="_billing__manager" id="_billing__manager">
		            <option value="#">-- Статус оплаты --</option>
		            <option value="Оплата наличными">Оплата наличными</option>
		            <option value="Оплачено">Оплачено</option>
		        </select>
		    `;
		    
		    document.querySelector('._billing__manager2_field ').style.cssText = 'display:none';
		} else if(el4.value == 'Оплата наличными') {
		    el3.innerHTML = `
		        <label for="_billing__manager">Статус оплаты</label>
		        <select name="_billing__manager" id="_billing__manager">
		            <option value="Оплата наличными" selected>Оплата наличными</option>
		            <option value="Оплачено">Оплачено</option>
		        </select>
		    `;
		    
		    document.querySelector('._billing__manager2_field ').style.cssText = 'display:block';
		} else if(el4.value == 'Оплачено') {
		    el3.innerHTML = `
		        <label for="_billing__manager">Статус оплаты</label>
		        <select name="_billing__manager" id="_billing__manager">
		            <option value="Оплата наличными">Оплата наличными</option>
		            <option value="Оплачено" selected>Оплачено</option>
		        </select>
		    `;
		    
		    document.querySelector('._billing__manager2_field ').style.cssText = 'display:none';
		}
		
		document.querySelector('select#_billing__manager').addEventListener('change', function(e) {
		    //console.log(e.target.value);
		    if(e.target.value == 'Оплата наличными') {
		       document.querySelector('._billing__manager2_field ').style.cssText = 'display:block'; 
		    } else {
		       document.querySelector('._billing__manager2_field ').style.cssText = 'display:none';
		    }
		});
    });
    </script>
    <style>
    .custom-class--249{position:relative}
    .custom-class--249:before{content:'Заполняется менеджером';position:relative;z-index:1}
	.custom-class--249>*{position:relative;z-index:1}
    .custom-class--249:after{content:'';background-color:#fff;position:absolute;left:0;top:0;width:100%;height:100%}
    </style>
<?php }

add_filter('admin_footer', 'add_php_data');
// Уберёт hentry из HTML
function remove_hentry_class($classes) {
    $classes = array_diff($classes, array('hentry'));
    return $classes;
}
add_filter('post_class', 'remove_hentry_class');













/**
 * Telegram-уведомления о заказах WooCommerce,
 * которые ожидают оплату дольше заданного времени.
 */

/**
 * Добавляем интервал WP-Cron — раз в минуту.
 *
 * @param array $schedules Интервалы WP-Cron.
 * @return array
 */
function gelikon_add_unpaid_orders_cron_interval( $schedules ) {

	$schedules['gelikon_every_minute'] = array(
		'interval' => MINUTE_IN_SECONDS,
		'display'  => 'Каждую минуту',
	);

	return $schedules;
}
add_filter( 'cron_schedules', 'gelikon_add_unpaid_orders_cron_interval' );


/**
 * Регистрируем задачу WP-Cron.
 */
function gelikon_schedule_unpaid_orders_check() {

	if ( ! wp_next_scheduled( 'gelikon_check_unpaid_orders_event' ) ) {
		wp_schedule_event(
			time() + MINUTE_IN_SECONDS,
			'gelikon_every_minute',
			'gelikon_check_unpaid_orders_event'
		);
	}
}
add_action( 'init', 'gelikon_schedule_unpaid_orders_check' );


/**
 * Удаляем старое расписание, если оно было создано
 * с другим интервалом.
 *
 * Можно временно вызвать через смену темы или вручную.
 */
function gelikon_reschedule_unpaid_orders_check() {

	$timestamp = wp_next_scheduled( 'gelikon_check_unpaid_orders_event' );

	if ( $timestamp ) {
		wp_unschedule_event(
			$timestamp,
			'gelikon_check_unpaid_orders_event'
		);
	}

	gelikon_schedule_unpaid_orders_check();
}


/**
 * Основная проверка неоплаченных заказов.
 */
function gelikon_check_unpaid_orders() {

	if ( ! function_exists( 'wc_get_orders' ) ) {
		return;
	}

	if (
		! defined( 'GELIKON_TELEGRAM_BOT_TOKEN' ) ||
		! defined( 'GELIKON_TELEGRAM_CHAT_ID' ) ||
		! GELIKON_TELEGRAM_BOT_TOKEN ||
		! GELIKON_TELEGRAM_CHAT_ID
	) {
		return;
	}

	$delay_minutes = defined( 'GELIKON_UNPAID_ORDER_MINUTES' )
		? absint( GELIKON_UNPAID_ORDER_MINUTES )
		: 10;

	if ( $delay_minutes < 1 ) {
		$delay_minutes = 10;
	}

	/*
	 * Ищем заказы, созданные раньше установленного времени.
	 */
	$before_timestamp = current_time( 'timestamp', true ) - ( $delay_minutes * MINUTE_IN_SECONDS );

	$orders = wc_get_orders(
		array(
			'status'         => array( 'pending' ),
			'limit'          => 50,
			'orderby'        => 'date',
			'order'          => 'ASC',
			'date_created'   => '<' . $before_timestamp,
			'return'         => 'objects',
		)
	);

	if ( empty( $orders ) ) {
		return;
	}

	foreach ( $orders as $order ) {

		if ( ! $order instanceof WC_Order ) {
			continue;
		}

		/*
		 * Дополнительно убеждаемся, что заказ всё ещё ожидает оплату.
		 */
		if ( ! $order->has_status( 'pending' ) ) {
			continue;
		}

		/*
		 * Не отправляем повторное уведомление по одному заказу.
		 */
		if ( 'yes' === $order->get_meta( '_gelikon_unpaid_telegram_sent', true ) ) {
			continue;
		}

		$date_created = $order->get_date_created();

		if ( ! $date_created ) {
			continue;
		}

		/*
		 * Рассчитываем, сколько минут заказ ожидает оплату.
		 */
		$order_timestamp = $date_created->getTimestamp();
		$current_time    = current_time( 'timestamp', true );
		$waiting_minutes = floor( ( $current_time - $order_timestamp ) / MINUTE_IN_SECONDS );

		if ( $waiting_minutes < $delay_minutes ) {
			continue;
		}

		$message = gelikon_build_unpaid_order_message(
			$order,
			$waiting_minutes
		);

		$result = gelikon_send_telegram_message( $message );

		/*
		 * Помечаем заказ только после успешной отправки.
		 */
		if ( true === $result ) {
			$order->update_meta_data( '_gelikon_unpaid_telegram_sent', 'yes' );
			$order->update_meta_data(
				'_gelikon_unpaid_telegram_sent_at',
				current_time( 'mysql' )
			);
			$order->save();
		} else {
			error_log(
				sprintf(
					'Не удалось отправить Telegram-уведомление по заказу #%d: %s',
					$order->get_id(),
					is_wp_error( $result ) ? $result->get_error_message() : 'Неизвестная ошибка'
				)
			);
		}
	}
}
add_action(
	'gelikon_check_unpaid_orders_event',
	'gelikon_check_unpaid_orders'
);


/**
 * Формирует текст Telegram-уведомления.
 *
 * @param WC_Order $order           Заказ.
 * @param int      $waiting_minutes Сколько минут ожидает оплату.
 * @return string
 */
function gelikon_build_unpaid_order_message( WC_Order $order, $waiting_minutes ) {

	$order_id     = $order->get_id();
	$order_number = $order->get_order_number();
	$customer     = trim(
		$order->get_billing_first_name() . ' ' .
		$order->get_billing_last_name()
	);

	$phone = $order->get_billing_phone();
	$email = $order->get_billing_email();

	/*
	 * wc_price() возвращает HTML, поэтому очищаем его для Telegram.
	 */
	$total = html_entity_decode(
		wp_strip_all_tags( $order->get_formatted_order_total() ),
		ENT_QUOTES,
		'UTF-8'
	);

	$payment_method = $order->get_payment_method_title();

	$edit_url = admin_url(
		'post.php?post=' . $order_id . '&action=edit'
	);

	/*
	 * Для WooCommerce с HPOS стандартная ссылка может отличаться.
	 */
	if (
		class_exists( '\Automattic\WooCommerce\Utilities\OrderUtil' ) &&
		\Automattic\WooCommerce\Utilities\OrderUtil::custom_orders_table_usage_is_enabled()
	) {
		$edit_url = admin_url(
			'admin.php?page=wc-orders&action=edit&id=' . $order_id
		);
	}

	$lines = array(
		'⚠️ Заказ долго ожидает оплату',
		'',
		'Заказ: #' . $order_number,
		'Ожидает оплату: ' . absint( $waiting_minutes ) . ' мин.',
		'Сумма: ' . $total,
	);

	if ( $customer ) {
		$lines[] = 'Покупатель: ' . $customer;
	}

	if ( $phone ) {
		$lines[] = 'Телефон: ' . $phone;
	}

	if ( $email ) {
		$lines[] = 'Email: ' . $email;
	}

	if ( $payment_method ) {
		$lines[] = 'Оплата: ' . $payment_method;
	}

	$lines[] = '';
	$lines[] = 'Открыть заказ: ' . $edit_url;

	return implode( "\n", $lines );
}


/**
 * Отправляет сообщение через Telegram Bot API.
 *
 * @param string $message Текст сообщения.
 * @return true|WP_Error
 */
function gelikon_send_telegram_message( $message ) {

	$token   = GELIKON_TELEGRAM_BOT_TOKEN;
	$chat_id = GELIKON_TELEGRAM_CHAT_ID;

	$url = sprintf(
		'https://api.telegram.org/bot%s/sendMessage',
		rawurlencode( $token )
	);

	$response = wp_remote_post(
		$url,
		array(
			'timeout' => 15,
			'body'    => array(
				'chat_id'                  => $chat_id,
				'text'                     => $message,
				'disable_web_page_preview' => true,
			),
		)
	);

	if ( is_wp_error( $response ) ) {
		return $response;
	}

	$status_code = wp_remote_retrieve_response_code( $response );
	$body        = wp_remote_retrieve_body( $response );
	$data        = json_decode( $body, true );

	if (
		200 !== $status_code ||
		empty( $data['ok'] )
	) {
		$error_message = ! empty( $data['description'] )
			? $data['description']
			: 'Telegram API вернул HTTP ' . $status_code;

		return new WP_Error(
			'gelikon_telegram_error',
			$error_message
		);
	}

	return true;
}


/**
 * Если заказ снова перешёл в статус "Ожидает оплаты",
 * разрешаем отправить новое уведомление.
 *
 * Например, заказ сначала отменили, а затем снова вернули
 * в статус pending.
 *
 * @param int      $order_id Заказ.
 * @param WC_Order $order    Объект заказа.
 */
function gelikon_reset_unpaid_notification_on_pending( $order_id, $order ) {

	if ( ! $order instanceof WC_Order ) {
		$order = wc_get_order( $order_id );
	}

	if ( ! $order ) {
		return;
	}

	$order->delete_meta_data( '_gelikon_unpaid_telegram_sent' );
	$order->delete_meta_data( '_gelikon_unpaid_telegram_sent_at' );
	$order->save();
}
add_action(
	'woocommerce_order_status_pending',
	'gelikon_reset_unpaid_notification_on_pending',
	10,
	2
);