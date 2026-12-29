<?php
/* Seguranca partilhada pelo site e pelo painel. */
function ip_em($ip,$cidr){ [$n,$b]=explode('/',$cidr); $a=@inet_pton($ip); $c=@inet_pton($n); if(!$a||!$c||strlen($a)!==strlen($c)) return false; $b=(int)$b; $i=intdiv($b,8); $r=$b%8; return strncmp($a,$c,$i)===0&&(!$r||(ord($a[$i])>>(8-$r))===(ord($c[$i])>>(8-$r))); }
/** IP real. O cabecalho da Cloudflare so conta se o pedido vier mesmo da Cloudflare; senao qualquer um o falsificava. */
function ip(){ static $x; if($x) return $x; $x=$_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'; $h=$_SERVER['HTTP_CF_CONNECTING_IP'] ?? '';
  if($h&&filter_var($h,FILTER_VALIDATE_IP)) foreach(['173.245.48.0/20','103.21.244.0/22','103.22.200.0/22','103.31.4.0/22','141.101.64.0/18','108.162.192.0/18','190.93.240.0/20','188.114.96.0/20','197.234.240.0/22','198.41.128.0/17','162.158.0.0/15','104.16.0.0/13','104.24.0.0/14','172.64.0.0/13','131.0.72.0/22','2400:cb00::/32','2606:4700::/32','2803:f800::/32','2405:b500::/32','2405:8100::/32','2a06:98c0::/29','2c0f:f248::/32'] as $c) if(ip_em($x,$c)) return $x=$h;
  return $x; }
function ip_hash(){ return hash('sha256',ip().'|'.set('sal')); }
function bloqueio($scope='site'){ return one("SELECT * FROM blocked_ips WHERE ip=? AND (until IS NULL OR until>?)".($scope==='site'?" AND scope='site'":''),[ip(),agora()]); }
function cabecalhos($painel=false){ header_remove('X-Powered-By');
  header('X-Content-Type-Options: nosniff'); header('X-Frame-Options: SAMEORIGIN'); header('Referrer-Policy: strict-origin-when-cross-origin'); header('Permissions-Policy: camera=(), microphone=(), payment=()');
  header("Content-Security-Policy: ".($painel?"default-src 'self'; img-src 'self' https: data: blob:; style-src 'self' 'unsafe-inline'; frame-src https://www.youtube-nocookie.com; ":'')."object-src 'none'; base-uri 'self'; frame-ancestors 'self'; form-action 'self'");
  if(!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off'&&cfg('ambiente')==='producao') header('Strict-Transport-Security: max-age=31536000'); }
/** Carimbo nos formularios publicos: um robo que envia em menos de 3 segundos, ou com carimbo falso, e recusado. */
function carimbo(){ $t=time(); return '<input type="hidden" name="_c" value="'.$t.'.'.hash_hmac('sha256',"form$t",set('sal')).'"><input class="mel" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">'; }
function humano(){ $c=is_string($_POST['_c']??null)?$_POST['_c']:''; [$t,$h]=array_pad(explode('.',$c,2),2,''); $d=time()-(int)$t; return empty($_POST['website'])&&hash_equals(hash_hmac('sha256',"form$t",set('sal')),$h)&&$d>=3&&$d<86400; }
function auditar($acao,$det='',$quem=null){ try{ q('INSERT INTO audit(user_name,action,detail,ip,created_at) VALUES(?,?,?,?,?)',[$quem??($GLOBALS['EU']['name']??null),$acao,mb_substr($det,0,500),ip(),agora()]); }catch(Throwable $e){ error_log('audit: '.$e->getMessage()); } }
function correio($para,$assunto,$txt){ if(cfg('ambiente')!=='producao'){ @file_put_contents(__DIR__.'/storage/correio.log',"[".agora()."] $para | $assunto\n$txt\n\n",FILE_APPEND); return true; }
  $d=preg_replace('~^www\.~','',parse_url(origin(),PHP_URL_HOST)?:'localhost'); return @mail($para,'=?UTF-8?B?'.base64_encode($assunto).'?=',$txt,['From'=>set('nome')." <noreply@$d>",'Content-Type'=>'text/plain; charset=UTF-8']); }

/** HTML do editor: tira scripts desconhecidos, eventos on*, javascript: e molduras de sites nao autorizados. */
function html_limpa($h){ if(trim((string)$h)==='') return ''; $d=new DOMDocument(); $v=libxml_use_internal_errors(true); $d->loadHTML('<?xml encoding="UTF-8"><div id="__r">'.$h.'</div>',LIBXML_HTML_NOIMPLIED|LIBXML_HTML_NODEFDTD); libxml_clear_errors(); libxml_use_internal_errors($v);
  $r=$d->getElementById('__r'); if(!$r) return ''; $ok='~^https://(platform\.twitter\.com|www\.tiktok\.com|www\.instagram\.com|ws\.nperf\.com|www\.youtube(-nocookie)?\.com/embed|player\.vimeo\.com|www\.google\.com/maps/embed)/~i';
  foreach(iterator_to_array($r->getElementsByTagName('*')) as $n){ if(!$n->parentNode) continue; $t=strtolower($n->tagName);
    if(in_array($t,['object','embed','form','input','button','textarea','select','base','meta','link','style','template','noscript','math'])||(in_array($t,['script','iframe'])&&!preg_match($ok,$n->getAttribute('src')))){ $n->parentNode->removeChild($n); continue; }
    if($t==='script') $n->textContent='';
    foreach(iterator_to_array($n->attributes) as $a){ $k=strtolower($a->name); $val=preg_replace('~[\x00-\x20]+~','',$a->value); if(str_starts_with($k,'on')||$k==='srcdoc'||(in_array($k,['href','src','xlink:href','action'])&&preg_match('~^(javascript|vbscript|data(?!:image/(png|jpe?g|gif|webp)))~i',$val))||($k==='style'&&preg_match('~position:(fixed|absolute)|expression|url\((?!["\']?https://i\.ytimg)~i',$val))) $n->removeAttribute($a->name); }
    if($t==='a'&&$n->getAttribute('target')==='_blank') $n->setAttribute('rel','noopener noreferrer'); }
  $o=''; foreach($r->childNodes as $c) $o.=$d->saveHTML($c); return trim($o); }

/** Aplica as alteracoes a base de dados que faltem (app/migrations/NNN.sql). */
function atualiza_base(){ $v=(int)(val("SELECT v FROM settings WHERE k='db_versao'")?:1); foreach(glob(__DIR__.'/migrations/*.sql') as $f){ $n=(int)basename($f); if($n<=$v) continue;
    foreach(array_filter(array_map('trim',explode(";\n",str_replace("\r",'',file_get_contents($f))))) as $s) db()->exec(rtrim($s,';')); q("REPLACE INTO settings VALUES('db_versao',?)",[$n]); $v=$n; } return $v; }
