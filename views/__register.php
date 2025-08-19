<?php include 'base/head.php';?>
<?php include 'base/navbar_.php';?>

<div class="container my-5">
  <div class="row justify-content-center">

  	<div class="col-11 col-lg-12 py-2 my-4 border-bottom border-success border-3">
  		<h4>Sign up to start uploading your png files</h4>
	  </div>
    <div class="col-11 col-lg-6">
      <?php echo $message ?? null ;?>
      <form class="mb-4" action="" method="POST">
        <div class="mb-3">
          <label for="InputName" class="form-label fw-medium">First name:</label>
          <input type="text" name="firstname" class="form-control" id="InputName" value="<?php echo $firstname ?? null ;?>">
          <div class="text-danger small"><?php echo $e_firstname ?? null;?></div>
        </div>
        <div class="mb-3">
          <label for="InputName" class="form-label fw-medium">Last name:</label>
          <input type="text" name="lastname" class="form-control" id="InputName" value="<?php echo $lastname ?? null ;?>">
          <div class="text-danger small"><?php echo $e_lastname ?? null;?></div>
        </div>
        <div class="mb-3">
          <label for="InputUsername" class="form-label fw-medium">Username:</label>
          <input type="text" name="username" class="form-control" id="InputUsername" value="<?php echo $username ?? null ;?>" placeholder="4-10 characters in &quot;a-z A-Z 0-9&quot;.">
          <div class="text-danger small"><?php echo $e_username ?? null;?></div>
        </div>
        <div class="mb-3">
          <label for="InputEmail" class="form-label fw-medium">Email:</label>
          <input type="email" name="email" class="form-control" id="InputEmail" value="<?php echo $email ?? null ;?>">
          <div class="text-danger small"><?php echo $e_email ?? null;?></div>
        </div>
        <div class="mb-3">
          <label for="InputPassword" class="form-label fw-medium">Password:</label>
          <input type="password" name="password" class="form-control" id="InputPassword" value="<?php echo $password ?? null;?>">
          <div class="text-danger small"><?php echo $e_password ?? null;?></div>
        </div>
        <div class="mb-3">
          <label for="InputPassword" class="form-label fw-medium">Repeat:</label>
          <input type="password" name="repeat" class="form-control" id="InputPassword" value="<?php echo $repeat ?? null;?>">
          <div class="text-danger small"><?php echo $e_repeat ?? null;?></div>
        </div>
        <button type="submit" name="submit" class="btn btn-success rounded-0 me-3">SIGN UP</button>
        <a class="link-success link-underline-opacity-0 link-underline-opacity-100-hover" href="/login.html">Already registered? Sign in</a>
      </form>
      By signing up you automatically agree to our <a class="link-success link-underline-opacity-0 link-underline-opacity-100-hover" href="/terms.html">terms of use</a>
    </div>

    <div class="col-11 col-lg-6"></div>

  </div>
</div>

<script src="/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>