const header=document.getElementById('siteHeader');
const burger=document.getElementById('burger');
const nav=document.getElementById('mainNav');
window.addEventListener('scroll',()=>header?.classList.toggle('scrolled',window.scrollY>16));
burger?.addEventListener('click',()=>nav?.classList.toggle('open'));
const obs=new IntersectionObserver((entries)=>entries.forEach(e=>{if(e.isIntersecting)e.target.classList.add('in')}),{threshold:.15});
document.querySelectorAll('.reveal').forEach(el=>obs.observe(el));
