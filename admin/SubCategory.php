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
                    <button type="button" class="btn btn-success mb-1 mymodaltoggle">Sub Category</button><br><br>
                </div>
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <strong class="card-title">Sub Category List</strong>
                        </div>
                        <div class="card-body">
                            <table id="bootstrap-data-table" class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Category Name</th>
                                        <th>Sub Category Name</th>
                                        <th>Edit</th>
                                        <th>Delete</th>                                        
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php   
                                            $database = new Database();
                                            $conn = $database->getConnection();
                                            $statement = $conn->prepare("SELECT * FROM sub_category sc INNER JOIN category c ON sc.category_id = c.category_id");
                                            $statement->execute();
                                            $result = $statement->fetchAll();
                                            foreach($result as $row) 
                                            {
                                        ?>
                                    <tr>
                                        <td></td>
                                        <td><?php echo $row["menu_name"] ?></td>
                                        <td><?php echo $row["sub_category_name"] ?></td>
                                        <td><a class="subcategoryupdate" data-id="<?php echo $row["sub_category_id"] ?>" data-toggle="modal" data-target="#largeModal"> <img src="images/edit.png" style="height:20px;"></a></td>
                                        <td><a class="subcategorydelete" id="<?php echo $row["sub_category_id"] ?>"> <img src="images/delete.png" style="height:20px;"></a></td>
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
                            <h5 class="modal-title" id="largeModalLabel">Add Sub Category</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form>
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="" class="form-control-label">Category</label></div>
                                    <div class="col-12 col-md-9">
                                        <select name="category" id="category" class="form-control">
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
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col col-md-3"><label class="form-control-label">Sub Category Name</label></div>
                                    <div class="col-12 col-md-9">
                                        <input type="text" name="sub_category" id="sub_category" placeholder="Enter Category Name" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="" class=" form-control-label">Category Content:</label>
                                    <textarea class="form-control summernote" name="sub_category_content" id="sub_category_content" rows="5"></textarea>
                                </div><br>
                                <div class="form-group pull-right">
                                    <input type="button" id="SubCategorySubmit" name="SubCategorySubmit" class="btn btn-success ml-1" value="Save">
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
        var sub_category_id="";
        $('#SubCategorySubmit').on("click", function() {
        if($('#category').val()=="")
		{
                        $.confirm({
                            icon: 'fa fa-exclamation-triangle',
                            title: 'Error',
                            content: 'Please Select Category Name',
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
        else if($('#sub_category').val()=="")
        {
                        $.confirm({
                            icon: 'fa fa-exclamation-triangle',
                            title: 'Error',
                            content: 'Please Fill Sub Category Name',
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
        else if($('#sub_category_content').val()=="")
        {
                        $.confirm({
                            icon: 'fa fa-exclamation-triangle',
                            title: 'Error',
                            content: 'Please Fill Sub Category Content',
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
           var category    = $('#category').val();
           var SubCategory = $('#sub_category').val();
           var sub_category_content = $('#sub_category_content').val();
            $.ajax({
                url: "action.php",
                method: "POST",
                data: {
                    id: category,
                    Sub_category: SubCategory,
                    sub_category_content: sub_category_content,
                    action: "SubCategoryInsert"
                },
                success: function() {
                        $.confirm({
                            icon: 'fa fa-smile-o',
                            title: 'Success',
                            content: 'Sub Category Added Successfully',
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
            var category    = $('#category').val();
            var SubCategory = $('#sub_category').val();
            var sub_category_content = $('#sub_category_content').val();

            $.ajax({
                url: "action.php",
                method: "POST",
                data: {
					sub_category_id:sub_category_id,
                    category: category,
                    SubCategory: SubCategory,
                    sub_category_content: sub_category_content,
                    action: "SubCategoryUpdate"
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

        $('.subcategorydelete').on("click", function() {
            var sub_category = $(this).attr('id');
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
                    id: sub_category,
                    action: "SubCategoryDelete"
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

    $('.subcategoryupdate').on("click", function() {
            sub_category_id =  $(this).attr('data-id');
            var category_name = $('#category_name').val();
            var sub_category_name = $('#sub_category_name').val();
            var sub_category_content = $('#sub_category_content').val();
            //console.log(category_id);
           // console.log(category_name);
            $.ajax({
                url: "action.php",
                method: "POST",
                data: {
                    sub_category_id: sub_category_id,
                    action: "getDetailsForSubCategoryUpdate"
                },
                success: function(res) {
                    //location.reload(true);
                    var result=$.parseJSON(res);
                    console.log(result);
                    mode="update";
                    $('#largeModal').modal({backdrop: true, keyboard: false, show: true});
                    $('#largeModal').addClass('show');
                    $('.modal-backdrop').addClass('show');
                    //$('#category').html('');
                    //$('#category').append('<option value="">Select Sub Category</option>');
                    $('#category').val(result[0].category_id);
                    $('#sub_category').val(result[0].sub_category_name);
                    $('#sub_category_content').summernote('code', result[0].sub_category_content);

                }
            });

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