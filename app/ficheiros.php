<?php
/* Biblioteca: validar, comprimir, evitar repetidos, optimizar e deitar na lixeira. */
const IMGS=['jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp','gif'=>'image/gif'];
const DOCS=['pdf'=>['application/pdf'],'docx'=>['application/vnd.openxmlformats-officedocument.wordprocessingml.document','application/zip'],'xlsx'=>['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet','application/zip'],'pptx'=>['application/vnd.openxmlformats-officedocument.presentationml.presentation','application/zip'],'mp3'=>['audio/mpeg'],'mp4'=>['video/mp4']];
const LIXO=__DIR__.'/storage/lixeira/';
function kb($b){ return $b>=1048576?number_format($b/1048576,1,',',' ').' MB':number_format(max(0,$b)/1024,0,',',' ').' KB'; }
function gif_animado($f){ return preg_match_all('~\x00\x21\xF9\x04.{4}\x00[\x2C\x21]~s',(string)file_get_contents($f,false,null,0,3000000))>1; }
/** Converte para WebP, reduz a largura e baixa a qualidade ate caber no alvo. Devolve o caminho novo, ou null se nao der ou nao compensar. */
function comprime($src,$destBase){ $i=@getimagesize($src); if(!$i||!function_exists('imagewebp')||$i[0]*$i[1]>40e6||($i[2]===IMAGETYPE_GIF&&gif_animado($src))) return null;
  $im=@imagecreatefromstring((string)file_get_contents($src)); if(!$im) return null; imagepalettetotruecolor($im);
  if($i[2]===IMAGETYPE_JPEG&&function_exists('exif_read_data')){ $g=[3=>180,6=>-90,8=>90][@exif_read_data($src)['Orientation']??1]??0; if($g) $im=imagerotate($im,$g,0); }
  $m=max(600,(int)set('img_largura','1600')); if(imagesx($im)>$m) $im=imagescale($im,$m,-1,IMG_BICUBIC); imagealphablending($im,false); imagesavealpha($im,true);
  $alvo=max(80,(int)set('img_kb','300'))*1024; $tmp=$destBase.'.tmp'; foreach([84,78,72,66,60,52] as $ql){ if(!@imagewebp($im,$tmp,$ql)){ @unlink($tmp); return null; } clearstatcache(true,$tmp); if(filesize($tmp)<=$alvo) break; }
  if(filesize($tmp)>=filesize($src)&&$i[2]===IMAGETYPE_WEBP&&$i[0]<=$m){ @unlink($tmp); return null; }
  $d="$destBase.webp"; @unlink($d); rename($tmp,$d); @chmod($d,0644); return $d; }
/** Guarda um ficheiro enviado. Devolve a linha de media; lanca RuntimeException com mensagem para mostrar. */
function media_guarda($f){ if(!is_array($f)||is_array($f['error']??null)) throw new RuntimeException('Envio inválido.');
  if($f['error']!==UPLOAD_ERR_OK) throw new RuntimeException([1=>'Ficheiro maior do que o servidor permite ('.ini_get('upload_max_filesize').').',2=>'Ficheiro demasiado grande.',3=>'O envio foi interrompido. Tenta de novo.',4=>'Nenhum ficheiro escolhido.'][$f['error']]??'Erro no envio.');
  if(!is_uploaded_file($f['tmp_name'])) throw new RuntimeException('Envio inválido.');
  $x=strtolower(pathinfo($f['name'],PATHINFO_EXTENSION)); $img=isset(IMGS[$x]); $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name'])?:'';
  if(!$img&&!isset(DOCS[$x])) throw new RuntimeException('Tipo não permitido. Aceita: '.implode(', ',array_keys(IMGS+DOCS)).'.');
  if($f['size']>($x==='mp4'?40:20)*1048576) throw new RuntimeException('Demasiado grande (máximo 20 MB, ou 40 MB em vídeo).');
  if($img?(!in_array($mime,IMGS)||!@getimagesize($f['tmp_name'])):!in_array($mime,DOCS[$x])) throw new RuntimeException('O conteúdo não corresponde à extensão do ficheiro.');
  $sha=sha1_file($f['tmp_name']); if(($r=one('SELECT * FROM media WHERE sha1=?',[$sha]))&&is_file(UP.$r['path'])) return $r+['repetido'=>true];
  $d=date('Y/m'); if(!is_dir(UP.$d)&&!@mkdir(UP.$d,0755,true)) throw new RuntimeException('Não consegui criar a pasta de envios.');
  $b=$d.'/'.(substr(slugify(pathinfo($f['name'],PATHINFO_FILENAME)),0,60)?:'ficheiro').'-'.bin2hex(random_bytes(3));
  if($img&&($n=comprime($f['tmp_name'],UP.$b))) $p="$b.webp"; else { $p="$b.".($x==='jpeg'?'jpg':$x); if(!move_uploaded_file($f['tmp_name'],UP.$p)) throw new RuntimeException('Não consegui guardar o ficheiro.'); @chmod(UP.$p,0644); }
  return media_regista($p,mb_substr($f['name'],0,255),$f['size'],$sha,1); }
function media_regista($p,$orig,$antes,$sha,$opt=0){ clearstatcache(true,UP.$p); $i=@getimagesize(UP.$p); q('INSERT INTO media(path,original,mime,size,size_before,width,height,sha1,optimized,created_at) VALUES(?,?,?,?,?,?,?,?,?,?)',[$p,$orig,$i['mime']??(new finfo(FILEINFO_MIME_TYPE))->file(UP.$p),filesize(UP.$p),$antes,$i[0]??null,$i[1]??null,$sha,$opt,date('Y-m-d H:i:s',$opt?time():filemtime(UP.$p))]); return one('SELECT * FROM media WHERE id=?',[db()->lastInsertId()]); }
/** Regista na biblioteca os ficheiros que ja estavam em uploads. */
function media_sincroniza(){ $tem=array_flip(q('SELECT path FROM media')->fetchAll(PDO::FETCH_COLUMN)); $n=0; foreach(new RecursiveIteratorIterator(new RecursiveDirectoryIterator(UP,FilesystemIterator::SKIP_DOTS)) as $f){ $p=str_replace('\\','/',substr($f->getPathname(),strlen(UP))); if(str_starts_with($p,'_t/')||isset($tem[$p])||!isset((IMGS+DOCS)[strtolower($f->getExtension())])) continue; media_regista($p,basename($p),$f->getSize(),sha1_file($f->getPathname())); $n++; } return $n; }
function apaga_miniaturas($p){ foreach(glob(UP.'_t/*',GLOB_ONLYDIR)?:[] as $d) @unlink("$d/$p.webp"); }
/** Optimiza uma imagem antiga. O endereco antigo continua a funcionar (index.php redireciona por old_path). */
function media_optimiza($m){ $f=UP.$m['path']; $fim=fn()=>q('UPDATE media SET optimized=1 WHERE id=?',[$m['id']]); if(!is_file($f)||!str_starts_with($m['mime'],'image/')){ $fim(); return 0; }
  $i=@getimagesize($f); if($i&&$i[2]===IMAGETYPE_WEBP&&filesize($f)<=(int)set('img_kb','300')*1024&&$i[0]<=(int)set('img_largura','1600')){ $fim(); return 0; }
  $b=preg_replace('~\.\w+$~','',$m['path']); if(!str_ends_with($m['path'],'.webp')&&(is_file(UP."$b.webp"))) $b.='-'.substr($m['sha1'],0,6);
  $tb=UP.$b.'.novo'; $n=comprime($f,$tb); if(!$n||filesize($n)>=filesize($f)){ if($n) @unlink($n); $fim(); return 0; }
  $np="$b.webp"; $antes=filesize($f); $s=getimagesize($n); db()->beginTransaction();
  try{ if($np!==$m['path']){ $enc=fn($p)=>str_replace('%2F','/',rawurlencode($p)); q('UPDATE posts SET image=? WHERE image=?',[$np,$m['path']]); foreach(array_unique([$m['path'],$enc($m['path'])]) as $o) q('UPDATE posts SET content=REPLACE(content,?,?) WHERE INSTR(content,?)',["uploads/$o",'uploads/'.$enc($np),"uploads/$o"]); q('UPDATE users SET photo=? WHERE photo=?',[$np,$m['path']]); }
    q('UPDATE media SET path=?,old_path=?,mime=?,size=?,width=?,height=?,optimized=1 WHERE id=?',[$np,$np!==$m['path']?$m['path']:$m['old_path'],'image/webp',filesize($n),$s[0],$s[1],$m['id']]); db()->commit(); }catch(Throwable $e){ db()->rollBack(); @unlink($n); throw $e; }
  unlink($f); rename($n,UP.$np); apaga_miniaturas($m['path']); clearstatcache(); return $antes-filesize(UP.$np); }
function usos(){ static $u; return $u??=all("SELECT id,type,status,title,image,content FROM posts"); }
function onde_usado($p){ $e=str_replace('%2F','/',rawurlencode($p)); $r=[]; foreach(usos() as $x) if($x['image']===$p||str_contains((string)$x['content'],"uploads/$p")||str_contains((string)$x['content'],"uploads/$e")) $r[]=$x; return $r; }

/* ---------- lixeira: 90 dias ---------- */
function lixo($kind,$id){ $t=['post'=>'posts','media'=>'media','message'=>'messages','comment'=>'comments','subscriber'=>'subscribers'][$kind]; $r=one("SELECT * FROM $t WHERE id=?",[$id]); if(!$r) return false; $d=[$t=>[$r]];
  if($kind==='post'){ $d['post_category']=all('SELECT * FROM post_category WHERE post_id=?',[$id]); $d['comments']=all('SELECT * FROM comments WHERE post_id=?',[$id]); }
  $tit=$r['title']??$r['original']??$r['subject']??$r['email']??''; if($kind==='comment') $tit=mb_substr($r['body'],0,90);
  db()->beginTransaction(); q('INSERT INTO trash(kind,title,data,user_name,created_at) VALUES(?,?,?,?,?)',[$kind,mb_substr((string)$tit?:'(sem título)',0,255),json_encode($d,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR),$GLOBALS['EU']['name']??'',agora()]); $l=db()->lastInsertId(); q("DELETE FROM $t WHERE id=?",[$id]);
  if($kind==='media'&&is_file(UP.$r['path'])){ @mkdir(LIXO,0755,true); if(!rename(UP.$r['path'],LIXO.$l)){ db()->rollBack(); return false; } apaga_miniaturas($r['path']); }
  db()->commit(); auditar('apagou',"$kind: $tit"); return true; }
function repor($l){ $x=one('SELECT * FROM trash WHERE id=?',[$l]); if(!$x) return 'Já não está na lixeira.'; $d=json_decode($x['data'],true); $nota='';
  if($x['kind']==='media'&&is_file(LIXO.$l)){ $p=$d['media'][0]['path']; if(is_file(UP.$p)) return 'Já existe um ficheiro com esse nome.'; @mkdir(dirname(UP.$p),0755,true); rename(LIXO.$l,UP.$p); }
  if($x['kind']==='comment'&&!val('SELECT 1 FROM posts WHERE id=?',[$d['comments'][0]['post_id']])) return 'O artigo deste comentário já não existe. Repõe primeiro o artigo.';
  if($x['kind']==='post'&&$d['posts'][0]['slug']&&val('SELECT 1 FROM posts WHERE slug=?',[$d['posts'][0]['slug']])){ $d['posts'][0]['slug'].='-reposto'; $nota=' O endereço passou a terminar em “-reposto”, porque já havia outro igual.'; }
  db()->beginTransaction(); foreach($d as $t=>$ls){ if(!in_array($t,['posts','post_category','comments','media','messages','subscribers'],true)) continue; $cols=array_flip(array_column(all("SHOW COLUMNS FROM $t"),'Field')); foreach($ls as $r){ $r=array_intersect_key($r,$cols); q("INSERT IGNORE INTO $t(".implode(',',array_keys($r)).') VALUES('.implode(',',array_fill(0,count($r),'?')).')',array_values($r)); } }
  q('DELETE FROM trash WHERE id=?',[$l]); db()->commit(); auditar('repôs',"{$x['kind']}: {$x['title']}"); return 'Reposto.'.$nota; }
function lixo_limpa($dias=90,$id=null){ foreach($id?all('SELECT id FROM trash WHERE id=?',[$id]):all('SELECT id FROM trash WHERE created_at<?',[date('Y-m-d H:i:s',time()-$dias*86400)]) as $x){ @unlink(LIXO.$x['id']); q('DELETE FROM trash WHERE id=?',[$x['id']]); } }
