<?php
$path=$_SERVER['DOCUMENT_ROOT'];
require_once $path."/attendanceapp/database/database.php";

class attendanceDetails
{
     public function saveAttendance($dbo,$course,$fac,$student,$ondate,$status)
     {
        $rv=[-1];
        $c="insert into attendance_details
        (course_id,faculty_id,student_id,on_date,status)
        values
        (:course_id,:faculty_id,:student_id,:on_date,:status)";
        $s=$dbo->conn->prepare($c);
        try{
              $s->execute([":course_id"=>$course,":faculty_id"=>$fac,":student_id"=>$student,":on_date"=>$ondate,":status"=>$status]);
              $s->execute();
              $rv=[1];
        }
        catch(Exception $e)
        {
             //$rv=[$e->getMessage()];
             //it might happen that the entry is there, we just have to set reset the status
             $c="update attendance_details set status=:status
                where 
                course_id=:course_id and faculty_id=:faculty_id
                and student_id=:id and on_date=:on_date";
                $s=$dbo->conn->prepare($c);
                try{
                    $s->execute([":course_id"=>$course,":faculty_id"=>$fac,":id"=>$student,":on_date"=>$ondate,":status"=>$status]);
                    $s->execute();
                    $rv=[1];
                }
                catch(Exception $ee)
                {
                    $rv=[$e->getMessage()];
                }

        }
        return $rv;
     }



     
     public function getPresentListOfAClassByAFacOnADate($dbo,$course,$fac,$ondate)
     {
        $rv=[];
        $c="select student_id from attendance_details 
        where course_id=:course_id
        and faculty_id=:faculty_id and on_date=:on_date
        and status='YES'";
        $s=$dbo->conn->prepare($c);
        try
        {
            $s->execute([":course_id"=>$course,":faculty_id"=>$fac,":on_date"=>$ondate]);
            $rv=$s->fetchAll(PDO::FETCH_ASSOC);
        }
        catch(Exception $e)
        {

        }
        return $rv;
     }

     public function getAttenDanceReport($dbo, $course, $fac)
   {
      $report = [];
      $facname = '';
      $courseName = '';

      // Get faculty name
      $c = "SELECT * FROM faculty_details WHERE id = :id";
      $s = $dbo->conn->prepare($c);
      try {
         $s->execute([":id" => $fac]);
         $sd = $s->fetchAll(PDO::FETCH_ASSOC)[0];
         $facname = $sd['name'];
      } catch (Exception $e) {
         // Handle error
         return json_encode(['error' => 'Error fetching faculty data']);
      }

      // Get course name
      $c = "SELECT * FROM course_details WHERE id = :id";
      $s = $dbo->conn->prepare($c);
      try {
         $s->execute([":id" => $course]);
         $sd = $s->fetchAll(PDO::FETCH_ASSOC)[0];
         $courseName = $sd['code'] . "-" . $sd['title'];
      } catch (Exception $e) {
         // Handle error
         return json_encode(['error' => 'Error fetching course data']);
      }

      // Add Course and Faculty info to report
      array_push($report, ["Course:", $courseName]);
      array_push($report, ["Faculty:", $facname]);

      // Get the total number of classes taught by the faculty for the course
      $total = 0;
      $start = '';
      $end = '';
      $c = "SELECT DISTINCT on_date FROM attendance_details WHERE 
            course_id = :course_id AND faculty_id = :faculty_id
            ORDER BY on_date";
      $s = $dbo->conn->prepare($c);
      try {
         $s->execute([":course_id" => $course, ":faculty_id" => $fac]);
         $rv = $s->fetchAll(PDO::FETCH_ASSOC);
         $total = count($rv);
         if ($total > 0) {
               $start = $rv[0]['on_date'];
               $end = $rv[$total - 1]['on_date'];
         }
      } catch (Exception $ee) {
         // Handle error
         return json_encode(['error' => 'Error fetching attendance data']);
      }

      // Add total classes, start and end date to the report
      array_push($report, ["Total Classes", $total]);
      array_push($report, ["Start Date", $start]);
      array_push($report, ["End Date", $end]);

      // Get the number of attended classes for each registered student
      $rv = [];
      $c = "SELECT rsd.id, rsd.student_id, rsd.name, COUNT(ad.on_date) AS attended FROM 
            (
               SELECT sd.id, sd.student_id, sd.name, crd.course_id FROM student_details AS sd
               JOIN course_registration AS crd ON sd.id = crd.student_id
               WHERE crd.course_id = :course_id
            ) AS rsd LEFT JOIN attendance_details AS ad 
            ON rsd.student_id = ad.student_id AND rsd.course_id = ad.course_id 
            AND ad.status = 'YES' AND ad.faculty_id = :faculty_id
            GROUP BY rsd.id";
      $s = $dbo->conn->prepare($c);
      try {
         $s->execute([":course_id" => $course, ":faculty_id" => $fac]);
         $rv = $s->fetchAll(PDO::FETCH_ASSOC);
      } catch (Exception $ee) {
         // Handle error
         return json_encode(['error' => 'Error fetching student attendance data']);
      }

      // Compute the attendance percentage for each student
      for ($i = 0; $i < count($rv); $i++) {
         $rv[$i]['percent'] = 0.00;
         if ($total > 0) {
               $rv[$i]['percent'] = round($rv[$i]['attended'] / $total * 100.0, 2);
         }
      }

      // Add headers for student data
      array_push($report, ["Sl No", "Student ID", "Name", "Attended Classes", "Attendance Percentage"]);

      // Merge student data into the report
      $report = array_merge($report, $rv);

      // Return the final report
      return $report;
   }







   public function getAttendanceByCourseMonth($dbo, $courseId, $selectedMonthYear) {
      $selectedMonthYear .= '%'; // Add wildcard for matching year-month-day
      $sql = "SELECT student_id, on_date, status FROM attendance_details WHERE course_id = ? AND on_date LIKE ?";
      $stmt = $dbo->conn->prepare($sql);
      $stmt->bind_param("is", $courseId, $selectedMonthYear);
      $stmt->execute();
      $result = $stmt->get_result();
      $attendanceRecords = [];
      while ($row = $result->fetch_assoc()) {
          $attendanceRecords[] = $row;
      }
      return $attendanceRecords;
  }


     
}
?>