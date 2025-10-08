
<?php
$pageTitle = "Comprehensive Learning Resources | Deeppan Academy Materials";
$pageDescription = "Discover a variety of online learning resources at Deeppan Academy, Coimbatore. Access tools to boost your skills and knowledge from anywhere, anytime.";
include "include/head.php";
?>

 <?php include "include/header.php" ?>
<?php include_once  "include/dbconnection.php" ?>
<div class="page-banner">
   <div class="container">
      <div class="page-title">
         <h1>Materials</h1>
         <span><a href="https://deeppanacademy.com/index">Home</a>-<a href="javascript:void(0);">Materials</a></span>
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
                     $statement = $conn->prepare("SELECT * FROM category");
                     $statement->execute();
                     $result = $statement->fetchAll();
                     $first = 0;
					      $first1=0;$first2=0;$first3=0;
                     foreach($result as $row) 
                     {
                         if($first==0)
                         {
                             $first=1;
                             echo '<li class="active"><a data-toggle="pill" href="#mainn'.$row["category_id"].'">'.$row["menu_name"].'</a></li>';    
                         }
                        else
                        {
                         echo '<li class=""><a data-toggle="pill" href="#mainn'.$row["category_id"].'">'.$row["menu_name"].'</a></li>';    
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
                     $statement = $conn->prepare("SELECT * FROM category");
                     $statement->execute();
                     $result6 = $statement->fetchAll();
                      foreach($result6 as $row6)
                      {  
                          $CategoryId = $row6["category_id"];
                      ?>
                  <div class="tab-pane <?php if($first3==0)echo "active"; $first3=1;?>" id="mainn<?php echo $row6['category_id']?>">

                     <h2><a><?php echo $row6["menu_name"]; ?></a></h2>
                     <!--<p><?php echo $row6["category_content"]; ?></p>-->

                     <ul class="nav nav-tabs">
                        <?php 
                           $statement = $conn->prepare("SELECT * FROM sub_category WHERE category_id = ".$CategoryId);
                           $statement->execute();
                           $result = $statement->fetchAll();
                           foreach($result as $row) 
                           {
                            if($first1==0)
                            {
                                $first1=1;  
                                echo '<li role="presentation" class="active"><a data-toggle="tab" aria-controls="home'.$row["sub_category_id"].'" role="tab" href="#home'.$row["sub_category_id"].'">'.$row["sub_category_name"].'</a></li>';    
                            }
                            else
                            {
                               echo '<li class=""><a data-toggle="tab" aria-controls="home'.$row["sub_category_id"].'" role="tab" href="#home'.$row["sub_category_id"].'">'.$row["sub_category_name"].'</a></li>';    
                            }
                           } 
                        ?>
                     </ul>
                  </div>
                  <?php 
                     }
                     ?>
                  <!--                    </div>-->
                  <div class="tab-content">
                     <?php 
                        $statement = $conn->prepare("SELECT * FROM sub_category ");
                        $statement->execute();
                        $result = $statement->fetchAll();
                        foreach($result as $row) 
                        {
                            $subCategoryId = $row["sub_category_id"];
                         ?>
                           <div id="home<?php echo $row["sub_category_id"]?>" class="tab-pane fade <?php if($first2==0)echo "active in"; $first2=1;?>">
                              <?php 
                                 $statement = $conn->prepare("SELECT * FROM sub_category sc INNER JOIN sub_child_category scc ON sc.sub_category_id=scc.sub_category_id where sc.sub_category_id=".$subCategoryId);
                                 $statement->execute();
                                 $result1 = $statement->fetchAll();
                                 foreach($result1 as $row1) 
                                 {
                                    $subChildCategoryId = $row1["sub_child_category_id"];
                                 ?>
                              <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                                 <div class="panel panel-default">
                                    <div class="panel-heading" role="tab" id="headingOne">
                                       <h4 class="panel-title">
                                          <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse<?php echo $row1["sub_child_category_id"]?>" aria-expanded="true" aria-controls="collapse<?php echo $row1["sub_child_category_id"]?>">
                                          <?php echo $row1["sub_child_category_name"]?>
                                          <i class="fa fa-plus"></i>
                                          <i class="fa fa-minus" style="display: none"></i>
                                          </a>
                                       </h4>
                                    </div>
                                    <div id="collapse<?php echo $row1["sub_child_category_id"]?>" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                                       <div class="panel-body">
                                          <ul>
                                             <?php 
                                                $statement = $conn->prepare("SELECT * FROM course_category WHERE sub_child_category_id =".$subChildCategoryId);
                                                $statement->execute();
                                                $result2 = $statement->fetchAll();
                                                foreach($result2 as $row2) 
                                                {
                                                   $CourseCategoryId = $row2["course_category_id"];
                                                   echo '<li style="cursor:pointer" data-toggle="modal" data-target="#Modal'. $row2["course_category_id"].'">'. $row2["course_category_name"].'</li>';
                                                ?>
                                             <div class="modal fade" id="Modal<?php echo $row2["course_category_id"]?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                   <div class="modal-content custom">
                                                      <div class="modal-header">
                                                         <h5 class="modal-title" id="exampleModalLabel"><?php echo $row2["course_category_name"]?></h5>
                                                         <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                         <span aria-hidden="true">&times;</span>
                                                         </button>
                                                      </div>
                                                      <div class="modal-body">
                                                         <!-- <div class="modal-wraper-left">
                                                            <ul class="nav nav-pills nav-stacked col-md-8">
                                                               <?php 
                                                                  $statement = $conn->prepare("SELECT * FROM course_content WHERE course_category_id =".$CourseCategoryId);
                                                                  $statement->execute();
                                                                  $result3 = $statement->fetchAll();
                                                                  foreach($result3 as $row3) 
                                                                  {
                                                                     echo '<li class=""><a href="#tab'.$row3["course_content_id"].'"  data-folder="'. $row3["folderName"].'"  data-toggle="pill">'. $row3["course_content_name"].'</a></li>';
                                                                  }
                                                                  ?>
                                                            </ul>
                                                         </div> -->
                                                         <div class="modal-wraper-right">
                                                            <div class="tab-content col-md-10">
                                                               <?php 
                                                                  $statement = $conn->prepare("SELECT * FROM course_content  WHERE course_category_id =".$CourseCategoryId);
                                                                  $statement->execute();
                                                                  $result4 = $statement->fetchAll();
                                                               // print_r($result4);
                                                                  foreach($result4 as $row4) 
                                                                  {
                                                                     $id = $row4["course_content_id"];
                                                                  ?>
                                                               <div class="tab-pane showcontent"  style="display: block;" id="vtab<?php echo $row4["course_content_id"]?>">
                                                                  <div class="container customcontainer">
                                                                     
                                                                     <a href="<?php echo $row4["pdf"]; ?>" target="_blank"><p><b><?php echo $row4["course_content_name"]; ?> </b></p></a>
                                                                  </div>
                                                               <?php } ?>
                                                               </div>
                                                         </div>
                                                      </div>
                                                   </div>
                                                </div>
                                             </div>
                                             <?php
                                                }
                                                ?>
                                          </ul>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <?php } ?>
                           </div>
                     <?php } ?>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<!-- Course Area End-->
<?php include "include/footer.php" ?>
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
   $('.panel-collapse').on('show.bs.collapse', function() {
       $(this).parent('.panel').find('.fa-minus').show();
       $(this).parent('.panel').find('.fa-plus').hide();
   });
   $('.panel-collapse').on('hide.bs.collapse', function() {
       $(this).parent('.panel').find('.fa-minus').hide();
       $(this).parent('.panel').find('.fa-plus').show();
   });
   
   $('.main-side-nav li a').click(function(){
       //alert("hi");
       $('.tab-pane').removeClass("active in");
       var fid = $(this).attr("href");
       var itemId = fid.substring(1, fid.length);
       var data = $("#"+itemId+" ul li.active a").attr("aria-controls");
       //console.log(data);
       $('#'+data).addClass("active in");
   });

   $('.nav-pills li a').click(function(){
        var fid = $(this).attr("href");
        foldername = $(this).attr("data-folder");
        //console.log(foldername);
        var itemId = fid.substring(1, fid.length);
        //console.log(itemId);
       // $('#v'+itemId).css("display","block");
        //$('#v'+itemId).show();
        $('.showcontent').removeClass("active in");
        $('#v'+itemId).addClass("active in");
        showSlides(slideIndex,foldername);
   });
   
   //$(".main-side-nav li:eq(1) a").tab('show');
   

function plusSlides(n) {
  showSlides(slideIndex += n,foldername);
}

function showSlides(n,foldername) {
   //console.log(foldername);
  var i;
  var slides = document.getElementsByClassName(foldername);
  if (n > slides.length) {slideIndex = 1}    
  if (n < 1) {slideIndex = slides.length}
  for (i = 0; i < slides.length; i++) {
      slides[i].style.display = "none";  
  }
  slides[slideIndex-1].style.display = "block";  
}


    $(".getfolder").click(function(){
 

       // alert("hi");
        var zip = new JSZip();
        //zip.file("Hello.html", "Hello World\n");
        zip.folder("myimages");
        
        var img=[];
        var i =0;
        $('.img'+foldername).each(function(){
           // alert("hi");
           if($(this).parent().parent().hasClass("active"))
           {
              $(this).parent().parent().addClass("screening").removeClass("active");
              $(this).parent().parent().css("display","none");
           }
            img[i] = getBase64Image(document.getElementById($(this).attr("id")));
            i++;
           // console.log(img[i]);            
        });
        $('.img'+foldername).each(function(){
           // alert("hi");
           if($(this).parent().parent().hasClass("screening"))
           {
            $(this).parent().parent().css("display","block");
            $(this).parent().parent().addClass("active").removeClass("screening");
            }
            //img[i] = getBase64Image(document.getElementById($(this).attr("id")));
            //i++;
           // console.log(img[i]);            
        });        
       // var img1 = getBase64Image(document.getElementById("google"));        
        //var img2 = getBase64Image(document.getElementById("smile"));
        var imgz = zip.folder("myimages");

        for(var i=0;i<img.length;i++)
        {
            var name = i+".png";
            //console.log(name);
            //console.log(img[i]);
             imgz.file(name, img[i], {base64: true});
        }

       
        
        //img.file("calender.png", img2, {base64: true});
        zip.generateAsync({type:"blob"}).then(function(content) {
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