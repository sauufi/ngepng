<?php
$site_title       = "{$image['title']} - {$image['resolution']} - NgePNG";
$site_description = "{$image['title']} is a Free PNG Transparent images, download with resolution {$image['resolution']} of {$image['title']} now.";
$site_keywords    = "{$image['title']}, {$image['keywords']}";

$og_title       = "{$image['title']} - Unlimited Download. $_SERVER[HTTP_HOST].";
$og_description = "{$image['title']} is a Free PNG Transparent images, download with resolution {$image['resolution']} of {$image['title']} now.";
$og_url         = "{$site_url}$_SERVER[REQUEST_URI]";
$og_image       = "{$site_url}{$image['thumbnailx1000']}";

include 'base/head.php';
include 'base/navbar.php';
?>

<div class="container pt-5 my-5">
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item small"><a href="/" class="link-success link-underline-opacity-0 link-underline-opacity-100-hover">Home</a></li>
        <li class="breadcrumb-item small active" aria-current="page"><?php echo $image['title'];?></li>
      </ol>
    </nav>
</div>

<div class="container my-1">
  <div class="row justify-content-center">

    <div class="col-11 text-center my-4">
        <h2><?php echo $image['title'];?></h2>
    </div>
    <div class="col-11 col-lg-7 my-2">
        <img class="img-fluid w-100" src="<?php echo $image['thumbnailx1000']; ?>" onerror="this.src='<?php echo $image['thumbnailx500']; ?>'">
    </div>
    <div class="col-11 col-lg-4 my-2">
        <a href="/download/<?php echo $image['slug'];?>" class="d-block btn btn-success mb-4 py-2">
          <svg class="bi"><use xlink:href="#download"/></svg> Download PNG
        </a>
        <table class="table">
          <tbody>
            <tr>
              <th scope="row" class="table-active">Contributor:</th>
              <td>
                <a class="link-success link-underline-opacity-0 link-underline-opacity-100-hover" href="/users/<?php echo $image['username'];?>">
                  <?php echo $image['username'];?>
                </a>
                <a href="#" data-bs-toggle="modal" data-bs-target="#msgModal">
                  <span class="badge bg-success rounded-0 fw-normal">Send a message</span>
                </a>
              </td>
            </tr>
            <tr>
              <th scope="row" class="table-active">Resolution:</th>
              <td><?php echo $image['resolution'];?></td>
            </tr>
            <tr>
              <th scope="row" class="table-active">Size:</th>
              <td><?php echo $image['size'];?></td>
            </tr>
            <!-- <tr>
              <td colspan="2">
                <a href="/dmca.html?url=<?php echo $actual_link;?>" class="link-success link-underline-opacity-0 link-underline-opacity-100-hover">Report It</a> | 
                <a href="/contact.html?url=<?php echo $actual_link;?>" class="link-success link-underline-opacity-0 link-underline-opacity-100-hover">Download Problems</a>
             </td> -->
            </tr>
          </tbody>
        </table>
        <div id="resultsContainer">
    <?php $count = 0; ?>
    <?php foreach ($image['tags'] as $tag):?>
        <a class="btn btn-sm btn-outline-secondary border-light-subtle rounded-0 px-2 py-1 m-1 mb-2<?php if ($count >= 3) echo ' d-none'; ?>" href="/free/<?php echo $tag['slug']; ?>">
          <?php echo $tag['tag']; ?>
        </a>
    <?php $count++; ?>
    <?php endforeach; ?>

    <?php if ($count > 3): ?>
        <a id="showMore" class="btn btn-sm btn-outline-secondary border-light-subtle rounded-0 px-2 py-1 m-1 mb-2 fw-bold">+<?php echo $count-3; ?></a>
        <a id="showLess" class="btn btn-sm btn-outline-secondary border-light-subtle rounded-0 px-2 py-1 m-1 mb-2 fw-bold d-none">Show Less</a>
    <?php endif; ?>
        </div>

    </div>
  </div>
</div>

<script>
  var showMoreLink = document.getElementById('showMore');
  var showLessLink = document.getElementById('showLess');
  
  showMoreLink.addEventListener('click', function() {
    var hiddenResults = document.querySelectorAll('#resultsContainer > .d-none');
    hiddenResults.forEach(function(result) {
      result.classList.remove('d-none');
    });
    showMoreLink.classList.add('d-none');
    showLessLink.classList.remove('d-none');
  });
  
  showLessLink.addEventListener('click', function() {
    var allResults = document.querySelectorAll('#resultsContainer > a');
    allResults.forEach(function(result, index) {
      if (index >= 3) {
        result.classList.add('d-none');
      }
    });
    showMoreLink.classList.remove('d-none');
    showLessLink.classList.add('d-none');
  });
</script>

<section class="bg-light my-5 py-3">
<div class="container">
  <div class="row">
    <div class="col-12 text-center my-3">
        <h2>Similar PNG Images</h2>
    </div>

<?php if (!empty($similarImages)): ?>
  <?php foreach ($similarImages as $similarImages):?>
    <div class="col-6 col-lg-3 my-3">
        <div class="list-card p-2">
            <a class="list-one-link" href="/png/<?php echo $similarImages['slug'];?>">
                <img class="list-one-img" src="<?php echo $similarImages['thumbnailx500']; ?>">
            </a>
            <div class="list-four-title"><?php echo $similarImages['title'];?></div>
            <div class="list-four-by d-inline me-2"><svg class="bi"><use xlink:href="#images"/></svg><?php echo $similarImages['resolution'];?></div>
            <div class="list-four-by d-inline"><svg class="bi"><use xlink:href="#stack"/></svg><?php echo $similarImages['size'];?></div>
        </div>
    </div>
  <?php endforeach; ?>
<?php else: ?>
    <div class="col-11 col-lg-12">
      <h4 class="text-center">No similar images found.</h4>
    </div>
<?php endif; ?>


    </div>
  </div>
</div>
</section>

<section class="my-5 py-3">
  <div class="container">
    <div class="row">
      <div class="col-11 col-lg-12 text-secondary small">
        <p class="fs-5">Personal Use License</p>
        <p>Personal use is any use that meets none of the criteria for commercial use. Personal, or non-commercial, use is a use for solely personal purposes.</p>
        <ul>
          <li>The use must not involve an exchange of money.</li>
          <li>The use must not promote a business entity (this includes non-profit organizations).</li>
          <li>The use must not directly or indirectly result in financial gain.</li>
        </ul>
        <p class="fs-5">What is not allowed by the personal license?</p>
        <ul>
          <li>Commercial Use</li>
          <li>Create digital or print publications for commercial use, such as, but not limited to, cards, invitations, photo albums, scrapbooks, ebooks, and e-publications.</li>
          <li>Create physical end products for commercial use, for resale or wholesale, such as, but not limited to: clothing, cards, invitations, stickers, etc.</li>
          <li>Create product packaging for commercial use, such as, but not limited to, labels, stickers, containers, etc., for any number of separate end products.</li>
          <li>Create digital products for commercial use, such as, but not limited to, static designs, static website elements, etc.</li>
          <li>Use in physical (printed, paid, or unpaid) advertising, such as billboards, signage, printed advertisements, etc.</li>
          <li>Use in-demand applications, like print-on-demand and create-on-demand services, even for non-commercial use.</li>
          <li>Use in software development, such as website software development, mobile app development, desktop application development, or video game development.</li>
          <li>Create digital products for commercial use.</li>
          <li>Part of a trademark, service mark, design mark, trade name, business name, logo, or similar use.</li>
          <li>Claim the licensed asset itself as its own copyrighted work.</li>
          <li>A trademark is an end product.</li>
          <li>Copyright is a licensed asset.</li>
        </ul>
    </div>
  </div>
</section>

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
            <input type="text" class="form-control" id="recipient-name" value="@<?php echo $image['username'];?>">
          </div>
          <div class="mb-2">
            <label for="recipient-name" class="col-form-label">Image:</label>
            <input type="text" class="form-control" id="recipient-name" value="<?php echo $site_url.'/'.$image['slug'];?>">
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