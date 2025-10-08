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
                    <button type="button" class="btn btn-success mb-1 subchildcategorynew">Add Course Category</button><br><br>
                </div>
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <strong class="card-title">Course Category List</strong>
                        </div>
                        <div class="card-body">
                            <table id="bootstrap-data-table" class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Sub Child Category Name</th>
                                        <th>Course Category Name</th>
                                        <th>Edit</th>
                                        <th>Delete</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                            $database = new Database();
                                            $conn = $database->getConnection();
                                            $statement = $conn->prepare("SELECT * FROM course_category cc INNER JOIN sub_child_category scc ON cc.sub_child_category_id = scc.sub_child_category_id");
                                            $statement->execute();
                                            $result = $statement->fetchAll();
                                            foreach($result as $row) 
                                            {
                                        ?>
                                    <tr>
                                        <td></td>
                                        <td><?php echo $row["sub_child_category_name"] ?></td>
                                        <td><?php echo $row["course_category_name"] ?></td>
                                        <td><a class="subchildcategoryupdate" data-id="<?php echo $row["course_category_id"] ?>" > <img src="images/edit.png" style="height:20px;"></a></td>
                                        <td><a class="subchildcategorydelete" id="<?php echo $row["course_category_id"] ?>"> <img src="images/delete.png" style="height:20px;"></a></td>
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
                            <h5 class="modal-title" id="largeModalLabel">Add Course Category</h5>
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
                                            <select name="sub_child_category" id="sub_child_category" class="form-control">
                                             
                                            </select>
                                        </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="" class=" form-control-label">Course Category Name:</label></div>
                                    <div class="col-12 col-md-9"><input type="text" name="course_category_name" id="course_category_name" placeholder="Enter Course Category Name" class="form-control"></div><br>
                                </div>
                                <div class="form-group pull-right">
                                    <input type="button" id="CourseCategorySubmit" name="CourseCategorySubmit" class="btn btn-success ml-1" value="submit">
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
		var course_category_id='';
		var mode='';
        $('#CourseCategorySubmit').on("click", function() {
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
			else if($('#sub_child_category_name').val()=="")
			{
								$.confirm({
								icon: 'fa fa-exclamation-triangle',
								title: 'Error',
								content: 'Please Fill Name',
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
            var Sub_child_category    = $('#sub_child_category').val();
            var Course_Category = $('#course_category_name').val();
            $.ajax({
                url: "action.php",
                method: "POST",
                data: {
                    id: Sub_child_category,
                    Course_Category: Course_Category,
                    action: "CourseCategorySubmit"
                },
                success: function() {
                    location.reload(true);
                }
            });			
		}
		
		function update()
		{
            var Sub_child_category    = $('#sub_child_category').val();
            var Course_Category = $('#course_category_name').val();
            $.ajax({
                url: "action.php",
                method: "POST",
                data: {
					course_category_id:course_category_id,
                    sub_child_category_id: Sub_child_category,
                    course_category_name: Course_Category,
                    action: "CourseCategoryUpdate"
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

        $('.subchildcategorydelete').on("click", function() {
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
                    action: "CourseCategoryDelete"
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
		
		$('.subchildcategorynew').click(function(){
				$('#largeModal').modal({backdrop: true, keyboard: false, show: true});
				$('#largeModal').addClass('show');
				$('.modal-backdrop').addClass('show');	
				mode="new";
		});
		
		$('#largeModal').on('hidden.bs.modal', function () {
			$(this).find('form').trigger('reset');
		});	

		$('.subchildcategoryupdate').click(function(){
			course_category_id =  $(this).attr('data-id');
            $.ajax({
                url: "action.php",
                method: "POST",
                data: {
                    course_category_id: course_category_id,
                    action: "getDetailsForCourseCategoryUpdate"
                },
                success: function(res) {
                    //location.reload(true);
                    var result=$.parseJSON(res);
                    console.log(result);
                    mode="update";
                    $('#largeModal').modal({backdrop: true, keyboard: false, show: true});
                    $('#largeModal').addClass('show');
                    $('.modal-backdrop').addClass('show');
					$('#category').val(result[0].category_id);					
					getsubcategory(result[0].category_id);
					getsubchildcategory(result[0].sub_category_id);
					setTimeout(function(){ $('#sub_category').val(result[0].sub_category_id); }, 400);	
					setTimeout(function(){ $('#sub_child_category').val(result[0].sub_child_category_id); }, 400);					
					$('#course_category_name').val(result[0].course_category_name);
                }
            });
		});		

    });
</script>
<script src="assets/js/loader.js"></script>