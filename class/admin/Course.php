<?php 
class Course{
    private $db;

    public function __construct($dbConnection){
        $this->db = $dbConnection;
    }

    /**Add course */
    public function createCourse($courseCode, $courseName){
        if(empty($courseCode) || empty($courseName)){
            throw new Exception("All fields are required");
        }
        
        $queries = [
            ["SELECT id FROM courses WHERE courseName = ?", $courseName, "Course existed"],
            ["SELECT id FROM courses WHERE courseCode = ?", $courseCode, "Course Code existed"]
        ];
        
        foreach($queries as[$query, $value, $error]){
            $stmt = $this->db->prepare($query);
            $stmt->bind_param("s", $value);
            $stmt->execute();
            $stmt->store_result();
            if($stmt->num_rows > 0){
                throw new Exception($error);
            }
            $stmt->close();
        }

        $stmt = $this->db->prepare("INSERT INTO courses(courseCode, courseName) VALUES (?, ?)");
        $stmt->bind_param("ss", $courseCode, $courseName);
        if(!$stmt->execute()){
            throw new Exception("Failed to add course: " .$this->db->error);
        }
        return true;
        $stmt->close();
    }

    public function editCourse($courseCode, $courseName){
        if(empty($courseCode) || empty($courseName)){
            throw new Exception("All fields are required");
        }

        $queries = [
            ["SELECT id FROM courses WHERE courseName = ?", $courseName, "Course existed"],
            ["SELECT id FROM courses WHERE courseCode = ?", $courseCode, "Course Code existed"]
        ];
        
        foreach($queries as[$query, $value, $error]){
            $stmt = $this->db->prepare($query);
            $stmt->bind_param("s", $value);
            $stmt->execute();
            $stmt->store_result();
            if($stmt->num_rows > 0){
                throw new Exception($error);
            }
            $stmt->close();
        }

        $stmt = $this->db->prepare("UPDATE courses SET courseCode = ? WHERE courseName = ?");
        $stmt->bind_param("ss", $courseCode, $courseName);
        if(!$stmt->execute()){
            throw new Exception("Failed to edit course: " .$this->db->error);
        }
        return true;
        $stmt->close();
    }

    public function deleteCourse($courseCode){
        if(empty($courseCode)){
            throw new Exception("All fields are required");
        }else{
            $stmt = $this->db->prepare("SELECT id FROM courses WHERE courseCode = ?");
            $stmt->bind_param("s", $courseCode);
            $stmt->execute();
            $stmt->store_result();
            if($stmt->num_rows === 0){
                throw new Exception("Course code does not exist");
            }else{
                $stmt->close();

                $stmt = $this->db->prepare("DELETE FROM courses WHERE courseCode = ?");
                $stmt->bind_param("s", $courseCode);
                if(!$stmt->execute()){
                    throw new Exception("Failed to delete course: " .$this->db->error);
                }
                return true;
                $stmt->close();
            }
        }
    }

    public function getCourses(){
        $stmt = $this->db->prepare("SELECT courseCode, courseName FROM courses");
        $stmt->execute();
        return $stmt->get_result();
    }   
    
    /**Assign course */
    public function assignCourse($courseName, $teacherName){
        if(empty($courseName) || empty($teacherName)){
            throw new Exception("All fields are required");
        }else{
            $stmt = $this->db->prepare("SELECT id FROM users WHERE fullName = ?");
            $stmt->bind_param("s", $teacherName);
            $stmt->execute();
            $stmt->store_result();
            if($stmt->num_rows === 0){
                throw new Exception("Teacher does not exist");
            }else{
                $stmt->bind_result($teacherID);
                $stmt->fetch();
                $stmt->close();

                $stmt = $this->db->prepare("SELECT id FROM courses WHERE courseName = ?");
                $stmt->bind_param("s", $courseName);
                $stmt->execute();
                $stmt->store_result();
                if($stmt->num_rows === 0){
                    throw new Exception("Course does not exist");
                }else{
                    $stmt->bind_result($courseID);
                    $stmt->fetch();
                    $stmt->close();

                    $stmt = $this->db->prepare("SELECT id FROM course_assignment WHERE course_id = ? AND teacher_id = ?");
                    $stmt->bind_param("ii", $courseID, $teacherID);
                    $stmt->execute();
                    $stmt->store_result();
                    if($stmt->num_rows > 0){
                        throw new Exception("Teacher already assigned to this course");
                    }else{
                        $stmt->close();

                        $stmt = $this->db->prepare("INSERT INTO course_assignment(course_id, teacher_id) VALUES(?, ?)");
                        $stmt->bind_param("ii", $courseID, $teacherID);
                        if(!$stmt->execute()){
                            throw new Exception("Failed to assign course: " .$this->db->error);
                        }
                        return true;
                        $stmt->close();
                    }
                }
            }
        }
    }

    public function editAssignCourse($id, $courseName, $teacherName){
        if(empty($id) || empty($courseName) || empty($teacherName)){
            throw new Exception("All fields are required");
        }else{
            $stmt = $this->db->prepare("SELECT id FROM users WHERE fullName = ? AND role = 'teacher'");
            $stmt->bind_param("s", $teacherName);
            $stmt->execute();
            $stmt->store_result();
            if($stmt->num_rows === 0){
                throw new Exception("Teacher does not exist");
            }else{
                $stmt->bind_result($teacherID);
                $stmt->fetch();
                $stmt->close();

                $stmt = $this->db->prepare("SELECT id FROM courses WHERE courseName = ?");
                $stmt->bind_param("s", $courseName);
                $stmt->execute();
                $stmt->store_result();
                if($stmt->num_rows === 0){
                    throw new Exception("Course does not exist");
                }else{
                    $stmt->bind_result($courseID);
                    $stmt->fetch();
                    $stmt->close();

                    $stmt = $this->db->prepare("SELECT id FROM course_assignment WHERE course_id = ? AND teacher_id = ?");
                    $stmt->bind_param("ii", $courseID, $teacherID);
                    $stmt->execute();
                    $stmt->store_result();
                    if($stmt->num_rows > 0){
                        throw new Exception("Teacher already assigned to this course");
                    }else{
                        $stmt->close();

                        $stmt = $this->db->prepare("SELECT id FROM course_assignment WHERE id = ?");
                        $stmt->bind_param("i", $id);
                        $stmt->execute();
                        $stmt->store_result();
                        if($stmt->num_rows === 0 ){
                            throw new Exception("ID does not exist");
                        }else{
                            $stmt->close();

                            $stmt = $this->db->prepare("UPDATE course_assignment SET course_id = ?, teacher_id = ? WHERE id = ?");
                            $stmt->bind_param("iii", $courseID, $teacherID, $id);
                            if(!$stmt->execute()){
                                throw new Exception("Failed to edit: ".$this->db->error);
                            }
                            $stmt->close();
                            return true;
                        }
                    }
                }
            }
        }
    }

    public function deleteAssign($id){
        if(empty($id)){
            throw new Exception("All fields are required");
        }else{
            $stmt = $this->db->prepare("SELECT id FROM course_assignment WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->store_result();
            if($stmt->num_rows === 0){
                throw new Exception("ID does not exist");
            }else{
                $stmt->close();

                $stmt = $this->db->prepare("DELETE FROM course_assignment WHERE id = ?");
                $stmt->bind_param("i", $id);
                if(!$stmt->execute()){
                    throw new Exception("Failed to delete assignment: " .$this->db->error);
                }
                return true;
                $stmt->close();
            }
        }
    }

    public function getAssignCourse(){
        $stmt = $this->db->prepare("
            SELECT 
                course_assignment.id AS assignID,
                users.fullName AS teacherName,
                courses.courseName AS courseName
            FROM course_assignment
            JOIN users ON course_assignment.teacher_id = users.id
            JOIN courses ON course_assignment.course_id = courses.id
        ");
        $stmt->execute();
        return $stmt->get_result();
    }

    public function searchCourse($searchTerm){
        $searchTerm = "%" . $searchTerm . "%";
        $stmt = $this->db->prepare("SELECT * FROM courses WHERE courseCode LIKE ? OR courseName LIKE ?");
        $stmt->bind_param("sss",$searchTerm, $searchTerm, $searchTerm);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function searchAssign($searchTerm){
        $searchTerm = "%" . $searchTerm . "%";
        $stmt = $this->db->prepare("SELECT * FROM course_assignment WHERE id LIKE ? OR course_id LIKE ? or teacher_id LIKE ?");
        $stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
        $stmt->execute();
        return $stmt->get_result();
    }

}
?>