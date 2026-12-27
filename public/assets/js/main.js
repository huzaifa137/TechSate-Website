/* Dev safety: on localhost, remove any service worker / caches left by other projects on this port */
(function(){var h=location.hostname;if(!(h==='localhost'||h==='127.0.0.1')||!('serviceWorker' in navigator))return;
navigator.serviceWorker.getRegistrations().then(function(rs){if(!rs.length)return;Promise.all(rs.map(function(r){return r.unregister()})).then(function(){return window.caches?caches.keys().then(function(k){return Promise.all(k.map(function(x){return caches.delete(x)}))}):0}).then(function(){location.reload()})}).catch(function(){})})();
/* TechSate Technologies — interactions */
(function(){
  'use strict';
  var d=document,$=function(s,c){return(c||d).querySelector(s)},$$=function(s,c){return Array.prototype.slice.call((c||d).querySelectorAll(s))};
  var EMAIL=d.body.getAttribute('data-email')||'hello@techsate.com';
  d.documentElement.classList.remove('nojs');

  /* header shadow + back to top + reading progress */
  var hdr=$('.hdr'),btt=$('.btt'),rp=$('.rp');
  function onScroll(){
    var y=window.scrollY||0;
    if(hdr)hdr.classList.toggle('scrolled',y>10);
    if(btt)btt.classList.toggle('on',y>700);
    if(rp){var h=d.documentElement.scrollHeight-window.innerHeight;rp.style.width=(h>0?y/h*100:0)+'%';}
  }
  window.addEventListener('scroll',onScroll,{passive:true});onScroll();
  if(btt)btt.addEventListener('click',function(){window.scrollTo({top:0,behavior:'smooth'})});

  /* mobile drawer */
  var dr=$('.drawer'),bg=$('.burger');
  function tg(on){if(!dr)return;dr.classList.toggle('on',on);d.body.style.overflow=on?'hidden':'';if(bg)bg.setAttribute('aria-expanded',on)}
  if(bg)bg.addEventListener('click',function(){tg(true)});
  $$('[data-close]').forEach(function(e){e.addEventListener('click',function(){tg(false)})});
  if(dr)dr.addEventListener('click',function(e){if(e.target===dr)tg(false)});
  d.addEventListener('keydown',function(e){if(e.key==='Escape')tg(false)});

  /* reveal on scroll */
  var rv=$$('.rv');
  if('IntersectionObserver' in window){
    var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target)}})},{threshold:.12,rootMargin:'0px 0px -40px 0px'});
    rv.forEach(function(e){io.observe(e)});
  }else rv.forEach(function(e){e.classList.add('in')});

  /* counters */
  function count(el){
    var to=parseFloat(el.getAttribute('data-count')),suf=el.getAttribute('data-suf')||'',dec=(el.getAttribute('data-count').split('.')[1]||'').length,t0=null,dur=1600;
    function f(t){if(!t0)t0=t;var p=Math.min((t-t0)/dur,1),e=1-Math.pow(1-p,3);el.textContent=(to*e).toFixed(dec)+suf;if(p<1)requestAnimationFrame(f)}
    requestAnimationFrame(f);
  }
  var cs=$$('[data-count]');
  if('IntersectionObserver' in window){
    var co=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){count(e.target);co.unobserve(e.target)}})},{threshold:.6});
    cs.forEach(function(e){co.observe(e)});
  }

  /* image fallbacks (photos are hot-linked; fall back to gradient if offline) */
  $$('.ph img,.ind img').forEach(function(im){
    var host=im.closest('.ph,.ind');
    function fail(){host.classList.add('failed')}
    if(im.complete&&im.naturalWidth===0)fail();else im.addEventListener('error',fail);
  });

  /* FAQ */
  $$('.fi').forEach(function(it){
    var q=$('.fq',it),a=$('.fa',it);
    q.addEventListener('click',function(){
      var on=!it.classList.contains('on');
      $$('.fi.on').forEach(function(o){if(o!==it){o.classList.remove('on');$('.fa',o).style.maxHeight=0}});
      it.classList.toggle('on',on);a.style.maxHeight=on?a.scrollHeight+'px':0;
      q.setAttribute('aria-expanded',on);
    });
  });

  /* portfolio filters */
  var fbs=$$('.fb');
  fbs.forEach(function(b){b.addEventListener('click',function(){
    fbs.forEach(function(x){x.classList.remove('on')});b.classList.add('on');
    var f=b.getAttribute('data-f');
    $$('[data-cat]').forEach(function(c){var show=f==='all'||c.getAttribute('data-cat').split(' ').indexOf(f)>-1;c.style.display=show?'':'none'});
  })});

  /* hero 3D tilt */
  var stage=$('.stage');
  if(stage&&window.matchMedia('(min-width:1101px) and (prefers-reduced-motion:no-preference)').matches){
    var m=$('.main',stage);
    stage.addEventListener('mousemove',function(e){
      var r=stage.getBoundingClientRect(),x=(e.clientX-r.left)/r.width-.5,y=(e.clientY-r.top)/r.height-.5;
      m.style.transform='rotateY('+(-9+x*8)+'deg) rotateX('+(5-y*8)+'deg) rotateZ(.4deg)';
    });
    stage.addEventListener('mouseleave',function(){m.style.transform=''});
  }

  /* scroll-spy table of contents */
  var toc=$$('.toc a');
  if(toc.length&&'IntersectionObserver' in window){
    var secs=toc.map(function(a){return $(a.getAttribute('href'))}).filter(Boolean);
    var so=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){toc.forEach(function(a){a.classList.toggle('on',a.getAttribute('href')==='#'+e.target.id)})}})},{rootMargin:'-30% 0px -60% 0px'});
    secs.forEach(function(s){so.observe(s)});
  }

  /* validation helper */
  function valid(form){
    var ok=true;
    $$('[required]',form).forEach(function(f){
      var wrap=f.closest('.fld'),bad=!f.value.trim()||(f.type==='email'&&!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(f.value));
      if(wrap)wrap.classList.toggle('err',bad);if(bad)ok=false;
    });
    return ok;
  }
  function mail(subject,body){
    window.location.href='mailto:'+EMAIL+'?subject='+encodeURIComponent(subject)+'&body='+encodeURIComponent(body);
  }

  /* form delivery: POST to the endpoint, fall back to the visitor's email app */
  var me=d.querySelector('script[src$="assets/js/main.js"]');
  var ROOT=me?me.getAttribute('src').replace('assets/js/main.js',''):'';
  var API_PATH=ROOT+'api/contact';
  var T0=Date.now();
  $$('input[name="ts"]').forEach(function(i){i.value=T0});
  function T(s){return(window.TSI18N&&window.TSI18N.t)?window.TSI18N.t(s):s}
  function deliver(payload,done){
    if(location.protocol==='file:'){done(false,'',true);return}
    var ctrl=window.AbortController?new AbortController():null,to=setTimeout(function(){if(ctrl)ctrl.abort()},12000);
    fetch(API_PATH,{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':(d.querySelector('meta[name="csrf-token"]')||{}).content||''},body:JSON.stringify(payload),signal:ctrl?ctrl.signal:undefined})
      .then(function(r){return r.json().catch(function(){return{}}).then(function(j){return{s:r.status,j:j}})})
      .then(function(x){clearTimeout(to);if(x.j&&x.j.ok)done(true);else if(x.j&&x.j.error&&x.s>=400&&x.s!==404&&x.s!==500)done(false,x.j.error,false);else done(false,'',true)})
      .catch(function(){clearTimeout(to);done(false,'',true)});
  }
  function status(el,msg,bad){if(!el)return;el.textContent=msg;el.className='fstat'+(bad?' bad':'')}

  var cf=$('#contact-form');
  if(cf){cf.addEventListener('submit',function(e){
    e.preventDefault();if(!valid(cf))return;
    var f=function(n){return(cf.elements[n]&&cf.elements[n].value)||''},btn=$('button[type=submit]',cf),st=$('#fstat');
    var p={name:f('name'),email:f('email'),organisation:f('organisation'),project:f('project'),message:f('message'),website:f('website'),ts:f('ts'),subject:'Project enquiry'+(f('organisation')?' — '+f('organisation'):'')};
    btn.disabled=true;status(st,T('Sending…'));
    deliver(p,function(ok,err,fb){
      btn.disabled=false;
      if(ok){status(st,T('Thank you. Your enquiry has been sent. We will reply within one business day.'));cf.reset();$$('input[name="ts"]',cf).forEach(function(i){i.value=Date.now()})}
      else if(fb){status(st,T('Opening your email app so you can send the enquiry…'));mail(p.subject,'Name: '+p.name+'\nEmail: '+p.email+'\nOrganisation: '+(p.organisation||'—')+'\nInterest: '+(p.project||'—')+'\n\n'+p.message)}
      else status(st,err||T('Something went wrong. Please try again.'),true);
    });
  })}

  /* newsletter */
  $$('.nl').forEach(function(f){f.addEventListener('submit',function(e){
    e.preventDefault();var i=$('input',f),b=$('button',f);if(!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(i.value)){i.focus();return}
    var p={name:'Newsletter subscriber',email:i.value,subject:'Newsletter subscription',message:'Please add me to the TechSate insights list.',ts:T0-5000};
    b.disabled=true;
    deliver(p,function(ok,err,fb){b.disabled=false;
      if(ok){i.value='';i.placeholder=T('Thank you, you are subscribed.')}
      else if(fb)mail('Subscribe to TechSate insights','Please add me to the TechSate insights list: '+i.value);
      else{i.value='';i.placeholder=err||T('Please try again later.')}});
  })});

  /* project wizard */
  var wz=$('#wizard');
  if(wz){
    var steps=$$('.wiz-step',wz),bars=$$('.wiz-top i',wz),cur=0,data={};
    function show(n){
      cur=n;steps.forEach(function(s,i){s.classList.toggle('on',i===n)});bars.forEach(function(b,i){b.classList.toggle('on',i<=n)});
      if(n===steps.length-1)summary();
      var top=wz.getBoundingClientRect().top+window.scrollY-120;window.scrollTo({top:top,behavior:'smooth'});
    }
    $$('.opt',wz).forEach(function(o){
      o.addEventListener('click',function(e){
        e.preventDefault();var inp=$('input',o),grp=inp.name;
        if(inp.type==='radio'){$$('input[name="'+grp+'"]',wz).forEach(function(x){x.closest('.opt').classList.remove('on')});inp.checked=true;o.classList.add('on')}
        else{inp.checked=!inp.checked;o.classList.toggle('on',inp.checked)}
      });
    });
    function collect(){
      data={};
      ['type','timeline','budget'].forEach(function(g){var c=$$('input[name="'+g+'"]:checked',wz).map(function(x){return x.value});data[g]=c.join(', ')||'Not specified'});
      data.features=$$('input[name="features"]:checked',wz).map(function(x){return x.value}).join(', ')||'Not specified';
      ['name','email','org','role','brief'].forEach(function(n){data[n]=($('[name="'+n+'"]',wz)||{}).value||''});
    }
    function summary(){
      collect();
      $('#sum',wz).innerHTML=[['Project type',data.type],['Key capabilities',data.features],['Timeline',data.timeline],['Budget range',data.budget],['Organisation',data.org||'—'],['Contact',(data.name||'—')+' · '+(data.email||'—')]].map(function(r){return'<div><span>'+r[0]+'</span><b>'+r[1].replace(/</g,'&lt;')+'</b></div>'}).join('');
    }
    $$('[data-next]',wz).forEach(function(b){b.addEventListener('click',function(){
      var s=steps[cur];if(s.hasAttribute('data-req')&&!valid(s))return;
      if(cur===0&&!$$('input[name="type"]:checked',wz).length){$('#terr',wz).style.display='block';return}
      $('#terr',wz).style.display='none';show(Math.min(cur+1,steps.length-1));
    })});
    $$('[data-prev]',wz).forEach(function(b){b.addEventListener('click',function(){show(Math.max(cur-1,0))})});
    var send=$('#wiz-send');
    if(send)send.addEventListener('click',function(){
      collect();var st=$('#wiz-status');
      var msg='PROJECT BRIEF\n\nType: '+data.type+'\nCapabilities: '+data.features+'\nTimeline: '+data.timeline+'\nBudget: '+data.budget+'\n\nOrganisation: '+data.org+'\nContact: '+data.name+' ('+data.role+')\nEmail: '+data.email+'\n\nAbout the project:\n'+data.brief;
      var p={name:data.name,email:data.email,organisation:data.org,project:data.type,budget:data.budget,timeline:data.timeline,message:msg,subject:'Project brief — '+(data.org||data.name),website:($('[name="website"]',wz)||{}).value||'',ts:($('[name="ts"]',wz)||{}).value||''};
      send.disabled=true;status(st,T('Sending…'));
      deliver(p,function(ok,err,fb){send.disabled=false;
        if(ok)status(st,T('Thank you. Your brief has been sent. We will reply within one business day.'));
        else if(fb){status(st,T('Opening your email app so you can send the enquiry…'));mail(p.subject,msg)}
        else status(st,err||T('Something went wrong. Please try again.'),true)});
    });
    show(0);
  }

  /* floating WhatsApp button (injected on every page) */
  (function(){
    var NUM='256702082209',page=(d.title||'').split('|')[0].trim();
    var msg='Hello TechSate, I am on your website'+(page?' ('+page+')':'')+' and would like to discuss a project.';
    var a=d.createElement('a');
    a.className='wa-float';a.href='https://wa.me/'+NUM+'?text='+encodeURIComponent(msg);
    a.target='_blank';a.rel='noreferrer noopener';a.setAttribute('aria-label','Chat with TechSate on WhatsApp');
    a.innerHTML='<span class="wa-ic"><svg class="i" aria-hidden="true"><use href="#i-whatsapp"/></svg></span><span class="wa-lbl">Chat with us on WhatsApp</span>';
    d.body.appendChild(a);
    /* slide the label out once per session so visitors notice it */
    var seen=false;try{seen=sessionStorage.getItem('wa-peek')==='1'}catch(e){}
    if(!seen&&!window.matchMedia('(prefers-reduced-motion:reduce)').matches){
      setTimeout(function(){a.classList.add('peek');try{sessionStorage.setItem('wa-peek','1')}catch(e){}
        setTimeout(function(){a.classList.remove('peek')},5000)},2500);
    }
  })();

  /* number watermark on icon cards that do not have one (same look as the home page) */
  $$('.card').forEach(function(c){
    if(c.querySelector('.num')||c.querySelector('.tlink')||!c.querySelector('.ico'))return;
    var sibs=[].filter.call(c.parentNode.children,function(x){return x.classList&&x.classList.contains('card')});
    var n=sibs.indexOf(c)+1,el=d.createElement('span');
    el.className='num';el.setAttribute('aria-hidden','true');el.textContent=(n<10?'0':'')+n;
    c.insertBefore(el,c.firstChild);
  });

  /* cursor spotlight on cards (fine pointers only) */
  if(window.matchMedia&&window.matchMedia('(hover: hover) and (pointer: fine)').matches){
    $$('.card,.bento .b,.tech .tc').forEach(function(c){
      var raf=0,x=0,y=0;
      c.addEventListener('pointermove',function(e){
        var r=c.getBoundingClientRect();x=e.clientX-r.left;y=e.clientY-r.top;
        if(!raf)raf=requestAnimationFrame(function(){raf=0;c.style.setProperty('--mx',x+'px');c.style.setProperty('--my',y+'px')});
      });
    });
  }

  /* dark mode */
  $$('[data-theme-toggle]').forEach(function(b){b.addEventListener('click',function(){
    var cur=d.documentElement.getAttribute('data-theme')==='dark'?'light':'dark';
    d.documentElement.setAttribute('data-theme',cur);try{localStorage.setItem('ts-theme',cur)}catch(e){}
  })});

  /* guided demo tours */
  var dm=$('#demos');
  if(dm){
    var dtabs=$$('[data-dtab]'),panels=$$('[data-dpanel]'),timer=null,paused=false,inView=true,DUR=6000,
        reduce=window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches;
    var cur=function(){return panels.filter(function(p){return!p.hidden})[0]};
    function go(p,i){
      var st=$$('.dsteps button',p),sc=$$('.dscreen',p);
      st.forEach(function(b){b.classList.remove('on')});void p.offsetWidth;
      st.forEach(function(b,k){b.classList.toggle('on',k===i)});sc.forEach(function(s,k){s.classList.toggle('on',k===i)});
      p.setAttribute('data-i',i);plan();
    }
    function plan(){
      clearTimeout(timer);var p=cur();if(!p)return;var demo=$('.demo',p);
      demo.style.setProperty('--dur',DUR+'ms');demo.classList.toggle('paused',paused||reduce);
      if(paused||reduce||!inView||d.hidden)return;
      timer=setTimeout(function(){var n=$$('.dsteps button',p).length;go(p,((+p.getAttribute('data-i')||0)+1)%n)},DUR);
    }
    panels.forEach(function(p){$$('.dsteps button',p).forEach(function(b,i){b.addEventListener('click',function(){go(p,i)})})});
    dtabs.forEach(function(t){t.addEventListener('click',function(){
      dtabs.forEach(function(x){x.classList.toggle('on',x===t)});
      panels.forEach(function(p){p.hidden=p.getAttribute('data-dpanel')!==t.getAttribute('data-dtab')});go(cur(),0);
    })});
    $$('[data-dplay]').forEach(function(b){b.addEventListener('click',function(){
      paused=!paused;$$('[data-dplay] span').forEach(function(s){s.textContent=T(paused?'Play tour':'Pause tour')});$$('[data-dplay] use').forEach(function(u){u.setAttribute('href',paused?'#i-play':'#i-pause')});plan();
    })});
    if('IntersectionObserver' in window){new IntersectionObserver(function(es){inView=es[0].isIntersecting;plan()},{threshold:.25}).observe(dm)}
    d.addEventListener('visibilitychange',plan);
    var first=cur();if(first)go(first,0);
  }

  /* year */
  $$('[data-year]').forEach(function(e){e.textContent=new Date().getFullYear()});
})();
