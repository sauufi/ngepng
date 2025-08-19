<?php include 'base/head.php';?>
<?php include 'base/navbar__.php';?>

<div class="container my-5">
  <div class="row">
    <div class="col-12 py-2 my-4">
      <ul class="nav">
        <li class="nav-item">
          <a class="nav-link text-success fw-medium border-bottom border-secondary border-3" href="/upload.html">Upload</a>
        </li>
        <?php if ($_SESSION['user']['user_id'] == 1): ?>
        <li class="nav-item">
          <a class="nav-link text-secondary fw-medium border-bottom border-secondary border-3" href="/multi-upload.html">Multi upload</a>
        </li>
        <?php endif ?>
        <li class="nav-item">
          <a class="nav-link text-secondary fw-medium border-bottom border-secondary border-3" href="/myimages.html">My images</a>
        </li>
        <?php if ($_SESSION['user']['user_id'] == 1): ?>
        <li class="nav-item">
          <a class="nav-link text-secondary fw-medium border-bottom border-success border-3" href="/admin.html">Admin</a>
        </li>
        <?php endif ?>
        <li class="d-flex col border-bottom border-secondary border-3"></li>
      </ul>
    </div>

    <div class="col-12 mb-0">
      <p class="d-inline-flex gap-1">
        <a class="btn btn-sm btn-secondary px-2" data-bs-toggle="collapse" href="#collapse" role="button" aria-expanded="false" aria-controls="collapse">
          <svg class="bi"><use xlink:href="#sliders"/></svg> Users
        </a>
        <button class="btn btn-sm border-0" disabled>@<?php echo $username ? $username : "All users";?></button>
      </p>
      <div class="collapse" id="collapse">
        <a href="admin.html" class="btn btn-sm btn-outline-secondary px-2 py-1 mb-1">
          All users
        </a>
    <?php foreach ($users as $user): ?>
        <a href="?username=<?php echo $user;?>" class="btn btn-sm btn-<?php echo $username == $user ? "secondary" : "outline-secondary";?> px-2 py-1 mb-1">
          @<?php echo $user;?>
        </a>
    <?php endforeach; ?>
      </div>
    </div>

    <div class="col-12 py-2 mb-4">
      <select class="form-select form-select-sm" id="filterSelect" onchange="applyFilter()">
        <option value="">Show All (<?php echo $totalImages ?? 0;?>)</option>
        <option <?php echo $filters == "pending" ? "selected" : "";?> value="?filters=pending<?php echo $currentUsername;?>">Show Pending (<?php echo $totalImagesP ?? 0;?>)</option>
        <option <?php echo $filters == "approved" ? "selected" : "";?> value="?filters=approved<?php echo $currentUsername;?>">Show Approved (<?php echo $totalImagesA ?? 0;?>)</option>
        <option <?php echo $filters == "rejected" ? "selected" : "";?> value="?filters=rejected<?php echo $currentUsername;?>">Show Rejected (<?php echo $totalImagesR ?? 0;?>)</option>
      </select>
    </div>

  <?php if (!empty($images)): ?>
    <?php foreach ($images as $image): ?>
      <div class="col-6 col-lg-2 mb-4">
        <div class="admin-img-show position-relative">
          <a class="text-success position-absolute top-0 start-0 p-1" href="<?php echo "?image_id={$image["image_id"]}&status=1&page={$currentPage}&filters={$currentFilters}&username={$currentUsername}";?>"><svg class="bi"><use xlink:href="#check-circle-fill"/></svg></a>
          <a class="text-danger position-absolute top-0 end-0 p-1" href="<?php echo "?image_id={$image["image_id"]}&status=2&page={$currentPage}&filters={$currentFilters}&username={$currentUsername}";?>"><svg class="bi"><use xlink:href="#x-circle-fill"/></svg></a>
          <b>@<?php echo $image['username']; ?></b>
          <div class="list-modal admin-img-part"
              data-bs-toggle="modal"
              data-bs-target="#confirmation"
              data-username="@<?php echo $image['username']; ?>"
              data-id="<?php echo $image['image_id']; ?>"
              data-title="<?php echo $image['title']; ?>"
              data-thumbnail="<?php echo $image['thumbnailx1000']; ?>"
              data-onerror="<?php echo $image['thumbnailx500']; ?>"
              data-license="<?php echo $image['license']; ?>"
              data-size="<?php echo $image['size']; ?>"
              data-resolution="<?php echo $image['resolution']; ?>"
              data-tags="<?php echo $image['tags']; ?>"
          >
            <img src="<?php echo $image['thumbnailx500']; ?>" alt="<?php echo $image['title']; ?>">
          <?php if ($image['status'] == 0): ?>            }
            <div class="admin-btn-msg bg-warning text-dark">
              <svg class="bi"><use xlink:href="#pending"/></svg>Pending
            </div>
          <?php elseif ($image['status'] == 1): ?>
            <div class="admin-btn-msg bg-success text-white">
              <svg class="bi"><use xlink:href="#check-circle-fill"/></svg>Approve
            </div>
          <?php else: ?>
            <div class="admin-btn-msg bg-danger text-white">
              <svg class="bi"><use xlink:href="#x-circle-fill"/></svg>Reject
            </div>
          <?php endif; ?>
            <div class="admin-img-msg"><?php echo $image['title']; ?></div>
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
              <a class="page-link <?php echo ($currentPage == 1) ? 'disabled' : 'text-success'; ?>" href="<?php echo ($currentPage > 1) ? '?page=' . ($currentPage - 1) : '#'; ?><?php echo $currentFilters.$currentUsername; ?>" aria-label="Previous">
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
                <a class="page-link <?php echo ($i == $currentPage) ? 'bg-success border-success' : 'text-success'; ?>" href="?page=<?php echo $i; ?><?php echo $currentFilters.$currentUsername; ?>"><?php echo $i; ?></a>
            </li>
        <?php endfor; ?>

            <li class="page-item <?php echo ($currentPage == $totalPages) ? 'disabled' : ''; ?>">
              <a class="page-link <?php echo ($currentPage == $totalPages) ? 'disabled' : 'text-success'; ?>" href="<?php echo ($currentPage < $totalPages) ? '?page=' . ($currentPage + 1) : '#'; ?><?php echo $currentFilters.$currentUsername; ?>" aria-label="Next">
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
        <img class="img-fluid mb-3" id="thumbnail" src="" alt="Thumbnail">
        <p class="mb-2">License: <b id="license"></b></p>
        <p class="mb-2">Size: <b id="size"></b></p>
        <p class="mb-2">Resolution: <b id="resolution"></b></p>
        <p class="mb-2">Tags: <b id="tags"></b></p>
      </div>
      <div class="modal-footer">
        <a type="button" class="btn btn-success" id="idApprove" href="">Approve</a>
        <a type="button" class="btn btn-danger" id="idReject" href="">Reject</a>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
  function applyFilter() {
      var currentUsername = new URLSearchParams(window.location.search).get('username') || '';
      var selectedValue = document.getElementById("filterSelect").value;
      if (selectedValue) {
          window.location.href = window.location.origin + window.location.pathname + selectedValue;
      } else {
          window.location.href = window.location.origin + window.location.pathname + '?username=' + currentUsername;;
      }
  }

  // JavaScript to handle dynamic content loading into modal
  document.querySelectorAll('.list-modal').forEach(item => {
      item.addEventListener('click', event => {

          // Get the current page number from the URL
          const currentPage = new URLSearchParams(window.location.search).get('page') || 1;
          const currentFilters = new URLSearchParams(window.location.search).get('filters') || 'all';
          const currentUsername = new URLSearchParams(window.location.search).get('username') || '';

          const username = item.getAttribute('data-username');
          const idApprove = '?image_id=' + item.getAttribute('data-id') + '&status=1&page=' + currentPage + '&filters=' + currentFilters + '&username=' + currentUsername;
          const idReject = '?image_id=' + item.getAttribute('data-id') + '&status=2&page=' + currentPage + '&filters=' + currentFilters + '&username=' + currentUsername;
          const title = item.getAttribute('data-title');
          const thumbnail = item.getAttribute('data-thumbnail');
          const onerror = item.getAttribute('data-onerror');
          const license = item.getAttribute('data-license');
          const size = item.getAttribute('data-size');
          const resolution = item.getAttribute('data-resolution');
          const tags = item.getAttribute('data-tags');

          document.getElementById('username').innerText = username;
          document.getElementById('idApprove').setAttribute('href', idApprove);
          document.getElementById('idReject').setAttribute('href', idReject);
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