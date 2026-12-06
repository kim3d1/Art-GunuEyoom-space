<?php
/**
 * @file    /adm/eyoom_admin/core/shop/inicisloglist.php
 */
if (!defined('_EYOOM_IS_ADMIN_')) exit;

$sub_menu = '400420';

auth_check_menu($auth, $sub_menu, 'r');

// INIpay PRO 결제 처리 현황은 그누보드 관리자 화면(상세·재확인 포함)을 그대로 사용한다.
goto_url(G5_ADMIN_URL . '/shop_admin/inicisloglist.php');
exit;
