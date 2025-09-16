/*
I will need this template many times ahead
$.ajax({
        url:"ajaxhandler/attendanceAJAX.php",
        type:"POST",
        dataType:"json",
        data:{},
        beforeSend:function(e)
        {

        },
        success:function(rv)
        {

        },
        error:function(e)
        {

        }
    });
*/


// function showMessage(msg) {
//     $("#msgModalBody").text(msg);
//     $("#msgModal").modal("show");
// }

function showToast(message, type="success") {
    let toast = $("#toast");
    toast.text(message);
    toast.css("background", type === "success" ? "#28a745" : "#dc3545");
    toast.fadeIn(400).delay(2000).fadeOut(400);
}



function getCourseCardHTML(classlist) {
    let x = ``;
    for (let i = 0; i < classlist.length; i++) {
      let cc = classlist[i];
      x += `<div class="classcard" data-classobject='${JSON.stringify(cc)}'>${cc['code']}</div>`;
    }
    return x;
  }
  
  function fetchFacultyCourses(facid) {
      // Fetch all the courses taken by the logged-in faculty
      $.ajax({
          url: "ajaxhandler/attendanceAJAX.php",
          type: "POST",
          dataType: "json",
          data: {facid: facid, action: "getFacultyCourses"},
          beforeSend: function(e) {
              // Optional: show loading state if needed
          },
            success: function(rv) {
                let x = getCourseCardHTML(rv);
                $("#classlistarea").html(x);

                // ✅ Auto-select the first course if available
                if (rv.length > 0) {
                    let firstCourse = rv[0];
                    $("#hiddenSelectedCourseID").val(firstCourse['id']);
                    
                    // Render details + fetch students just like a click
                    let details = getClassdetailsAreaHTML(firstCourse);
                    $("#classdetailsarea").html(details);

                    let facid = $("#hiddenFacId").val();
                    let ondate = $("#dtpondate").val();
                    fetchStudentList(firstCourse['id'], facid, ondate);

                    // Optional: add "active" style to first card
                    $(".classcard").first().addClass("active");
                }
            },
          error: function(e) {
              alert("Error fetching courses!");
          }
      });
  }
  
  function getClassdetailsAreaHTML(classobject) {
      let dobj = new Date();
      let ondate = `${dobj.getFullYear()}-${(dobj.getMonth() + 1).toString().padStart(2, '0')}-${dobj.getDate().toString().padStart(2, '0')}`;
  
      let x = `
          <div class="classdetails">
              <div class="code-area">${classobject['code']}</div>
              <div class="title-area">${classobject['title']}</div>
              <div class="ondate-area">
                  <input type="date" value='${ondate}' id='dtpondate'>
              </div>
          </div>`;
      return x;
  }
  
    function getStudentListHTML(studentList) {
        let x = `<div class="studenttlist"><label>STUDENT LIST</label></div>`;
        for (let i = 0; i < studentList.length; i++) {
            let cs = studentList[i];
            let checkedState = cs['isPresent'] == 'YES' ? 'checked' : '';
            let rowcolor = cs['isPresent'] == 'YES' ? 'presentcolor' : 'absentcolor';

            x += `
                <div class="studentdetails ${rowcolor}" id="student${cs['id']}">
                    <div class="slno-area">${(i + 1)}</div>
                    <div class="student_id">${cs['id']}</div>
                    <div class="name-area">${cs['name']}</div>
                    <div class="checkbox-area" data-studentid='${cs['id']}'>
                        <input type="checkbox" class="cbpresent" data-studentid='${cs['id']}' ${checkedState}>
                    </div>
                </div>`;
        }

        x += `
            <div class="reportsection">
                <button id="btnReport" class="btn">Report</button>
            </div>
            <div id="divReport"></div>`;
        return x;
    }

  
  function fetchStudentList(classid, facid, ondate) {
      $.ajax({
          url: "ajaxhandler/attendanceAJAX.php",
          type: "POST",
          dataType: "json",
          data: {facid: facid, ondate: ondate, classid: classid, action: "getStudentList"},
          beforeSend: function(e) {
              // Optional: show loading state if needed
          },
          success: function(rv) {
              let x = getStudentListHTML(rv);
              $("#studentlistarea").html(x);
          },
          error: function(e) {
              alert("Error fetching student list!");
          }
      });
  }
  
  function saveAttendance(studentid, courseid, facultyid, ondate, ispresent) {
      $.ajax({
          url: "ajaxhandler/attendanceAJAX.php",
          type: "POST",
          dataType: "json",
          data: {studentid: studentid, courseid: courseid, facultyid: facultyid, ondate: ondate, ispresent: ispresent, action: "saveattendance"},
          beforeSend: function(e) {
              // Optional: show loading state if needed
          },
          success: function(rv) {
              if (ispresent == "YES") {
                  $("#student" + studentid).removeClass('absentcolor').addClass('presentcolor');
              } else {
                  $("#student" + studentid).removeClass('presentcolor').addClass('absentcolor');
              }
          },
          error: function(e) {
              alert("Error saving attendance!");
          }
      });
  }
  
    function reportAttendance(classid, facid) {
        // Return the AJAX Promise (frontend only)
        return $.ajax({
            url: "ajaxhandler/attendanceAJAX.php",
            type: "POST",
            dataType: "json",
            data: { classid: classid, facid: facid, action: "reportAttendance" },
            beforeSend: function(e) {
                // Optional: frontend loading is handled in button click
            },
            success: function(rv) {
                // Keep your original alert
                // alert("Successfully Save the Attendance!");
                // showMessage("Successfully Alerted the Attendance!");
                showToast("Successfully Saved the Attendance!", "success");
            },
            error: function(e) {
                // alert("Error generating report!");
                // showMessage("Error Sending Telegram and Update Google!");
                showToast("Error Sending Telegram and Update Google!", "error");
            }
        });
    }

  
  // As soon as the page is done loading, do the following
  $(function() {
      $(document).on("click", "#btnLogout", function() {
          $.ajax({
              url: "ajaxhandler/logoutAjax.php",
              type: "POST",
              dataType: "json",
              data: {id: 1},
              beforeSend: function(e) {
                  // Optional: show loading state if needed
              },
              success: function(e) {
                  document.location.replace("login.php");
              },
              error: function(e) {
                  alert("Something went wrong!");
              }
          });
      });
  
      // Fetch the faculty courses when the page loads
      let facid = $("#hiddenFacId").val();
      fetchFacultyCourses(facid);
  
        $(document).on("click", ".classcard", function() {
            // 🔹 Remove 'active' from all and set it only on clicked one
            $(".classcard").removeClass("active");
            $(this).addClass("active");

            let classobject = $(this).data('classobject');
            $("#hiddenSelectedCourseID").val(classobject['id']);
            let x = getClassdetailsAreaHTML(classobject);
            $("#classdetailsarea").html(x);

            let classid = classobject['id'];
            let facid = $("#hiddenFacId").val();
            let ondate = $("#dtpondate").val();

            fetchStudentList(classid, facid, ondate);
});

  
      $(document).on("click", ".cbpresent", function() {
          let ispresent = this.checked ? "YES" : "NO";
          let studentid = $(this).data('studentid');
          let courseid = $("#hiddenSelectedCourseID").val();
          let facultyid = $("#hiddenFacId").val();
          let ondate = $("#dtpondate").val();
  
          saveAttendance(studentid, courseid, facultyid, ondate, ispresent);
    });
  
      $(document).on("change", "#dtpondate", function() {
        let classid = $("#hiddenSelectedCourseID").val();
        let facid = $("#hiddenFacId").val();
        let ondate = $("#dtpondate").val();
  
        fetchStudentList(classid, facid, ondate);
        });

    
        $(document).on("click", "#btnReport", function () {
            let classid = $("#hiddenSelectedCourseID").val();
            let facid = $("#hiddenFacId").val();

            // Show loader (add class)
            $("#fullscreenLoader").addClass("active");

            reportAttendance(classid, facid)
                .done(() => {
                    // alert("Reported successfully!");
                })
                .fail(() => {
                    // alert("Something went wrong!");
                })
                .always(() => {
                    // Hide loader (remove class)
                    $("#fullscreenLoader").removeClass("active");
                });
        });




  });
  