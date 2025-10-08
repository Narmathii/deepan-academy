<!doctype html>
<html class="no-js" lang="">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!--<title>Admin</title>-->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/normalize.css@8.0.0/normalize.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lykmapipo/themify-icons@0.1.2/css/themify-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pixeden-stroke-7-icon@1.2.3/pe-icon-7-stroke/dist/pe-icon-7-stroke.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flag-icon-css/3.2.0/css/flag-icon.min.css">
    <link rel="stylesheet" href="assets/css/cs-skin-elastic.css">
    <link rel="stylesheet" href="assets/css/lib/datatable/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.css">
    <link rel="stylesheet" href="assets/css/style.css">

    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,600,700,800' rel='stylesheet' type='text/css'>
    <style>
        .right-panel .navbar-brand img {
            max-width: 50px;
        }
        .hideOptions{
            display: none;
        }
    </style>
    <style>
body
{
    counter-reset: Count-Value;     
}
table
{
    border-collapse: separate;
}
tr td:first-child:before
{
  counter-increment: Count-Value;   
  content: "" counter(Count-Value);
}
</style>

<style>
.loading {
    position: fixed;
    top: 0; right: 0;
    bottom: 0; left: 0;
    background: black;
    z-index:9999;
    opacity:0.5;
    display:none;
}
.loader {
    left: 50%;
    margin-left: -4em;
    font-size: 10px;
    border: .8em solid rgb(255, 255, 255);
    border-left: .8em solid rgb(1, 99, 14);
    animation: spin 1.1s infinite linear;

}
.loader, .loader:after {
    border-radius: 50%;
    width: 8em;
    height: 8em;
    display: block;
    position: absolute;
    top: 50%;
    margin-top: -4.05em;
}

@keyframes spin {
  0% {
    transform: rotate(360deg);
  }
  100% {
    transform: rotate(0deg);
  }
}
</style>

<script>
    function getsubcategory(val) {
    $.ajax({
    type: "POST",
    url: "getmenus.php",
    data:'category_id='+val,
    success: function(data){
        $("#sub_category").html(data);
    }
    });   
}


    function getsubchildcategory(val) {
    $.ajax({
    type: "POST",
    url: "getmenus.php",
    data:'sub_category_id='+val,
    success: function(data){
        $("#sub_child_category").html(data);
    }
    });
}


    function getcoursecategory(val) {
    $.ajax({
    type: "POST",
    url: "getmenus.php",
    data:'course_category_id='+val,
    success: function(data){
        $("#course_category").html(data);
    }
    });
}

    function getcoursecategorydetails(val) {
    $.ajax({
    type: "POST",
    url: "getmenus.php",
    data:'course_category_details_id='+val,
    success: function(data){
        $("#course_category_details").html(data);
    }
    });
}

</script>

<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4812959302242779"
     crossorigin="anonymous"></script>
<meta name="google-adsense-account" content="ca-pub-4812959302242779">
<body>
    <!-- Left Panel -->

    <aside id="left-panel" class="left-panel">
            <div class="loading">
             <div class="loader">
             </div>
            </div>
        <nav class="navbar navbar-expand-sm navbar-default">
            <div id="main-menu" class="main-menu collapse navbar-collapse">
                <ul class="nav navbar-nav">
                    <li><a href="index.php"><i class="menu-icon fa fa-tasks" id="createJobsButton"></i>Dashboard</a></li>
                    <li><a href="Category.php"><i class="menu-icon fa fa-tag"></i>Category</a></li>
                    <li><a href="SubCategory.php"><i class="menu-icon fa fa-tags"></i>Sub Category</a></li>
                    <li><a href="SubMenuCategory.php"><i class="menu-icon fa fa-sitemap"></i>Sub Menu Category</a></li>
                    <li><a href="CourseCategory.php"><i class="menu-icon fa fa-mortar-board"></i>Course Category</a></li>
                    <!--<li><a href="CourseCategoryDetails.php"><i class="menu-icon fa fa-laptop"></i>Course Category Details</a></li>-->
                    <li><a href="CourseContent.php"><i class="menu-icon fa fa-newspaper-o"></i>Course Content</a></li>

                    <!-- Question-->
                    <li><a href="QuestionCategory.php"><i class="menu-icon fa fa-list"></i>Question Category</a></li>
                    <li><a href="QuestionSubCategory.php"><i class="menu-icon fa fa-tachometer"></i>Question Sub Category</a></li>
                    <li><a href="QuestionSubMenuCategory.php"><i class="menu-icon fa fa-file-text"></i>Qst Sub Menu Category</a></li>
                    <li><a href="ModelQuestionUpload.php"><i class="menu-icon fa fa-file-text"></i>Model Qst Upload</a></li>
                    <li><a href="ModelSubQuestionUpload.php"><i class="menu-icon fa fa-file"></i>Model Sub Qst Upload</a></li>
                    
                </ul>
            </div>
        </nav>
        
    </aside>

    <!-- Left Panel -->
