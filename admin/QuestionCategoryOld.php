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
<link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.12/summernote-lite.css" rel="stylesheet">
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
                    <button type="button" class="btn btn-success mb-1 mymodaltoggle">Add Course</button><br><br>
                </div>
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <strong class="card-title">Question Course Name List</strong>
                        </div>
                        <div class="card-body">
                            <table id="bootstrap-data-table" class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Course Name</th>
                                        <th>Edit</th>
                                        <th>Delete</th>                                        
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php   
                                            $database = new Database();
                                            $conn = $database->getConnection();
                                            $statement = $conn->prepare("SELECT * FROM `course_information` where flag=1");
                                          
                                          
                                            $statement->execute();
                                            $result = $statement->fetchAll();
                                            foreach($result as $row) 
                                            {
                                        ?>
                                    <tr>
                                        <td></td>
                                        <td><?php echo $row["course_name"] ?></td>
                                        <td><a class="courseedit" course_name="<?= $row["course_name"] ?>" course_id="<?php echo $row["course_id"] ?>"><img src="images/edit.png" style="height:20px;"></a></td>
                                        <td><a class="coursenamedelete" id="<?php echo $row["course_id"] ?>"> <img src="images/delete.png" style="height:20px;"></a></td>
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
                            <h5 class="modal-title" id="largeModalLabel">Edit Course Details</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form>
                                <div class="row form-group">
                                    <div class="col col-md-3"><label class="form-control-label">Course Name</label></div>
                                    <div class="col-12 col-md-9">
                                        <input type="text" name="course_name" id="course_name" placeholder="Enter Course Name" class="form-control">
                                    </div>
                                </div>
                                
                                <!-- <div class="row form-group">
                                    <div class="col col-md-3"><label class="form-control-label">Sub Category Name</label>
                                        </div>
                                    <div class="col-12 col-md-9">
                                        <input type="text" name="sub_category" id="sub_category" placeholder="Enter Category Name" class="form-control">
                                    </div>
                                </div> -->
                                <!-- <div class="form-group">
                                    <label for="" class=" form-control-label">Course Content:</label>
                                    <textarea class="form-control summernote" name="sub_category_content" id="sub_category_content" rows="5"></textarea>
                                </div><br> -->
                                <div class="form-group pull-right">
                                    <input type="button" id="CourseSubmit" class="btn btn-success ml-1" value="Save">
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
        var mode="";
        var course_id= "";

        $('#CourseSubmit').on("click", function() {
            let course_id = $(this).attr('course_id');
            if($('#course_name').val()=="")
            {
                    $.confirm({
                                icon: 'fa fa-exclamation-triangle',
                                title: 'Error',
                                content: 'Please Select Course Name',
                                theme: 'material',
                                closeIcon: true,
                                animation: 'scale',
                                type: 'red',
                                buttons: {
                    ok: function () {
                    },
                    cancel: function () {

                    }}
                });			
            }
            else
            {

            if(mode=="new")
            {
                insert();
            }
            else
            {
                update(course_id);
            }

            }
        });

        function insert()
        {
           let CourseName = $('#course_name').val();

            $.ajax({
                url: "action.php",
                method: "POST",
                data: {
                    CourseName: CourseName,
                    action: "CourseNameInsert"
                },
                success: function() {
                        $.confirm({
                            icon: 'fa fa-smile-o',
                            title: 'Success',
                            content: 'Course Name Added Successfully',
                            theme: 'modern',
                            closeIcon: true,
                            animation:'scale',
                            type: 'Green',
                            buttons: {
                 ok: function () {
                    location.reload(true);
                 },
                    }
                        });
                    
                }

            });
        }

        function update(course_id)
        {
            let CourseName = $('#course_name').val();
            $.ajax({
                url: "action.php",
                method: "POST",
                data: {
                    'course_id':course_id,
                    'course_name': CourseName,
                    action: "CourseNameUpdate"
                },
                success: function() {
                    location.reload(true);
                }
            });
        }

        $('.mymodaltoggle').click(function(){
            mode="new";
            $('#largeModalLabel').html('');
            $('#largeModalLabel').html('Add Course Details');
            $('#largeModal').modal({backdrop: true, keyboard: false, show: true});
            // $('#largeModal').addClass('show');
            // $('.modal-backdrop').addClass('show');
        });

        $('.coursenamedelete').on("click", function() {
            var course_id = $(this).attr('id');
            $.confirm({
                icon: 'fa fa-question',
                title: 'Error',
                content: 'Do You Want To Delete This Course..!',
                theme: 'material',
                closeIcon: true,
                animation: 'scale',
                type: 'red',
                buttons: {
                    ok: function () {
                        $.ajax({
                            url: "action.php",
                            method: "POST",
                            data: {
                                id: course_id,
                                action: "CourseNameDelete"
                            },
                            success: function() {

                                location.reload(true);

                            }
                        });                   
                    },
                    cancel: function () {
                    }
                }
            });            
        });

        $('.courseedit').on("click", function() {
            let course_id =  $(this).attr('course_id');
            let course_name =  $(this).attr('course_name');
            mode="update";
            console.log(mode);
            $('#largeModalLabel').html('');
            $('#largeModalLabel').html('Edit Course Details');

            $('#course_name').val(course_name);
            $('#CourseSubmit').attr('course_id',course_id);

            $('#largeModal').modal({backdrop: true, keyboard: false, show: true});
            $('#largeModal').addClass('show');
            $('.modal-backdrop').addClass('show');
        });
		
		$('.mymodaltoggle').click(function(){
            // $('#largeModal').modal({backdrop: true, keyboard: false, show: true});
            $('#largeModal').addClass('show');
            $('.modal-backdrop').addClass('show');			
		});
		
		$('#largeModal').on('hidden.bs.modal', function () {
			$(this).find('form').trigger('reset');
            $(".summernote").summernote("reset");
		});		

    });
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.12/summernote-lite.js"></script>   
<script>
        $('.summernote').summernote({
            placeholder: 'Enter Content Here...',
            tabsize: 2,
            height: 300
        });

</script>
<script src="assets/js/loader.js"></script>