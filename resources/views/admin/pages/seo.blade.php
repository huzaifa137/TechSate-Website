@extends('admin.layouts.app', ['page' => 'seo', 'title' => 'Pages & SEO'])

@section('content')
@verbatim
<div id="view">
<div class="ph"><div><div class="crumbs"><a href="dashboard">Admin</a><span>/</span><span>Website content</span></div><h1>Pages & SEO</h1><p>Titles, descriptions and indexing for the public website pages.</p></div><div class="acts"><button class="btn" id="chk"><svg class="i"><use href="#i-search"/></svg>Run SEO check</button></div></div>
<div class="grid c4" id="kpis" style="margin-bottom:18px"></div>
<div class="card"><div class="tbar"><div class="ig grow" style="max-width:340px"><svg class="i"><use href="#i-search"/></svg><input class="in sm" id="q" placeholder="Search pages" aria-label="Search pages"></div></div><div id="tbl"></div></div>
</div>
@endverbatim
@endsection

@section('scripts')
@verbatim
<script>
(function(){
 var C=TS.db.col('pages'),$=TS.$;
 function score(p){var s=0;if(p.title.length>=30&&p.title.length<=65)s+=40;else if(p.title)s+=20;if(p.desc.length>=70&&p.desc.length<=160)s+=50;else if(p.desc)s+=25;if(p.indexed)s+=10;return s}
 function kpis(){var a=C.all();$('#kpis').innerHTML=TS.statCard({label:'Pages',icon:'file',value:a.length,note:a.filter(function(p){return p.indexed}).length+' indexed'})+TS.statCard({label:'Missing description',icon:'alert',c:'r',value:a.filter(function(p){return!p.desc}).length,note:'hurts search snippets'})+TS.statCard({label:'Avg. SEO score',icon:'trend',c:'g',value:Math.round(TS.sum(a.map(function(p){return{s:score(p)}}),'s')/a.length)+'%',note:'title + description + index'})+TS.statCard({label:'Sitemap',icon:'globe',c:'c',value:'34',note:'URLs in sitemap.xml'})}
 var tb=TS.table($('#tbl'),{q:$('#q'),search:['name','file','title','desc'],rows:function(){return C.all()},sort:'name',onRow:edit,cols:[
  {k:'name',label:'Page',render:function(p){return'<b>'+TS.esc(p.name)+'</b><div class="xs soft">/'+TS.esc(p.file)+'</div>'}},
  {k:'title',label:'Title tag',render:function(p){var l=p.title.length,ok=l>=30&&l<=65;return'<div class="sm" style="max-width:340px;white-space:normal">'+TS.esc(p.title)+'</div><span class="xs" style="color:'+(ok?'var(--green)':'var(--amber)')+'">'+l+' chars</span>'}},
  {k:'desc',label:'Description',render:function(p){var l=p.desc.length,ok=l>=70&&l<=160;return p.desc?'<div class="sm" style="max-width:380px;white-space:normal;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden">'+TS.esc(p.desc)+'</div><span class="xs" style="color:'+(ok?'var(--green)':'var(--amber)')+'">'+l+' chars</span>':'<span class="pill r">Missing</span>'}},
  {k:'indexed',label:'Indexed',render:function(p){return p.indexed?TS.pill('Yes','g'):TS.pill('No','n')}},
  {k:'score',label:'Score',val:score,render:function(p){var s=score(p);return'<div class="prog '+(s>=80?'g':s>=50?'a':'r')+'" style="width:80px"><i style="--w:'+s+'%"></i></div><span class="xs soft">'+s+'</span>'}}]});
 function edit(id){var p=C.get(id);TS.modal({title:p.name,sub:'/'+p.file,size:'lg',body:'<div class="field"><label for="st">Title tag <span class="soft" id="tc"></span></label><input class="in" id="st" value="'+TS.esc(p.title)+'"></div><div class="field"><label for="sd">Meta description <span class="soft" id="dc"></span></label><textarea class="in" id="sd">'+TS.esc(p.desc)+'</textarea></div><div class="setrow"><div><b>Allow search engines to index this page</b><span>Turn off for private or thin pages.</span></div><label class="switch"><input type="checkbox" id="si" '+(p.indexed?'checked':'')+'><i></i></label></div><div class="card" style="padding:16px;background:var(--surface2);margin-top:14px"><p class="xs soft mb0">GOOGLE PREVIEW</p><div style="color:#1a0dab;font:500 1.05rem var(--f2)" id="g1"></div><div style="color:#0b7a43;font-size:.78rem">techsate.com'+TS.esc(p.url)+'</div><div class="sm" id="g2" style="color:var(--muted)"></div></div>',foot:[{label:'Cancel'},{label:'Save',cls:'btn-primary',on:function(m){C.update(id,{title:$('#st',m.el).value,desc:$('#sd',m.el).value,indexed:$('#si',m.el).checked,updated:new Date().toISOString().slice(0,10)});TS.log('updated SEO',p.name,'search');kpis();tb.render();TS.toast('SEO saved. Apply to the page file or via the API.')}}],onOpen:function(m){function u(){$('#tc',m.el).textContent=$('#st',m.el).value.length+'/65';$('#dc',m.el).textContent=$('#sd',m.el).value.length+'/160';$('#g1',m.el).textContent=$('#st',m.el).value;$('#g2',m.el).textContent=$('#sd',m.el).value||'No description. Search engines will pick text from the page.'}m.el.addEventListener('input',u);u()}})}
 $('#chk').onclick=function(){var a=C.all(),bad=a.filter(function(p){return score(p)<80});TS.toast(bad.length?bad.length+' pages need attention':'All pages pass the SEO check',!!bad.length)};
 kpis();
})();
</script>
@endverbatim
@endsection
