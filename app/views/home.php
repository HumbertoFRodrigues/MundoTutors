<?php require_once __DIR__.'/_cartao.php'; $ns=n_slides(); $top=artigos(['n'=>$ns+2]); $lado=array_splice($top,$ns); $mundo=grupos('home_separadores'); $fil=grupos('home_filtros'); [$rec,$ha_mais]=recentes(); ?>
<h1 class="oculto"><?=e(set('nome').' – '.set('slogan'))?></h1>
<?php if(set('home_faixa')==='1'&&($fx=artigos(['n'=>6,'rand'=>(int)date('Ymd')+1,'not'=>array_column($top,'id')]))):?><div class="faixa"><div class="larga"><strong>A não perder</strong><div><?php foreach($fx as $i=>$p):?><a href="<?=lk($p)?>"<?=$i?' hidden':''?>><?=e($p['title'])?></a><?php endforeach?></div></div></div><?php endif?>
<section class="hero<?=$lado?'':' so'?>" aria-label="Destaques">
<div class="desl" data-auto="<?=set('home_auto')==='1'?1:0?>" style="--seg:<?=max(3,min(20,(int)set('home_tempo')))?>s"><div class="pista"><?php foreach($top as $i=>$p) echo c_sobre($p,'h2',$i>0)?></div>
<?php if(count($top)>1):?><div class="ctl" hidden><button data-ir="-1" aria-label="Artigo anterior"><?=icon('arrow-left')?></button><div class="pts"><?php foreach($top as $i=>$p):?><button aria-label="Destaque <?=$i+1?> de <?=count($top)?>"><i></i></button><?php endforeach?></div><button class="pau" aria-label="Parar a rotação" aria-pressed="false"><i></i></button><button data-ir="1" aria-label="Artigo seguinte"><?=icon('arrow-right')?></button></div><?php endif?></div>
<?php if($lado):?><div class="hlado"><?php foreach($lado as $p) echo c_sobre($p,'h2')?></div><?php endif?></section>
<div class="larga">
<?php if($mundo):?><section class="mundo" data-abas><div class="cabs"><?=titulo_b('Pelo *Mundo*')?><div class="fil" role="tablist" aria-label="Língua" hidden><?php $i=0; foreach($mundo as $s=>$g):?><button role="tab" id="t-<?=e($s)?>" aria-controls="m-<?=e($s)?>" aria-selected="<?=$i++?'false':'true'?>"><?=e($g['nome'])?></button><?php endforeach?></div></div>
<?php foreach($mundo as $s=>$g):?><div class="quatro" role="tabpanel" id="m-<?=e($s)?>" aria-labelledby="t-<?=e($s)?>"><?php foreach(artigos(['cat'=>$g['id'],'n'=>4]) as $p) echo c_simples($p)?></div><?php endforeach?></section><?php endif?>
<?=ad('home_meio')?>
<div class="duas"><section class="rec"><?=titulo_b('Artigos *recentes*')?>
  <?php if(count($fil)>1):?><div class="fil" aria-label="Filtrar artigos" role="group"><button data-cat="" aria-pressed="true">Tudo</button><?php foreach($fil as $s=>$g):?><button data-cat="<?=e($s)?>" aria-pressed="false"><?=e($g['nome'])?></button><?php endforeach?></div><?php endif?>
  <div class="lst" aria-live="polite"><?php foreach($rec as $p) echo c_linha($p)?></div>
  <p class="mais"><button class="btn" data-mais<?=$ha_mais?'':' hidden'?>>Carregar mais</button></p>
  <noscript><p class="mais"><?php foreach($fil as $s=>$g):?><a href="<?=e(url("category/$s/"))?>"><?=e($g['nome'])?></a> <?php endforeach?></p></noscript>
</section><?=lateral()?></div>
<?=ad('home_fundo')?>
<section class="acaso"><div class="cabs"><?=titulo_b('*Descobre* mais')?><button class="bar" data-acaso hidden><?=icon('rotate-left')?> Mostrar outros</button></div><div class="quatro"><?php foreach(acaso() as $p) echo c_simples($p)?></div></section>
</div>
