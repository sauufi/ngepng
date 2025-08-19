<?php
$site_title = "@{$userDetails['username']} images - NgePNG";
$currentURL = "https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

include 'base/head.php';
include 'base/navbar.php';
?>


<div class="container pt-5 my-5">
  <div class="row">
    <div class="col-3 col-lg-1 px-3">
      <img class="list-user-img" src="/assets/avatar/<?php echo $userDetails['username'][0];?>.png">
    </div>

    <div class="col">
        <h3><?php echo ucfirst($userDetails['firstname'].' '.$userDetails['lastname']);?> (<?php echo $userDetails['username'];?>)</h3>
        <span><?php echo $totalImages;?> images</span><br>
        <a href="#" data-bs-toggle="modal" data-bs-target="#msgModal"><span class="badge bg-success rounded-0 fw-normal">Send a message</span></a>
    </div>

    <div class="col-12 mb-5"></div>

  <?php if (!empty($images)): ?>
    <?php foreach ($images as $image):?>
    <div class="col-6 col-lg-3 my-3">
        <div class="list-card p-2">
            <a class="list-one-link" href="/png/<?php echo $image['slug'];?>">
                <img class="list-one-img" src="<?php echo $image['thumbnailx500']; ?>">
            </a>
            <div class="list-four-title"><?php echo $image['title'];?></div>
            <div class="list-four-by d-inline me-2"><svg class="bi"><use xlink:href="#images"/></svg><?php echo $image['resolution'];?></div>
            <div class="list-four-by d-inline"><svg class="bi"><use xlink:href="#stack"/></svg><?php echo $image['size'];?></div>
        </div>
    </div>
    <?php endforeach; ?>
  <?php else: ?>
    <div class="col-11 col-lg-12">
      <h4 class="text-center">No images found for the user.</h4>
    </div>
  <?php endif; ?>

    <!-- Pagination links -->
    <nav aria-label="Page navigation">
        <ul class="pagination pagination-sm justify-content-center mt-5">
            <li class="page-item <?php echo ($currentPage == 1) ? 'disabled' : ''; ?>">
              <a class="page-link <?php echo ($currentPage == 1) ? 'disabled' : 'text-success'; ?>" href="/users/<?php echo $userDetails['username'];?><?php echo ($currentPage > 1) ? '?page=' . ($currentPage - 1) : '#'; ?>" aria-label="Previous">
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
                <a class="page-link <?php echo ($i == $currentPage) ? 'bg-success border-success' : 'text-success'; ?>" href="/users/<?php echo $userDetails['username'];?>?page=<?php echo $i; ?>">
                  <?php echo $i; ?>
                </a>
            </li>
        <?php endfor; ?>

            <li class="page-item <?php echo ($currentPage == $totalPages) ? 'disabled' : ''; ?>">
              <a class="page-link <?php echo ($currentPage == $totalPages) ? 'disabled' : 'text-success'; ?>" href="/users/<?php echo $userDetails['username'];?><?php echo ($currentPage < $totalPages) ? '?page=' . ($currentPage + 1) : '#'; ?>" aria-label="Next">
                  <span aria-hidden="true">&raquo;</span>
                  <span class="sr-only">Next</span>
              </a>
            </li>
        </ul>
    </nav>

  </div>
</div>

<div class="modal fade" id="msgModal" tabindex="-1" aria-labelledby="msgModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="msgModalLabel">Send a message</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form>
          <div class="mb-2">
            <label for="recipient-name" class="col-form-label">Contributor:</label>
            <input type="disable" class="form-control" id="recipient-name" value="@<?php echo $userDetails['username'];?>">
          </div>
          <div class="mb-2">
            <label for="recipient-name" class="col-form-label">Image:</label>
            <input type="disable" class="form-control" id="recipient-name" value="<?php echo $currentURL;?>">
          </div>
          <div class="mb-2">
            <label for="recipient-name" class="col-form-label">Your Email:</label>
            <input type="text" class="form-control" id="recipient-name">
          </div>
          <div class="mb-2">
            <label for="recipient-name" class="col-form-label">Your Name:</label>
            <input type="text" class="form-control" id="recipient-name">
          </div>
          <div class="mb-2">
            <label for="message-text" class="col-form-label">Message:</label>
            <textarea class="form-control" id="message-text"></textarea>
          </div>
        </form>
        <div class="d-grid mt-3">
          <button class="btn btn-success btn-sm" type="button">Send</button>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'base/footer.php';?>