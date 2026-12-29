<?php
/* Verificacao "nao sou um robo" do painel. A resposta fica so na sessao, serve uma vez e expira em 20 minutos.
   Com chaves guardadas no painel usa o Cloudflare Turnstile ou o Google reCAPTCHA. Se o servico falhar, volta a pergunta. */
const CAPTCHAS=['conta'=>['Pergunta de contas (sem serviços externos)'],
 'turnstile'=>['Cloudflare Turnstile','https://challenges.cloudflare.com/turnstile/v0/api.js','cf-turnstile','cf-turnstile-response','https://challenges.cloudflare.com/turnstile/v0/siteverify','https://challenges.cloudflare.com'],
 'recaptcha'=>['Google reCAPTCHA v2 (caixa)','https://www.google.com/recaptcha/api.js?hl=pt-PT','g-recaptcha','g-recaptcha-response','https://www.google.com/recaptcha/api/siteverify','https://www.google.com https://www.gstatic.com']];
function captcha_tipo(){ $t=cfg('captcha')?:set('captcha_tipo','conta'); return $t!=='conta'&&isset(CAPTCHAS[$t])&&set('captcha_site')&&set('captcha_segredo')&&empty($_SESSION['cap_plano'])?$t:'conta'; }
function captcha_nova(){ $a=random_int(2,12); $b=random_int(2,9); if(random_int(0,1)){ $p="$a + $b"; $r=$a+$b; } else { $p=($a+$b)." − $b"; $r=$a; }
  $id=bin2hex(random_bytes(8)); $_SESSION['cap']=array_slice($_SESSION['cap']??[],-4,null,true)+[$id=>[$r,time()]]; return ['id'=>$id,'p'=>"Quanto é $p?"]; }
function captcha_html(){ $t=captcha_tipo(); $mel='<input class="mel" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">';
  if($t!=='conta') return $mel.'<div class="cap-x"><div class="'.CAPTCHAS[$t][2].'" data-sitekey="'.e(set('captcha_site')).'" data-size="'.($t==='turnstile'?'flexible':'normal').'"></div></div><script src="'.e(CAPTCHAS[$t][1]).'" async defer></script>';
  $c=captcha_nova(); return $mel.'<div class="cap" data-cap="'.au('pergunta').'">'.icon('shield-halved').'<label for="cap_r"><small>Verificação</small><b data-cap-p>'.$c['p'].'</b></label><input type="hidden" name="cap_id" value="'.$c['id'].'"><input id="cap_r" name="cap_r" inputmode="numeric" pattern="[0-9]{1,3}" maxlength="3" required autocomplete="off" title="Escreve só o número"><button type="button" class="ib" hidden data-cap-n aria-label="Outra pergunta" title="Outra pergunta">'.icon('rotate-left').'</button></div>'; }
function captcha_externo($t,$seg,$resp){ $x=stream_context_create(['http'=>['method'=>'POST','header'=>'Content-Type: application/x-www-form-urlencoded','content'=>http_build_query(['secret'=>$seg,'response'=>$resp]),'timeout'=>6,'ignore_errors'=>true]]);
  $r=@file_get_contents(CAPTCHAS[$t][4],false,$x); $j=$r?json_decode($r,true):null; return is_array($j)?$j:null; }
/** true se passou; senao, a mensagem para mostrar. */
function captcha_ve(){ $p=fn($k)=>is_string($_POST[$k]??null)?trim($_POST[$k]):''; if($p('website')!=='') return 'Não consegui confirmar que és uma pessoa. Tenta de novo.'; $t=captcha_tipo();
  if($t==='conta'){ $id=$p('cap_id'); $c=$_SESSION['cap'][$id]??null; unset($_SESSION['cap'][$id]); if(!$c||time()-$c[1]>1200) return 'A verificação expirou. Responde à nova pergunta.'; return ctype_digit($p('cap_r'))&&(int)$p('cap_r')===$c[0]?true:'A resposta da verificação não está certa. Tenta com a nova pergunta.'; }
  $r=$p(CAPTCHAS[$t][3]); if($r===''||strlen($r)>4096) return 'Confirma que não és um robô.'; $j=captcha_externo($t,set('captcha_segredo'),$r); $er=(array)($j['error-codes']??[]);
  if($j===null||array_intersect($er,['invalid-input-secret','missing-input-secret','internal-error'])){ $_SESSION['cap_plano']=1; auditar('verificação externa falhou',implode(', ',$er)?:'sem resposta','(sistema)'); return 'O serviço de verificação falhou. Responde antes a esta pergunta.'; }
  return !empty($j['success'])?true:'A verificação expirou. Tenta de novo.'; }
/** Politica de conteudo da pagina de entrada, so aberta ao servico escolhido. */
function captcha_csp(){ $t=captcha_tipo(); if($t==='conta') return; $o=CAPTCHAS[$t][5]; header("Content-Security-Policy: default-src 'self'; script-src 'self' $o; frame-src $o; connect-src 'self' $o; img-src 'self' data: $o; style-src 'self' 'unsafe-inline'; object-src 'none'; base-uri 'self'; frame-ancestors 'self'; form-action 'self'"); }
