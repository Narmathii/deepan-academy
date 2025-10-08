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
<style>
tr td:first-child:before {
    /* counter-increment: Count-Value; */
    content: none;
}
</style>
<link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.12/summernote-lite.css" rel="stylesheet">

<?php include_once  "include/dbconnection.php" ?>
<?php 
    $database = new Database();
    $conn = $database->getConnection();
?>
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
                    <button type="button" class="btn btn-success mb-1 mymodaltoggle">Add Question Sub Menu
                        Category</button><br><br>
                </div>
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <strong class="card-title">Question Sub Menu Category</strong>
                        </div>
                        <div class="card-body">
                            <table id="question-submenu-data-table" class="table table-striped table-bordered">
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
                            <h5 class="modal-title" id="largeModalLabel">Add Question Sub Menu Category Details</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form>

                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="" class="form-control-label">Question
                                            Category</label></div>
                                    <div class="col-12 col-md-9">
                                        <select name="question_category_id" id="question_category_id"
                                            class="form-control">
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
                                    <div class="col col-md-3"><label for="" class="form-control-label">Question Sub
                                            Category</label></div>
                                    <div class="col-12 col-md-9">
                                        <select name="question_sub_category_id" id="question_sub_category_id"
                                            class="form-control">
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
                                    <div class="col col-md-3"><label class="form-control-label">Question Sub Menu
                                            Category</label></div>
                                    <div class="col-12 col-md-9">
                                        <input type="text" name="question_sub_menu_category_name"
                                            id="question_sub_menu_category_name"
                                            placeholder="Enter Question Sub Menu Category Name" class="form-control">
                                    </div>
                                </div>

                                <div class="form-group pull-right">
                                    <input type="button" id="questionSubmit" class="btn btn-success ml-1" value="Save">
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

<script src="./custom/QuestionSubMenuCategory.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.12/summernote-lite.js"></script>
<script>
$('.summernote').summernote({
    placeholder: 'Enter Content Here...',
    tabsize: 2,
    height: 300
});
</script>
<script src="assets/js/loader.js"></script>