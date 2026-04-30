  <footer class="main-footer">
    <strong>Copyright &copy; 2014-{{ date('Y') }} <a href="https://adminlte.io">AdminLTE.io</a>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b>Version</b> 3.2.0
    </div>
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="{{ asset('assets/admin/plugins/jquery/jquery.min.js') }}"></script>
<!-- jQuery UI 1.11.4 -->
<script src="{{ asset('assets/admin/plugins/jquery-ui/jquery-ui.min.js') }}"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="{{ asset('assets/admin/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<!-- ChartJS -->
<script src="{{ asset('assets/admin/plugins/chart.js/Chart.min.js') }}"></script>
<!-- Sparkline -->
<script src="{{ asset('assets/admin/plugins/sparklines/sparkline.js') }}"></script>
<!-- JQVMap -->
<script src="{{ asset('assets/admin/plugins/jqvmap/jquery.vmap.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/jqvmap/maps/jquery.vmap.usa.js') }}"></script>
<!-- jQuery Knob Chart -->
<script src="{{ asset('assets/admin/plugins/jquery-knob/jquery.knob.min.js') }}"></script>
<!-- daterangepicker -->
<script src="{{ asset('assets/admin/plugins/moment/moment.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/daterangepicker/daterangepicker.js') }}"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="{{ asset('assets/admin/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>
<!-- Summernote -->
<script src="{{ asset('assets/admin/plugins/summernote/summernote-bs4.min.js') }}"></script>
<!-- overlayScrollbars -->
<script src="{{ asset('assets/admin/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
<!-- AdminLTE App -->
<script src="{{ asset('assets/admin/dist/js/adminlte.js') }}"></script>
<!-- Swal Alert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Datatables -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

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

      // PERBAIKAN #1: Disable AdminLTE Treeview dan gunakan custom toggle
      setTimeout(function() {
        console.log('Initializing custom menu toggle');

        // PENTING: Destroy AdminLTE Treeview untuk menghindari konflik
        if ($.fn.Treeview) {
          $('[data-widget="treeview"]').off('click.lte.treeview');
        }

        // Hapus semua event handler lama di sidebar
        $('.nav-sidebar').off('click');

        // Custom toggle untuk dropdown menu - gunakan mousedown untuk mencegah konflik
        $('.nav-sidebar').on('click', '.has-treeview > .nav-link', function(e) {
          e.preventDefault();
          e.stopImmediatePropagation(); // Lebih kuat dari stopPropagation

          var $link = $(this);
          var $parent = $link.closest('.has-treeview');
          var $treeview = $parent.children('.nav-treeview');
          var isOpen = $parent.hasClass('menu-open');

          console.log('Toggle clicked - Currently:', isOpen ? 'OPEN' : 'CLOSED');

          // Toggle menu dengan flag untuk mencegah re-trigger
          if (!$parent.data('toggling')) {
            $parent.data('toggling', true);

            if (isOpen) {
              // Tutup menu
              $parent.removeClass('menu-open');
              $treeview.slideUp(300, function() {
                $parent.data('toggling', false);
              });
            } else {
              // Tutup semua menu lain terlebih dahulu
              $('.has-treeview.menu-open').not($parent).each(function() {
                $(this).removeClass('menu-open');
                $(this).children('.nav-treeview').slideUp(300);
              });

              // Buka menu ini
              $parent.addClass('menu-open');
              $treeview.slideDown(300, function() {
                $parent.data('toggling', false);
              });
            }
          }

          return false;
        });

        // Pastikan submenu link bisa diklik normal (tidak toggle parent)
        $('.nav-sidebar').on('click', '.nav-treeview .nav-link', function(e) {
          e.stopPropagation();
          // Biarkan link submenu berfungsi normal (navigasi)
        });

        console.log('Custom menu toggle ready');
      }, 300);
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

  submenuHTML += '<li class="nav-item has-treeview ' + menuOpenClass + '">';
  submenuHTML += '<a href="#" class="nav-link ' + activeClass + '">';
  submenuHTML += '<i class="nav-icon ' + menuItem.icon + '"></i>';
  submenuHTML += '<p>';
  submenuHTML += menuItem.menu;
  submenuHTML += '<i class="right fas fa-angle-left"></i>';
  submenuHTML += '</p>';
  submenuHTML += '</a>';
  submenuHTML += '<ul class="nav nav-treeview" style="' + (isActive ? 'display: block;' : 'display: none;') + '">';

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

  var url = 'Menu' + '/' + subMenuItem.class + '/' + subMenuItem.function;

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

<script type="text/javascript">
function confirmLogout(event) {
    event.preventDefault();

    Swal.fire({
        title: 'Logout?',
        text: 'Apakah Anda yakin ingin keluar?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Logout',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('logout-form').submit();
        }
    });
}
</script>
@stack('scripts')
</body>
</html>
