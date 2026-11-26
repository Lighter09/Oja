<?php require 'lib.php';
[$rows,$total]=cart_items(); $err=''; $done=null;
if($_SERVER['REQUEST_METHOD']==='POST' && $rows){ check();
  $n=trim($_POST['name']??''); $ph=trim($_POST['phone']??''); $ad=trim($_POST['address']??''); $pay=$_POST['payment']??'';
  if(!$n||!preg_match('/^[0-9+ ()-]{7,20}$/',$ph)||!$ad||!in_array($pay,['Pay on delivery','Bank transfer'])) $err='Fill in every field with a valid phone number.';
  else try{ $db=db(); $db->beginTransaction(); $total=0; $ref='OJA'.strtoupper(bin2hex(random_bytes(3)));
    $db->prepare('INSERT INTO orders(ref,name,phone,address,payment,total) VALUES(?,?,?,?,?,0)')->execute([$ref,$n,$ph,$ad,$pay]); $oid=$db->lastInsertId();
    foreach($rows as $r){ $s=$db->prepare('SELECT * FROM products WHERE id=? FOR UPDATE'); $s->execute([$r['id']]); $p=$s->fetch();
      if(!$p||$p['stock']<$r['qty']) throw new Exception('Not enough stock for '.($p['name']??'an item').'. Update your cart.');
      $db->prepare('UPDATE products SET stock=stock-? WHERE id=?')->execute([$r['qty'],$p['id']]);
      $db->prepare('INSERT INTO order_items(order_id,product_id,name,price,qty) VALUES(?,?,?,?,?)')->execute([$oid,$p['id'],$p['name'],$p['price'],$r['qty']]); $total+=$p['price']*$r['qty']; }
    $db->prepare('UPDATE orders SET total=? WHERE id=?')->execute([$total,$oid]); $db->commit(); $_SESSION['cart']=[]; $done=$ref;
  }catch(Exception $x){ if(db()->inTransaction()) db()->rollBack(); $err=$x->getMessage(); } }
head('Checkout');
if($done): ?><h1>Order placed</h1><p>Your order reference is <b><?=e($done)?></b>. We will call you to confirm delivery.</p><a class="btn" href="index.php">Keep shopping</a>
<?php elseif(!$rows): ?><p>Your cart is empty. <a href="index.php">Browse the shop</a>.</p>
<?php else: ?><h1>Checkout</h1><?php if($err) echo '<p class="err">'.e($err).'</p>'; ?>
<form method="post" class="stack"><?=csrf()?>
<label>Full name<input name="name" required></label><label>Phone number<input name="phone" type="tel" required></label>
<label>Delivery address<input name="address" required></label>
<label>Payment<select name="payment"><option>Pay on delivery</option><option>Bank transfer</option></select></label>
<p class="total">Total: <?=naira($total)?></p><button class="btn">Place order</button></form>
<?php endif; foot();
