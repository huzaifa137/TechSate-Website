#!/usr/bin/env python3
"""
Dark-mode readability audit for the TechSate website.

Loads every public page (desktop + mobile) plus interactive states (nav menus,
mobile drawer, demo screens, wizard steps, form errors, filters, hover) in the
chosen theme, hides all text, screenshots the page and measures the REAL contrast
between each piece of text and the pixels behind it (WCAG AA: 4.5:1 text,
3:1 large text).  Exit code 1 if anything fails, so it can gate a release.

    pip install playwright numpy pillow && playwright install chromium
    python tools/dark-mode-audit.py            # dark theme (default)
    python tools/dark-mode-audit.py light      # light theme

Writes tools/audit-<theme>.json with every failing element.
"""
import sys, json, glob, os, re, collections, io
import numpy as np
from PIL import Image
from playwright.sync_api import sync_playwright

COLLECT=r"""
(o) => {
  const parse=c=>{const cm=c.match(/color\(srgb ([^)]+)\)/); if(cm){const p=cm[1].split(/[ \/]+/).filter(Boolean).map(Number);return [p[0]*255,p[1]*255,p[2]*255,p.length>3?p[3]:1]} const m=c.match(/rgba?\(([^)]+)\)/); if(!m) return null; const p=m[1].split(/[ ,\/]+/).filter(Boolean).map(Number); return [p[0],p[1],p[2],p.length>3?p[3]:1]};
  const stops=s=>(s.match(/rgba?\([^)]*\)/g)||[]).map(parse).filter(Boolean);
  const sel=el=>{let p=[],e=el,n=0;while(e&&e.nodeType===1&&n<3){let s=e.tagName.toLowerCase();if(e.classList.length)s+='.'+[...e.classList].filter(c=>c!=='rv'&&c!=='in'&&c!=='on').join('.');p.unshift(s);e=e.parentElement;n++}return p.join(' > ')};
  const root=o.rootSel?document.querySelector(o.rootSel):document.body; if(!root) return {items:[]};
  const sx=o.viewport?0:window.scrollX, sy=o.viewport?0:window.scrollY;
  const items=[];
  const tw=document.createTreeWalker(root,NodeFilter.SHOW_TEXT); let node;
  while(node=tw.nextNode()){
    const txt=node.nodeValue.replace(/\s+/g,' ').trim(); if(!txt) continue;
    const el=node.parentElement; if(!el||['SCRIPT','STYLE','NOSCRIPT','TITLE'].includes(el.tagName)) continue;
    if(el.closest('svg')) continue;
    const cs=getComputedStyle(el); if(cs.visibility==='hidden'||cs.display==='none') continue;
    let op=1,e=el,hid=false;while(e&&e.nodeType===1){const c=getComputedStyle(e);op*=parseFloat(c.opacity);if(e.hasAttribute('hidden'))hid=true;if(c.visibility==='hidden')hid=true;e=e.parentElement}
    if(hid||op<0.05) continue;
    const rg=document.createRange(); rg.selectNodeContents(node); const rects=[...rg.getClientRects()].filter(r=>r.width>1&&r.height>1);
    if(!rects.length) continue;
    const boxes=rects.slice(0,6).map(r=>[r.left+sx,r.top+sy,r.right+sx,r.bottom+sy]);
    const fs=parseFloat(cs.fontSize), fw=parseInt(cs.fontWeight)||400;
    const clip=(cs.webkitBackgroundClip==='text'||cs.backgroundClip==='text')&&cs.backgroundImage.includes('gradient');
    let fgs; if(clip){fgs=stops(cs.backgroundImage).map(c=>[c[0],c[1],c[2],c[3]*op])} else {const c=parse(cs.color)||[0,0,0,1]; fgs=[[c[0],c[1],c[2],c[3]*op]]}
    items.push({sel:sel(el),text:txt.slice(0,48),boxes,fgs,fs,fw,clip});
    if(clip) el.setAttribute('data-auditclip','1');
  }
  if(!o.rootSel||o.inputs){
  document.querySelectorAll('input,textarea,select').forEach(el=>{
    if(['hidden','checkbox','radio','submit','button'].includes(el.type)) return;
    const r=el.getBoundingClientRect(); if(r.width<1||r.height<1) return; const cs=getComputedStyle(el);
    if(cs.visibility==='hidden') return;
    const pad=[parseFloat(cs.paddingLeft)||0,parseFloat(cs.paddingTop)||0];
    const box=[[r.left+sx+pad[0],r.top+sy+Math.max(pad[1],4),r.left+sx+Math.min(r.width-4,pad[0]+140),r.top+sy+Math.min(r.height-4,Math.max(pad[1],4)+18)]];
    if(el.placeholder){const c=parse(getComputedStyle(el,'::placeholder').color); if(c) items.push({sel:sel(el)+' [placeholder]',text:el.placeholder.slice(0,40),boxes:box,fgs:[c],fs:parseFloat(cs.fontSize),fw:400,clip:false})}
    if(el.value&&el.tagName!=='SELECT'){const c=parse(cs.color); items.push({sel:sel(el)+' [value]',text:el.value.slice(0,40),boxes:box,fgs:[c],fs:parseFloat(cs.fontSize),fw:400,clip:false})}
  });}
  return {items};
}
"""
HIDE=r"""
(o) => {
  const st=document.createElement('style'); st.id='__aud_hide';
  st.textContent='*,*::before,*::after{color:transparent!important;-webkit-text-fill-color:transparent!important;text-shadow:none!important;caret-color:transparent!important}::placeholder{color:transparent!important;-webkit-text-fill-color:transparent!important}';
  document.head.appendChild(st);
  document.querySelectorAll('[data-auditclip]').forEach(e=>{e.dataset.audPrev=e.getAttribute('style')||'';e.style.setProperty('background','none','important');e.style.setProperty('-webkit-background-clip','border-box','important')});
  document.querySelectorAll('*').forEach(e=>{
    if(o.keep&&e.closest(o.keep)) return;
    if(getComputedStyle(e).position==='fixed'){e.dataset.audVis='1';e.style.setProperty('visibility','hidden','important')}
  });
}
"""
UNHIDE=r"""
() => {
  const s=document.getElementById('__aud_hide'); if(s) s.remove();
  document.querySelectorAll('[data-aud-prev]').forEach(e=>{e.setAttribute('style',e.dataset.audPrev);delete e.dataset.audPrev;e.removeAttribute('data-auditclip')});
  document.querySelectorAll('[data-aud-vis]').forEach(e=>{e.style.removeProperty('visibility');delete e.dataset.audVis});
}
"""
def lum(a):
    c=a/255.0
    c=np.where(c<=0.03928,c/12.92,((c+0.055)/1.055)**2.4)
    return 0.2126*c[...,0]+0.7152*c[...,1]+0.0722*c[...,2]
def ratio(l1,l2):
    hi=np.maximum(l1,l2); lo=np.minimum(l1,l2); return (hi+0.05)/(lo+0.05)
hx=lambda c:'#%02x%02x%02x'%tuple(int(round(v)) for v in c)

def measure(pg, root_sel=None, viewport=False, keep=None, inputs=False, shot_clip=None):
    if not viewport: pg.evaluate('window.scrollTo(0,0)'); pg.wait_for_timeout(60)
    data=pg.evaluate(COLLECT,{'rootSel':root_sel,'viewport':viewport,'inputs':inputs})
    items=data['items']
    if not items: return []
    pg.evaluate(HIDE,{'keep':keep}); pg.wait_for_timeout(120)
    png=pg.screenshot(full_page=not viewport)
    pg.evaluate(UNHIDE)
    im=np.array(Image.open(io.BytesIO(png)).convert('RGB')).astype(np.float64)
    H,W,_=im.shape
    issues=[]
    for it in items:
        worst=999; wbg=None; wfg=None
        for (x0,y0,x1,y1) in it['boxes']:
            x0=int(max(0,x0));y0=int(max(0,y0));x1=int(min(W,x1));y1=int(min(H,y1))
            if x1-x0<2 or y1-y0<2: continue
            reg=im[y0:y1,x0:x1].reshape(-1,3)
            if reg.size==0: continue
            for fg in it['fgs']:
                a=fg[3]; f=np.array(fg[:3]); comp=f*a+reg*(1-a)
                r=ratio(lum(comp),lum(reg)); v=np.percentile(r,4)
                if v<worst: worst=v; j=int(np.argmin(np.abs(r-v))); wbg=reg[j]; wfg=comp[j]
        if worst==999: continue
        need=3.0 if (it['fs']>=24 or (it['fs']>=18.66 and it['fw']>=700)) else 4.5
        if worst<need:
            issues.append({'sel':it['sel'],'text':it['text'],'fg':hx(wfg),'bg':hx(wbg),'ratio':round(float(worst),2),'need':need,'fs':round(it['fs'])})
    return issues

def summarize(results, top=60):
    agg=collections.Counter(); ex={}
    for scen,v in results.items():
        for i in v:
            k=' > '.join(i['sel'].split(' > ')[-2:]); k=re.sub(r'\.(d[0-9]|tint[0-9])','',k)
            agg[k]+=1; ex.setdefault(k,(scen,i))
    for k,c in agg.most_common(top):
        scen,i=ex[k]; print(f'{c:4d}  {k[:60]:60s} fg={i["fg"]} bg={i["bg"]} r={i["ratio"]}/{i["need"]} "{i["text"][:20]}" [{scen}]')
    return agg

ROOT=os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
theme=sys.argv[1] if len(sys.argv)>1 else 'dark'
tag=os.path.join(ROOT,'tools','audit-'+theme)


ALLPAGES=[]
for f in sorted(glob.glob(ROOT+'/**/*.html',recursive=True)):
    rel=os.path.relpath(f,ROOT).replace('\\','/')
    if not rel.startswith('admin/'): ALLPAGES.append(rel)
NOANIM='.rv,.rv *{opacity:1!important;transform:none!important}*{animation:none!important;transition:none!important}'
results=collections.OrderedDict()
def add(name,issues):
    results[name]=issues

def prep(pg,rel,expand=True):
    pg.goto('file://'+ROOT+'/'+rel,wait_until='load'); pg.add_style_tag(content=NOANIM)
    if expand:
        pg.evaluate("""()=>{document.querySelectorAll('details').forEach(d=>d.open=true);
          document.querySelectorAll('.fi').forEach(it=>{it.classList.add('on');const a=it.querySelector('.fa');if(a)a.style.maxHeight=a.scrollHeight+'px'});
          document.querySelectorAll('.opt').forEach((o,i)=>{if(i%2==0)o.classList.add('on')});}""")
    pg.wait_for_timeout(200)

with sync_playwright() as p:
    b=p.chromium.launch()
    for vw in (1366,390):
        ctx=b.new_context(viewport={'width':vw,'height':900})
        ctx.add_init_script(f"try{{localStorage.setItem('ts-theme','{theme}')}}catch(e){{}}")
        pg=ctx.new_page()
        # 1. every page, every static state (details open, faq open)
        for rel in ALLPAGES:
            prep(pg,rel); add(f'{rel} @{vw}',measure(pg,inputs=True))
        if vw==1366:
            # 2. nav dropdowns
            for rel in ('index.html','about.html'):
                prep(pg,rel,False); pg.evaluate("window.scrollTo(0,0)")
                n=pg.locator('.menu>li').count()
                for i in range(n):
                    li=pg.locator('.menu>li').nth(i)
                    if li.locator('.drop').count()==0: continue
                    li.hover(); pg.wait_for_timeout(120)
                    add(f'{rel} dropdown#{i}',measure(pg,root_sel='.menu>li:nth-child(%d) .drop'%(i+1),viewport=True))
                    pg.mouse.move(5,500)
            # 3. demo tabs x steps
            prep(pg,'demos.html',False)
            tabs=pg.locator('[data-dtab]'); 
            for t in range(tabs.count()):
                tabs.nth(t).click(); pg.wait_for_timeout(100)
                panel=pg.locator('.dpanel:not([hidden])'); steps=panel.locator('.dsteps button')
                for s in range(steps.count()):
                    steps.nth(s).click(); pg.wait_for_timeout(100)
                    pg.evaluate("document.querySelector('.dpanel:not([hidden])').scrollIntoView({block:'start'});window.scrollBy(0,-90)")
                    add(f'demos tab{t} step{s}',measure(pg,root_sel='.dpanel:not([hidden])',viewport=True))
            # 4. wizard
            prep(pg,'start-project.html',False)
            ns=pg.locator('.wiz-step').count()
            for n in range(ns):
                pg.evaluate(f"""()=>{{const st=[...document.querySelectorAll('.wiz-step')],bars=[...document.querySelectorAll('.wiz-top i')];
                  st.forEach((s,i)=>s.classList.toggle('on',i==={n}));bars.forEach((x,i)=>x.classList.toggle('on',i<={n}));
                  document.querySelectorAll('.opt').forEach((o,i)=>o.classList.toggle('on',i%2==0));
                  const t=document.getElementById('terr'); if(t&&{n}===0)t.style.display='block';
                  window.scrollTo(0,0)}}""")
                if n==ns-1:
                    # fill so summary renders
                    pg.evaluate("""()=>{const w=document.getElementById('wizard');['name','email','org','role','brief'].forEach(n=>{const e=w.querySelector('[name="'+n+'"]');if(e)e.value='Sample '+n});}""")
                    try: pg.evaluate("document.querySelector('[data-next]')&&0")
                    except: pass
                pg.wait_for_timeout(100)
                add(f'start-project wizard step{n}',measure(pg,inputs=True))
            # 5. contact form error + status
            prep(pg,'contact.html',False)
            pg.evaluate("""()=>{document.querySelectorAll('.fld').forEach(f=>f.classList.add('bad','err','invalid','error'));const s=document.getElementById('fstat');if(s){s.textContent='Please fix the highlighted fields.';s.className='fstat bad'}}""")
            pg.click('#contact-form button[type=submit]'); pg.wait_for_timeout(200)
            add('contact form errors',measure(pg,inputs=True))
            pg.evaluate("""()=>{const s=document.getElementById('fstat');if(s){s.textContent='Thank you. Your enquiry has been sent.';s.className='fstat'}}""")
            add('contact form success',measure(pg,root_sel='#contact-form'))
            # 6. index work showcase filters + other filters
            for rel in ('index.html','work.html'):
                prep(pg,rel,False)
                fb=pg.locator('.wk-f, .fb')
                for i in range(fb.count()):
                    try: fb.nth(i).click(timeout=1500)
                    except Exception: continue
                    pg.wait_for_timeout(150); add(f'{rel} filter#{i}',measure(pg))
        # 7. mobile drawer
        if vw==390:
            ctx2=b.new_context(viewport={'width':390,'height':1700}); ctx2.add_init_script(f"try{{localStorage.setItem('ts-theme','{theme}')}}catch(e){{}}")
            pm=ctx2.new_page()
            for rel in ('index.html','about.html'):
                prep(pm,rel,False)
                pm.evaluate("document.querySelector('.drawer').classList.add('on');document.querySelectorAll('.drawer details').forEach(d=>d.open=true)")
                pm.wait_for_timeout(250)
                add(f'{rel} mobile drawer',measure(pm,root_sel='.drawer .panel',viewport=True,keep='.drawer'))
            ctx2.close()
        ctx.close()
    # 8. hover audit: first instance of each unique interactive signature
    ctx=b.new_context(viewport={'width':1366,'height':900}); ctx.add_init_script(f"try{{localStorage.setItem('ts-theme','{theme}')}}catch(e){{}}")
    pg=ctx.new_page(); seen=set(); hov=collections.OrderedDict()
    for rel in ALLPAGES:
        prep(pg,rel,False)
        sigs=pg.evaluate("""()=>{const out=[];let k=0;document.querySelectorAll('a,button,summary,.card,.opt,.fb,.cl,.tc,.wk-card,.plist a,.pillnav a,.fq,label.opt').forEach(el=>{const r=el.getBoundingClientRect();const cs=getComputedStyle(el);if(r.width<8||r.height<8||cs.visibility==='hidden'||el.closest('[hidden]')||el.closest('.drawer')||el.closest('.drop')||!(el.textContent||'').trim())return;
          const sig=el.tagName.toLowerCase()+'.'+[...el.classList].filter(c=>!/^(rv|in|on|d\\d|tint\\d)$/.test(c)).join('.');el.setAttribute('data-hid',k);out.push([k,sig]);k++});return out}""")
        for k,sig in sigs:
            key=sig
            if key in seen: continue
            seen.add(key)
            el=pg.locator(f'[data-hid="{k}"]')
            try:
                el.scroll_into_view_if_needed(timeout=1500); pg.evaluate(f"document.querySelector('[data-hid=\"{k}\"]').scrollIntoView({{block:'center'}})")
                pg.wait_for_timeout(60); el.hover(timeout=1500,force=True); pg.wait_for_timeout(120)
                iss=measure(pg,root_sel=f'[data-hid="{k}"]',viewport=True)
                if iss: hov[f'{rel} hover {sig}']=iss
            except Exception as ex:
                pass
            pg.mouse.move(2,2)
    results.update(hov)
    b.close()
json.dump(results,open(f'{tag}.json','w'),indent=1)
tot=sum(len(v) for v in results.values()); bad=sum(1 for v in results.values() if v)
print(f'[{theme}] scenarios={len(results)} failing_scenarios={bad} total_issues={tot}')
summarize(results,70)

sys.exit(1 if tot else 0)
