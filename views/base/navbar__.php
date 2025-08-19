<?php defined('_BASEPATH') or die('Hacking Attempt!'); ?>
  <header class="p-3 mb-3 border-bottom">
    <div class="container">
      <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start">
        <a href="/" class="me-4">
          <img src="/assets/images/ngepng.svg" width="120">
        </a>
        
        <div class="dropdown text-end ms-auto">
          <a href="#" class="d-block link-body-emphasis text-decoration-none dropdown-toggle text-success" data-bs-toggle="dropdown" aria-expanded="false">
            <?php echo $user['username'];?>
            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16"><path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/><path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"/></svg>
          </a>
          <ul class="dropdown-menu text-small" style="">
            <li><a class="dropdown-item" href="/upload.html">Upload</a></li>
            <li><a class="dropdown-item" href="/myimages.html">My Images</a></li>
          <?php if ($_SESSION['user']['user_id'] == 1): ?>
            <li><a class="dropdown-item" href="/admin.html">Admin</a></li>
          <?php endif ?>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="/logout">Sign out</a></li>
          </ul>
        </div>

      </div>
    </div>
  </header>