<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current = basename($_SERVER['PHP_SELF']);

function isActive($page, $current) {
  return $page === $current ? 'active aria-current="page"' : '';
}
?>

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
  <div class="container">

    <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#mainNavbar"
            aria-controls="mainNavbar" aria-expanded="false"
            aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-between" id="mainNavbar">

      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link <?= isActive('index.php',$current) ?>" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= isActive('threatmodel.php',$current) ?>" href="threatmodel.php">Threat Model</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= isActive('guidelines.php',$current) ?>" href="guidelines.php">Guidelines</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= isActive('methodology.php',$current) ?>" href="methodology.php">Methodology</a>
        </li>
      </ul>

      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link <?= isActive('about.php',$current) ?>" href="about.php">About Me</a>
        </li>
        
        <li class="nav-item">
          <a class="btn btn-primary ms-2" href="demo.php">Try Demo</a>
        </li>

        <?php 
        // Define the states
        $isLoggedIn = isset($_SESSION['user_id']);
        $isRecovering = isset($_SESSION['recovery_verified']) || isset($_SESSION['recovery_username']);
        
        //  ONLY show Account and Logout if the user is fully logged in 
        // AND they are not currently in a recovery flow
        if($isLoggedIn && !$isRecovering): ?>

          <li class="nav-item">
            <a class="nav-link <?= isActive('account.php',$current) ?>" href="account.php">Account</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="logout.php">Logout</a>
          </li>

        <?php 
        endif; 
        ?>

      </ul>
    </div>
  </div>
</nav>