<?php
define('_EYOOM_IS_ADMIN_', true);
include_once('../../../../common.php');
// 직접 호출되는 관리자 파일도 그누보드 관리자와 동일한 접근 권한 검사를 거친다.
include_once(G5_ADMIN_PATH.'/admin.lib.php');
