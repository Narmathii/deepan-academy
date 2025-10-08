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
                    <button type="button" class="btn btn-success mb-1 mymodaltoggle">Add
                        Course Content</button><br><br>
                </div>
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <strong class="card-title">Course Content List</strong>
                        </div>
                        <div class="card-body table-responsive">
                            <table id="bootstrap-data-table" class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Content Category</th>
                                        <th>Content Name</th>
                                        <th>PDF</th>
                                        <th>Edit</th>
                                        <th>Delete</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                            $database = new Database();
                                            $conn = $database->getConnection();
                                            $statement = $conn->prepare("SELECT * FROM course_category ccd INNER JOIN course_content cc ON ccd.course_category_id=cc.course_category_id");
                                            $statement->execute();
                                            $result = $statement->fetchAll();
                                            foreach($result as $row) 
                                            {
                                        ?>
                                    <tr>
                                        <td></td>
                                        <td><?php echo $row["course_category_name"] ?></td>
                                        <td><?php echo $row["course_content_name"] ?></td>
                                        <td><a href="<?= $row["pdf"] ?>" target="_blank"><img src="images/pdfview.png" style="height:35px;"></a></td>
                                        <td><a class="contentupdate" data-id="<?php echo $row["course_content_id"] ?>"> <img src="images/edit.png" style="height:20px;"></a></td>

                                        <td><a class="contentdelete" id="<?php echo $row["course_content_id"] ?>"> <img
                                                    src="images/delete.png" style="height:20px;"></a></td>
                                    </tr>
                                    <?php    } 
                                        ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="largeModal" tabindex="-1" role="dialog" aria-labelledby="largeModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="largeModalLabel">Add Course Content</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="contentform">
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="" class="form-control-label">Category</label>
                                    </div>
                                    <div class="col-12 col-md-9">
                                        <select name="category" id="category" onChange="getsubcategory(this.value);"
                                            class="form-control">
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
                                    <div class="col col-md-3"><label for="" class="form-control-label">Sub
                                            Category</label></div>
                                    <div class="col-12 col-md-9">
                                        <select name="sub_category" id="sub_category"
                                            onChange="getsubchildcategory(this.value);" class="form-control">

                                        </select>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="" class="form-control-label">Sub Child
                                            Category</label></div>
                                    <div class="col-12 col-md-9">
                                        <select name="sub_child_category" id="sub_child_category"
                                            onChange="getcoursecategory(this.value);" class="form-control">

                                        </select>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="" class="form-control-label">Course
                                            Category</label></div>
                                    <div class="col-12 col-md-9">
                                        <select name="course_category_id" id="course_category" class="form-control">

                                        </select>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col col-md-3"><label class="form-control-label">Course Content
                                            Name</label></div>
                                    <div class="col-12 col-md-9">
                                        <input type="text" name="course_content_name" id="course_content_name"
                                            placeholder="Enter Course Content Name" class="form-control">
                                    </div>
                                </div>
                                <!-- <div id="loadContent" style="max-height:300px;overflow-y:scroll;"></div> -->
                                <!-- <div class="row form-group">
                                        <div class="col col-md-3"><label for="" class="form-control-label">Course Category Details</label></div>
                                        <div class="col-12 col-md-9">
                                            <select name="course_category_details" id="course_category_details" class="form-control">
                                             
                                            </select>
                                        </div>
                                </div>-->
                                <!-- <div class="row form-group"> -->
                          
                                <!-- <div class="col col-md-3"><label for="" class="form-control-label">Choose
                                            Option</label></div>
                                    <div class="col-12 col-md-9">
                                        <input type="radio" name="option" id="Url" value="0" checked="">&nbsp;URL
                                        <input type="radio" name="option" id="File" value="1">&nbsp;File
                                    </div>
                                </div> -->
                                <!-- <div class="row form-group url" style="display:block;">
                                    <div class="col col-md-3"><label for="" class="form-control-label">URL </label>
                                    </div>
                                    <div class="col-12 col-md-9">
                                        <input type="text" class="form-control" name="URL" id="URL"
                                            placeholder="Enter URL Here"><br>
                                    </div>
                                </div> -->
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="" class="form-control-label">Course File
                                        </label></div>
                                    <div class="col-12 col-md-9">
                                        <input type="file" name="pdf" id="pdf" accept=".pdf,.doc"><br>
                                    </div>
                                </div>

                                <div class="form-group pull-right">
                                    <input type="button" id="CourseContentsSubmit" name="CourseContentsSubmit"
                                        class="btn btn-success ml-1" value="submit">
                                    <input type="button" class="btn btn-default ml-1" data-dismiss="modal"
                                        value="cancel">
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
<script type="text/javascript" src="https://npmcdn.com/pdfjs-dist/build/pdf.js"></script>
<script>
$(document).ready(function() {
    var course_content_id='';
    var mode='';
    $('#CourseContentsSubmit').on("click", function(e) {
       
        
		

        if ($('#category').val() == "") {
            $.confirm({
                icon: 'fa fa-exclamation-triangle',
                title: 'Error',
                content: 'Please Select Category Name',
                theme: 'material',
                closeIcon: true,
                animation: 'scale',
                type: 'red',
                buttons: {
                    ok: function() {},
                    cancel: function() {

                    }
                }
            });
        } else if ($('#sub_category').val() == "") {
            $.confirm({
                icon: 'fa fa-exclamation-triangle',
                title: 'Error',
                content: 'Please Select Sub Category Name',
                theme: 'material',
                closeIcon: true,
                animation: 'scale',
                type: 'red',
                buttons: {
                    ok: function() {},
                    cancel: function() {

                    }
                }
            });


        } else if ($('#sub_child_category').val() == "") {
            $.confirm({
                icon: 'fa fa-exclamation-triangle',
                title: 'Error',
                content: 'Please Select Sub Child Category Name',
                theme: 'material',
                closeIcon: true,
                animation: 'scale',
                type: 'red',
                buttons: {
                    ok: function() {},
                    cancel: function() {

                    }
                }
            });
        } else if ($('#course_category').val() == "") {
            $.confirm({
                icon: 'fa fa-exclamation-triangle',
                title: 'Error',
                content: 'Please Select course Category Name',
                theme: 'material',
                closeIcon: true,
                animation: 'scale',
                type: 'red',
                buttons: {
                    ok: function() {},
                    cancel: function() {

                    }
                }
            });
        } else if ($('#course_content_name').val() == "") {
            $.confirm({
                icon: 'fa fa-exclamation-triangle',
                title: 'Error',
                content: 'Please Fill Content Name',
                theme: 'material',
                closeIcon: true,
                animation: 'scale',
                type: 'red',
                buttons: {
                    ok: function() {},
                    cancel: function() {

                    }
                }
            });
        } 
        else if($('#pdf').val()=="" && mode=="new")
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
        
        else {

            if(mode=="new")
                {
                    insert();
                }
                else
                {
                    // let course_content_id = $(this).attr('data-id');
                    console.log(course_content_id);
                    update(course_content_id);
                }

       
        }

    });

function insert(){
 //console.log(canvas);
 let data = $('#contentform')[0];
        var formData = new FormData(data);
        formData.append('action', 'CourseContentSubmit');
        $.ajax({
                url: "action.php",
                method: "POST",
                cache: false,
                contentType: false,
                processData: false,
                data: formData,
                success: function() {
                        $.confirm({
                            icon: 'fa fa-smile-o',
                            title: 'Success',
                            content: 'Course Content Details Added Successfully',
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
   
        function update(course_content_id)
        {
            let data = $('#contentform')[0];
            let formData = new FormData(data);
            formData.append('course_content_id', course_content_id);
            formData.append('action', 'courseContentUpdate');

            $.ajax({
                url: "action.php",
                method: "POST",
                cache: false,
                contentType: false,
                processData: false,
                data: formData,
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

    function convertURIToImageData(dataURI) {
        // convert base64/URLEncoded data component to raw binary data held in a string
        var byteString;
        if (dataURI.split(',')[0].indexOf('base64') >= 0)
            byteString = atob(dataURI.split(',')[1]);
        else
            byteString = unescape(dataURI.split(',')[1]);

        // separate out the mime component
        var mimeString = dataURI.split(',')[0].split(':')[1].split(';')[0];

        // write the bytes of the string to a typed array
        var ia = new Uint8Array(byteString.length);
        for (var i = 0; i < byteString.length; i++) {
            ia[i] = byteString.charCodeAt(i);
        }

        return new Blob([ia], {
            type: mimeString
        });
    }

     $('.contentupdate').click(function(){
			course_content_id =  $(this).attr('data-id');
            $.ajax({
                url: "action.php",
                method: "POST",
                data: {
                    course_content_id: course_content_id,
                    action: "getCourseContent"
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
                    getcoursecategory(result[0].sub_child_category_id);
                    setTimeout(function(){ $('#sub_category').val(result[0].sub_category_id); },400);	
                    setTimeout(function(){ $('#sub_child_category').val(result[0].sub_child_category_id); },400);	
                    setTimeout(function(){ $('#course_category').val(result[0].course_category_id); },400);				
                    $('#course_content_name').val(result[0].course_content_name);
                }
            });
		});		


        $('.mymodaltoggle').click(function(){
				$('#largeModal').modal({backdrop: true, keyboard: false, show: true});
				$('#largeModal').addClass('show');
				$('.modal-backdrop').addClass('show');	
				mode="new";
		});
		
		$('#largeModal').on('hidden.bs.modal', function () {
			$(this).find('form').trigger('reset');
		});			


    // ************************************** [Delete Function] *********************************************************
    $('.contentdelete').on("click", function() {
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
                ok: function() {
                    $.ajax({
                        url: "action.php",
                        method: "POST",
                        data: {
                            id: sub_category,
                            action: "ContentDelete"
                        },
                        success: function() {
                            location.reload(true);
                        },

                    });
                },
                cancel: function() {

                }
            }
        });



    });




});
</script>
<script type="text/javascript">
window.PDFJS = window.pdfjsLib;

//
// Disable workers to avoid yet another cross-origin issue (workers need the URL of
// the script to be loaded, and dynamically loading a cross-origin script does
// not work)
//
PDFJS.disableWorker = true;

//
// Asynchronous download PDF as an ArrayBuffer
//
var pdf = document.getElementById('fileToUpload');
pdf.onchange = function(ev) {
    if (file = document.getElementById('fileToUpload').files[0]) {
        var div = document.getElementById("loadContent");    
        $('#loadContent').html('');
        fileReader = new FileReader();
        fileReader.onload = function(ev) {
            console.log(ev);
            PDFJS.getDocument(fileReader.result).then(function getPdfHelloWorld(pdf) {
                //
                // Fetch the first page
                //
                //console.log(pdf)
                const go = async function() {
                    let h = 0;
                    for (var pageN = 1; pageN <= pdf.numPages; pageN++) {
                        const page = await pdf.getPage(pageN);
                        console.log(pdf.getPage(pageN));
                        var scale = 2;
                        var viewport = page.getViewport(scale);

                        //
                        // Prepare canvas using PDF page dimensions
                        //
                        //$('canvas').remove();
                        var canvas = document.createElement('canvas');
                        canvas.setAttribute("class", "mypdf");

                        div.appendChild(canvas);
                        var context = canvas.getContext('2d');
                        canvas.height += viewport.height;
                        canvas.width = viewport.width;
                        h += viewport.height;
                        //
                        // Render PDF page into canvas context
                        //
                        var task = page.render({
                            canvasContext: context,
                            viewport: viewport
                        })
                        await task.promise;
                        //  console.log(canvas.toDataURL('image/jpeg')); 
                    }

                    //
                    // Now just add super-glue!
                    //

                };
                go();
            }, function(error) {
                console.log(error);
            });
        };
        fileReader.readAsArrayBuffer(file);
    }
}
/*  $("#download-image").on('click', function() {
    var canvas = document.getElementsByClassName("mypdf");
    var data=[];
    //console.log(canvas);
    for(var i=0;i<canvas.length;i++)
    {
        data[i]=canvas[i].toDataURL();
    }
    console.log(data);
    //$(this).attr('href', data).attr('download', 'page.png');
});*/
</script>
<script>
$("#File").click(function() {
    $(".file").show();
    $(".url").hide();
});
$("#Url").click(function() {
    $(".url").show();
    $(".file").hide();
});
</script>
<script src="assets/js/loader.js"></script>