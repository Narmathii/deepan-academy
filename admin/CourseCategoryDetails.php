<?php include_once  "include/dbconnection.php";
        session_start();
        if(isset($_SESSION["username"]))  
        {  
        }  
        else  
        {  
             header("location:login.php");  
        } 
?>
<?php include "include/header.php" ?>
<?php include_once  "include/dbconnection.php" ?>
<div id="right-panel" class="right-panel">

    <?php include "include/header-top.php" ?>

    <div class="content">

            <div class="loading">
             <div class="loader">
             </div>
            </div>

        <div class="animated fadeIn">
            <div class="row">
                <div class="col-lg-12">
                    <button type="button" class="btn btn-success mb-1" data-toggle="modal" data-target="#largeModal">Add Course Category Details</button><br><br>
                </div>
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <strong class="card-title">Course Category Details List</strong>
                        </div>
                        <div class="card-body">
                            <table id="bootstrap-data-table" class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Course Category Name</th>
                                        <th>Course Category Details Name</th>
                                        <th>Edit</th>
                                        <th>Delete</th>                                        
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                            $database = new Database();
                                            $conn = $database->getConnection();
                                            $statement = $conn->prepare("SELECT * FROM course_category cc INNER JOIN course_category_details ccd ON cc.course_category_id=ccd.course_category_id");
                                            $statement->execute();
                                            $result = $statement->fetchAll();
                                            foreach($result as $row) 
                                            {
                                        ?>
                                    <tr>
                                        <td></td>
                                        <td><?php echo $row["course_category_name"] ?></td>
                                        <td><?php echo $row["course_category_details_name"] ?></td>
                                        <td><a class="categoryupdate" data-id="<?php echo $row["category_id"] ?>" data-toggle="modal" data-target="#largeModal1"> <img src="images/edit.png" style="height:20px;"></a></td>
                                        <td><a class="categorydelete" id="<?php echo $row["category_id"] ?>"> <img src="images/delete.png" style="height:20px;"></a></td>
                                    </tr>
                                    <?php    } 
                                        ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="largeModal" tabindex="-1" role="dialog" aria-labelledby="largeModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="largeModalLabel">Add Course Category Details</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form>
                                <div class="row form-group">
                                        <div class="col col-md-3"><label for="" class="form-control-label">Category</label></div>
                                        <div class="col-12 col-md-9">
                                            <select name="category" id="category" onChange="getsubcategory(this.value);" class="form-control">
                                                <option value="">Choose Category</option>
                                                <?php 
                                                    $database = new Database();
                                                    $conn = $database->getConnection();
                                                    $statement = $conn->prepare("SELECT * FROM category");
                                                    $statement->execute();
                                                    $result = $statement->fetchAll();
                                                    foreach($result as $row) 
                                                    { 
                                                        echo '<option value="'.$row["category_id"].'">' .$row["menu_name"]. '</option>';
                                                    }
                                                    $conn=null;
                                                ?>
                                            </select>
                                        </div>
                                </div>
                                <div class="row form-group">
                                        <div class="col col-md-3"><label for="" class="form-control-label">Sub Category</label></div>
                                        <div class="col-12 col-md-9">
                                            <select name="sub_category" id="sub_category" onChange="getsubchildcategory(this.value);" class="form-control">
                                             
                                            </select>
                                        </div>
                                </div>
                                <div class="row form-group">
                                        <div class="col col-md-3"><label for="" class="form-control-label">Sub Child Category</label></div>
                                        <div class="col-12 col-md-9">
                                            <select name="sub_child_category" id="sub_child_category" onChange="getcoursecategory(this.value);" class="form-control">
                                             
                                            </select>
                                        </div>
                                </div>
                                <div class="row form-group">
                                        <div class="col col-md-3"><label for="" class="form-control-label">Course Category</label></div>
                                        <div class="col-12 col-md-9">
                                            <select name="course_category" id="course_category" class="form-control">
                                             
                                            </select>
                                        </div>
                                </div>
                                <div class="form-group">
                                    <label for="" class=" form-control-label">Course Category Details Name:</label>
                                    <input type="text" name="course_category_details_name" id="course_category_details_name" placeholder="Enter Course Category Details Name" class="form-control"><br>
                                </div>
                                <div class="form-group pull-right">
                                    <input type="button" id="CourseCategoryDetailsSubmit" name="CourseCategoryDetailsSubmit" class="btn btn-success ml-1" value="submit">
                                    <input type="button" class="btn btn-default ml-1" data-dismiss="modal" value="cancel">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <div class="clearfix"></div>
</div>

<?php include "include/footer.php" ?>
<script>
    $(document).ready(function() {
        $('#CourseCategoryDetailsSubmit').on("click", function() {
            Course_Category    = $('#course_category').val();
            Course_Category_Details = $('#course_category_details_name').val();
            $.ajax({
                url: "action.php",
                method: "POST",
                data: {
                    id: Course_Category,
                    Course_Category_Details: Course_Category_Details,
                    action: "CourseCategoryDetailsSubmit"
                },
                success: function() {
                    location.reload(true);
                }
            });

        });


    });
</script>
<script src="assets/js/loader.js"></script>