<?php
require_once dirname(__DIR__) . '/config/config.php';
$u=$_SESSION['user']??null;
if($u){ header('Location: '.BASE_URL.'/'.($u['role']==='admin'?'admin.php':'advocate.php')); exit; }
?><!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>NYAYA NEXUS | Legal Management</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body class="landing"><nav class="topnav"><a class="brand" href="index.php">⚖ NYAYA NEXUS</a><div><a href="#features">Features</a><a class="btn btn-outline" href="login.php">Sign in</a></div></nav>
<main class="hero"><div class="eyebrow">LEGAL TECHNOLOGY • CASE INTELLIGENCE</div><h1>Connecting legal work<br><span>with better intelligence.</span></h1><p>A unified workspace for advocates and authorized judicial administrators to organize case information, track hearings and understand administrative trends.</p><div class="hero-actions"><a class="btn" href="register.php">Create advocate account</a><a class="btn btn-outline" href="login.php">Portal sign in</a></div><div class="notice">Independent demonstration platform. Not an official court portal.</div></main>
<section id="features" class="feature-grid"><article class="feature"><div class="feature-icon">⚖</div><h3>Advocate workspace</h3><p>Organize case workspaces, hearings and legal documents.</p></article><article class="feature"><div class="feature-icon">▥</div><h3>Administration insights</h3><p>Review permitted case statistics and workload trends.</p></article><article class="feature"><div class="feature-icon">⌕</div><h3>Research-ready</h3><p>Prepare for source-grounded legal research integrations.</p></article></section><footer>© 2026 NYAYA NEXUS · Demonstration software</footer></body></html>
