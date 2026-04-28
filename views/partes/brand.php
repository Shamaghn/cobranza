
<a href="inicio" class="brand-link">
      <img src="views/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">SIGCA</span>
    </a>

      <!-- Sidebar -->
      <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="views/img/user.png" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <?php include_once "models/UserPermisos.php"; ?>
          <a style="font-size:17px;" href="#" class="d-block"><b><?php echo $n ?></b>
          <a href="#" class="d-block">Usuario: <?php echo $u ?>
 
        </div>
      </div>

         <!-- SidebarSearch Form -->
         <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div>




