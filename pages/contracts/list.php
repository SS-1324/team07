<?php
// pages/contracts/list.php
// 담당: 프론트 심고은
require_once __DIR__.'/../../layout/ui.php';
$f=['league'=>input_choice('league',['MLB','KBO'],'KBO'),'season'=>input_int('season',2024),'team'=>input_str('team'),'role'=>input_choice('role',['','P','B'],''),'q'=>input_str('q')];$sort=input_choice('sort',['aav','total_value','start_year','years','player_name'],'aav');$rows=contracts_list($f,$sort);ui_start('FA 계약 목록','contracts','계약을 조회하고 등록·수정·삭제할 수 있습니다.');echo '<form class="filterbar" method="get">';ui_league($f['league']);ui_select('season','유효 시즌',ui_years(),$f['season']);ui_select('team','영입 구단',ui_teams($f['league']),$f['team']);ui_select('role','역할',[''=>'전체']+role_options(),$f['role']);ui_input('q','선수 이름',$f['q'],'search');ui_select('sort','정렬',['aav'=>'AAV','total_value'=>'총액','start_year'=>'시작 연도','years'=>'기간','player_name'=>'선수 이름'],$sort);ui_submit('pages/contracts/list.php');echo '</form>'.ui_link('pages/contracts/add.php','+ FA 계약 등록',[],'primary');ui_note('등록·수정·삭제는 실제 DB와 구단 FA 지출을 변경합니다.');ui_table('계약 목록',$rows,ui_contract_columns(true));
ui_end();
