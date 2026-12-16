<?php
if(!defined('WP_CLI')||!WP_CLI||wp_get_environment_type()!=='staging'||home_url()!=='https://fithaircare.vn'||defined('FIT_SYNC_ENV')||!file_exists(WPMU_PLUGIN_DIR.'/fit-preview.php'))exit(1);
require '/var/lib/site-php/fitvn/qa/wp-content/mu-plugins/qa.php';
if(FIT_SYNC_ENV!=='local')exit(2);
define('FIT_SYNC_URL','http://127.0.0.1:18847/wp-json/motohub-fit/v1/sync');
global $wpdb;
$table=fit_motohub_connector_table();
if($wpdb->get_var("SELECT COUNT(*) FROM $table"))exit(3);
$wpdb->query('START TRANSACTION');
try {
 $p=wc_get_product(wc_get_product_id_by_sku('FIT-SH-GIN-250'));
 wc_update_product_stock($p,3);
 WC()->initialize_session();WC()->initialize_cart();
 WC()->customer->set_shipping_country('VN');
 WC()->customer->set_shipping_city('Hà Nội');
 foreach([1,2] as $q){
  WC()->cart->empty_cart();
  if(!WC()->cart->add_to_cart($p->get_parent_id(),$q,$p->get_id(),$p->get_variation_attributes()))throw new Exception('Cart failure');
  WC()->cart->calculate_totals();
  echo "Qty $q shipping ".WC()->cart->get_shipping_total()." via ".implode(',',array_keys(WC()->payment_gateways()->get_available_payment_gateways()))."\n";
 }
 $o=wc_create_order(['created_via'=>'fit-preview']);
 $o->update_meta_data('_fit_sync_test','yes');$o->add_product($p,1);$o->calculate_totals();$o->set_payment_method('bacs');$o->save();
 $o->update_status('completed');
 add_action("http_api_debug",function($r,$type,$cl,$args,$url){if($url===FIT_SYNC_URL)echo wp_json_encode([json_decode($args["body"])->status,json_decode(wp_remote_retrieve_body($r))],JSON_UNESCAPED_UNICODE)."\n";},10,5);
 echo wp_json_encode(fit_motohub_connector_process_queue())."\n";
 echo wp_json_encode($wpdb->get_results("SELECT status,last_http_status,last_error FROM $table"))."\n";
}finally{
 $wpdb->query('ROLLBACK');wp_cache_flush();
}
