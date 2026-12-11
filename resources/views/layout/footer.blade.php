<footer class="main-footer">
    <strong>Copyright &copy; {{ date('Y') }} <a href="{{ url('/') }}">Ethnic Rattan Furniture</a>.</strong>
    All rights reserved.
</footer>

<aside class="control-sidebar control-sidebar-dark"></aside>
</div>

<script src="{{ asset('assets/admin/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/jquery-ui/jquery-ui.min.js') }}"></script>
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<script src="{{ asset('assets/admin/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/chart.js/Chart.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
<script src="{{ asset('assets/admin/dist/js/adminlte.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
$.ajaxSetup({
  headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  }
});

$(document).ready(function() {
  loadMenu();
});

function loadMenu() {
  var uri_name = '{{ $seg1 }}';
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
    success: function(response) {
      var total_menu_tunggal = response['menu_tunggal'] ? Object.keys(response['menu_tunggal']).length : 0;
      var total_menu = response['sub_menu'] ? Object.keys(response['sub_menu']).length : 0;
      var grouped_sub = response['grouped_sub'] || {};
      var v_html = '';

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

      for (var i = 0; i < total_menu; i++) {
        var menuItem = response['sub_menu'][i];
        var submenu_items = grouped_sub[menuItem.id] || [];
        v_html += loadSubMenu(menuItem, submenu_items);
      }

      if (v_html === '') {
        v_html = '<li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon fas fa-info-circle"></i><p>No menu available</p></a></li>';
      }

      $('#all_menu').html(v_html);

      setTimeout(function() {
        if ($.fn.Treeview) {
          $('[data-widget="treeview"]').off('click.lte.treeview');
        }

        $('.nav-sidebar').off('click');

        $('.nav-sidebar').on('click', '.has-treeview > .nav-link', function(e) {
          e.preventDefault();
          e.stopImmediatePropagation();

          var $link = $(this);
          var $parent = $link.closest('.has-treeview');
          var $treeview = $parent.children('.nav-treeview');
          var isOpen = $parent.hasClass('menu-open');

          if (!$parent.data('toggling')) {
            $parent.data('toggling', true);

            if (isOpen) {
              $parent.removeClass('menu-open');
              $treeview.slideUp(300, function() {
                $parent.data('toggling', false);
              });
            } else {
              $('.has-treeview.menu-open').not($parent).each(function() {
                $(this).removeClass('menu-open');
                $(this).children('.nav-treeview').slideUp(300);
              });

              $parent.addClass('menu-open');
              $treeview.slideDown(300, function() {
                $parent.data('toggling', false);
              });
            }
          }

          return false;
        });

        $('.nav-sidebar').on('click', '.nav-treeview .nav-link', function(e) {
          e.stopPropagation();
        });
      }, 300);
    },
    error: function() {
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

function loadSubMenu(menuItem, submenu_items) {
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

  for (var x = 0; x < submenu_items.length; x++) {
    submenuHTML += generateSubMenuHTML(submenu_items[x], menuItem);
  }

  submenuHTML += '</ul>';
  submenuHTML += '</li>';
  return submenuHTML;
}

function generateSubMenuHTML(subMenuItem, menuItem) {
  var link_sub = '{{ $seg3 }}';
  var active_link_sub = link_sub == subMenuItem.uri_sub ? 'active' : '';
  var url = 'Menu' + '/' + subMenuItem.class + '/' + subMenuItem.function;

  var submenuHTML = '';
  submenuHTML += '<li class="nav-item">';
  submenuHTML += '<a href="{{ url("") }}/' + url + '" class="nav-link ' + active_link_sub + '">';
  submenuHTML += '<i class="' + subMenuItem.icon_sub + ' nav-icon"></i>';
  submenuHTML += '<p>' + subMenuItem.sub_menu + '</p>';
  submenuHTML += '</a>';
  submenuHTML += '</li>';

  return submenuHTML;
}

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
