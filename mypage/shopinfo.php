<?php
define('_EYOOM_MYPAGE_',true);

$g5['title'] = '쇼핑정보';
$mpid = 'shopinfo';

include_once('./_common.php');

if (!$is_member) alert('회원만 접근하실 수 있습니다.');

// 스킨이 없는 테마는 제공되는 화면으로 이동
if (!is_file($eyoom_skin_path['mypage'].'/shopinfo.skin.html.php')) goto_url(((defined('G5_USE_SHOP') && G5_USE_SHOP) ? G5_SHOP_URL.'/mypage.php' : G5_URL.'/mypage/'));

include_once('../_head.php');
include_once($mypage_skin_path.'/shopinfo.php');
include_once('../_tail.php');