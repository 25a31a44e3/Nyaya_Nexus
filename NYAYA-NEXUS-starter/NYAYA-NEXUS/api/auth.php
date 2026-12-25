<?php
require_once dirname(__DIR__) . '/includes/functions.php';
$action = $_GET['action'] ?? '';
if ($action === 'csrf') json_response(['success'=>true,'token'=>csrf_token()]);
if ($action === 'me') {
    $u = current_user();
    json_response(['success'=>true,'user'=>$u]);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['success'=>false,'message'=>'Method not allowed.'],405);
verify_csrf();
$data = request_json();

if ($action === 'register') {
    $name = trim($data['full_name'] ?? '');
    $email = strtolower(trim($data['email'] ?? ''));
    $password = (string)($data['password'] ?? '');
    $role = $data['role'] ?? '';
    $bar = trim($data['bar_registration_no'] ?? '');
    if (mb_strlen($name) < 2 || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password) < 10 || !in_array($role,['advocate'],true)) {
        json_response(['success'=>false,'message'=>'Enter valid details. Password must contain at least 10 characters. Public self-registration is limited to advocate accounts.'],422);
    }
    try {
        $s=db()->prepare('INSERT INTO users(full_name,email,password_hash,role,bar_registration_no) VALUES(?,?,?,?,?)');
        $s->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT),$role,$bar ?: null]);
        $id=(int)db()->lastInsertId();
        session_regenerate_id(true);
        $_SESSION['user']=['id'=>$id,'full_name'=>$name,'email'=>$email,'role'=>$role];
        log_action($id,'account_registered');
        json_response(['success'=>true,'user'=>$_SESSION['user']]);
    } catch(PDOException $e) {
        if ($e->getCode()==='23000') json_response(['success'=>false,'message'=>'This email is already registered.'],409);
        throw $e;
    }
}
if ($action === 'login') {
    $email = strtolower(trim($data['email'] ?? ''));
    $password = (string)($data['password'] ?? '');
    $s=db()->prepare('SELECT id,full_name,email,password_hash,role FROM users WHERE email=?');
    $s->execute([$email]); $u=$s->fetch();
    if (!$u || !password_verify($password,$u['password_hash'])) json_response(['success'=>false,'message'=>'Invalid email or password.'],401);
    session_regenerate_id(true);
    $_SESSION['user']=['id'=>(int)$u['id'],'full_name'=>$u['full_name'],'email'=>$u['email'],'role'=>$u['role']];
    log_action((int)$u['id'],'login');
    json_response(['success'=>true,'user'=>$_SESSION['user']]);
}
if ($action === 'logout') {
    $u=current_user(); if($u) log_action((int)$u['id'],'logout');
    $_SESSION=[]; session_destroy();
    json_response(['success'=>true]);
}
json_response(['success'=>false,'message'=>'Unknown action.'],404);
