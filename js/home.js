/* js/home.js */

// $(document).ready(function() {
//     // Retrieve faculty name from session storage
//     let facultyName = sessionStorage.getItem('current_user');

//     if (facultyName) {
//         $('#facultyName').text(facultyName);
//     } else {
//         $('#facultyName').text("Faculty"); // Default if not found
//     }
// });


//as soon as the page is done loading do the following
$(function(e)
{
    $(document).on("click","#btnLogout",function(ee)
    {
          $.ajax(
            {
                url:"ajaxhandler/logoutAjax.php",
                type:"POST",
                dataType:"json",
                data:{id:1},
                beforeSend:function(e){

                },
                success:function(e){
                    document.location.replace("login.php");
                },
                error:function(e){
                    alert("Something went wrong!");
                }
            }
          );
    });



    $(document).ready(function() {
        // When the "Add Student" feature is clicked
        $('#openAttendance').on('click', function() {
            // Redirect to the desired file (e.g., addStudent.php)
            window.location.href = 'attendance.php';
        });
    });


    $(document).ready(function() {
        // When the "Add Student" feature is clicked
        $('#addClass').on('click', function() {
            // Redirect to the desired file (e.g., addStudent.php)
            window.location.href = 'courseREG.php';
        });
    });


    $(document).ready(function() {
        // When the "Add Student" feature is clicked
        $('#addStudent').on('click', function() {
            // Redirect to the desired file (e.g., addStudent.php)
            window.location.href = 'studentREG.php'; // Replace 'addStudent.php' with the actual file you want to open
        });
    });




    $(document).ready(function() {
        // When the "Add Student" feature is clicked
        $('#switchClass').on('click', function() {
            // Redirect to the desired file (e.g., addStudent.php)
            window.location.href = 'switchClass.php'; // Replace 'addStudent.php' with the actual file you want to open
        });
    });
    


});