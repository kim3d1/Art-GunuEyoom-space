<?php
/**
 * Eyoom Admin Skin File
 * @file    ~/theme/THEME_NAME/skin/config/sendmail_test.html.php
 */
if (!defined('_EYOOM_IS_ADMIN_')) exit;

/**
 * 페이지 경로 설정
 */
$fm_pid = 'sendmail_test';
$g5_title = '메일 테스트';
$g5_page_path = '<li class="breadcrumb-item"><a href="'.correct_goto_url(G5_ADMIN_URL).'">Home</a></li><li class="breadcrumb-item active" aria-current="page">환경설정</li><li class="breadcrumb-item active" aria-current="page">'.$g5_title.'</li>';
?>

<div class="admin-sendmail-test">
    <form name="fsendmailtest" method="post" class="eyoom-form">
    <input type="hidden" name="dir" id="dir" value="<?php echo $dir; ?>">
    <input type="hidden" name="pid" id="pid" value="<?php echo $pid; ?>">
    <input type="hidden" name="token" value="<?php echo $token; ?>">

    <div class="adm-form-table">
        <div class="adm-form-header"><strong><i class="las la-caret-right m-r-10"></i>테스트 메일 발송</strong></div>
        <div class="adm-form-info">
            <div class="cont-text-bg">
                <p class="bg-info">
                    사이트에서 메일 서버로 메일을 전달할 수 있는지 확인합니다. 이 테스트는 받은편지함 도착을 보장하지 않습니다.<br>
                    아래 입력칸에 테스트 메일을 발송하실 메일 주소를 입력하시면, [메일검사] 라는 제목으로 테스트 메일을 발송합니다.<br>
                    보내는 메일주소 : <?php echo get_sanitize_input($config['cf_admin_email']); ?><br>
                    <?php if (function_exists('domain_mail_host') && $config['cf_admin_email'] && stripos($config['cf_admin_email'], domain_mail_host()) === false) { ?>
                    <?php echo '외부메일설정이나 기타 설정을 하지 않았다면, 도메인과 다른 헤더로 여겨 스팸이나 차단될 가능성이 있습니다.<br>기본환경설정에서 관리자 메일 주소를 name'.domain_mail_host().' 과 같은 도메인 형식으로 설정할것을 권장합니다.'; ?>
                    <?php } ?>
                </p>
            </div>
        </div>
        <div class="adm-form-tr">
            <div class="adm-form-td td-l">
                <label for="email" class="label">받는 메일주소</label>
            </div>
            <div class="adm-form-td td-r">
                <div class="input input-button max-width-500px">
                    <input type="text" name="email" id="email" value="<?php echo get_sanitize_input($member['mb_email']); ?>">
                    <div class="button"><input type="submit">메일발송<i class="fas fa-paper-plane m-l-7"></i></div>
                </div>
            </div>
        </div>
        <div class="adm-form-cont">
            테스트 결과가 발송 요청 성공으로 표시되어도 수신 메일 서버의 스팸 정책에 따라 도착하지 않을 수 있습니다.<br>정확한 확인을 위해 여러 메일 서비스로 테스트하고, 도착하지 않으면 스팸함과 도메인 인증(SPF, DKIM, DMARC)을 확인해 주십시오.
        </div>
    </div>

    <?php if ($sent_email || $failed_email) { ?>
    <div class="adm-form-table m-t-20">
        <div class="adm-form-header"><strong><i class="las la-caret-right m-r-10"></i>결과 메시지</strong></div>
        <div class="adm-form-cont">
            <?php if ($sent_email) { ?>
            <p class="text-teal">다음 <?php echo count($sent_email); ?>개의 메일 주소로 테스트 메일 <strong>발송 요청이 성공</strong>했습니다. <strong>수신함 도착 여부는 별도 확인이 필요합니다.</strong></p>
            <div class="alert alert-success m-t-10 m-b-10">
                <?php for ($i=0; $i<count($sent_email); $i++) { ?>
                <div><?php echo get_text($sent_email[$i]); ?></div>
                <?php } ?>
            </div>
            <p>
                <strong>발송 요청 성공은 사이트가 메일 서버에 메일을 넘겼다는 의미이며, 받은편지함 도착을 보장하지는 않습니다.</strong><br>
                메일이 보이지 않는다면 아래 항목을 순서대로 확인해 주십시오.
            </p>
            <ol>
                <li>받은편지함뿐 아니라 <strong>스팸함, 정크메일함, 프로모션함</strong>을 확인합니다.</li>
                <li>네이버, 지메일, 회사메일 등 <strong>서로 다른 메일 주소</strong>로 다시 테스트합니다.</li>
                <li>관리자 메일 주소가 사이트 도메인과 같은지 확인합니다. 도메인이 다르면 스팸으로 분류될 가능성이 높습니다.</li>
                <li>도메인 메일을 사용한다면 <strong>SPF, DKIM, DMARC</strong> 설정을 확인합니다.</li>
                <li>계속 도착하지 않으면 서버 개발자에게 메일 발송 로그를 확인해주세요.</li>
            </ol>
            <?php } ?>
            <?php if ($failed_email) { ?>
            <p class="text-crimson m-t-10">다음 <?php echo count($failed_email); ?>개의 메일 주소는 <strong>발송에 실패</strong>했습니다.</p>
            <div class="alert alert-danger m-t-10 m-b-10">
                <?php for ($i=0; $i<count($failed_email); $i++) { ?>
                <div><?php echo get_text($failed_email[$i]); ?></div>
                <?php } ?>
            </div>
            <p>
                발송 실패는 받는 사람의 문제가 아니라 <strong>보내는 서버(메일 발송) 설정 문제</strong>일 가능성이 높습니다.<br>
                SMTP 정보(주소/포트/인증)가 올바른지, 서버에서 메일 발송(sendmail/mail 함수)이 허용되어 있는지 확인하시고, 웹 서버 관리자(호스팅 업체)에게 문의해 주십시오.<br>
                자세한 오류 내용은 서버의 PHP error_log 에 기록됩니다.
            </p>
            <?php } ?>
        </div>
    </div>
    <?php } ?>

    </form>
</div>