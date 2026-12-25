<?php
require_once dirname(__DIR__) . '/includes/functions.php';
$u=require_login(); $pdo=db();
if ($_SERVER['REQUEST_METHOD']==='GET') {
    if ($u['role']==='advocate') {
        $s=$pdo->prepare('SELECT c.*, (SELECT COUNT(*) FROM hearings h WHERE h.case_id=c.id) hearing_count FROM cases c WHERE c.advocate_id=? ORDER BY c.created_at DESC');
        $s->execute([$u['id']]); $rows=$s->fetchAll();
    } else {
        $rows=$pdo->query("SELECT c.id,c.case_number,c.title,c.court_name,c.case_type,c.status,c.filing_date,c.next_hearing,u.full_name AS advocate_name FROM cases c JOIN users u ON u.id=c.advocate_id ORDER BY c.created_at DESC")->fetchAll();
    }
    json_response(['success'=>true,'cases'=>$rows]);
}
if ($_SERVER['REQUEST_METHOD']!=='POST') json_response(['success'=>false,'message'=>'Method not allowed.'],405);
verify_csrf(); $d=request_json(); $action=$d['action'] ?? 'create';

if ($action==='create') {
    if($u['role']!=='advocate') json_response(['success'=>false,'message'=>'Only advocates can create case workspaces.'],403);
    $required=['case_number','title','court_name','case_type'];
    foreach($required as $f) if(trim($d[$f]??'')==='') json_response(['success'=>false,'message'=>'Please complete all required fields.'],422);
    $s=$pdo->prepare('INSERT INTO cases(advocate_id,case_number,title,court_name,case_type,status,filing_date,next_hearing,description) VALUES(?,?,?,?,?,?,?,?,?)');
    $s->execute([$u['id'],trim($d['case_number']),trim($d['title']),trim($d['court_name']),trim($d['case_type']),$d['status']??'Pending',$d['filing_date']?:null,$d['next_hearing']?:null,trim($d['description']??'')]);
    log_action((int)$u['id'],'case_created',(string)$d['case_number']);
    json_response(['success'=>true,'message'=>'Case created.','id'=>(int)$pdo->lastInsertId()],201);
}
if ($action==='update') {
    if($u['role']!=='advocate') json_response(['success'=>false,'message'=>'Only advocates can edit their cases.'],403);
    $id=(int)($d['id']??0);
    $s=$pdo->prepare('UPDATE cases SET title=?,court_name=?,case_type=?,status=?,filing_date=?,next_hearing=?,description=? WHERE id=? AND advocate_id=?');
    $s->execute([trim($d['title']??''),trim($d['court_name']??''),trim($d['case_type']??''),$d['status']??'Pending',$d['filing_date']?:null,$d['next_hearing']?:null,trim($d['description']??''),$id,$u['id']]);
    if(!$s->rowCount()) json_response(['success'=>false,'message'=>'No matching case was updated.'],404);
    log_action((int)$u['id'],'case_updated',(string)$id);
    json_response(['success'=>true,'message'=>'Case updated.']);
}
if ($action==='delete') {
    if($u['role']!=='advocate') json_response(['success'=>false,'message'=>'Only advocates can delete their cases.'],403);
    $s=$pdo->prepare('DELETE FROM cases WHERE id=? AND advocate_id=?'); $s->execute([(int)($d['id']??0),$u['id']]);
    if(!$s->rowCount()) json_response(['success'=>false,'message'=>'Case not found.'],404);
    log_action((int)$u['id'],'case_deleted',(string)$d['id']);
    json_response(['success'=>true,'message'=>'Case deleted.']);
}
json_response(['success'=>false,'message'=>'Unknown action.'],400);
