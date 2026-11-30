<?php
// layout/contract-form.php
// 담당: 프론트 심고은
ui_note('영입 구단이 KBO이면 금액을 만원 단위로, MLB이면 달러 단위로 입력하세요. 보장액을 비우면 총액과 같게 저장합니다.');
echo '<form id="contract-form" class="panel edit-form" method="post" action="'.h(url('actions/contract_'.($editing?'edit':'add').'.php')).'">'.csrf_field();if($editing)echo '<input type="hidden" name="contract_id" value="'.h($contract['contract_id']).'">';
$options=[''=>'선택하세요'];foreach(contract_player_options() as $p)$options[$p['player_id']]=$p['league_id'].' · '.$p['player_name'];ui_select('player_id','선수',$options,$contract['player_id']??'',true);
ui_select('from_team_id','원소속 구단',ui_teams(),$contract['from_team_id']??'');
echo '<label>영입 구단<select name="to_team_id" required><option value="">선택하세요</option>';foreach(teams_all() as $t)echo '<option data-currency="'.h($t['league_id']==='KBO'?'만원':'달러').'" value="'.h($t['team_id']).'" '.(($contract['to_team_id']??'')===$t['team_id']?'selected':'').'>'.h($t['league_id'].' · '.$t['team_name']).'</option>';echo '</select></label>';
ui_input('start_year','시작 연도',$contract['start_year']??2025,'number','required min="2000" max="2040"');ui_input('end_year','종료 연도',$contract['end_year']??2025,'number','required min="2000" max="2050"');ui_input('total_value','총액',$contract['total_value']??'','number','required min="1" step="1"');ui_input('guaranteed_value','보장액 (선택)',$contract['guaranteed_value']??'','number','min="0" step="1"');echo '<p id="money-unit" role="status"></p><div class="form-actions"><button class="primary">'.($editing?'변경 저장':'계약 등록').'</button>'.ui_link('pages/contracts/list.php','취소',[],'secondary').'</div></form>';
