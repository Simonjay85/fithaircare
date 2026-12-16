<?php
/** Exercise a trial order in an uncommitted database transaction. Keep no customer records. */
if(!defined('WP_CLI')||!WP_CLI||wp_get_environment_type()!=='staging'||home_url()!=='https://fithaircare.vn'||!file_exists(WPMU_PLUGIN_DIR.'/fit-preview.php'))exit(1);
global $wpdb;
function check_fit($yes,$msg){if(!$yes)throw new Exception($msg);echo "PASS $msg\n";}
function getfit($sku){return wc_get_product(wc_get_product_id_by_sku('FIT-'.$sku));}
$wpdb->query('START TRANSACTION');
try{
 $codes=['SH-GIN-250','CO-GIN-250','KT-250'];
 foreach($codes as $sku){
  $p=getfit($sku);
  check_fit($p && !$p->is_in_stock(),$sku.' out of stock');
  wc_update_product_stock($p,12);
 }
 $trio=getfit('TRIO-GIN');
 check_fit($trio->is_in_stock(),'Trio available from component stock');
 $order=wc_create_order(['created_via'=>'fit-preview']);
 $order->update_meta_data('_fit_sync_test','yes');
 $order->set_payment_method('cod');
 $line=$order->add_product($trio,2);
 $order->calculate_totals();
 $order->save();
 check_fit((int)$order->get_total()===4800000,'trio qty 2 VND 4800000');
 $order->update_status('processing');
 wc_reduce_stock_levels($order->get_id());
 foreach($codes as $sku)check_fit((int)getfit($sku)->get_stock_quantity()===10,$sku.' reduced once');
 $refund=wc_create_refund(['order_id'=>$order->get_id(),'amount'=>2400000,'line_items'=>[$line=>['qty'=>1,'refund_total'=>2400000]],'restock_items'=>true,'refund_payment'=>false]);
 check_fit(!is_wp_error($refund),'partial refund');
 foreach($codes as $sku)check_fit((int)getfit($sku)->get_stock_quantity()===11,$sku.' partially restocked');
 $order=wc_get_order($order->get_id());$order->update_status('cancelled');
 foreach($codes as $sku)check_fit((int)getfit($sku)->get_stock_quantity()===12,$sku.' cancel restores remainder only');
}finally{
 $wpdb->query('ROLLBACK');wp_cache_flush();
}
