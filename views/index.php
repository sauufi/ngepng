<?php
$site_title       = "NgePNG - Free Millions of PNG Images With Transparent Background";
$site_description = "Discover a vast collection of millions of PNG images with transparent backgrounds on NgePNG. Explore free graphics, icons, illustrations, and more for your creative projects.";
$site_keywords    = "PNG images, transparent background, free graphics, illustrations, icons, clipart, download, design resources, NgePNG";

include 'base/head.php';
include 'base/hero.php';

?>

<div class="container text-center my-5">
  <div class="row px-2">
  	<div class="col-12">
  		<h2>Popular Transparent PNG Art</h2>
  	</div>
  	<?php foreach ($trendingImagesList  as $image): ?>
    <div class="col-6 col-lg-3 my-3">
    	<div class="list-card">
          <a class="list-one-link" href="/png/<?php echo $image['slug'];?>">
            <img class="list-one-img" src="<?php echo $image['thumbnailx500']; ?>">
          </a>
          <div class="list-one-name"><?php echo $image['title'];?></div>
      	</div>
    </div>
    <?php endforeach ?>
  </div>
</div>

<div class="container text-center my-5">
  <div class="row px-2">
  	<div class="col-12">
  		<h2>Latest Update Images</h2>
  	</div>
  	<?php foreach ($latestImages as $image): ?>
    <div class="col-6 col-lg-3 my-3">
    	<div class="list-card">
	      	<a class="list-one-link" href="/png/<?php echo $image['slug'];?>">
	      		<img class="list-one-img" src="<?php echo $image['thumbnailx500']; ?>">
	      	</a>
	      	<div class="list-one-name"><?php echo $image['title'];?></div>
      	</div>
    </div>
    <?php endforeach ?>
  </div>
</div>

<section class="bg-light py-4">
  <div class="container my-5">
    <div class="row px-32">
    	<div class="col-12 mb-3 text-center">
    		<h2>Trending Keywords</h2>
  	  </div>

    <?php foreach ($ImageTagsList as $tag): ?>
      <div class="col-6 col-lg-3 mb-2">
        <a class="link-secondary" href="/free/<?php echo $tag['slug'];?>">
          <?php echo $tag['tag'];?>
        </a>
      </div>
    <?php endforeach ?>
      
    </div>
  </div>
</section>
<?php include 'base/footer.php';?>