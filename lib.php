<?php
require __DIR__.'/config.php';
session_start();
function db(): PDO { static $p; return $p ??= new PDO('mysql:host='.DB_HOST.';port=3307;dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]); }
function e($s){ return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8'); }
function naira($n){ return '₦'.number_format((int)$n); }
function csrf(){ $_SESSION['t'] ??= bin2hex(random_bytes(16)); return '<input type="hidden" name="t" value="'.$_SESSION['t'].'">'; }
function check(){ if(!hash_equals($_SESSION['t']??'',$_POST['t']??'')){ http_response_code(400); exit('Invalid request. Go back and try again.'); } }
function cart_count(){ return array_sum($_SESSION['cart']??[]); }
function cart_items(): array {
  $c=$_SESSION['cart']??[]; if(!$c) return [[],0];
  $s=db()->prepare('SELECT * FROM products WHERE id IN ('.implode(',',array_fill(0,count($c),'?')).')');
  $s->execute(array_keys($c)); $rows=[]; $t=0;
  foreach($s as $p){ $p['qty']=(int)$c[$p['id']]; $t+=$p['price']*$p['qty']; $rows[]=$p; }
  return [$rows,$t];
}
function head($t){ echo '<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($t).' | Oja Market</title><link rel="stylesheet" href="style.css"><header><a class="logo" href="index.php">Oja Market</a><nav><a href="index.php">Shop</a><a href="cart.php">Cart ('.cart_count().')</a></nav></header><div class="awning"></div><main>'; }
function foot(){ echo '</main><footer>© 2026 Oja Market · <a href="admin.php">Staff</a></footer></html>'; }
