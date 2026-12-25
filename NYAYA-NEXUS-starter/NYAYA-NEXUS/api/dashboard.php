<?php
require_once dirname(__DIR__) . '/includes/functions.php';
$u=require_login(); $pdo=db();
if($u['role']==='advocate'){
    $s=$pdo->prepare("SELECT COUNT(*) total, SUM(status='Pending') pending, SUM(status='In Progress') in_progress, SUM(status='Disposed') disposed FROM cases WHERE advocate_id=?");
    $s->execute([$u['id']]); $stats=$s->fetch();
    $h=$pdo->prepare("SELECT c.case_number,c.title,h.hearing_date,h.purpose FROM hearings h JOIN cases c ON c.id=h.case_id WHERE c.advocate_id=? AND h.hearing_date>=CURDATE() ORDER BY h.hearing_date LIMIT 6");
    $h->execute([$u['id']]); $hearings=$h->fetchAll();
} else {
    $stats=$pdo->query("SELECT COUNT(*) total,SUM(status='Pending') pending,SUM(status='In Progress') in_progress,SUM(status='Disposed') disposed FROM cases")->fetch();
    $hearings=$pdo->query("SELECT c.case_number,c.title,h.hearing_date,h.purpose FROM hearings h JOIN cases c ON c.id=h.case_id WHERE h.hearing_date>=CURDATE() ORDER BY h.hearing_date LIMIT 6")->fetchAll();
}
foreach(['total','pending','in_progress','disposed'] as $k) $stats[$k]=(int)($stats[$k]??0);
json_response(['success'=>true,'stats'=>$stats,'hearings'=>$hearings]);
