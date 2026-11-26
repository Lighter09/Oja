<?php require 'lib.php';
$q=trim($_GET['q']??''); $cat=$_GET['cat']??''; $sort=$_GET['sort']??'new';
$order=['new'=>'id DESC','lo'=>'price ASC','hi'=>'price DESC','az'=>'name ASC'][$sort]??'id DESC';
$w=['1=1']; $a=[];
if($q!==''){ $w[]='(name LIKE ? OR description LIKE ?)'; $a[]="%$q%"; $a[]="%$q%"; }
if($cat!==''){ $w[]='category=?'; $a[]=$cat; }
$s=db()->prepare('SELECT * FROM products WHERE '.implode(' AND ',$w)." ORDER BY $order"); $s->execute($a); $ps=$s->fetchAll();
$cats=db()->query('SELECT DISTINCT category FROM products ORDER BY category')->fetchAll(PDO::FETCH_COLUMN);
head('Shop'); ?>
<h1>Everything worth buying, one market.</h1>
<form class="filters" method="get">
<input name="q" value="<?=e($q)?>" placeholder="Search products" aria-label="Search">
<select name="cat" aria-label="Category"><option value="">All categories</option><?php foreach($cats as $c): ?><option <?=$c===$cat?'selected':''?>><?=e($c)?></option><?php endforeach; ?></select>
<select name="sort" aria-label="Sort"><?php foreach(['new'=>'Newest','lo'=>'Price: low to high','hi'=>'Price: high to low','az'=>'Name: A to Z'] as $k=>$v): ?><option value="<?=$k?>" <?=$k===$sort?'selected':''?>><?=$v?></option><?php endforeach; ?></select>
<button>Search</button></form>
<p class="note"><?=count($ps)?> products</p>
<div class="grid"><?php foreach($ps as $p): ?>
<article class="card"><div class="pic"><?=e($p['emoji'])?></div><div class="info"><span class="note"><?=e($p['category'])?></span><h3><?=e($p['name'])?></h3><p class="note"><?=e($p['description'])?></p><b><?=naira($p['price'])?></b>
<form method="post" action="cart.php"><?=csrf()?><input type="hidden" name="do" value="add"><input type="hidden" name="id" value="<?=$p['id']?>"><button <?=$p['stock']<1?'disabled':''?>><?=$p['stock']<1?'Out of stock':'Add to cart'?></button></form></div></article>
<?php endforeach; if(!$ps) echo '<p>No products found. Try another word or category.</p>'; ?></div>
<?php foot();
