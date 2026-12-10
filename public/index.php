


<?php
session_start(); require_once __DIR__.'/../app/config/database.php'; require_once __DIR__.'/../app/core/helpers.php'; require_once __DIR__.'/../app/controllers/AuthController.php'; require_once __DIR__.'/../app/controllers/CrudController.php';
$auth=new AuthController($pdo);
$team=new CrudController($pdo,'Team','teams','team_id',['name'=>['label'=>'Team name'],'coach'=>['label'=>'Coach'],'home_ground'=>['label'=>'Home ground']]);
$league=new CrudController($pdo,'League','leagues','league_id',['name'=>['label'=>'League name'],'season'=>['label'=>'Season'],'start_date'=>['label'=>'Start date','type'=>'date'],'end_date'=>['label'=>'End date','type'=>'date']]);
$teams=[]; foreach($pdo->query('SELECT team_id,name FROM teams')->fetchAll() as $t)$teams[$t['team_id']]=$t['name']; $leagues=[]; foreach($pdo->query('SELECT league_id,name,season FROM leagues')->fetchAll() as $l)$leagues[$l['league_id']]=$l['name'].' ('.$l['season'].')';
$match=new CrudController($pdo,'Match','matches','match_id',['league_id'=>['label'=>'League','options'=>$leagues],'home_team_id'=>['label'=>'Home team','options'=>$teams],'away_team_id'=>['label'=>'Away team','options'=>$teams],'match_date'=>['label'=>'Match date and time','type'=>'datetime-local'],'home_score'=>['label'=>'Home score (enter 0 if not played)','type'=>'number','min'=>0],'away_score'=>['label'=>'Away score (enter 0 if not played)','type'=>'number','min'=>0]]);
$route=$_GET['route']??'home';$map=['teams'=>$team,'team_create'=>$team,'team_edit'=>$team,'team_delete'=>$team,'leagues'=>$league,'league_create'=>$league,'league_edit'=>$league,'league_delete'=>$league,'matches'=>$match,'match_create'=>$match,'match_edit'=>$match,'match_delete'=>$match];
if($route==='home')require __DIR__.'/../app/views/home.php';elseif($route==='register')$auth->register();elseif($route==='login')$auth->login();elseif($route==='logout')$auth->logout();elseif($route==='dashboard'){require_login();require __DIR__.'/../app/views/dashboard.php';}elseif(isset($map[$route])){$c=$map[$route];if(str_ends_with($route,'_create')||str_ends_with($route,'_edit'))$c->form();elseif(str_ends_with($route,'_delete'))$c->delete();else $c->index();}else{http_response_code(404);page_header('Page not found');echo '<p>The requested page does not exist.</p>';page_footer();}
