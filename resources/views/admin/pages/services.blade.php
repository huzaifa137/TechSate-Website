@extends('admin.layouts.app', ['page' => 'services', 'title' => 'Services & solutions'])

@section('content')
@verbatim
<div id="view">
<div class="ph"><div><div class="crumbs"><a href="dashboard">Admin</a><span>/</span><span>Website content</span></div><h1>Services & solutions</h1><p>The offerings shown on the Services and Solutions pages, with enquiry demand for each.</p></div><div class="acts"><button class="btn btn-primary" id="newBtn"><svg class="i"><use href="#i-plus"/></svg>Add offering</button></div></div>
<div class="tabs" id="tabs"></div>
<div class="grid c3" id="grid"></div>
</div>
@endverbatim
@endsection

@section('scripts')
@verbatim
<script>
(function(){
 var C=TS.db.col('services'),$=TS.$,tab='all';
 var icons=['layers','globe','smartphone','pen','plug','cloud','landmark','grad','heart','wallet','users','shield','code','database','server','chart'];
 var spec=[{k:'name',label:'Name',req:1,full:1},{k:'kind',label:'Type',type:'select',options:['Service','Solution']},{k:'icon',label:'Icon',type:'select',options:icons},{k:'slug',label:'URL slug',req:1},{k:'status',label:'Status',type:'select',options:['Live','Draft']},{k:'summary',label:'Summary',type:'textarea',full:1,req:1},{k:'featured',label:'Feature in the main menu',type:'switch'}];
 function tabs(){var a=C.all();$('#tabs').innerHTML=[['all','All'],['Service','Services'],['Solution','Solutions']].map(function(t){return'<button class="'+(tab===t[0]?'on':'')+'" data-t="'+t[0]+'">'+t[1]+' <span class="n">'+(t[0]==='all'?a.length:a.filter(function(x){return x.kind===t[0]}).length)+'</span></button>'}).join('')}
 $('#tabs').onclick=function(e){var b=e.target.closest('[data-t]');if(b){tab=b.dataset.t;draw()}};
 function draw(){tabs();var a=C.all().filter(function(s){return tab==='all'||s.kind===tab}),mx=Math.max.apply(null,C.all().map(function(s){return s.enquiries}));
  $('#grid').innerHTML=a.map(function(s){return'<article class="card" style="padding:22px"><div class="row" style="align-items:flex-start"><span class="stat"><span class="ic" style="width:48px;height:48px;border-radius:14px;display:grid;place-items:center;font-size:1.3rem">'+TS.ic(s.icon)+'</span></span><div class="grow"><h3>'+TS.esc(s.name)+'</h3><div class="xs soft">'+s.kind+' · /'+(s.kind==='Service'?'services':'solutions')+'/'+TS.esc(s.slug)+'</div></div>'+TS.pill(s.status)+'</div><p class="sm mt16">'+TS.esc(s.summary)+'</p><div class="row between xs" style="margin:14px 0 6px"><span class="soft">Enquiries (90 days)</span><b>'+s.enquiries+'</b></div><div class="prog"><i style="--w:'+Math.round(s.enquiries/mx*100)+'%"></i></div><div class="row between mt16"><span class="xs b" style="color:var(--amber)">'+(s.featured?'★ In main menu':'')+'</span><span class="row gap8"><a class="btn xs ico" href="../'+(s.kind==='Service'?'services':'solutions')+'/'+TS.esc(s.slug)+'" target="_blank" rel="noopener" aria-label="Preview">'+TS.ic('external')+'</a><button class="btn xs" data-a="edit" data-id="'+s.id+'">'+TS.ic('edit')+'Edit</button><button class="btn xs btn-danger ico" data-a="del" data-id="'+s.id+'" aria-label="Delete">'+TS.ic('trash')+'</button></span></div></article>'}).join('')}
 function edit(id){var s=id?C.get(id):{kind:'Service',status:'Live',icon:'layers'};TS.modal({title:id?'Edit offering':'Add offering',size:'lg',body:TS.form(spec,s),foot:[{label:'Cancel'},{label:id?'Save changes':'Add offering',cls:'btn-primary',on:function(m){if(!TS.valid(m.el,spec))return false;var v=TS.read(m.el,spec);if(id)C.update(id,v);else{v.enquiries=0;C.add(v);TS.log('added '+v.kind.toLowerCase(),v.name,'layers')}draw();TS.toast('Saved')}}]})}
 $('#grid').onclick=function(e){var b=e.target.closest('[data-a]');if(!b)return;var s=C.get(b.dataset.id);if(b.dataset.a==='edit')edit(s.id);else TS.confirm({title:'Delete '+s.name+'?',text:'It will no longer appear in the admin list.',ok:'Delete'}).then(function(y){if(y){C.remove(s.id);draw();TS.toast('Deleted')}})};
 $('#newBtn').onclick=function(){edit()};draw();
})();
</script>
@endverbatim
@endsection
