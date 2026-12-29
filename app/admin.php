<?php
require __DIR__.'/admin/ui.php'; cabecalhos(true); header('Cache-Control: no-store'); header('X-Robots-Tag: noindex');
$sg=!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off'; ini_set('session.use_strict_mode','1'); ini_set('session.use_only_cookies','1'); ini_set('session.gc_maxlifetime','43200'); session_name('mt_admin');
session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>$sg,'path'=>BASE.'/']); session_start();
$_SESSION['t'] ??= bin2hex(random_bytes(20)); $sec=trim(substr($r,strlen(PAINEL)),'/'); $msg=$_SESSION['msg']??null; unset($_SESSION['msg']); $EU=null;
$in=fn($k,$d='')=>is_string($_POST[$k]??null)?trim($_POST[$k]):$d; $gt=fn($k,$d='')=>is_string($_GET[$k]??null)?trim($_GET[$k]):$d;
$vai=function($s,$m='',$tp='ok',$q=[]){ if($m) $_SESSION['msg']=[$m,$tp]; ir(au($s,$q)); };
$js=function($d,$c=200){ http_response_code($c); header('Content-Type: application/json'); echo json_encode($d,JSON_UNESCAPED_UNICODE); exit; };
if($post&&!hash_equals($_SESSION['t'],$in('t'))){ if(!empty($_SERVER['HTTP_X_AJAX'])) $js(['erro'=>'A sessão expirou ou o ficheiro é maior do que o servidor permite.'],403); http_response_code(403); base_html('Sessão expirada','<main class="cent"><h1>Sessão expirada</h1><p>Volta atrás, atualiza a página e tenta de novo.</p>'.lk2(au(),'Voltar ao painel').'</main>','so'); }
if(!empty($_SESSION['uid'])){ $n=time();
  if($n-($_SESSION['visto']??0)>3600||$n-($_SESSION['inicio']??0)>43200){ $_SESSION=['t'=>$_SESSION['t'],'msg2'=>'A sessão terminou por segurança. Entra de novo.']; }
  else { $EU=one('SELECT * FROM users WHERE id=? AND login IS NOT NULL',[$_SESSION['uid']]); if(!$EU||!hash_equals($_SESSION['marca']??'',hash('sha256',$EU['pass']))){ $EU=null; $_SESSION=['t'=>$_SESSION['t']]; } else $_SESSION['visto']=$n; } }
if(!$EU){ if(!empty($_SERVER['HTTP_X_AJAX'])&&$sec!=='pergunta') $js(['erro'=>'A sessão terminou. Entra de novo.'],401); require __DIR__.'/admin/entrar.php'; exit; }
if($sec==='sair'){ if($post){ auditar('saiu'); $_SESSION=[]; session_destroy(); } ir(au()); }
if(random_int(1,50)===1) lixo_limpa();
$g=explode('/',$sec)[0]; $mapa=[''=>'inicio','artigos'=>'conteudo','paginas'=>'conteudo','loja'=>'conteudo','categorias'=>'conteudo','ficheiros'=>'ficheiros','comentarios'=>'publico','mensagens'=>'publico','subscritores'=>'publico','anuncios'=>'site','definicoes'=>'site','conta'=>'site','seguranca'=>'sistema','lixeira'=>'sistema','copias'=>'sistema'];
if(isset($mapa[$g])) require __DIR__.'/admin/'.$mapa[$g].'.php';
$vai('','Essa página não existe.','er');
