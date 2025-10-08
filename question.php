<?php
$pageTitle = "Frequently Asked Questions | Your Queries Answered with Clarity";
$pageDescription = "Explore common inquiries at Deeppan Academy, Coimbatore. Find answers to frequently asked questions and get the information you need to succeed.";
include "include/head.php";
?>


<!-- Include Header  -->
<?php include "include/header.php" ?>
<?php include_once "include/dbconnection.php" ?>
<div class="page-banner">
   <div class="container">
      <div class="page-title">
         <h1>Question</h1>
         <span><a href="https://deeppanacademy.com/index">Home</a>-<a href="javascript:void(0);">Question</a></span>
      </div>
   </div>
</div>
<!-- Page Banner End-->
<div class="course-deatils sectionPding">
   <div class="container">
      <div class="row">
         <div class="col-md-3">
            <div class="main-side-menu">
               <h3>Course Information</h3>
               <ul class="main-side-nav">
                  <?php
                  $statement = $conn->prepare("SELECT * FROM question_category");
                  $statement->execute();
                  $result = $statement->fetchAll();
                  $first = 0;
                  $first1 = 0;
                  $first2 = 0;
                  $first3 = 0;

                  foreach ($result as $row) {
                     if ($first == 0) {
                        $first = 1;
                        echo '<li class="active"><a data-toggle="pill" href="#mainn' . $row["question_category_id"] . '">' . $row["question_category_name"] . '</a></li>';
                     } else {
                        echo '<li class=""><a data-toggle="pill" href="#mainn' . $row["question_category_id"] . '">' . $row["question_category_name"] . '</a></li>';
                     }
                  }
                  ?>
               </ul>
            </div>
         </div>
         <div class="col-md-9">
            <div class="single-course-deatils">
               <div class="tab-content">
                  <?php
                  $statement_1 = $conn->prepare("SELECT * FROM question_category");
                  $statement_1->execute();
                  $result_1 = $statement_1->fetchAll();
                  foreach ($result_1 as $row_1) {
                     $question_category_id = $row_1["question_category_id"]; ?>
                     <div class="tab-pane <?php if ($first3 == 0)
                        echo "active";
                     $first3 = 1; ?>" id="mainn<?= $question_category_id ?>">
                        <h2><a><?= $row_1["question_category_name"] ?></a></h2>
                        <!-----cousre details------>
                        <ul class="nav nav-tabs">
                           <?php
                           $statement_2 = $conn->prepare("SELECT * FROM question_sub_category WHERE question_category_id = " . $question_category_id);
                           $statement_2->execute();
                           $result_2 = $statement_2->fetchAll();
                           foreach ($result_2 as $row_2) {
                              if ($first1 == 0) {
                                 $first1 = 1;
                                 echo '<li class="active"><a data-toggle="tab" aria-controls="home' . $row_2["question_sub_category_id"] . '" role="tab" href="#home' . $row_2["question_sub_category_id"] . '">' . $row_2["question_sub_category_name"] . '</a></li>';
                              } else {
                                 echo '<li><a data-toggle="tab" aria-controls="home' . $row_2["question_sub_category_id"] . '" role="tab" href="#home' . $row_2["question_sub_category_id"] . '">' . $row_2["question_sub_category_name"] . '</a></li>';
                              }
                           }
                           ?>
                        </ul>



                        <div class="tab-content">
                           <?php
                           $statement_3 = $conn->prepare("SELECT * FROM question_sub_category WHERE question_category_id = " . $question_category_id);
                           $statement_3->execute();
                           $result_3 = $statement_3->fetchAll();
                           foreach ($result_3 as $row_3) {
                              $question_sub_category_id = $row_3["question_sub_category_id"]; ?>
                              <div id="home<?= $question_sub_category_id ?>" class="tab-pane fade in <?php if ($first2 == 0) {
                                   $first2 = 1;
                                   echo 'active';
                                } ?>">
                                 <br>
                                 <h4>Subjects - <?= $row_3["question_sub_category_name"] ?></h4>




                                 <!-- sub category -->

                                 <div class="accordion" id="accordionQuestion">
                                    <?php
                                    $statement_two = $conn->prepare("SELECT * FROM question_sub_menu_category as a 
                                                                  inner join question_category as b on a.question_category_id = b.question_category_id
                                                                  inner join question_sub_category as c on a.question_sub_category_id = c.question_sub_category_id
                                                                  where a.question_category_id = $question_category_id  and c.question_sub_category_id = $question_sub_category_id");
                                    $statement_two->execute();
                                    $result_4 = $statement_two->fetchAll();

                                    foreach ($result_4 as $row_4) {
                                       $question_sub_menu_category_id = $row_4['question_sub_menu_category_id'];
                                       ?>
                                       <!-- <p><?= $row_4['question_sub_menu_category_name'] ?></p> -->
                                       <!-- <p><a href="<?= $row_4['pdf_link'] ?>" target="_blank">Paper-<?= $i ?>: <?= $row_4['question'] ?></a></p> -->
                                       <div class="card">
                                          <div class="card-header" id="heading_<?= $question_sub_menu_category_id ?>">
                                             <h5 class="mb-0">
                                                <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                                   data-target="#collapse_<?= $question_sub_menu_category_id ?>"
                                                   aria-expanded="false"
                                                   aria-controls="collapse_<?= $question_sub_menu_category_id ?>">
                                                   <?= $row_4['question_sub_menu_category_name'] ?>
                                                </button>
                                             </h5>
                                          </div>


                                          <!-- model_question_paper_name -->



                                          <div id="collapse_<?= $question_sub_menu_category_id ?>" class="collapse"
                                             aria-labelledby="heading_<?= $question_sub_menu_category_id ?>"
                                             data-parent="#accordionQuestion">
                                             <div class="card-body">
                                                <ul class="course-list">
                                                   <?php
                                                   $statement_two = $conn->prepare("SELECT * FROM model_question_paper as a 
                                          inner join question_category as b on a.question_category_id = b.question_category_id
                                          inner join question_sub_category as c on a.question_sub_category_id = c.question_sub_category_id
                                          inner join question_sub_menu_category as d on a.question_sub_menu_category_id = d.question_sub_menu_category_id
                                          where a.question_category_id = $question_category_id  
                                          and c.question_sub_category_id = $question_sub_category_id 
                                          and d.question_sub_menu_category_id = $question_sub_menu_category_id");
                                                   $statement_two->execute();
                                                   $result_6 = $statement_two->fetchAll();
                                                   foreach ($result_6 as $row_6) {
                                                      $model_question_id = $row_6['model_question_id'];
                                                      ?>
                                                      <div class="card">
                                                         <div class="card-header" id="heading_<?= $model_question_id ?>">
                                                            <h5 class="mb-0">
                                                               <button class="btn btn-link collapsed" type="button"
                                                                  data-toggle="collapse"
                                                                  data-target="#collapse_<?= $question_sub_menu_category_id ?><?= $model_question_id ?>"
                                                                  aria-expanded="false"
                                                                  aria-controls="collapse_<?= $question_sub_menu_category_id ?><?= $model_question_id ?>">
                                                                  <?= $row_6['model_question_paper_name'] ?>
                                                               </button>
                                                            </h5>
                                                         </div>

                                                         <!-- model question sub paper name -->

                                                         <div
                                                            id="collapse_<?= $question_sub_menu_category_id ?><?= $model_question_id ?>"
                                                            class="collapse" aria-labelledby="heading_<?= $model_question_id ?>"
                                                            data-parent="#accordionQuestion">
                                                            <div class="card-body">
                                                               <ul class="course-list">
                                                                  <?php
                                                                  $statement_three = $conn->prepare("SELECT * FROM model_question_sub_paper as a 
                                                         inner join question_category as b on a.question_category_id = b.question_category_id
                                                         inner join question_sub_category as c on a.question_sub_category_id = c.question_sub_category_id
                                                         inner join question_sub_menu_category as d on a.question_sub_menu_category_id = d.question_sub_menu_category_id
                                                         inner join model_question_paper as e on a.model_question_id = e.model_question_id
                                                         where a.question_category_id = $question_category_id  
                                                         and c.question_sub_category_id = $question_sub_category_id 
                                                         and d.question_sub_menu_category_id = $question_sub_menu_category_id
                                                         and e.model_question_id = $model_question_id");
                                                                  $statement_three->execute();
                                                                  $result_5 = $statement_three->fetchAll();
                                                                  // echo'<pre>';
                                                                  // print_r($result_5);
                                                                  // exit;
                                                                  $j = 1;
                                                                  foreach ($result_5 as $row_5) {

                                                                     ?>
                                                                     <p><a href="<?= $row_5['pdf_link'] ?>"
                                                                           target="_blank">Paper-<?= $j ?>:
                                                                           <?= $row_5['model_question_sub_paper_name'] ?></a>
                                                                     </p>
                                                                     <?php
                                                                     $j++;
                                                                  }
                                                                  ?>
                                                               </ul>
                                                            </div>
                                                         </div>
                                                      </div>
                                                   <?php } ?>
                                                </ul>
                                             </div>
                                          </div>


                                       </div>
                                    <?php } ?>
                                 </div>




                              </div>
                           <?php } ?>
                        </div>


                     </div>
                     <?php $first1 = 0;
                     $first2 = 0;
                  } ?>
               </div>
               <!------end course Detail------>
            </div>
         </div>
      </div>
   </div>
</div>
<!-- Course Area End-->
<style>
   .panel-default>.panel-heading {
      position: relative;
   }

   .panel-heading .fa {
      position: absolute;
      right: 10px;
      top: 13px;
   }

   .modal-content.custom {
      color: #111;
   }

   .modal-dialog {
      width: 100%;
      height: 100%;
      padding: 0;
      margin: 0 auto;
   }

   .modal-content {
      height: 100%;
      border-radius: 0;
   }

   .modal-wraper-left,
   .modal-wraper-right {
      display: inline-block;
      float: left;
   }
</style>
<script>
   var foldername;
   var slideIndex = 1;
   $('.panel-collapse').on('show.bs.collapse', function () {
      $(this).parent('.panel').find('.fa-minus').show();
      $(this).parent('.panel').find('.fa-plus').hide();
   });
   $('.panel-collapse').on('hide.bs.collapse', function () {
      $(this).parent('.panel').find('.fa-minus').hide();
      $(this).parent('.panel').find('.fa-plus').show();
   });

   $('.main-side-nav li a').click(function () {
      //alert("hi");
      $('.tab-pane').removeClass("active in");
      var fid = $(this).attr("href");
      var itemId = fid.substring(1, fid.length);
      var data = $("#" + itemId + " ul li.active a").attr("aria-controls");
      //console.log(data);
      $('#' + data).addClass("active in");
   });

   $('.nav-pills li a').click(function () {
      var fid = $(this).attr("href");
      foldername = $(this).attr("data-folder");
      //console.log(foldername);
      var itemId = fid.substring(1, fid.length);
      //console.log(itemId);
      // $('#v'+itemId).css("display","block");
      //$('#v'+itemId).show();
      $('.showcontent').removeClass("active in");
      $('#v' + itemId).addClass("active in");
      showSlides(slideIndex, foldername);
   });

   //$(".main-side-nav li:eq(1) a").tab('show');

   function plusSlides(n) {
      showSlides(slideIndex += n, foldername);
   }

   function showSlides(n, foldername) {
      //console.log(foldername);
      var i;
      var slides = document.getElementsByClassName(foldername);
      if (n > slides.length) {
         slideIndex = 1
      }
      if (n < 1) {
         slideIndex = slides.length
      }
      for (i = 0; i < slides.length; i++) {
         slides[i].style.display = "none";
      }
      slides[slideIndex - 1].style.display = "block";
   }


   $(".getfolder").click(function () {


      // alert("hi");
      var zip = new JSZip();
      //zip.file("Hello.html", "Hello World\n");
      zip.folder("myimages");

      var img = [];
      var i = 0;
      $('.img' + foldername).each(function () {
         // alert("hi");
         if ($(this).parent().parent().hasClass("active")) {
            $(this).parent().parent().addClass("screening").removeClass("active");
            $(this).parent().parent().css("display", "none");
         }
         img[i] = getBase64Image(document.getElementById($(this).attr("id")));
         i++;
         // console.log(img[i]);            
      });
      $('.img' + foldername).each(function () {
         // alert("hi");
         if ($(this).parent().parent().hasClass("screening")) {
            $(this).parent().parent().css("display", "block");
            $(this).parent().parent().addClass("active").removeClass("screening");
         }
         //img[i] = getBase64Image(document.getElementById($(this).attr("id")));
         //i++;
         // console.log(img[i]);            
      });
      // var img1 = getBase64Image(document.getElementById("google"));        
      //var img2 = getBase64Image(document.getElementById("smile"));
      var imgz = zip.folder("myimages");

      for (var i = 0; i < img.length; i++) {
         var name = i + ".png";
         //console.log(name);
         //console.log(img[i]);
         imgz.file(name, img[i], {
            base64: true
         });
      }



      //img.file("calender.png", img2, {base64: true});
      zip.generateAsync({
         type: "blob"
      }).then(function (content) {
         saveAs(content, "deeppan_material.zip");
      });

   });

   function getBase64Image(img) {
      var canvas = document.createElement("canvas");
      //console.log(img.width);
      //console.log(img.height);
      canvas.width = img.width;
      canvas.height = img.height;
      var ctx = canvas.getContext("2d");
      ctx.drawImage(img, 0, 0);
      var dataURL = canvas.toDataURL("image/png");
      return dataURL.replace(/^data:image\/(png|jpg);base64,/, "");
   }
</script>
<!-- Include Footer  -->
<?php include "include/footer.php" ?>