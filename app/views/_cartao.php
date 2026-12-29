<?php /* funcoes de cartoes partilhadas */
if(!function_exists('c_meta')){
function lk($p){ return e(url($p['slug'].'/')); }
function c_cat($p,$cl='cat'){ return $p['cat_name']?'<a class="'.$cl.'" href="'.e(url('category/'.$p['cat_slug'].'/')).'">'.e($p['cat_name']).'</a>':''; }
function c_meta($p,$autor=true){ return '<div class="meta">'.($autor&&$p['author']?'Por <a href="'.e(url('author/'.$p['author_slug'].'/')).'">'.e($p['author']).'</a> <span>—</span> ':'').'<time datetime="'.e(substr($p['published_at'],0,10)).'">'.data_pt($p['published_at']).'</time></div>'; }
function c_foto($p,$w,$sz=''){ return '<a class="foto" href="'.lk($p).'" tabindex="-1" aria-hidden="true">'.capa($p,$w,true,$sz).($p['is_video']?'<span class="play">'.icon('play').'</span>':'').'</a>'; }
function c_sobre($p,$h='h2',$lazy=true){ return '<article class="sobre"><a class="foto" href="'.lk($p).'" tabindex="-1" aria-hidden="true">'.capa($p,1300,$lazy,'(max-width:767px) 100vw, 60vw').'</a><div>'.c_cat($p,'etq')."<$h><a href=\"".lk($p).'">'.e($p['title'])."</a></$h>".c_meta($p).'</div></article>'; }
function c_pequeno($p){ return '<article class="peq">'.c_foto($p,240).'<div><h4><a href="'.lk($p).'">'.e($p['title']).'</a></h4>'.c_meta($p,false).'</div></article>'; }
function c_grande($p,$n=10){ return '<article class="gra">'.c_foto($p,480).c_cat($p).'<h3><a href="'.lk($p).'">'.e($p['title']).'</a></h3>'.c_meta($p).'<p>'.e(resumo($p,$n)).'</p></article>'; }
function c_linha($p){ return '<article class="lin">'.c_foto($p,480).'<div>'.c_cat($p).'<h3><a href="'.lk($p).'">'.e($p['title']).'</a></h3>'.c_meta($p).'<p>'.e(resumo($p,18)).'</p></div></article>'; }
function titulo_b($t){ return '<h2 class="tb"><span>'.preg_replace('~\*(.+?)\*~','<b>$1</b>',e($t)).'</span></h2>'; }
function destaque($cat,$t,$n=4,$rand=false){ $ps=artigos(['cat'=>$cat,'n'=>$n,'rand'=>$rand]); if(!$ps) return ''; $o='<section class="dest">'.titulo_b($t).c_grande(array_shift($ps)); foreach($ps as $p) $o.=c_pequeno($p); return $o.'</section>'; }
function lateral(){ $o='<aside class="lateral">'.destaque(25,'*Tutorial* & *Guias*',5,true).ad('lateral').'<section>'.titulo_b('*Nós somos sociais*').'<div class="soc">'; foreach(array_slice(redes(),0,6) as $s) $o.='<a class="s-'.e($s['icon']).'" href="'.e($s['url']).'" target="_blank" rel="noopener">'.icon($s['icon']).e($s['nome']).'</a>'; return $o.'</div></section></aside>'; }
}
