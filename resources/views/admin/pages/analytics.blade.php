@extends('admin.layouts.app', ['page' => 'analytics', 'title' => 'Analytics'])

@section('content')
@verbatim
<div id="view">
<div class="ph"><div><div class="crumbs"><a href="dashboard">Admin</a><span>/</span><span>Analytics</span></div><h1>Analytics</h1><p>How the website turns visitors into enquiries, and which content earns its keep.</p></div><div class="acts"><div class="seg" id="rng"><button data-r="3">3 months</button><button data-r="6">6 months</button><button class="on" data-r="12">12 months</button></div><button class="btn" id="exp"><svg class="i"><use href="#i-download"/></svg>Export</button></div></div>
<div class="grid c4" id="kpis" style="margin-bottom:18px"></div>
<div class="grid c-8-4">
 <div class="card"><div class="card-h"><div><h3>Visitors</h3><p>Unique visitors per month</p></div></div><div class="card-b" id="visChart"></div></div>
 <div class="card"><div class="card-h"><div><h3>Conversion funnel</h3><p>Last 30 days</p></div></div><div class="card-b" id="funnel"></div></div>
</div>
<div class="grid c2 mt16">
 <div class="card"><div class="card-h"><div><h3>Enquiries and revenue</h3><p>Enquiries (bars) with invoiced revenue in UGX millions</p></div><div class="legend"><span><i style="background:#5b5ff0"></i>Enquiries</span><span><i style="background:#19b6ea"></i>Revenue (÷4)</span></div></div><div class="card-b" id="enqChart"></div></div>
 <div class="card"><div class="card-h"><div><h3>Top pages</h3><p>Views and average time on page</p></div></div><div class="card-b flush mt16"><div class="tw" id="pages"></div></div></div>
</div>
<div class="grid c3 mt16">
 <div class="card"><div class="card-h"><div><h3>Traffic sources</h3></div></div><div class="card-b"><div id="srcDonut"></div><div class="legend mt16" id="srcLeg" style="justify-content:center"></div></div></div>
 <div class="card"><div class="card-h"><div><h3>Devices</h3></div></div><div class="card-b col" id="dev"></div></div>
 <div class="card"><div class="card-h"><div><h3>Countries</h3></div></div><div class="card-b col" id="cty"></div></div>
</div>
<p class="xs soft mt16">Figures are sample data. Connect Plausible, Google Analytics or your own server logs in the backend phase.</p>
</div>
@endverbatim
@endsection

@section('scripts')
@verbatim
<script>
(function(){
 var S=TS.series,$=TS.$,n=12;
 function bars(el,data,col){$(el).innerHTML=data.map(function(d){return'<div><div class="row between sm" style="margin-bottom:6px"><b>'+d[0]+'</b><span class="mono">'+d[1]+'%</span></div><div class="prog"><i style="--w:'+d[1]+'%;background:'+col+'"></i></div></div>'}).join('')}
 function draw(){var sl=function(a){return a.slice(12-n)},lab=sl(S.months),v=sl(S.visitors),e=sl(S.enquiries),r=sl(S.revenue),tv=TS.sum(v),te=TS.sum(e);
  $('#kpis').innerHTML=TS.statCard({label:'Visitors',icon:'users',value:TS.num(tv),delta:21,note:'vs previous period',spark:v,color:'#2458d6'})+TS.statCard({label:'Enquiries',icon:'mail',c:'v',value:te,delta:17,note:'form submissions',spark:e,color:'#8b6cf6'})+TS.statCard({label:'Visitor → enquiry',icon:'target',c:'g',value:(te/tv*100).toFixed(2)+'%',delta:4,note:'conversion rate'})+TS.statCard({label:'Avg. session',icon:'clock',c:'c',value:'2m 48s',delta:9,note:'2.9 pages per visit'});
  TS.chart.area($('#visChart'),{labels:lab,label:'Visitors',series:[{name:'Visitors',data:v,color:'#2458d6'}],fmt:function(x){return x>=1000?(x/1000).toFixed(1)+'k':Math.round(x)}});
  TS.chart.bars($('#enqChart'),{labels:lab,label:'Enquiries and revenue',series:[{name:'Enquiries',data:e,color:'#5b5ff0'},{name:'Revenue ÷4',data:r.map(function(x){return Math.round(x/4)}),color:'#19b6ea'}],fmt:function(x){return Math.round(x)}})}
 var fn=[['Website visitors',4710,'#2458d6'],['Viewed a case study',1840,'#3b7bf2'],['Opened the project wizard',412,'#5b5ff0'],['Submitted a brief',31,'#12b886']];
 $('#funnel').innerHTML=fn.map(function(f,i){return'<div style="margin-bottom:14px"><div class="row between sm" style="margin-bottom:6px"><b>'+f[0]+'</b><span class="mono">'+TS.num(f[1])+(i?' <span class="soft xs">'+Math.round(f[1]/fn[i-1][1]*100)+'%</span>':'')+'</span></div><div class="prog" style="height:12px"><i style="--w:'+Math.max(3,Math.round(f[1]/fn[0][1]*100))+'%;background:'+f[2]+'"></i></div></div>'}).join('')+'<div class="callout"><svg class="i"><use href="#i-zap"/></svg><p>Most visitors drop between case study and wizard. Test a stronger call to action on <b>/work</b>.</p></div>';
 $('#pages').innerHTML='<table class="t"><thead><tr><th>Page</th><th class="right">Views</th><th class="right">Avg. time</th></tr></thead><tbody>'+S.topPages.map(function(p){return'<tr><td><span class="sm" style="word-break:break-all">'+p[0]+'</span></td><td class="right mono">'+TS.num(p[1])+'</td><td class="right mono">'+p[2]+'</td></tr>'}).join('')+'</tbody></table>';
 var cols=['#2458d6','#19b6ea','#5b5ff0','#12b886','#f5a524'];TS.chart.donut($('#srcDonut'),{data:S.traffic.map(function(t,i){return[t[0],t[1],cols[i]]}),center:'46%',sub:'organic',label:'Traffic sources'});$('#srcLeg').innerHTML=S.traffic.map(function(t,i){return'<span><i style="background:'+cols[i]+'"></i>'+t[0]+'</span>'}).join('');
 bars('#dev',S.devices,'var(--g2)');bars('#cty',S.countries,'var(--g1)');
 $('#rng').onclick=function(e){var b=e.target.closest('[data-r]');if(!b)return;n=+b.dataset.r;[].forEach.call($('#rng').children,function(x){x.classList.toggle('on',x===b)});draw()};
 $('#exp').onclick=function(){var r=[['Month','Visitors','Enquiries','Revenue (UGX M)']];S.months.forEach(function(m,i){r.push([m,S.visitors[i],S.enquiries[i],S.revenue[i]])});TS.csv('techsate-analytics.csv',r)};
 draw();
})();
</script>
@endverbatim
@endsection
