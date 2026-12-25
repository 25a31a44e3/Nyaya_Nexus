<?php
require_once dirname(__DIR__) . '/includes/functions.php';
$u=require_role('admin'); $pdo=db();
if(($_GET['action']??'')==='logs'){
    $rows=$pdo->query('SELECT a.action,a.details,a.created_at,u.full_name FROM audit_logs a LEFT JOIN users u ON u.id=a.user_id ORDER BY a.id DESC LIMIT 50')->fetchAll();
    json_response(['success'=>true,'logs'=>$rows]);
}
$byStatus=$pdo->query('SELECT status,COUNT(*) total FROM cases GROUP BY status')->fetchAll();
$byCourt=$pdo->query('SELECT court_name,COUNT(*) total FROM cases GROUP BY court_name ORDER BY total DESC LIMIT 10')->fetchAll();
json_response(['success'=>true,'by_status'=>$byStatus,'by_court'=>$byCourt]);
