<?php require 'lib.php';
if(isset($_POST['login'])){ check(); $s=db()->prepare('SELECT * FROM admins WHERE username=?'); $s->execute([$_POST['u']??'']); $u=$s->fetch();
  if($u&&password_verify($_POST['p']??'',$u['password_hash'])){ session_regenerate_id(true); $_SESSION['admin']=$u['username']; header('Location: admin.php'); exit; } $err='Wrong username or password.'; }
if(isset($_GET['out'])){ unset($_SESSION['admin']); header('Location: admin.php'); exit; }
if(empty($_SESSION['admin'])){ head('Staff login'); ?><h1>Staff login</h1><?php if(!empty($err)) echo '<p class="err">'.e($err).'</p>'; ?>
<form method="post" class="stack"><?=csrf()?><input type="hidden" name="login" value="1"><label>Username<input name="u" required></label><label>Password<input name="p" type="password" required></label><button class="btn">Log in</button></form><?php foot(); exit; }
$st=['pending','paid','shipped','delivered','cancelled'];
if($_SERVER['REQUEST_METHOD']==='POST'){ check(); $do=$_POST['do']??''; $id=(int)($_POST['id']??0); $db=db();
  if($do==='status'&&in_array($_POST['status'],$st)) $db->prepare('UPDATE orders SET status=? WHERE id=?')->execute([$_POST['status'],$id]);
  if($do==='save') $db->prepare('UPDATE products SET price=?,stock=? WHERE id=?')->execute([max(0,(int)$_POST['price']),max(0,(int)$_POST['stock']),$id]);
  if($do==='del') $db->prepare('DELETE FROM products WHERE id=?')->execute([$id]);
  if($do==='add'&&trim($_POST['name'])&&trim($_POST['category'])) $db->prepare('INSERT INTO products(name,category,price,stock,emoji,description) VALUES(?,?,?,?,?,?)')->execute([trim($_POST['name']),trim($_POST['category']),max(0,(int)$_POST['price']),max(0,(int)$_POST['stock']),trim($_POST['emoji'])?:'📦',trim($_POST['description'])]);
  header('Location: admin.php?tab='.(($_GET['tab']??'')==='products'?'products':'orders')); exit; }
$tab=($_GET['tab']??'')==='products'?'products':'orders'; head('Admin'); ?>
<h1>Admin</h1><p><a href="admin.php">Orders</a> · <a href="admin.php?tab=products">Products</a> · <a href="admin.php?out=1">Log out</a></p>
<?php if($tab==='orders'): $os=db()->query('SELECT * FROM orders ORDER BY id DESC LIMIT 100')->fetchAll();
 foreach($os as $o): $i=db()->prepare('SELECT name,qty FROM order_items WHERE order_id=?'); $i->execute([$o['id']]); $items=implode(', ',array_map(fn($r)=>$r['qty'].'× '.$r['name'],$i->fetchAll())); ?>
<div class="card info"><b><?=e($o['ref'])?> · <?=naira($o['total'])?></b><span><?=e($o['name'].', '.$o['phone'].', '.$o['address'])?></span><span class="note"><?=e($items)?> · <?=e($o['payment'])?> · <?=e($o['created_at'])?></span>
<form method="post" action="admin.php?tab=orders"><?=csrf()?><input type="hidden" name="do" value="status"><input type="hidden" name="id" value="<?=$o['id']?>"><select name="status"><?php foreach($st as $s): ?><option <?=$s===$o['status']?'selected':''?>><?=$s?></option><?php endforeach; ?></select><button>Save</button></form></div>
<?php endforeach; if(!$os) echo '<p>No orders yet.</p>'; endif; if($tab==='products'): $ps=db()->query('SELECT * FROM products ORDER BY category,name')->fetchAll(); ?>
<h2>Add product</h2><form method="post" action="admin.php?tab=products" class="filters"><?=csrf()?><input type="hidden" name="do" value="add"><input name="name" placeholder="Name" required><input name="category" placeholder="Category" required><input name="price" type="number" placeholder="Price ₦" required><input name="stock" type="number" placeholder="Stock" required><input name="emoji" placeholder="Emoji" size="3"><input name="description" placeholder="Short description"><button>Add</button></form>
<table><tr><th>Product</th><th>Price ₦</th><th>Stock</th><th></th></tr><?php foreach($ps as $p): ?><tr><form method="post" action="admin.php?tab=products"><?=csrf()?><input type="hidden" name="id" value="<?=$p['id']?>"><td><?=e($p['emoji'].' '.$p['name'])?></td><td><input class="qty" name="price" type="number" value="<?=$p['price']?>"></td><td><input class="qty" name="stock" type="number" value="<?=$p['stock']?>"></td><td><button name="do" value="save">Save</button> <button name="do" value="del" onclick="return confirm('Delete this product?')">Delete</button></td></form></tr><?php endforeach; ?></table>
<?php endif; foot();
