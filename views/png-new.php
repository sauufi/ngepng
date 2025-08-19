<?php
$site_title       = "New PNG Images - {$images[0]['title']} - NgePNG";
$site_description = "New PNG Images Free download - {$images[0]['title']}, {$images[1]['title']}, {$images[2]['title']}";
$site_keywords    = "png images, new png download";

include 'base/head.php';
include 'base/navbar.php';
?>
<section class="bg-light-subtle">
  <div class="container pt-5 my-5">
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item small"><a href="/" class="link-success link-underline-opacity-0 link-underline-opacity-100-hover">Home</a></li>
        <li class="breadcrumb-item small active" aria-current="page">New PNG Images</li>
      </ol>
    </nav>
  </div>

  <div class="container my-5">
    <div class="row px-2">
      <div class="col-12">
        <h2>New PNG Images</h2>
      </div>
    <?php foreach ($images as $image): ?>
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
    <?php endforeach ?>
    </div>
  </div>

  <!-- Pagination links -->
    <nav aria-label="Page navigation">
        <ul class="pagination pagination-sm justify-content-center mt-5">
            <li class="page-item <?php echo ($currentPage == 1) ? 'disabled' : ''; ?>">
              <a class="page-link <?php echo ($currentPage == 1) ? 'disabled' : 'text-success'; ?>" href="/new.html<?php echo ($currentPage > 1) ? '?page=' . ($currentPage - 1) : '#'; ?>" aria-label="Previous">
                  <span aria-hidden="true">&laquo;</span>
                  <span class="sr-only">Previous</span>
              </a>
            </li>

        <?php
        // Calculate the start and end page numbers to display
        $startPage = max(1, $currentPage - 4); // Display 2 pages before the current page
        $endPage = min($totalPages, $currentPage + 4); // Display 2 pages after the current page

        for ($i = $startPage; $i <= $endPage; $i++):
        ?>
            <li class="page-item <?php echo ($i == $currentPage) ? 'active' : ''; ?>">
                <a class="page-link <?php echo ($i == $currentPage) ? 'bg-success border-success' : 'text-success'; ?>" href="/new.html?page=<?php echo $i; ?>">
                  <?php echo $i; ?>
                </a>
            </li>
        <?php endfor; ?>

            <li class="page-item <?php echo ($currentPage == $totalPages) ? 'disabled' : ''; ?>">
              <a class="page-link <?php echo ($currentPage == $totalPages) ? 'disabled' : 'text-success'; ?>" href="/new.html<?php echo ($currentPage < $totalPages) ? '?page=' . ($currentPage + 1) : '#'; ?>" aria-label="Next">
                  <span aria-hidden="true">&raquo;</span>
                  <span class="sr-only">Next</span>
              </a>
            </li>
        </ul>
    </nav>

</section>

<?php include 'base/footer.php';?>