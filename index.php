<?php
if(!is_file(__DIR__.'/app/config.php')){ require __DIR__.'/app/instalar.php'; exit; }
require __DIR__.'/app/core.php';
try{ if((int)set('db_versao','1')<2) atualiza_base(); }catch(PDOException $e){ error_log($e->getMessage()); http_response_code(503); header('Retry-After: 300'); exit('Site em manutenção. Volta daqui a alguns minutos.'); }
cabecalhos();
if(bloqueio('site')){ http_response_code(403); exit('O teu acesso foi bloqueado.'); }
$path=rawurldecode(parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH) ?: '/'); $b=rawurldecode(BASE);
if($b!==''&&str_starts_with($path,$b)) $path=substr($path,strlen($b));
$r=trim($path,'/'); $post=$_SERVER['REQUEST_METHOD']==='POST';
if($r===PAINEL||str_starts_with($r,PAINEL.'/')){ require __DIR__.'/app/admin.php'; exit; }

if($r==='contacto/enviar'||$r==='newsletter'){ if(!$post) ir(url());
  $volta=$r==='newsletter'?url('?ok=news'):url('contacto/?ok=1');
  if(!humano()) ir($volta);                       // robos: finge que correu bem
  if(excedeu('form',5,10)) ir($r==='newsletter'?url('?ok=espera'):url('contacto/?ok=espera'));
  $s=fn($k,$n)=>mb_substr(trim(is_string($_POST[$k]??null)?$_POST[$k]:''),0,$n); $em=$s('email',190);
  if(!filter_var($em,FILTER_VALIDATE_EMAIL)) ir($r==='newsletter'?url('?ok=erro'):url('contacto/?ok=erro'));
  registar('form');
  if($r==='newsletter') q('INSERT IGNORE INTO subscribers(email,created_at) VALUES(?,?)',[$em,agora()]);
  else { if($s('nome',150)===''||$s('mensagem',5000)==='') ir(url('contacto/?ok=erro'));
    q('INSERT INTO messages(name,email,subject,body,ip_hash,created_at) VALUES(?,?,?,?,?,?)',[$s('nome',150),$em,$s('assunto',250),$s('mensagem',5000),ip_hash(),agora()]);
    if(set('email')) correio(set('email'),'Nova mensagem no site',"De: ".$s('nome',150)." <$em>\n\n".$s('mensagem',5000)); }
  ir($volta); }

if($r==='') ver('home',['titulo'=>'','desc'=>set('descricao'),'canon'=>'']);
// pedacos pedidos pelo app.js
if($r==='_/mais'||$r==='_/acaso'||$r==='_/procura'){ header('Content-Type: application/json; charset=utf-8'); header('X-Robots-Tag: noindex'); require_once __DIR__.'/app/views/_cartao.php'; $s=fn($k)=>is_string($_GET[$k]??null)?mb_substr(trim($_GET[$k]),0,100):'';
  if($r==='_/mais'){ [$ps,$m]=recentes($s('cat'),max(1,min(500,(int)$s('p')))); $j=['html'=>implode('',array_map('c_linha',$ps)),'mais'=>$m]; }
  elseif($r==='_/acaso') $j=['html'=>implode('',array_map('c_simples',acaso()))];
  else { $j=[]; if(mb_strlen($s('s'))>1){ $l='%'.addcslashes($s('s'),'%_\\').'%'; foreach(all('SELECT p.title,p.slug,p.image,c.name cat'.JUNTA."WHERE p.type='post' AND".publico().'AND (p.title LIKE ? OR p.content LIKE ?) ORDER BY p.title LIKE ? DESC,p.published_at DESC LIMIT 6',[$l,$l,$l]) as $p) $j[]=['t'=>$p['title'],'u'=>url($p['slug'].'/'),'i'=>$p['image']?thumb($p['image'],240):'','c'=>$p['cat']]; } }
  echo json_encode($j,JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE); exit; }
if($r==='robots.txt'){ header('Content-Type: text/plain'); echo "User-agent: *\nDisallow: ".url('?s=')."\nSitemap: ".abs_url('sitemap.xml')."\n"; exit; }
if($r==='ads.txt'){ header('Content-Type: text/plain'); echo set('ads_txt'),"\n"; exit; }
if(in_array($r,['sitemap.xml','sitemap_index.xml'])){ header('Content-Type: application/xml; charset=utf-8'); echo '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
  echo '<url><loc>'.e(abs_url()).'</loc></url>'; foreach(all("SELECT IF(type='product',CONCAT('product/',slug),slug) slug,updated_at FROM posts p WHERE".publico().'ORDER BY published_at DESC') as $p) echo '<url><loc>'.e(abs_url($p['slug'].'/')).'</loc><lastmod>'.date('Y-m-d',strtotime($p['updated_at'])).'</lastmod></url>';
  foreach(all('SELECT slug FROM categories') as $c) echo '<url><loc>'.e(abs_url('category/'.$c['slug'].'/')).'</loc></url>'; echo '</urlset>'; exit; }
if($r==='feed'){ header('Content-Type: application/rss+xml; charset=utf-8'); echo '<?xml version="1.0" encoding="UTF-8"?><rss version="2.0"><channel><title>'.e(set('nome')).'</title><link>'.e(abs_url()).'</link><description>'.e(set('slogan')).'</description>';
  foreach(artigos(['n'=>20]) as $p) echo '<item><title>'.e($p['title']).'</title><link>'.e(abs_url($p['slug'].'/')).'</link><guid>'.e(abs_url($p['slug'].'/')).'</guid><pubDate>'.date(DATE_RSS,strtotime($p['published_at'])).'</pubDate><description>'.e(resumo($p,45)).'</description></item>'; echo '</channel></rss>'; exit; }
// miniatura antiga do WordPress (foto-300x200.jpg) -> imagem original
if(preg_match('~^(?:wp-content/)?uploads/(.+)-\d+x\d+(\.\w+)$~',$r,$m)&&!str_contains($r,'..')&&(is_file(UP.$m[1].$m[2])||val('SELECT 1 FROM media WHERE old_path=?',[$m[1].$m[2]]))) ir(url('uploads/'.str_replace('%2F','/',rawurlencode($m[1].$m[2]))),301);

$pg=1; $rb=$r; if(preg_match('~^(.*?)/?page/(\d{1,5})$~',$r,$m)){ $rb=$m[1]; $pg=max(1,(int)$m[2]); }
$lista=function($o,$tit,$base,$x=[]) use($pg){ $n=10; $t=conta($o); $ps=artigos($o+['n'=>$n,'off'=>($pg-1)*$n]); if($pg>1&&!$ps) nao_encontrado();
  ver('lista',$x+['titulo'=>$tit.($pg>1?" – Página $pg":''),'h1'=>$tit,'ps'=>$ps,'total'=>$t,'pg'=>$pg,'pags'=>(int)ceil($t/$n),'link'=>$base,'canon'=>$base.($pg>1?"page/$pg/":'')]); };
if($rb==='pesquisa'){ $s=mb_substr(trim(is_string($_GET['s']??null)?$_GET['s']:''),0,100); if($s==='') ir(url()); $lista(['q'=>$s],'Resultados para: '.$s,'pesquisa/',['noindex'=>true,'qs'=>'?s='.rawurlencode($s)]); }
if(preg_match('~^(category|tag|author)/([^/]+)$~',$rb,$m)){
  if($m[1]==='category'&&($c=one('SELECT * FROM categories WHERE slug=?',[$m[2]]))) $lista(['cat'=>$c['id']],$c['name'],"category/{$c['slug']}/",['desc'=>$c['description']]);
  if($m[1]==='author'&&($u=one('SELECT * FROM users WHERE slug=?',[$m[2]]))) $lista(['user'=>$u['id']],$u['name'],"author/{$u['slug']}/");
  if($m[1]==='tag'){ foreach(q("SELECT tags FROM posts WHERE status='publish' AND tags<>''")->fetchAll(PDO::FETCH_COLUMN) as $ts) foreach(explode(',',$ts) as $t) if(slugify($t)===$m[2]) $lista(['tag'=>$t],'#'.$t,"tag/{$m[2]}/",['noindex'=>true]); }
  nao_encontrado(); }
if($r==='loja') ver('loja',['titulo'=>'Loja','canon'=>'loja/','ps'=>all('SELECT '.CAMPOS.JUNTA."WHERE p.type='product' AND".publico().'ORDER BY p.id DESC')]);
// comentarios
if($post&&$r==='comentar'){ $p=one("SELECT id,slug,title FROM posts p WHERE type='post' AND id=? AND".publico(),[(int)($_POST['post']??0)]); if(!$p||set('comentarios_on')!=='1') nao_encontrado(); $v=url($p['slug'].'/?c=');
  $s=fn($k,$n)=>mb_substr(trim(is_string($_POST[$k]??null)?$_POST[$k]:''),0,$n); if(!humano()) ir($v.'ok#comentarios'); if(excedeu('form',5,10)) ir($v.'espera#comentarios');
  if($s('nome',80)===''||mb_strlen($s('texto',2000))<2||!filter_var($s('email',190),FILTER_VALIDATE_EMAIL)) ir($v.'erro#comentarios'); registar('form');
  q('INSERT INTO comments(post_id,name,email,body,status,ip_hash,created_at) VALUES(?,?,?,?,?,?,?)',[$p['id'],$s('nome',80),$s('email',190),$s('texto',2000),preg_match_all('~https?://~i',$s('texto',2000))>2?'spam':'pending',ip_hash(),agora()]); ir($v.'ok#comentarios'); }
// imagem que passou a WebP: o endereco antigo continua a funcionar
if(preg_match('~^(?:wp-content/)?uploads/(.+)$~',$r,$m)&&($n=val('SELECT path FROM media WHERE old_path=?',[$m[1]]))) ir(url('uploads/'.str_replace('%2F','/',rawurlencode($n))),301);
$slug=preg_replace('~^produc?to?/~','',$r); $admin=false;
if(isset($_GET['ver'])&&isset($_COOKIE['mt_admin'])){ session_name('mt_admin'); session_start(['read_and_close'=>true]); $admin=!empty($_SESSION['uid']); }
$p=$admin?one('SELECT '.CAMPOS.JUNTA.'WHERE p.id=?',[(int)$_GET['ver']]):one('SELECT '.CAMPOS.JUNTA.'WHERE p.slug=? AND'.publico(),[$slug]);
if($p&&!$admin&&!$post&&!preg_match('~bot|crawl|spider|slurp|preview|curl|facebookexternal~i',$_SERVER['HTTP_USER_AGENT']??'bot')) q('INSERT INTO visits VALUES(?,?,1) ON DUPLICATE KEY UPDATE n=n+1',[date('Y-m-d'),$p['id']]);
if($p){ $can=($p['type']==='product'?'product/':'').$p['slug'].'/'; if(!$admin&&$path!=='/'.$can) ir(url($can),301);
  ver($p['type']==='post'?'artigo':'pagina',['titulo'=>$p['seo_title']?:$p['title'],'desc'=>$p['seo_desc']?:resumo($p,28),'canon'=>$can,'p'=>$p,'og'=>$p['image'],'noindex'=>$admin]); }
if($x=one('SELECT * FROM redirects WHERE origin=?',[$r])){ if($x['code']==410) ver('404',['titulo'=>'Conteúdo removido','noindex'=>true],410); ir(preg_match('~^https?:~',$x['target'])?$x['target']:url($x['target']),(int)$x['code']); }
nao_encontrado();
