<?php
/**
 * file : /eyoom/inc/shop.init.php
 */
if (!defined('_EYOOM_')) exit;

/**
 * SNS용 이미지/제목/내용 추가 메타태그
 */
if (isset($it_id) && !is_array($it_id)) {
	$og_meta = $eb->sns_open_graph();
	if ($og_meta) $config['cf_add_meta'] .= $og_meta;
	unset($og_meta);
}

/**
 * 쇼핑몰 코어 파일
 */
if ($eyoom_shop_controller = $shop->eyoom_shop_controller($pathinfo)) {
    /**
     * /shop/_common.php 역할
     */
    if (!defined('G5_USE_SHOP') || !G5_USE_SHOP)
        die('<p>쇼핑몰 설치 후 이용해 주십시오.</p>');

    /**
     * 쇼핑몰 문맥에서는 최고관리자만 관리자로 인정 (G5 5.6.54)
     */
    if (function_exists('get_super_admin_type')) $is_admin = get_super_admin_type($is_admin);

    /**
     * 정렬값 화이트리스트 검증 (G5 5.6.54 get_shop_item_sort)
     */
    $request_sort = (isset($_REQUEST['sort']) && is_string($_REQUEST['sort'])) ? $_REQUEST['sort'] : '';
    $request_sortodr = (isset($_REQUEST['sortodr']) && is_string($_REQUEST['sortodr'])) ? $_REQUEST['sortodr'] : '';
    if (function_exists('get_shop_item_sort')) {
        list($sort, $sortodr) = get_shop_item_sort($request_sort, $request_sortodr);
    } else {
        $sort = '';
        $sortodr = '';
    }
    unset($request_sort, $request_sortodr);

    define('_SHOP_', true);
    define('_SHOP_COMMON_', true);

    include_once(EYOOM_INC_PATH . '/html_process.php');

    /**
     * 치환파일 불러오기
     */
    include_once($eyoom_shop_controller);
    exit;
}
