<?php
if (!defined('_GNUBOARD_')) exit;
/**
 * 이윰빌더와 그누보드를 연결하는 핵심 파일
 * file : /extend/xEyoom.extend.php
 */

/**
 * @package     Eyoom Builder Season4
 * @author      Gyusoon Kim <kgsoon@eyoom.net>
 * @author      Jingeun Yang <eyoom@eyoom.net>
 * @author      Taeeun Hwang <hte@eyoom.net>
 * @copyright   eyoom
 * @version     Season 4
 * @license     https://eyoom.net/page/?pid=license
 * @link        https://eyoom.net
 */

/**
 * 그누보드 5.6.54 에서 제거된 자산 버전 상수 하위호환 (사용자 커스텀 테마·스킨 보호)
 * 새 코드는 get_versioned_asset_url() 또는 add_stylesheet()/add_javascript() 자동 버전을 사용
 */
if (!defined('G5_CSS_VER')) define('G5_CSS_VER', '20261117');
if (!defined('G5_JS_VER'))  define('G5_JS_VER',  '20261117');

/**
 * common.php 가 교체되지 않은 설치본에서도 요청값 보호가 동작하도록 한다.
 */
if (!defined('G5_REQUEST_GUARD')) {
    include_once(dirname(dirname(__FILE__)) . '/eyoom/lib/request_guard.lib.php');
    define('G5_REQUEST_GUARD', true);
    g5_guard_extracted_globals();
}

/**
 * 이윰빌더를 사용할 것인지 설정
 * false 로 설정하면 그누보드5 순정이 됩니다.
 */
$use_eyoom_builder = true; //false

/**
 * 소셜로그인일 경우 리턴
 */
if (preg_match("/(oauth|social)/i", $_SERVER['SCRIPT_NAME']) && !preg_match("/register_member/i", $_SERVER['SCRIPT_NAME'])) $use_eyoom_builder = false;

/**
 * 이윰빌더를 사용하지 않기
 */
if ($use_eyoom_builder === false) return;

/**
 * 보안서버 체크 후, 보안서버 도메인이 설정되어 있다면 강제 리다이렉션
 */
if (defined('G5_HTTPS_DOMAIN') && G5_HTTPS_DOMAIN && !isset($_SERVER['HTTPS'])) {
    header('location:'. G5_HTTPS_DOMAIN);
    exit;
}

/**
 * Model & Controller 경로 정의
 */
define('EYOOM_DIR', 'eyoom');
define('EYOOM_PATH', G5_PATH . '/' . EYOOM_DIR);
define('EYOOM_URL', G5_URL . '/' . EYOOM_DIR);

/**
 * Eyoom common.php 파일 호출
 */
include_once(EYOOM_PATH . '/common.php');

/**
 * 보안 헤더 및 파라미터 필터링은 common.php 에서 통합 처리됨
 * - HTTP 보안 헤더 (X-Frame-Options, X-Content-Type-Options, Referrer-Policy)
 * - $wmode → (int) 정수화
 * - $ext_arr 확장 → GET/POST/SERVER 등 배열명 주입 차단
 */