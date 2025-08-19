<?php include 'base/head.php';?>
<?php include 'base/navbar__.php';?>

<div class="container my-5">
  <div class="row justify-content-center">

    <div class="col-12 py-2 my-4">
        <ul class="nav">
        <li class="nav-item">
          <a class="nav-link text-secondary fw-medium border-bottom border-secondary border-3" href="/upload.html">Upload</a>
        </li>
        <?php if ($_SESSION['user']['user_id'] == 1): ?>
        <li class="nav-item">
          <a class="nav-link text-success fw-medium border-bottom border-success border-3" href="/multi-upload.html">Multi upload</a>
        </li>
        <?php endif ?>
        <li class="nav-item">
          <a class="nav-link text-secondary fw-medium border-bottom border-secondary border-3" href="/myimages.html">My images</a>
        </li>
        <?php if ($_SESSION['user']['user_id'] == 1): ?>
        <li class="nav-item">
          <a class="nav-link text-secondary fw-medium border-bottom border-secondary border-3" href="/admin.html">Admin</a>
        </li>
        <?php endif ?>
        <li class="d-flex col border-bottom border-secondary border-3"></li>
      </ul>
    </div>

    <div class="col-11 col-lg-12">
      <h4 class="mb-4">Multi Upload png files</h4>
      <p class="text-light-emphasis">ngepng encourages friends to share their work on our site. Images on ngepng must have a minimum resolution of 500x500. A higher resolution is always the better option. Please avoid upscaling too small images due to unacceptable blurring. Images with gray and white squares texture will be rejected<br><br>
      PNG format will work great. The images you upload should have a transparent background. ngepng allows you to upload an unlimited number of files. Let us start!</p>
    </div>

    <div class="col-11 col-lg-12">
        <form action="" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <input class="form-control" type="file" name="files[]" id="fileInput" multiple accept="image/*" onchange="previewImages()">
            </div>
            <div id="imagePreview" class="row"></div> <!-- Container for image previews -->
            <button class="btn btn-success rounded-0 me-3" type="submit" name="submit">Submit</button>
        </form>
    </div>


  </div>
</div>

<script>
function previewImages() {
    var preview = document.getElementById("imagePreview");
    var files = document.getElementById('fileInput').files;

    preview.innerHTML = ''; // Clear previous previews

    for (var i = 0; i < files.length; i++) {
        var file = files[i];
        var reader = new FileReader();

        reader.onload = function(e) {
            var img = document.createElement('img');
            img.src = e.target.result;
            img.classList.add('col-2', 'img-thumbnail', 'm-1'); // Add Bootstrap classes for styling
            preview.appendChild(img);
        }

        reader.readAsDataURL(file);
    }
}
</script>

<script src="/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>