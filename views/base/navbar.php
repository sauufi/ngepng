<?php defined('_BASEPATH') or die('Hacking Attempt!'); ?>
<nav class="navbar fixed-top navbar-expand-lg bg-body-tertiary border-bottom" id="navbar">
  <div class="container">
    <a class="navbar-brand me-4"  href="/"><img src="/assets/images/ngepng.svg" width="120"></a>

      <div class="burger d-lg-none">
        <a id="menu-toggle" class="menu-toggle" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
          <span class="menu-toggle-bar menu-toggle-bar--top"></span>
          <span class="menu-toggle-bar menu-toggle-bar--middle"></span>
          <span class="menu-toggle-bar menu-toggle-bar--bottom"></span>
        </a>
      </div>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0 navbar-nav-scroll">
        <li class="nav-item">
          <a href="/upload.html" class="d-block btn btn-sm btn-success rounded-0">Upload</a>
        </li>
      </ul>
      <form id="searchForm" class="d-flex col-lg-5" role="search">
        <div class="input-group">
            <input id="searchInput" type="search" class="form-control" placeholder="Search PNG Images..." aria-label="Search">
            <button type="submit" class="input-group-text bg-success text-white"><svg class="bi"><use xlink:href="#search"/></svg></button>
        </div>
      </form>
    </div>
  </div>
</nav>
