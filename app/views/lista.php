<?php require_once __DIR__.'/_cartao.php'; $qs=$qs??''; $lp=fn($n)=>e(url($link.($n>1?"page/$n/":'')).$qs); ?>
<div class="larga pag"><nav class="migalhas"><a href="<?=url()?>">Início</a> » <?=e($h1)?></nav>
<div class="duas"><div><h1 class="tb"><span><b><?=e($h1)?></b></span></h1><?php if(!empty($desc)):?><p><?=e($desc)?></p><?php endif?>
<?php if(!$ps):?><p>Não encontrámos artigos. Experimenta outras palavras.</p><?php endif?>
<?php foreach($ps as $i=>$p){ echo c_linha($p); if($i===3) echo ad('lista'); }?>
<?php if($pags>1):?><nav class="paginas" aria-label="Páginas"><?php if($pg>1):?><a href="<?=$lp($pg-1)?>">Anterior</a><?php endif?><?php for($n=1;$n<=$pags;$n++) if($n===1||$n===$pags||abs($n-$pg)<3) echo $n===$pg?"<span aria-current=\"page\">$n</span>":"<a href=\"{$lp($n)}\">$n</a>"?><?php if($pg<$pags):?><a href="<?=$lp($pg+1)?>">Seguinte</a><?php endif?></nav><?php endif?>
</div><?=lateral()?></div></div>
