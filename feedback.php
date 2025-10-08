
<?php
$pageTitle = "Testimonials | Course Reviews | Student Experiences";
$pageDescription = "At Deeppan Academy, we value your feedback! Share your experiences and course reviews to help us improve and support future students on their learning journey";
include "include/head.php";
?>


<?php include "include/header.php" ?>
<style>
.star-rating .fa-star {
    color: #c6bc01e6;
}
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<style>
.checked {
  color: orange;
}
</style>

<div class="page-banner">
    <div class="container">
        <div class="page-title">
            <h1>Feedback</h1>
            <span><a href="https://deeppanacademy.com/index">Home</a>-<a href="https://deeppanacademy.com/index">Feedback</a></span>
        </div>
    </div>
</div>
<!-- Page Banner End-->
<div class="about-content-area sectionPding">
    <div class="container">
        <h2 class="size review-heading"><a>Ratings &amp; Reviews of Deeppan Academy:Testimonials,Student Experiences</a></h2>
            
        <?php
            $conn = mysqli_connect("localhost", "appteqin_test", "devproduction", "appteqin_deepan");
                // Check connection
            if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
                } 
            $sql = "SELECT name, email, phone, comments, ratings FROM feedback where flag=1";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
             // output data of each row
             while($row = $result->fetch_assoc()) {
                 
                 ?>

        
        <div class="row review-wraper">
            <div class="reviews">
                <div class="rev-group">
                    <span class="rev-name">
                        <b><?php echo $row["name"] ?></b>
                    <?php if($row["ratings"]==1){ ?>    
                   <span class="fa fa-star checked"></span>
                    <span class="fa fa-star"></span>
                    <span class="fa fa-star"></span>
                    <span class="fa fa-star"></span>
                    <span class="fa fa-star"></span>
                    <?php }else if($row["ratings"]==2) { ?>
                    <span class="fa fa-star checked"></span>
                    <span class="fa fa-star checked"></span>
                    <span class="fa fa-star"></span>
                    <span class="fa fa-star"></span>
                    <span class="fa fa-star"></span>
                    <?php }else if($row["ratings"]==3) { ?>
                    <span class="fa fa-star checked"></span>
                    <span class="fa fa-star checked"></span>
                    <span class="fa fa-star checked"></span>
                    <span class="fa fa-star"></span>
                    <span class="fa fa-star"></span>
                    <?php }else if($row["ratings"]==4) { ?>
                    <span class="fa fa-star checked"></span>
                    <span class="fa fa-star checked"></span>
                    <span class="fa fa-star checked"></span>
                    <span class="fa fa-star checked"></span>
                    <span class="fa fa-star"></span>
                    <?php }else if($row["ratings"]==5) { ?>
                    <span class="fa fa-star checked"></span>
                    <span class="fa fa-star checked"></span>
                    <span class="fa fa-star checked"></span>
                    <span class="fa fa-star checked"></span>
                    <span class="fa fa-star checked"></span>
                    <?php } ?>
                    
                        <input type="hidden" name="ratings" class="rating-value" value="4">
                    </span>
                    <span class="rev-date">
                        <span>20 Nov 2018</span>
                        <span>Company secretary tuitions</span>
                    </span>
                    <p><?php echo $row["comments"] ?></p>
                </div>
            </div>
        </div>
        
                 
                <?php 
            }
                        echo "</table>";
                    } 
                    else { 
                        echo "No data found";
                    }
                            $conn->close();
                ?>
        
        
        
        <div class="feedback-form">
            
  <h5 class="review-heading">Submit your Ratings &amp; Reviews of Deeppan Academy here :</h5>
  <form class="form-horizontal" action="dbconnect.php" method="post">
    <div class="form-group">
      <label class="control-label col-sm-2" for="name">Name:</label>
      <div class="col-sm-6">
        <input type="text" class="form-control" id="" placeholder="Your Name" name="name">
      </div>
    </div>
    <div class="form-group">
      <label class="control-label col-sm-2" for="email">Email:</label>
      <div class="col-sm-6">
        <input type="email" class="form-control" id="" placeholder="Your email" name="email">
      </div>
    </div>
    <div class="form-group">
      <label class="control-label col-sm-2" for="name">Phone:</label>
      <div class="col-sm-6">
        <input type="text" class="form-control" id="" placeholder="Your phone number" name="phone">
      </div>
    </div>
    <div class="form-group">
      <label class="control-label col-sm-2" for="name">Comments:</label>
      <div class="col-sm-6">
          <textarea type="text" class="form-control" id="" placeholder="Your comments" name="comments" rows="5"></textarea>
      </div>
    </div>
            
      <div class="form-group">
      <label class="control-label col-sm-2" for="name">Ratings:</label>
      <div class="col-sm-6">
            <div class="star-rating">
              <span class="fa fa-star-o" data-rating="1"></span>
              <span class="fa fa-star-o" data-rating="2"></span>
              <span class="fa fa-star-o" data-rating="3"></span>
              <span class="fa fa-star-o" data-rating="4"></span>
              <span class="fa fa-star-o" data-rating="5"></span>
              <input type="hidden" name="ratings" class="rating-value" value="5">
            </div>
      </div>
    </div>
    
      
      <div class="form-group">        
      <div class="col-sm-offset-2 col-sm-10">
        <button type="submit" class="btn btn-default">Submit</button>
      </div>
    </div>
  </form>
        </div>
    </div>
</div>


<?php include "include/footer.php" ?>
<script>
    var $star_rating = $('.star-rating .fa');

var SetRatingStar = function() {
  return $star_rating.each(function() {
    if (parseInt($star_rating.siblings('input.rating-value').val()) >= parseInt($(this).data('rating'))) {
      return $(this).removeClass('fa-star-o').addClass('fa-star');
    } else {
      return $(this).removeClass('fa-star').addClass('fa-star-o');
    }
  });
};

$star_rating.on('click', function() {
  $star_rating.siblings('input.rating-value').val($(this).data('rating'));
  return SetRatingStar();
});

SetRatingStar();
$(document).ready(function() {

});
</script>



