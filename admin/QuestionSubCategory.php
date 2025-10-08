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
<!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.12/summernote-lite.css" rel="stylesheet"> -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-bs4.min.css" integrity="sha512-ngQ4IGzHQ3s/Hh8kMyG4FC74wzitukRMIcTOoKT3EyzFZCILOPF0twiXOQn75eDINUfKBYmzYn2AA8DkAk8veQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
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
                    <button type="button" class="btn btn-success mb-1 mymodaltoggle">Add Question Sub Category</button><br><br>
                </div>
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <strong class="card-title">Question Sub Category List</strong>
                        </div>
                        <div class="card-body">
                            <table id="bootstrap-data-table" class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Question Category</th> 
                                        <th>Question Sub Category</th>
                                        <!-- <th>Difficulty Name</th> -->
                                        <th>Edit</th>
                                        <th>Delete</th>                                        
                                    </tr>
                                </thead>
                                <tbody>
                                <!-- INNER JOIN difficulty b  ON a.course_difficulty = b.difficulty_id  -->
                                    <?php   
                                            $database = new Database();
                                            $conn = $database->getConnection();
                                            $statement = $conn->prepare("SELECT * FROM question_sub_category a INNER JOIN question_category c  ON a.question_category_id = c.question_category_id ");$statement->execute();
                                            $result = $statement->fetchAll();
                                            foreach($result as $row) 
                                            {
                                        ?>
                                    <tr>
                                        <td></td>
                                        <td><?= $row["question_category_name"] ?></td>
                                        <!-- <td><?= $row["difficulty"] ?></td> -->
                                        <td><?= $row["question_sub_category_name"] ?></td>
                                        <td><a class="courseedit"   question_category_id="<?= $row["question_category_id"] ?>" question_sub_category_name="<?= $row["question_sub_category_name"] ?>" question_sub_category_id="<?php echo $row["question_sub_category_id"] ?>"><img src="images/edit.png" style="height:20px;"></a></td>
                                        <td><a class="coursenamedelete" id="<?= $row["question_sub_category_id"] ?>"> <img src="images/delete.png" style="height:20px;"></a></td>
                                    </tr>

                                    <?php } ?>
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
                            <h5 class="modal-title" id="largeModalLabel">Add Question Sub Category</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form>
                                <div class="row form-group">
                                <div class="col col-md-3"><label for="" class="form-control-label">Question Category</label></div>
                                    <div class="col-12 col-md-9">
                                        <select name="question_category_id" id="question_category_id" class="form-control">
                                            <option value="">Choose Question Category</option>
                                            <?php 
                                                $statement = $conn->prepare("SELECT * FROM question_category where flag=1");
                                                $statement->execute();
                                                $result = $statement->fetchAll();
                                                foreach($result as $row) 
                                                { 
                                                    echo '<option value="'.$row["question_category_id"].'">' .$row["question_category_name"]. '</option>';
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <!-- <div class="row form-group">
                                <div class="col col-md-3"><label for="" class="form-control-label">Course Difficulty</label></div>
                                    <div class="col-12 col-md-9">
                                        <select name="course_difficulty" id="course_difficulty" class="form-control">
                                            <option value="">Choose Course Difficulty</option>
                                            <option value="1">Foundation</option>
                                            <option value="2">Intermediate</option>
                                            <option value="3">Final</option> 
                                        </select>
                                    </div>
                                </div> -->
                                
                                <!-- <div class="row form-group">
                                    <div class="col col-md-3"><label class="form-control-label">Question Detail Name</label>
                                        </div>
                                    <div class="col-12 col-md-9">
                                        <input type="text" name="question_sub_category_name" id="question_sub_category_name" placeholder="Enter Question Detail Name" class="form-control">
                                    </div>
                                </div> -->
                                <div class="form-group row">
                                    <label for="" class="col-md-3 form-control-label">Question Sub Category</label> 
                                    <div class="col-md-9">
                                        <input class="form-control"  type="text" name="question_sub_category_name" id="question_sub_category_name" placeholder="Enter Sub Question Category">
                                    </div>
                                </div><br>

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
        var question_sub_category_id= "";

        $('#CourseSubmit').on("click", function() {

            let question_sub_category_id = $(this).attr('question_sub_category_id');
            if($('#question_category_id').val()=="")
            {
                    $.confirm({
                                icon: 'fa fa-exclamation-triangle',
                                title: 'Error',
                                content: 'Please Select Question Category',
                                theme: 'material',
                                closeIcon: true,
                                animation: 'scale',
                                type: 'red',
                                buttons: {
                                    ok: function () {
                                    }
                                }
                });			
            }
           
            else if($('#question_sub_category_name').val()=="")
            {
                    $.confirm({
                                icon: 'fa fa-exclamation-triangle',
                                title: 'Error',
                                content: 'Please Enter Sub Question Category',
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
                update(question_sub_category_id);
            }

            }
        });

        function insert()
        {
           let question_category_id = $('#question_category_id').val();
        //    let course_difficulty = $('#course_difficulty').val();
           let question_sub_category_name = $('#question_sub_category_name').val();
            $.ajax({
                url: "action.php",
                method: "POST",
                data: {
                    'question_category_id'         : question_category_id,
                    // 'course_difficulty' : course_difficulty,
                    'question_sub_category_name'   : question_sub_category_name,
                    'action'            : "QuestionSubCategoryInsert"
                },
                success: function() {
                        $.confirm({
                            icon: 'fa fa-smile-o',
                            title: 'Success',
                            content: 'Question Sub Category inserted successfully..!',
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

        function update(question_sub_category_id)
        {
            let question_category_id = $('#question_category_id').val();
            // let course_difficulty = $('#course_difficulty').val();
            let question_sub_category_name = $('#question_sub_category_name').val();
            $.ajax({
                url: "action.php",
                method: "POST",
                data: {
                    'question_sub_category_id': question_sub_category_id,
                    'question_category_id'             : question_category_id,
                    // 'course_difficulty'     : course_difficulty,
                    'question_sub_category_name'       : question_sub_category_name,
                    'action'                : "QuestionSubCategoryUpdate"
                },
                success: function() {
                    $.confirm({
                            icon: 'fa fa-smile-o',
                            title: 'Success',
                            content: 'Question Sub Category updated successfully..!',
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

        $('.mymodaltoggle').click(function(){
            mode="new";
            $('#largeModalLabel').html('');
            $('#largeModalLabel').html('Add Question Sub Category');
            $('#largeModal').modal({backdrop: true, keyboard: false, show: true});
            $('#largeModal').addClass('show');
            $('.modal-backdrop').addClass('show');
        })

        $('.coursenamedelete').on("click", function() {
            var question_sub_category_id = $(this).attr('id');
                  $.confirm({
                            icon: 'fa fa-exclamation',
                            title: 'Delete',
                            content: 'Do You Want To Delete It',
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
                    'question_sub_category_id': question_sub_category_id,
                    'action'                : "QuestionSubCategoryDelete"
                },
                success: function() {

                    location.reload(true);

                }
            });                   
                 },
                 cancel: function () {

                 }}
                        });            
            
        });

        $('.courseedit').on("click", function() {
            
            let question_sub_category_id =  $(this).attr('question_sub_category_id');
            // let course_difficulty =  $(this).attr('course_difficulty');
            let question_category_id =  $(this).attr('question_category_id');
            let question_sub_category_name =  $(this).attr('question_sub_category_name');

            $('#question_sub_category_name').val(question_sub_category_name);
            $('#question_category_id').val(question_category_id);
            // $('#course_difficulty').val(course_difficulty);
            $('#CourseSubmit').attr('question_sub_category_id',question_sub_category_id); 

            mode = "update";
            $('#largeModalLabel').html('');
            $('#largeModalLabel').html('Edit Question Sub Category');
            $('#largeModal').modal({backdrop: true, keyboard: false, show: true});
            $('#largeModal').addClass('show');
            $('.modal-backdrop').addClass('show');
        });
		
		$('.mymodaltoggle').click(function(){
            $('#largeModal').modal({backdrop: true, keyboard: false, show: true});
            $('#largeModal').addClass('show');
            $('.modal-backdrop').addClass('show');			
		});
		
		$('#largeModal').on('hidden.bs.modal', function () {
			$(this).find('form').trigger('reset');
            $(".summernote").summernote("reset");
		});		

    });
</script>
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.12/summernote-lite.js"></script>  -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote.min.js" integrity="sha512-6rE6Bx6fCBpRXG/FWpQmvguMWDLWMQjPycXMr35Zx/HRD9nwySZswkkLksgyQcvrpYMx0FELLJVBvWFtubZhDQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>  
<script>
        $('.summernote').summernote({
            placeholder: 'Enter Content Here...',
            tabsize: 2,
            height: 300
        });

</script>
<script src="assets/js/loader.js"></script>