<?php
/**
 * Eyoom Admin Skin File
 * @file    ~/theme/THEME_NAME/skin/config/dbupgrade.html.php
 */
if (!defined('_EYOOM_IS_ADMIN_')) exit;

/**
 * 페이지 경로 설정
 */
$fm_pid = 'dbupgrade';
$g5_title = 'DB 업그레이드';
$g5_page_path = '<li class="breadcrumb-item"><a href="'.correct_goto_url(G5_ADMIN_URL).'">Home</a></li><li class="breadcrumb-item active" aria-current="page">환경설정</li><li class="breadcrumb-item active" aria-current="page">'.$g5_title.'</li>';
?>

<div class="admin-session-file-delete">
    <div class="adm-form-table m-b-20">
        <div class="adm-form-header"><strong><i class="las la-caret-right m-r-10"></i>DB 업그레이드</strong></div>
        <div class="adm-form-info">
            <div class="cont-text-bg">
                <p class="bg-info">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $db_upgrade_msg; ?>
                    <?php if ($unrecorded_count) { ?>
                    <br>실행 불필요 <?php echo (int) $unrecorded_count; ?>건: 현재 실행 조건상 건너뛰는 항목입니다. 과거 실행 성공을 의미하지 않으며, 선행 작업 후에는 결과가 달라질 수 있습니다. 기존 상태 등록은 처음부터 연속해서 실행 불필요한 항목만 기록합니다.
                    <?php } ?>
                    <br>대기 항목에는 데이터 보정 등 조회만으로 완료를 판단할 수 없는 작업도 포함됩니다. 조회 시 DB 변경이나 이력 등록은 수행하지 않습니다.
                    <br>쇼핑몰 적용 보류 항목은 공통 변경만 완료된 상태입니다. 쇼핑몰 미사용 중에는 후속 공통 작업을 막지 않으며, 사용 설정을 켠 뒤 전체 실행하면 쇼핑몰 부분만 다시 처리합니다.
                </p>
                <?php if ($shop_install_result !== null && !$shop_install_result['success']) { ?>
                <p class="bg-danger"><?php echo htmlspecialchars($shop_install_result['error'], ENT_QUOTES, 'UTF-8'); ?></p>
                <?php } else if ($migration_result['errors']) { ?>
                <p class="bg-danger">
                    <?php foreach ($migration_result['errors'] as $migration_error) { ?>
                    <?php echo htmlspecialchars($migration_error, ENT_QUOTES, 'UTF-8'); ?><br>
                    <?php } ?>
                </p>
                <?php } ?>
            </div>
        </div>
    </div>

    <div class="m-b-10 text-end">
        <?php if ($unrecorded_count) { ?>
        <form method="post" action="<?php echo $action_url1; ?>" class="eyoom-form display-inline-block">
            <input type="hidden" name="token" value="<?php echo $dbupgrade_token; ?>">
            <input type="hidden" name="action" value="record_existing">
            <button type="submit" class="btn-e btn-e-md btn-e-gray">기존 상태 확인 이력 등록</button>
        </form>
        <?php } ?>
        <?php if (!defined('G5_USE_SHOP') || !G5_USE_SHOP) { ?>
        <form method="post" action="<?php echo $action_url1; ?>" class="eyoom-form display-inline-block" onsubmit="return confirm('쇼핑몰을 설치하시겠습니까? 설치 전 데이터베이스와 data/dbconfig.php 백업을 권장합니다.');">
            <input type="hidden" name="token" value="<?php echo $dbupgrade_token; ?>">
            <input type="hidden" name="action" value="install_shop">
            <button type="submit" class="btn-e btn-e-md btn-e-dark">쇼핑몰 설치</button>
        </form>
        <?php } ?>
        <form method="post" action="<?php echo $action_url1; ?>" class="eyoom-form display-inline-block" onsubmit="return confirm('선택한 DB 마이그레이션을 실행하시겠습니까? 실행 전 데이터베이스 백업을 권장합니다.');">
            <input type="hidden" name="token" value="<?php echo $dbupgrade_token; ?>">
            <input type="hidden" name="action" value="migrate">
            <button type="submit" name="migration_id" value="" class="btn-e btn-e-md btn-e-crimson">전체 마이그레이션 실행</button>
        </form>
    </div>

    <form method="post" action="<?php echo $action_url1; ?>" class="eyoom-form" onsubmit="return confirm('선택한 DB 마이그레이션을 실행하시겠습니까? 실행 전 데이터베이스 백업을 권장합니다.');">
    <input type="hidden" name="token" value="<?php echo $dbupgrade_token; ?>">
    <input type="hidden" name="action" value="migrate">

    <p class="text-end f-s-13r m-b-5 text-gray visible-xs">Note! 좌우 스크롤 (<i class="las la-arrows-alt-h"></i>)</p>

    <div class="table-list-eb">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>마이그레이션</th>
                        <th>설명</th>
                        <th>상태</th>
                        <th>적용 시각</th>
                        <th>실행</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($migration_list as $migration) { ?>
                    <tr>
                        <?php if (isset($migration['error'])) { ?>
                        <td colspan="5" class="color-red"><?php echo htmlspecialchars($migration['error'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <?php } else { ?>
                        <td><?php echo htmlspecialchars($migration['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($migration['description'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td class="text-center">
                            <?php echo htmlspecialchars($migration['status_label'], ENT_QUOTES, 'UTF-8'); ?>
                            <?php if ($migration['error_message'] !== '') { ?><div class="color-red"><?php echo htmlspecialchars($migration['error_message'], ENT_QUOTES, 'UTF-8'); ?></div><?php } ?>
                        </td>
                        <td class="text-center"><?php echo htmlspecialchars($migration['applied_at'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td class="text-center">
                            <button type="submit" name="migration_id" value="<?php echo htmlspecialchars($migration['id'], ENT_QUOTES, 'UTF-8'); ?>" class="btn-e btn-e-xs btn-e-dark"<?php echo $migration['can_run'] ? '' : ' disabled'; ?><?php echo $migration['button_title'] !== '' ? ' title="' . htmlspecialchars($migration['button_title'], ENT_QUOTES, 'UTF-8') . '"' : ''; ?>>실행</button>
                        </td>
                        <?php } ?>
                    </tr>
                    <?php } ?>
                    <?php if (count($migration_list) == 0) { ?>
                    <tr>
                        <td colspan="5" class="text-center text-light-gray"><i class="fas fa-exclamation-circle"></i> 출력할 내용이 없습니다.</td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    </form>
</div>
