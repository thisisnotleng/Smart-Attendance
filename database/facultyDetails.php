<?php
$path=$_SERVER['DOCUMENT_ROOT'];
require_once $path."/attendanceapp/database/database.php";
class faculty_details
{
    public function verifyUser($dbo, $un, $pw)
    {
        $rv = ["id" => -1, "status" => "ERROR"];
        $c = "SELECT id, password, user_type FROM faculty_details WHERE user_name = :un";
        $s = $dbo->conn->prepare($c);
        try {
            $s->execute([":un" => $un]);
            if ($s->rowCount() > 0) {
                $result = $s->fetch(PDO::FETCH_ASSOC);
                if ($result['password'] == $pw) {
                    // all ok
                    $rv = [
                        "id" => $result['id'],
                        "status" => "ALL OK",
                        "user_type" => $result['user_type']  // ✅ include user type
                    ];
                } else {
                    // password does not match
                    $rv = [
                        "id" => $result['id'],
                        "status" => "Wrong password"
                    ];
                }
            } else {
                // username does not exist
                $rv = [
                    "id" => -1,
                    "status" => "USER NAME DOES NOT EXISTS"
                ];
            }
        } catch (PDOException $e) {
            // log or handle error as needed
        }
        return $rv;
  }
  
    public function getCoursesInASession($dbo,$facid)
    {
      $rv=[];
      $c="select cd.id,cd.code,cd.title from 
      course_allotment as ca,course_details as cd
      where ca.course_id=cd.id and faculty_id=:facid";
      $s=$dbo->conn->prepare($c);
      try{
        $s->execute([":facid"=>$facid]);
        $rv=$s->fetchAll(PDO::FETCH_ASSOC);
      }
      catch(Exception $e)
      {

      }
      return $rv;
    }

    public function getFacultyNameById(Database $dbo, $id) {
      try {
          $stmt = $dbo->conn->prepare("SELECT user_name FROM faculty_details WHERE id = :id");
          $stmt->bindParam(':id', $id);
          $stmt->execute();
          $result = $stmt->fetch(PDO::FETCH_ASSOC);

          if ($result) {
              return $result['user_name'];
          } else {
              return null;
          }
      } catch (PDOException $e) {
          return null;
      }
  }
}
?>

