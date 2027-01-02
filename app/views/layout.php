<?php $nome=set('nome'); $t=!empty($titulo)?"$titulo - $nome":$nome.' - '.set('slogan'); $can=isset($canon)?abs_url($canon):null; $img=!empty($og)&&is_file(UP.$og)?abs_url('uploads/'.str_replace('%2F','/',rawurlencode($og))):abs_url('assets/logo.png'); $art=isset($p)&&$p['type']==='post'; ?>
<!doctype html>
<html lang="pt-PT">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e($t)?></title>
<?php if(!empty($desc)):?><meta name="description" content="<?=e($desc)?>"><?php endif?>
<?php if(!empty($noindex)):?><meta name="robots" content="noindex,follow"><?php elseif($can):?><link rel="canonical" href="<?=e($can)?>"><?php endif?>
<meta property="og:site_name" content="<?=e($nome)?>"><meta property="og:title" content="<?=e($titulo?:$nome)?>"><meta property="og:type" content="<?=$art?'article':'website'?>"><meta property="og:image" content="<?=e($img)?>">
<?php if($can):?><meta property="og:url" content="<?=e($can)?>"><?php endif?><?php if(!empty($desc)):?><meta property="og:description" content="<?=e($desc)?>"><?php endif?>
<meta name="twitter:card" content="summary_large_image"><meta name="theme-color" content="#fa5005">
<link rel="icon" href="<?=asset('icone.png')?>"><link rel="alternate" type="application/rss+xml" title="<?=e($nome)?>" href="<?=url('feed/')?>">
<link rel="preload" href="<?=url('assets/fonts/poppins-latin-400.woff2')?>" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?=asset('style.css')?>">
<script>try{var t=localStorage.getItem('tema');if(t)document.documentElement.dataset.tema=t}catch(e){}</script>
<?php if($art):?><script type="application/ld+json"><?=json_encode(['@context'=>'https://schema.org','@type'=>'Article','headline'=>$p['title'],'image'=>$img,'datePublished'=>date('c',strtotime($p['published_at'])),'dateModified'=>date('c',strtotime($p['updated_at'])),'author'=>['@type'=>'Person','name'=>$p['author']],'publisher'=>['@type'=>'Organization','name'=>$nome,'logo'=>['@type'=>'ImageObject','url'=>abs_url('assets/logo.png')]],'mainEntityOfPage'=>$can],JSON_UNESCAPED_UNICODE|JSON_HEX_TAG)?></script><?php endif?>
<?php if(cfg('ambiente')==='producao'&&($ca=adsense_id())):?><script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=<?=e($ca)?>" crossorigin="anonymous"></script><?php endif?>
</head>
<body<?=set('animacoes')==='1'?' data-anima':''?> data-base="<?=e(url())?>">
<a class="salta" href="#conteudo">Saltar para o conteúdo</a>
<div class="topo"><div class="larga">
  <nav aria-label="Ligações úteis"><?php foreach(menu('menu_topo') as $m):?><a href="<?=e($m['url'])?>"><?=icon($m['icon']).e($m['nome'])?></a><?php endforeach?></nav>
  <div class="acoes"><?php foreach(array_slice(redes(),0,3) as $s):?><a href="<?=e($s['url'])?>" rel="noopener" target="_blank" aria-label="<?=e($s['nome'])?>"><?=icon($s['icon'])?></a><?php endforeach?>
  <button data-tema-btn aria-label="Mudar entre claro e escuro"><?=icon('moon')?></button><button data-abre="busca" aria-label="Pesquisar"><?=icon('magnifying-glass')?></button></div>
</div></div>
<header class="cab"><div class="larga">
  <button class="ham" data-abre="gaveta" aria-label="Abrir menu"><i></i><i></i><i></i></button>
  <a class="logo" href="<?=url()?>"><img src="<?=asset('logo.png')?>" alt="<?=e($nome)?>" width="860" height="162"></a>
  <a class="btn-inscrever" href="<?=e(set('botao_url'))?>" target="_blank" rel="noopener"><?=e(set('botao_texto'))?></a>
  <button class="lupa" data-abre="busca" aria-label="Pesquisar"><?=icon('magnifying-glass')?></button>
</div>
<nav class="nav" aria-label="Menu principal"><ul><?php foreach(menu('menu_principal') as $m):?><li><a href="<?=e($m['url'])?>"><?=icon($m['icon']).e($m['nome']).($m['sub']?icon('chevron-down'):'')?></a><?php if($m['sub']):?><ul><?php foreach($m['sub'] as $s):?><li><a href="<?=e($s['url'])?>"><?=e($s['nome'])?></a></li><?php endforeach?></ul><?php endif?></li><?php endforeach?></ul></nav></header>
<?php $ok=$_GET['ok']??''; if(in_array($ok,['news','erro','espera'],true)&&$view==='home'):?><p class="aviso" role="status"><?=['news'=>'Subscrição feita. Obrigado!','erro'=>'E-mail inválido. Tenta de novo.','espera'=>'Muitos pedidos seguidos. Tenta daqui a alguns minutos.'][$ok]?></p><?php endif?>
<?php if($view!=='pagina') echo ad('topo')?>
<main id="conteudo"><?=$corpo?></main>
<?=ad('rodape')?>
<footer class="rod"><div class="larga">
  <div class="redes"><?php foreach(array_slice(redes(),0,5) as $s):?><a href="<?=e($s['url'])?>" target="_blank" rel="noopener"><?=icon($s['icon']).e($s['nome'])?></a><?php endforeach?></div>
  <nav aria-label="Rodapé"><?php foreach(menu('menu_rodape') as $m):?><a href="<?=e($m['url'])?>"><?=e($m['nome'])?></a><?php endforeach?></nav>
  <p>Criado por <a href="<?=e(set('autor_url'))?>"><strong><?=e(set('autor_nome'))?></strong></a> · Copyright © 2016 - <?=date('Y')?></p>
</div></footer>
<dialog id="gaveta" class="gaveta"><button data-fecha aria-label="Fechar"><?=icon('xmark')?></button><a class="logo" href="<?=url()?>"><img src="<?=asset('logo.png')?>" alt="" width="860" height="162"></a>
  <ul><?php foreach(menu('menu_principal') as $m):?><li><a href="<?=e($m['url'])?>"><?=icon($m['icon']).e($m['nome'])?></a><?php if($m['sub']):?><ul><?php foreach($m['sub'] as $s):?><li><a href="<?=e($s['url'])?>"><?=e($s['nome'])?></a></li><?php endforeach?></ul><?php endif?></li><?php endforeach?></ul>
  <form class="news" method="post" action="<?=url('newsletter')?>"><strong>Subscrever para atualizações</strong><p>Recebe as últimas notícias do Mundo Tutors.</p><input type="email" name="email" required placeholder="O teu e-mail" aria-label="E-mail"><?=carimbo()?><label><input type="checkbox" required> Aceito a <a href="<?=url('politicas-de-privacidade/')?>">Política de Privacidade</a></label><button class="btn">Inscrever-se</button></form>
</dialog>
<dialog id="busca" class="busca"><button data-fecha aria-label="Fechar"><?=icon('xmark')?></button><form action="<?=url('pesquisa/')?>"><input type="search" name="s" required placeholder="Pesquisar…" aria-label="Pesquisar" autocomplete="off" autofocus><button class="btn">Pesquisar</button></form><div class="sug" aria-live="polite"></div></dialog>
<button class="cima" aria-label="Voltar ao topo" hidden><?=icon('arrow-up')?></button>
<?php if(cfg('ambiente')==='producao'&&set('adblock_on')==='1'&&anuncios()):?><div class="adblock adsbox ad-banner" data-isca></div><div class="bloq" hidden role="status"><p><?=e(set('adblock_texto'))?></p><button class="btn">Entendi</button></div><?php endif?>
<script src="<?=asset('app.js')?>" defer></script>
</body></html>
