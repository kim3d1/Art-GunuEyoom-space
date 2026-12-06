<?php
if (!defined('_GNUBOARD_')) exit;
/**
 * 요청값 보호
 * file : /eyoom/lib/request_guard.lib.php
 *
 * extract() 로 만들어지는 전역변수에서 HTML·JS 문맥을 벗어나는 문자를 제거하고,
 * 다른 사이트에서 관리자 화면으로 보낸 POST 를 막는다.
 * common.php 가 이 파일을 불러오며, common.php 가 교체되지 않은 설치본은 xeyoom.extend.php 가 대신 불러온다.
 */

if (!function_exists('g5_clean_request_global')) {
    function g5_clean_request_global($value)
    {
        if (is_array($value)) {
            foreach ($value as $key => $item) {
                $value[$key] = g5_clean_request_global($item);
            }
            return $value;
        }
        if (!is_string($value)) {
            return $value;
        }
        if (preg_match('/&(?:#|[a-z][a-z0-9]*;)/i', $value)) {
            $value = html_entity_decode($value, ENT_QUOTES, 'UTF-8');
        }
        $value = str_replace(array("\0", "\r", "\n", '<', '>', '"', "'", '`', '\\'), '', $value);
        if (preg_match('/^(?:javascript|vbscript|data):/i', preg_replace('/[\x00-\x20]+/', '', $value))) {
            return '';
        }
        return $value;
    }
}

// 다른 사이트에서 보낸 POST 인지 확인한다. PG·플러그인 복귀 경로는 외부 POST 가 정상이므로 제외한다.
if (!function_exists('g5_is_cross_site_post')) {
    function g5_is_cross_site_post()
    {
        if (!isset($_SERVER['REQUEST_METHOD']) || strtoupper($_SERVER['REQUEST_METHOD']) !== 'POST') {
            return false;
        }
        $script = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '';
        if (preg_match('#/plugin/|/shop/(?:kcp|inicis|lg|toss|nicepay|kakaopay|naverpay)/|/shop/(?:orderform|personalpayform|settle_)#i', $script)) {
            return false;
        }
        $source = !empty($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : (!empty($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '');
        if ($source === '') {
            return false;
        }
        $normalize = function ($host) {
            return preg_replace('/^www\./', '', strtolower(trim((string)$host)));
        };
        $allowed = array();
        foreach (array('HTTP_HOST', 'HTTP_X_FORWARDED_HOST', 'SERVER_NAME') as $name) {
            if (!empty($_SERVER[$name])) {
                $first = explode(',', $_SERVER[$name]);
                $allowed[] = $normalize(preg_replace('/:\d+$/', '', trim($first[0])));
            }
        }
        foreach (array('G5_DOMAIN', 'G5_HTTPS_DOMAIN') as $name) {
            if (defined($name) && constant($name)) {
                $allowed[] = $normalize(parse_url(constant($name), PHP_URL_HOST));
            }
        }
        return !in_array($normalize(parse_url($source, PHP_URL_HOST)), $allowed, true);
    }
}

// 다른 사이트에서 관리자 화면으로 보낸 POST 는 처리하지 않는다.
if (!function_exists('g5_block_cross_site_admin_post')) {
    function g5_block_cross_site_admin_post()
    {
        if (defined('G5_ADMIN_DIR') && isset($_SERVER['SCRIPT_NAME']) && strpos($_SERVER['SCRIPT_NAME'], '/'.G5_ADMIN_DIR.'/') !== false && g5_is_cross_site_post()) {
            header('HTTP/1.1 403 Forbidden');
            die('<meta charset="utf-8">다른 사이트에서 보낸 관리자 요청은 처리할 수 없습니다.');
        }
    }
}

// common.php 가 이전 버전일 때: 이미 풀린 전역변수 중 요청 원본 그대로인 값만 정리한다.
if (!function_exists('g5_guard_extracted_globals')) {
    function g5_guard_extracted_globals()
    {
        g5_block_cross_site_admin_post();
        $sources = array($_GET);
        if (g5_is_cross_site_post()) {
            $sources[] = $_POST;
        }
        foreach ($sources as $n => $source) {
            foreach ($source as $key => $value) {
                if ($key === 'stx' || ($n === 0 && array_key_exists($key, $_POST))) {
                    continue;
                }
                if (array_key_exists($key, $GLOBALS) && $GLOBALS[$key] === $value) {
                    $GLOBALS[$key] = g5_clean_request_global($value);
                }
            }
        }
    }
}
