@extends('admin.layouts.app', ['page' => 'media', 'title' => 'Media library'])

@section('content')
@verbatim
<div id="view">
<div class="ph"><div><div class="crumbs"><a href="dashboard">Admin</a><span>/</span><span>Website content</span></div><h1>Media library</h1><p>Images used across the public website.</p></div><div class="acts"><button class="btn btn-primary" id="upBtn"><svg class="i"><use href="#i-upload"/></svg>Upload</button><input type="file" id="file" accept="image/*" multiple hidden></div></div>
<div class="grid c4" id="kpis" style="margin-bottom:18px"></div>
<div class="drop" id="drop" tabindex="0" role="button" aria-label="Upload images"><svg class="i" style="width:1.8em;height:1.8em"><use href="#i-upload"/></svg><p class="b mb0" style="color:inherit;margin-top:8px">Drop images here or click to upload</p><p class="xs mb0">PNG, JPG, WebP or SVG. Prefer WebP under 150 KB for fast pages.</p></div>
<div class="row wrap" style="margin:18px 0"><div class="ig grow" style="max-width:300px"><svg class="i"><use href="#i-search"/></svg><input class="in" id="q" placeholder="Search files" aria-label="Search files"></div><div class="seg" id="fl"></div></div>
<div class="grid" id="grid" style="grid-template-columns:repeat(auto-fill,minmax(210px,1fr))"></div>
</div>
@endverbatim
@endsection

@section('scripts')
@verbatim
<script>
(function(){
 var C=TS.db.col('media'),$=TS.$,folder='all';
 function src(f){return f.data||('../assets/img/'+f.path)}
 function fl(){var a=C.all(),fs=['all'].concat(a.map(function(f){return f.folder}).filter(function(v,i,x){return x.indexOf(v)===i}));$('#fl').innerHTML=fs.map(function(f){return'<button class="'+(folder===f?'on':'')+'" data-f="'+f+'">'+(f==='all'?'All':f)+'</button>'}).join('')}
 $('#fl').onclick=function(e){var b=e.target.closest('[data-f]');if(b){folder=b.dataset.f;draw()}};
 function draw(){fl();var q=$('#q').value.toLowerCase(),a=C.all().filter(function(f){return(folder==='all'||f.folder===folder)&&(!q||f.name.toLowerCase().indexOf(q)>-1)});
  $('#kpis').innerHTML=TS.statCard({label:'Files',icon:'image',value:C.all().length,note:'in '+(fl,$('#fl').children.length-1)+' folders'})+TS.statCard({label:'Storage used',icon:'database',c:'c',value:'1.4 MB',note:'of 5 GB plan'})+TS.statCard({label:'Optimised (WebP)',icon:'zap',c:'g',value:Math.round(C.all().filter(function(f){return/webp$/i.test(f.name)}).length/C.all().length*100)+'%',note:'smaller, faster pages'})+TS.statCard({label:'Unused',icon:'alert',c:'a',value:'3',note:'safe to remove'});
  $('#grid').innerHTML=a.map(function(f){return'<div class="card pcard" data-id="'+f.id+'" style="cursor:pointer" tabindex="0" role="button" aria-label="'+TS.esc(f.name)+'"><div style="aspect-ratio:4/3;background:var(--tint) center/contain no-repeat;background-image:url(\''+src(f)+'\');border-bottom:1px solid var(--line)"></div><div style="padding:12px 14px"><b class="sm" style="display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">'+TS.esc(f.name)+'</b><span class="xs soft">'+f.size+' · '+f.folder+'</span></div></div>'}).join('')||'<div class="card empty" style="grid-column:1/-1"><div class="ic">'+TS.ic('image')+'</div><h4>No files</h4><p class="mb0">Upload an image to get started.</p></div>'}
 $('#q').oninput=draw;
 $('#grid').onclick=function(e){var c=e.target.closest('[data-id]');if(!c)return;var f=C.get(c.dataset.id),url='assets/img/'+f.path;TS.modal({title:f.name,sub:f.folder+' · '+f.size,body:'<div style="background:var(--tint);border-radius:14px;padding:14px;text-align:center"><img src="'+src(f)+'" alt="" style="max-height:340px;margin:auto;border-radius:8px"></div><div class="field mt16"><label>Path on the website</label><div class="row"><input class="in grow" readonly value="'+TS.esc(f.data?'(uploaded in this browser)':url)+'"><button class="btn" id="cp">'+TS.ic('copy')+'Copy</button></div></div>',foot:[{label:'Delete',cls:'btn-danger',icon:'trash',on:function(){C.remove(f.id);draw();TS.toast('File removed from the library')}},{label:'Close'}],onOpen:function(m){$('#cp',m.el).onclick=function(){navigator.clipboard&&navigator.clipboard.writeText(url);TS.toast('Path copied')}}})};
 function add(files){[].forEach.call(files,function(file){if(!/^image\//.test(file.type)){TS.toast(file.name+' is not an image.',true);return}if(file.size>1.5e6){TS.toast(file.name+' is over 1.5 MB. Compress it first.',true);return}var r=new FileReader();r.onload=function(){C.add({name:file.name,path:'uploads/'+file.name,data:r.result,kind:'image',size:Math.round(file.size/1024)+' KB',folder:'Uploads'});TS.log('uploaded media',file.name,'image');draw();TS.toast('Uploaded '+file.name)};r.readAsDataURL(file)})}
 $('#upBtn').onclick=function(){$('#file').click()};$('#drop').onclick=function(){$('#file').click()};$('#drop').onkeydown=function(e){if(e.key==='Enter')$('#file').click()};$('#file').onchange=function(){add(this.files)};
 ['dragover','dragenter'].forEach(function(n){$('#drop').addEventListener(n,function(e){e.preventDefault();this.classList.add('over')})});['dragleave','drop'].forEach(function(n){$('#drop').addEventListener(n,function(e){e.preventDefault();this.classList.remove('over');if(n==='drop')add(e.dataTransfer.files)})});
 draw();
})();
</script>
@endverbatim
@endsection
