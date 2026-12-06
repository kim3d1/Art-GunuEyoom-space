<?php
/**
 * @file    /adm/eyoom_admin/core/config/dbupgrade.php
 */
if (!defined('_EYOOM_IS_ADMIN_')) exit;

$sub_menu = '100410';

include_once(G5_LIB_PATH . '/migration.lib.php');
include_once(G5_LIB_PATH . '/shop_install.lib.php');

auth_check_menu($auth, $sub_menu, 'r');

if ($is_admin != 'super') {
    alert('최고관리자만 접근 가능합니다.');
}

/**
 * form action
 */
$action_url1 = G5_ADMIN_URL . '/?dir=config&amp;pid=dbupgrade';

$is_execute = isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST';
$migration_result = array('success' => true, 'applied' => 0, 'skipped' => 0, 'errors' => array());
$shop_install_result = null;
$action = '';

if ($is_execute) {
    check_demo();
    check_admin_token();
    $action = isset($_POST['action']) ? trim($_POST['action']) : 'migrate';
    if ($action === 'install_shop') {
        $shop_install_result = g5_shop_install_run();
    } elseif ($action === 'record_existing') {
        $migration_result = g5_migration_run('', true);
    } else {
        $migration_id = isset($_POST['migration_id']) ? trim($_POST['migration_id']) : '';
        $migration_result = g5_migration_run($migration_id);
        $migration_result = run_replace('admin_dbupgrade_result', $migration_result);
    }
}

$migration_statuses = g5_migration_status();
$pending_count = 0;
$unrecorded_count = 0;
foreach ($migration_statuses as $migration_status) {
    if (isset($migration_status['status']) && $migration_status['status'] === 'unrecorded') {
        $unrecorded_count++;
    } elseif (isset($migration_status['error']) || !g5_migration_status_complete($migration_status['status']) || $migration_status['checksum_changed']) {
        $pending_count++;
    }
}

if ($shop_install_result !== null && $shop_install_result['success']) {
    alert('쇼핑몰 설치가 완료되었습니다.', G5_ADMIN_URL . '/?dir=config&amp;pid=dbupgrade');
} elseif ($shop_install_result !== null) {
    $db_upgrade_msg = '쇼핑몰 설치에 실패했습니다. 오류 내용을 확인해 주십시오.';
} elseif (!$is_execute) {
    $db_upgrade_msg = $pending_count ? '확인·실행이 필요한 DB 마이그레이션이 있습니다. 아래 내용을 확인해 주십시오.' : ($unrecorded_count ? '현재 실행할 변경은 없지만 기존 상태 확인 이력이 등록되지 않았습니다.' : '현재 사용 중인 기능의 DB 마이그레이션이 모두 적용되어 있습니다.');
} elseif (!$migration_result['success']) {
    $db_upgrade_msg = 'DB 마이그레이션에 실패했습니다. 오류 내용을 확인해 주십시오.';
} elseif ($action === 'record_existing') {
    $db_upgrade_msg = '기존 상태 확인 이력 ' . (int) $migration_result['skipped'] . '건을 등록했습니다. 선행 항목에 실행이 필요하거나 실패 이력이 있으면 등록을 중단합니다.';
} elseif ($migration_result['applied'] || $migration_result['skipped']) {
    $db_upgrade_msg = 'DB 마이그레이션이 완료되었습니다.';
} else {
    $db_upgrade_msg = '적용할 DB 마이그레이션이 없습니다.';
}

/**
 * 마이그레이션 목록 출력 데이터
 */
$migration_list = array();
$previous_migrations_ready = true;
foreach ($migration_statuses as $i => $migration_status) {
    if (isset($migration_status['error'])) {
        $migration_list[$i] = array('error' => $migration_status['error']);
        $previous_migrations_ready = false;
        continue;
    }

    $current_migration_status = isset($migration_status['status']) ? $migration_status['status'] : 'error';
    $migration_succeeded = g5_migration_status_complete($current_migration_status) && !$migration_status['checksum_changed'];
    $migration_can_run = (in_array($current_migration_status, array('pending', 'failed'), true) || (g5_migration_shop_enabled() && in_array($current_migration_status, array('shop_pending', 'shop_failed'), true))) && $previous_migrations_ready;
    $migration_button_title = $current_migration_status === 'unrecorded' ? '기존 상태 확인 이력을 등록해 주십시오.' : ($current_migration_status === 'success' ? '이미 성공한 마이그레이션입니다.' : ($previous_migrations_ready ? '' : '선행 마이그레이션을 먼저 실행해야 합니다.'));
    if (!g5_migration_shop_enabled() && in_array($current_migration_status, array('shop_pending', 'shop_failed'), true)) {
        $migration_button_title = '쇼핑몰 사용 설정을 켠 뒤 실행할 수 있습니다.';
    }

    $migration_list[$i] = array(
        'id'            => $migration_status['id'],
        'description'   => $migration_status['description'],
        'status_label'  => g5_migration_status_label($migration_status['status'], $migration_status['checksum_changed']),
        'error_message' => $migration_status['error_message'],
        'applied_at'    => $migration_status['applied_at'],
        'can_run'       => $migration_can_run,
        'button_title'  => $migration_button_title,
    );

    $previous_migrations_ready = $previous_migrations_ready && $migration_succeeded;
}

$dbupgrade_token = get_admin_token();
