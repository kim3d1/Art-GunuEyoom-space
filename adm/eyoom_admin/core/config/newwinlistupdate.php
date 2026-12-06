<?php
/**
 * @file    /adm/eyoom_admin/core/config/newwinlistupdate.php
 */
if (!defined('_EYOOM_IS_ADMIN_')) exit;

$sub_menu = "100310";

check_demo();

$post_count_chk = (isset($_POST['chk']) && is_array($_POST['chk'])) ? count($_POST['chk']) : 0;
$chk = (isset($_POST['chk']) && is_array($_POST['chk'])) ? $_POST['chk'] : array();
$act_button = isset($_POST['act_button']) ? strip_tags($_POST['act_button']) : '';

if (! $post_count_chk) {
    alert($act_button." 하실 항목을 하나 이상 체크하세요.");
}

auth_check_menu($auth, $sub_menu, 'w');

check_admin_token();

if ($act_button == "선택수정") {
    for ($i=0; $i<count((array)$_POST['chk']); $i++)
    {
        // 실제 번호를 넘김
        $k = isset($_POST['chk'][$i]) ? (int) $_POST['chk'][$i] : 0;
        $post_nw_id= isset($_POST['nw_id'][$k]) ? $_POST['nw_id'][$k] : '';
        $post_nw_sort= isset($_POST['nw_sort'][$k]) ? clean_xss_tags(trim($_POST['nw_sort'][$k])) : '1';

        $sql = " update {$g5['new_win_table']}
                    set nw_sort = '" . trim($post_nw_sort). "'
                    where nw_id = '" . sql_real_escape_string($post_nw_id) . "' ";
        sql_query($sql);
    }
    $message = "선택한 팝업정렬을 수정하였습니다.";

}

alert($message, G5_ADMIN_URL . '/?dir=config&amp;pid=newwinlist&amp;'.$qstr);