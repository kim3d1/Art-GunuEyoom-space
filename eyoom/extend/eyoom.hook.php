<?php
/**
 * file : /eyoom/extend/eyoom.hook.php
 * 그누보드 훅(run_replace/run_event)에 이윰빌더 기능 연결
 */
if (!defined('_EYOOM_')) exit;

/**
 * 게시물 랜덤노출(rand()) 정렬 허용
 * 그누보드 5.6.54 bbs/list.php 는 get_board_sort_fields() 목록에 있는 정렬만 허용하므로
 * 이윰 게시판 설정의 '랜덤' 정렬이 무시되지 않도록 목록에 추가한다.
 */
if (function_exists('add_replace')) {
    add_replace('get_board_sort_fields', 'eyoom_board_sort_fields_rand', 10, 3);
}

function eyoom_board_sort_fields_rand($bo_sort_fields, $board = array(), $make_key_return = '') {
    if (!is_array($bo_sort_fields)) return $bo_sort_fields;
    foreach ($bo_sort_fields as $v) {
        if (isset($v[0]) && $v[0] === 'rand()') return $bo_sort_fields;
    }
    array_splice($bo_sort_fields, 1, 0, array(array('rand()', '랜덤')));
    return $bo_sort_fields;
}
