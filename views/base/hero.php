<?php defined('_BASEPATH') or die('Hacking Attempt!'); ?>
<nav class="navbar fixed-top navbar-expand-lg bg-body-tertiary border-bottom shadow" id="navbar-hero">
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
<div class="bg-dark text-secondary px-4 py-5 text-center" style="background: #536976;background: -webkit-linear-gradient(to right, #292E49, #536976);background: linear-gradient(to right, #292E49, #536976);">
  <div class="py-5">
    <a href="/"><img class="img-fluid" src="/assets/images/ngepng.svg" width="420px"></a>
    <div class="col-lg-6 mx-auto">
      <p class="fs-4 fw-medium mt-5 mb-4 text-white">Free Millions of PNG Images With Transparent Background</p>
      <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
        <form id="searchForm2" class="w-100 me-3" role="search">
          <div class="input-group">
              <input id="searchInput2" type="search" class="form-control fs-4" placeholder="Search PNG Images..." aria-label="Search">
              <button type="submit" class="input-group-text bg-success text-white px-4 border-success"><svg class="bi"><use xlink:href="#search"/></svg></button>
          </div>
        </form>
      </div>
      <div class="justify-content-sm-center mt-3"> 
      <?php
      $counter = 0;
      foreach ($ImageTagsList as $tag):
        if ($counter >= 8) break;
      ?>
        <a class="btn btn-sm btn-outline-light border-light px-3 mb-2 m-1" href="/free/<?php echo $tag['slug'];?>"><?php echo $tag['tag'];?></a>
      <?php
        $counter++;
      endforeach
      ?>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchForm = document.getElementById('searchForm2');
    searchForm.addEventListener('submit', function(event) {
        event.preventDefault(); // Prevent the default form submission

        const searchInput = document.getElementById('searchInput2');
        let keyword = searchInput.value.trim();

        if (keyword) {
            // Replace spaces with hyphens
            keyword = keyword.replace(/ /g, '-');

            // Replace characters other than a-z, A-Z, 0-9, and hyphens with an empty string
            keyword = keyword.replace(/[^a-zA-Z0-9-]/g, '');

            // Convert the keyword to lowercase
            keyword = keyword.toLowerCase();
            
            // Construct the custom URL
            const url = '/free/' + keyword;
            
            // Redirect to the custom URL
            window.location.href = url;
        }
    });
});
</script>

<script type="text/javascript">
  window.onscroll = function() {scrollFunction()};

function scrollFunction() {
  if (document.body.scrollTop > 488 || document.documentElement.scrollTop > 488) {
    document.getElementById("navbar-hero").style.top = "0";
  } else {
    document.getElementById("navbar-hero").style.top = "-100px";
  }
}
</script>