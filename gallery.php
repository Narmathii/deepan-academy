

<?php
$pageTitle = "Explore Our Visual Journey | Gallery of Learning Moments and Events";
$pageDescription = "Discover educational moments at Deeppan Academy, Coimbatore. Explore inspiring experiences, workshops, and activities that enrich our students' learning.";
include "include/head.php";
?>


<?php include "include/header.php" ?>
<link href="https://cdnjs.cloudflare.com/ajax/libs/ekko-lightbox/5.2.0/ekko-lightbox.min.css" rel="stylesheet">



<div class="container">
    
    <!--<h1 class="text"><a>Gallery of Learning Moments and Events</a></h1>-->
      <h1 class="text"><a>Gallery of Learning Moments and Events</a></h1>
        <h2><a>Explore Our Visual Journey</a></h2>
    <div class="row gallery-single" >
        <a href="https://deeppanacademy.com/img/gallery/gallery-1_1.jpg" data-toggle="lightbox" data-gallery="gallery" class="col-md-4">
            <img src="img/gallery/gallery-1_1.jpg" alt="Explore Our Visual Journey" class="img-fluid rounded" style="width: 320px;margin: 10px;">
        </a>
        <a href="https://deeppanacademy.com/img/gallery/gallery-2.jpg" data-toggle="lightbox" data-gallery="gallery" class="col-md-4">
            <img src="img/gallery/gallery-2.jpg" alt="Best CA institute in Coimbatore" class="img-fluid rounded" style="width: 320px;margin: 10px;">
        </a>
        <a href="https://deeppanacademy.com/img/gallery/gallery-3.jpg" data-toggle="lightbox" data-gallery="gallery" class="col-md-4">
            <img src="img/gallery/gallery-3.jpg" alt="Deeppan Academy Coimbatore"  class="img-fluid rounded" style="width: 320px;margin: 10px;">
        </a>
        <a href="https://deeppanacademy.com/img/g1.jpg" data-toggle="lightbox" data-gallery="gallery" class="col-md-4">
            <img src="img/g1.jpg" alt="Best CA coaching centre in Coimbatore" class="img-fluid rounded" style="width: 320px;margin: 10px;">
        </a>
        <a href="https://deeppanacademy.com/img/g2.jpg" data-toggle="lightbox" data-gallery="gallery" class="col-md-4">
            <img src="img/g2.jpg" alt="Gallery of Learning Moments" class="img-fluid rounded" style="width: 320px;margin: 10px;">
        </a>
        <a href="https://deeppanacademy.com/img/g3.jpg" data-toggle="lightbox" data-gallery="gallery" class="col-md-4">
            <img src="img/g3.jpg" alt="Gallery of Learning Events" class="img-fluid rounded" style="width: 320px;margin: 10px;">
        </a>
        <a href="https://deeppanacademy.com/img/g4.jpg" data-toggle="lightbox" data-gallery="gallery" class="col-md-4">
            <img src="img/g4.jpg" alt="CA Coaching Classes in Coimbatore" class="img-fluid rounded" style="width: 320px;margin: 10px;">
        </a>
        <a href="https://deeppanacademy.com/img/g5.jpg" data-toggle="lightbox" data-gallery="gallery" class="col-md-4">
            <img src="img/g5.jpg" alt="Educational Moments" class="img-fluid rounded" style="width: 320px;margin: 10px;">
        </a>
       
    </div>
</div>


<?php include "include/footer.php" ?>

<style>
    
    .row {
        margin: 15px;
    }

</style>

<script language="JavaScript" type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/ekko-lightbox/5.2.0/ekko-lightbox.min.js"></script>

<script>

    $(document).on("click", '[data-toggle="lightbox"]', function(event) {
        event.preventDefault();
        $(this).ekkoLightbox();
    });

</script>
