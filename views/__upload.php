<?php include 'base/head.php';?>
<?php include 'base/navbar__.php';?>

<div class="container my-5">
  <div class="row justify-content-center">

  	<div class="col-12 py-2 my-4">
  		<ul class="nav">
        <li class="nav-item">
          <a class="nav-link text-success fw-medium border-bottom border-success border-3" href="/upload.html">Upload</a>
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
          <a class="nav-link text-secondary fw-medium border-bottom border-secondary border-3" href="/admin.html">Admin</a>
        </li>
        <?php endif ?>
        <li class="d-flex col border-bottom border-secondary border-3"></li>
      </ul>
	  </div>

    <div class="col-11 col-lg-12">
      <h4 class="mb-4">Upload png files</h4>
      <p class="text-light-emphasis">ngepng encourages friends to share their work on our site. Images on ngepng must have a minimum resolution of 500x500. A higher resolution is always the better option. Please avoid upscaling too small images due to unacceptable blurring. Images with gray and white squares texture will be rejected<br><br>
      PNG format will work great. The images you upload should have a transparent background. ngepng allows you to upload an unlimited number of files. Let us start!</p>
    </div>

    <div class="col-11 col-lg-6">
      <?php echo $message ?? null ;?>
      <form class="mb-4" action="" method="post" enctype="multipart/form-data" id="upload">
        <div class="mb-3">
          <label for="title" class="form-label fw-medium">Title:</label>
          <input class="form-control" type="text" name="title" id="title" onblur="validateTitle(this)" <?php echo $required_field;?>>
           <div id="titleError" class="text-danger small mt-1"></div>
        </div>
        <div class="mb-3">
          <label for="license" class="form-label fw-medium">License:</label>
          <input class="form-control" type="text" name="license" id="license" placeholder="Ex: Personal use">
        </div>
        <div class="mb-3">
          <label for="image" class="form-label fw-medium">Upload image from your computer:</label>
          <input class="form-control" type="file" name="image" accept=".png" id="image" onchange="validateAndPreviewImage(this)" required>
          <div id="imagePreview" class="mt-2"></div> <!-- Container for image preview -->
          <div id="imageError" class="text-danger small mt-1"></div>
          <div id="imageValid" class="text-success small mt-1"></div>
        </div>
        <div class="mb-3">
          <label for="tags" class="form-label fw-medium">Keyword:</label>
          <input class="form-control" type="text" id="tags-input" placeholder="Enter keyword separated by commas">
          <div id="tags-container" class="tags-container"></div>
          <input type="hidden" id="tags-hidden" name="tags">
        </div>
        <button class="btn btn-success rounded-0 me-3" type="submit" name="submit">Submit</button>
      </form>
    </div>

    <div class="col-11 col-lg-6"></div>

  </div>
</div>
<script type="text/javascript">

  function validateAndPreviewImage(input) {
    // Validate image dimensions
    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function (e) {
        var img = new Image();
        img.src = e.target.result;
        img.onload = function () {
          var width = this.width;
          var height = this.height;
          if (width < 500 || height < 500) {
            var imageError = document.getElementById('imageError');
            imageError.innerHTML = 'Image dimensions must be at least 500x500 pixels.';
            document.getElementById('imagePreview').innerHTML = ''; // Clear preview
            document.getElementById('imageValid').innerHTML = ''; // Clear valid message
            input.value = ''; // Clear input
          } else {
            document.getElementById('imageError').innerHTML = '';
            previewImage(input);
            document.getElementById('imageValid').innerHTML = 'Image Dimensions: ' + width + 'x' + height + ' pixels';
          }
        };
      };
      reader.readAsDataURL(input.files[0]);
    }
  }

  function previewImage(input) {
    var preview = document.getElementById("imagePreview");
    var file = input.files[0];
    var reader = new FileReader();

    preview.innerHTML = ''; // Clear previous preview

    reader.onload = function(e) {
      var img = document.createElement('img');
      img.src = e.target.result;
      img.classList.add('img-thumbnail'); // Add Bootstrap class for styling
      preview.appendChild(img);
    }

    reader.readAsDataURL(file);
  }

    function validateTitle(input) {
        var title = input.value.trim();
        var words = title.split(/\s+/).filter(function(word) {
            return word.length > 0; // Filter out empty words
        });
        if (words.length < 3 || title.match(/\s\s/)) {
            var titleError = document.getElementById('titleError');
            titleError.innerHTML = 'Title must contain at least 3 words';
            // Remove double spaces
            input.value = input.value.replace(/\s\s+/g, ' ');
        } else {
            document.getElementById('titleError').innerHTML = '';
        }
    }

  document.getElementById("upload").onkeypress = function(e) {
    var key = e.charCode || e.keyCode || 0;     
    if (key == 13) {
      e.preventDefault();
    }
  }

  document.addEventListener("DOMContentLoaded", function() {
    const tagsInput = document.getElementById("tags-input");
    const tagsContainer = document.getElementById("tags-container");
    const tagsHidden = document.getElementById("tags-hidden");
    const titleInput = document.getElementById("title");
    const licenseInput = document.getElementById("license");

    // Trim whitespace from the beginning of the title input value
    titleInput.addEventListener("keyup", function(event) {
        this.value = this.value.trimStart();
    });

    // Trim whitespace from the beginning of the title input value
    licenseInput.addEventListener("keyup", function(event) {
        this.value = this.value.trimStart();
    });

    // Function to update the hidden input field with tag values
    function updateTagsValue() {
        const tags = [...tagsContainer.querySelectorAll(".tag")].map(tag => tag.textContent);
        tagsHidden.value = tags.join(",");
    }

    tagsInput.addEventListener("keyup", function(event) {
        if (event.key === "Enter" || event.key === "," || event.key === ";") {
            const tagText = tagsInput.value.trim().replace(/,/g, ""); // Remove commas
            if (tagText) {
                createTag(tagText);
            }
        }
    });

    // Function to create a tag element
    function createTag(tagText) {
        const tag = document.createElement("div");
        tag.textContent = tagText;
        tag.classList.add("tag");
        tag.addEventListener("click", function() {
            tag.remove();
            updateTagsValue();
        });
        tagsContainer.appendChild(tag);
        tagsInput.value = "";
        updateTagsValue();
    }

    // Handle paste event
    tagsInput.addEventListener("paste", function(event) {
        const pasteData = event.clipboardData.getData("text");
        const tagsArray = pasteData.split(",").map(tag => tag.trim());
        tagsArray.forEach(tagText => {
            if (tagText) {
                createTag(tagText);
            }
        });
        event.preventDefault();
    });

});

</script>

<script src="/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>