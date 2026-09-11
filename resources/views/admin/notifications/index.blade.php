@extends('layout.default')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">
                <div class="col-sm-6">
                    <h1><i class="fas fa-bell mr-2 text-warning"></i> Notifikasi Admin</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <button class="btn btn-sm btn-outline-primary" id="btn-mark-all"><i class="fas fa-check-double mr-1"></i> Tandai semua dibaca</button>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-outline card-warning">
                <div class="card-header">
                    <div class="btn-group btn-group-sm" id="filter-tabs">
                        <button class="btn btn-primary active" data-filter="all">Semua <span class="badge badge-light ml-1" id="cnt-all">0</span></button>
                        <button class="btn btn-outline-primary" data-filter="unread">Belum dibaca <span class="badge badge-warning ml-1" id="cnt-unread">0</span></button>
                        <button class="btn btn-outline-primary" data-filter="read">Sudah dibaca <span class="badge badge-secondary ml-1" id="cnt-read">0</span></button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div id="notif-list" class="list-group list-group-flush">
                        <div class="text-center py-5 text-muted"><i class="fas fa-spinner fa-spin fa-2x"></i><p class="mt-2">Memuat...</p></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
let curFilter = 'all';
let curPage = 1;
const perPage = 30;
function timeAgo(s){
  let d=new Date(s), now=new Date(), diff=Math.floor((now-d)/1000);
  if(diff<60) return 'Baru saja';
  if(diff<3600) return Math.floor(diff/60)+' menit lalu';
  if(diff<86400) return Math.floor(diff/3600)+' jam lalu';
  return Math.floor(diff/86400)+' hari lalu';
}
function loadList(page=1){
  curPage = page;
  $('#notif-list').html('<div class="text-center py-5 text-muted"><i class="fas fa-spinner fa-spin fa-2x"></i><p class="mt-2">Memuat...</p></div>');
  $('#admin-notif-pagination').remove();
  $.getJSON("{{ url('admin/notifications/list') }}",{filter:curFilter, page:curPage, per_page:perPage},function(res){
    $('#cnt-all').text(res.counts.all); $('#cnt-unread').text(res.counts.unread); $('#cnt-read').text(res.counts.read);
    if(!res.data.length){
      $('#notif-list').html('<div class="text-center py-5 text-muted"><i class="far fa-bell-slash fa-3x mb-3" style="opacity:.3;"></i><p>Tidak ada notifikasi</p></div>');
      return;
    }
    let html='';
    res.data.forEach(n=>{
      let unread = !n.is_read;
      let bg = unread? 'background:#fff8e1; border-left:4px solid #ffc107;' : 'border-left:4px solid transparent;';
      let dot = unread? '<span style="width:10px;height:10px;background:#007bff;border-radius:50%;display:inline-block;margin-left:8px;"></span>':'';
      let iconBg = {success:'#d4edda',info:'#d1ecf1',warning:'#fff3cd',danger:'#f8d7da',primary:'#cfe2ff'}[n.icon_type]||'#e9ecef';
      let iconColor = {success:'#28a745',info:'#17a2b8',warning:'#856404',danger:'#dc3545',primary:'#007bff'}[n.icon_type]||'#555';
      html += `<a href="javascript:void(0);" class="list-group-item list-group-item-action" style="${bg}" onclick="openNotif(${n.id},'${(n.link||'').replace(/'/g,"\\'")}')">
        <div style="display:flex; gap:12px; align-items:flex-start;">
          <span style="width:42px;height:42px;border-radius:50%;background:${iconBg};color:${iconColor};display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="${n.icon}"></i></span>
          <div style="flex:1; min-width:0;">
            <div style="font-weight:700; font-size:14px; color:#222;">${n.title}${dot}</div>
            <div style="font-size:13px; color:#555; margin-top:2px;">${n.description}</div>
            <div style="font-size:11px; color:#999; margin-top:4px;"><i class="far fa-clock"></i> ${timeAgo(n.created_at)} • ${new Date(n.created_at).toLocaleString('id-ID')}</div>
          </div>
          <span class="badge badge-${n.icon_type}">${n.type}</span>
        </div>
      </a>`;
    });
    $('#notif-list').html(html);
    if(res.pagination && res.pagination.last_page > 1){
      let p=res.pagination;
      let pag=`<div id="admin-notif-pagination" class="d-flex justify-content-between align-items-center p-3 border-top bg-white">
        <small class="text-muted">Hal ${p.current_page} dari ${p.last_page} • ${p.total} notifikasi</small>
        <div class="btn-group btn-group-sm">
          <button class="btn btn-outline-primary" ${p.current_page<=1?'disabled':''} onclick="loadList(${p.current_page-1})"><i class="fas fa-chevron-left"></i></button>
          <button class="btn btn-outline-primary" ${p.current_page>=p.last_page?'disabled':''} onclick="loadList(${p.current_page+1})"><i class="fas fa-chevron-right"></i></button>
        </div>
      </div>`;
      $('#notif-list').after(pag);
    }
  });
}
function openNotif(id, link){
  $.post("{{ url('admin/notifications/mark-read') }}/"+id, {_token:$('meta[name="csrf-token"]').attr('content')});
  if(link) window.location.href = link; else setTimeout(()=>loadList(curPage),300);
}
$('#filter-tabs button').on('click', function(){
  $('#filter-tabs button').removeClass('active btn-primary').addClass('btn-outline-primary');
  $(this).removeClass('btn-outline-primary').addClass('active btn-primary');
  curFilter = $(this).data('filter'); loadList(1);
});
$('#btn-mark-all').on('click', function(){
  $.post("{{ url('admin/notifications/mark-all-read') }}", {_token:$('meta[name="csrf-token"]').attr('content')}, function(){ loadList(1); });
});
$(function(){ loadList(1); });
</script>
@endpush
