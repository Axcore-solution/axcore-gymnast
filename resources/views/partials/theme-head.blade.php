<meta name="color-scheme" content="light dark">
<script>
(function(){var d=document.documentElement,w=window;
function g(k){try{return localStorage.getItem(k)}catch(e){return null}}
var p=g('axc-theme');if(p!=='light'&&p!=='dark')p='system';
var dark=p==='dark'||(p==='system'&&w.matchMedia&&w.matchMedia('(prefers-color-scheme: dark)').matches);
d.setAttribute('data-theme',dark?'dark':'light');d.setAttribute('data-theme-pref',p);
var m=document.querySelector('meta[name=theme-color]');if(m)m.setAttribute('content',dark?'#0b0f20':'#f3f4f9');
var wide=w.innerWidth>=1180;
d.setAttribute('data-rail',wide?(g('axc-sidebar')==='collapsed'?'1':'0'):(w.innerWidth>=768?'1':'0'));
d.classList.add('no-anim');
w.addEventListener('load',function(){setTimeout(function(){d.classList.remove('no-anim')},60)});
})();
</script>
