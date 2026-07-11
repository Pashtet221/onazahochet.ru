<?php
//Создаем свой статус заказа "Новый"
function register_my_new_order_statuses() {
    register_post_status( 'wc-status-name', array(
        'label'                     => _x( 'Новый', 'Order status', 'textdomain' ),
        'public'                    => true,
        'exclude_from_search'       => false,
        'show_in_admin_all_list'    => true,
        'show_in_admin_status_list' => true,
        'label_count'               => _n_noop( 'Новый <span class="count">(%s)</span>', 'Новый <span class="count">(%s)</span>', 'textdomain' )
    ));
    
    register_post_status( 'wc-status-name2', array(
        'label'                     => _x( 'Согласован', 'Order status', 'textdomain' ),
        'public'                    => true,
        'exclude_from_search'       => false,
        'show_in_admin_all_list'    => true,
        'show_in_admin_status_list' => true,
        'label_count'               => _n_noop( 'Согласован <span class="count">(%s)</span>', 'Согласован <span class="count">(%s)</span>', 'textdomain' )
    ));
    
    register_post_status( 'wc-status-name3', array(
        'label'                     => _x( 'В печать', 'Order status', 'textdomain' ),
        'public'                    => true,
        'exclude_from_search'       => false,
        'show_in_admin_all_list'    => true,
        'show_in_admin_status_list' => true,
        'label_count'               => _n_noop( 'В печать <span class="count">(%s)</span>', 'В печать <span class="count">(%s)</span>', 'textdomain' )
    ));
    
    register_post_status( 'wc-status-name4', array(
        'label'                     => _x( 'В работе', 'Order status', 'textdomain' ),
        'public'                    => true,
        'exclude_from_search'       => false,
        'show_in_admin_all_list'    => true,
        'show_in_admin_status_list' => true,
        'label_count'               => _n_noop( 'В работе <span class="count">(%s)</span>', 'В работе <span class="count">(%s)</span>', 'textdomain' )
    ));
    
    register_post_status( 'wc-status-name5', array(
        'label'                     => _x( 'Принят на хранение', 'Order status', 'textdomain' ),
        'public'                    => true,
        'exclude_from_search'       => false,
        'show_in_admin_all_list'    => true,
        'show_in_admin_status_list' => true,
        'label_count'               => _n_noop( 'Принят на хранение <span class="count">(%s)</span>', 'Принят на хранение <span class="count">(%s)</span>', 'textdomain' )
    ));
    
    register_post_status( 'wc-status-name6', array(
        'label'                     => _x( 'Отгружен', 'Order status', 'textdomain' ),
        'public'                    => true,
        'exclude_from_search'       => false,
        'show_in_admin_all_list'    => true,
        'show_in_admin_status_list' => true,
        'label_count'               => _n_noop( 'Отгружен <span class="count">(%s)</span>', 'Отгружен <span class="count">(%s)</span>', 'textdomain' )
    ));
    
    register_post_status( 'wc-status-name7', array(
        'label'                     => _x( 'Доставлен', 'Order status', 'textdomain' ),
        'public'                    => true,
        'exclude_from_search'       => false,
        'show_in_admin_all_list'    => true,
        'show_in_admin_status_list' => true,
        'label_count'               => _n_noop( 'Доставлен <span class="count">(%s)</span>', 'Доставлен <span class="count">(%s)</span>', 'textdomain' )
    ));
    
    register_post_status( 'wc-status-name8', array(
        'label'                     => _x( 'В процессе возврата', 'Order status', 'textdomain' ),
        'public'                    => true,
        'exclude_from_search'       => false,
        'show_in_admin_all_list'    => true,
        'show_in_admin_status_list' => true,
        'label_count'               => _n_noop( 'В процессе возврата <span class="count">(%s)</span>', 'В процессе возврата <span class="count">(%s)</span>', 'textdomain' )
    ));
}

add_action( 'init', 'register_my_new_order_statuses' );
 
function my_new_wc_order_statuses( $order_statuses ) {
  $order_statuses['wc-status-name'] = _x( 'Новый', 'Order status', 'textdomain' );
  $order_statuses['wc-status-name2'] = _x( 'Согласован', 'Order status', 'textdomain' );
  $order_statuses['wc-status-name3'] = _x( 'В печать', 'Order status', 'textdomain' );
  $order_statuses['wc-status-name4'] = _x( 'В работе', 'Order status', 'textdomain' );
  $order_statuses['wc-status-name5'] = _x( 'Принят на хранение', 'Order status', 'textdomain' );
  $order_statuses['wc-status-name6'] = _x( 'Отгружен', 'Order status', 'textdomain' );
  $order_statuses['wc-status-name7'] = _x( 'Доставлен', 'Order status', 'textdomain' );
  $order_statuses['wc-status-name8'] = _x( 'В процессе возврата', 'Order status', 'textdomain' );
 
  return $order_statuses;
}

add_filter( 'wc_order_statuses', 'my_new_wc_order_statuses' );