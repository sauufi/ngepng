<?php
$site_title       = "{$keyword} - NgePNG";
$site_description = "Free download {$keyword}.";
$site_keywords    = "{$keyword}";

include 'base/head.php';
include 'base/navbar.php';
?>

<div class="container pt-5 my-5">
  <div class="row px-2">
  	<div class="col-12 mb-3">
      <span class="fs-3"><?php echo $keyword;?> Transparent Images</span>
      <span class="fs-6 text-secondary">(<?php echo $image_total;?>)</span>
  	</div>
  <?php if (!empty($images["images"])): ?>
  	<?php foreach ($images["images"] as $image): ?>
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
    <?php else: ?>
    <div class="col-11 col-lg-12">
      <p>0 transparent png illustrations matching "<?php echo $keyword;?>".</p>
    </div>
  <?php endif; ?>
  </div>
</div>

<div class="container my-5">
  <div class="row px-32">
  	<div class="col-12">
  		<h2>Trending Keywords</h2>
	</div>
	
	<div class="col-10 col-lg-12 my-1">
    <?php foreach ($ImageTagsList as $tag): ?>
      	<a class="btn btn-sm btn-outline-secondary border-light-subtle px-2 py-1 m-1 mb-2" href="/free/<?php echo $tag["slug"];?>"><?php echo $tag["tag"];?></a>
    <?php endforeach ?>
  	</div>
    </div>
  </div>
</div>

<?php include 'base/footer.php';?>