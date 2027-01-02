<?php
$CFG = require __DIR__.'/config.php';
date_default_timezone_set($CFG['fuso']);
define('PAINEL', trim($CFG['painel'] ?? 'admin','/') ?: 'admin'); // endereco do painel
const ROOT = __DIR__.'/..';
const UP = ROOT.'/uploads/';
ini_set('display_errors', $CFG['ambiente']==='local' ? '1' : '0');
define('BASE', PHP_SAPI==='cli' ? '' : implode('/', array_map('rawurlencode', explode('/', rtrim(str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME'])),'/')))));

function cfg($k){ global $CFG; return $CFG[$k] ?? null; }
function db(){ static $d; return $d ??= new PDO('mysql:host='.cfg('db_host').';dbname='.cfg('db_nome').';charset=utf8mb4', cfg('db_user'), cfg('db_senha'),
  [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES=>false]); }
function q($sql,$p=[]){ $s=db()->prepare($sql); $s->execute($p); return $s; }
function all($sql,$p=[]){ return q($sql,$p)->fetchAll(); }
function one($sql,$p=[]){ return q($sql,$p)->fetch() ?: null; }
function val($sql,$p=[]){ return q($sql,$p)->fetchColumn(); }
function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function url($p=''){ return BASE.'/'.ltrim($p,'/'); }
function origin(){ static $o; if($o!==null) return $o;
  if(cfg('site_url')) return $o=rtrim(cfg('site_url'),'/');
  $h=preg_replace('~[^A-Za-z0-9.:\-\[\]]~','',$_SERVER['HTTP_HOST'] ?? 'localhost');
  return $o=(!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off'?'https':'http').'://'.$h.BASE; }
function abs_url($p=''){ return origin().'/'.ltrim($p,'/'); }
function asset($f){ return url("assets/$f").'?v='.@filemtime(ROOT."/assets/$f"); }
/** Valores usados enquanto a opcao nao for gravada no painel. */
const PADRAO = ['home_faixa'=>'1','home_auto'=>'1','animacoes'=>'1','home_slides'=>'5','home_tempo'=>'6',
  'home_separadores'=>"Português | entretenimento\nEspañol | entretenimiento\nEnglish | entertainment",
  'home_filtros'=>"Tecnologia | tech\nApps | apps\nTutoriais | tutorial\nMundo Tutors | mundo-tutors"];
function set($k,$def=''){ static $s; $s ??= q('SELECT k,v FROM settings')->fetchAll(PDO::FETCH_KEY_PAIR); return $s[$k] ?? ($def!==''?$def:(PADRAO[$k] ?? '')); }
function icon($n){ static $c=[]; return $c[$n] ??= (preg_match('~^[a-z-]+$~',$n)&&is_file($f=ROOT."/assets/icons/$n.svg"))
  ? str_replace('<svg ','<svg class="i" fill="currentColor" aria-hidden="true" ',preg_replace('~<!--.*?-->~s','',file_get_contents($f))) : ''; }
function data_pt($d){ $m=['Janeiro','Fevereiro','Março','Abril','Maio','Junho','Julho','Agosto','Setembro','Outubro','Novembro','Dezembro']; $t=strtotime($d); return date('j',$t).' de '.$m[date('n',$t)-1].', '.date('Y',$t); }
function slugify($s){ if(function_exists('transliterator_transliterate')) $s=transliterator_transliterate('Any-Latin; Latin-ASCII; Lower()',$s); else $s=strtolower(iconv('UTF-8','ASCII//TRANSLIT//IGNORE',$s)); return substr(trim(preg_replace('~[^a-z0-9]+~','-',$s),'-'),0,180); }
function texto($h){ return trim(preg_replace('~\s+~u',' ',preg_replace('~https?://\S+~','',html_entity_decode(strip_tags(preg_replace(['~<(script|style|figcaption)\b.*?</\1>~is','~<(/p|br|/h\d|/li)[^>]*>~i'],['',' $0'],(string)$h)),ENT_QUOTES,'UTF-8')))); }
function resumo($p,$n=18){ $w=explode(' ',texto($p['excerpt'] ?: $p['content'])); return implode(' ',array_slice($w,0,$n)).(count($w)>$n?'…':''); }
function minutos($p){ return max(1,(int)round(count(explode(' ',texto($p['content'])))/200)); }
function conteudo($h){ return str_replace('{{base}}',BASE,(string)$h); }
function agora(){ return date('Y-m-d H:i:s'); }
/** Devolve true se este IP ja fez $max pedidos deste tipo nos ultimos $min minutos. */
function excedeu($kind,$max,$min){ return val('SELECT COUNT(*) FROM attempts WHERE kind=? AND ip_hash=? AND created_at>?',[$kind,ip_hash(),date('Y-m-d H:i:s',time()-$min*60)])>=$max; }
function registar($kind){ q('INSERT INTO attempts(kind,ip_hash,created_at) VALUES(?,?,?)',[$kind,ip_hash(),agora()]); q('DELETE FROM attempts WHERE created_at<?',[date('Y-m-d H:i:s',time()-86400)]); }

/* ---------- artigos ---------- */
const CAMPOS = "p.*,c.name cat_name,c.slug cat_slug,u.name author,u.slug author_slug";
const JUNTA = " FROM posts p LEFT JOIN categories c ON c.id=p.category_id LEFT JOIN users u ON u.id=p.user_id ";
const PUBLICO = " p.status='publish' AND p.published_at<=NOW_ ";
function publico(){ return str_replace('NOW_',db()->quote(agora()),PUBLICO); }
function filtro($o){ $w="p.type='post' AND".publico(); $a=[];
  if(!empty($o['cat'])){ $w.=' AND EXISTS(SELECT 1 FROM post_category x WHERE x.post_id=p.id AND x.category_id=?)'; $a[]=$o['cat']; }
  if(!empty($o['cats'])) $w.=' AND EXISTS(SELECT 1 FROM post_category x WHERE x.post_id=p.id AND x.category_id IN('.implode(',',array_map('intval',$o['cats'])).'))';
  if(!empty($o['user'])){ $w.=' AND p.user_id=?'; $a[]=$o['user']; }
  if(!empty($o['tag'])){ $w.=' AND FIND_IN_SET(?,p.tags)'; $a[]=$o['tag']; }
  if(isset($o['q'])){ $l='%'.addcslashes($o['q'],'%_\\').'%'; $w.=' AND (p.title LIKE ? OR p.content LIKE ?)'; array_push($a,$l,$l); }
  if(!empty($o['not'])) $w.=' AND p.id NOT IN('.implode(',',array_map('intval',$o['not'])).')';
  return [$w,$a]; }
function artigos($o=[]){ [$w,$a]=filtro($o); $n=(int)($o['n'] ?? 10); $of=(int)($o['off'] ?? 0);
  return all('SELECT '.CAMPOS.JUNTA."WHERE $w ORDER BY ".(!empty($o['rand'])?'RAND('.(is_int($o['rand'])?$o['rand']:'').')':'p.published_at DESC,p.id DESC')." LIMIT $of,$n",$a); }
function conta($o=[]){ [$w,$a]=filtro($o); return (int)val('SELECT COUNT(*)'.JUNTA."WHERE $w",$a); }

/* ---------- pagina inicial ---------- */
/** Le linhas "Nome | slug" e devolve so as categorias que existem. */
function grupos($k){ $r=[]; foreach(preg_split('~\R~',set($k)) as $l){ $x=array_map('trim',explode('|',$l)); if(count($x)>1&&($id=val('SELECT id FROM categories WHERE slug=?',[$x[1]]))) $r[$x[1]]=['nome'=>$x[0],'id'=>(int)$id]; } return $r; }
function n_slides(){ return max(1,min(8,(int)set('home_slides'))); }
const POR_VEZ = 8;
/** Lista da pagina inicial: sem categoria junta todas as dos filtros e salta o que ja esta no destaque. */
function recentes($slug='',$pg=1){ $g=grupos('home_filtros'); $o=$slug!==''&&isset($g[$slug])?['cat'=>$g[$slug]['id']]:['cats'=>array_column($g,'id'),'not'=>array_column(artigos(['n'=>n_slides()+2]),'id')];
  $ps=artigos($o+['n'=>POR_VEZ+1,'off'=>($pg-1)*POR_VEZ]); return [array_slice($ps,0,POR_VEZ),count($ps)>POR_VEZ]; }
function acaso($n=4){ return artigos(['not'=>array_column(artigos(['n'=>n_slides()+2]),'id'),'cats'=>array_column(grupos('home_filtros'),'id'),'n'=>$n,'rand'=>true]); }
/** Os mais vistos nos ultimos 30 dias. Com menos de 100 visitas no total, devolve uma escolha que muda todos os dias. */
function mais_lidos($n=5){ $de=date('Y-m-d',time()-30*86400); $ps=(int)val('SELECT SUM(n) FROM visits WHERE day>=?',[$de])<100?[]:all('SELECT '.CAMPOS.JUNTA."JOIN (SELECT post_id,SUM(n) t FROM visits WHERE day>=? GROUP BY post_id) v ON v.post_id=p.id WHERE p.type='post' AND".publico()."ORDER BY v.t DESC,p.published_at DESC LIMIT $n",[$de]);
  return count($ps)>=$n?['*Mais lidos*',$ps]:['*Escolhas* do dia',artigos(['n'=>$n,'rand'=>(int)date('Ymd')])]; }

/* ---------- imagens ---------- */
function thumb($path,$w){ if(!$path) return ''; $path=ltrim($path,'/'); $enc=fn($p)=>url('uploads/'.implode('/',array_map('rawurlencode',explode('/',$p))));
  $dst="_t/$w/$path.webp"; if(is_file(UP.$dst)) return $enc($dst);
  $src=UP.$path; if(str_contains($path,'..')||!is_file($src)||!function_exists('imagewebp')) return $enc($path);
  $i=@getimagesize($src); if(!$i||$i[0]*$i[1]>40e6) return $enc($path);
  $im=@imagecreatefromstring(file_get_contents($src)); if(!$im) return $enc($path);
  imagepalettetotruecolor($im); imagealphablending($im,false); imagesavealpha($im,true);
  if($i[0]>$w) $im=imagescale($im,$w,-1,IMG_BICUBIC);
  @mkdir(dirname(UP.$dst),0755,true); // escreve a parte e so depois publica: dois visitantes ao mesmo tempo nunca recebem meia imagem
  $tmp=UP.$dst.'.'.bin2hex(random_bytes(4)); if(!@imagewebp($im,$tmp,80)){ @unlink($tmp); return $enc($path); }
  if(!@rename($tmp,UP.$dst)) @unlink($tmp); return is_file(UP.$dst)?$enc($dst):$enc($path); }
function capa($p,$w,$lazy=true,$sizes=''){ if(!$p['image']) return '<span class="semimg">'.icon('layer-group').'</span>';
  $s=$w>=800?' srcset="'.e(thumb($p['image'],480)).' 480w, '.e(thumb($p['image'],$w)).' '.$w.'w" sizes="'.e($sizes?:'100vw').'"':'';
  return '<img src="'.e(thumb($p['image'],$w)).'"'.$s.' alt="'.e($p['title']).'"'.($lazy?' loading="lazy"':' fetchpriority="high"').' decoding="async">'; }

/* ---------- anuncios ---------- */
function anuncios(){ static $a; if($a===null){ $a=[]; if(set('ads_on','1')==='1') foreach(all('SELECT * FROM ads WHERE active=1') as $r) if(trim((string)$r['code'])!=='') $a[$r['slot']]=$r; } return $a; }
/** Espaco reservado: a altura fica guardada antes de o anuncio carregar, por isso o texto nao salta. */
function ad($slot){ $a=anuncios()[$slot] ?? null; if(!$a) return '';
  $st="--w:{$a['width']}px;--h:{$a['height']}px;--hm:{$a['height_m']}px";
  $o='<aside class="ad ad-'.e($a['device']).'" data-slot="'.e($slot).'" style="'.$st.'" aria-label="Publicidade"><small>Publicidade</small><div class="ad-in"';
  if(cfg('ambiente')==='local') return $o.'><div class="ad-demo">'.e($a['name'])."<br>{$a['width']} × {$a['height']}</div></div></aside>";
  $code=preg_replace('~<script[^>]*pagead2\.googlesyndication\.com/pagead/js/adsbygoogle\.js[^>]*>\s*</script>~i','',$a['code']);
  if($a['isolated']) return $o.' data-iso><template>'.e('<!doctype html><meta charset=utf-8><style>body{margin:0;display:flex;justify-content:center}</style>'.$a['code']).'</template></div></aside>';
  return $o.'><template>'.$code.'</template></div></aside>'; }
function adsense_id(){ foreach(anuncios() as $a) if(preg_match('~ca-pub-\d+~',$a['code'],$m)) return $m[0]; return ''; }
/** Mete anuncios entre paragrafos, nunca dentro de listas, tabelas, citacoes ou figuras. */
function com_anuncios($html){ $cada=max(2,(int)set('ads_paragrafos','5')); $max=max(0,(int)set('ads_max_artigo','3')); $ad=ad('artigo_meio'); if(!$ad||!$max) return $html;
  $total=preg_match_all('~</p>~i',$html); $n=$dep=$postos=0; $out='';
  foreach(preg_split('~(</?(?:p|blockquote|ul|ol|table|figure|div|section)\b[^>]*>)~i',$html,-1,PREG_SPLIT_DELIM_CAPTURE) as $t){ $out.=$t;
    if(!preg_match('~^<(/?)(p|blockquote|ul|ol|table|figure|div|section)\b~i',$t,$m)) continue;
    if(strtolower($m[2])!=='p'){ $dep=max(0,$dep+($m[1]?-1:1)); continue; }
    if($m[1]){ $n++; if(!$dep&&$postos<$max&&$n>=$cada*($postos+1)&&$total-$n>=2){ $out.=$ad; $postos++; } } }
  return $out; }

/* ---------- paginas ---------- */
function ver($view,$v=[],$code=200){ http_response_code($code); extract($v); ob_start(); require __DIR__."/views/$view.php"; $corpo=ob_get_clean(); require __DIR__.'/views/layout.php'; exit; }
function nao_encontrado(){ ver('404',['titulo'=>'Página não encontrada','noindex'=>true],404); }
function ir($u,$c=302){ header('Location: '.$u,true,$c); exit; }
function menu($k){ $r=[]; foreach(preg_split('~\R~',set($k)) as $l){ if(trim($l)==='') continue; $sub=$l[0]==='-'; $x=array_map('trim',explode('|',ltrim($l,'- '))); $i=['nome'=>$x[0],'url'=>$x[1]??'/','icon'=>$x[2]??'','sub'=>[]]; if(!preg_match('~^(https?:|mailto:)~',$i['url'])) $i['url']=url($i['url']); if($sub&&$r) $r[count($r)-1]['sub'][]=$i; else $r[]=$i; } return $r; }
function redes(){ $r=[]; foreach(preg_split('~\R~',set('redes')) as $l){ $x=array_map('trim',explode('|',$l)); if(count($x)>2) $r[]=['nome'=>$x[0],'url'=>$x[1],'icon'=>$x[2]]; } return $r; }
require __DIR__.'/seguranca.php'; require __DIR__.'/ficheiros.php';
