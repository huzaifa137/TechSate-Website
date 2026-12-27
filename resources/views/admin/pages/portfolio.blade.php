@extends('admin.layouts.app', ['page' => 'portfolio', 'title' => 'Portfolio'])

@section('content')
@verbatim
<div id="view">
<div class="ph"><div><div class="crumbs"><a href="dashboard">Admin</a><span>/</span><span>Website content</span></div><h1>Portfolio</h1><p>Manage the case studies shown on the public Work page and the home page.</p></div><div class="acts"><a class="btn" href="../work" target="_blank" rel="noopener"><svg class="i"><use href="#i-external"/></svg>View Work page</a><button class="btn btn-primary" id="newBtn"><svg class="i"><use href="#i-plus"/></svg>Add case study</button></div></div>
<div class="grid c4" id="kpis" style="margin-bottom:18px"></div>
<div class="row wrap" style="margin-bottom:18px">
 <div class="ig grow" style="max-width:320px"><svg class="i"><use href="#i-search"/></svg><input class="in" id="q" placeholder="Search case studies" aria-label="Search"></div>
 <select class="in" id="fS" style="width:auto" aria-label="Sector"><option value="all">All sectors</option></select>
 <select class="in" id="fP" style="width:auto" aria-label="Visibility"><option value="all">All visibility</option><option value="1">Published</option><option value="0">Hidden</option></select>
</div>
<div class="grid c3" id="grid"></div>
</div>
@endverbatim
@endsection

@section('scripts')
@verbatim
<script>
(function(){
 var C=TS.db.col('portfolio'),$=TS.$;
 var spec=[{k:'title',label:'Project name',req:1,full:1},{k:'slug',label:'URL slug',hint:'Becomes /work/<slug>',req:1},{k:'year',label:'Year',type:'number',def:2026},{k:'sector',label:'Sector',type:'select',options:['Education','Faith & community','Finance & leasing','Government & public sector','NGO & development','Real estate','Retail & e-commerce','Health']},{k:'type',label:'Type',type:'select',options:['Enterprise system','Web platform','Website','Mobile app']},{k:'summary',label:'One-line summary',type:'textarea',full:1,req:1},{k:'stackText',label:'Technology (comma separated)',full:1,ph:'Laravel, MySQL, REST API'},{k:'label',label:'Card label',ph:'School management system'},{k:'categories',label:'Work page filters',hint:'Space separated: institutional education media commerce automotive realestate ngo'},{k:'img',label:'Hero image path',full:1,hint:'Relative to /assets/img/, e.g. projects/smasa-desktop.png'},{k:'logo',label:'Client logo path',hint:'Shown in the home page client grid, e.g. clients/iteb.webp',full:1},{k:'tag',label:'Slider tag'},{k:'slide_order',label:'Slider order',type:'number',def:100},{k:'slide_img',label:'Slider desktop image',hint:'Leave empty to use the hero image'},{k:'slide_mobile',label:'Slider phone image'},{k:'published',label:'Visible on the website',type:'switch',def:true},{k:'featured',label:'Feature on the home page',type:'switch'}];
 C.all().map(function(c){return c.sector}).filter(function(v,i,a){return a.indexOf(v)===i}).forEach(function(s){$('#fS').insertAdjacentHTML('beforeend','<option>'+TS.esc(s)+'</option>')});
 function data(){var q=$('#q').value.toLowerCase(),p=$('#fP').value;return C.all().filter(function(c){return(!q||(c.title+c.summary+c.stack.join(' ')).toLowerCase().indexOf(q)>-1)&&($('#fS').value==='all'||c.sector===$('#fS').value)&&(p==='all'||(p==='1')===c.published)})}
 function kpis(){var a=C.all(),top=a.slice().sort(function(x,y){return y.views-x.views})[0]||{title:'None yet',views:0};$('#kpis').innerHTML=TS.statCard({label:'Case studies',icon:'monitor',value:a.length,note:a.filter(function(c){return c.published}).length+' published'})+TS.statCard({label:'Featured on home',icon:'star',c:'a',value:a.filter(function(c){return c.featured}).length,note:'shown in the showcase'})+TS.statCard({label:'Views (30 days)',icon:'eye',c:'c',value:TS.num(TS.sum(a,'views')),note:'across all case studies'})+TS.statCard({label:'Top performer',icon:'trend',c:'g',value:'<span style="font-size:1.25rem">'+TS.esc(top.title)+'</span>',note:TS.num(top.views)+' views'})}
 function draw(){kpis();$('#grid').innerHTML=data().map(function(c){return'<article class="card pcard" data-id="'+c.id+'"><button type="button" class="peek" data-a="view" aria-label="Preview '+TS.esc(c.title)+'">'+(c.img?'<img class="thumb" loading="lazy" src="../assets/img/'+TS.esc(c.img)+'" alt="" onerror="this.remove()">':'')+'<span>'+TS.ic('eye')+'Preview</span></button><div style="padding:18px 20px"><div class="row between" style="align-items:flex-start"><div><h3>'+TS.esc(c.title)+'</h3><div class="xs soft">'+TS.esc(c.sector)+' · '+c.year+'</div></div>'+(c.published?TS.pill('Live','g'):TS.pill('Hidden','n'))+'</div><p class="sm mt8" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden">'+TS.esc(c.summary)+'</p><div class="row wrap gap8">'+c.stack.map(function(s){return'<span class="chip">'+TS.esc(s)+'</span>'}).join('')+'</div><div class="row between mt16"><span class="xs soft">'+TS.ic('eye')+' '+TS.num(c.views)+' views'+(c.featured?' · <b style="color:var(--amber)">★ Featured</b>':'')+'</span><span class="row gap8"><a class="btn xs ico" href="../work/'+TS.esc(c.slug)+'" target="_blank" rel="noopener" aria-label="Preview">'+TS.ic('external')+'</a><button class="btn xs" data-a="edit">'+TS.ic('edit')+'Edit</button><div class="dd"><button class="btn xs ico" data-dd aria-label="More">'+TS.ic('more')+'</button><div class="dd-m"><button data-a="pub">'+TS.ic('eye')+(c.published?'Hide from website':'Publish')+'</button><button data-a="feat">'+TS.ic('star')+(c.featured?'Remove from home':'Feature on home')+'</button><hr><button class="dang" data-a="del">'+TS.ic('trash')+'Delete</button></div></div></span></div></div></article>'}).join('')||'<div class="card empty" style="grid-column:1/-1"><div class="ic">'+TS.ic('monitor')+'</div><h4>No case studies match</h4><p class="mb0">Clear the filters or add a case study.</p></div>'}
 ['#q','#fS','#fP'].forEach(function(s){$(s).addEventListener(s==='#q'?'input':'change',draw)});
 $('#grid').addEventListener('click',function(e){var b=e.target.closest('[data-a]');if(!b)return;var id=b.closest('[data-id]').dataset.id,c=C.get(id);b.closest('.dd')&&b.closest('.dd').classList.remove('on');
  if(b.dataset.a==='view')view(c);if(b.dataset.a==='edit')edit(id);if(b.dataset.a==='pub'){C.update(id,{published:!c.published});TS.log((c.published?'hid':'published')+' case study',c.title,'monitor');draw();TS.toast(c.published?'Hidden from the website':'Published')}
  if(b.dataset.a==='feat'){C.update(id,{featured:!c.featured});draw();TS.toast(c.featured?'Removed from home':'Featured on home')}
  if(b.dataset.a==='del')TS.confirm({title:'Delete '+c.title+'?',text:'It is removed from the Work page. Any detail page file is kept.',ok:'Delete'}).then(function(y){if(y){C.remove(id);draw();TS.toast('Deleted')}})});
 function view(c){
  var desk='../assets/img/'+c.img,base=desk.replace(/-desktop\.\w+$/,'-mobile.'),hasM=base!==desk;
  var m=TS.modal({title:c.title,sub:c.sector+' · '+c.type,size:'lg',body:(hasM?'<div class="row gap8" role="group" aria-label="Device" style="margin-bottom:12px"><button type="button" class="btn sm btn-primary" data-v="d" aria-pressed="true">Desktop</button><button type="button" class="btn sm" data-v="m" aria-pressed="false">Mobile</button></div>':'')+'<div class="device"><img id="dev" alt="'+TS.esc(c.title)+' screenshot"></div><p class="mt16 mb0">'+TS.esc(c.summary)+'</p>',foot:[{label:'Close'},{label:'Open case study',cls:'btn-primary',on:function(){window.open('../work/'+encodeURIComponent(c.slug),'_blank','noopener')}}]});
  var img=m.el.querySelector('#dev'),box=img.parentNode;
  function show(v){var ex=['jpg','png','webp'],i=0;box.className='device'+(v==='m'?' phone':'');img.onerror=v==='m'?function(){if(++i<ex.length)img.src=base+ex[i]}:null;img.src=v==='m'?base+ex[0]:desk}
  show('d');
  TS.$$('[data-v]',m.el).forEach(function(b){b.onclick=function(){show(b.dataset.v);TS.$$('[data-v]',m.el).forEach(function(x){x.classList.toggle('btn-primary',x===b);x.setAttribute('aria-pressed',x===b)})}})}
 function edit(id){var c=id?C.get(id):{published:true};var v=Object.assign({},c,{stackText:(c.stack||[]).join(', ')});
  var m=TS.modal({title:id?'Edit case study':'Add case study',size:'lg',body:TS.form(spec,v)+(id?'':'<div class="callout"><svg class="i"><use href="#i-code"/></svg><p>The entry appears on the Work page. It links to a case study only if a matching <code>/work/&lt;slug&gt;</code> page exists.</p></div>'),foot:[{label:'Cancel'},{label:id?'Save changes':'Add case study',cls:'btn-primary',on:function(mm){if(!TS.valid(mm.el,spec))return false;var o=TS.read(mm.el,spec);o.stack=o.stackText.split(',').map(function(s){return s.trim()}).filter(Boolean);delete o.stackText;if(id)C.update(id,o);else{o.views=0;C.add(o);TS.log('added case study',o.title,'monitor')}draw();TS.toast(id?'Case study saved':'Case study added')}}]})}
 $('#newBtn').onclick=function(){edit()};draw();
})();
</script>
@endverbatim
@endsection
