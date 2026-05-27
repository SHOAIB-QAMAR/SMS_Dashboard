<?php
// owner_panel/includes/navbar.php
?>
<div class="header">
    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
      <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="index.php" style="color: #64BCF4;">SCHOOL MANAGEMENT</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-3 px-3">
            <li class="nav-item">
              <a class="nav-link" href="index.php">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="notices.php">Notice</a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                Fee Pay
              </a>
              <ul class="dropdown-menu border-0 shadow-sm">
                <li><a class="dropdown-item" href="make-payment.php">PAYROLL</a></li>
                <li><a class="dropdown-item" href="see-payment.php">See Payment</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="#">Other Actions</a></li>
              </ul>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="change-password.php">Change-Password</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-danger" href="logout.php">Logout</a>
            </li>
          </ul>
          <form class="d-flex align-items-center" id="searchForm">
            <div id="oranbyte-google-translator" class="me-2" data-default-lang="en" data-lang-root-style="code-flag"
              data-lang-list-style="code-flag"></div>

            <input class="form-control me-2" type="search" placeholder="Search..." aria-label="Search" id="main-search">
            <button class="btn btn-outline-success" type="submit">Search</button>
          </form>
        </div>
      </div>
    </nav>
  </div>
