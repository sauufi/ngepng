<?php include 'base/head.php';?>
<?php include 'base/navbar.php';?>
    <div class="container text-center pt-5 my-5">
      <div class="row px-2">
        <div class="col-12 pt-5">
            <h1 class="display-1 fw-medium">404</h1>
           <h2 class="display-5 fw-medium">Page Not Found</h2>
        </div>
        <div class="col-11 col-lg-12 my-3">
           <p class="fs-3 py-5">Looks like the page you were looking for is gone!</p>
           <div class="col-lg-6 mx-auto mb-5">
             <p class="fs-5">Try searching for something else</p>
              <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                <form id="searchForm2" class="w-100 me-3" role="search">
                  <div class="input-group">
                      <input id="searchInput2" type="search" class="form-control fs-4" placeholder="Search PNG Images..." aria-label="Search">
                      <button type="submit" class="input-group-text bg-success text-white px-4 border-success"><svg class="bi"><use xlink:href="#search"/></svg></button>
                  </div>
                </form>
              </div>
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
<?php include 'base/footer.php';?>