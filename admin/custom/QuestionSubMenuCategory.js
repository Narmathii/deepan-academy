var mode="", question_sub_menu_category_id= "", questionSubMenu=[];

$(document).ready(function() {
    callPhpFunction();
});

// # Function
function callPhpFunction() {
  return $.ajax({
        url: 'action.php',
        method: 'POST',
        data: { action: 'getquestionsubmenu'},
        success: function(response) {
            questionSubMenu = $.parseJSON(response);
            displaydatatable();  
        },
        error: function(xhr, status, error) {
            console.error(error); 
        }
    });
}

function displaydatatable()
{
    let i = 0;
    $('#question-submenu-data-table').dataTable( {
        "aaSorting":[],
        "aaData": questionSubMenu,
        "aoColumns": [
            { 
                "mDataProp": function ( data, type, full, meta) {
                    return ++i;                         
                }
            },
            { 
                "mDataProp": "question_category_name"
            },
            { 
                "mDataProp": "question_sub_category_name"
            },
            { 
                "mDataProp": "question_sub_menu_category_name"
            },
            
            { 
                "mDataProp": function ( data, type, full, meta) {
                    return '<a id="'+ meta.row +'" class="btn btnEdit"><img src="images/edit.png" style="height:20px;"></a>';
                }
            },
            { 
                "mDataProp": function ( data, type, full, meta) {
                    return  '<a id="'+ meta.row +'" class="btn BtnDelete"><img src="images/delete.png" style="height:20px;"></a>';
                }
            },              
        ]               
    });
} 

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
    // alert(question_sub_menu_category_id);
    // return;
    // data.append("kaanalservices_id",kaanalservices_id);
   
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

// # Event
$('#questionSubmit').on("click", function() {
    let question_sub_menu_category_id = $(this).attr('question_sub_menu_category_id');
    // alert(question_sub_menu_category_id);
    // return;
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

$('.mymodaltoggle').click(function(){
    mode="new";
    $('#largeModalLabel').html('');
    $('#largeModalLabel').html('Add Question Sub Menu Category Details');
    $('#largeModal').modal({backdrop: true, keyboard: false, show: true});
    // $('#largeModal').addClass('show');
    // $('.modal-backdrop').addClass('show');
});

// *************************** [Display] ******************************************************************* 
$(document).on('click', '.BtnDelete', function(){
    // alert();
    // return;
    var r_index = $(this).attr('id');
    question_sub_menu_category_id  = questionSubMenu[r_index].question_sub_menu_category_id;
    // let question_sub_menu_category_id = $(this).attr('id');
    // alert(question_sub_menu_category_id);
    // return;
    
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


$(document).on('click', '.btnEdit', function() {

    // alert();

    var r_index = $(this).attr("id");
    let question_sub_menu_category_id  = questionSubMenu[r_index].question_sub_menu_category_id;
    mode = "update";
    $('#largeModalLabel').html('');
    $('#largeModalLabel').html('Edit Question Sub Menu Category Details');

    $('#kaanalservicestitle').val(questionSubMenu[r_index].kaanalservicestitle);
    $('#question_sub_menu_category_name').val(questionSubMenu[r_index].question_sub_menu_category_name);
    $('#question_category_id').val(questionSubMenu[r_index].question_category_id);
    $('#question_sub_category_id').val(questionSubMenu[r_index].question_sub_category_id);
    $('#questionSubmit').attr('question_sub_menu_category_id',question_sub_menu_category_id);
    //  question_sub_menu_category_id = questionSubMenu[r_index].question_sub_menu_category_id;

     $('#largeModal').modal({backdrop: true, keyboard: false, show: true});
     $('#largeModal').addClass('show');
     $('.modal-backdrop').addClass('show');
});

$('.btnEditt').on("click", function() {
    // alert();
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