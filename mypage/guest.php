<?php
define('_EYOOM_MYPAGE_',true);

$g5['title'] = '방명록';
$mpid = 'guest';

include_once('./_common.php');

if (!$is_member) alert('회원만 접근하실 수 있습니다.',G5_URL);

// 스킨이 없는 테마는 제공되는 화면으로 이동
if (!is_file($mypage_skin_path.'/guest.php')) goto_url(G5_URL.'/?'.urlencode($member['mb_id']));

include_once('../_head.php');
include_once($mypage_skin_path.'/guest.php');
include_once('../_tail.php');