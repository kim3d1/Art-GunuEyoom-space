<?php
// 소모임 기능을 사용하는 사이트에서만 메뉴를 노출
if (!isset($somo)) return;

$menu['menu350'] = array (
    array('350000', '소모임 관리', G5_ADMIN_URL.'/?dir=somoim&amp;pid=config_form', 'somoim'),
    array('350100', '소모임 기본설정', G5_ADMIN_URL.'/?dir=somoim&amp;pid=config_form', 'somo_config'),
    array('350200', '정식 소모임 리스트', G5_ADMIN_URL.'/?dir=somoim&amp;pid=somo_list', 'somo_list'),
    array('350300', '미개설 신청 리스트', G5_ADMIN_URL.'/?dir=somoim&amp;pid=somo_apply', 'somo_apply'),
);
?>