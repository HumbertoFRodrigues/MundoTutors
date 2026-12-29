<article class="larga pag"><nav class="migalhas"><a href="<?=url()?>">Início</a> » <?=e($p['title'])?></nav>
<div class="texto"><h1 class="tit"><?=e($p['title'])?></h1>
<?php if($p['type']==='product'&&$p['image']):?><figure><?=capa($p,800,false)?></figure><?php endif?>
<?=conteudo($p['content'])?>
<?php if($p['type']==='product'):?><p class="preco"><?=e(set('moeda','$').number_format((float)$p['price'],2,',','.'))?></p><p><a class="btn" href="<?=e(url('contacto/?assunto='.rawurlencode('Comprar: '.$p['title'])))?>">Pedir este produto</a></p><?php endif?>
<?php if($p['slug']==='contacto'): $ok=$_GET['ok']??''; if(in_array($ok,['1','erro','espera'],true)):?><p class="aviso" role="status"><?=['1'=>'Mensagem enviada. Obrigado pelo contacto!','erro'=>'Preenche o nome, um e-mail válido e a mensagem.','espera'=>'Muitos pedidos seguidos. Tenta daqui a alguns minutos.'][$ok]?></p><?php endif?>
<form class="form" method="post" action="<?=url('contacto/enviar')?>"><label>Nome<input name="nome" required maxlength="150" autocomplete="name"></label><label>E-mail<input type="email" name="email" required maxlength="190" autocomplete="email"></label><label>Assunto<input name="assunto" maxlength="250" value="<?=e(is_string($_GET['assunto']??null)?$_GET['assunto']:'')?>"></label><label>Mensagem<textarea name="mensagem" rows="7" required maxlength="5000"></textarea></label><?=carimbo()?><button class="btn">Enviar mensagem</button></form><?php endif?>
</div></article>
