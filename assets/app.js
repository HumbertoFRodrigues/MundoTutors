(function(){
var d=document,$=function(s,f){d.querySelectorAll(s).forEach(f)};
$('[data-tema-btn]',function(b){b.onclick=function(){var t=d.documentElement.dataset.tema==='escuro'?'claro':'escuro';d.documentElement.dataset.tema=t;try{localStorage.setItem('tema',t)}catch(e){}}});
$('[data-abre]',function(b){b.onclick=function(){d.getElementById(b.dataset.abre).showModal()}});
$('dialog',function(x){x.addEventListener('click',function(e){if(e.target===x||e.target.closest('[data-fecha]'))x.close()})});
var c=d.querySelector('.cima');if(c){addEventListener('scroll',function(){c.hidden=scrollY<700},{passive:true});c.onclick=function(){scrollTo({top:0,behavior:'smooth'})}}
$('.yt[data-id]',function(a){a.addEventListener('click',function(e){e.preventDefault();var f=d.createElement('iframe');f.src='https://www.youtube-nocookie.com/embed/'+a.dataset.id+'?autoplay=1';f.allow='autoplay; encrypted-media; picture-in-picture';f.allowFullscreen=true;f.title='Vídeo do YouTube';var w=d.createElement('div');w.className='yt';w.appendChild(f);a.replaceWith(w)})});
/* Anuncios: so carregam perto do ecra, e um erro num deles nao afeta os outros nem a pagina */
function carrega(box){var t=box.querySelector('template');if(!t)return;try{
 if(box.hasAttribute('data-iso')){var f=d.createElement('iframe');f.setAttribute('data-iso','');f.setAttribute('sandbox','allow-scripts allow-popups allow-popups-to-escape-sandbox');f.title='Publicidade';f.srcdoc=t.content.textContent;t.replaceWith(f);return}
 var n=t.content.cloneNode(true);t.remove();var s=[].slice.call(n.querySelectorAll('script'));s.forEach(function(x){var y=d.createElement('script');[].forEach.call(x.attributes,function(a){y.setAttribute(a.name,a.value)});y.text=x.text;if(!x.async)y.async=false;x.replaceWith(y)});box.appendChild(n)
}catch(e){console.warn('Anúncio com erro:',e)}}
var ads=[].filter.call(d.querySelectorAll('.ad-in'),function(b){return b.offsetWidth>0});
if('IntersectionObserver' in window){var o=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){o.unobserve(e.target);carrega(e.target)}})},{rootMargin:'400px'});ads.forEach(function(a){o.observe(a)})}else ads.forEach(carrega);
var i=d.querySelector('[data-isca]'),q=d.querySelector('.bloq');if(i&&q)setTimeout(function(){var v;try{v=sessionStorage.getItem('bloq')}catch(e){}if(!v&&(i.offsetHeight===0||getComputedStyle(i).display==='none')){q.hidden=false;q.querySelector('button').onclick=function(){q.hidden=true;try{sessionStorage.setItem('bloq','1')}catch(e){}}}},4000);
})();
