<?php include 'base/head.php';?>
<?php include 'base/hero.php';?>
<?php
$url = $_GET['url'] ?? null;
if(isset($url)){
  $url = " value=\"{$url}\"";
}
?>
<div class="container my-5">
  <div class="row justify-content-center">
  	<div class="col-12 text-center my-4">
  		<h2>Contact Us</h2>
	</div>
	<div class="col-11 col-lg-6 my-1">
      <form>
          <div class="mb-3">
            <label for="name" class="form-label">Your name:</label>
            <input type="name" class="form-control" id="name">
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Your email:</label>
            <input type="email" class="form-control" id="email">
          </div>
          <div class="mb-3">
            <label for="report" class="form-label">Reported URL on ngepng.com:</label>
            <input type="url" class="form-control" id="report"<?php echo $url;?>>
          </div>
          <div class="mb-3">
            <label for="subject" class="form-label">Subject:</label>
            <select class="form-select" aria-label="Default select example">
              <option selected>Downloading issue</option>
              <option value="1">Image lisence issue</option>
              <option value="2">Submitting images issue</option>
              <option value="3">Others</option>
            </select>
          </div>
          <div class="mb-3">
            <label for="describe" class="form-label">Details:</label>
            <textarea class="form-control" id="describe" rows="3"></textarea>
          </div>
          <button type="submit" class="btn btn-primary">Submit</button>
        </form>
  </div>
    </div>
  </div>
</div>

<?php include 'base/footer.php';?>