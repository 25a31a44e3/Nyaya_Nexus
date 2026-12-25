<?php
require_once dirname(__DIR__) . '/includes/functions.php';
$u=require_login(); $pdo=db();
if($_SERVER['REQUEST_METHOD']==='GET'){
    if($u['role']==='advocate'){
        $s=$pdo->prepare('SELECT h.*,c.case_number,c.title FROM hearings h JOIN cases c ON c.id=h.case_id WHERE c.advocate_id=? ORDER BY h.hearing_date');
        $s->execute([$u['id']]);
    }else{
        $s=$pdo->query('SELECT h.*,c.case_number,c.title FROM hearings h JOIN cases c ON c.id=h.case_id ORDER BY h.hearing_date');
    }
    json_response(['success'=>true,'hearings'=>$s->fetchAll()]);
}
verify_csrf(); $d=request_json();
if($u['role']!=='advocate') json_response(['success'=>false,'message'=>'Only advocates can schedule hearings in this demo.'],403);
$case=$pdo->prepare('SELECT id FROM cases WHERE id=? AND advocate_id=?'); $case->execute([(int)($d['case_id']??0),$u['id']]);
if(!$case->fetch()) json_response(['success'=>false,'message'=>'Choose one of your cases.'],422);
$s=$pdo->prepare('INSERT INTO hearings(case_id,hearing_date,purpose,notes) VALUES(?,?,?,?)');
$s->execute([(int)$d['case_id'],$d['hearing_date'],trim($d['purpose']??''),trim($d['notes']??'')]);
json_response(['success'=>true,'message'=>'Hearing scheduled.'],201);
