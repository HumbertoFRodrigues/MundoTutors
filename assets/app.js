(function(){
var d=document,$=function(s,f){d.querySelectorAll(s).forEach(f)};
$('[data-tema-btn]',function(b){b.onclick=function(){var t=d.documentElement.dataset.tema==='escuro'?'claro':'escuro';d.documentElement.dataset.tema=t;try{localStorage.setItem('tema',t)}catch(e){}}});
$('[data-abre]',function(b){b.onclick=function(){d.getElementById(b.dataset.abre).showModal()}});
$('dialog',function(x){x.addEventListener('click',function(e){if(e.target===x||e.target.closest('[data-fecha]'))x.close()})});
var c=d.querySelector('.cima');if(c){addEventListener('scroll',function(){c.hidden=scrollY<700},{passive:true});c.onclick=function(){scrollTo({top:0,behavior:'smooth'})}}
$('.yt[data-id]',function(a){a.addEventListener('click',function(e){e.preventDefault();var f=d.createElement('iframe');f.src='https://www.youtube-nocookie.com/embed/'+a.dataset.id+'?autoplay=1';f.allow='autoplay; encrypted-media; picture-in-picture';f.allowFullscreen=true;f.title='Vídeo do YouTube';var w=d.createElement('div');w.className='yt';w.appendChild(f);a.replaceWith(w)})});
/* ---------- pagina viva ---------- */
var base=d.body.dataset.base,calmo=matchMedia('(prefers-reduced-motion:reduce)').matches;
function pede(u){return fetch(base+u).then(function(r){if(!r.ok)throw Error(r.status);return r.json()})}
var vis=null;if(d.body.hasAttribute('data-anima')&&!calmo&&'IntersectionObserver' in window)vis=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){vis.unobserve(e.target);e.target.classList.remove('vem')}})},{rootMargin:'0px 0px -40px'});
function surge(l){if(vis)[].forEach.call(l,function(x){if(x.getBoundingClientRect().top>innerHeight){x.classList.add('surge','vem');vis.observe(x)}})}
surge(d.querySelectorAll('.lin,.gra,.peq,.num li,.tb'));
/* destaque: a barra do ponto ativo marca o tempo; quando acaba, passa ao seguinte */
var parado=false;$('.desl',function(s){var p=s.querySelector('.pista'),ct=s.querySelector('.ctl');if(!ct)return;ct.hidden=false;var pts=ct.querySelectorAll('.pts button'),pb=ct.querySelector('.pau'),at=-1,auto=s.dataset.auto==='1'&&!calmo;
 function marca(i){if(i===at)return;at=i;pts.forEach(function(b,k){b.classList.toggle('on',k===i);if(k===i)b.setAttribute('aria-current','true');else b.removeAttribute('aria-current')});[].forEach.call(p.children,function(c,k){c.inert=k!==i;c.classList.toggle('on',k===i)})}
 function ir(i){i=(i+pts.length)%pts.length;p.scrollTo({left:i*p.clientWidth,behavior:calmo?'auto':'smooth'})}
 p.addEventListener('scroll',function(){marca(Math.round(p.scrollLeft/p.clientWidth))},{passive:true});
 pts.forEach(function(b,k){b.onclick=function(){ir(k)};b.addEventListener('animationend',function(){if(auto&&!parado)ir(at+1)})});
 ct.querySelectorAll('[data-ir]').forEach(function(b){b.onclick=function(){ir(at+ +b.dataset.ir)}});
 if(auto)s.classList.add('auto');else pb.hidden=true;
 pb.onclick=function(){parado=!parado;s.classList.toggle('parado',parado);pb.setAttribute('aria-pressed',parado);pb.setAttribute('aria-label',parado?'Retomar a rotação':'Parar a rotação')};
 if('IntersectionObserver' in window)new IntersectionObserver(function(e){s.classList.toggle('fora',!e[0].isIntersecting)}).observe(s);
 addEventListener('resize',function(){p.scrollTo({left:at*p.clientWidth,behavior:'instant'})});marca(0)});
$('.faixa .larga>div',function(x){var l=x.children,i=0,pausa=false;x.onmouseenter=function(){pausa=true};x.onmouseleave=function(){pausa=false};x.addEventListener('focusin',function(){pausa=true});x.addEventListener('focusout',function(){pausa=false});
 if(l.length>1&&!calmo)setInterval(function(){if(pausa||parado||d.hidden)return;l[i].hidden=true;i=(i+1)%l.length;l[i].hidden=false},5000)});
/* separadores de lingua: lembra a escolha; na primeira visita segue a lingua do navegador */
$('[data-abas]',function(s){var bs=[].slice.call(s.querySelectorAll('[role=tab]')),ps=s.querySelectorAll('[role=tabpanel]');if(bs.length<2)return;s.querySelector('[role=tablist]').hidden=false;
 function ab(i,foco){bs.forEach(function(b,k){b.setAttribute('aria-selected',k===i);b.tabIndex=k===i?0:-1;ps[k].hidden=k!==i});if(foco)bs[i].focus()}
 bs.forEach(function(b,i){b.onclick=function(){ab(i);try{localStorage.setItem('mundo',b.id)}catch(e){}};b.onkeydown=function(e){var v=e.key==='ArrowRight'?1:e.key==='ArrowLeft'?-1:0;if(v){e.preventDefault();ab((i+v+bs.length)%bs.length,true)}}});
 var g;try{g=localStorage.getItem('mundo')}catch(e){}var l=(navigator.language||'').slice(0,2),i=bs.findIndex(function(b){return g?b.id===g:l!=='pt'&&b.textContent.slice(0,2).toLowerCase()===l});ab(i<0?0:i)});
/* artigos recentes: filtra e carrega mais sem mudar de pagina */
$('.rec',function(s){var l=s.querySelector('.lst'),m=s.querySelector('[data-mais]'),fs=s.querySelectorAll('[data-cat]'),cat='',pg=1,vez=0,falhou=false;
 function busca(novo){var eu=++vez;m.disabled=true;s.classList.add('espera');return pede('_/mais?cat='+encodeURIComponent(cat)+'&p='+pg).then(function(j){if(eu!==vez)return;falhou=false;if(novo)l.textContent='';var n=l.children.length;l.insertAdjacentHTML('beforeend',j.html);[].slice.call(l.children,n).forEach(function(x,i){x.style.setProperty('--i',i);x.classList.add('entra')});m.hidden=!j.mais;m.textContent='Carregar mais'}).catch(function(){if(eu!==vez)return;falhou=novo;if(!novo)pg--;m.hidden=false;m.textContent='Não deu. Tentar de novo'}).finally(function(){if(eu===vez){m.disabled=false;s.classList.remove('espera')}})}
 m.onclick=function(){if(falhou||!l.children.length){pg=1;busca(true)}else{pg++;busca(false)}};
 fs.forEach(function(b){b.onclick=function(){fs.forEach(function(x){x.setAttribute('aria-pressed',x===b)});cat=b.dataset.cat;pg=1;busca(true)}})});
$('[data-acaso]',function(b){b.hidden=false;var q=b.closest('section').querySelector('.quatro');b.onclick=function(){b.disabled=true;pede('_/acaso').then(function(j){q.innerHTML=j.html;[].forEach.call(q.children,function(x,i){x.style.setProperty('--i',i);x.classList.add('entra')})}).catch(function(){}).finally(function(){b.disabled=false})}});
/* pesquisa com sugestoes */
$('#busca',function(x){var c=x.querySelector('input'),s=x.querySelector('.sug'),t,vez=0;c.addEventListener('input',function(){clearTimeout(t);var v=c.value.trim(),eu=++vez;if(v.length<2){s.textContent='';return}t=setTimeout(function(){pede('_/procura?s='+encodeURIComponent(v)).then(function(r){if(eu!==vez)return;s.textContent='';if(!r.length){s.textContent='Nada encontrado para "'+v+'".';return}r.forEach(function(p){var a=d.createElement('a');a.href=p.u;if(p.i){var i=d.createElement('img');i.src=p.i;i.alt='';a.appendChild(i)}var q=d.createElement('span'),k=d.createElement('small');q.textContent=p.t;k.textContent=p.c||'';q.appendChild(k);a.appendChild(q);s.appendChild(a)})}).catch(function(){})},220)})});
/* barra de leitura nos artigos */
var tx=d.querySelector('article .texto');if(tx){var br=d.createElement('div');br.className='leu';d.body.appendChild(br);var le=function(){var r=tx.getBoundingClientRect();br.style.transform='scaleX('+Math.max(0,Math.min(1,(innerHeight*.6-r.top)/r.height))+')'};addEventListener('scroll',le,{passive:true});le()}
/* Anuncios: so carregam perto do ecra, e um erro num deles nao afeta os outros nem a pagina */
function carrega(box){var t=box.querySelector('template');if(!t)return;try{
 if(box.hasAttribute('data-iso')){var f=d.createElement('iframe');f.setAttribute('data-iso','');f.setAttribute('sandbox','allow-scripts allow-popups allow-popups-to-escape-sandbox');f.title='Publicidade';f.srcdoc=t.content.textContent;t.replaceWith(f);return}
 var n=t.content.cloneNode(true);t.remove();var s=[].slice.call(n.querySelectorAll('script'));s.forEach(function(x){var y=d.createElement('script');[].forEach.call(x.attributes,function(a){y.setAttribute(a.name,a.value)});y.text=x.text;if(!x.async)y.async=false;x.replaceWith(y)});box.appendChild(n)
}catch(e){console.warn('Anúncio com erro:',e)}}
var ads=[].filter.call(d.querySelectorAll('.ad-in'),function(b){return b.offsetWidth>0});
if('IntersectionObserver' in window){var o=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){o.unobserve(e.target);carrega(e.target)}})},{rootMargin:'400px'});ads.forEach(function(a){o.observe(a)})}else ads.forEach(carrega);
var i=d.querySelector('[data-isca]'),q=d.querySelector('.bloq');if(i&&q)setTimeout(function(){var v;try{v=sessionStorage.getItem('bloq')}catch(e){}if(!v&&(i.offsetHeight===0||getComputedStyle(i).display==='none')){q.hidden=false;q.querySelector('button').onclick=function(){q.hidden=true;try{sessionStorage.setItem('bloq','1')}catch(e){}}}},4000);
})();
