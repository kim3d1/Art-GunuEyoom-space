<?php
if (!defined('_EYOOM_IS_ADMIN_')) exit;

// 메뉴들의 폴더명 리턴
function get_dirname() {
    global $amenu;

    // 메뉴 파일명에서 폴더명 추출
    foreach ($amenu as $key => $file) {
        $tmp = explode('.', $file);
        $dirname['menu'.($key*1).'00'] = $tmp[2];
    }
    return $dirname;
}

// 메뉴의 경로명 리턴
function get_path_info() {
    global $admin_menu, $dir, $submenu, $pid;

    $path[0]['title'] = 'Home';
    $path[1]['title'] = $admin_menu[$dir]['title'];
    foreach($admin_menu[$dir]['submenu'] as $key => $smenu) {
        if($pid == $smenu['pid']) {
            $path[2]['title'] = $smenu['title'];
        }
    }
    return $path;
}

// 기간별 통계
function get_visit_info($fr_date, $to_date='') {
    global $g5;

    // 하루 일자 지정
    if (!$fr_date) $fr_date = date('Y-m-d');
    if (!$to_date) $to_date = $fr_date;

    $sql = " select *, SUBSTRING(vi_time,1,2) as hour from {$g5['visit_table']} where vi_date between '{$fr_date}' and '{$to_date}' order by vi_id desc ";
    $result = sql_query($sql);
    $vi_cnt = $vi_br = $vi_os = $vi_dev = $vi_regist = $vi_domain = array();
    for ($i=0; $row=sql_fetch_array($result); $i++) {
        $brow = $row['vi_browser'];
        if(!$brow) $brow = eb_get_brow($row['vi_agent']);

        $os = $row['vi_os'];
        if(!$os) $os = eb_get_os($row['vi_agent']);

        $device = $row['vi_device'];
        $hour = $row['hour'] * 1;

        $vi_cnt[$hour][$i]  = $row;
        if (!isset($vi_br[$brow])) $vi_br[$brow] = 0;
        if (!isset($vi_os[$os])) $vi_os[$os] = 0;
        if (!isset($vi_dev[$device])) $vi_dev[$device] = 0;
        $vi_br[$brow] ++;
        $vi_os[$os] ++;
        $vi_dev[$device] ++;

        $str = $row['vi_referer'];
        preg_match("/^http[s]*:\/\/([\.\-\_0-9a-zA-Z]*)\//", $str, $match);
        $domain = isset($match[1]) ? $match[1] : '';
        if ($domain) {
            $domain = preg_replace("/^(www\.|search\.|dirsearch\.|dir\.search\.|dir\.|kr\.search\.|myhome\.)(.*)/", "\\2", $domain);
            if (!isset($vi_domain[$domain])) $vi_domain[$domain] = 0;
            $vi_domain[$domain] ++;
        }
        unset($domain, $str, $match);
    }

    /**
     * 그래프에 뿌려줄 내용에 순위적용 - 노출 갯수 제한
     */
    @arsort($vi_br);
    @arsort($vi_os);
    @arsort($vi_dev);
    @array_splice($vi_br, 6);
    @array_splice($vi_os, 6);
    @array_splice($vi_dev, 6);

    $sql = " select mb_id, SUBSTRING(mb_datetime,12,2) as hour from {$g5['member_table']} where mb_datetime between '{$fr_date} 00:00:00' and '{$to_date} 23:59:59' order by mb_datetime desc ";
    $result = sql_query($sql);
    for ($i=0; $row=sql_fetch_array($result); $i++) {
        $hour = $row['hour'] * 1;
        $vi_regist[$hour][$row['mb_id']] = $row['mb_id'];
    }

    $output['vi_cnt']       = $vi_cnt;
    $output['vi_br']        = $vi_br;
    $output['vi_os']        = $vi_os;
    $output['vi_dev']       = $vi_dev;
    $output['vi_regist']    = $vi_regist;
    $output['vi_domain']    = $vi_domain;

    return $output;
}

// 하루 활동기록 통계
function get_activity_info($fr_date, $to_date='') {
    global $g5;

    // 하루 일자 지정
    if (!$fr_date) $fr_date = date('Y-m-d');
    if (!$to_date) $to_date = $fr_date;

    $sql = " select *, SUBSTRING(act_regdt,12,2) as hour from {$g5['eyoom_activity']} where act_regdt between '{$fr_date} 00:00:00' and '{$to_date} 23:59:59' order by act_id desc ";
    $result = sql_query($sql);
    $act_login = $act_write = $act_cmt = array();
    for ($i=0; $row=sql_fetch_array($result); $i++) {
        unset($hour);
        $hour = $row['hour'] * 1;
        switch ($row['act_type']) {
            case 'login': if (!isset($act_login[$hour])) $act_login[$hour] = 0; $act_login[$hour]++; break;
            case 'new'  : if (!isset($act_write[$hour])) $act_write[$hour] = 0; $act_write[$hour]++; break;
            case 'cmt'  : if (!isset($act_cmt[$hour])) $act_cmt[$hour] = 0; $act_cmt[$hour]++; break;
        }
    }

    $output['login']    = $act_login;
    $output['write']    = $act_write;
    $output['cmt']      = $act_cmt;

    return $output;
}

// 일자별 활동기록 통계 - 하루 글쓰기, 댓글쓰기 총 갯수
function get_activity_date_sum($date) {
    global $g5;

    $date_set = implode(',', $date);

    $sql = " select * from {$g5['eyoom_activity']} where find_in_set(SUBSTRING(act_regdt, 1, 10), '{$date_set}') and (act_type='new' || act_type='cmt') ";
    $result = sql_query($sql);
    $info = array();
    for ($i=0; $row=sql_fetch_array($result); $i++) {
        $act_regdt = date('Y-m-d', strtotime($row['act_regdt']));
        $act_type = $row['act_type'] == 'new' ? 'write': $row['act_type'];
        if (!isset($info[$act_regdt][$act_type])) $info[$act_regdt][$act_type] = 0;
        $info[$act_regdt][$act_type]++;
    }

    return $info;
}


// pg_anchor
function adm_pg_anchor($anc_id) {
    global $pg_anchor, $wmode;

    if (!$pg_anchor || !is_array($pg_anchor) || $wmode) return false;

    $li = '';
    $active = '';
    foreach ($pg_anchor as $id => $title) {
        if ($id == $anc_id) $active = "class=\"active\"";
        $li .= "<li ".$active."><a href=\"#".$id."\">".$title."</a></li>\n";
        unset($active);
    }
    return "
    <div class=\"pg-anchor-in tab-e2\">\n
        <ul class=\"nav nav-tabs\">\n
            ".$li."
        </ul>\n
        <div class=\"tab-bottom-line\"></div>\n
    </div>\n
    ";
}

function mb_photo_url($mb_id) {
    $photo_url = '';

    $mb_dir = substr($mb_id,0,2);
    $icon_file = G5_DATA_PATH.'/member/'.$mb_dir.'/'.get_mb_icon_name($mb_id).'.gif';
    if (file_exists($icon_file)) {
        $photo_url = G5_DATA_URL.'/member/'.$mb_dir.'/'.get_mb_icon_name($mb_id).'.gif';
    }

    if ($photo_url) {
        return $photo_url;
    } else return false;
}

/**
 * 관리권한 부여 가능 메뉴 (최고관리자 전용 메뉴 제외)
 * $auth_menu_item : inc/admin.menu.php 에서 array(메뉴코드, 메뉴명, 이윰 core URL) 형태로 구성
 */
function eyoom_admin_get_assignable_auth_menu() {
    global $auth_menu_item;

    $assignable_auth_menu = array();
    if (!isset($auth_menu_item) || !is_array($auth_menu_item)) {
        return $assignable_auth_menu;
    }

    foreach ($auth_menu_item as $sub_menu => $menu_item) {
        $sub_menu = (string) $sub_menu;
        if (!$sub_menu || $sub_menu === '-' || substr($sub_menu, -3) === '000') {
            continue;
        }

        // 실제 실행되는 이윰 core 파일 기준으로 최고관리자 전용 여부 판단
        if (function_exists('admin_menu_is_super_only') && admin_menu_is_super_only($menu_item)) {
            continue;
        }

        $assignable_auth_menu[$sub_menu] = isset($menu_item[1]) ? $menu_item[1] : '';
    }

    return $assignable_auth_menu;
}
