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
                    <button type="button" class="btn btn-success mb-1 mymodaltoggle">Category</button><br><br>
                                     
                </div>
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <strong class="card-title">Category List</strong>
                        </div>
                        <div class="card-body">
                            <table id="bootstrap-data-table" class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Category Name</th>
                                        <!-- <th>Content</th> -->
                                        <th>Edit</th>
                                        <th>Delete</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                            $database = new Database();
                                            $conn = $database->getConnection();
                                            $statement = $conn->prepare("SELECT * FROM category");
                                            $statement->execute();
                                            $result = $statement->fetchAll();
                                            foreach($result as $row) 
                                            {
                                        ?>
                                    <tr>
                                        <td></td>
                                        <td><?php echo $row["menu_name"] ?></td>
                                        <!-- <td><?php echo $row["category_content"] ?></td> -->
                                        <td><a class="categoryupdate" data-id="<?php echo $row["category_id"] ?>" data-toggle="modal" data-target="#largeModal"> <img src="images/edit.png" style="height:20px;"></a></td>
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
                            <h5 class="modal-title" id="largeModalLabel">Category</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body">
                        <form>
                            <div class="form-group">
                                <label for="" class=" form-control-label">Category Name:</label>
                                <input type="text" id="MainCategory" name="MainCategory" placeholder="Enter Category Name" class="form-control"><br>
                            </div>
                            <div class="form-group">
                                <label for="" class=" form-control-label">Category Content:</label>
                                <textarea class="form-control summernote" name="category_content" id="category_content" rows="5"></textarea>
                            </div>
                            <div class="form-group pull-right">
                                <input type="button" id="CategorySubmit" name="CategorySubmit" class="btn btn-success ml-1  example-the-3" value="Save">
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
        var category_id="";
        $('#CategorySubmit').on("click", function() {
        //console.log($('#MainCategory').val());
        if($('#MainCategory').val()=="")
        {
            $.confirm({
                icon: 'fa fa-exclamation-triangle',
                title: 'Error',
                content: 'Please Fill Category Name',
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
        else if($('#category_content').val()=="")
        {
            $.confirm({
                icon: 'fa fa-exclamation-triangle',
                title: 'Error',
                content: 'Please Fill Category Content',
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
            update();
          }

        }

        });

        function insert()
        {
            var MainCategory    = $('#MainCategory').val();
            var category_content    = $('#category_content').val();
            $.ajax({
                url: "action.php",
                method: "POST",
                data: {
                    MainCategory: MainCategory,
                    category_content: category_content,
                    action: "MainCategorySubmit"
                },
                success: function() {
                        $.confirm({
                            icon: 'fa fa-smile-o',
                            title: 'Success',
                            content: 'Category Added Successfully',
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

        function update()
        {
            var MainCategory  = $('#MainCategory').val();
            var category_content  = $('#category_content').val();

            $.ajax({
                url: "action.php",
                method: "POST",
                data: {
                    category_id: category_id,
                    MainCategory: MainCategory,
                    category_content: category_content,
                    action: "MainCategoryUpdate"
                },
                success: function() {
                    location.reload(true);
                }
            });
        }        

        $('.mymodaltoggle').click(function(){
            mode="new";
                $('#largeModal').modal({backdrop: true, keyboard: false, show: true});
                $('#largeModal').addClass('show');
                $('.modal-backdrop').addClass('show');
          
        })

        $('.categorydelete').on("click", function() {
            var category = $(this).attr('id');
                     $.confirm({
                            icon: 'fa fa-question',
                            title: 'Error',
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
                    id: category,
                    action: "CategoryDelete"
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

        $('.categoryupdate').on("click", function() {
            category_id =  $(this).attr('data-id');
            var category_name = $('#category_name').val();
            $.ajax({
                url: "action.php",
                method: "POST",
                data: {
                    category_id: category_id,
                    action: "getDetailsForCategoryUpdate"
                },
                success: function(res) {
                    //location.reload(true);
                    var result=$.parseJSON(res);
                    console.log(result);
                    mode="update";
                    $('#largeModal').modal({backdrop: true, keyboard: false, show: true});
                    $('#largeModal').addClass('show');
                    $('.modal-backdrop').addClass('show');
                    $('#MainCategory').val(result[0].menu_name);
                    $('#category_content').summernote('code', result[0].category_content);
                }
            });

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