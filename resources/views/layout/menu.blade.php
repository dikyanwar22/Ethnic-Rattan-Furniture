<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo -->
  <a href="{{ url('/') }}" class="brand-link">
    <img src="{{ asset('assets/AdminLTE-v3.2.0/dist/img/AdminLTELogo.png') }}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
    <span class="brand-text font-weight-light">AdminLTE 3</span>
  </a>

  <!-- Sidebar -->
  <div class="sidebar">
    <!-- Sidebar user panel (optional) -->
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image">
        <img src="{{ asset('assets/AdminLTE-v3.2.0/dist/img/user2-160x160.jpg') }}" class="img-circle elevation-2" alt="User Image">
      </div>
      <div class="info">
        <a href="#" class="d-block">Alexander Pierce</a>
      </div>
    </div>

    <!-- Sidebar Menu -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false" id="all_menu">
        <!-- Menu akan dimuat di sini via AJAX -->
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-spinner fa-spin"></i>
            <p>Loading menu...</p>
          </a>
        </li>
      </ul>
    </nav>
    <!-- /.sidebar-menu -->
  </div>
  <!-- /.sidebar -->
</aside>

<!-- Chatbox -->
<div class="chat_box" style="position: fixed; bottom: 0; right: 20px; z-index: 1000; width: 300px;">
  <div class="chat_head" style="background: #007bff; padding: 10px; cursor: pointer; color: white; border-radius: 5px 5px 0 0;">
    <span style="font-weight: bold;">Support</span>
    <img src="{{ asset('assets/icon/bell.png') }}" align="right" style="width:25px; height:25px; margin-top: -5px;" border="0">
    <span id="total_help" class="badge badge-danger" style="border-radius: 50%; position: absolute; right: 5px; top: 5px;"></span>
  </div>
  <div class="searchBox" style="display: none;">
    <div class="searchBox-inner" align="center" style="border: 1px solid #d0d0d0; padding: 5px; background: white;">
      <input type="text" id="myInput1" class="form-control form-control-sm" onkeyup="myFunction1()" placeholder="Search Support...">
    </div>
  </div>
  <div class="chat_body" style="display: none; max-height: 400px; overflow-y: auto;">
    <div class="member_list" style="background: white;border: 1px solid #d0d0d0;">
      <span id="tampil_helpdesk"></span>
    </div>
  </div>
</div>
<!-- chatbox -->

@php
$request = app('request');
$seg1 = $request->segment(1) ?? '';
$seg2 = $request->segment(2) ?? '';
$seg3 = $request->segment(3) ?? '';
@endphp

<script type="text/javascript">
console.log('Menu script loaded');

// Debug CSRF Token
var csrfToken = document.querySelector('meta[name="csrf-token"]');
if (csrfToken) {
  console.log('CSRF Token found:', csrfToken.getAttribute('content'));
} else {
  console.error('CSRF Token NOT FOUND! Add <meta name="csrf-token"> to your layout!');
}

// Setup AJAX CSRF Token
$.ajaxSetup({
  headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  }
});

// Verify AJAX setup
console.log('AJAX CSRF setup:', $.ajaxSetup().headers);

// Jalankan semua fungsi setelah DOM ready
$(document).ready(function() {
  console.log('Document ready');
  loadMenu();
  total_helpdesk();
  show_helpdesk();
  setupChatbox();
});

// Fungsi untuk memuat menu
function loadMenu() {
  console.log('loadMenu() called');
  
  var uri_name = '{{ $seg1 }}';
  console.log('URI Name:', uri_name);
  
  if (!uri_name) {
    uri_name = 'home';
  }
  
  $.ajax({
    url: '{{ route("all_menu") }}',
    method: 'POST',
    dataType: 'JSON',
    data: {
      _token: $('meta[name="csrf-token"]').attr('content'),
      nama_modul: uri_name,
    },
    beforeSend: function() {
      console.log('Sending request to load menu...');
    },
    success: function(response) {
      console.log('Menu response:', response);
      
      var total_menu_tunggal = response['menu_tunggal'] ? Object.keys(response['menu_tunggal']).length : 0;
      var total_menu = response['sub_menu'] ? Object.keys(response['sub_menu']).length : 0;
      
      console.log('Total menu tunggal:', total_menu_tunggal);
      console.log('Total menu dropdown:', total_menu);
      
      var v_html = '';

      // Menu Tunggal (tanpa dropdown)
      for (var x = 0; x < total_menu_tunggal; x++) {
        var link = '{{ $seg1 }}';
        var active_link = link == response['menu_tunggal'][x].class ? 'active' : '';
        var url = response['menu_tunggal'][x].class;

        v_html += '<li class="nav-item">';
        v_html += '<a href="{{ url("") }}/' + url + '" class="nav-link ' + active_link + '">';
        v_html += '<i class="nav-icon ' + response['menu_tunggal'][x].icon + '"></i>';
        v_html += '<p>' + response['menu_tunggal'][x].menu + '</p>';
        v_html += '</a>';
        v_html += '</li>';
      }

      // Menu dengan Dropdown
      for (var i = 0; i < total_menu; i++) {
        v_html += loadSubMenu(response['sub_menu'][i]);
      }
      
      if (v_html === '') {
        v_html = '<li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon fas fa-info-circle"></i><p>No menu available</p></a></li>';
      }
      
      $('#all_menu').html(v_html);
      console.log('Menu loaded successfully');
      
      // Initialize treeview setelah menu dimuat
      setTimeout(function() {
        $('[data-widget="treeview"]').Treeview('init');
      }, 100);
    },
    error: function(xhr, status, error) {
      console.error('Menu load error:', error);
      console.error('Status:', status);
      console.error('Response:', xhr.responseText);
      
      $('#all_menu').html(
        '<li class="nav-item">' +
        '<a href="#" class="nav-link text-danger">' +
        '<i class="nav-icon fas fa-exclamation-triangle"></i>' +
        '<p>Error loading menu</p>' +
        '</a>' +
        '</li>'
      );
    }
  });
}

// Fungsi untuk memuat submenu
function loadSubMenu(menuItem) {
  var submenuHTML = '';
  var link_dropdown = '{{ $seg2 }}';
  var isActive = menuItem.class == link_dropdown;
  var menuOpenClass = isActive ? 'menu-open' : '';
  var activeClass = isActive ? 'active' : '';

  submenuHTML += '<li class="nav-item ' + menuOpenClass + '">';
  submenuHTML += '<a href="#" class="nav-link ' + activeClass + '">';
  submenuHTML += '<i class="nav-icon ' + menuItem.icon + '"></i>';
  submenuHTML += '<p>';
  submenuHTML += menuItem.menu;
  submenuHTML += '<i class="right fas fa-angle-left"></i>';
  submenuHTML += '</p>';
  submenuHTML += '</a>';
  submenuHTML += '<ul class="nav nav-treeview">';

  $.ajax({
    url: '{{ route("modul_sub_menu") }}',
    method: 'POST',
    dataType: 'JSON',
    data: {
      _token: $('meta[name="csrf-token"]').attr('content'),
      menu_id: menuItem.id
    },
    async: false,
    success: function(response_data) {
      console.log('Submenu response:', response_data);
      var total = Object.keys(response_data).length;
      for (var x = 0; x < total; x++) {
        submenuHTML += generateSubMenuHTML(response_data[x], menuItem);
      }
    },
    error: function(error) {
      console.error('Submenu load error:', error);
    }
  });

  submenuHTML += '</ul>';
  submenuHTML += '</li>';
  return submenuHTML;
}

function generateSubMenuHTML(subMenuItem, menuItem) {
  var link_sub = '{{ $seg3 }}';
  var active_link_sub = link_sub == subMenuItem.uri_sub ? 'active' : '';
  
  var count_notif = subMenuItem.total || 0;
  var total_notif = count_notif > 0 ? '<span class="badge badge-info right">' + count_notif + '</span>' : '';

  var url = 'Navigation' + '/' + subMenuItem.class + '/' + subMenuItem.function;

  var submenuHTML = '';
  submenuHTML += '<li class="nav-item">';
  submenuHTML += '<a href="{{ url("") }}/' + url + '" class="nav-link ' + active_link_sub + '">';
  submenuHTML += '<i class="' + subMenuItem.icon_sub + ' nav-icon"></i>';
  submenuHTML += '<p>' + subMenuItem.sub_menu + ' ' + total_notif + '</p>';
  submenuHTML += '</a>';
  submenuHTML += '</li>';

  return submenuHTML;
}

// Fungsi Helpdesk
function total_helpdesk() {
  console.log('total_helpdesk() called');
  
  $.ajax({
    url: "{{ route('total_helpdesk') }}",
    method: 'GET',
    dataType: 'JSON',
    success: function (response) {
      console.log('Total helpdesk:', response);
      var total = response.total || 0;
      if (total > 0) {
        $('#total_help').text(total).show();
      } else {
        $('#total_help').hide();
      }
    },
    error: function (xhr, status, error) {
      console.error('Total helpdesk error:', error);
    }
  });
}

function show_helpdesk() {
  console.log('show_helpdesk() called');
  
  $.ajax({
    url: "{{ route('helpdesk_in') }}",
    method: 'GET',
    dataType: 'JSON',
    success: function(response) {
      console.log('Helpdesk data:', response);
      var hitung = Object.keys(response).length;

      var elemenHTML = '<ul class="list-unstyled" id="style-5" style="margin: 0; padding: 0;">';
      for(var i = 0; i < hitung; i++) {
        elemenHTML += '<li class="clearfix" style="padding: 10px;border-bottom: 1px solid #d0d0d0;">';
        elemenHTML += '<a href="'+response[i].url+'" target="_blank" style="text-decoration: none; color: inherit;">';
        elemenHTML += '<div class="d-flex">';
        elemenHTML += '<img src="'+response[i].image+'" class="img-circle mr-2" alt="User Image" style="width: 40px;height: 40px;">';
        elemenHTML += '<div class="flex-grow-1">';
        elemenHTML += '<h6 class="mb-0">'+response[i].name+'</h6>';
        elemenHTML += '<small class="text-muted"><i class="far fa-clock"></i> '+response[i].waktu+'</small>';
        elemenHTML += '<p class="mb-0 small">'+response[i].helpdesk+'</p>';
        elemenHTML += '</div>';
        elemenHTML += '</div>';
        elemenHTML += '</a>';
        elemenHTML += '</li>';
      }
      elemenHTML += '</ul>';
      $('#tampil_helpdesk').html(elemenHTML);
    },
    error: function(xhr, status, error) {
      console.error('Helpdesk load error:', error);
    }
  });
}

function myFunction1() {
  var input, filter, ul, li, a, i;
  input = document.getElementById('myInput1');
  filter = input.value.toUpperCase();
  ul = document.getElementById("style-5");
  
  if (!ul) return;
  
  li = ul.getElementsByTagName('li');
  for (i = 0; i < li.length; i++) {
    a = li[i].getElementsByTagName("a")[0];
    if (a.innerHTML.toUpperCase().indexOf(filter) > -1) {
      li[i].style.display = "";
    } else {
      li[i].style.display = "none";
    }
  }
}

// Setup Chatbox
function setupChatbox() {
  console.log('setupChatbox() called');
  
  $('.chat_head').click(function(){
    $('.chat_body').slideToggle('slow');
    $('.searchBox').slideToggle('slow');
  });

  $('.msg_head').click(function(){
    $('.msg_wrap').slideToggle('slow');
  });
}
</script>