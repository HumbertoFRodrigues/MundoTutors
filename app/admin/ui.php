<?php
function au($s='',$q=[]){ return url(PAINEL.($s!==''?"/$s":'')).($q?'?'.http_build_query($q):''); }
function tk(){ return '<input type="hidden" name="t" value="'.$_SESSION['t'].'">'; }
function bt($n,$ic='',$cl='bp',$x=''){ return "<button class=\"bt $cl\" $x>".($ic?icon($ic):'')."<span>$n</span></button>"; }
function lk2($h,$n,$ic='',$cl='bp',$x=''){ return '<a class="bt '.$cl.'" href="'.e($h).'" '.$x.'>'.($ic?icon($ic):'')."<span>$n</span></a>"; }
function etq($n,$c=''){ return "<span class=\"etq $c\">$n</span>"; }
function campo($rot,$html,$aj=''){ return "<label class=\"cp\"><span>$rot</span>$html".($aj?"<small>$aj</small>":'').'</label>'; }
function inp($k,$v='',$x=''){ return "<input name=\"$k\" value=\"".e($v)."\" $x>"; }
function liga($k,$on,$rot,$aj=''){ return "<label class=\"lig\"><input type=\"checkbox\" name=\"$k\"".($on?' checked':'')."><i></i><span>$rot".($aj?"<small>$aj</small>":'').'</span></label>'; }
function accao($s,$campos,$rot,$ic,$cl='bi',$conf=''){ $o='<form method="post" action="'.e(au($s)).'"'.($conf?' data-conf="'.e($conf).'"':'').'>'.tk(); foreach($campos as $k=>$v) $o.="<input type=\"hidden\" name=\"$k\" value=\"".e($v).'">'; return $o.'<button class="bt '.$cl.'" title="'.$rot.'"'.(str_contains($cl,'bi')?" aria-label=\"$rot\">".icon($ic):'>'.icon($ic)."<span>$rot</span>").'</button></form>'; }
function cartao($t,$c,$ac='',$cl=''){ return "<section class=\"cx $cl\">".($t?"<header><h2>$t</h2>$ac</header>":'').$c.'</section>'; }
function vazio($t,$ic='folder-open'){ return '<div class="vz">'.icon($ic)."<p>$t</p></div>"; }
function paginas($s,$q,$pg,$tot,$n){ $u=(int)ceil($tot/$n); if($u<2) return ''; $o='<nav class="pgs" aria-label="Páginas">'; for($i=1;$i<=$u;$i++) if($i===1||$i===$u||abs($i-$pg)<3) $o.=$i===$pg?"<b aria-current=\"page\">$i</b>":'<a href="'.e(au($s,$q+['p'=>$i]))."\">$i</a>"; return $o.'</nav>'; }
function ha($d){ $s=time()-strtotime($d); return $s<60?'agora':($s<3600?'há '.intdiv($s,60).' min':($s<86400?'há '.intdiv($s,3600).' h':($s<604800?'há '.intdiv($s,86400).' d':date('d/m/Y',strtotime($d))))); }
function base_html($t,$corpo,$cl=''){ $a='<!doctype html><html lang="pt-PT"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>'.e($t).' · Mundo Tutors</title><link rel="icon" href="'.asset('icone.png').'"><script src="'.asset('admin-tema.js').'"></script><link rel="stylesheet" href="'.asset('admin.css')."\"></head><body class=\"$cl\">"; echo $a.$corpo.'<script src="'.asset('admin.js').'" defer></script></body></html>'; exit; }
function painel($t,$c,$sub='',$ac=''){ global $EU,$sec,$msg; $g=explode('/',$sec)[0];
  $n=['Conteúdo'=>['artigos'=>['Artigos','newspaper'],'paginas'=>['Páginas','file-lines'],'categorias'=>['Categorias','tags'],'ficheiros'=>['Ficheiros','folder-open'],'loja'=>['Loja','store']],
   'Público'=>['comentarios'=>['Comentários','comments',val("SELECT COUNT(*) FROM comments WHERE status='pending'")],'mensagens'=>['Mensagens','envelope',val('SELECT COUNT(*) FROM messages WHERE is_read=0')],'subscritores'=>['Subscritores','users']],
   'Site'=>['anuncios'=>['Anúncios','rectangle-ad'],'definicoes'=>['Definições','gear']],
   'Sistema'=>['seguranca'=>['Segurança','shield-halved'],'lixeira'=>['Lixeira','trash-can'],'copias'=>['Cópias','database']]];
  $o='<a class="salta" href="#c">Saltar para o conteúdo</a><aside class="lado" id="lado"><a class="marca" href="'.au().'"><img src="'.asset('logo.png').'" alt="Mundo Tutors"></a><nav><a href="'.au().'"'.($g===''?' aria-current="page"':'').'>'.icon('gauge-high').'<span>Painel</span></a>';
  foreach($n as $gr=>$is){ $o.="<h3>$gr</h3>"; foreach($is as $k=>$i) $o.='<a href="'.au($k).'"'.($g===$k?' aria-current="page"':'').'>'.icon($i[1])."<span>$i[0]</span>".(!empty($i[2])?"<b>$i[2]</b>":'').'</a>'; }
  $ft=$EU['photo']?'<img src="'.e(thumb($EU['photo'],240)).'" alt="">':'<b>'.e(mb_substr($EU['name'],0,1)).'</b>';
  $o.='</nav></aside><div class="tudo"><header class="barra"><button class="bt bi so-tm" data-menu aria-label="Abrir menu">'.icon('bars').'</button><form class="proc" action="'.au('artigos').'">'.icon('magnifying-glass').'<input type="search" name="s" placeholder="Procurar artigos" aria-label="Procurar artigos"></form><div class="dir">'.lk2(url(),'Ver site','arrow-up-right-from-square','bs','target="_blank"').'<button class="bt bi" data-tema aria-label="Mudar entre claro e escuro">'.icon('circle-half-stroke').'</button><details class="eu"><summary aria-label="A minha conta">'.$ft.'</summary><div><strong>'.e($EU['name']).'</strong><small>'.e($EU['email']).'</small><a href="'.au('conta').'">'.icon('user').' A minha conta</a><form method="post" action="'.au('sair').'">'.tk().'<button>'.icon('right-from-bracket').' Sair</button></form></div></details></div></header><main id="c">';
  if($msg) $o.='<p class="av '.($msg[1]??'ok').'" role="status">'.icon(($msg[1]??'ok')==='ok'?'check':'triangle-exclamation').'<span>'.e($msg[0]).'</span></p>';
  if($EU['pass_temp']&&$g!=='conta') $o.='<p class="av er">'.icon('triangle-exclamation').'<span>Ainda usas a palavra-passe temporária. <a href="'.au('conta').'">Muda-a agora</a>.</span></p>';
  base_html($t,$o."<div class=\"cab\"><div><h1>$t</h1>".($sub?"<p>$sub</p>":'')."</div><div class=\"acs\">$ac</div></div>$c</main></div>"); }
