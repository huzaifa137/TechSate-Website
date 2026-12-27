@extends('admin.layouts.app', ['page' => 'messages', 'title' => 'Inbox'])

@section('content')
@verbatim
<div id="view">
<div class="ph"><div><div class="crumbs"><a href="dashboard">Admin</a><span>/</span><span>Inbox</span></div><h1>Inbox</h1><p>Messages from the website contact form, clients and prospects.</p></div><div class="acts"><button class="btn btn-primary" id="comp"><svg class="i"><use href="#i-edit"/></svg>Compose</button></div></div>
<div class="card" style="overflow:hidden">
 <div class="tabs" id="tabs" style="padding:0 16px;margin:0"></div>
 <div class="mail"><div class="ml" id="list"></div><div class="mv" id="view2"></div></div>
</div>
</div>
@endverbatim
@endsection

@section('scripts')
@verbatim
<script>
(function(){
 var C=TS.db.col('messages'),$=TS.$,folder='inbox',cur=null;
 function list(){var a=C.all().filter(function(m){return folder==='starred'?m.starred:m.folder===folder});return a}
 function tabs(){var a=C.all(),t=[['inbox','Inbox',a.filter(function(m){return m.folder==='inbox'&&!m.read}).length],['starred','Starred',0],['sent','Sent',0],['trash','Trash',0]];$('#tabs').innerHTML=t.map(function(x){return'<button class="'+(folder===x[0]?'on':'')+'" data-f="'+x[0]+'">'+x[1]+(x[2]?' <span class="n">'+x[2]+'</span>':'')+'</button>'}).join('')}
 $('#tabs').onclick=function(e){var b=e.target.closest('[data-f]');if(b){folder=b.dataset.f;cur=null;draw()}};
 function draw(){tabs();var L=list();$('#list').innerHTML=L.map(function(m){return'<div class="mi '+(m.read?'':'un')+' '+(cur===m.id?'on':'')+'" data-id="'+m.id+'" tabindex="0" role="button">'+TS.av(m.from)+'<div class="grow" style="min-width:0"><div class="row between"><b class="sm" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">'+TS.esc(m.from)+'</b><span class="xs soft nowrap">'+TS.ago(m.at)+'</span></div><div class="sj">'+TS.esc(m.subject)+'</div></div>'+(m.starred?'<span style="color:var(--amber)">'+TS.ic('star')+'</span>':'')+'</div>'}).join('')||'<div class="empty"><div class="ic">'+TS.ic('inbox')+'</div><h4>Nothing here</h4><p class="mb0">This folder is empty.</p></div>';
  if(!cur&&L[0]&&window.innerWidth>1024)cur=L[0].id;show()}
 function show(){var m=cur&&C.get(cur);if(!m){$('#view2').innerHTML='<div class="empty"><div class="ic">'+TS.ic('mail')+'</div><h4>Select a message</h4><p class="mb0">Choose a conversation to read it here.</p></div>';return}
  if(!m.read){C.update(m.id,{read:true});tabs()}
  $('#view2').innerHTML='<div class="row between" style="align-items:flex-start"><div><h2>'+TS.esc(m.subject)+'</h2><div class="row mt8">'+TS.av(m.from,'sm')+'<span class="sm"><b>'+TS.esc(m.from)+'</b> <span class="soft">&lt;'+TS.esc(m.email)+'&gt; · '+TS.esc(m.org)+'</span></span></div></div><div class="row gap8"><button class="btn xs" data-a="star" title="Star">'+TS.ic('star')+'</button><button class="btn xs" data-a="unread" title="Mark unread">'+TS.ic('mail')+'</button><button class="btn xs btn-danger" data-a="del" title="Delete">'+TS.ic('trash')+'</button></div></div><div class="xs soft">'+TS.date(m.at)+' · '+TS.ago(m.at)+'</div><div style="white-space:pre-wrap;line-height:1.75;color:var(--text)">'+TS.esc(m.body)+'</div>'+(m.folder==='inbox'?'<div class="row wrap gap8"><button class="btn btn-primary sm" data-a="reply">'+TS.ic('send')+'Reply</button><button class="btn sm" data-a="lead">'+TS.ic('target')+'Convert to lead</button></div>':'')+'<div id="rbox"></div>'}
 $('#list').onclick=function(e){var r=e.target.closest('.mi');if(r){cur=r.dataset.id;draw();if(window.innerWidth<=1024)$('#view2').scrollIntoView({behavior:'smooth'})}};
 $('#view2').onclick=function(e){var b=e.target.closest('[data-a]');if(!b)return;var m=C.get(cur),a=b.dataset.a;
  if(a==='star'){C.update(cur,{starred:!m.starred});draw()}if(a==='unread'){C.update(cur,{read:false});cur=null;draw()}
  if(a==='del'){C.update(cur,{folder:'trash'});cur=null;draw();TS.toast('Moved to trash')}
  if(a==='lead'){TS.db.col('leads').add({name:m.from,org:m.org,email:m.email,phone:'',source:'Contact form',service:'Web platform',budget:'UGX 40M – 80M',timeline:'3–6 months',stage:'new',owner:(TS.me()||{}).id,value:50000000,created:new Date().toISOString(),notes:'From inbox: '+m.subject});TS.log('converted message to lead',m.from,'target');TS.toast('Lead created from this message')}
  if(a==='reply'){$('#rbox').innerHTML='<div class="field mt16"><label for="rt">Your reply to '+TS.esc(m.from)+'</label><textarea class="in" id="rt" style="min-height:140px"></textarea></div><div class="row"><button class="btn btn-primary sm" id="rs">'+TS.ic('send')+'Send reply</button><button class="btn sm" id="rc">Cancel</button></div>';$('#rt').focus();$('#rc').onclick=function(){$('#rbox').innerHTML=''};$('#rs').onclick=function(){var v=$('#rt').value.trim();if(!v){TS.toast('Write a reply first.',true);return}C.add({from:'You → '+m.from,email:m.email,org:m.org,subject:'Re: '+m.subject.replace(/^Re: /,''),body:v,at:new Date().toISOString(),read:true,starred:false,folder:'sent'});TS.log('replied to message',m.from,'send');$('#rbox').innerHTML='';TS.toast('Saved. Send it from your email app.');location.href='mailto:'+encodeURIComponent(m.email)+'?subject='+encodeURIComponent('Re: '+m.subject.replace(/^Re: /,''))+'&body='+encodeURIComponent(v)}}};
 $('#comp').onclick=function(){var spec=[{k:'email',label:'To',type:'email',req:1,full:1},{k:'subject',label:'Subject',req:1,full:1},{k:'body',label:'Message',type:'textarea',full:1,req:1}];TS.modal({title:'New message',size:'lg',body:TS.form(spec),foot:[{label:'Cancel'},{label:'Send',cls:'btn-primary',icon:'send',on:function(m){if(!TS.valid(m.el,spec))return false;var v=TS.read(m.el,spec);C.add({from:'You → '+v.email,email:v.email,org:'',subject:v.subject,body:v.body,at:new Date().toISOString(),read:true,starred:false,folder:'sent'});draw();TS.toast('Saved to Sent. It was not emailed.')}}]})};
 draw();
})();
</script>
@endverbatim
@endsection
