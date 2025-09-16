<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Remove Student</title>
  <link rel="stylesheet" href="./css/removeStudent.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Dangrek&family=Staatliches&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:ital,wght@0,100..700;1,100..700&display=swap" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
  <header>
    <div class="logo"><img src="images/test_logo.png" alt="Logo"></div>
    <div class="brand-name">សាលាពិភពភាសាអន្តរជាតិ</div>
    <!-- <div id="switchClassTitle">Remove Student</div> -->
  </header>
  <main>
    <div class="form-container">
      <h2>Remove Student</h2>
      <div class="input-group">
        <label for="studentId">Student ID:</label>
        <input type="text" id="studentId" />
        <button id="findStudent">Search</button>
      </div>

      <div class="input-group" id="actionSelection" style="display:none;">
        <label>Choose Action:</label>
        <div class="fixed-remove-from-class">
          <input type="radio" name="removeOption" value="class" id="removeClass" />
          <label for="removeClass">Remove from Class</label>
        </div>
        <div class="fixed-remove-from-school">
          <input type="radio" name="removeOption" value="school" id="removeSchool" />
          <label for="removeSchool">Remove from School</label>
        </div>
      </div>

      <div class="input-group" id="courseDropdownContainer" style="display:none;">
        <label for="courseSelect">Select Course to Remove:</label>
        <select id="courseSelect"></select>
      </div>

      <div class="input-group" id="submitContainer" style="display:none;">
        <button id="submitRemoval">Remove</button>
      </div>

      <div id="message"></div>
    </div>
        <!-- Toast container -->
    <div id="toast" 
        style="position: fixed; bottom: 20px; right: 20px; 
                background: #333; color: #fff; padding: 12px 20px; 
                border-radius: 8px; display: none;">
    </div>
  </main>
  <footer>
    <!-- <div class="faculty-info">
      <div class="faculty-box">
        <p>Copyright © WOLS2025</p>
        <i class="fa fa-user-shield"></i>
      </div>
    </div> -->
  </footer>
  <script>
    const findBtn = document.getElementById('findStudent');
    const studentIdInput = document.getElementById('studentId');
    const message = document.getElementById('message');
    const actionSelection = document.getElementById('actionSelection');
    const courseDropdownContainer = document.getElementById('courseDropdownContainer');
    const courseSelect = document.getElementById('courseSelect');
    const submitContainer = document.getElementById('submitContainer');

    let foundStudent = false;

    function showToast(message, type="success") {
      let toast = $("#toast");
      toast.text(message);
      toast.css("background", type === "success" ? "#28a745" : "#dc3545");
      toast.fadeIn(400).delay(2000).fadeOut(400);
    }

    findBtn.onclick = () => {
      const studentId = studentIdInput.value.trim();
      if (!studentId) return;

      fetch('./database/removeStudent_backend.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({action: 'search', studentId})
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          foundStudent = true;
          message.textContent = 'Student found: ' + data.name;
          showToast("Student Found.", "success")
          actionSelection.style.display = 'flex';
          courseDropdownContainer.style.display = 'none';
          submitContainer.style.display = 'none';
          courseSelect.innerHTML = '';
          data.courses.forEach(course => {
            const option = document.createElement('option');
            option.value = course.course_id;
            option.textContent = course.course_name;
            courseSelect.appendChild(option);
          });
        } else {
          foundStudent = false;
          message.textContent = "";
          showToast(data.message, "error")
          actionSelection.style.display = 'none';
          courseDropdownContainer.style.display = 'none';
          submitContainer.style.display = 'none';
        }
      });
    };

    document.querySelectorAll('input[name="removeOption"]').forEach(el => {
      el.onchange = () => {
        if (!foundStudent) return;
        if (el.value === 'class') {
          courseDropdownContainer.style.display = 'block';
        } else {
          courseDropdownContainer.style.display = 'none';
        }
        submitContainer.style.display = 'block';
      }
    });

    document.getElementById('submitRemoval').onclick = () => {
      const studentId = studentIdInput.value.trim();
      const option = document.querySelector('input[name="removeOption"]:checked')?.value;
      const courseId = courseSelect.value;

      const payload = { action: 'remove', studentId, option };
      if (option === 'class') payload.courseId = courseId;

      fetch('./database/removeStudent_backend.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(payload)
      })
      .then(res => res.json())
      .then(data => {
        message.textContent = "";
        showToast(data.message, "success")
        if (data.success) {
          courseDropdownContainer.style.display = 'none';
          submitContainer.style.display = 'none';
          actionSelection.style.display = 'none';
        }
      });
    };
  </script>
</body>
</html>
