<?php require 'lib.php';
if($_SERVER['REQUEST_METHOD']==='POST'){ check(); $id=(int)($_POST['id']??0); $do=$_POST['do']??'';
  if($do==='add'){ $_SESSION['cart'][$id]=($_SESSION['cart'][$id]??0)+1; }
  if($do==='set'){ $n=max(0,min(99,(int)$_POST['qty'])); if($n) $_SESSION['cart'][$id]=$n; else unset($_SESSION['cart'][$id]); }
  header('Location: '.($do==='add'?($_SERVER['HTTP_REFERER']??'index.php'):'cart.php')); exit; }
[$rows,$total]=cart_items(); head('Cart'); ?>
<h1>Your cart</h1>
<?php if(!$rows): ?><p>Your cart is empty. <a href="index.php">Browse the shop</a>.</p><?php else: ?>
<table><tr><th>Item</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr>
<?php foreach($rows as $p): ?><tr><td><?=e($p['emoji'].' '.$p['name'])?></td><td><?=naira($p['price'])?></td>
<td><form method="post"><?=csrf()?><input type="hidden" name="do" value="set"><input type="hidden" name="id" value="<?=$p['id']?>"><input class="qty" type="number" name="qty" value="<?=$p['qty']?>" min="0" max="99"><button>Update</button></form></td><td><?=naira($p['price']*$p['qty'])?></td></tr><?php endforeach; ?></table>
<p class="total">Total: <?=naira($total)?></p><a class="btn" href="checkout.php">Checkout</a>
<?php endif; foot();
