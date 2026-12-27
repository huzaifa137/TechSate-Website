@extends('admin.layouts.app', ['page' => 'media', 'title' => 'Media library'])

@section('content')
<div id="view">
<div class="ph"><div><h1>Media library</h1><p>Your uploads, plus the images that ship with the website.</p></div><div class="acts"><button class="btn btn-primary" id="upBtn"><svg class="i"><use href="#i-upload"/></svg>Upload</button><input type="file" id="file" multiple hidden></div></div>
<div class="drop" id="drop" tabindex="0" role="button" aria-label="Upload files"><p class="b mb0">Drop files here or click to upload</p><p class="xs mb0">Images, video, audio, documents and archives, up to {{ config('media.max_mb') }} MB each.</p></div>
<p class="sm" id="progress" role="status"></p>
<div class="row wrap" style="margin:18px 0"><div class="ig grow" style="max-width:300px"><svg class="i"><use href="#i-search"/></svg><input class="in" id="q" placeholder="Search files" aria-label="Search files"></div><div class="seg" id="fl"></div></div>
<div class="grid" id="grid" style="grid-template-columns:repeat(auto-fill,minmax(210px,1fr))"></div>
</div>
@endsection

@section('scripts')
@php
    $uploads = \App\Models\Media::latest('id')->get()->map(fn ($m) => ['id' => $m->id, 'name' => $m->name, 'path' => $m->path, 'folder' => $m->folder, 'bytes' => $m->bytes]);
    $site = collect(\Illuminate\Support\Facades\File::allFiles(public_path('assets/img')))->map(fn ($f) => ['id' => null, 'name' => $f->getFilename(), 'path' => 'assets/img/'.str_replace('\\', '/', $f->getRelativePathname()), 'folder' => 'Website', 'bytes' => $f->getSize()]);
@endphp
<script>
(function(){
 var files={{ \Illuminate\Support\Js::from($uploads->concat($site)->values()) }},base={{ \Illuminate\Support\Js::from(url('/')) }},api={{ \Illuminate\Support\Js::from(url('admin/media')) }},max={{ config('media.max_mb') }}*1048576;
 var $=TS.$,folder='all',busy=false,CHUNK=1048576;
 function size(b){return b<1048576?Math.max(1,Math.round(b/1024))+' KB':(b/1048576).toFixed(1)+' MB'}
 function url(f){return base+'/'+f.path.split('/').map(encodeURIComponent).join('/')}
 function isImg(f){return/\.(jpe?g|png|webp|gif|avif|svg)$/i.test(f.path)}
 function draw(){
  var names=['all'].concat(files.map(function(f){return f.folder}).filter(function(v,i,a){return a.indexOf(v)===i}));
  $('#fl').innerHTML=names.map(function(n){return'<button class="'+(folder===n?'on':'')+'" data-f="'+n+'">'+(n==='all'?'All':n)+'</button>'}).join('');
  var q=$('#q').value.toLowerCase();
  $('#grid').innerHTML=files.map(function(f,i){if(folder!=='all'&&f.folder!==folder||q&&f.name.toLowerCase().indexOf(q)<0)return'';
   return'<div class="card pcard" data-i="'+i+'" style="cursor:pointer" tabindex="0" role="button"><div style="aspect-ratio:4/3;display:grid;place-items:center;background:var(--tint);overflow:hidden">'+(isImg(f)?'<img loading="lazy" alt="" src="'+TS.esc(url(f))+'" style="max-width:100%;max-height:100%">':'<b>'+TS.esc(f.path.split('.').pop().toUpperCase())+'</b>')+'</div><div style="padding:12px 14px"><b class="sm" style="display:block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">'+TS.esc(f.name)+'</b><span class="xs soft">'+size(f.bytes)+' · '+f.folder+'</span></div></div>'}).join('')||'<p>No files match.</p>';
 }
 function open(f){
  var foot=[{label:'Open file',cls:'btn-primary',on:function(){window.open(url(f),'_blank','noopener')}},{label:'Close'}];
  if(f.id)foot.unshift({label:'Delete',cls:'btn-danger',icon:'trash',on:function(){TS.confirm({title:'Delete this file?',text:'Pages that link to it will lose it.',ok:'Delete'}).then(function(y){if(!y)return;
   fetch(api+'/'+f.id,{method:'DELETE',headers:{'Accept':'application/json','X-CSRF-TOKEN':window.TS_CSRF}}).then(function(r){if(!r.ok)throw r;files.splice(files.indexOf(f),1);draw();TS.toast('File deleted')}).catch(function(){TS.toast('The file was not deleted.',true)})})}});
  TS.modal({title:TS.esc(f.name),sub:f.folder+' · '+size(f.bytes),body:'<div class="field"><label>Address</label><input class="in" readonly value="'+TS.esc(url(f))+'"></div>',foot:foot});
 }
 function send(file){
  if(file.size>max)return Promise.reject(file.name+' is too large.');
  var id='10000000-1000-4000-8000-100000000000'.replace(/[018]/g,function(c){return(c^Math.random()*16>>c/4).toString(16)});
  function step(offset){
   var body=new FormData();body.append('upload',id);body.append('name',file.name);body.append('size',file.size);body.append('offset',offset);body.append('chunk',file.slice(offset,offset+CHUNK),'chunk');
   $('#progress').textContent='Uploading '+file.name+': '+Math.round(offset/file.size*100)+'%';
   return fetch(api+'/chunk',{method:'POST',headers:{'Accept':'application/json','X-CSRF-TOKEN':window.TS_CSRF},body:body}).then(function(r){return r.json().then(function(j){
    if(!r.ok)throw file.name+': '+(j.message||'upload failed');return j.done?true:step(j.received)})});
  }
  return step(0);
 }
 function add(list){
  if(busy)return TS.toast('Wait for the current upload to finish.',true);
  var all=[].slice.call(list),failed=[];if(!all.length)return;busy=true;
  all.reduce(function(p,file){return p.then(function(){return send(file)}).catch(function(e){failed.push(typeof e==='string'?e:file.name+': upload failed')})},Promise.resolve()).then(function(){
   busy=false;if(!failed.length)return location.reload();$('#progress').textContent=failed.join(' · ')+' (reload to see the files that did upload)'});
 }
 window.addEventListener('beforeunload',function(e){if(busy){e.preventDefault();e.returnValue=''}});
 $('#fl').onclick=function(e){var b=e.target.closest('[data-f]');if(b){folder=b.dataset.f;draw()}};
 $('#q').oninput=draw;
 $('#grid').onclick=function(e){var c=e.target.closest('[data-i]');if(c)open(files[c.dataset.i])};
 $('#upBtn').onclick=$('#drop').onclick=function(){$('#file').click()};
 $('#drop').onkeydown=function(e){if(e.key==='Enter')$('#file').click()};
 $('#file').onchange=function(){add(this.files);this.value=''};
 ['dragover','dragenter','dragleave','drop'].forEach(function(n){$('#drop').addEventListener(n,function(e){e.preventDefault();this.classList.toggle('over',n==='dragover'||n==='dragenter');if(n==='drop')add(e.dataTransfer.files)})});
 draw();
})();
</script>
@endsection
