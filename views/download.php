<?php
$site_title       = "Free download {$image['title']} - {$image['resolution']} - NgePNG";
$site_description = "Free download {$image['title']} with resolution {$image['resolution']} and size {$image['size']}.";
$site_keywords    = "{$image['title']}, {$image['keywords']}";

$og_title       = "Free download {$image['title']} - Unlimited Download. $_SERVER[HTTP_HOST].";
$og_description = "Free download {$image['title']} with resolution {$image['resolution']} and size {$image['size']}.";
$og_url         = "{$site_url}$_SERVER[REQUEST_URI]";
$og_image       = "{$site_url}{$image['thumbnail']}";

include 'base/head.php';
include 'base/navbar.php';
?>

<div class="container pt-5 my-5">
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item small">
          <a href="/" class="link-success link-underline-opacity-0 link-underline-opacity-100-hover">Home</a>
        </li>
        <li class="breadcrumb-item small">
          <a href="/png/<?php echo $image['slug'];?>" class="link-success link-underline-opacity-0 link-underline-opacity-100-hover">
            <?php echo $image['title'];?>
          </a>
        </li>
        <li class="breadcrumb-item small active" aria-current="page">Download</li>
      </ol>
    </nav>
</div>

<div class="container my-1">
  <div class="row justify-content-center">

    <div class="col-11 text-center my-4">
        <h2><?php echo $image['title'];?></h2>
        <!-- <a href="/dmca.html?url=<?php echo $actual_link;?>" class="link-success link-underline-opacity-0 link-underline-opacity-100-hover">Report It</a> | 
        <a href="/contact.html?url=<?php echo $actual_link;?>" class="link-success link-underline-opacity-0 link-underline-opacity-100-hover">Download Problems</a> -->
    </div>

    <div class="col-11 col-lg-4 my-2">
        <img class="img-fluid w-100" src="<?php echo $image['thumbnailx1000']; ?>" onerror="this.src='<?php echo $image['thumbnailx500']; ?>'">
    </div>

    <div class="col-12"></div>

    <div class="col-11 col-lg-4 my-2">
        <p class="text-center fs-3" id="countdownTimer"></p>
        <a href="<?php echo $image['image_download']; ?>" download="ngepng-<?php echo $image['slug'];?>.png" id="downloadButton" class="d-none btn btn-success mb-4 fw-medium py-2"><svg class="bi"><use xlink:href="#download"/></svg> Download Now</a>
        <script type="text/javascript">
          function updateCountdownTimer(timeLeft) {
              var countdownTimer = document.getElementById('countdownTimer');
              countdownTimer.textContent = 'Please wait for ' + timeLeft + ' seconds';
          }
          function showDownloadButton() {
              var downloadButton = document.getElementById('downloadButton');
              var countdownTimer = document.getElementById('countdownTimer');
              downloadButton.classList.remove('d-none'); // Remove 'd-none' class
              downloadButton.classList.add('d-block'); // Add 'd-block' class
              countdownTimer.classList.add('d-none'); // Add 'd-block' class
          }

          // Countdown timer
          var timeLeft = 5; // 5 seconds
          updateCountdownTimer(timeLeft);

          var countdownInterval = setInterval(function() {
              timeLeft--;
              updateCountdownTimer(timeLeft);

              if (timeLeft <= 0) {
                  clearInterval(countdownInterval);
                  showDownloadButton();
              }
          }, 1000); // Update every 1 second (1000 milliseconds)

        </script>
        
        <ul>
            <li>Contributor: <?php echo $image['username'];?></li>
            <li>Resolution: <?php echo $image['resolution'];?></li>
            <li>Size: <?php echo $image['size'];?></li>
            <li>File Type: .PNG</li>
            <li>License: <?php echo $image['license'];?></li>
        </ul>
    </div>
  </div>
</div>

<section class="bg-light my-5 py-3">
<div class="container">
  <div class="row">
    <div class="col-12 text-center my-3">
        <h2>Similar PNG Images</h2>
    </div>

<?php if (!empty($similarImages)): ?>
  <?php foreach ($similarImages as $similarImages):?>
    <div class="col-6 col-lg-3 my-3">
        <div class="list-card">
            <a class="list-one-link" href="/png/<?php echo $similarImages['slug'];?>">
                <img class="list-one-img" src="<?php echo $similarImages['thumbnailx500'];?>">
            </a>
            <div class="list-one-name"><?php echo $similarImages['title'];?></div>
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