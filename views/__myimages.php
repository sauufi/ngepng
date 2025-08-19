<?php include 'base/head.php';?>
<?php include 'base/navbar__.php';?>

<div class="container my-5">
  <div class="row px-2">
    <div class="col-12 py-2 my-4">
      <ul class="nav">
        <li class="nav-item">
          <a class="nav-link text-secondary fw-medium border-bottom border-secondary border-3" href="/upload.html">Upload</a>
        </li>
        <?php if ($_SESSION['user']['user_id'] == 1): ?>
        <li class="nav-item">
          <a class="nav-link text-secondary fw-medium border-bottom border-secondary border-3" href="/multi-upload.html">Multi upload</a>
        </li>
        <?php endif ?>
        <li class="nav-item">
          <a class="nav-link text-success fw-medium border-bottom border-success border-3" href="/myimages.html">My images</a>
        </li>
        <?php if ($_SESSION['user']['user_id'] == 1): ?>
        <li class="nav-item">
          <a class="nav-link text-secondary fw-medium border-bottom border-secondary border-3" href="/admin.html">Admin</a>
        </li>
        <?php endif ?>
        <li class="d-flex col border-bottom border-secondary border-3"></li>
      </ul>
    </div>

    <div class="col-12 py-2 mb-4">
      <select class="form-select form-select-sm" id="filterSelect" onchange="applyFilter()">
        <option value="">Show All (<?php echo $totalImages ?? 0;?>)</option>
        <option <?php echo $filters == "pending" ? "selected" : "";?> value="?filters=pending">Show Pending (<?php echo $totalImagesP ?? 0;?>)</option>
        <option <?php echo $filters == "approved" ? "selected" : "";?> value="?filters=approved">Show Approved (<?php echo $totalImagesA ?? 0;?>)</option>
        <option <?php echo $filters == "rejected" ? "selected" : "";?> value="?filters=rejected">Show Rejected (<?php echo $totalImagesR ?? 0;?>)</option>
      </select>
    </div>
    
  <?php if (!empty($images)): ?>
    <?php foreach ($images as $image): ?>
      <div class="col-6 col-lg-2 mb-4">
        <div class="img-show">
          <div class="list-modal img-part"
              data-bs-toggle="modal"
              data-bs-target="#confirmation"
              data-username="@<?php echo $user['username'];?>"
              data-title="<?php echo $image['title']; ?>"
              data-thumbnail="<?php echo $image['thumbnailx1000']; ?>"
              data-onerror="<?php echo $image['thumbnailx500']; ?>"
              data-license="<?php echo $image['license']; ?>"
              data-size="<?php echo $image['size']; ?>"
              data-resolution="<?php echo $image['resolution']; ?>"
              data-tags="<?php echo $image['tags']; ?>"
          >
            <img src="<?php echo $image['thumbnailx1000']; ?>" alt="<?php echo $image['title']; ?>" onerror="this.src='<?php echo $image['thumbnailx500']; ?>'">
          <?php if ($image['status'] == 0): ?>  
            <div class="user-btn-msg bg-warning text-dark"><svg class="bi"><use xlink:href="#pending"/></svg>Pending</div>
            <div class="user-img-msg">This image is being reviewed - please allow a few days for us to complete the process.</div>
          <?php elseif ($image['status'] == 1): ?>
            <div class="user-btn-msg bg-success text-white"><svg class="bi"><use xlink:href="#check-circle-fill"/></svg>Approve</div>
          <?php else: ?>
            <div class="user-btn-msg bg-danger text-white"><svg class="bi"><use xlink:href="#x-circle-fill"/></svg>Reject</div>
          <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <div class="col-11 col-lg-12">
      <h4 class="text-center">You don't have an image yet.</h4>
    </div>
  <?php endif; ?>

<!-- Pagination links -->
    <nav aria-label="Page navigation">
        <ul class="pagination pagination-sm justify-content-center mt-5">
            <li class="page-item <?php echo ($currentPage == 1) ? 'disabled' : ''; ?>">
              <a class="page-link <?php echo ($currentPage == 1) ? 'disabled' : 'text-success'; ?>" href="<?php echo ($currentPage > 1) ? '?page=' . ($currentPage - 1) : '#'; ?><?php echo isset($filters) ? "&filters=$filters" : "";?>" aria-label="Previous">
                  <span aria-hidden="true">&laquo;</span>
                  <span class="sr-only">Previous</span>
              </a>
            </li>

        <?php
        // Calculate the start and end page numbers to display
        $startPage = max(1, $currentPage - 2); // Display 2 pages before the current page
        $endPage = min($totalPages, $currentPage + 2); // Display 2 pages after the current page

        for ($i = $startPage; $i <= $endPage; $i++):
        ?>
            <li class="page-item <?php echo ($i == $currentPage) ? 'active' : ''; ?>">
                <a class="page-link <?php echo ($i == $currentPage) ? 'bg-success border-success' : 'text-success'; ?>" href="?page=<?php echo $i; ?><?php echo isset($filters) ? "&filters=$filters" : "";?>"><?php echo $i; ?></a>
            </li>
        <?php endfor; ?>

            <li class="page-item <?php echo ($currentPage == $totalPages) ? 'disabled' : ''; ?>">
              <a class="page-link <?php echo ($currentPage == $totalPages) ? 'disabled' : 'text-success'; ?>" href="<?php echo ($currentPage < $totalPages) ? '?page=' . ($currentPage + 1) : '#'; ?><?php echo isset($filters) ? "&filters=$filters" : "";?>" aria-label="Next">
                  <span aria-hidden="true">&raquo;</span>
                  <span class="sr-only">Next</span>
              </a>
            </li>
        </ul>
    </nav>

  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="confirmation" tabindex="-1" aria-labelledby="username" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="username"></h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <h1 class="fs-4 fw-medium mb-3" id="title"></h1>
        <img class="img-fluid w-100 mb-3" id="thumbnail" src="" onerror="" alt="Thumbnail">
        <p class="mb-2">License: <b id="license"></b></p>
        <p class="mb-2">Size: <b id="size"></b></p>
        <p class="mb-2">Resolution: <b id="resolution"></b></p>
        <p class="mb-2">Tags: <b id="tags"></b></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script>

  function applyFilter() {
      var selectedValue = document.getElementById("filterSelect").value;
      if (selectedValue) {
          window.location.href = window.location.origin + window.location.pathname + selectedValue;
      } else {
          window.location.href = window.location.origin + window.location.pathname;
      }
  }

    // JavaScript to handle dynamic content loading into modal
    document.querySelectorAll('.list-modal').forEach(item => {
        item.addEventListener('click', event => {
            const username = item.getAttribute('data-username');
            const title = item.getAttribute('data-title');
            const thumbnail = item.getAttribute('data-thumbnail');
            const onerror = item.getAttribute('data-onerror');
            const license = item.getAttribute('data-license');
            const size = item.getAttribute('data-size');
            const resolution = item.getAttribute('data-resolution');
            const tags = item.getAttribute('data-tags');
            document.getElementById('username').innerText = username;
            document.getElementById('title').innerText = title;
            document.getElementById('thumbnail').setAttribute('src', thumbnail);
            document.getElementById('thumbnail').setAttribute('onerror', "this.src='" + onerror + "'");
            document.getElementById('license').innerText = license;
            document.getElementById('size').innerText = size;
            document.getElementById('resolution').innerText = resolution;
            document.getElementById('tags').innerText = tags;
        });
    });
</script>

<script src="/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>