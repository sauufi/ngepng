<?php include 'base/head.php';?>
<?php include 'base/navbar_.php';?>

<div class="container my-5">
  <div class="row justify-content-center">

  	<div class="col-11 col-lg-12 py-2 my-4 border-bottom border-success border-3">
  		<h4>Sign in</h4>
	  </div>
    <div class="col-11 col-lg-6">
      <form class="mb-4" action="" method="POST">
        <div class="mb-3">
          <label for="InputEmail" class="form-label fw-medium">Username or Email:</label>
          <input type="text" name="username" class="form-control" id="InputEmail" value="<?php echo $username ?? null ;?>">
          <div class="text-danger small"><?php echo $e_username ?? null;?></div>
        </div>
        <div class="mb-3">
          <label for="InputPassword" class="form-label fw-medium">Password:</label>
          <input type="password" name="password" class="form-control" id="InputPassword">
          <div class="text-danger small"><?php echo $e_password ?? null;?></div>
        </div>
        <div class="mb-3 form-check">
          <input type="checkbox" class="form-check-input" id="Check">
          <label class="form-check-label" for="Check">Remember me</label>
        </div>
        <button type="submit" name="submit" class="btn btn-success rounded-0 me-3">SIGN IN</button>
        <a class="link-success link-underline-opacity-0 link-underline-opacity-100-hover" href="/register.html">Not a member ? Sign up</a>
      </form>

      <a class="link-success link-underline-opacity-0 link-underline-opacity-100-hover" onclick="myFunction()" style="cursor: pointer;">Forgot your password?</a>
      <form class="mt-3" id="forgot" style="display: none;">
        <div class="mb-3">
          <label for="InputEmail" class="form-label fw-medium">Email:</label>
          <input type="email" class="form-control" id="InputEmail" aria-describedby="emailHelp">
        </div>
        <button type="submit" class="btn btn-success rounded-0 me-3">SUBMIT</button>
      </form>
    </div>

    <div class="col-11 col-lg-6"></div>

  </div>
</div>

<script>
function myFunction() {
  var x = document.getElementById("forgot");
  if (x.style.display === "block") {
    x.style.display = "none";
  } else {
    x.style.display = "block";
  }
}
</script>

<script src="/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>