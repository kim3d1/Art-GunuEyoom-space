<?php
/**
 * JSON helper — PHP 8.x 호환 네이티브 래퍼
 *
 * 기존 900줄 PHP 5.x Services_JSON 라이브러리를 php 내장 json_encode / json_decode 로 대체.
 * 클래스명(Services_JSON)과 메서드명(encode / decode)은 하위 호환을 위해 그대로 유지.
 *
 * 사용처 (9개 파일):
 *   write_comment_update.skin.php, wr_fixed.php, adopt_update.php,
 *   pin_process.php, direct_blind.php, push_info.php,
 *   follow.ajax.php, likes.ajax.php, subscribe.ajax.php
 */

class Services_JSON
{
    /**
     * PHP 값을 JSON 문자열로 변환
     *
     * @param  mixed  $value
     * @return string JSON 문자열 (실패 시 'null')
     */
    public function encode($value): string
    {
        $result = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        return ($result !== false) ? $result : 'null';
    }

    /**
     * JSON 문자열을 PHP 값으로 변환
     *
     * @param  string $str
     * @return mixed  연관 배열 (실패 시 null)
     */
    public function decode(string $str)
    {
        return json_decode($str, true);
    }
}
