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
  		<h2>DMCA Policy</h2>
	</div>
	   <div class="col-11 col-lg-10 my-1">
        <p>All the content on ngepng.com is either submitted to ngepng.com by email or is readily available in various places on the Internet and believed to be in the public domain. Content (including images and videos) posted is entitled to be posted within our rights according to the U.S. Copyright Fair Use Act (Title 17 of the U.S. Code).</p>

        <p><b>Notification of Copyright Infringement</b></p>

        <p>ngepng.com is in compliance with 17 U.S.C. §512 and the Digital Millennium Copyright Act ("DMCA"). It is our policy to respond to any infringement notices and take appropriate actions under the Digital Millennium Copyright Act ("DMCA") and other applicable intellectual property laws.</p>

        <p>If your copyrighted material has been posted on ngepng.com or if links to your copyrighted material are returned through a search engine and you want this material removed, you must provide a written communication that details the information listed in the following section. Please be aware that you will be liable for damages (including costs and attorneysfees) if you misrepresent information listed on our site that is infringing on your copyrights. We suggest that you first contact an attorney for legal assistance on this matter.</p>

        <p>The following elements must be included in your copyright infringement claim:</p>

        <ul>
          <li>Provide evidence of the authroized person acting on behalf of the winner of an exclusive right that is allegedly infringed.</li>
          <li>You must identify in sufficient detail the copyrighted work claimed to have been infringed and include at least one search term under which the material appears in ngepng.com search results.</li>
          <li>A statement that the complaining party has a good faith belief that use of the material in the manner complained of is not authorized by the copyright owner, its agent, or the law.</li>
          <li>A statement that the information in the notification is accurate and, under penalty of perjury, that the complaining party is authorized to act on behalf of the owner of an exclusive right that is allegedly infringed.</li>
        </ul>

        <p>It must be signed by the authorized person to act on behalf of the owner of an exclusive right that is allegedly being infringed.</p>

        <p>Please allow us 3-5 business days for an email response.</p>
      </div>

      <div class="col-11 col-lg-6">

        <p><b>Steps to remove an image from ngepng</b></p>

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
            <label for="subject" class="form-label">Subject:</label>
            <input class="form-control" type="text" id="subject" placeholder="Remove an image from ngepng"  disabled>
          </div>
          <div class="mb-3">
            <label for="copyright" class="form-label">Your URL of the copyrighted work:</label>
            <input type="url" class="form-control" id="copyright">
          </div>
          <div class="mb-3">
            <label for="report" class="form-label">Reported URL on ngepng.com:</label>
            <input type="url" class="form-control" id="report"<?php echo $url;?>>
          </div>
          <div class="mb-3">
            <label for="describe" class="form-label">Identify and describe the copyrighted work:</label>
            <textarea class="form-control" id="describe" rows="3"></textarea>
          </div>
          <button type="submit" class="btn btn-primary">Submit</button>
        </form>

      </div>
      <div class="col-11 col-lg-4"></div>
    </div>
  </div>
</div>

<?php include 'base/footer.php';?>