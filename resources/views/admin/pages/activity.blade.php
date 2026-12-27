@extends('admin.layouts.app', ['page' => 'activity', 'title' => 'Activity log'])

@section('content')
@verbatim
<div id="view">
<div class="ph"><div><div class="crumbs"><a href="dashboard">Admin</a><span>/</span><span>Organisation</span></div><h1>Activity log</h1><p>An audit trail of who did what, across the console.</p></div><div class="acts"><button class="btn" id="exp"><svg class="i"><use href="#i-download"/></svg>Export CSV</button></div></div>
<div class="card"><div class="tbar"><div class="ig grow" style="max-width:320px"><svg class="i"><use href="#i-search"/></svg><input class="in sm" id="q" placeholder="Search actions" aria-label="Search activity"></div><select class="in sm" id="fU" style="width:auto" aria-label="Person"><option value="all">Everyone</option></select></div><div id="tbl"></div></div>
</div>
@endverbatim
@endsection

@section('scripts')
@verbatim
<script>
(function(){
 var C=TS.db.col('activity'),$=TS.$;
 TS.db.col('users').all().forEach(function(u){$('#fU').insertAdjacentHTML('beforeend','<option value="'+u.id+'">'+TS.esc(u.name)+'</option>')});
 var tb=TS.table($('#tbl'),{q:$('#q'),filters:[{el:$('#fU'),k:'user'}],search:['action','target',function(a){return TS.lookup.user(a.user).name}],rows:function(){return C.all()},sort:'at',dir:-1,size:12,cols:[
  {k:'at',label:'When',render:function(a){return'<b class="sm">'+TS.ago(a.at)+'</b><div class="xs soft">'+TS.date(a.at)+' · '+new Date(a.at).toTimeString().slice(0,5)+'</div>'}},
  {k:'user',label:'Person',val:function(a){return TS.lookup.user(a.user).name},render:function(a){var u=TS.lookup.user(a.user);return'<span class="row gap8">'+TS.av(u.name,'sm')+'<span class="sm b">'+TS.esc(u.name)+'</span></span>'}},
  {k:'action',label:'Action',render:function(a){return'<span class="row gap8"><span class="chip" style="padding:5px 7px">'+TS.ic(a.icon||'activity')+'</span>'+TS.esc(a.action)+'</span>'}},{k:'target',label:'Details',render:function(a){return'<span class="sm muted">'+TS.esc(a.target)+'</span>'}}]});
 $('#exp').onclick=function(){var r=[['When','Person','Action','Details']];C.all().forEach(function(a){r.push([a.at,TS.lookup.user(a.user).name,a.action,a.target])});TS.csv('techsate-activity.csv',r)};
})();
</script>
@endverbatim
@endsection
