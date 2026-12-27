/* TechSate Admin — core runtime (shell, auth, UI kit, charts). Requires data.js + sprite.js first. */
(function(){
'use strict';
var TS=window.TS=window.TS||{},d=document,B=d.body;
var $=function(s,c){return(c||d).querySelector(s)},$$=function(s,c){return Array.prototype.slice.call((c||d).querySelectorAll(s))};
TS.$=$;TS.$$=$$;

/* Dev safety: on localhost, remove any service worker / caches left by other projects on this port */
(function(){var h=location.hostname;if(!(h==='localhost'||h==='127.0.0.1')||!('serviceWorker' in navigator))return;
navigator.serviceWorker.getRegistrations().then(function(rs){if(!rs.length)return;Promise.all(rs.map(function(r){return r.unregister()})).then(function(){return window.caches?caches.keys().then(function(k){return Promise.all(k.map(function(x){return caches.delete(x)}))}):0}).then(function(){location.reload()})}).catch(function(){})})();
/* ---------- helpers ---------- */
TS.esc=function(s){return String(s==null?'':s).replace(/[&<>"']/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]})};
var E=TS.esc;
TS.ic=function(n,c){return'<svg class="i'+(c?' '+c:'')+'" aria-hidden="true"><use href="#i-'+n+'"/></svg>'};
TS.money=function(n,noPrefix){n=+n||0;var a=Math.abs(n),s;if(a>=1e9)s=(n/1e9).toFixed(1).replace(/\.0$/,'')+'B';else if(a>=1e6)s=(n/1e6).toFixed(1).replace(/\.0$/,'')+'M';else if(a>=1e3)s=Math.round(n/1e3)+'K';else s=String(n);return(noPrefix?'':'UGX ')+s};
TS.moneyFull=function(n){return'UGX '+(+n||0).toLocaleString('en-US')};
TS.num=function(n){return(+n||0).toLocaleString('en-US')};
var MO=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
TS.date=function(i){if(!i)return'—';var x=new Date(i);if(isNaN(x))return'—';return String(x.getDate()).padStart(2,'0')+' '+MO[x.getMonth()]+' '+x.getFullYear()};
TS.ago=function(i){if(!i)return'Never';var s=(Date.now()-new Date(i))/1e3;if(s<0){var dd=Math.ceil(-s/86400);return dd<=1?'Tomorrow':'In '+dd+' days'}if(s<90)return'Just now';if(s<3600)return Math.round(s/60)+'m ago';if(s<86400)return Math.round(s/3600)+'h ago';if(s<86400*7)return Math.round(s/86400)+'d ago';return TS.date(i)};
TS.daysTo=function(i){return Math.ceil((new Date(i)-Date.now())/864e5)};
TS.initials=function(n){return String(n||'?').replace(/[^A-Za-z ]/g,'').split(' ').filter(Boolean).slice(0,2).map(function(w){return w[0]}).join('').toUpperCase()||'?'};
var GR=['linear-gradient(135deg,#5b5ff0,#2458d6)','linear-gradient(135deg,#19b6ea,#2458d6)','linear-gradient(135deg,#12b886,#19b6ea)','linear-gradient(135deg,#f5a524,#f0587a)','linear-gradient(135deg,#8b6cf6,#f0587a)','linear-gradient(135deg,#2458d6,#12b886)'];
TS.grad=function(s){var h=0;String(s).split('').forEach(function(c){h=(h*31+c.charCodeAt(0))>>>0});return GR[h%GR.length]};
TS.av=function(name,cls){return'<span class="av '+(cls||'')+'" style="background:'+TS.grad(name)+'" title="'+E(name)+'">'+E(TS.initials(name))+'</span>'};
TS.debounce=function(f,w){var t;return function(){var a=arguments,c=this;clearTimeout(t);t=setTimeout(function(){f.apply(c,a)},w||160)}};
TS.param=function(k){return new URLSearchParams(location.search).get(k)};
TS.uid=function(p){return p+Date.now().toString(36)+Math.random().toString(36).slice(2,5)};
var PILL={Active:'g',Live:'g',Paid:'g',Published:'g',Won:'g',Resolved:'g',Good:'g',Open:'',Sent:'',New:'',Onboarding:'c','In progress':'c',Testing:'c',Qualified:'v',Proposal:'v',Contacted:'c',Scheduled:'v',Draft:'n',Planning:'n',Paused:'a',Invited:'a','At risk':'a',Partial:'a',Medium:'a','Waiting on client':'a',Overdue:'r',Lost:'r',Delayed:'r',High:'r',Urgent:'r',Suspended:'r',Rejected:'r',Prospect:'n',Low:'n',Closed:'n',Offer:'g',Interview:'v',Screening:'c',Applied:'',Support:'n'};
TS.pill=function(t,c,nd){var k=c!=null?c:(PILL[t]!=null?PILL[t]:'');return'<span class="pill '+k+(nd?' nd':'')+'">'+E(t)+'</span>'};
TS.sum=function(a,f){return a.reduce(function(s,x){return s+(+(f?x[f]:x)||0)},0)};
TS.csv=function(name,rows){var c=rows.map(function(r){return r.map(function(v){v=String(v==null?'':v);return/[",\n]/.test(v)?'"'+v.replace(/"/g,'""')+'"':v}).join(',')}).join('\n');var a=d.createElement('a');a.href=URL.createObjectURL(new Blob([c],{type:'text/csv'}));a.download=name;a.click();setTimeout(function(){URL.revokeObjectURL(a.href)},500);TS.toast('Exported '+name)};

/* ---------- theme: shared with the public site ('ts-theme') ---------- */
TS.setTheme=function(t){d.documentElement.dataset.theme=t==='dark'?'dark':'';try{localStorage.setItem('ts-theme',t);localStorage.setItem('tsa:theme',t==='dark'?'dark':'')}catch(e){}};

/* ---------- Arabic: shares 'ts-lang' with the public site. Exact-match labels only; records stay as typed ---------- */
TS.lang=(function(){try{return localStorage.getItem('ts-lang')||'en'}catch(e){return'en'}})();
TS.toggleLang=function(){try{localStorage.setItem('ts-lang',TS.lang==='ar'?'en':'ar')}catch(e){}location.reload()};
var AR={};'Overview:نظرة عامة|Sales & clients:المبيعات والعملاء|Delivery:التنفيذ|Website content:محتوى الموقع|Organisation:المؤسسة|Dashboard:لوحة التحكم|Analytics:التحليلات|Leads:العملاء المحتملون|Clients:العملاء|Invoices:الفواتير|Projects:المشاريع|Support tickets:تذاكر الدعم|Inbox:البريد الوارد|Site content:محتوى الصفحات|Portfolio:معرض الأعمال|Insights:المقالات|Services & solutions:الخدمات والحلول|Careers:الوظائف|Pages & SEO:الصفحات وتحسين البحث|Media library:مكتبة الوسائط|Team:الفريق|Users & roles:المستخدمون والأدوار|Activity log:سجل النشاط|Settings:الإعدادات|Admin:الإدارة|New:جديد|Edit:تعديل|Remove:إزالة|Delete:حذف|Cancel:إلغاء|Close:إغلاق|Save changes:حفظ التغييرات|Add item:إضافة عنصر|Export:تصدير|Notifications:الإشعارات|Mark all read:تعليم الكل كمقروء|My profile:ملفي الشخصي|View website:عرض الموقع|Sign out:تسجيل الخروج|Sign in:تسجيل الدخول|Welcome back:مرحبًا بعودتك|Work email:البريد الإلكتروني للعمل|Password:كلمة المرور|Forgot password?:نسيت كلمة المرور؟|Keep me signed in on this device:أبقني مسجلًا على هذا الجهاز|Search leads, clients, projects…:ابحث عن العملاء والمشاريع…|Revenue:الإيرادات|Sales pipeline:مسار المبيعات|Recent activity:النشاط الأخير|Delivered platforms:المنصات المنجزة|New lead:عميل محتمل جديد|Revenue this year:إيرادات هذا العام|Pipeline value:قيمة المسار|Active projects:المشاريع النشطة|Open tickets:التذاكر المفتوحة|Projects needing attention:مشاريع تحتاج إلى متابعة|Latest leads:أحدث العملاء المحتملين|Team capacity:طاقة الفريق|Website traffic sources:مصادر زيارات الموقع'.split('|').forEach(function(p){var i=p.indexOf(':');AR[p.slice(0,i)]=p.slice(i+1)});
function tr(root){if(TS.lang!=='ar'||!root)return;if(root.nodeType===3){var k=root.nodeValue.trim(),p=root.parentNode;if(AR.hasOwnProperty(k)&&p&&!p.closest('td,textarea,script'))root.nodeValue=root.nodeValue.replace(k,AR[k]);return}Array.prototype.forEach.call(root.childNodes||[],tr)}

/* ---------- auth ---------- */
var page=B.getAttribute('data-page')||'';
TS.session=function(){try{var s=JSON.parse(sessionStorage.getItem('tsa:session')||'null');if(s)return s;var r=JSON.parse(localStorage.getItem('tsa:remember')||'null');return r&&Date.now()-r.at<30*864e5?r:null}catch(e){return null}};
TS.login=function(email,pw,remember){
  /* OPEN DEMO SIGN-IN: any email + any password works. Known team emails sign in as that person; anything else signs in as the Super Admin.
     Replace with a real Laravel auth endpoint (POST /admin/login) before going live, and set TS.OPEN_LOGIN=false meanwhile. */
  if(TS.OPEN_LOGIN===false&&pw!=='techsate')return{ok:false,msg:'Email or password is incorrect.'};
  if(!String(email).trim()||!pw)return{ok:false,msg:'Enter an email and a password.'};
  var u=TS.db.col('users').all().filter(function(x){return x.email.toLowerCase()===String(email).trim().toLowerCase()})[0]||TS.db.col('users').get('u1');
  if(u.status==='Suspended')u=TS.db.col('users').get('u1');
  var v=JSON.stringify({id:u.id,at:Date.now()});sessionStorage.setItem('tsa:session',v);
  try{if(remember)localStorage.setItem('tsa:remember',v);else localStorage.removeItem('tsa:remember')}catch(e){}return{ok:true}};
TS.logout=function(){sessionStorage.removeItem('tsa:session');try{localStorage.removeItem('tsa:remember')}catch(e){}location.href='login.html'};
TS.me=function(){var s=TS.session();return s?TS.db.col('users').get(s.id):null};
if(page!=='login'&&!TS.session()){location.replace('login.html');return}

/* ---------- toast / modal / confirm ---------- */
TS.toast=function(msg,err){var h=$('.toasts')||(function(){var e=d.createElement('div');e.className='toasts';e.setAttribute('role','status');B.appendChild(e);return e})();
  var t=d.createElement('div');t.className='toast'+(err?' err':'');t.innerHTML=TS.ic(err?'alert':'check-circle')+'<span>'+E(msg)+'</span>';h.appendChild(t);
  setTimeout(function(){t.classList.add('out');setTimeout(function(){t.remove()},320)},3200)};
TS.modal=function(o){var ov=d.createElement('div');ov.className='ov'+(o.drawer?' dr':'');ov.setAttribute('role','dialog');ov.setAttribute('aria-modal','true');
  ov.innerHTML='<div class="modal '+(o.size||'')+'"><div class="mh"><div><h2>'+E(o.title||'')+'</h2>'+(o.sub?'<p class="mb0 sm">'+E(o.sub)+'</p>':'')+'</div><button class="icon-btn" data-x aria-label="Close">'+TS.ic('x')+'</button></div><div class="mb">'+(o.body||'')+'</div>'+((o.foot&&o.foot.length)?'<div class="mf"></div>':'')+'</div>';
  B.appendChild(ov);var prev=d.activeElement;
  var m={el:ov,body:$('.mb',ov),close:function(){ov.classList.remove('on');setTimeout(function(){ov.remove()},300);d.removeEventListener('keydown',esc);if(prev&&prev.focus)prev.focus()}};
  function esc(e){if(e.key==='Escape')m.close()}d.addEventListener('keydown',esc);
  ov.addEventListener('click',function(e){if(e.target===ov||e.target.closest('[data-x]'))m.close()});
  (o.foot||[]).forEach(function(b){var x=d.createElement('button');x.className='btn '+(b.cls||'');x.innerHTML=(b.icon?TS.ic(b.icon):'')+E(b.label);x.onclick=function(){var r=b.on?b.on(m):undefined;if(r!==false)m.close()};$('.mf',ov).appendChild(x)});
  requestAnimationFrame(function(){ov.classList.add('on');var f=$('input,select,textarea',ov);if(f&&!o.drawer)f.focus({preventScroll:true})});
  if(o.onOpen)o.onOpen(m);return m};
TS.confirm=function(o){return new Promise(function(res){var done=false;TS.modal({title:o.title||'Are you sure?',size:'sm',body:'<p>'+E(o.text||'')+'</p>',foot:[{label:'Cancel',on:function(){if(!done){done=true;res(false)}}},{label:o.ok||'Confirm',cls:o.danger===false?'btn-primary':'btn-solid-danger',on:function(){done=true;res(true)}}]})})};

/* ---------- forms ---------- */
TS.fields=function(spec,v){v=v||{};return spec.map(function(f){var val=v[f.k]!=null?v[f.k]:(f.def!=null?f.def:''),id='f_'+f.k,h;
  if(f.type==='select')h='<select class="in" id="'+id+'" name="'+f.k+'">'+f.options.map(function(o){var ov=Array.isArray(o)?o[0]:o,ol=Array.isArray(o)?o[1]:o;return'<option value="'+E(ov)+'"'+(String(ov)===String(val)?' selected':'')+'>'+E(ol)+'</option>'}).join('')+'</select>';
  else if(f.type==='textarea')h='<textarea class="in" id="'+id+'" name="'+f.k+'" placeholder="'+E(f.ph||'')+'">'+E(val)+'</textarea>';
  else if(f.type==='switch')h='<label class="switch"><input type="checkbox" id="'+id+'" name="'+f.k+'"'+(val?' checked':'')+'><i></i></label>';
  else h='<input class="in" id="'+id+'" name="'+f.k+'" type="'+(f.type||'text')+'" value="'+E(val)+'" placeholder="'+E(f.ph||'')+'"'+(f.req?' required':'')+'>';
  return'<div class="field" style="'+(f.full?'grid-column:1/-1':'')+'"><label for="'+id+'">'+E(f.label)+(f.req?' *':'')+'</label>'+h+(f.hint?'<span class="hint">'+E(f.hint)+'</span>':'')+'</div>'}).join('')};
TS.form=function(spec,v){return'<form class="frow" onsubmit="return false" novalidate>'+TS.fields(spec,v)+'</form>'};
TS.read=function(root,spec){var o={};spec.forEach(function(f){var el=$('[name="'+f.k+'"]',root);if(!el)return;o[f.k]=f.type==='switch'?el.checked:(f.type==='number'?+el.value||0:el.value.trim())});return o};
TS.valid=function(root,spec){var ok=true;spec.forEach(function(f){var el=$('[name="'+f.k+'"]',root);if(f.req&&el&&!el.value.trim()){ok=false;el.style.borderColor='var(--rose)';el.addEventListener('input',function(){el.style.borderColor=''},{once:true})}});if(!ok)TS.toast('Fill in the required fields.',true);return ok};

/* ---------- table ---------- */
TS.table=function(host,o){var st={sort:o.sort||null,dir:o.dir||1,page:1,size:o.size||10,rows:[]};
  host.innerHTML='<div class="tw"></div><div class="pager"></div>';var tw=$('.tw',host),pg=$('.pager',host);
  function filtered(){var q=o.q?o.q.value.trim().toLowerCase():'';var r=(typeof o.rows==='function'?o.rows():o.rows).filter(function(x){
      if(q&&!(o.search||[]).some(function(k){return String(typeof k==='function'?k(x):x[k]).toLowerCase().indexOf(q)>-1}))return false;
      return(o.filters||[]).every(function(f){var v=f.el.value;return!v||v==='all'||String(f.get?f.get(x):x[f.k])===v})});
    if(st.sort){var c=o.cols.filter(function(c){return c.k===st.sort})[0]||{k:st.sort};r=r.slice().sort(function(a,b){var x=c.val?c.val(a):a[c.k],y=c.val?c.val(b):b[c.k];if(typeof x==='string')return x.localeCompare(y)*st.dir;return((x>y)-(x<y))*st.dir})}return r}
  function render(){var r=filtered(),tot=r.length,pages=Math.max(1,Math.ceil(tot/st.size));if(st.page>pages)st.page=pages;var sl=r.slice((st.page-1)*st.size,st.page*st.size);st.rows=r;
    if(!tot){tw.innerHTML='<div class="empty"><div class="ic">'+TS.ic(o.emptyIcon||'search')+'</div><h4>'+E((o.empty&&o.empty.title)||'Nothing matches')+'</h4><p class="mb0">'+E((o.empty&&o.empty.text)||'Try a different search or clear the filters.')+'</p></div>';pg.style.display='none';return}
    pg.style.display='';
    tw.innerHTML='<table class="t"><thead><tr>'+(o.select?'<th style="width:40px"><input type="checkbox" class="chk" data-all></th>':'')+o.cols.map(function(c){return'<th class="'+(c.sort===false?'':'s')+' '+(c.cls||'')+'" data-k="'+c.k+'">'+E(c.label)+(st.sort===c.k?'<span class="ar">'+(st.dir>0?'▲':'▼')+'</span>':'')+'</th>'}).join('')+'</tr></thead><tbody>'+sl.map(function(x){return'<tr data-id="'+E(x.id)+'" class="'+(o.onRow?'click':'')+'">'+(o.select?'<td><input type="checkbox" class="chk" data-sel></td>':'')+o.cols.map(function(c){return'<td class="'+(c.cls||'')+'">'+(c.render?c.render(x):E(x[c.k]))+'</td>'}).join('')+'</tr>'}).join('')+'</tbody></table>';
    var a=(st.page-1)*st.size+1,b=Math.min(tot,st.page*st.size);var btns='';for(var i=1;i<=pages;i++){if(pages>7&&i!==1&&i!==pages&&Math.abs(i-st.page)>1){if(!/…/.test(btns.slice(-30)))btns+='<span style="padding:0 4px">…</span>';continue}btns+='<button class="btn xs '+(i===st.page?'btn-primary':'')+'" data-p="'+i+'">'+i+'</button>'}
    pg.innerHTML='<span>Showing <b>'+a+'–'+b+'</b> of <b>'+tot+'</b></span><div class="pg"><button class="btn xs" data-p="'+(st.page-1)+'" '+(st.page<2?'disabled':'')+'>Prev</button>'+btns+'<button class="btn xs" data-p="'+(st.page+1)+'" '+(st.page>=pages?'disabled':'')+'>Next</button></div>'}
  host.addEventListener('click',function(e){var th=e.target.closest('th.s');if(th){var k=th.dataset.k;st.dir=st.sort===k?-st.dir:1;st.sort=k;render();return}
    var p=e.target.closest('[data-p]');if(p){st.page=+p.dataset.p;render();return}
    if(e.target.closest('[data-all]')){var on=e.target.checked;$$('[data-sel]',host).forEach(function(c){c.checked=on});return}
    if(e.target.closest('input,button,a,.dd'))return;var tr=e.target.closest('tr[data-id]');if(tr&&o.onRow)o.onRow(tr.dataset.id)});
  if(o.q)o.q.addEventListener('input',TS.debounce(function(){st.page=1;render()},120));
  (o.filters||[]).forEach(function(f){f.el.addEventListener('change',function(){st.page=1;render()})});
  render();return{render:render,state:st,selected:function(){return $$('tr[data-id]',host).filter(function(tr){var c=$('[data-sel]',tr);return c&&c.checked}).map(function(tr){return tr.dataset.id})}}};

/* ---------- charts (inline SVG, no dependencies) ---------- */
var CH=TS.chart={};
function smooth(p){if(p.length<3)return'M'+p.map(function(a){return a.join(',')}).join('L');var s='M'+p[0].join(',');for(var i=0;i<p.length-1;i++){var a=p[i-1]||p[i],b=p[i],c=p[i+1],e=p[i+2]||c,t=.18;s+='C'+(b[0]+(c[0]-a[0])*t)+','+(b[1]+(c[1]-a[1])*t)+' '+(c[0]-(e[0]-b[0])*t)+','+(c[1]-(e[1]-b[1])*t)+' '+c[0]+','+c[1]}return s}
CH.area=function(host,o){var W=640,H=o.h||250,pl=44,pr=14,pt=14,pb=28,all=[].concat.apply([],o.series.map(function(s){return s.data})),mx=Math.max.apply(null,all)*1.1||1,n=o.labels.length,id='g'+Math.random().toString(36).slice(2,6);
  var x=function(i){return pl+(W-pl-pr)*i/(n-1)},y=function(v){return pt+(H-pt-pb)*(1-v/mx)};var out='<svg viewBox="0 0 '+W+' '+H+'" role="img" aria-label="'+E(o.label||'Chart')+'"><defs>'+o.series.map(function(s,i){return'<linearGradient id="'+id+i+'" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="'+s.color+'" stop-opacity=".28"/><stop offset="1" stop-color="'+s.color+'" stop-opacity="0"/></linearGradient>'}).join('')+'</defs>';
  for(var g=0;g<=4;g++){var gy=pt+(H-pt-pb)*g/4;out+='<line class="gl" x1="'+pl+'" x2="'+(W-pr)+'" y1="'+gy+'" y2="'+gy+'"/><text x="'+(pl-8)+'" y="'+(gy+4)+'" text-anchor="end">'+(o.fmt?o.fmt(mx*(1-g/4)):Math.round(mx*(1-g/4)))+'</text>'}
  o.labels.forEach(function(l,i){if(n>8&&i%2)return;out+='<text x="'+x(i)+'" y="'+(H-6)+'" text-anchor="middle">'+E(l)+'</text>'});
  o.series.forEach(function(s,si){var pts=s.data.map(function(v,i){return[x(i),y(v)]}),ln=smooth(pts);out+='<path d="'+ln+'L'+x(n-1)+','+(H-pb)+'L'+x(0)+','+(H-pb)+'Z" fill="url(#'+id+si+')"/><path class="ln" d="'+ln+'" stroke="'+s.color+'"/>';s.data.forEach(function(v,i){out+='<circle cx="'+x(i)+'" cy="'+y(v)+'" r="'+(n>14?0:3.5)+'" fill="var(--surface)" stroke="'+s.color+'" stroke-width="2"><title>'+E(s.name||'')+' · '+E(o.labels[i])+': '+(o.fmt?o.fmt(v):v)+'</title></circle>'})});
  host.innerHTML='<div class="chart">'+out+'</svg></div>'};
CH.bars=function(host,o){var W=640,H=o.h||250,pl=44,pr=10,pt=12,pb=28,k=o.series.length,n=o.labels.length,all=[].concat.apply([],o.series.map(function(s){return s.data})),mx=Math.max.apply(null,all)*1.12||1;
  var gw=(W-pl-pr)/n,bw=Math.min(34,gw*.62/k),out='<svg viewBox="0 0 '+W+' '+H+'" role="img" aria-label="'+E(o.label||'Chart')+'">';
  for(var g=0;g<=4;g++){var gy=pt+(H-pt-pb)*g/4;out+='<line class="gl" x1="'+pl+'" x2="'+(W-pr)+'" y1="'+gy+'" y2="'+gy+'"/><text x="'+(pl-8)+'" y="'+(gy+4)+'" text-anchor="end">'+(o.fmt?o.fmt(mx*(1-g/4)):Math.round(mx*(1-g/4)))+'</text>'}
  o.labels.forEach(function(l,i){var cx=pl+gw*i+gw/2;out+='<text x="'+cx+'" y="'+(H-6)+'" text-anchor="middle">'+E(l)+'</text>';o.series.forEach(function(s,si){var v=s.data[i],h=(H-pt-pb)*v/mx,bx=cx-(bw*k)/2+bw*si;out+='<rect class="bar" x="'+bx+'" y="'+(H-pb-h)+'" width="'+(bw-3)+'" height="'+h+'" rx="5" fill="'+s.color+'"><title>'+E(s.name||'')+' · '+E(l)+': '+(o.fmt?o.fmt(v):v)+'</title></rect>'})});
  host.innerHTML='<div class="chart">'+out+'</svg></div>'};
CH.donut=function(host,o){var R=70,C=2*Math.PI*R,tot=TS.sum(o.data,1)||1,off=0,out='<svg viewBox="0 0 180 180" role="img" aria-label="'+E(o.label||'Breakdown')+'"><circle cx="90" cy="90" r="'+R+'" fill="none" stroke="var(--line2)" stroke-width="20"/>';
  o.data.forEach(function(x){var len=C*x[1]/tot;out+='<circle cx="90" cy="90" r="'+R+'" fill="none" stroke="'+x[2]+'" stroke-width="20" stroke-dasharray="'+Math.max(0,len-2)+' '+C+'" stroke-dashoffset="'+(-off)+'" transform="rotate(-90 90 90)" stroke-linecap="butt"><title>'+E(x[0])+': '+x[1]+'</title></circle>';off+=len});
  host.innerHTML='<div class="donut">'+out+'</svg><b><span>'+(o.center||'')+'<small>'+E(o.sub||'')+'</small></span></b></div>'};
TS.spark=function(data,color){var W=120,H=46,mx=Math.max.apply(null,data),mn=Math.min.apply(null,data),r=mx-mn||1,p=data.map(function(v,i){return[W*i/(data.length-1),H-6-(H-12)*(v-mn)/r]}),ln=smooth(p),id='s'+Math.random().toString(36).slice(2,6);
  return'<svg class="spark" viewBox="0 0 '+W+' '+H+'" preserveAspectRatio="none" aria-hidden="true"><defs><linearGradient id="'+id+'" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="'+color+'" stop-opacity=".25"/><stop offset="1" stop-color="'+color+'" stop-opacity="0"/></linearGradient></defs><path d="'+ln+'L'+W+','+H+'L0,'+H+'Z" fill="url(#'+id+')"/><path d="'+ln+'" fill="none" stroke="'+color+'" stroke-width="2" stroke-linecap="round"/></svg>'};
TS.statCard=function(o){return'<div class="card stat"><div class="lbl"><span class="ic '+(o.c||'')+'">'+TS.ic(o.icon)+'</span>'+E(o.label)+'</div><div class="val">'+o.value+'</div><div class="row gap8">'+(o.delta!=null?'<span class="delta '+(o.delta<0?'dn':o.delta===0?'flat':'')+'">'+(o.delta<0?'▼':o.delta>0?'▲':'•')+' '+Math.abs(o.delta)+'%</span>':'')+'<span class="xs soft">'+E(o.note||'')+'</span></div>'+(o.spark?TS.spark(o.spark,o.color||'#2458d6'):'')+'</div>'};

/* ---------- navigation + shell ---------- */
var U=TS.db.col('users');
function badge(k){var n=0;if(k==='leads')n=TS.db.col('leads').all().filter(function(x){return x.stage==='new'}).length;if(k==='tickets')n=TS.db.col('tickets').all().filter(function(x){return x.status==='Open'||x.status==='In progress'}).length;if(k==='messages')n=TS.db.col('messages').all().filter(function(x){return!x.read}).length;return n?'<span class="badge">'+n+'</span>':''}
var NAV=[
 ['Overview',[['dashboard','index.html','Dashboard','grid'],['analytics','analytics.html','Analytics','activity']]],
 ['Sales & clients',[['leads','leads.html','Leads','target'],['clients','clients.html','Clients','briefcase'],['invoices','invoices.html','Invoices','receipt']]],
 ['Delivery',[['projects','projects.html','Projects','rocket'],['tickets','tickets.html','Support tickets','life'],['messages','messages.html','Inbox','inbox']]],
 ['Website content',[['content','content.html','Site content','file'],['portfolio','portfolio.html','Portfolio','monitor'],['insights','insights.html','Insights','file'],['services','services.html','Services & solutions','layers'],['careers','careers.html','Careers','users'],['seo','seo.html','Pages & SEO','search'],['media','media.html','Media library','image']]],
 ['Organisation',[['team','team.html','Team','user'],['roles','roles.html','Users & roles','key'],['activity','activity.html','Activity log','clock'],['settings','settings.html','Settings','settings']]]
];
TS.nav=NAV;
function shell(){var view=$('#view');if(!view)return;var me=TS.me()||{name:'Guest',role:''};
  var side='<aside class="side" id="side"><a class="brand" href="index.html"><img src="../assets/img/logo-mark-white.png" alt=""><div><b>Tech<i>Sate</i></b><small>ADMIN CONSOLE</small></div></a><nav aria-label="Admin">'+NAV.map(function(g){return'<div class="grp">'+g[0]+'</div>'+g[1].map(function(i){return'<a href="'+i[1]+'" class="'+(i[0]===page?'on':'')+'" '+(i[0]===page?'aria-current="page"':'')+' title="'+i[2]+'">'+TS.ic(i[3])+'<span>'+i[2]+'</span>'+badge(i[0])+'</a>'}).join('')}).join('')+'</nav><div class="foot"><a class="me" href="settings.html#profile">'+TS.av(me.name)+'<div><b>'+E(me.name)+'</b><small>'+E(me.role)+'</small></div></a></div></aside>';
  var notes=TS.db.col('notifications').all(),unread=notes.filter(function(n){return!n.read}).length;
  var top='<header class="top"><button class="icon-btn menu-btn" id="menuBtn" aria-label="Open menu">'+TS.ic('menu')+'</button><button class="icon-btn collapse-btn" id="colBtn" aria-label="Collapse sidebar">'+TS.ic('sidebar')+'</button><button class="search" id="palBtn" aria-label="Search">'+TS.ic('search')+'<span>Search leads, clients, projects…</span><kbd>Ctrl K</kbd></button><div class="grow"></div>'
   +'<div class="dd hide-m"><button class="btn btn-primary sm" data-dd>'+TS.ic('plus')+'New</button><div class="dd-m"><a href="leads.html?new=1">'+TS.ic('target')+'Lead</a><a href="projects.html?new=1">'+TS.ic('rocket')+'Project</a><a href="invoices.html?new=1">'+TS.ic('receipt')+'Invoice</a><a href="insights.html?new=1">'+TS.ic('file')+'Article</a><a href="tickets.html?new=1">'+TS.ic('life')+'Ticket</a></div></div>'
   +'<a class="icon-btn hide-m" href="../index.html" target="_blank" rel="noopener" title="View website" aria-label="View website">'+TS.ic('external')+'</a><button class="icon-btn" id="langBtn" aria-label="Switch language">'+(TS.lang==='ar'?'EN':'ع')+'</button><button class="icon-btn" id="themeBtn" aria-label="Toggle theme">'+TS.ic('moon')+'</button>'
   +'<div class="dd"><button class="icon-btn" data-dd aria-label="Notifications">'+TS.ic('bell')+(unread?'<span class="dot"></span>':'')+'</button><div class="dd-m notif"><div class="nh"><h4>Notifications</h4><button class="btn xs ghost" id="readAll">Mark all read</button></div>'+notes.map(function(n){return'<a class="ni '+(n.read?'':'un')+'" href="'+n.href+'"><span class="ic">'+TS.ic(n.icon)+'</span><div><b>'+E(n.title)+'</b><p>'+E(n.text)+'</p><small class="soft">'+TS.ago(n.at)+'</small></div></a>'}).join('')+'</div></div>'
   +'<div class="dd"><button class="row" data-dd style="background:none;border:0;cursor:pointer;gap:10px" aria-label="Account menu">'+TS.av(me.name,'sm')+'</button><div class="dd-m"><div style="padding:10px 12px"><b style="font:700 .88rem var(--f1)">'+E(me.name)+'</b><div class="xs soft">'+E(me.email||'')+'</div></div><hr><a href="settings.html#profile">'+TS.ic('user')+'My profile</a><a href="settings.html">'+TS.ic('settings')+'Settings</a><a href="../index.html" target="_blank" rel="noopener">'+TS.ic('external')+'View website</a><hr><button class="dang" id="outBtn">'+TS.ic('logout')+'Sign out</button></div></div></header>';
  var app=d.createElement('div');app.className='app'+(localStorage.getItem('tsa:col')==='1'?' collapsed':'');app.id='app';
  app.innerHTML=side+'<div class="main">'+top+'<main class="content" id="main" tabindex="-1"></main></div><div class="scrim" id="scrim"></div>';
  $('#main',app).appendChild(view);B.insertBefore(app,B.firstChild);
  d.title=(B.getAttribute('data-title')||'Admin')+' | TechSate Admin';
  $('#menuBtn').onclick=function(){app.classList.add('open')};$('#scrim').onclick=function(){app.classList.remove('open')};
  $('#colBtn').onclick=function(){app.classList.toggle('collapsed');localStorage.setItem('tsa:col',app.classList.contains('collapsed')?'1':'0')};
  $('#themeBtn').onclick=function(){TS.setTheme(d.documentElement.dataset.theme==='dark'?'light':'dark')};
  $('#outBtn').onclick=TS.logout;$('#langBtn').onclick=TS.toggleLang;$('#palBtn').onclick=palette;
  $('#readAll').onclick=function(e){e.stopPropagation();var c=TS.db.col('notifications');c.all().forEach(function(n){c.update(n.id,{read:true})});$$('.notif .un').forEach(function(x){x.classList.remove('un')});var dt=$('.top .dot');if(dt)dt.remove();TS.toast('All caught up')};
}
d.addEventListener('click',function(e){var b=e.target.closest('[data-dd]');$$('.dd.on').forEach(function(x){if(!b||x!==b.closest('.dd'))x.classList.remove('on')});if(b){e.stopPropagation();b.closest('.dd').classList.toggle('on')}});
d.addEventListener('keydown',function(e){if((e.ctrlKey||e.metaKey)&&e.key.toLowerCase()==='k'){e.preventDefault();palette()}else if(e.key==='/'&&!/INPUT|TEXTAREA|SELECT/.test((e.target||{}).tagName)&&!(e.target||{}).isContentEditable){e.preventDefault();palette()}else if(e.key==='Escape')$$('.dd.on').forEach(function(x){x.classList.remove('on')})});

/* ---------- command palette ---------- */
function palette(){if($('.pal'))return;var items=[];NAV.forEach(function(g){g[1].forEach(function(i){items.push({g:'Pages',t:i[2],h:i[1],i:i[3],s:g[0]})})});
  TS.db.col('leads').all().forEach(function(x){items.push({g:'Leads',t:x.name+' · '+x.org,h:'leads.html?open='+x.id,i:'target',s:x.stage})});
  TS.db.col('clients').all().forEach(function(x){items.push({g:'Clients',t:x.name,h:'clients.html?open='+x.id,i:'briefcase',s:x.sector})});
  TS.db.col('projects').all().forEach(function(x){items.push({g:'Projects',t:x.name,h:'projects.html?open='+x.id,i:'rocket',s:x.status})});
  TS.db.col('invoices').all().forEach(function(x){items.push({g:'Invoices',t:x.id+' · '+TS.lookup.client(x.client).name,h:'invoices.html?open='+encodeURIComponent(x.id),i:'receipt',s:x.status})});
  TS.db.col('tickets').all().forEach(function(x){items.push({g:'Tickets',t:x.id+' · '+x.subject,h:'tickets.html?open='+x.id,i:'life',s:x.status})});
  TS.db.col('users').all().forEach(function(x){items.push({g:'People',t:x.name,h:'team.html?open='+x.id,i:'user',s:x.role})});
  [['New lead','leads.html?new=1','plus'],['New project','projects.html?new=1','plus'],['New invoice','invoices.html?new=1','plus'],['Write an article','insights.html?new=1','file'],['Toggle dark mode','#theme','moon'],['Sign out','#out','logout']].forEach(function(a){items.push({g:'Actions',t:a[0],h:a[1],i:a[2],s:''})});
  var ov=d.createElement('div');ov.className='ov';ov.innerHTML='<div class="pal" role="combobox" aria-expanded="true"><input id="palIn" placeholder="Search or run a command…" aria-label="Search" autocomplete="off"><div class="res"></div></div>';B.appendChild(ov);var inp=$('#palIn',ov);requestAnimationFrame(function(){ov.classList.add('on');inp.focus()});
  var _x=0,res=$('.res',ov),sel=0,cur=[];
  function draw(){var q=inp.value.trim().toLowerCase();cur=items.filter(function(x){return!q||(x.t+' '+x.s+' '+x.g).toLowerCase().indexOf(q)>-1}).slice(0,q?30:14);if(sel>=cur.length)sel=0;var last='',h='';cur.forEach(function(x,n){if(x.g!==last){h+='<div class="gh">'+x.g+'</div>';last=x.g}h+='<a href="'+x.h+'" data-n="'+n+'" class="'+(n===sel?'on':'')+'">'+TS.ic(x.i)+E(x.t)+'<small>'+E(x.s)+'</small></a>'});res.innerHTML=h||'<div class="empty"><h4>No results</h4><p class="mb0">Try a client name, project or invoice number.</p></div>'}
  function close(){ov.classList.remove('on');setTimeout(function(){ov.remove()},250)}
  function go(x){if(!x)return;close();if(x.h==='#theme')$('#themeBtn').click();else if(x.h==='#out')TS.logout();else location.href=x.h}
  inp.oninput=function(){sel=0;draw()};inp.onkeydown=function(e){if(e.key==='ArrowDown'){e.preventDefault();sel=Math.min(cur.length-1,sel+1);draw();var a=$('.on',res);a&&a.scrollIntoView({block:'nearest'})}else if(e.key==='ArrowUp'){e.preventDefault();sel=Math.max(0,sel-1);draw();var a2=$('.on',res);a2&&a2.scrollIntoView({block:'nearest'})}else if(e.key==='Enter'){e.preventDefault();go(cur[sel])}else if(e.key==='Escape')close()};
  res.onclick=function(e){var a=e.target.closest('a');if(a){e.preventDefault();go(cur[+a.dataset.n])}};ov.onclick=function(e){if(e.target===ov)close()};draw()}

TS.log=function(action,target,icon){var m=TS.session();TS.db.col('activity').add({user:m?m.id:'u1',action:action,target:target,icon:icon||'activity',at:new Date().toISOString()})};
/* ---------- boot ---------- */
if(page!=='login')shell();
d.documentElement.classList.remove('nojs');
TS.ready=function(f){f()};
/* in-page drag helper for kanban boards: TS.dnd(host,'.kcard','.kcol',function(cardId,colKey){}) */
TS.dnd=function(host,cardSel,colSel,onDrop){var dragId=null;
  host.addEventListener('dragstart',function(e){var c=e.target.closest(cardSel);if(!c)return;dragId=c.dataset.id;c.classList.add('drag');e.dataTransfer.effectAllowed='move';try{e.dataTransfer.setData('text/plain',dragId)}catch(x){}});
  host.addEventListener('dragend',function(e){var c=e.target.closest(cardSel);if(c)c.classList.remove('drag');$$(colSel,host).forEach(function(x){x.classList.remove('over')})});
  host.addEventListener('dragover',function(e){var c=e.target.closest(colSel);if(c){e.preventDefault();$$(colSel,host).forEach(function(x){x.classList.toggle('over',x===c)})}});
  host.addEventListener('drop',function(e){var c=e.target.closest(colSel);if(!c||!dragId)return;e.preventDefault();$$(colSel,host).forEach(function(x){x.classList.remove('over')});onDrop(dragId,c.dataset.key);dragId=null})};
/* translate once the page script has drawn, then anything added later */
if(TS.lang==='ar')setTimeout(function(){tr(B);new MutationObserver(function(m){m.forEach(function(x){Array.prototype.forEach.call(x.addedNodes,tr)})}).observe(B,{childList:true,subtree:true})},0);
})();
