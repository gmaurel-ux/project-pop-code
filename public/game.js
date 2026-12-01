const API='api/index.php?route=languages', $=id=>document.getElementById(id);
let langs=[], found, errors, MAX=3;
const norm=s=>s.toLowerCase().trim().replace(/\s+/g,' ');
function lev(a,b){const d=Array.from({length:a.length+1},(_,i)=>[i,...Array(b.length).fill(0)]);for(let j=1;j<=b.length;j++)d[0][j]=j;
 for(let i=1;i<=a.length;i++)for(let j=1;j<=b.length;j++)d[i][j]=Math.min(d[i-1][j]+1,d[i][j-1]+1,d[i-1][j-1]+(a[i-1]!==b[j-1]));return d[a.length][b.length];}
const show=id=>document.querySelectorAll('.screen').forEach(s=>s.classList.toggle('on',s.id===id));
const toast=t=>{$('toast').textContent=t;setTimeout(()=>$('toast').textContent='',1800)};
const accepted=l=>[l.name,...l.alternatives].map(norm);
function hud(){$('score').textContent=`${found.size} / ${langs.length}`;$('lives').textContent='❤'.repeat(MAX-errors)+'✖'.repeat(errors);}
async function start(){
 try{const r=await fetch(API); if(!r.ok)throw 0; langs=await r.json();}
 catch{ $('err').textContent='Le serveur ne répond pas, réessaie plus tard.'; return; }
 found=new Set(); errors=0; hud(); show('game'); $('ans').value=''; $('ans').focus();
}
function fiche(l){ $('card').style.setProperty('--c',l.color||'#ffcc00');
 $('card').innerHTML='<img alt=""><h2></h2><small></small><p></p><button>Continuer</button>';
 $('card').querySelector('img').src=l.logo||''; $('card').querySelector('h2').textContent=l.label;
 $('card').querySelector('small').textContent=l.type||''; $('card').querySelector('p').textContent=l.description||'';
 $('modal').classList.add('on'); $('card').querySelector('button').focus(); }
const close=()=>{$('modal').classList.remove('on'); if(found.size===langs.length)end(true); else $('ans').focus();};
function end(win){ show('end'); $('endTitle').textContent=win?'Bravo, tu as tout trouvé !':'Perdu…';
 $('endStats').textContent=`${found.size} langage(s) trouvé(s), ${errors} erreur(s).`; }
$('ans').addEventListener('keydown',e=>{ if(e.key!=='Enter')return; const v=norm($('ans').value); if(!v)return; $('ans').value='';
 const hit=langs.find(l=>accepted(l).includes(v));
 if(hit){ if(found.has(hit.name))return toast('Déjà trouvé !'); found.add(hit.name); hud(); return fiche(hit); }
 if(v.length>2&&langs.some(l=>!found.has(l.name)&&accepted(l).some(a=>lev(a,v)===1))) return toast('Tu y es presque… (1 lettre)');
 errors++; hud(); toast('Raté !'); if(errors>=MAX)end(false); });
$('modal').addEventListener('click',e=>{ if(e.target.id==='modal'||e.target.tagName==='BUTTON')close(); });
addEventListener('keydown',e=>{ if(e.key==='Escape'&&$('modal').classList.contains('on'))close(); });
$('start').onclick=start; $('again').onclick=start;
