<?php
$path=$_SERVER['DOCUMENT_ROOT'];
require_once $path."/attendanceapp/database/database.php";
class CourseRegistrationDetails
{
    public function getRegisteredStudents($dbo,$courseid)
    {
        $rv=[];
         $c="select sd.id,sd.student_id,sd.name from student_details
          as sd,
         course_registration as crg
          where crg.student_id=sd.id and 
          crg.course_id=:courseid";
        $s=$dbo->conn->prepare($c);
        try{
        $s->execute([":courseid"=>$courseid]);
        $rv=$s->fetchAll(PDO::FETCH_ASSOC);
        }
        catch(Exception $e)
        {

        }
        return $rv;
    }
}
?>