<?php include_once  "include/dbconnection.php" ?>

<?php 

if(!empty($_POST["category_id"])) 
{
$database = new Database();
$conn = $database->getConnection();
$id=intval($_POST['category_id']);
$statement = $conn->prepare("SELECT * FROM sub_category WHERE category_id=$id");
$statement->execute();
$result = $statement->fetchAll();

?>
<option value="">Select Sub Category</option>
<?php
foreach ($result as $row) 
{
?>
<option value="<?php echo $row["sub_category_id"] ?>"><?php echo $row['sub_category_name'] ?></option>
<?php 
}
}
$conn=null;
?>

<?php 

if(!empty($_POST["sub_category_id"])) 
{
$database = new Database();
$conn = $database->getConnection();
$id=intval($_POST['sub_category_id']);
$statement = $conn->prepare("SELECT * FROM sub_child_category WHERE sub_category_id=$id");
$statement->execute();
$result = $statement->fetchAll();

?>
<option value="">Select Sub Child Category</option>
<?php
foreach ($result as $row) 
{
?>
<option value="<?php echo $row["sub_child_category_id"] ?>"><?php echo $row['sub_child_category_name'] ?></option>
<?php 
}
}
$conn=null;
?>

<?php 

if(!empty($_POST["course_category_id"])) 
{
$database = new Database();
$conn = $database->getConnection();
$id=intval($_POST['course_category_id']);
$statement = $conn->prepare("SELECT * FROM course_category WHERE sub_child_category_id=$id");
$statement->execute();
$result = $statement->fetchAll();

?>
<option value="">Select Course Category</option>
<?php
foreach ($result as $row) 
{
?>
<option value="<?php echo $row["course_category_id"] ?>"><?php echo $row['course_category_name'] ?></option>
<?php 
}
}
$conn=null;
?>

<?php 

if(!empty($_POST["course_category_details_id"])) 
{
$database = new Database();
$conn = $database->getConnection();
$id=intval($_POST['course_category_details_id']);
$statement = $conn->prepare("SELECT * FROM course_category_details WHERE course_category_id=$id");
$statement->execute();
$result = $statement->fetchAll();

?>
<option value="">Select Course Category Details</option>
<?php
foreach ($result as $row) 
{
?>
<option value="<?php echo $row["course_category_details_id"] ?>"><?php echo $row['course_category_details_name'] ?></option>
<?php 
}
}
$conn=null;
?>