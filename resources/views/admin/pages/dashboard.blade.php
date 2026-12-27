@extends('admin.layouts.app', ['page' => 'dashboard', 'title' => 'Dashboard'])

@section('content')
@verbatim
<div id="view">
<div class="ph hero"><div><div class="crumbs"><a href="dashboard">Admin</a><span>/</span><span>Dashboard</span></div><h1><span id="greet">Good day</span></h1><p>Here is where TechSate stands today: pipeline, delivery, cash and support.</p></div><div class="acts"><a class="btn" href="analytics"><svg class="i"><use href="#i-activity"/></svg>Analytics</a><a class="btn btn-primary" href="leads?new=1"><svg class="i"><use href="#i-plus"/></svg>New lead</a></div></div>
<div id="alerts" class="col mb0" style="margin-bottom:18px"></div>
<div class="grid c4" id="kpis"></div>
<div class="grid c-8-4 mt16">
 <div class="card"><div class="card-h"><div><h3>Revenue</h3><p>Invoiced vs collected, last 12 months (UGX millions)</p></div><div class="legend"><span><i style="background:#2458d6"></i>Invoiced</span><span><i style="background:#19b6ea"></i>Collected</span></div></div><div class="card-b" id="revChart"></div></div>
 <div class="card"><div class="card-h"><div><h3>Sales pipeline</h3><p>Open value by stage</p></div><a class="tlink sm b" href="leads">Open board</a></div><div class="card-b" id="pipe"></div></div>
</div>
<div class="grid c-7-5 mt16">
 <div class="card"><div class="card-h"><div><h3>Projects needing attention</h3><p>At risk, delayed or due within 3 weeks</p></div><a class="btn sm" href="projects">All projects</a></div><div class="card-b flush mt16"><div class="tw" id="attn"></div></div></div>
 <div class="card"><div class="card-h"><div><h3>Recent activity</h3><p>What the team did lately</p></div><a class="btn sm" href="activity">View log</a></div><div class="card-b"><div class="tl" id="feed"></div></div></div>
</div>
<div class="card mt16"><div class="card-h"><div><h3>Delivered platforms</h3><p>The work shown on the public website</p></div><a class="btn sm" href="portfolio">Manage portfolio</a></div><div class="card-b"><div class="shots" id="shots"></div></div></div>
<div class="grid c3 mt16">
 <div class="card"><div class="card-h"><div><h3>Latest leads</h3><p>Waiting for a first reply</p></div></div><div class="card-b col" id="newLeads"></div></div>
 <div class="card"><div class="card-h"><div><h3>Website traffic sources</h3><p>Last 30 days</p></div></div><div class="card-b"><div id="trafficDonut"></div><div class="legend mt16" id="trafficLeg" style="justify-content:center"></div></div></div>
 <div class="card"><div class="card-h"><div><h3>Team capacity</h3><p>Active projects per person</p></div></div><div class="card-b col" id="cap"></div></div>
</div>
</div>
@endverbatim
@endsection

@section('scripts')
@verbatim
<script>
(function(){
 var L=TS.db.col('leads').all(),P=TS.db.col('projects').all(),I=TS.db.col('invoices').all(),T=TS.db.col('tickets').all(),M=TS.db.col('messages').all(),U=TS.db.col('users').all(),me=TS.me()||{name:'there'},S=TS.series;
 var h=new Date().getHours();TS.$('#greet').textContent=(h<12?'Good morning':h<17?'Good afternoon':'Good evening')+', '+me.name.split(' ')[0];
 var open=L.filter(function(l){return['new','contacted','qualified','proposal'].indexOf(l.stage)>-1}),pipeVal=TS.sum(open,'value');
 var active=P.filter(function(p){return p.status==='In progress'}),outstanding=TS.sum(I.filter(function(i){return i.status!=='Paid'&&i.status!=='Draft'}),'amount')-TS.sum(I.filter(function(i){return i.status!=='Paid'}),'paid');
 var ytd=TS.sum(S.revenue)*1e6,openT=T.filter(function(t){return t.status==='Open'||t.status==='In progress'}),won=L.filter(function(l){return l.stage==='won'}).length,closed=L.filter(function(l){return l.stage==='won'||l.stage==='lost'}).length;
 TS.$('#kpis').innerHTML=
  TS.statCard({label:'Revenue this year',icon:'dollar',value:TS.money(ytd),delta:18,note:'vs last year',spark:S.revenue,color:'#2458d6'})+
  TS.statCard({label:'Pipeline value',icon:'target',c:'v',value:TS.money(pipeVal),delta:12,note:open.length+' open leads',spark:S.enquiries,color:'#8b6cf6'})+
  TS.statCard({label:'Active projects',icon:'rocket',c:'c',value:active.length+'<span class="soft" style="font-size:1rem;font-weight:700"> / '+P.length+'</span>',delta:0,note:P.filter(function(p){return p.status==='Live'}).length+' live in support',spark:[3,4,4,5,5,6,5,6,7,7,6,active.length],color:'#19b6ea'})+
  TS.statCard({label:'Open tickets',icon:'life',c:openT.some(function(t){return t.priority==='Urgent'})?'r':'a',value:openT.length,delta:-8,note:'1 urgent · avg reply 3h',spark:[9,8,10,7,8,6,7,6,5,6,5,openT.length],color:'#f0587a'});
 /* alerts */
 var al=[],od=I.filter(function(i){return i.status==='Overdue'}),un=M.filter(function(m){return!m.read}).length;
 if(od.length)al.push('<div class="callout" style="background:#fff2d9;border-color:#f7dfae"><svg class="i" style="color:#b9770c"><use href="#i-alert"/></svg><p style="color:#6e4a07"><b>'+od.length+' overdue invoice'+(od.length>1?'s':'')+'</b> ('+TS.money(TS.sum(od,'amount'))+'). <a href="invoices" class="b">Send reminders</a></p></div>');
 if(un)al.push('<div class="callout"><svg class="i"><use href="#i-inbox"/></svg><p><b>'+un+' unread message'+(un>1?'s':'')+'</b> in the inbox. <a href="messages" class="b">Open inbox</a></p></div>');
 TS.$('#alerts').innerHTML=al.join('');
 /* revenue */
 TS.chart.area(TS.$('#revChart'),{labels:S.months,label:'Revenue by month',series:[{name:'Invoiced',data:S.revenue,color:'#2458d6'},{name:'Collected',data:S.revenue.map(function(v,i){return Math.round(v*(i>9?.82:.94))}),color:'#19b6ea'}],fmt:function(v){return Math.round(v)}});
 /* pipeline */
 var st=[['new','New','#8791aa'],['contacted','Contacted','#19b6ea'],['qualified','Qualified','#5b5ff0'],['proposal','Proposal','#2458d6'],['won','Won','#12b886']],mx=Math.max.apply(null,st.map(function(s){return TS.sum(L.filter(function(l){return l.stage===s[0]}),'value')}));
 TS.$('#pipe').innerHTML=st.map(function(s){var v=TS.sum(L.filter(function(l){return l.stage===s[0]}),'value'),n=L.filter(function(l){return l.stage===s[0]}).length;return'<div style="margin-bottom:16px"><div class="row between sm" style="margin-bottom:6px"><b>'+s[1]+' <span class="soft" style="font-weight:500">· '+n+'</span></b><span class="b mono">'+TS.money(v)+'</span></div><div class="prog"><i style="--w:'+Math.round(v/mx*100)+'%;background:'+s[2]+'"></i></div></div>'}).join('')+'<div class="callout"><svg class="i"><use href="#i-trend"/></svg><p>Win rate <b>'+(closed?Math.round(won/closed*100):0)+'%</b> on closed leads. Median lead-to-proposal: 11 days.</p></div>';
 /* attention */
 var at=P.filter(function(p){return p.status!=='Live'&&(p.health==='At risk'||p.health==='Delayed'||TS.daysTo(p.due)<=21&&p.progress<100)}).sort(function(a,b){return new Date(a.due)-new Date(b.due)});
 TS.$('#attn').innerHTML='<table class="t"><thead><tr><th>Project</th><th>Health</th><th>Progress</th><th>Due</th></tr></thead><tbody>'+at.map(function(p){return'<tr class="click" onclick="location.href=\'projects?open='+p.id+'\'"><td><div class="ent"><div><b>'+TS.esc(p.name)+'</b><small>'+TS.esc(TS.lookup.client(p.client).name)+' · '+p.phase+'</small></div></div></td><td>'+TS.pill(p.health)+'</td><td style="min-width:130px"><div class="prog '+(p.health==='Delayed'?'r':p.health==='At risk'?'a':'')+'"><i style="--w:'+p.progress+'%"></i></div><span class="xs soft">'+p.progress+'%</span></td><td class="nowrap">'+TS.date(p.due)+'<div class="xs '+(TS.daysTo(p.due)<=7?'b':'soft')+'" style="'+(TS.daysTo(p.due)<=7?'color:var(--rose)':'')+'">'+(TS.daysTo(p.due)>=0?TS.daysTo(p.due)+' days left':'Past due')+'</div></td></tr>'}).join('')+'</tbody></table>';
 /* feed */
 TS.$('#feed').innerHTML=TS.db.col('activity').all().slice(0,6).map(function(a){var u=TS.lookup.user(a.user);return'<div class="ev"><b>'+TS.esc(u.name.split(' ')[0])+' '+TS.esc(a.action)+'</b><small>'+TS.esc(a.target)+' · '+TS.ago(a.at)+'</small></div>'}).join('');
 /* new leads */
 TS.$('#newLeads').innerHTML=L.filter(function(l){return l.stage==='new'}).map(function(l){return'<a class="row" href="leads?open='+l.id+'" style="color:inherit">'+TS.av(l.name)+'<div class="grow ent"><div><b>'+TS.esc(l.name)+'</b><small>'+TS.esc(l.org)+'</small></div></div><div class="right"><b class="sm mono">'+TS.money(l.value)+'</b><div class="xs soft">'+TS.ago(l.created)+'</div></div></a>'}).join('')||'<div class="empty"><h4>Inbox zero</h4><p class="mb0">Every lead has had a first reply.</p></div>';
 /* delivered platforms: screenshots shared with the public site */
 TS.$('#shots').innerHTML=TS.db.col('portfolio').all().map(function(w){var src='../assets/img/projects/'+encodeURIComponent(w.slug)+'-desktop.';return'<a class="shot" href="portfolio"><span><img loading="lazy" alt="" src="'+src+'webp" onerror="this.onerror=function(){this.remove()};this.src=\''+src+'png\'"></span><b>'+TS.esc(w.title)+'</b><small>'+TS.esc(w.sector)+'</small></a>'}).join('');
 /* traffic */
 var cols=['#2458d6','#19b6ea','#5b5ff0','#12b886','#f5a524'];
 TS.chart.donut(TS.$('#trafficDonut'),{data:S.traffic.map(function(t,i){return[t[0],t[1],cols[i]]}),center:TS.num(S.visitors[11]),sub:'visits',label:'Traffic sources'});
 TS.$('#trafficLeg').innerHTML=S.traffic.map(function(t,i){return'<span><i style="background:'+cols[i]+'"></i>'+t[0]+' '+t[1]+'%</span>'}).join('');
 /* capacity */
 TS.$('#cap').innerHTML=U.filter(function(u){return u.status==='Active'&&['Project Manager','Developer','Designer','Super Admin'].indexOf(u.role)>-1}).map(function(u){var n=P.filter(function(p){return p.status!=='Live'&&(p.lead===u.id||p.team.indexOf(u.id)>-1)}).length,pct=Math.min(100,n*15);return'<div><div class="row between sm" style="margin-bottom:6px"><span class="row gap8">'+TS.av(u.name,'sm')+'<b>'+TS.esc(u.name.split(' ')[0])+'</b><span class="soft xs">'+u.title.split(' ').slice(-2).join(' ')+'</span></span><span class="b">'+n+'</span></div><div class="prog '+(pct>80?'r':pct>60?'a':'g')+'"><i style="--w:'+pct+'%"></i></div></div>'}).join('');
})();
</script>
@endverbatim
@endsection
