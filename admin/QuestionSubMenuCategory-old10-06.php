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
                    <button type="button" class="btn btn-success mb-1 mymodaltoggle">Add Question Sub Menu Category</button><br><br>
                </div>
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <strong class="card-title">Question Sub Menu Category</strong>
                        </div>
                        <div class="card-body">
                            <table id="bootstrap-data-table" class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Question Category</th>
                                        <th>Question Sub Category</th>
                                        <th>Question Sub Menu Category</th>
                                        <th>Edit</th>
                                        <th>Delete</th>                                        
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php   
                                            $database = new Database();
                                            $conn = $database->getConnection();
                                            $statement = $conn->prepare("   SELECT * FROM question_sub_menu_category as a 
                                                                            INNER JOIN question_category as b on a.question_category_id = b.question_category_id
                                                                            INNER JOIN question_sub_category as c on a.question_sub_category_id = c.question_sub_category_id");
                                          
                                            $statement->execute();
                                            $result = $statement->fetchAll();
                                            foreach($result as $row)
                                            {
                                        ?>
                                    <tr>
                                        <td></td>
                                        <td><?= $row["question_category_name"] ?></td>
                                        <td><?= $row["question_sub_category_name"] ?></td>
                                        <td><?= $row["question_sub_menu_category_name"] ?></td>
                                        <td>
                                            <a 
                                                class="questionSubMenuCategoryEdit" 
                                                question_category_id="<?= $row["question_category_id"] ?>" 
                                                question_sub_category_id="<?= $row["question_sub_category_id"] ?>" 
                                                question_sub_menu_category_name="<?= $row["question_sub_menu_category_name"] ?>"
                                                question_sub_menu_category_id="<?= $row["question_sub_menu_category_id"] ?>"
                                            >
                                                <img src="images/edit.png" style="height:20px;">
                                            </a>
                                        </td>
                                        <td>
                                            <a class="questionnamedelete" question_sub_menu_category_id="<?= $row["question_sub_menu_category_id"] ?>">
                                                <img src="images/delete.png" style="height:20px;">
                                            </a>
                                        </td>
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
                            <h5 class="modal-title" id="largeModalLabel">Add Question Sub Menu Category Details</h5>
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
                                            <option value="">Choose Question Category Name</option>
                                            <?php 
                                                $statement = $conn->prepare("SELECT * FROM question_category");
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

                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="" class="form-control-label">Question Sub Category</label></div>
                                    <div class="col-12 col-md-9">
                                        <select name="question_sub_category_id" id="question_sub_category_id" class="form-control">
                                            <option value="">Choose Question Sub Category Name</option>
                                            <?php 
                                                $statement = $conn->prepare("SELECT * FROM question_sub_category");
                                                $statement->execute();
                                                $result = $statement->fetchAll();
                                                foreach($result as $row) 
                                                { 
                                                    echo '<option class="hideOptions question_sub_category_id '.$row["question_category_id"].'_question_category_id" value="'.$row["question_sub_category_id"].'">' .$row["question_sub_category_name"]. '</option>';
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="row form-group">
                                    <div class="col col-md-3"><label class="form-control-label">Question Sub Menu Category</label></div>
                                    <div class="col-12 col-md-9">
                                        <input type="text" name="question_sub_menu_category_name" id="question_sub_menu_category_name" placeholder="Enter Question Sub Menu Category Name" class="form-control">
                                    </div>
                                </div>
                            
                                <div class="form-group pull-right">
                                    <input type="button" id="questionSubmit" class="btn btn-success ml-1" value="Save">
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
        var question_sub_menu_category_id= "";

        $('#questionSubmit').on("click", function() {
            let question_sub_menu_category_id = $(this).attr('question_sub_menu_category_id');
            if($('#question_category_id').val()=="")
            {
                    $.confirm({
                                icon: 'fa fa-exclamation-triangle',
                                title: 'Error',
                                content: 'Please select question category',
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
            else if($('#question_sub_category_id').val()=="")
            {
                    $.confirm({
                                icon: 'fa fa-exclamation-triangle',
                                title: 'Error',
                                content: 'Please select question sub category',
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
            else if($('#question_sub_menu_category_name').val()=="")
            {
                    $.confirm({
                                icon: 'fa fa-exclamation-triangle',
                                title: 'Error',
                                content: 'Please enter question sub menu category',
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
                    update(question_sub_menu_category_id);
                }
            }
        });

        $('#question_category_id').on('change',function(){
            let question_category_id = $(this).val();
            $('.question_sub_category_id').hide();
            $('.'+ question_category_id +'_question_category_id').show();
        });

        function insert()
        {
           let question_sub_menu_category_name = $('#question_sub_menu_category_name').val();
           let question_category_id = $('#question_category_id').val();
           let question_sub_category_id = $('#question_sub_category_id').val();

            $.ajax({
                url: "action.php",
                method: "POST",
                data: {
                    question_sub_menu_category_name,
                    question_category_id,
                    question_sub_category_id,
                    action: "addQuestionSubMenuCategory"
                },
                success: function() {
                        $.confirm({
                            icon: 'fa fa-smile-o',
                            title: 'Success',
                            content: 'question Name Added Successfully',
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

        function update(question_sub_menu_category_id)
        {
            // console.log('updarte is working.!');
            let question_sub_menu_category_name = $('#question_sub_menu_category_name').val();
            let question_category_id = $('#question_category_id').val();
            let question_sub_category_id = $('#question_sub_category_id').val();

            $.ajax({
                url: "action.php",
                method: "POST",
                data: {
                    question_sub_menu_category_id,
                    question_sub_menu_category_name,
                    question_category_id,
                    question_sub_category_id,
                    action: "updateQuestionSubMenuCategory"
                },
                success: function() {
                    location.reload(true);
                }
            });
        }

        $('.mymodaltoggle').click(function(){
            mode="new";
            $('#largeModalLabel').html('');
            $('#largeModalLabel').html('Add Question Sub Menu Category Details');
            $('#largeModal').modal({backdrop: true, keyboard: false, show: true});
            // $('#largeModal').addClass('show');
            // $('.modal-backdrop').addClass('show');
        });

        $('.questionnamedelete').on("click", function() {
            let question_sub_menu_category_id = $(this).attr('question_sub_menu_category_id');
            $.confirm({
                icon: 'fa fa-question',
                title: 'Alert',
                content: 'Do You Want To Delete This question..!',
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
                                question_sub_menu_category_id,
                                action: "deleteQuestionSubMenuCategory"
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

        $('.questionSubMenuCategoryEdit').on("click", function() {
            let question_category_id =  $(this).attr('question_category_id');
            let question_sub_category_id =  $(this).attr('question_sub_category_id');
            let question_sub_menu_category_name =  $(this).attr('question_sub_menu_category_name');
            let question_sub_menu_category_id =  $(this).attr('question_sub_menu_category_id');

            mode="update";
            $('#largeModalLabel').html('');
            $('#largeModalLabel').html('Edit Question Sub Menu Category Details');

            $('#question_sub_menu_category_name').val(question_sub_menu_category_name);
            $('#question_category_id').val(question_category_id);
            $('#question_sub_category_id').val(question_sub_category_id);
            $('#questionSubmit').attr('question_sub_menu_category_id',question_sub_menu_category_id);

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