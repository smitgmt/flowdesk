
<?php $currentPage = basename($_SERVER['PHP_SELF']); ?>

<div id="sidebar" class="col-2 col-sm-4 col-md-4 col-xl-2 px-sm-2 px-0 sidebar">

  <nav class="navbar border-bottom border-2" style="height: 3rem; padding-bottom:5rem">
    <a class=" nav-link navbar-brand text-light pb-4" href="#">
      <img src="../assets/To-do-list-logo.png" class="logo-img" id="" alt="">
      <span class="d-none d-sm-inline text-uppercase fw-bold">To-Do List</span>
    </a>
  </nav>

  <nav class="nav flex-column p-4 slide">
    <a class="nav-link text-light mb-3 <?= ($currentPage == 'Employee_Dashboard.php') ? 'active' : '' ?>" href="../employee/Employee_Dashboard.php">
      <i class="bi bi-speedometer"></i><span class="d-none d-sm-inline ms-2">Dashboard</span>
    </a>

    <a class="nav-link text-light mb-3 <?= ($currentPage == 'Employee_All_Task.php') ? 'active' : '' ?>" href="../employee/Employee_All_Task.php">
      <i class="bi bi-menu-button-wide-fill"></i><span class="d-none d-sm-inline ms-2">Task</span>
    </a>

    <a class="nav-link text-light"
      href="../login/Employee_Logout_session.php">
      <i class="bi bi-person-circle"></i><span class="d-none d-sm-inline ms-2">Log out</span>
    </a>
  </nav>
</div>




<div class="col-10 col-sm-8 col-xl col-md-8 p-0">
  <nav class="navbar navbar-expand-lg bg-light px-3">
    <div class="d-flex flex-grow-1 align-items-center">


      <a class="nav-link text-dark" href="#">
        <i class="bi bi-list" id="toggleSidebar"></i><span class="d-none d-sm-inline ms-2"></span>
      </a>


      <div class="mx-auto d-flex">
        <input class="form-control form-control-sm me-2" type="search" placeholder="Search" aria-label="Search" />
        <button class="btn btn-outline-primary btn-sm" type="submit">Search</button>
      </div>

      <div class="dropdown ms-auto profile-dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown"
          aria-expanded="false">
          <i class="bi bi-person-circle fs-4" style="color: #0e0e56;"></i>
        </a>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
          <li><a class="dropdown-item" href="../employee/Employee_Profile.php">Profile</a></li>
          <li><a class="dropdown-item" href="../login/Employee_Logout_session.php">Logout</a></li>
        </ul>
      </div>

    </div>
  </nav>

