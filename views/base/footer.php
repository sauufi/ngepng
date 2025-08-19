<?php defined('_BASEPATH') or die('Hacking Attempt!'); ?>
<footer class="bd-footer py-5 mt-5 bg-dark small">
  <div class="container py-3 px-4 text-white">
    <div class="row">
      <div class="col-12 col-lg-4">
       <h5>Content</h5>
       <ul class="list-unstyled">
         <li><a class="link-light link-underline-opacity-0 link-underline-opacity-100-hover" href="/new.html">New Resources</a></li>
         <li><a class="link-light link-underline-opacity-0 link-underline-opacity-100-hover" href="/trending.html">Trending Resources</a></li>
         <li><a class="link-light link-underline-opacity-0 link-underline-opacity-100-hover" href="/popular.html">Popular Resources</a></li>
         <li><a class="link-light link-underline-opacity-0 link-underline-opacity-100-hover" href="/categories.html">Categories</a></li>
         <li><a class="link-light link-underline-opacity-0 link-underline-opacity-100-hover" href="/trending-tags.html">Search Trends</a></li>
       </ul>
      </div>

      <div class="col-12 col-lg-4">
       <h5>Contributor</h5>
       <ul class="list-unstyled">
         <li><a class="link-light link-underline-opacity-0 link-underline-opacity-100-hover" href="/login.html">Login</a></li>
         <li><a class="link-light link-underline-opacity-0 link-underline-opacity-100-hover" href="/register.html">Sign Up</a></li>
         <li><a class="link-light link-underline-opacity-0 link-underline-opacity-100-hover" href="/upload.html">Submit Images</a></li>
       </ul>
      </div>

      <div class="col-12 col-lg-4">
       <h5>Contact</h5>
       <ul class="list-unstyled">
         <li><a class="link-light link-underline-opacity-0 link-underline-opacity-100-hover" href="/about.html">About</a></li>
         <li><a class="link-light link-underline-opacity-0 link-underline-opacity-100-hover" href="/dmca.html">DMCA</a></li>
         <li><a class="link-light link-underline-opacity-0 link-underline-opacity-100-hover" href="/terms.html">Terms & Cookies</a></li>
         <li><a class="link-light link-underline-opacity-0 link-underline-opacity-100-hover" href="/contact.html">Contact Us</a></li>
       </ul>
      </div>

      <hr>
      <div class="col-lg mb-2 text-center">
        Copyright <?php echo date("Y");?> &copy; ngepng.com All Rights Reserved.
      </div>
    </div>
  </div>
</footer>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchForm = document.getElementById('searchForm');
    searchForm.addEventListener('submit', function(event) {
        event.preventDefault(); // Prevent the default form submission

        const searchInput = document.getElementById('searchInput');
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
    document.getElementById('menu-toggle')
.addEventListener('click', function(){
  document.body.classList.toggle('nav-open');
});
</script>

<script type="text/javascript">
  window.addEventListener('scroll', function() {
    var navbar = document.getElementById('navbar');
    if (window.scrollY > 0) {
      navbar.classList.add('shadow');
    } else {
      navbar.classList.remove('shadow');
    }
  });
</script>

<script src="/assets/js/bootstrap.bundle.min.js"></script>

</body>

</html>