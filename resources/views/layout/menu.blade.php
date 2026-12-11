<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo -->
  <!-- <a href="{{ url('/') }}" class="brand-link">
    <img src="{{ asset('assets/admin/dist/img/AdminLTELogo.png') }}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
    <span class="brand-text font-weight-light">AdminLTE 3</span>
  </a> -->
  <a href="#" class="brand-link d-flex justify-content-center align-items-center"
     onclick="confirmLogout(event)">
      Logout &ensp;<i class="fas fa-sign-out-alt fa-lg"></i>
  </a>
  <form id="logout-form" action="{{ url('/logout') }}" method="POST" class="d-none">
      @csrf
  </form>

  <!-- Sidebar -->
  <div class="sidebar">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <a href="{{ url('Profile') }}">
          <div class="image">
            <img id="avatarPreview"
                     src="{{ auth()->user()->avatar ? asset('uploads/avatars/' . auth()->user()->avatar) : asset('assets/admin/dist/img/user1-128x128.jpg') }}"
                     class="img-circle elevation-2"
                     alt="User Avatar"
                     style="width: 40px; height: 40px; object-fit: cover; border-radius: 50%;">
        </div>
      </a>
      <div class="info">
        <a href="{{ url('Profile') }}" class="d-block">{{ auth()->user()->name }}</a>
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
<!-- <div class="chat_box" style="position: fixed; bottom: 0; right: 20px; z-index: 1000; width: 300px;">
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
</div> -->
<!-- chatbox -->
