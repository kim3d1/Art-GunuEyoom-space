<?php
/**
 * Eyoom Admin Skin File
 * @file    ~/theme/THEME_NAME/skin/shop/orderform.html.php
 */
if (!defined('_EYOOM_IS_ADMIN_')) exit;

/**
 * 페이지 경로 설정
 */
$fm_pid = 'orderlist';
$g5_title = '주문내역';
$g5_page_path = '<li class="breadcrumb-item"><a href="'.correct_goto_url(G5_ADMIN_URL).'">Home</a></li><li class="breadcrumb-item active" aria-current="page">쇼핑몰관리</li><li class="breadcrumb-item active" aria-current="page">'.$g5_title.'</li>';
?>

<style>
.admin-shop-orderform .orderform-img {width:80px;margin:0 auto}
.admin-shop-orderform .orderform-img img {display:block;max-width:100%;height:auto}
.orderform-btns .btn-e {margin-bottom:5px}
.adm-form-plist .li-p {position:relative;padding-left:200px;margin-bottom:5px;min-height:23px}
.adm-form-plist .li-p b {position:absolute;top:0;left:14px}
.adm-form-plist .li-p:before {content:"";display:block;position:absolute;top:7px;left:0;width:5px;height:5px;background-color:#b5b5b5}
@media (max-width:576px) {
	.adm-form-plist .li-p {padding-left:160px}
}
</style>

<div class="admin-shop-orderform">
	<?php if ($cash_review_notice !== '') { ?>
	<div class="cont-text-bg m-b-20"><p class="bg-danger"><i class="fas fa-exclamation-circle"></i> <?php echo $cash_review_notice; ?></p></div>
	<?php } ?>
	<div class="adm-headline">
        <h3>주문상품 목록</h3>
    </div>

	<div id="anc_sodr_list" class="m-b-30">
		<form name="frmorderform" id="frmorderform" action="<?php echo $action_url1; ?>" onsubmit="return form_submit(this);" method="post" autocomplete="off" class="eyoom-form">
		<input type="hidden" name="od_id" value="<?php echo $od_id; ?>">
		<input type="hidden" name="mb_id" value="<?php echo $od['mb_id']; ?>">
		<input type="hidden" name="od_email" value="<?php echo get_text($od['od_email']); ?>">
		<input type="hidden" name="sort1" value="<?php echo $sort1; ?>">
		<input type="hidden" name="sort2" value="<?php echo $sort2; ?>">
		<input type="hidden" name="sel_field" value="<?php echo $sel_field; ?>">
		<input type="hidden" name="search" value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>">
		<input type="hidden" name="page" value="<?php echo $page;?>">
		<input type="hidden" name="pg_cancel" value="0">
		<?php if ($od['od_pg'] === 'KAKAOPAY') { ?>
		<div class="cont-text-bg m-b-20">
			<p class="bg-warning">
				SIRK 전용 카카오페이의 자동 취소 지원이 종료되었습니다. <a href="https://iniweb.inicis.com/" target="_blank" rel="noopener noreferrer"><u>이니시스 상점관리자</u></a>에서 전체·부분취소를 처리한 뒤 주문 상태와 환불금액을 정리해 주십시오. 이 화면의 상태 변경은 PG 취소를 수행하지 않습니다.<br>
				기존 이용 고객 지원: 김민섭 <a href="mailto:minsup@sir.kr">minsup@sir.kr</a>
			</p>
			<label class="checkbox m-t-10"><input type="checkbox" name="sirk_cancel_confirmed" value="1"><i></i> 이니시스에서 실제 취소 여부와 금액을 확인했습니다. 선택한 상품의 주문 상태만 변경합니다.</label>
		</div>
		<?php } ?>
		<input type="hidden" name="submit_ct_status" value="">
		<?php if ($is_nicepay_vbank_pg_cancel) { ?>
		<input type="hidden" name="RefundAcctNo" value="">
		<input type="hidden" name="RefundBankCd" value="">
		<input type="hidden" name="RefundAcctNm" value="">
		<input type="hidden" name="nicepay_vbank_refund_confirmed" value="0">
		<?php } ?>

		<div class="adm-info-box m-b-20">
			<p class="li-p-sq">주문상태 : <strong class="text-crimson"><?php echo $od['od_status']; ?></strong></p>
			<p class="li-p-sq">주문일시 : <strong><?php echo substr($od['od_time'],0,16); ?> (<?php echo get_yoil($od['od_time']); ?>)</strong></p>
			<p class="li-p-sq">주문총액 : <strong><?php echo number_format($od['od_cart_price'] + $od['od_send_cost'] + $od['od_send_cost2']); ?></strong>원</p>
			<?php if ($default['de_hope_date_use']) { ?>
			<p class="li-p-sq">희망배송일 : <?php echo $od['od_hope_date']; ?> (<?php echo get_yoil($od['od_hope_date']); ?>)</p>
			<?php } ?>
			<?php if($od['od_mobile']) { ?>
			<p class="li-p-sq text-gray">모바일 환경에서 주문하셨습니다.</p>
			<?php } else { ?>
			<p class="li-p-sq text-gray">PC 환경에서 주문하셨습니다.</p>
			<?php } ?>
		</div>

		<p class="text-end f-s-13r m-b-5 text-gray visible-xs">Note! 좌우 스크롤 (<i class="las la-arrows-alt-h"></i>)</p>

		<div class="table-list-eb">
			<div class="table-responsive">
				<table class="table table-bordered">
					<thead>
						<tr>
							<th>상품이미지</th>
							<th class="width-40px">
								<label for="sit_select_all" class="sound_only">전체선택</label>
								<label class="checkbox adm-table-check"><input type="checkbox" id="sit_select_all"><i></i></label>
							</th>
							<th>주문번호_상품명</th>
							<th>옵션항목</th>
							<th>상태</th>
							<th>수량</th>
							<th>판매가</th>
							<th>소계</th>
							<th>쿠폰</th>
							<th>포인트</th>
							<th>배송비</th>
							<th>포인트 반영</th>
							<th>재고 반영</th>
						</tr>
					</thead>
					<tbody>
					<?php for ($i=0; $i<count((array)$list); $i++) { $opt = $list[$i]['opt'];?>
						<?php for($k=0; $k<count((array)$opt); $k++) { ?>
						<tr>
							<?php if ($k == 0) { ?>
							<td rowspan="<?php echo $list[$i]['rowspan']; ?>">
								<div class="orderform-img"><a href="<?php echo $list[$i]['href']; ?>" target="_blank"><?php echo $list[$i]['image']; ?></a></div>
							</td>
							<td rowspan="<?php echo $list[$i]['rowspan']; ?>">
								<label class="checkbox adm-table-check">
									<input type="checkbox" id="sit_sel_<?php echo $i; ?>" name="it_sel[]"><i></i>
								</label>
							</td>
							<td rowspan="<?php echo $list[$i]['rowspan']; ?>">
								<span class="text-gray"><?php echo $od['od_id']; ?></span><br>
								<a href="<?php echo $list[$i]['href']; ?>" target="_blank"><strong><?php echo get_text($list[$i]['it_name']); ?></strong></a>
								<?php if($od['od_tax_flag'] && $list[$i]['ct_notax']) echo '[비과세상품]'; ?>
							</td>
							<?php } ?>
							<td>
								<label for="ct_chk_<?php echo $opt[$k]['chk_cnt']; ?>" class="checkbox">
									<input type="checkbox" name="ct_chk[<?php echo $opt[$k]['chk_cnt']; ?>]" id="ct_chk_<?php echo $opt[$k]['chk_cnt']; ?>" value="<?php echo $opt[$k]['chk_cnt']; ?>" class="sct_sel_<?php echo $i; ?>" data-ct-status="<?php echo get_text($opt[$k]['ct_status']); ?>"><i></i> <?php echo get_text($opt[$k]['ct_option']); ?>
									<input type="hidden" name="ct_id[<?php echo $opt[$k]['chk_cnt']; ?>]" value="<?php echo $opt[$k]['ct_id']; ?>">
								</label>
							</td>
							<td><?php echo $opt[$k]['ct_status']; ?></td>
							<td>
								<label class="sound_only"><?php echo get_text($opt[$k]['ct_option']); ?> 수량</label>
								<label for="ct_qty_<?php echo $opt[$k]['chk_cnt']; ?>" class="input width-70px">
									<input type="text" name="ct_qty[<?php echo $opt[$k]['chk_cnt']; ?>]" id="ct_qty_<?php echo $opt[$k]['chk_cnt']; ?>" value="<?php echo $opt[$k]['ct_qty']; ?>" required>
								</label>
							</td>
							<td class="text-end"><?php echo number_format($opt[$k]['opt_price']); ?></td>
							<td class="text-end"><?php echo number_format($opt[$k]['ct_price']); ?></td>
							<td class="text-end"><?php echo number_format($opt[$k]['cp_price']); ?></td>
							<td class="text-end"><?php echo number_format($opt[$k]['ct_point']); ?></td>
							<td><?php echo $list[$i]['ct_send_cost']; ?></td>
							<td><?php echo get_yn($opt[$k]['ct_point_use']); ?></td>
							<td><?php echo get_yn($opt[$k]['ct_stock_use']); ?></td>
						</tr>
						<?php } ?>
						<?php if(count((array)$opt) == 0) { ?>
						<tr>
							<td colspan="13" class="text-center text-light-gray"><i class="fas fa-exclamation-circle"></i> 출력할 내용이 없습니다.</td>
						</tr>
						<?php } ?>
					<?php } ?>
					</tbody>
				</table>
			</div>
		</div>

		<div class="m-b-15">
			<div class="orderform-btns">
				<input type="hidden" name="chk_cnt" value="<?php echo $chk_cnt; ?>">
				<input type="submit" name="ct_status" value="주문" onclick="document.pressed=this.value" class="btn-e btn-e-<?php echo $od['od_status'] == '주문' ? 'crimson':'gray'; ?>">
				<input type="submit" name="ct_status" value="입금" onclick="document.pressed=this.value" class="btn-e btn-e-<?php echo $od['od_status'] == '입금' ? 'crimson':'gray'; ?>">
				<input type="submit" name="ct_status" value="준비" onclick="document.pressed=this.value" class="btn-e btn-e-<?php echo $od['od_status'] == '준비' ? 'crimson':'gray'; ?>">
				<input type="submit" name="ct_status" value="배송" onclick="document.pressed=this.value" class="btn-e btn-e-<?php echo $od['od_status'] == '배송' ? 'crimson':'gray'; ?>">
				<input type="submit" name="ct_status" value="완료" onclick="document.pressed=this.value" class="btn-e btn-e-<?php echo $od['od_status'] == '완료' ? 'crimson':'gray'; ?>">
				<input type="submit" name="ct_status" value="취소" onclick="document.pressed=this.value" class="btn-e btn-e-<?php echo $od['od_status'] == '취소' ? 'crimson':'gray'; ?>">
				<input type="submit" name="ct_status" value="반품" onclick="document.pressed=this.value" class="btn-e btn-e-<?php echo $od['od_status'] == '반품' ? 'crimson':'gray'; ?>">
				<input type="submit" name="ct_status" value="품절" onclick="document.pressed=this.value" class="btn-e btn-e-<?php echo $od['od_status'] == '품절' ? 'crimson':'gray'; ?>">
			</div>
			<div class="note m-t-5"><i class="fas fa-info-circle m-r-5"></i>주문 및 장바구니 상태 변경</div>
		</div>
		
		<div class="m-b-20">
			<a href="<?php echo G5_ADMIN_URL; ?>/?dir=shop&amp;pid=orderlist&amp;qstr=<?php echo $qstr; ?>" class="btn-e btn-e-md btn-e-dark width-150px"><i class="fas fa-list m-r-7"></i>목록보기</a>
		</div>

		<div class="cont-text-bg">
			<p class="bg-warning">주문, 입금, 준비, 배송, 완료는 장바구니와 주문서 상태를 모두 변경하지만, 취소, 반품, 품절은 장바구니의 상태만 변경하며, 주문서 상태는 변경하지 않습니다.<br>개별적인(이곳에서의) 상태 변경은 모든 작업을 수동으로 처리합니다. 예를 들어 주문에서 입금으로 상태 변경시 입금액(결제금액)을 포함한 모든 정보는 수동 입력으로 처리하셔야 합니다.</p>
		</div>

		</form>
		
		<?php if ($od['od_mod_history']) { ?>
		<div class="panel panel-default m-t-20">
			<div class="panel-heading">
				<h5 class="panel-title f-s-15r"><strong>주문 수량변경 및 주문 전체취소 처리 내역</strong></h5>
			</div>
			<div class="panel-body">
				<?php echo conv_content($od['od_mod_history'], 0); ?>
			</div>
		</div>
		<?php } ?>

        <?php if ($od['od_test']) { ?>
		<div class="cont-text-bg od_test_caution m-t-20">
			<p class="bg-danger"><i class="fas fa-exclamation-circle m-r-5"></i>주의! 이 주문은 테스트용으로 실제 결제가 이루어지지 않았으므로 절대 배송하시면 안됩니다.</p>
		</div>
        <?php } ?>
        
        <?php if($od['od_pg'] === 'inicis' && !$od['od_test']) {
            $sql = "select P_TID from {$g5['g5_shop_inicis_log_table']} where oid = '$od_id' and P_STATUS = 'cancel' ";
            $tmp_row = sql_fetch($sql);
            if($tmp_row['P_TID']) {
        ?>
		<div class="cont-text-bg od_test_caution m-t-20">
			<p class="bg-danger"><i class="fas fa-exclamation-circle m-r-5"></i>주의! 이 주문은 결제취소된 내역이 있습니다. 이니시스 관리자 상점에서 반드시 재확인을 해 주세요.</p>
		</div>
        <?php 
            }   //end if
        }   //end if
        ?>
	</div>
	
	<div class="adm-headline">
        <h3>주문결제 내역</h3>
    </div>

	<div id="anc_sodr_pay" class="m-b-30">
		<div class="m-b-10">
			<p class="float-start"><span class="m-r-7">미수금 :</span><strong class="text-crimson"><?php echo display_price($od['od_misu']); ?></strong></p>
			<p class="float-end f-s-13r text-gray visible-xs">Note! 좌우 스크롤 (<i class="las la-arrows-alt-h"></i>)</p>
			<div class="clearfix"></div>
		</div>

		<div class="table-list-eb">
			<div class="table-responsive">
				<table class="table table-bordered">
					<thead>
						<tr>
							<th>주문번호</th>
							<th>결제방법</th>
							<th>주문총액</th>
							<th>배송비</th>
							<th>포인트결제</th>
                            <th>총결제액</th>
                            <th>쿠폰</th>
                            <th>주문취소</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td class="text-center"><?php echo $od['od_id']; ?></td>
                            <td class="text-center"><?php echo $s_receipt_way; ?></td>
                            <td class="text-end"><?php echo display_price($amount['order']); ?></td>
                            <td class="text-end"><?php echo display_price($od['od_send_cost'] + $od['od_send_cost2']); ?></td>
                            <td class="text-end"><?php echo display_point($od['od_receipt_point']); ?></td>
                            <td class="text-end"><?php echo number_format($amount['receipt']); ?>원</td>
                            <td class="text-end"><?php echo display_price($amount['coupon']); ?></td>
                            <td class="text-end"><?php echo number_format($amount['cancel']); ?>원</td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
	</div>

	<div class="adm-headline">
        <h3>PG 승인 카드정보</h3>
    </div>

	<div id="anc_sodr_pg_approval" class="m-b-30">
		<div class="cont-text-bg m-b-10">
			<p class="bg-info">승인 당시 PG가 반환한 값입니다. 미수신은 일시불 또는 일반할부를 의미하지 않습니다. 무이자 표시만으로 가맹점 부담 여부를 단정하지 말고 PG별 응답 항목과 계약 조건을 확인하세요. 취소 상태는 주문 결제 내역에서 확인하세요.</p>
		</div>
		<div class="table-list-eb">
			<div class="table-responsive">
				<table class="table table-bordered">
					<thead>
						<tr>
							<th>승인 기록 시각</th>
							<th>연동 방식 / 기기</th>
							<th>금액 / 결과</th>
							<th>카드·할부 응답</th>
						</tr>
					</thead>
					<tbody>
					<?php foreach ($approval_rows as $approval_row) { ?>
						<tr>
							<td class="text-center"><?php echo get_text($approval_row['created_at']); ?></td>
							<td class="text-center"><?php echo get_text($approval_row['pg'].' / '.$approval_row['device']); ?></td>
							<td class="text-center"><?php echo number_format((int)$approval_row['amount']); ?>원 / <?php echo get_text($approval_row['result_code']); ?></td>
							<td>
							<?php
							$approval_card = json_decode($approval_row['card_info'], true);
							if (!is_array($approval_card)) $approval_card = array();
							foreach (shop_pg_approval_card_fields($approval_row['pg']) as $approval_field) {
								$approval_value = array_key_exists($approval_field, $approval_card) ? $approval_card[$approval_field] : null;
								if (is_bool($approval_value)) $approval_value = $approval_value ? 'true' : 'false';
								echo get_text($approval_field).': '.($approval_value === null || $approval_value === '' ? '미수신' : htmlspecialchars((string)$approval_value, ENT_QUOTES, 'UTF-8')).'<br>';
							}
							?>
							</td>
						</tr>
					<?php } ?>
					<?php if (!$approval_rows) { ?>
						<tr><td colspan="4" class="text-center">이 주문에 별도로 기록된 PG 승인 카드정보가 없습니다.<br>승인 카드정보 저장 기능 적용 전 주문은 이 정보가 표시되지 않을 수 있습니다.<br>이 정보의 유무는 결제 성공·실패를 의미하지 않습니다. 결제 상태는 주문결제 내역과 결제상세정보에서 확인하세요.</td></tr>
					<?php } ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>

	<div class="adm-headline">
        <h3>결제 상세정보</h3>
    </div>

	<div id="anc_sodr_chk" class="m-b-30">
		<form name="frmorderreceiptform" action="<?php echo $action_url2; ?>" method="post" autocomplete="off" class="eyoom-form">
        <input type="hidden" name="od_id" value="<?php echo $od_id; ?>">
        <input type="hidden" name="sort1" value="<?php echo $sort1; ?>">
        <input type="hidden" name="sort2" value="<?php echo $sort2; ?>">
        <input type="hidden" name="sel_field" value="<?php echo $sel_field; ?>">
        <input type="hidden" name="search" value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>">
        <input type="hidden" name="page" value="<?php echo $page; ?>">
        <input type="hidden" name="od_name" value="<?php echo get_text($od['od_name']); ?>">
        <input type="hidden" name="od_hp" value="<?php echo get_text($od['od_hp']); ?>">
        <input type="hidden" name="od_tno" value="<?php echo htmlspecialchars($od['od_tno'], ENT_QUOTES, 'UTF-8'); ?>">
        <input type="hidden" name="od_escrow" value="<?php echo $od['od_escrow']; ?>">
        <input type="hidden" name="od_pg" value="<?php echo $od['od_pg']; ?>">

		<div class="adm-form-table m-b-20">
			<div class="adm-form-header"><strong><i class="las la-caret-right m-r-10"></i>결제상세정보 확인</strong></div>
			<div class="adm-form-cont adm-form-plist">
				<?php if ($od['od_settle_case'] == '무통장' || $od['od_settle_case'] == '가상계좌' || $od['od_settle_case'] == '계좌이체') { ?>
                <?php if ($od['od_settle_case'] == '무통장' || $od['od_settle_case'] == '가상계좌') { ?>
				<p class="li-p">
					<b>계좌번호</b><?php echo get_text($od['od_bank_account']); ?>
				</p>
				<?php } ?>
				<p class="li-p">
					<b><?php echo get_text($od['od_settle_case']); ?> 입금액</b><?php echo display_price($od['od_receipt_price']); ?>
				</p>
				<p class="li-p">
					<b>입금자</b><?php echo get_text($print_od_deposit_name); ?>
				</p>
				<p class="li-p">
					<b>입금확인일시</b><?php if ($od['od_receipt_time'] == 0) { ?>입금 확인일시를 체크해 주세요.<?php } else { ?><?php echo $od['od_receipt_time']; ?> (<?php echo get_yoil($od['od_receipt_time']); ?>)<?php } ?>
				</p>
				<?php } ?>
				<?php if ($od['od_settle_case'] == '휴대폰') { ?>
				<p class="li-p">
					<b>휴대폰번호</b><?php echo get_text($od['od_bank_account']); ?>
				</p>
				<p class="li-p">
					<b><?php echo get_text($od['od_settle_case']); ?> 결제액</b><?php echo display_price($od['od_receipt_price']); ?>
				</p>
				<p class="li-p">
					<b>결제 확인일시</b><?php if ($od['od_receipt_time'] == 0) { ?>결제 확인일시를 체크해 주세요.<?php } else { ?><?php echo $od['od_receipt_time']; ?> (<?php echo get_yoil($od['od_receipt_time']); ?>)<?php } ?>
				</p>
				<?php } ?>
				<?php if ($od['od_settle_case'] == '신용카드') { ?>
				<p class="li-p">
					<b>신용카드 결제금액</b><?php if ($od['od_receipt_time'] == "0000-00-00 00:00:00") { ?>0원<?php } else { ?><?php echo display_price($od['od_receipt_price']); ?><?php } ?>
				</p>
				<p class="li-p">
					<b>카드 승인일시</b><?php if ($od['od_receipt_time'] == "0000-00-00 00:00:00") { ?>신용카드 결제 일시 정보가 없습니다.<?php } else { ?><?php echo substr($od['od_receipt_time'], 0, 20); ?><?php } ?>
				</p>
				<?php } ?>
				<?php if ($od['od_settle_case'] == 'KAKAOPAY') { ?>
				<p class="li-p">
					<b>KAKOPAY 결제금액</b><?php if ($od['od_receipt_time'] == "0000-00-00 00:00:00") { ?>0원<?php } else { ?><?php echo display_price($od['od_receipt_price']); ?><?php } ?>
				</p>
				<p class="li-p">
					<b>KAKAOPAY 승인일시</b><?php if ($od['od_receipt_time'] == "0000-00-00 00:00:00") { ?>KAKAOPAY 결제 일시 정보가 없습니다.<?php } else { ?><?php echo substr($od['od_receipt_time'], 0, 20); ?><?php } ?>
				</p>
				<?php } ?>
				<?php if ($od['od_settle_case'] == '간편결제' || ($od['od_pg'] == 'inicis' && is_inicis_order_pay($od['od_settle_case']) ) ) { ?>
				<p class="li-p">
					<b><?php echo $s_receipt_way; ?> 결제금액</b><?php if ($od['od_receipt_time'] == "0000-00-00 00:00:00") { ?>0원<?php } else { ?><?php echo display_price($od['od_receipt_price']); ?><?php } ?>
				</p>
				<p class="li-p">
					<b><?php echo $s_receipt_way; ?> 승인일시</b><?php if ($od['od_receipt_time'] == "0000-00-00 00:00:00") { ?><?php echo $s_receipt_way; ?> 결제 일시 정보가 없습니다.<?php } else { ?><?php echo substr($od['od_receipt_time'], 0, 20); ?><?php } ?>
				</p>
				<?php } ?>
				<?php if ($od['od_settle_case'] != '무통장') { ?>
				<p class="li-p">
					<b>결제대행사 링크</b><a href="<?php echo $pg_url; ?>" target="_blank"><?php echo $pg_test; ?>바로가기</a>
				</p>
				<?php } ?>
				<?php if($od['od_tax_flag']) { ?>
				<p class="li-p"><b>과세공급가액</b><?php echo display_price($od['od_tax_mny']); ?></p>
				<p class="li-p"><b>과세부가세액</b><?php echo display_price($od['od_vat_mny']); ?></p>
				<p class="li-p"><b>비과세공급가액</b><?php echo display_price($od['od_free_mny']); ?></p>
				<?php } ?>
				<p class="li-p"><b>주문금액할인</b><?php echo display_price($od['od_coupon']); ?></p>
				<p class="li-p"><b>포인트</b><?php echo display_point($od['od_receipt_point']); ?></p>
				<p class="li-p"><b>결제취소/환불액</b><?php echo display_price($od['od_refund_price']); ?></p>
				<?php if ($od['od_invoice']) { ?>
				<p class="li-p"><b>배송회사</b><?php echo $od['od_delivery_company']; ?> <?php echo get_delivery_inquiry($od['od_delivery_company'], $od['od_invoice'], 'dvr_link'); ?></p>
				<p class="li-p"><b>운송장번호</b><?php echo $od['od_invoice']; ?></p>
				<p class="li-p"><b>배송일시</b><?php if (!is_null_time($od['od_invoice_time'])) { ?><?php echo $od['od_invoice_time']; ?><?php } else { ?>-<?php } ?></p>
				<?php } ?>
				<p class="li-p m-t-10">
					<b>배송비</b>
					<label class="input width-150px" for="od_send_cost">
						<i class="icon-append">원</i>
						<input type="text" name="od_send_cost" id="od_send_cost" value="<?php echo $od['od_send_cost']; ?>" class="text-end">
					</label>
				</p>
				<?php if($od['od_send_coupon']) { ?>
				<p class="li-p m-t-10">
					<b>배송비할인</b><?php echo display_price($od['od_send_coupon']); ?>
				</p>
				<?php } ?>
				<p class="li-p m-t-10">
					<b>추가배송비</b>
					<label class="input width-150px" for="od_send_cost2">
						<i class="icon-append">원</i>
						<input type="text" name="od_send_cost2" id="od_send_cost2" value="<?php echo $od['od_send_cost2']; ?>" class="text-end">
					</label>
				</p>
				<?php if ($od['od_misu'] == 0 && $od['od_receipt_price'] && ($od['od_settle_case'] == '무통장' || $od['od_settle_case'] == '가상계좌' || $od['od_settle_case'] == '계좌이체')) { ?>
				<p class="li-p m-t-10">
					<b>현금영수증</b>
					<?php if ($cash_review_notice !== '') { ?>
					처리 확인 필요 (상단 안내 참고)
					<?php } else if ($od['od_cash']) { ?>
					<a href="javascript:void(0);" onclick="<?php echo $cash_receipt_script; ?>"><u>현금영수증 확인</u></a>
					<?php } else { ?>
					<a href="javascript:void(0);" onclick="window.open('<?php echo G5_SHOP_URL; ?>/taxsave.php?od_id=<?php echo $od_id; ?>', 'taxsave', 'width=550,height=400,scrollbars=1,menus=0');"><u>현금영수증 발급</u></a>
					<?php } ?>
				</p>
				<?php } ?>
			</div>
		</div>

		<div class="adm-form-table m-b-20">
			<div class="adm-form-header"><strong><i class="las la-caret-right m-r-10"></i>결제상세정보 수정</strong></div>
			<?php if ($od['od_settle_case'] == '무통장' || $od['od_settle_case'] == '가상계좌' || $od['od_settle_case'] == '계좌이체') { ?>
			<?php if ($od['od_settle_case'] == '무통장' || $od['od_settle_case'] == '가상계좌') { ?>
			<div class="adm-form-tr">
				<div class="adm-form-td td-l">
					<label class="label">계좌번호</label>
				</div>
				<div class="adm-form-td td-r">
					<?php echo $bank_account; ?>
				</div>
			</div>
			<?php } ?>
			<div class="adm-form-tr">
				<div class="adm-form-td td-l">
					<label for="od_receipt_price" class="label">입금액</label>
				</div>
				<div class="adm-form-td td-r">
					<label class="checkbox" for="od_receipt_chk">
						<input type="checkbox" name="od_receipt_chk" id="od_receipt_chk" value="<?php echo $od['od_misu']; ?>" onclick="chk_receipt_price()"><i></i> 결제금액 입력
					</label>
					<label class="input max-width-250px">
						<i class="icon-append">원</i>
						<input type="text" name="od_receipt_price" value="<?php echo $od['od_receipt_price']; ?>" id="od_receipt_price" class="text-end">
					</label>
				</div>
			</div>
			<div class="adm-form-tr">
				<div class="adm-form-td td-l">
					<label for="od_receipt_time" class="label">입금 확인일시</label>
				</div>
				<div class="adm-form-td td-r">
					<label class="checkbox" for="od_bank_chk">
						<input type="checkbox" name="od_bank_chk" id="od_bank_chk" value="<?php echo date("Y-m-d H:i:s", G5_SERVER_TIME); ?>" onclick="if (this.checked == true) this.form.od_receipt_time.value=this.form.od_bank_chk.value; else this.form.od_receipt_time.value = this.form.od_receipt_time.defaultValue;"><i></i> 현재 시간으로 설정
					</label>
					<label class="input max-width-250px">
						<input type="text" name="od_receipt_time" value="<?php echo is_null_time($od['od_receipt_time']) ? "" : $od['od_receipt_time']; ?>" id="od_receipt_time" maxlength="19">
					</label>
					<div class="note">형식 : 0000-00-00 00:00:00</div>
				</div>
			</div>
			<div class="adm-form-tr">
				<div class="adm-form-td td-l">
					<label for="od_deposit_name" class="label">입금자명</label>
				</div>
				<div class="adm-form-td td-r">
					<?php if ($config['cf_sms_use'] && $default['de_sms_use4']) { ?>
					<label class="checkbox" for="od_sms_ipgum_check">
						<input type="checkbox" name="od_sms_ipgum_check" id="od_sms_ipgum_check"><i></i> SMS 입금 문자전송
					</label>
					<?php } ?>
					<label class="input max-width-250px">
						<input type="text" name="od_deposit_name" value="<?php echo get_text($od['od_deposit_name']); ?>" id="od_deposit_name">
					</label>
				</div>
			</div>
			<?php } ?>
			<?php if ($od['od_settle_case'] == '휴대폰') { ?>
			<div class="adm-form-tr">
				<div class="adm-form-td td-l">
					<label class="label">휴대폰번호</label>
				</div>
				<div class="adm-form-td td-r">
					<?php echo get_text($od['od_bank_account']); ?>
				</div>
			</div>
			<div class="adm-form-tr">
				<div class="adm-form-td td-l">
					<label for="od_receipt_price" class="label"><?php echo get_text($od['od_settle_case']); ?> 결제액</label>
				</div>
				<div class="adm-form-td td-r">
					<label class="checkbox" for="od_receipt_chk">
						<input type="checkbox" name="od_receipt_chk" id="od_receipt_chk" value="<?php echo $od['od_misu']; ?>" onclick="chk_receipt_price()"><i></i> 결제금액 입력
					</label>
					<label class="input max-width-250px">
						<i class="icon-append">원</i>
						<input type="text" name="od_receipt_price" value="<?php echo $od['od_receipt_price']; ?>" id="od_receipt_price" class="text-end">
					</label>
				</div>
			</div>
			<div class="adm-form-tr">
				<div class="adm-form-td td-l">
					<label for="od_receipt_time" class="label">휴대폰 결제일시</label>
				</div>
				<div class="adm-form-td td-r">
					<label class="checkbox" for="od_hp_chk">
						<input type="checkbox" name="od_hp_chk" id="od_hp_chk" value="<?php echo date("Y-m-d H:i:s", G5_SERVER_TIME); ?>" onclick="if (this.checked == true) this.form.od_receipt_time.value=this.form.od_bank_chk.value; else this.form.od_receipt_time.value = this.form.od_receipt_time.defaultValue;"><i></i> 현재 시간으로 설정
					</label>
					<label class="input max-width-250px">
						<input type="text" name="od_receipt_time" value="<?php echo is_null_time($od['od_receipt_time']) ? "" : $od['od_receipt_time']; ?>" id="od_receipt_time" maxlength="19">
					</label>
				</div>
			</div>
			<?php } ?>
			<?php if ($od['od_settle_case'] == '신용카드') { ?>
			<div class="adm-form-tr">
				<div class="adm-form-td td-l">
					<label for="od_receipt_price" class="label">신용카드 결제금액</label>
				</div>
				<div class="adm-form-td td-r">
					<label class="checkbox" for="od_receipt_chk">
						<input type="checkbox" name="od_receipt_chk" id="od_receipt_chk" value="<?php echo $od['od_misu']; ?>" onclick="chk_receipt_price()"><i></i> 결제금액 입력
					</label>
					<label class="input max-width-250px">
						<i class="icon-append">원</i>
						<input type="text" name="od_receipt_price" value="<?php echo $od['od_receipt_price']; ?>" id="od_receipt_price" class="text-end">
					</label>
				</div>
			</div>
			<div class="adm-form-tr">
				<div class="adm-form-td td-l">
					<label for="od_receipt_time" class="label">카드 승인일시</label>
				</div>
				<div class="adm-form-td td-r">
					<label class="checkbox" for="od_hp_chk">
						<input type="checkbox" name="od_card_chk" id="od_card_chk" value="<?php echo date("Y-m-d H:i:s", G5_SERVER_TIME); ?>" onclick="if (this.checked == true) this.form.od_receipt_time.value=this.form.od_bank_chk.value; else this.form.od_receipt_time.value = this.form.od_receipt_time.defaultValue;"><i></i> 현재 시간으로 설정
					</label>
					<label class="input max-width-250px">
						<input type="text" name="od_receipt_time" value="<?php echo is_null_time($od['od_receipt_time']) ? "" : $od['od_receipt_time']; ?>" id="od_receipt_time" maxlength="19">
					</label>
				</div>
			</div>
			<?php } ?>
			<?php if ($od['od_settle_case'] == 'KAKAOPAY') { ?>
			<div class="adm-form-tr">
				<div class="adm-form-td td-l">
					<label for="od_receipt_price" class="label">KAKAOPAY 결제금액</label>
				</div>
				<div class="adm-form-td td-r">
					<label class="checkbox" for="od_receipt_chk">
						<input type="checkbox" name="od_receipt_chk" id="od_receipt_chk" value="<?php echo $od['od_misu']; ?>" onclick="chk_receipt_price()"><i></i> 결제금액 입력
					</label>
					<label class="input max-width-250px">
						<i class="icon-append">원</i>
						<input type="text" name="od_receipt_price" value="<?php echo $od['od_receipt_price']; ?>" id="od_receipt_price" class="text-end">
					</label>
				</div>
			</div>
			<div class="adm-form-tr">
				<div class="adm-form-td td-l">
					<label for="od_receipt_time" class="label">KAKAOPAY 승인일시</label>
				</div>
				<div class="adm-form-td td-r">
					<label class="checkbox" for="od_hp_chk">
						<input type="checkbox" name="od_card_chk" id="od_card_chk" value="<?php echo date("Y-m-d H:i:s", G5_SERVER_TIME); ?>" onclick="if (this.checked == true) this.form.od_receipt_time.value=this.form.od_bank_chk.value; else this.form.od_receipt_time.value = this.form.od_receipt_time.defaultValue;"><i></i> 현재 시간으로 설정
					</label>
					<label class="input max-width-250px">
						<input type="text" name="od_receipt_time" value="<?php echo is_null_time($od['od_receipt_time']) ? "" : $od['od_receipt_time']; ?>" id="od_receipt_time" maxlength="19">
					</label>
				</div>
			</div>
			<?php } ?>
			<?php if ($od['od_settle_case'] == '간편결제' || ($od['od_pg'] == 'inicis' && is_inicis_order_pay($od['od_settle_case']) )) { ?>
			<div class="adm-form-tr">
				<div class="adm-form-td td-l">
					<label for="od_receipt_price" class="label"><?php echo $s_receipt_way; ?> 결제금액</label>
				</div>
				<div class="adm-form-td td-r">
					<label class="checkbox" for="od_receipt_chk">
						<input type="checkbox" name="od_receipt_chk" id="od_receipt_chk" value="<?php echo $od['od_misu']; ?>" onclick="chk_receipt_price()"><i></i> 결제금액 입력
					</label>
					<label class="input max-width-250px">
						<i class="icon-append">원</i>
						<input type="text" name="od_receipt_price" value="<?php echo $od['od_receipt_price']; ?>" id="od_receipt_price" class="text-end">
					</label>
				</div>
			</div>
			<div class="adm-form-tr">
				<div class="adm-form-td td-l">
					<label for="od_receipt_time" class="label"><?php echo $s_receipt_way; ?> 승인일시</label>
				</div>
				<div class="adm-form-td td-r">
					<label class="checkbox" for="od_hp_chk">
						<input type="checkbox" name="od_card_chk" id="od_card_chk" value="<?php echo date("Y-m-d H:i:s", G5_SERVER_TIME); ?>" onclick="if (this.checked == true) this.form.od_receipt_time.value=this.form.od_bank_chk.value; else this.form.od_receipt_time.value = this.form.od_receipt_time.defaultValue;"><i></i> 현재 시간으로 설정
					</label>
					<label class="input max-width-250px">
						<input type="text" name="od_receipt_time" value="<?php echo is_null_time($od['od_receipt_time']) ? "" : $od['od_receipt_time']; ?>" id="od_receipt_time" maxlength="19">
					</label>
				</div>
			</div>
			<?php } ?>
			<div class="adm-form-tr">
				<div class="adm-form-td td-l">
					<label for="od_receipt_point" class="label">포인트 결제액</label>
				</div>
				<div class="adm-form-td td-r">
					<label class="input max-width-250px">
						<i class="icon-append">점</i>
						<input type="text" name="od_receipt_point" value="<?php echo $od['od_receipt_point']; ?>" id="od_receipt_point" class="text-end">
					</label>
				</div>
			</div>
			<div class="adm-form-tr">
				<div class="adm-form-td td-l">
					<label for="od_refund_price" class="label">결제취소/환불 금액</label>
				</div>
				<div class="adm-form-td td-r">
					<label class="input max-width-250px">
						<i class="icon-append">원</i>
						<input type="text" name="od_refund_price" value="<?php echo $od['od_refund_price']; ?>" id="od_refund_price" class="text-end">
					</label>
				</div>
			</div>
			<div class="adm-form-tr">
				<div class="adm-form-td td-l">
					<label for="od_invoice" class="label">운송장번호</label>
				</div>
				<div class="adm-form-td td-r">
					<?php if ($config['cf_sms_use'] && $default['de_sms_use5']) { ?>
					<label class="checkbox" for="od_sms_baesong_check">
						<input type="checkbox" name="od_sms_baesong_check" id="od_sms_baesong_check"><i></i> SMS 배송 문자전송
					</label>
					<?php } ?>
					<label class="input max-width-250px">
						<input type="text" name="od_invoice" value="<?php echo $od['od_invoice']; ?>" id="od_invoice">
					</label>
				</div>
			</div>
			<div class="adm-form-tr">
				<div class="adm-form-td td-l">
					<label for="od_delivery_company" class="label">배송회사</label>
				</div>
				<div class="adm-form-td td-r">
					<label class="checkbox" for="od_delivery_chk">
						<input type="checkbox" name="od_delivery_chk" id="od_delivery_chk" value="<?php echo $default['de_delivery_company']; ?>" onclick="chk_delivery_company();"><i></i> 기본 배송회사로 설정
					</label>
					<label class="input max-width-250px">
						<input type="text" name="od_delivery_company" value="<?php echo $od['od_delivery_company']; ?>" id="od_delivery_company">
					</label>
				</div>
			</div>
			<div class="adm-form-tr">
				<div class="adm-form-td td-l">
					<label for="od_invoice_time" class="label">배송일시</label>
				</div>
				<div class="adm-form-td td-r">
					<label class="checkbox" for="od_invoice_chk">
						<input type="checkbox" name="od_invoice_chk" id="od_invoice_chk" value="<?php echo date("Y-m-d H:i:s", G5_SERVER_TIME); ?>" onclick="chk_invoice_time();"><i></i> 현재 시간으로 설정
					</label>
					<label class="input max-width-250px">
						<input type="text" name="od_invoice_time" value="<?php echo is_null_time($od['od_invoice_time']) ? "" : $od['od_invoice_time']; ?>" id="od_invoice_time">
					</label>
				</div>
			</div>
			<?php if ($config['cf_email_use']) { ?>
			<div class="adm-form-tr">
				<div class="adm-form-td td-l">
					<label for="od_send_mail" class="label">메일발송</label>
				</div>
				<div class="adm-form-td td-r">
					<label class="checkbox" for="od_send_mail">
						<input type="checkbox" name="od_send_mail" value="1" id="od_send_mail"><i></i> 메일발송
					</label>
					<div class="note"><strong>Note:</strong> 주문자님께 입금, 배송내역을 메일로 발송합니다. 메일발송시 상점메모에 기록됩니다.</div>
				</div>
			</div>
			<?php } ?>
		</div>

		<div class="confirm-bottom-btn-alt">
			<input type="submit" value="결제/배송내역 수정" class="btn-e btn-e-lg btn-e-crimson" accesskey="s">
			<?php if($od['od_status'] == '주문' && $od['od_misu'] > 0) { ?>
			<a href="<?php echo G5_ADMIN_URL; ?>/?dir=shop&amp;pid=personalpayform&amp;wmode=1&amp;od_id=<?php echo $od_id; ?>" id="personalpay_add" onclick="personalpay_modal(this.href); return false;" class="btn-e btn-e-lg btn-e-dark">개인결제추가</a>
			<?php } ?>
			<?php if ($is_order_part_cancel) { ?>
			<a href="<?php echo G5_ADMIN_URL; ?>/?dir=shop&amp;pid=orderpartcancel&amp;wmode=1&amp;od_id=<?php echo $od_id; ?>" id="orderpartcancel" onclick="orderpartcancel_modal(this.href); return false;" class="btn-e btn-e-lg btn-e-dark"><?php echo get_text($od['od_settle_case']); ?> 부분취소</a>
			<?php } ?>
			<a href="<?php echo G5_ADMIN_URL; ?>/?dir=shop&amp;pid=orderlist&amp;qstr=<?php echo $qstr; ?>" class="btn-e btn-e-lg btn-e-dark">목록보기</a>
		</div>

		</form>
	</div>

	<div class="adm-headline">
        <h3>주문자/배송지 정보</h3>
    </div>

	<div id="anc_sodr_orderer" class="m-b-30">
		<div id="anc_sodr_taker"></div>
		<form name="frmorderform3" action="<?php echo $action_url3; ?>" method="post" autocomplete="off" class="eyoom-form">
        <input type="hidden" name="od_id" value="<?php echo $od_id; ?>">
        <input type="hidden" name="sort1" value="<?php echo $sort1; ?>">
        <input type="hidden" name="sort2" value="<?php echo $sort2; ?>">
        <input type="hidden" name="sel_field" value="<?php echo $sel_field; ?>">
        <input type="hidden" name="search" value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>">
        <input type="hidden" name="page" value="<?php echo $page; ?>">
        <input type="hidden" name="mod_type" value="info">

		<div class="row row-g-20 m-b-20">
			<div class="col-lg-6 lg-m-b-20">
				<div class="adm-form-table">
					<div class="adm-form-header"><strong><i class="las la-caret-right m-r-10"></i>주문하신 분</strong></div>
					<div class="adm-form-tr">
						<div class="adm-form-td td-l">
							<label for="od_name" class="label"><span class="sound_only">주문하신 분 </span>이름</label>
						</div>
						<div class="adm-form-td td-r">
							<label class="input max-width-250px">
								<input type="text" name="od_name" value="<?php echo get_text($od['od_name']); ?>" id="od_name" required>
							</label>
						</div>
					</div>
					<div class="adm-form-tr">
						<div class="adm-form-td td-l">
							<label for="od_tel" class="label"><span class="sound_only">주문하신 분 </span>전화번호</label>
						</div>
						<div class="adm-form-td td-r">
							<label class="input max-width-250px">
								<input type="text" name="od_tel" value="<?php echo get_text($od['od_tel']); ?>" id="od_tel" required>
							</label>
						</div>
					</div>
					<div class="adm-form-tr">
						<div class="adm-form-td td-l">
							<label for="od_hp" class="label"><span class="sound_only">주문하신 분 </span>핸드폰</label>
						</div>
						<div class="adm-form-td td-r">
							<label class="input max-width-250px">
								<input type="text" name="od_hp" value="<?php echo get_text($od['od_hp']); ?>" id="od_hp">
							</label>
						</div>
					</div>
					<div class="adm-form-tr adm-sm-100">
						<div class="adm-form-td td-l">
							<label class="label"><span class="sound_only">주문하신 분 </span>주소</label>
						</div>
						<div class="adm-form-td td-r">
							<div class="row">
								<div class="col-sm-4">
									<section>
										<label for="od_zip" class="sound_only">우편번호</label>
										<label class="input">
											<i class="icon-append fas fa-question-circle"></i>
											<input type="text" name="od_zip" value="<?php echo get_text($od['od_zip1']).get_text($od['od_zip2']); ?>" id="od_zip" maxlength="6" readonly="readonly">
											<b class="tooltip tooltip-top-right">우편번호 - '주소 검색' 버튼을 클릭해 주세요.</b>
										</label>
									</section>
								</div>
								<div class="col-sm-3">
									<section>
										<button type="button" onclick="win_zip('frmorderform3', 'od_zip', 'od_addr1', 'od_addr2', 'od_addr3', 'od_addr_jibeon');" class="btn-e btn-e-lg btn-e-indigo">주소 검색</button>
									</section>
								</div>
							</div>
							<section>
								<label class="input">
									<input type="text" name="od_addr1" value="<?php echo get_text($od['od_addr1']); ?>" id="od_addr1">
								</label>
								<div class="note"><strong>Note:</strong> 기본주소</div>
							</section>
							<div class="row">
								<div class="col-sm-6">
									<section>
										<label class="input">
											<input type="text" name="od_addr2" value="<?php echo get_text($od['od_addr2']); ?>" id="od_addr2">
										</label>
										<div class="note"><strong>Note:</strong> 상세주소</div>
									</section>
								</div>
								<div class="col-sm-6">
									<section>
										<label class="input">
											<input type="text" name="od_addr3" value="<?php echo get_text($od['od_addr3']); ?>" id="od_addr3">
										</label>
										<div class="note"><strong>Note:</strong> 참고항목</div>
									</section>
								</div>
								<input type="hidden" name="od_addr_jibeon" value="<?php echo get_text($od['od_addr_jibeon']); ?>">
							</div>
						</div>
					</div>
					<div class="adm-form-tr">
						<div class="adm-form-td td-l">
							<label for="od_email" class="label">주문하신 분 </span>E-mail</label>
						</div>
						<div class="adm-form-td td-r">
							<label for="od_email" class="input">
								<input type="text" name="od_email" value="<?php echo get_text($od['od_email']); ?>" id="od_email" required class="email">
							</label>
						</div>
					</div>
					<div class="adm-form-tr">
						<div class="adm-form-td td-l">
							<label class="label"><span class="sound_only">주문하신 분 </span>IP Address</label>
						</div>
						<div class="adm-form-td td-r">
							<?php echo $od['od_ip']; ?>
						</div>
					</div>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="adm-form-table">
					<div class="adm-form-header"><strong><i class="las la-caret-right m-r-10"></i>받으시는 분</strong></div>
					<div class="adm-form-tr">
						<div class="adm-form-td td-l">
							<label for="od_b_name" class="label"><span class="sound_only">받으시는 분 </span>이름</label>
						</div>
						<div class="adm-form-td td-r">
							<label class="input max-width-250px">
								<input type="text" name="od_b_name" value="<?php echo get_text($od['od_b_name']); ?>" id="od_b_name" required>
							</label>
						</div>
					</div>
					<div class="adm-form-tr">
						<div class="adm-form-td td-l">
							<label for="od_b_tel" class="label"><span class="sound_only">받으시는 분 </span>전화번호</label>
						</div>
						<div class="adm-form-td td-r">
							<label class="input max-width-250px">
								<input type="text" name="od_b_tel" value="<?php echo get_text($od['od_b_tel']); ?>" id="od_b_tel" required>
							</label>
						</div>
					</div>
					<div class="adm-form-tr">
						<div class="adm-form-td td-l">
							<label for="od_b_hp" class="label"><span class="sound_only">받으시는 분 </span>핸드폰</label>
						</div>
						<div class="adm-form-td td-r">
							<label class="input max-width-250px">
								<input type="text" name="od_b_hp" value="<?php echo get_text($od['od_b_hp']); ?>" id="od_b_hp">
							</label>
						</div>
					</div>
					<div class="adm-form-tr adm-sm-100">
						<div class="adm-form-td td-l">
							<label class="label"><span class="sound_only">받으시는 분 </span>주소</label>
						</div>
						<div class="adm-form-td td-r">
							<div class="row">
								<div class="col-sm-4">
									<section>
										<label for="od_zip" class="sound_only">우편번호</label>
										<label class="input">
											<i class="icon-append fas fa-question-circle"></i>
											<input type="text" name="od_b_zip" value="<?php echo get_text($od['od_b_zip1']).get_text($od['od_b_zip2']); ?>" id="od_b_zip" maxlength="6" readonly="readonly">
											<b class="tooltip tooltip-top-right">우편번호 - '주소 검색' 버튼을 클릭해 주세요.</b>
										</label>
									</section>
								</div>
								<div class="col-sm-3">
									<section>
										<button type="button" onclick="win_zip('frmorderform3', 'od_b_zip', 'od_b_addr1', 'od_b_addr2', 'od_b_addr3', 'od_b_addr_jibeon');" class="btn-e btn-e-lg btn-e-indigo">주소 검색</button>
									</section>
								</div>
							</div>
							<section>
								<label class="input">
									<input type="text" name="od_b_addr1" value="<?php echo get_text($od['od_b_addr1']); ?>" id="od_b_addr1">
								</label>
								<div class="note"><strong>Note:</strong> 기본주소</div>
							</section>
							<div class="row">
								<div class="col-sm-6">
									<section>
										<label class="input">
											<input type="text" name="od_b_addr2" value="<?php echo get_text($od['od_b_addr2']); ?>" id="od_b_addr2">
										</label>
										<div class="note"><strong>Note:</strong> 상세주소</div>
									</section>
								</div>
								<div class="col-sm-6">
									<section>
										<label class="input">
											<input type="text" name="od_b_addr3" value="<?php echo get_text($od['od_b_addr3']); ?>" id="od_b_addr3">
										</label>
										<div class="note"><strong>Note:</strong> 참고항목</div>
									</section>
								</div>
								<input type="hidden" name="od_b_addr_jibeon" value="<?php echo get_text($od['od_b_addr_jibeon']); ?>">
							</div>
						</div>
					</div>
					<?php if ($default['de_hope_date_use']) { ?>
					<div class="adm-form-tr">
						<div class="adm-form-td td-l">
							<label for="od_hope_date" class="label">희망배송일</label>
						</div>
						<div class="adm-form-td td-r">
							<label class="input max-width-250px">
								<i class="icon-append"><?php echo get_yoil($od['od_hope_date']); ?></i>
								<input type="text" name="od_hope_date" value="<?php echo $od['od_hope_date']; ?>" id="od_hope_date" required minlength="10" class="text-end">
							</label>
						</div>
					</div>
					<?php } ?>
					<div class="adm-form-tr">
						<div class="adm-form-td td-l">
							<label class="label">전달 메세지</label>
						</div>
						<div class="adm-form-td td-r">
							<div class="cont-text-bg">
								<p class="bg-success"><?php if ($od['od_memo']) echo get_text($od['od_memo'], 1);else echo "없음";?></p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="confirm-bottom-btn-alt">
			<input type="submit" value="주문자/배송지 정보 수정" class="btn-e btn-e-lg btn-e-crimson">
			<a href="<?php echo G5_ADMIN_URL; ?>/?dir=shop&amp;pid=orderlist&amp;qstr=<?php echo $qstr; ?>" class="btn-e btn-e-lg btn-e-dark">목록보기</a>
		</div>

		</form>
	</div>

	<div class="adm-headline">
        <h3>상점메모</h3>
    </div>

	<div id="anc_sodr_memo">
		<form name="frmorderform2" action="<?php echo $action_url3; ?>" method="post" autocomplete="off" class="eyoom-form">
        <input type="hidden" name="od_id" value="<?php echo $od_id; ?>">
        <input type="hidden" name="sort1" value="<?php echo $sort1; ?>">
        <input type="hidden" name="sort2" value="<?php echo $sort2; ?>">
        <input type="hidden" name="sel_field" value="<?php echo $sel_field; ?>">
        <input type="hidden" name="search" value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>">
        <input type="hidden" name="page" value="<?php echo $page; ?>">
        <input type="hidden" name="mod_type" value="memo">

		<div class="adm-form-table m-b-20">
			<div class="adm-form-header"><strong><i class="las la-caret-right m-r-10"></i>상점메모</strong></div>
			<div class="adm-form-info">
				<div class="cont-text-bg">
					<p class="bg-info">
						<i class="fas fa-info-circle"></i> 현재 열람 중인 주문에 대한 내용을 메모하는곳입니다.<br>
						<i class="fas fa-info-circle"></i> 입금, 배송 내역을 메일로 발송할 경우 함께 기록됩니다.
					</p>
				</div>
			</div>
			<div class="adm-form-tr adm-sm-100">
				<div class="adm-form-td td-l">
					<label for="od_shop_memo" class="label">메모입력</label>
				</div>
				<div class="adm-form-td td-r">
					<label class="textarea textarea-resizable">
						<textarea name="od_shop_memo" id="od_shop_memo" rows="8"><?php echo html_purifier(stripslashes($od['od_shop_memo'])); ?></textarea>
					</label>
				</div>
			</div>
		</div>

		<div class="confirm-bottom-btn-alt">
			<input type="submit" value="메모 수정" class="btn-e btn-e-lg btn-e-crimson">
			<a href="<?php echo G5_ADMIN_URL; ?>/?dir=shop&amp;pid=orderlist&amp;qstr=<?php echo $qstr; ?>" class="btn-e btn-e-lg btn-e-dark">목록보기</a>
		</div>

		</form>
	</div>
</div>

<div class="modal fade orderfrom-iframe-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title f-w-700"><span id="modal-title"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            <iframe id="orderfrom-iframe" width="100%" frameborder="0"></iframe>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-e btn-e-lg btn-e-dark" data-bs-dismiss="modal">닫기<i class="fas fa-times m-l-5"></i></button>
            </div>
        </div>
    </div>
</div>

<?php if ($is_nicepay_vbank_pg_cancel) {
    $nicepay_refund_bank_codes = array(
        '은행/기관' => array(
            '001' => '한국은행',
            '002' => '산업은행',
            '003' => '기업은행',
            '004' => '국민은행',
            '005' => '외환은행',
            '007' => '수협은행',
            '008' => '수출입은행',
            '011' => 'NH농협은행',
            '012' => '농협중앙회(지역농축협)',
            '020' => '우리은행',
            '023' => 'SC제일은행',
            '026' => '서울은행',
            '027' => '한국씨티은행',
            '030' => '수협중앙회',
            '031' => 'iM뱅크(대구)',
            '032' => '부산은행',
            '034' => '광주은행',
            '035' => '제주은행',
            '037' => '전북은행',
            '039' => '경남은행',
            '045' => '새마을금고',
            '048' => '신협',
            '050' => '저축은행',
            '051' => '기타 외국계은행',
            '052' => '모건스탠리은행',
            '054' => 'HSBC은행',
            '055' => '도이치은행',
            '056' => '알비에스피엘씨은행',
            '057' => '제이피모간체이스은행',
            '058' => '미즈호은행',
            '059' => '엠유에프지은행',
            '060' => 'BOA은행',
            '061' => '비엔피파리바은행',
            '062' => '중국공상은행',
            '063' => '중국은행',
            '064' => '산림조합중앙회',
            '065' => '대화은행',
            '071' => '우체국',
            '076' => '신용보증기금',
            '077' => '기술보증기금',
            '081' => '하나은행',
            '088' => '신한은행',
            '089' => '케이뱅크',
            '090' => '카카오뱅크',
            '092' => '토스뱅크',
            '093' => '한국주택금융공사',
            '094' => '서울보증보험',
            '095' => '경찰청',
            '099' => '금융결제원'
        ),
        '증권사' => array(
            '209' => '유안타증권',
            '218' => 'KB증권',
            '238' => '미래에셋증권',
            '240' => '삼성증권',
            '243' => '한국투자증권',
            '247' => 'NH투자증권',
            '261' => '교보증권',
            '262' => 'iM증권',
            '263' => '현대차증권',
            '264' => '키움증권',
            '265' => 'LS증권',
            '266' => '에스케이증권',
            '267' => '대신증권',
            '269' => '한화투자증권',
            '270' => '하나증권',
            '271' => '토스증권',
            '278' => '신한투자증권',
            '279' => 'DB증권',
            '280' => '유진투자증권',
            '287' => '메리츠증권',
            '288' => '카카오페이증권',
            '289' => '엔에이치투자증권',
            '290' => '부국증권',
            '291' => '신영증권',
            '292' => '케이프투자증권'
        )
    );
?>
<div class="remodal" data-remodal-id="nicepay-vbank-refund" data-remodal-options="hashTracking:false, closeOnOutsideClick:false">
    <button data-remodal-action="close" class="remodal-close"></button>
    <h3>나이스페이 가상계좌 환불 정보</h3>
    <p>입금 후 환불 건은 환불계좌 정보를 입력해야 합니다. 입금 전 발급취소 건은 비워두고 진행할 수 있습니다.</p>
    <div class="tbl_frm01 tbl_wrap">
        <table>
        <caption>나이스페이 가상계좌 환불 정보 입력</caption>
        <colgroup>
            <col class="grid_4">
            <col>
        </colgroup>
        <tbody>
        <tr>
            <th scope="row"><label for="nicepay_refund_acct_no">환불계좌번호</label></th>
            <td><input type="text" id="nicepay_refund_acct_no" class="frm_input" size="22" maxlength="16" inputmode="numeric" autocomplete="off"> 숫자만 입력</td>
        </tr>
        <tr>
            <th scope="row"><label for="nicepay_refund_bank_cd">환불은행</label></th>
            <td>
                <select id="nicepay_refund_bank_cd" class="frm_input">
                    <option value="">은행을 선택해 주세요</option>
                    <?php foreach ($nicepay_refund_bank_codes as $bank_group => $bank_codes) { ?>
                    <optgroup label="<?php echo $bank_group; ?>">
                        <?php foreach ($bank_codes as $bank_code => $bank_name) { ?>
                        <option value="<?php echo $bank_code; ?>"><?php echo $bank_name; ?> (<?php echo $bank_code; ?>)</option>
                        <?php } ?>
                    </optgroup>
                    <?php } ?>
                </select>
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="nicepay_refund_acct_nm">환불계좌주명</label></th>
            <td><input type="text" id="nicepay_refund_acct_nm" class="frm_input" size="18" maxlength="10" autocomplete="off"> 10 byte 이하</td>
        </tr>
        </tbody>
        </table>
    </div>
    <br>
    <button type="button" class="remodal-cancel" data-remodal-action="cancel">취소</button>
    <button type="button" class="remodal-confirm" id="nicepay_vbank_refund_submit">확인</button>
</div>
<?php } ?>

<script>
<?php if ($is_nicepay_vbank_pg_cancel) { ?>
var nicepayVbankCancel = true;
var nicepayVbankRefundRequired = <?php echo ((int) $od['od_receipt_price'] > 0) ? 'true' : 'false'; ?>;
<?php } else { ?>
var nicepayVbankCancel = false;
var nicepayVbankRefundRequired = false;
<?php } ?>

function nicepay_submit_orderform(f)
{
    var status = document.pressed || (f.submit_ct_status ? f.submit_ct_status.value : "");
    var statusInput = f.querySelector("input[type=hidden][name=ct_status]");

    if (!statusInput) {
        statusInput = document.createElement("input");
        statusInput.type = "hidden";
        statusInput.name = "ct_status";
        f.appendChild(statusInput);
    }

    statusInput.value = status;
    f.submit();
}

function orderfrom_modal(href) {
    $('.orderfrom-iframe-modal').modal('show').on('hidden.bs.modal', function () {
        $("#product-iframe").attr("src", "");
        $('html').css({overflow: ''});
    });
    $('.orderfrom-iframe-modal').modal('show').on('shown.bs.modal', function () {
        $("#orderfrom-iframe").attr("src", href);
        $('#orderfrom-iframe').height(650);
        $('html').css({overflow: 'hidden'});
    });
    return false;
}

window.closeModal = function(){
    $('.modal').modal('hide');
};

function personalpay_modal (href) {
	$("#modal-title").text("개인결제추가");
	orderfrom_modal(href);
}

function orderpartcancel_modal (href) {
	$("#modal-title").text(<?php echo json_encode(get_text($od['od_settle_case']).' 부분취소'); ?>);
	orderfrom_modal(href);
}

$('.pg-anchor a').on('click', function(e) {
	e.stopPropagation();
	var scrollTopSpace;
	if (window.innerWidth >= 1100) {
		scrollTopSpace = 70;
	} else {
		scrollTopSpace = 70;
	}
	var tabLink = $(this).attr('href');
	var offset = $(tabLink).offset().top;
	$('html, body').animate({scrollTop : offset - scrollTopSpace}, 500);
	return false;
});

$(function() {
    // 전체 옵션선택
    $("#sit_select_all").click(function() {
        if($(this).is(":checked")) {
            $("input[name='it_sel[]']").attr("checked", true);
            $("input[name^=ct_chk]").attr("checked", true);
        } else {
            $("input[name='it_sel[]']").attr("checked", false);
            $("input[name^=ct_chk]").attr("checked", false);
        }
    });

    // 상품의 옵션선택
    $("input[name='it_sel[]']").click(function() {
        var cls = $(this).attr("id").replace("sit_", "sct_");
        var $chk = $("input[name^=ct_chk]."+cls);
        if($(this).is(":checked"))
            $chk.attr("checked", true);
        else
            $chk.attr("checked", false);
    });

    // 부분취소창
    // $("#orderpartcancel").on("click", function() {
    //     var href = this.href;
    //     window.open(href, "partcancelwin", "left=100, top=100, width=600, height=350, scrollbars=yes");
    //     return false;
    // });

    $("#nicepay_refund_acct_no").on("input", function() {
        this.value = this.value.replace(/[^0-9]/g, "");
    });

    $("#nicepay_vbank_refund_submit").on("click", function() {
        var f = document.frmorderform;
        var acctNo = $.trim($("#nicepay_refund_acct_no").val()).replace(/[^0-9]/g, "");
        var bankCd = $.trim($("#nicepay_refund_bank_cd").val()).replace(/[^0-9]/g, "");
        var acctNm = $.trim($("#nicepay_refund_acct_nm").val());
        var hasRefundInfo = (acctNo !== "" || bankCd !== "" || acctNm !== "");

        if (!nicepayVbankRefundRequired && !hasRefundInfo) {
            f.RefundAcctNo.value = "";
            f.RefundBankCd.value = "";
            f.RefundAcctNm.value = "";
            f.nicepay_vbank_refund_confirmed.value = 1;

            if (form_submit(f)) {
                nicepay_submit_orderform(f);
            }

            return false;
        }

        if (acctNo === "" || acctNo.length > 16) {
            alert("환불계좌번호를 숫자 16자리 이하로 입력해 주십시오.");
            $("#nicepay_refund_acct_no").focus();
            return false;
        }

        if (!/^[0-9]{3}$/.test(bankCd)) {
            alert("환불은행을 선택해 주십시오.");
            $("#nicepay_refund_bank_cd").focus();
            return false;
        }

        if (acctNm === "") {
            alert("환불계좌주명을 입력해 주십시오.");
            $("#nicepay_refund_acct_nm").focus();
            return false;
        }

        f.RefundAcctNo.value = acctNo;
        f.RefundBankCd.value = bankCd;
        f.RefundAcctNm.value = acctNm;
        f.nicepay_vbank_refund_confirmed.value = 1;

        if (form_submit(f)) {
            nicepay_submit_orderform(f);
        }

        return false;
    });
});

function form_submit(f)
{
    var check = false;
    var status = document.pressed || (f.submit_ct_status ? f.submit_ct_status.value : "");

    if (f.submit_ct_status) {
        f.submit_ct_status.value = status;
    }

    for (i=0; i<f.chk_cnt.value; i++) {
        if (document.getElementById('ct_chk_'+i).checked == true)
            check = true;
    }

    if (check == false) {
        alert("처리할 자료를 하나 이상 선택해 주십시오.");
        return false;
    }

    var msg = "";

    <?php if ($od['od_pg'] !== 'KAKAOPAY' && is_cancel_shop_pg_order($od)) { ?>
    if(status == "취소" || status == "반품" || status == "품절") {
        var $ct_chk = $("input[name^=ct_chk]");
        var chk_cnt = $ct_chk.length;
        var chked_cnt = $ct_chk.filter(":checked").length;
        var cancel_pg = "PG사의 <?php echo get_text($od['od_settle_case']); ?>";

        // 체크하지 않은 나머지 품목이 모두 취소류 상태이면 이번 처리로 주문 전체가 취소된다.
        var remain_active_cnt = $ct_chk.not(":checked").filter(function() {
            var row_status = $.trim($(this).attr("data-ct-status") || "");
            return row_status != "취소" && row_status != "반품" && row_status != "품절";
        }).length;

        if(chked_cnt > 0 && remain_active_cnt == 0) {
            if(nicepayVbankCancel && f.nicepay_vbank_refund_confirmed.value == "1") {
                f.pg_cancel.value = 1;
                msg = cancel_pg+" 결제 취소와 함께 ";
            } else if(confirm(cancel_pg+" 결제를 함께 취소하시겠습니까?\n\n한번 취소한 결제는 다시 복구할 수 없습니다.")) {
                f.pg_cancel.value = 1;
                msg = cancel_pg+" 결제 취소와 함께 ";
                if (nicepayVbankCancel && f.nicepay_vbank_refund_confirmed.value != "1") {
                    $('[data-remodal-id=nicepay-vbank-refund]').remodal().open();
                    return false;
                }
            } else {
                f.pg_cancel.value = 0;
                msg = "";
            }
        }
    }
    <?php } ?>

    if (confirm(msg+"\'" + status + "\' 상태를 선택하셨습니다.\n\n선택하신대로 처리하시겠습니까?")) {
        return true;
    } else {
        if (nicepayVbankCancel && f.nicepay_vbank_refund_confirmed) {
            f.nicepay_vbank_refund_confirmed.value = 0;
        }
        return false;
    }
}

function del_confirm()
{
    if(confirm("주문서를 삭제하시겠습니까?")) {
        return true;
    } else {
        return false;
    }
}

// 기본 배송회사로 설정
function chk_delivery_company()
{
    var chk = document.getElementById("od_delivery_chk");
    var company = document.getElementById("od_delivery_company");
    company.value = chk.checked ? chk.value : company.defaultValue;
}

// 현재 시간으로 배송일시 설정
function chk_invoice_time()
{
    var chk = document.getElementById("od_invoice_chk");
    var time = document.getElementById("od_invoice_time");
    time.value = chk.checked ? chk.value : time.defaultValue;
}

// 결제금액 수동 설정
function chk_receipt_price()
{
    var chk = document.getElementById("od_receipt_chk");
    var price = document.getElementById("od_receipt_price");
    price.value = chk.checked ? (parseInt(chk.value) + parseInt(price.defaultValue)) : price.defaultValue;
}
</script>