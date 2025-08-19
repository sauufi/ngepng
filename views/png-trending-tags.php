<?php
$site_title       = "Trending Search - {$images[0]['tag']}, {$images[1]['tag']}, {$images[2]['tag']}, {$images[3]['tag']}, {$images[4]['tag']}, {$images[5]['tag']} - NgePNG";
$site_description = "Free download Trending Search images {$images[0]['tag']}, {$images[1]['tag']}, {$images[2]['tag']}, {$images[3]['tag']}, {$images[4]['tag']}, {$images[5]['tag']}";
$site_keywords    = "{$images[0]['tag']}, {$images[1]['tag']}, {$images[2]['tag']}, {$images[3]['tag']}, {$images[4]['tag']}, {$images[5]['tag']}";


include 'base/head.php';
include 'base/navbar.php';
?>
<section class="bg-light-subtle">
  <div class="container pt-5 my-5">
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item small"><a href="/" class="link-success link-underline-opacity-0 link-underline-opacity-100-hover">Home</a></li>
        <li class="breadcrumb-item small active" aria-current="page">Trending on ngepng</li>
      </ol>
    </nav>
  </div>

  <div class="container my-5">
    <div class="row px-2">
      <div class="col-12 mb-3 text-center">
        <h2>Trending Search</h2>
      </div>

    <?php foreach ($images as $images): ?>
      <div class="col-6 col-lg-3 mb-2">
        <a class="link-secondary" href="/free/<?php echo $images['slug'];?>">
          <?php echo $images['tag'];?>
        </a>
      </div>
    <?php endforeach ?>
    
    </div>
  </div>

  <!-- Pagination links -->
    <nav aria-label="Page navigation">
        <ul class="pagination pagination justify-content-center mt-5">
            <li class="page-item <?php echo ($currentPage == 1) ? 'disabled' : ''; ?>">
              <a class="page-link <?php echo ($currentPage == 1) ? 'disabled' : 'text-success'; ?>" href="/trending-tags.html<?php echo ($currentPage > 1) ? '?page=' . ($currentPage - 1) : '#'; ?>" aria-label="Previous">
                  <span aria-hidden="true">&laquo;</span>
              </a>
            </li>
        <?php
        // Calculate the start and end page numbers to display
        $startPage = max(1, $currentPage - 4); // Display 2 pages before the current page
        $endPage = min($totalPages, $currentPage + 4); // Display 2 pages after the current page

        for ($i = $startPage; $i <= $endPage; $i++):
        ?>
            <li class="page-item <?php echo ($i == $currentPage) ? 'active' : ''; ?>">
                <a class="page-link <?php echo ($i == $currentPage) ? 'bg-success border-success' : 'text-success'; ?>" href="/trending-tags.html?page=<?php echo $i; ?>">
                  <?php echo $i; ?>
                </a>
            </li>
        <?php endfor; ?>

            <li class="page-item <?php echo ($currentPage == $totalPages) ? 'disabled' : ''; ?>">
              <a class="page-link <?php echo ($currentPage == $totalPages) ? 'disabled' : 'text-success'; ?>" href="/trending-tags.html<?php echo ($currentPage < $totalPages) ? '?page=' . ($currentPage + 1) : '#'; ?>" aria-label="Next">
                  <span aria-hidden="true">&raquo;</span>
              </a>
            </li>
        </ul>
    </nav>

</section>

<?php include 'base/footer.php';?>