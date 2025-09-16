function showToast(message, type="success") {
    let toast = $("#toast");
    toast.text(message);
    toast.css("background", type === "success" ? "#28a745" : "#dc3545");
    toast.fadeIn(400).delay(2000).fadeOut(400);
}


$(document).ready(function () {
    // Intercept form submission
    $('#registrationForm').submit(function (event) {
        event.preventDefault(); // Prevent default form submission
        
        // Capture form data
        var studentID = $('#studentID').val();
        var studentName = $('#studentName').val();
        var courseID = $('#course').val(); // Assuming this is the course title

        // Validate if fields are filled
        if (!studentID || !studentName || !courseID) {
            // alert("Please fill out all fields.");
            showToast("Please fill out all fields.", "error")
            return;
        }

        // Send data to PHP script via AJAX
        $.ajax({
            url: 'student_reg_DB.php', // PHP script to handle the data
            type: 'POST', // Method to send data
            data: {
                studentID: studentID,
                studentName: studentName,
                course: courseID
            },
            success: function(response) {
                // Log the response for debugging
                console.log("Response from PHP: ", response);

                // Handle the response from PHP
                if (response.success) {
                    // alert('Student successfully registered!');
                    showToast("Student successfully registered!", "success")
                    // Optionally, reset the form
                    $('#registrationForm')[0].reset();
                } else {
                    // alert('Registration failed: ' + response.message);
                    showToast("Registration Failed: " + response.message, "error")
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                // Log the error details for debugging
                console.error("Error details:");
                console.error("Status: " + textStatus);
                console.error("Error Thrown: " + errorThrown);
                console.error("Response Text: " + jqXHR.responseText);
            
                // Alert the user about the error
                alert(errorThrown);
            }
        });
    });



    // Function handling logout.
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

});
