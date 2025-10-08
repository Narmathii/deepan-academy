<?php
include_once "include/dbconnection.php";
$action = isset( $_REQUEST['action'] ) ? $_REQUEST['action'] : "";
$action(); 

function MainCategorySubmit()
{	

	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
        
        $MainCategory = $_POST["MainCategory"];
        $category_content = $_POST["category_content"];

		$query ="INSERT INTO category (menu_name, category_content) VALUES ('$MainCategory', '$category_content')";
		$statement = $conn->prepare($query);
        $statement->execute();
        $conn = null;   
	
	}
	catch (PDOException $e) {
		echo $e->errorMessage();
	}
}

function SubCategoryInsert()
{	

	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
        
        $id = $_POST["id"];
        $category = $_POST["Sub_category"];
        $sub_category_content = $_POST["sub_category_content"];

		$query ="INSERT INTO sub_category (category_id, sub_category_name, sub_category_content) VALUES ('$id','$category', '$sub_category_content')";
		$statement = $conn->prepare($query);
        $statement->execute();
        $conn = null;   
	
	}
	catch (PDOException $e) {
		echo $e->errorMessage();
	}
}

function SubMenuCategorySubmit()
{	

	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
        
        $id = $_POST["id"];
        $sub_category = $_POST["Sub_child_category"];

		$query ="INSERT INTO sub_child_category (sub_category_id, sub_child_category_name) VALUES ('$id','$sub_category')";
		$statement = $conn->prepare($query);
        $statement->execute();
        $conn = null;   
	
	}
	catch (PDOException $e) {
		echo $e->errorMessage();
	}
}

function CourseCategorySubmit()
{	

	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
        
        $id = $_POST["id"];
        $course_category = $_POST["Course_Category"];

		$query ="INSERT INTO course_category (sub_child_category_id, course_category_name) VALUES ('$id','$course_category')";
		$statement = $conn->prepare($query);
        $statement->execute();
        $conn = null;   
	
	}
	catch (PDOException $e) {
		echo $e->errorMessage();
	}
}

function CourseCategoryDetailsSubmit()
{	

	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
        
        $id = $_POST["id"];
        $course_category_details = $_POST["Course_Category_Details"];

		$query ="INSERT INTO course_category_details (course_category_id, course_category_details_name) VALUES ('$id','$course_category_details')";
		$statement = $conn->prepare($query);
        $statement->execute();
        $conn = null;   
	
	}
	catch (PDOException $e) {
		echo $e->errorMessage();
	}
}

function CourseURLSubmit()
{	

	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
        
        $id = $_POST["id"];
        $Course_Content_Name = $_POST["Course_Content_Name"];
        $URL = $_POST["URL"];

		$query ="INSERT INTO course_content (course_category_id, course_content_name, folderName) VALUES ('$id','$Course_Content_Name', '$URL')";
		$statement = $conn->prepare($query);
        $statement->execute();
        $conn = null;   
	
	}
	catch (PDOException $e) {
		echo $e->errorMessage();
	}
}

function CourseContentsSubmit()
{	

	try
	{  //Database Coonection
		$total = count($_FILES['file']['name']);
		$database = new Database();
        $conn = $database->getConnection();
        define('UPLOAD_DIR', 'Materials/');
        $id = $_POST["id"];
       // $course_content = $_POST["Course_Content"];		
        $course_content_name = $_POST["Course_Content_Name"];		
		//print_r($course_content);
		$image_base64 ="";
		$folder = time();
		mkdir (UPLOAD_DIR.$folder, 0755);
		for( $i=0 ; $i < $total ; $i++ ) {
		   // $data = base64_decode($_FILES['file'][$i]);
			move_uploaded_file($_FILES['file']['tmp_name'][$i], 'Materials/'.$folder.'/'.$_FILES['file']['name'][$i]);
		   //file_put_contents('Materials/'.$_FILES['file']['name'][$i], $data);
		}		
		/*for($i=0;$i<sizeof($course_content);$i++)
		{

			$data = $course_content[$i];
			$data = str_replace('data:image/png;base64,', '', $data);
			$data = str_replace('=', '', $data);			
			//$image_base64 = $image_base64.$data;
			$image_base64Org = base64_decode($data);
			$file = UPLOAD_DIR .$folder."/". $i . '.png';
			file_put_contents($file, $image_base64Org);	

				
		}*/	
		$query ="INSERT INTO course_content (course_category_id,course_content_name,folderName,pageCount) VALUES ('$id','$course_content_name','$folder',$i)";
		$statement = $conn->prepare($query);
        $statement->execute();
        $conn = null;  


	// Loop through each file
	
	}
	catch (PDOException $e) {
		echo $e->errorMessage();
	}

}

function CategoryDelete()
{	

	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
        
        $id = $_POST["id"];
		$query ="DELETE FROM category WHERE category_id= '$id' ";
		$statement = $conn->prepare($query);
        $statement->execute();
        $conn = null;   
	
	}
	catch (PDOException $e) {
		echo $e->errorMessage();
	}
}

function getDetailsForCategoryUpdate()
{	

	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
        $category_id = $_POST["category_id"];
      //  $category_name = $_POST["category_name"];
		$query ="select * from category WHERE category_id = '$category_id' ";
		$statement = $conn->prepare($query);
        $statement->execute();
        $result=$statement->fetchAll();
        $conn = null;   
        echo json_encode($result);
	
	}
	catch (PDOException $e) {
		echo $e->errorMessage();
	}
}

function MainCategoryUpdate()
{	

	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
        $category_id = $_POST["category_id"];
        $category_name = $_POST["MainCategory"];
        $category_content = $_POST["category_content"];
		$query ="UPDATE category SET menu_name= '$category_name', category_content= '$category_content' WHERE category_id = '$category_id' ";
		$statement = $conn->prepare($query);
        $statement->execute();
        $result["status"]=0;
        $conn = null;   
        echo json_encode($result);
	
	}
	catch (PDOException $e) {
		$result["status"]=1;
		echo json_encode($result);
	}
}

function SubCategoryDelete()
{	

	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
        
        $id = $_POST["id"];
		$query ="DELETE FROM sub_category WHERE sub_category_id= '$id' ";
		$statement = $conn->prepare($query);
        $statement->execute();
        $conn = null;   
	
	}
	catch (PDOException $e) {
		echo $e->errorMessage();
	}
}

function getDetailsForSubCategoryUpdate()
{	

	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
        $sub_category_id = $_POST["sub_category_id"];
      //  $category_name = $_POST["category_name"];
		$query ="select * from category c Inner Join sub_category sc on sc.category_id=c.category_id WHERE sub_category_id = '$sub_category_id' ";
		$statement = $conn->prepare($query);
        $statement->execute();
        $result=$statement->fetchAll();
        $conn = null;   
        echo json_encode($result);
	
	}
	catch (PDOException $e) {
		echo $e->errorMessage();
	}
}

function SubCategoryUpdate()
{	

	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
        $sub_category_id = $_POST["sub_category_id"];
        $category = $_POST["category"];
        $SubCategory = $_POST["SubCategory"];
        $sub_category_content = $_POST["sub_category_content"];
		$query ="UPDATE sub_category SET category_id = '$category' , sub_category_name = '$SubCategory', sub_category_content = '$sub_category_content' WHERE sub_category_id = '$sub_category_id' ";
		$statement = $conn->prepare($query);
        $statement->execute();
        $result["status"]=0;
        $conn = null;   
        echo json_encode($result);
	
	}
	catch (PDOException $e) {
		$result["status"]=1;
		echo json_encode($result);
	}
}

function getDetailsForSubChildCategoryUpdate()
{
	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
        $sub_child_category_id = $_POST["sub_child_category_id"];
      //  $category_name = $_POST["category_name"];
		$query ="select scc.*,c.category_id from sub_child_category scc 
		Inner Join sub_category sc on sc.sub_category_id=scc.sub_category_id
		inner join category c on c.category_id = sc.category_id
		WHERE scc.sub_child_category_id = '$sub_child_category_id' ";
		$statement = $conn->prepare($query);
        $statement->execute();
        $result=$statement->fetchAll();
        $conn = null;   
        echo json_encode($result);
	
	}
	catch (PDOException $e) {
		echo $e->errorMessage();
	}	
}

function SubMenuCategoryUpdate()
{
	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
        $sub_category_id = $_POST["sub_category_id"];
        $sub_child_category_name = $_POST["sub_child_category_name"];
        $sub_child_category_id = $_POST["sub_child_category_id"];
		$query ="UPDATE sub_child_category SET sub_category_id = '$sub_category_id' , sub_child_category_name = '$sub_child_category_name' WHERE sub_child_category_id = '$sub_child_category_id' ";
		$statement = $conn->prepare($query);
        $statement->execute();
        $result["status"]=0;
        $conn = null;   
        echo json_encode($result);
	
	}
	catch (PDOException $e) {
		$result["status"]=1;
		echo json_encode($result);
	}	
}

function getDetailsForSubChildCategoryDelete()
{
	
	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
        
        $id = $_POST["id"];
		$query ="DELETE FROM sub_child_category WHERE sub_child_category_id= '$id' ";
		$statement = $conn->prepare($query);
        $statement->execute();
        $conn = null;   
	
	}
	catch (PDOException $e) {
		echo $e->errorMessage();
	}
	
}

function getDetailsForCourseCategoryUpdate()
{
	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
        $course_category_id = $_POST["course_category_id"];
      //  $category_name = $_POST["category_name"];
		$query ="select cc.*,c.category_id,sc.sub_category_id from course_category cc
		inner join sub_child_category scc on scc.sub_child_category_id = cc.sub_child_category_id 
		Inner Join sub_category sc on sc.sub_category_id=scc.sub_category_id
		inner join category c on c.category_id = sc.category_id
		WHERE cc.course_category_id = '$course_category_id' ";
		$statement = $conn->prepare($query);
        $statement->execute();
        $result=$statement->fetchAll();
        $conn = null;   
        echo json_encode($result);
	
	}
	catch (PDOException $e) {
		echo $e->errorMessage();
	}		
}

function CourseCategoryUpdate()
{
	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
        $course_category_id = $_POST["course_category_id"];
        $sub_child_category_id = $_POST["sub_child_category_id"];
        $course_category_name = $_POST["course_category_name"];
		$query ="UPDATE course_category SET sub_child_category_id = '$sub_child_category_id' , course_category_name = '$course_category_name' WHERE course_category_id = '$course_category_id' ";
		$statement = $conn->prepare($query);
        $statement->execute();
        $result["status"]=0;
        $conn = null;   
        echo json_encode($result);
	
	}
	catch (PDOException $e) {
		$result["status"]=1;
		echo json_encode($result);
	}	
}

function CourseCategoryDelete()
{
	
	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
        
        $id = $_POST["id"];
		$query ="DELETE FROM course_category WHERE course_category_id= '$id' ";
		$statement = $conn->prepare($query);
        $statement->execute();
        $conn = null;   
	
	}
	catch (PDOException $e) {
		echo $e->errorMessage();
	}
	
}

function CourseContentSubmit()
{	

	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
        $data = $_POST;
		
		unset($data['action']);
		if(!empty($_FILES['pdf']['name']))
		{
			$target_dir = "uploads/contentpdf/";
			$target_file = $target_dir .basename($_FILES["pdf"]["name"]);
			move_uploaded_file($_FILES["pdf"]["tmp_name"], $target_file);
			$data['pdf'] = 'https://deeppanacademy.com/admin/'.$target_file;
		}else{
			unset($data['pdf']);
		}
		// echo '<pre>';
		// print_r($data['pdf']);
		// exit;
		$query ="INSERT INTO course_content (course_category_id,course_content_name,pdf) VALUES ('".$data['course_category_id']."','".$data['course_content_name']."','".$data['pdf']."')";
		$statement = $conn->prepare($query);
        $statement->execute();
        $conn = null;  

// echo '<pre>';
// 		print_r($query);
// 		exit;
	// Loop through each file
	
	}
	catch (PDOException $e) {
		echo $e->errorMessage();
	}

}



function courseContentUpdate()
{	
	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
		$data = $_POST;
		// echo'<pre>';
		// print_r($data);
		// exit;
		$course_category_id = $_POST['course_category_id'];
		$course_content_name = $_POST['course_content_name'];
		$course_content_id = $_POST['course_content_id'];

		if(!empty($_FILES['pdf']['name']))
		{
			$target_dir = "uploads/contentpdf/";
			$target_file = $target_dir . basename($_FILES["pdf"]["name"]);
			move_uploaded_file($_FILES["pdf"]["tmp_name"], $target_file);
			$pdf = 'https://deeppanacademy.com/admin/'.$target_file;
// 			$pdf_link = 'http://localhost/project/deepanAcadamy/admin/'.$target_file;

			$query ="UPDATE course_content SET course_category_id = '".$course_category_id."',pdf = '".$pdf."', course_content_name = '".$course_content_name."' WHERE course_content_id = '".$course_content_id."'";
		}else{
			$query ="UPDATE course_content SET course_category_id = '".$course_category_id."',pdf = '".$pdf."', course_content_name = '".$course_content_name."' WHERE course_content_id = '".$course_content_id."'";
		}

		$statement = $conn->prepare($query);
        $statement->execute();
        $result["status"]=0;
        $conn = null;   
        echo json_encode($result);
	
	}
	catch (PDOException $e) {
		$result["status"]=1;
		echo json_encode($result);
	}
}

function getCourseContent()
{
	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
        $course_content_id = $_POST["course_content_id"];
      //  $category_name = $_POST["category_name"];
		$query ="select cc.*,c.category_id,sc.sub_category_id,scc.sub_child_category_id from course_content cc

		inner join course_category ccy on ccy.course_category_id = cc.course_category_id 

		inner join sub_child_category scc on scc.sub_child_category_id = ccy.sub_child_category_id 

		inner Join sub_category sc on sc.sub_category_id=scc.sub_category_id

		inner join category c on c.category_id = sc.category_id

		WHERE cc.course_content_id = '$course_content_id'";

		$statement = $conn->prepare($query);
        $statement->execute();
        $result=$statement->fetchAll();
        $conn = null; 
		
		
		// echo '<pre>';
		// print_r($result);
		// exit;
        echo json_encode($result);

		
	
	}
	catch (PDOException $e) {
		echo $e->errorMessage();
	}		
}


function ContentDelete()
{
	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
        
        $id = $_POST["id"];
		//echo "hi";
		$query ="select folderName FROM course_content WHERE course_content_id= '$id'  ";
		$statement = $conn->prepare($query);
        $statement->execute();
        $result=$statement->fetch();		
		recursiveRemove("Materials/".$result["folderName"]."/");
		$query ="DELETE FROM course_content WHERE course_content_id= '$id' ";
		$statement = $conn->prepare($query);
        $statement->execute();
        $conn = null;   
	
	}
	catch (PDOException $e) {
		echo $e->errorMessage();
	}	
}


function recursiveRemove($dir) {
    $structure = glob(rtrim($dir, "/").'/*');
    if (is_array($structure)) {
        foreach($structure as $file) {
            if (is_dir($file)) recursiveRemove($file);
            elseif (is_file($file)) unlink($file);
        }
    }
    rmdir($dir);
}


// ************************************ Question ***********************************************************

function CourseNameInsert()
{	

	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
        
        $CourseName = $_POST["CourseName"];

     	$query ="INSERT INTO course_information (course_name) VALUES ('$CourseName')";
		$statement = $conn->prepare($query);
        $statement->execute();
        $conn = null;   
	
	}
	catch (PDOException $e) {
		echo $e->errorMessage();
	}
}
function CourseNameUpdate()
{	
	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
        $course_name = $_POST["course_name"];
		$course_id = $_POST["course_id"];
		$query ="UPDATE course_information SET course_name = '".$course_name."' WHERE course_id= '".$course_id."' ";
		$statement = $conn->prepare($query);
        $statement->execute();
        $result["status"]=0;
        $conn = null;   
        echo json_encode($result);
	
	}
	catch (PDOException $e) {
		$result["status"]=1;
		echo json_encode($result);
	}
}
function CourseNameDelete()
{	

	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
        
        $id = $_POST["id"];
		$query ="DELETE FROM course_information WHERE course_id= '$id'";
		$statement = $conn->prepare($query);
        $statement->execute();
        $conn = null;   
	
	}
	catch (PDOException $e) {
		echo $e->errorMessage();
	}
}

// ******************************************QuestionChartered********************************************************

function QuestionCharteredInsert()
{	

	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
        
        $id = $_POST["id"];
		$question_chartered_name = $_POST["question_chartered_name"];
		$course_id = $_POST["CourseName"];
     	$query ="INSERT INTO course_chartered (course_id,question_chartered_name) VALUES ('$course_id','$question_chartered_name')";
		$statement = $conn->prepare($query);
        $statement->execute();
        $conn = null;   
	
	}
	catch (PDOException $e) {
		echo $e->errorMessage();
	}
}
function QuestionCharteredUpdate()
{	
	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
		$question_chartered_id = $_POST["question_chartered_id"];
        $question_chartered_name = $_POST["question_chartered_name"];
		$course_id = $_POST["course_id"];
		$query ="UPDATE course_chartered SET question_chartered_name = '$question_chartered_name', course_id='$course_id' WHERE question_chartered_id= '".$question_chartered_id."' ";
		$statement = $conn->prepare($query);
        $statement->execute();
        $result["status"]=0;
        $conn = null;   
        echo json_encode($result);
	
	}
	catch (PDOException $e) {
		$result["status"]=1;
		echo json_encode($result);
	}
}
function QuestionCharteredDelete()
{	

	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
        $question_chartered_id= $_POST["question_chartered_id"];
		$query ="DELETE FROM course_chartered WHERE question_chartered_id= '$question_chartered_id'";
		$statement = $conn->prepare($query);
        $statement->execute();
        $conn = null;   
	
	}
	catch (PDOException $e) {
		echo $e->errorMessage();
	}
}

// ******************************** Question Difficulty **************************************************
function questionDifficultyInsert()
{	

	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
		$data = $_POST;
     	$query ="INSERT INTO question_difficulty (course_id,course_difficulty,difficulty_name) VALUES ('".$data['course_id']."','".$data['course_difficulty']."','".$data['difficulty_name']."')";
		$statement = $conn->prepare($query);
        $statement->execute();
        $conn = null;   
	
	}
	catch (PDOException $e) {
		echo $e->errorMessage();
	}
}
function questionDifficultyUpdate()
{	
	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
		$data = $_POST;
		$query ="UPDATE question_difficulty SET course_id = '".$data['course_id']."', course_difficulty = '".$data['course_difficulty']."', difficulty_name = '".$data['difficulty_name']."' WHERE question_difficulty_id = '".$data['question_difficulty_id']."'";
		// print_r($course_id);
		// exit;
		$statement = $conn->prepare($query);
        $statement->execute();
        $result["status"]=0;
        $conn = null;   
        echo json_encode($result);
	
	}
	catch (PDOException $e) {
		$result["status"]=1;
		echo json_encode($result);
	}
}
function questionDifficultyDelete()
{	

	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
        $question_difficulty_id= $_POST["question_difficulty_id"];
		$query ="DELETE FROM question_difficulty WHERE question_difficulty_id= '$question_difficulty_id'";
		$statement = $conn->prepare($query);
        $statement->execute();
        $conn = null;   
	
	}
	catch (PDOException $e) {
		echo $e->errorMessage();
	}
}

// ********************** Question Content **************************************
function questionContentInsert()
{	

	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
        $data = $_POST;
		
     	$query ="INSERT INTO model_question_paper (question_category_id, question_sub_category_id, question_sub_menu_category_id, model_question_paper_name) VALUES ('".$data['question_category_id']."','".$data['question_sub_category_id']."','".$data['question_sub_menu_category_id']."','".$data['model_question_paper_name']."')";
		$statement = $conn->prepare($query);
        $statement->execute();
        $conn = null;   
	
	}
	catch (PDOException $e) {
		echo $e->errorMessage();
	}
}
function questionContentUpdate()
{	
	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();

		$question_category_id = $_POST['question_category_id'];
		$question_sub_category_id = $_POST['question_sub_category_id'];
		$question_sub_menu_category_id = $_POST['question_sub_menu_category_id'];
		$model_question_paper_name = $_POST['model_question_paper_name'];
		$model_question_id = $_POST['model_question_id'];
		$query ="UPDATE model_question_paper SET question_category_id = '".$question_category_id."', question_sub_menu_category_id = '".$question_sub_menu_category_id."', question_sub_category_id = '".$question_sub_category_id."' , model_question_paper_name = '".$model_question_paper_name."' WHERE model_question_id = '".$model_question_id."'";$statement = $conn->prepare($query);
        $statement->execute();
        $result["status"]=0;
        $conn = null;   
        echo json_encode($result);
	
	}
	catch (PDOException $e) {
		$result["status"]=1;
		echo json_encode($result);
	}
}
function questionContentDelete()
{	

	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
        $model_question_id= $_POST["model_question_id"];
		$query ="DELETE FROM model_question_paper WHERE model_question_id= '$model_question_id'";
		$statement = $conn->prepare($query);
        $statement->execute();
        $conn = null;   
	
	}
	catch (PDOException $e) {
		echo $e->errorMessage();
	}
}


// ********************** Question Sub Content **************************************
function questionSubContentInsert()
{	

	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
        $data = $_POST;
		unset($data['action']);
		if(!empty($_FILES['pdf_link']['name']))
		{
			$target_dir = "uploads/pdf/";
			$target_file = $target_dir . basename($_FILES["pdf_link"]["name"]);
			move_uploaded_file($_FILES["pdf_link"]["tmp_name"], $target_file);
			$data['pdf_link'] = 'https://deeppanacademy.com/admin/'.$target_file;
		}else{
			unset($data['pdf_link']);
		}

     	$query ="INSERT INTO model_question_sub_paper (question_category_id, question_sub_category_id, question_sub_menu_category_id,model_question_id,model_question_sub_paper_name, pdf_link) VALUES ('".$data['question_category_id']."','".$data['question_sub_category_id']."','".$data['question_sub_menu_category_id']."','".$data['model_question_id']."','".$data['model_question_sub_paper_name']."','".$data['pdf_link']."')";
		$statement = $conn->prepare($query);
        $statement->execute();
        $conn = null;   
	
	}
	catch (PDOException $e) {
		echo $e->errorMessage();
	}
}
function questionSubContentUpdate()
{	
	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
		$data = $_POST;
		
		$question_category_id = $_POST['question_category_id'];
		$question_sub_category_id = $_POST['question_sub_category_id'];
		$question_sub_menu_category_id = $_POST['question_sub_menu_category_id'];
		$model_question_sub_paper_name = $_POST['model_question_sub_paper_name'];
		$model_question_id = $_POST['model_question_id'];
		$model_question_sub_id = $_POST['model_question_sub_id'];

		if(!empty($_FILES['pdf_link']['name']))
		{
			$target_dir = "uploads/pdf/";
			$target_file = $target_dir . basename($_FILES["pdf_link"]["name"]);
			move_uploaded_file($_FILES["pdf_link"]["tmp_name"], $target_file);
			$pdf_link = 'https://deeppanacademy.com/admin/'.$target_file;
// 			$pdf_link = 'http://localhost/project/deepanAcadamy/admin/'.$target_file;
// echo'<pre>';
// print_r($pdf_link);
// exit;
			$query ="	UPDATE model_question_sub_paper 
						SET question_category_id = '".$question_category_id."', question_sub_menu_category_id = '".$question_sub_menu_category_id."', question_sub_category_id = '".$question_sub_category_id."', pdf_link = '".$pdf_link."' , model_question_id = '".$model_question_id."' , model_question_sub_paper_name = '".$model_question_sub_paper_name."' WHERE model_question_sub_id = '".$model_question_sub_id."'";
		}else{
			$query ="UPDATE model_question_sub_paper SET question_category_id = '".$question_category_id."', question_sub_menu_category_id = '".$question_sub_menu_category_id."', question_sub_category_id = '".$question_sub_category_id."' , model_question_id = '".$model_question_id."' , model_question_sub_paper_name = '".$model_question_sub_paper_name."' WHERE model_question_sub_id = '".$model_question_sub_id."'";
		}

		$statement = $conn->prepare($query);
        $statement->execute();
        $result["status"]=0;
        $conn = null;   
        echo json_encode($result);
	
	}
	catch (PDOException $e) {
		$result["status"]=1;
		echo json_encode($result);
	}
}
function questionSubContentDelete()
{	

	try
	{  //Database Coonection
		$database = new Database();
        $conn = $database->getConnection();
        $model_question_sub_id= $_POST["model_question_sub_id"];
		$query ="DELETE FROM model_question_sub_paper WHERE model_question_sub_id= '$model_question_sub_id'";
		$statement = $conn->prepare($query);
        $statement->execute();
        $conn = null;   
	
	}
	catch (PDOException $e) {
		echo $e->errorMessage();
	}
}


// ************************************ Question Category***********************************************************
function QuestionCategoryInsert()
{	
	try
	{  //Database Coonection
		$database = new Database();
		$conn = $database->getConnection();
		
		$question_category_name = $_POST["question_category_name"];
		$query ="INSERT INTO question_category (question_category_name) VALUES ('$question_category_name')";
		//  echo'<pre>';
		//  print_r($query);
		//  exit;
		$statement = $conn->prepare($query);
		$statement->execute();
		$conn = null;   
	
	}
	catch (PDOException $e) {
		echo $e->errorMessage();
	}
}

function QuestionCategoryUpdate()
{	
	try
	{  //Database Coonection
		$database = new Database();
		$conn = $database->getConnection();
		$question_category_name = $_POST["question_category_name"];
		$question_category_id = $_POST["question_category_id"];
		$query ="UPDATE question_category SET question_category_name = '".$question_category_name."' WHERE question_category_id= '".$question_category_id."' ";
		$statement = $conn->prepare($query);
		$statement->execute();
		$result["status"]=0;
		$conn = null;   
		echo json_encode($result);
	
	}
	catch (PDOException $e) {
		$result["status"]=1;
		echo json_encode($result);
	}
}
function QuestionCategoryDelete()
{	
	try
	{  //Database Coonection
		$database = new Database();
		$conn = $database->getConnection();
		
		$id = $_POST["id"];
		$query ="DELETE FROM question_category WHERE question_category_id= '$id'";
		$statement = $conn->prepare($query);
		$statement->execute();
		$conn = null;   
	
	}
	catch (PDOException $e) {
		echo $e->errorMessage();
	}
}

// ******************************** Question Sub Category**************************************************
function QuestionSubCategoryInsert()
{	
	try
	{  //Database Coonection
		$database = new Database();
		$conn = $database->getConnection();
		$data = $_POST;
		// echo'<pre>';
		// print_r($data);
		// exit;
		// $question_chartered_name = $_POST["question_chartered_name"];
		// $course_id = $_POST["CourseName"];

		$query ="INSERT INTO question_sub_category (question_category_id,question_sub_category_name) VALUES ('".$data['question_category_id']."','".$data['question_sub_category_name']."')";
		//  echo'<pre>';
		//  print_r($query);
		//  exit;
		$statement = $conn->prepare($query);
		$statement->execute();
		$conn = null;   
	
	}
	catch (PDOException $e) {
		echo $e->errorMessage();
	}
}

function QuestionSubCategoryUpdate()
{	
	try
	{  //Database Coonection
		$database = new Database();
		$conn = $database->getConnection();
		$data = $_POST;
		$query ="UPDATE question_sub_category SET question_category_id = '".$data['question_category_id']."' , question_sub_category_name = '".$data['question_sub_category_name']."' WHERE question_sub_category_id = '".$data['question_sub_category_id']."'";
		// echo'<pre>';
		//  print_r($query);
		//  exit;
		$statement = $conn->prepare($query);
		$statement->execute();
		$result["status"]=0;
		$conn = null;   
		echo json_encode($result);
	
	}
	catch (PDOException $e) {
		$result["status"]=1;
		echo json_encode($result);
	}
}

function QuestionSubCategoryDelete()
{
	try
	{  //Database Coonection
		$database = new Database();
		$conn = $database->getConnection();
		$question_sub_category_id= $_POST["question_sub_category_id"];
		$query ="DELETE FROM question_sub_category WHERE question_sub_category_id= '$question_sub_category_id'";
		$statement = $conn->prepare($query);
		$statement->execute();
		$conn = null;   
	
	}
	catch (PDOException $e) {
		echo $e->errorMessage();
	}
}

// ************************************ Question Sub Menu Category***********************************************************
function addQuestionSubMenuCategory()
{	
	try
	{  //Database Coonection
		$database = new Database();
		$conn = $database->getConnection();
		
		$question_sub_menu_category_name = $_POST["question_sub_menu_category_name"];
		$question_category_id = $_POST["question_category_id"];
		$question_sub_category_id = $_POST["question_sub_category_id"];

		$query ="	INSERT INTO question_sub_menu_category (question_category_id,question_sub_category_id,question_sub_menu_category_name) 
					VALUES ('$question_category_id','$question_sub_category_id','$question_sub_menu_category_name')";
		$statement = $conn->prepare($query);
		$statement->execute();
		$conn = null;   
	
	}
	catch (PDOException $e) {
		echo $e->errorMessage();
	}
}

function updateQuestionSubMenuCategory()
{	
	try
	{  //Database Coonection
		$database = new Database();
		$conn = $database->getConnection();
		$question_sub_menu_category_name = $_POST["question_sub_menu_category_name"];
		$question_category_id = $_POST["question_category_id"];
		$question_sub_category_id = $_POST["question_sub_category_id"];
		$question_sub_menu_category_id = $_POST["question_sub_menu_category_id"];

		$query ="	UPDATE question_sub_menu_category 
					SET question_category_id = '".$question_category_id."',question_sub_category_id = '".$question_sub_category_id."',question_sub_menu_category_name = '".$question_sub_menu_category_name."'  WHERE question_sub_menu_category_id= '".$question_sub_menu_category_id."' ";
		$statement = $conn->prepare($query);
		$statement->execute();
		$result["status"]=0;
		$conn = null;   
		echo json_encode($result);
	
	}
	catch (PDOException $e) {
		$result["status"]=1;
		echo json_encode($result);
	}
}
function deleteQuestionSubMenuCategory()
{	
	try
	{  //Database Coonection
		$database = new Database();
		$conn = $database->getConnection();
		
		$question_sub_menu_category_id = $_POST["question_sub_menu_category_id"];
		$query ="DELETE FROM question_sub_menu_category WHERE question_sub_menu_category_id= '$question_sub_menu_category_id'";
		$statement = $conn->prepare($query);
		$statement->execute();
		$conn = null;   
	
	}
	catch (PDOException $e) {
		echo $e->errorMessage();
	}
}

function getquestionsubmenu(){
	$database = new Database();
	$conn = $database->getConnection();
	$statement = $conn->prepare("   SELECT * FROM question_sub_menu_category as a 
									INNER JOIN question_category as b on a.question_category_id = b.question_category_id
									INNER JOIN question_sub_category as c on a.question_sub_category_id = c.question_sub_category_id");
	
	$statement->execute();
	$result = $statement->fetchAll();
	echo json_encode($result);  
}

?>
