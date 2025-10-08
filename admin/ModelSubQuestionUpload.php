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
                    <button type="button" class="btn btn-success mb-1 mymodaltoggle">Add Model Sub Question</button><br><br>
                </div>
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <strong class="card-title">Model Question Sub Paper List</strong>
                        </div>
                        <div class="card-body">
                            <table id="bootstrap-data-table" class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th> S.No </th>
                                        <th> Question Category </th>
                                        <th> Question Sub Category </th>
                                        <th> Question Sub Menu Category </th>
                                        <th> Model Question Paper Name </th>
                                        <th> Model Question Sub Paper Name </th>
                                        <th> PDF Link </th>
                                        <th> Edit </th>
                                        <th> Delete </th>                                        
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php   
                                        $database = new Database();
                                        $conn = $database->getConnection();
                                        $statement = $conn->prepare("SELECT * FROM model_question_sub_paper as a 
                                        INNER JOIN question_category as b on a.question_category_id = b.question_category_id
                                        INNER JOIN question_sub_category as c on a.question_sub_category_id = c.question_sub_category_id
                                        INNER JOIN question_sub_menu_category as d on a.question_sub_menu_category_id = d.question_sub_menu_category_id
                                        INNER JOIN model_question_paper as e on a.model_question_id = e.model_question_id ");$statement->execute();
                                        $result = $statement->fetchAll();
                                        foreach($result as $row) 
                                        {
                                    ?>
                                    <tr>
                                        <td></td>
                                        <td><?= $row["question_category_name"] ?></td>
                                        <td><?= $row["question_sub_category_name"] ?></td>
                                        <td><?= $row["question_sub_menu_category_name"] ?></td> 
                                        <td><?= $row["model_question_paper_name"] ?></td> 
                                        <td><?= $row["model_question_sub_paper_name"] ?></td> 
                                        <td><a href="<?= $row["pdf_link"] ?>" target="_blank"><img src="images/pdfview.png" style="height:50px;"></a></td>   

                                        <td>
                                            <a 
                                                class="questionModelUploadEdit" 
                                                model_question_sub_id            ="<?= $row["model_question_sub_id"] ?>" 
                                                question_category_id             ="<?= $row["question_category_id"] ?>" 
                                                question_sub_category_id         ="<?= $row["question_sub_category_id"] ?>"
                                                question_sub_menu_category_id    ="<?= $row["question_sub_menu_category_id"] ?>"
                                                model_question_id	             ="<?= $row["model_question_id"] ?>"
                                                model_question_sub_paper_name	 ="<?= $row["model_question_sub_paper_name"] ?>"
                                            >
                                                <img src="images/edit.png" style="height:20px;">
                                            </a>
                                        </td>
                                        <td>
                                            <a 
                                                class="questionModelUploadDelete" 
                                                model_question_sub_id="<?= $row["model_question_sub_id"] ?>"
                                            >
                                                <img src="images/delete.png" style="height:20px;">
                                            </a>
                                        </td>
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
                            <h5 class="modal-title" id="largeModalLabel">Add Sub Question</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="questionModelForm">

                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="" class="form-control-label">Question Category</label></div>
                                    <div class="col-12 col-md-9">
                                        <select name="question_category_id" id="question_category_id" class="form-control">
                                            <option value="">Choose Question Category Name</option>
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
                                    <div class="col col-md-3"><label for="" class="form-control-label">Question Sub Menu Category</label></div>
                                    <div class="col-12 col-md-9">
                                        <select name="question_sub_menu_category_id" id="question_sub_menu_category_id" class="form-control">
                                            <option value="">Choose Question Sub Menu Category Name</option>
                                            <?php 
                                                $statement = $conn->prepare("SELECT * FROM question_sub_menu_category where flag=1");
                                                $statement->execute();
                                                $result = $statement->fetchAll();
                                                foreach($result as $row) 
                                                { 
                                                    echo '<option class="hideOptions question_sub_menu_category_id '.$row["question_sub_category_id"].'_question_sub_category_id" value="'.$row["question_sub_menu_category_id"].'">' .$row["question_sub_menu_category_name"]. '</option>';
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="" class="form-control-label">Model Question Paper Name</label></div>
                                    <div class="col-12 col-md-9">
                                        <select name="model_question_id" id="model_question_id" class="form-control">
                                            <option value="">Choose Model Question Paper Name</option>
                                            <?php 
                                                $statement = $conn->prepare("SELECT * FROM model_question_paper where flag=1");
                                                $statement->execute();
                                                $result = $statement->fetchAll();
                                                foreach($result as $row) 
                                                { 
                                                    echo '<option class="hideOptions model_question_id '.$row["question_sub_menu_category_id"].'_question_sub_menu_category_id" value="'.$row["model_question_id"].'">' .$row["model_question_paper_name"]. '</option>';
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="" class=" form-control-label">Model Question Sub Paper Name</label></div>
                                    <div class="col-12 col-md-9">
                                        <input type="text" class="form-control" name="model_question_sub_paper_name" id="model_question_sub_paper_name">
                                    </div>
                                </div>

                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="" class=" form-control-label">Pdf Uploade</label></div>
                                    <div class="col-12 col-md-9">
                                        <input type="file" class="form-control"  accept=".pdf,.doc" name="pdf_link" id="pdf_link">
                                    </div>
                                </div>

                                <br>
                                <div class="form-group pull-right">
                                    <input type="button" id="questionFormSubmit" class="btn btn-success ml-1" value="Save">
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

        $('#questionFormSubmit').on("click", function() {

            if($('#question_category_id').val()=="")
            {
                    $.confirm({
                                icon: 'fa fa-exclamation-triangle',
                                title: 'Error',
                                content: 'Please select one question category',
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
                                content: 'Please select one question sub category',
                                theme: 'material',
                                closeIcon: true,
                                animation: 'scale',
                                type: 'red',
                                buttons: {
                        ok: function () {
                        }}
                });			
            }
            else if($('#question_sub_menu_category_id').val()=="")
            {
                $.confirm({
                                icon: 'fa fa-exclamation-triangle',
                                title: 'Error',
                                content: 'Please select one question sub menu category',
                                theme: 'material',
                                closeIcon: true,
                                animation: 'scale',
                                type: 'red',
                                buttons: {
                        ok: function () {
                        }}
                });			
            }
            else if($('#model_question_id').val()=="")
            {
                $.confirm({
                                icon: 'fa fa-exclamation-triangle',
                                title: 'Error',
                                content: 'Please select one model question paper name',
                                theme: 'material',
                                closeIcon: true,
                                animation: 'scale',
                                type: 'red',
                                buttons: {
                        ok: function () {
                        }}
                });			
            }
            else if($('#model_question_sub_paper_name').val()=="")
            {
                $.confirm({
                                icon: 'fa fa-exclamation-triangle',
                                title: 'Error',
                                content: 'Please enter the model question Sub paper name',
                                theme: 'material',
                                closeIcon: true,
                                animation: 'scale',
                                type: 'red',
                                buttons: {
                        ok: function () {
                        }}
                });			
            }
            else if($('#pdf_link').val()=="" && mode=="new")
            {
                $.confirm({
                            icon: 'fa fa-exclamation-triangle',
                            title: 'Error',
                            content: 'Please select a PDF file to upload',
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
            else
            {

                if(mode=="new")
                {
                    insert();
                }
                else
                {
                    let model_question_sub_id = $(this).attr('model_question_sub_id');
                    update(model_question_sub_id);
                }

            }
        });

        function insert()
        {
            let data = $('#questionModelForm')[0];
            let formData = new FormData(data);
            formData.append('action', 'questionSubContentInsert');

            $.ajax({
                url: "action.php",
                method: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function() {
                        $.confirm({
                            icon: 'fa fa-smile-o',
                            title: 'Success',
                            content: 'Question Detail Name Added Successfully',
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

        function update(model_question_sub_id)
        {
            let data = $('#questionModelForm')[0];
            let formData = new FormData(data);
            formData.append('model_question_sub_id', model_question_sub_id);
            formData.append('action', 'questionSubContentUpdate');

            $.ajax({
                url: "action.php",
                method: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function() {
                    $.confirm({
                            icon: 'fa fa-smile-o',
                            title: 'Success',
                            content: 'File Updated Successfully',
                            theme: 'modern',
                            closeIcon: true,
                            animation:'scale',
                            type: 'Green',
                            buttons: {
                                ok: function () {
                                    location.reload(true);
                                }
                            }
                    });
                }
            });
        }

        $('.mymodaltoggle').click(function(){
            mode="new";
            $('#largeModalLabel').html('Add Sub Question');
            $('#largeModal').modal({backdrop: true, keyboard: false, show: true});
            $('#largeModal').addClass('show');
            $('.modal-backdrop').addClass('show');
        })

        $('.questionModelUploadDelete').on("click", function() {
            var model_question_sub_id = $(this).attr('model_question_sub_id');
            $.confirm({
                    icon: 'fa fa-question',
                    title: 'Error',
                    content: 'Do You Want To Delete this question?',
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
                                    'model_question_sub_id'   : model_question_sub_id,
                                    'action'              : "questionSubContentDelete"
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

        $(document).on('change', '#image_url', function() {
            readURL(this);
        });
    
    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#user_uploaded_image').attr('src', e.target.result);
                $('#user_uploaded_image').css("display", "block");
                var tmppath = URL.createObjectURL(input.files[0]);           
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
        $('#question_category_id').on('change',function(){
            let question_category_id = $(this).val();
            $('.question_sub_category_id').hide();
            $('.'+ question_category_id +'_question_category_id').show();
        });

        $('#question_sub_category_id').on('change',function(){
            let question_category_id = $(this).val();
            $('.question_sub_menu_category_id').hide();
            $('.'+ question_category_id +'_question_sub_category_id').show();
        });

        $('#question_sub_menu_category_id').on('change',function(){
            let question_category_id = $(this).val();
            $('.model_question_id').hide();
            $('.'+ question_category_id +'_question_sub_menu_category_id').show();
        });


        $('.questionModelUploadEdit').on("click", function() {
            let model_question_sub_id           =  $(this).attr('model_question_sub_id');
            let question_category_id            =  $(this).attr('question_category_id');
            let question_sub_category_id        =  $(this).attr('question_sub_category_id');
            let question_sub_menu_category_id   =  $(this).attr('question_sub_menu_category_id');
            let model_question_id               =  $(this).attr('model_question_id');
            let model_question_sub_paper_name   =  $(this).attr('model_question_sub_paper_name');

            $('#questionFormSubmit').attr('model_question_sub_id',model_question_sub_id);
            $('#question_category_id').val(question_category_id);
            $('#question_sub_category_id').val(question_sub_category_id);
            $('#question_sub_menu_category_id').val(question_sub_menu_category_id);
            $('#model_question_id').val(model_question_id);
            $('#model_question_sub_paper_name ').val(model_question_sub_paper_name );
            
            mode="update";

            $('#largeModalLabel').html('Edit Question');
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.12/summernote-lite.js"></script>   
<script>
        $('.summernote').summernote({
            placeholder: 'Enter Content Here...',
            tabsize: 2,
            height: 300
        });

</script>
<script src="assets/js/loader.js"></script>