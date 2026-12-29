<?php require_once __DIR__.'/_cartao.php'; $top=artigos(['n'=>3]); $ids=array_column($top,'id'); ?>
<h1 class="oculto"><?=e(set('nome').' – '.set('slogan'))?></h1>
<section class="hero"><?php foreach($top as $p) echo c_sobre($p,'h2',false)?></section>
<div class="larga">
<div class="tres"><?=destaque(2,'*En Road map*').destaque(28,'*Pt Roteiro*').destaque(3,'*Es Mapa vial*')?></div>
<?=ad('home_meio')?>
<div class="duas"><div>
  <?=titulo_b('Latest *In Tech*')?><?php foreach(artigos(['cat'=>5,'n'=>2]) as $p) echo c_linha($p)?>
  <?php foreach(artigos(['cat'=>10,'n'=>1,'not'=>$ids]) as $p) echo c_sobre($p,'h3')?>
  <?php foreach(artigos(['cat'=>1,'n'=>5]) as $p) echo c_linha($p)?>
  <p class="mais"><a class="btn" href="<?=url('category/mundo-tutors/')?>">Ver mais artigos</a></p>
</div><?=lateral()?></div>
<?=ad('home_fundo')?>
<?=titulo_b('*Tech* Insights')?><div class="quatro"><?php foreach(artigos(['cat'=>10,'n'=>4,'rand'=>true]) as $p):?><article class="gra"><?=c_foto($p,480)?><h3><a href="<?=lk($p)?>"><?=e($p['title'])?></a></h3><?=c_meta($p,false)?></article><?php endforeach?></div>
</div>
