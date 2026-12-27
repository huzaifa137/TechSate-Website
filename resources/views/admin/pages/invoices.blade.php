@extends('admin.layouts.app', ['page' => 'invoices', 'title' => 'Invoices'])

@section('content')
@verbatim
<div id="view">
<div class="ph"><div><div class="crumbs"><a href="dashboard">Admin</a><span>/</span><span>Invoices</span></div><h1>Invoices</h1><p>Milestone billing, payments and reminders for every project.</p></div><div class="acts"><button class="btn" id="exp"><svg class="i"><use href="#i-download"/></svg>Export CSV</button><button class="btn btn-primary" id="newBtn"><svg class="i"><use href="#i-plus"/></svg>New invoice</button></div></div>
<div class="grid c4" id="kpis" style="margin-bottom:18px"></div>
<div class="card">
 <div class="tabs" id="tabs" style="padding:0 16px;margin:0"></div>
 <div class="tbar"><div class="ig grow" style="max-width:340px"><svg class="i"><use href="#i-search"/></svg><input class="in sm" id="q" placeholder="Search invoice number or client" aria-label="Search invoices"></div><div class="grow"></div><span class="xs soft">Amounts in Ugandan shillings</span></div>
 <div id="tbl"></div>
</div>
</div>
@endverbatim
@endsection

@section('scripts')
@verbatim
<script>
(function(){
 var C=TS.db.col('invoices'),$=TS.$,tab='all',tb;
 function bal(i){return i.amount-i.paid}
 function sync(){C.all().forEach(function(i){if(i.status==='Draft'||i.status==='Paid')return;var ns=i.paid>=i.amount?'Paid':(TS.daysTo(i.due)<0?'Overdue':(i.paid>0?'Partial':'Sent'));if(ns!==i.status)C.update(i.id,{status:ns})})}
 function kpis(){var a=C.all(),out=a.filter(function(i){return i.status!=='Paid'&&i.status!=='Draft'}),od=a.filter(function(i){return i.status==='Overdue'}),paid=a.filter(function(i){return i.status==='Paid'});
  $('#kpis').innerHTML=TS.statCard({label:'Outstanding',icon:'receipt',c:'a',value:TS.money(TS.sum(out.map(function(i){return{v:bal(i)}}),'v')),note:out.length+' open invoices'})+TS.statCard({label:'Overdue',icon:'alert',c:'r',value:TS.money(TS.sum(od.map(function(i){return{v:bal(i)}}),'v')),note:od.length+' need a reminder'})+TS.statCard({label:'Collected',icon:'check-circle',c:'g',value:TS.money(TS.sum(a,'paid')),note:paid.length+' paid in full'})+TS.statCard({label:'Avg. days to pay',icon:'clock',c:'c',value:'17',note:'target: under 21 days'})}
 function tabs(){var a=C.all(),t=[['all','All'],['Draft','Draft'],['Sent','Sent'],['Partial','Partial'],['Overdue','Overdue'],['Paid','Paid']];$('#tabs').innerHTML=t.map(function(x){var n=x[0]==='all'?a.length:a.filter(function(i){return i.status===x[0]}).length;return'<button class="'+(tab===x[0]?'on':'')+'" data-t="'+x[0]+'">'+x[1]+' <span class="n">'+n+'</span></button>'}).join('')}
 $('#tabs').onclick=function(e){var b=e.target.closest('[data-t]');if(b){tab=b.dataset.t;tabs();tb.render()}};
 function rows(){return C.all().filter(function(i){return tab==='all'||i.status===tab})}
 tb=TS.table($('#tbl'),{q:$('#q'),search:['id',function(i){return TS.lookup.client(i.client).name}],rows:rows,sort:'issued',dir:-1,size:8,onRow:function(id){view(id)},empty:{title:'No invoices here',text:'Create an invoice to bill a project milestone.'},cols:[
  {k:'id',label:'Invoice',render:function(i){return'<b>'+i.id+'</b><div class="xs soft">Issued '+TS.date(i.issued)+'</div>'}},
  {k:'client',label:'Client',val:function(i){return TS.lookup.client(i.client).name},render:function(i){var c=TS.lookup.client(i.client);return'<div class="ent">'+TS.av(c.name,'sm sq')+'<div><b>'+TS.esc(c.name)+'</b><small>'+TS.esc(TS.lookup.project(i.project).name)+'</small></div></div>'}},
  {k:'due',label:'Due',render:function(i){var n=TS.daysTo(i.due);return TS.date(i.due)+(i.status!=='Paid'&&i.status!=='Draft'?'<div class="xs" style="color:'+(n<0?'var(--rose)':'var(--soft)')+'">'+(n<0?Math.abs(n)+' days late':n+' days left')+'</div>':'')}},
  {k:'amount',label:'Amount',cls:'right mono',render:function(i){return'<b>'+TS.money(i.amount,1)+'</b>'+(i.paid&&i.paid<i.amount?'<div class="xs soft">'+TS.money(i.paid,1)+' paid</div>':'')}},
  {k:'status',label:'Status',render:function(i){return TS.pill(i.status)}},
  {k:'x',label:'',sort:false,render:function(i){return'<div class="dd"><button class="btn xs ghost ico" data-dd aria-label="Actions">'+TS.ic('more')+'</button><div class="dd-m"><button data-a="view" data-id="'+i.id+'">'+TS.ic('eye')+'View</button>'+(i.status!=='Paid'?'<button data-a="pay" data-id="'+i.id+'">'+TS.ic('check-circle')+'Mark as paid</button><button data-a="rem" data-id="'+i.id+'">'+TS.ic('send')+'Send reminder</button>':'')+'<button class="dang" data-a="del" data-id="'+i.id+'">'+TS.ic('trash')+'Delete</button></div></div>'}}]});
 $('#tbl').addEventListener('click',function(e){var b=e.target.closest('[data-a]');if(!b)return;var id=b.dataset.id,i=C.get(id);b.closest('.dd').classList.remove('on');
  if(b.dataset.a==='view')view(id);if(b.dataset.a==='pay'){C.update(id,{paid:i.amount,status:'Paid'});TS.log('recorded payment',id,'receipt');refresh();TS.toast(id+' marked as paid')}
  if(b.dataset.a==='rem'){var cl=TS.lookup.client(i.client);if(!cl.email){TS.toast('This client has no email address.',true)}else{location.href='mailto:'+encodeURIComponent(cl.email)+'?subject='+encodeURIComponent('Payment reminder: '+id)+'&body='+encodeURIComponent('Hello, invoice '+id+' for '+TS.moneyFull(i.amount-(i.paid||0))+' was due on '+TS.date(i.due)+'. Thank you, TechSate Technologies');TS.toast('Draft opened in your email app')}}
  if(b.dataset.a==='del')TS.confirm({title:'Delete '+id+'?',text:'This cannot be undone.',ok:'Delete invoice'}).then(function(y){if(y){C.remove(id);refresh();TS.toast('Invoice deleted')}})});
 function refresh(){sync();kpis();tabs();tb.render()}
 function view(id){var i=C.get(id);if(!i)return;var c=TS.lookup.client(i.client),tot=TS.sum(i.items.map(function(x){return{v:x.q*x.p}}),'v');
  var html='<div class="invoice" id="invDoc"><div class="row between" style="align-items:flex-start"><div><h2 style="font-size:1.5rem">INVOICE</h2><p class="mb0">'+i.id+'</p></div><div class="right"><b style="font:800 1.2rem var(--f1)">TechSate Technologies</b><p class="mb0 xs">Kampala, Uganda<br>hello@techsate.com</p></div></div><div class="grid c2" style="margin:26px 0"><div><p class="xs mb0">BILLED TO</p><b>'+TS.esc(c.name)+'</b><p class="xs mb0">'+TS.esc(c.contact||'')+'<br>'+TS.esc(c.email||'')+'</p></div><div class="right"><p class="xs mb0">ISSUED '+TS.date(i.issued)+'</p><p class="xs mb0">DUE '+TS.date(i.due)+'</p><p class="xs mb0">PROJECT: '+TS.esc(TS.lookup.project(i.project).name)+'</p></div></div><table><thead><tr><th>Description</th><th class="right">Qty</th><th class="right">Unit price</th><th class="right">Amount</th></tr></thead><tbody>'+i.items.map(function(x){return'<tr><td>'+TS.esc(x.d)+'</td><td class="right">'+x.q+'</td><td class="right">'+TS.num(x.p)+'</td><td class="right">'+TS.num(x.q*x.p)+'</td></tr>'}).join('')+'</tbody></table><div class="right" style="margin-top:20px"><p class="mb0">Total</p><h2 style="font-size:1.6rem">'+TS.moneyFull(tot)+'</h2>'+(i.paid?'<p class="mb0 xs">Paid '+TS.moneyFull(i.paid)+' · Balance '+TS.moneyFull(tot-i.paid)+'</p>':'')+'</div><p class="xs" style="margin-top:26px">Pay by bank transfer or mobile money. Quote the invoice number as reference. Thank you for your business.</p></div>';
  TS.modal({title:i.id,sub:TS.lookup.client(i.client).name,size:'lg',body:'<div class="row gap8" style="margin-bottom:14px">'+TS.pill(i.status)+'</div>'+html,foot:[{label:'Close'},{label:'Print / save PDF',icon:'printer',on:function(){var w=window.open('','_blank');w.document.write('<title>'+i.id+'</title><style>body{font:14px Inter,Arial,sans-serif;padding:40px;color:#0e1d3d}table{width:100%;border-collapse:collapse}th{text-align:left;border-bottom:2px solid #0e1d3d;padding:8px 0}td{padding:10px 0;border-bottom:1px solid #ddd}.right{text-align:right}.grid{display:grid;grid-template-columns:1fr 1fr}.row{display:flex;justify-content:space-between}p{margin:2px 0}</style>'+document.getElementById('invDoc').outerHTML);w.document.close();w.print();return false}}]})}
 var spec=[{k:'client',label:'Client',type:'select',options:TS.db.col('clients').all().map(function(c){return[c.id,c.name]}),full:1},{k:'project',label:'Project',type:'select',options:TS.db.col('projects').all().map(function(p){return[p.id,p.name]}),full:1},{k:'due',label:'Due date',type:'date'},{k:'status',label:'Save as',type:'select',options:['Draft','Sent']}];
 function create(){var m=TS.modal({title:'New invoice',size:'lg',body:TS.form(spec,{due:new Date(Date.now()+14*864e5).toISOString().slice(0,10),status:'Sent'})+'<h4 style="margin:6px 0 10px">Line items</h4><div id="li"></div><button class="btn sm" id="addLi" style="margin-top:8px">'+TS.ic('plus')+'Add line</button><div class="right mt16"><span class="soft sm">Total</span> <b id="tot" style="font:800 1.3rem var(--f1)">UGX 0</b></div>',foot:[{label:'Cancel'},{label:'Create invoice',cls:'btn-primary',on:function(mm){var v=TS.read(mm.el,spec),items=[].slice.call(mm.el.querySelectorAll('.lr')).map(function(r){return{d:r.querySelector('.ld').value.trim(),q:+r.querySelector('.lq').value||1,p:+r.querySelector('.lp').value||0}}).filter(function(x){return x.d&&x.p});if(!items.length){TS.toast('Add at least one line item.',true);return false}
   var n=C.all().map(function(i){return+i.id.split('-').pop()}).reduce(function(a,b){return Math.max(a,b)},0)+1;var amt=TS.sum(items.map(function(x){return{v:x.q*x.p}}),'v');C.add({id:'INV-2026-'+String(n).padStart(3,'0'),client:v.client,project:v.project,issued:new Date().toISOString().slice(0,10),due:v.due,amount:amt,paid:0,status:v.status,items:items});TS.log('created invoice','INV-2026-'+n+' · '+TS.moneyFull(amt),'receipt');refresh();TS.toast('Invoice created')}}]});
  function row(){var r=document.createElement('div');r.className='lr row';r.style.marginBottom='8px';r.innerHTML='<input class="in sm ld grow" placeholder="Description" aria-label="Description"><input class="in sm lq" type="number" min="1" value="1" style="width:70px" aria-label="Quantity"><input class="in sm lp" type="number" min="0" placeholder="Unit price" style="width:140px" aria-label="Unit price"><button class="btn xs ghost ico" aria-label="Remove line">'+TS.ic('x')+'</button>';r.querySelector('button').onclick=function(){r.remove();calc()};r.addEventListener('input',calc);$('#li',m.el).appendChild(r)}
  function calc(){var t=0;m.el.querySelectorAll('.lr').forEach(function(r){t+=(+r.querySelector('.lq').value||0)*(+r.querySelector('.lp').value||0)});$('#tot',m.el).textContent=TS.moneyFull(t)}
  $('#addLi',m.el).onclick=row;row()}
 $('#newBtn').onclick=create;$('#exp').onclick=function(){var r=[['Invoice','Client','Project','Issued','Due','Amount','Paid','Status']];C.all().forEach(function(i){r.push([i.id,TS.lookup.client(i.client).name,TS.lookup.project(i.project).name,i.issued,i.due,i.amount,i.paid,i.status])});TS.csv('techsate-invoices.csv',r)};
 sync();kpis();tabs();tb.render();if(TS.param('new'))create();if(TS.param('open'))view(TS.param('open'));
})();
</script>
@endverbatim
@endsection
