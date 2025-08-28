<?php
class Subject{
    private $db;

    public function __construct($dbConnection){
        $this->db = $dbConnection;
    }

    public function addSubject($subjectCode, $subjectName, $courseName){
        if(empty($subjectCode) || empty($subjectName) || empty($courseName)){
            throw new Exception("All fields are required");
        }else{
            $stmt = $this->db->prepare("Select id FROM courses WHERE courseName = ?");
            $stmt->bind_param("s", $courseName);
            $stmt->execute();
            $stmt->store_result();
            if($stmt->num_rows === 0 ){
                throw new Exception("Course does not exist");
            }else{
                $stmt->bind_result($courseID);
                $stmt->fetch();
                $stmt->close();

                $stmt = $this->db->prepare("SELECT id FROM subjects WHERE subjectCode = ?");
                $stmt->bind_param("s", $subjectCode);
                $stmt->execute();
                $stmt->store_result();
                if ($stmt->num_rows > 0) {
                    $stmt->close();
                    throw new Exception("Subject code already exists");
                }else{
                    $stmt->close();

                    $stmt = $this->db->prepare("SELECT id FROM subjects WHERE subjectName = ?");
                    $stmt->bind_param("s", $subjectName);
                    $stmt->execute();
                    $stmt->store_result();
                    if ($stmt->num_rows > 0) {
                        $stmt->close();
                        throw new Exception("Subject name already exists");
                    }else{
                        $stmt->close();

                        $stmt = $this->db->prepare("INSERT INTO subjects(subjectCode, subjectName, course_id) VALUES (?, ?, ?)");
                        $stmt->bind_param("ssi", $subjectCode, $subjectName, $courseID);
                        if (!$stmt->execute()) {
                            throw new Exception(" Failed to add  subject: " . $this->db->error);
                        }

                        $stmt->close();
                        return true;
                    }
                }
            }
        }
    }

    public function editSubject($subjectCode, $subjectName, $courseName){
        if(empty($subjectCode) || empty($subjectName) || empty($courseName)){
            throw new Exception("All fields are required");
        }else{
            $stmt = $this->db->prepare("Select id FROM courses WHERE courseName = ?");
            $stmt->bind_param("s", $courseName);
            $stmt->execute();
            $stmt->store_result();
            if($stmt->num_rows === 0 ){
                throw new Exception("Course does not exist");
            }else{
                $stmt->bind_result($courseID);
                $stmt->fetch();
                $stmt->close();

                $stmt = $this->db->prepare("SELECT id FROM subjects WHERE subjectCode = ? AND id != ?");
                $stmt->bind_param("si", $subjectCode, $id);
                $stmt->execute();
                $stmt->store_result();
                if ($stmt->num_rows > 0) {
                    $stmt->close();
                    throw new Exception("Subject code already exists");
                }else{
                    $stmt->close();

                    $stmt = $this->db->prepare("SELECT id FROM subjects WHERE subjectName = ? AND id != ?");
                    $stmt->bind_param("si", $subjectName, $id);
                    $stmt->execute();
                    $stmt->store_result();
                    if ($stmt->num_rows > 0) {
                        throw new Exception("Subject name already exists");
                    }else{
                        $stmt->close();

                        $stmt = $this->db->prepare("UPDATE subjects SET subjectName = ?, course_id = ? WHERE subjectCode = ?");
                        $stmt->bind_param("sis", $subjectName, $courseID, $subjectCode);
                        if(!$stmt->execute()){
                            throw new Exception("Failed to update subject: " .$this->db->error);
                        }
                        $stmt->close();
                        return true;
                    }
                }
            }
        }
    }

    public function deleteSubject($subjectCode){
        if(empty($subjectCode)){
            throw new Exception("All fields are required");
        }else{
            $stmt = $this->db->prepare("SELECT id FROM subjects WHERE subjectCode = ?");
            $stmt->bind_param("s", $subjectCode);
            $stmt->execute();
            $stmt->store_result();
            if($stmt->num_rows === 0){
                throw new Exception("Subject Code does not exist");
            }else{
                $stmt->close();

                $stmt = $this->db->prepare("DELETE FROM subjects WHERE subjectCode = ?");
                $stmt->bind_param("s", $subjectCode);
                if(!$stmt->execute()){
                    throw new Exception("Failed to delete subject");
                }
            }
        }
    }

    public function getSubjects(){
        $stmt = $this->db->prepare("
            SELECT 
            subjectCode, 
            subjectName, 
            courses.courseName AS courseName
            FROM subjects 
            JOIN courses ON subjects.course_id = courses.id
        ");
        $stmt->execute();
        return $stmt->get_result();
    }

    public function assignTeacher($subjectName,$teacherName){
        if(empty($subjectName) || empty($teacherName)){
            throw new Exception("all fields are required");
        }

        $stmt = $this->db->prepare("SELECT id FROM users WHERE fullName = ? AND role = 'teacher'");
        $stmt->bind_param("s", $teacherName);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows === 0){
            throw new Exception("Teacher does not exist");
        }
        $stmt->bind_result($teacherID);
        $stmt->fetch();
        $stmt->close();

        $stmt = $this->db->prepare("SELECT id, course_id FROM subjects WHERE subjectName = ?");
        $stmt->bind_param("s", $subjectName);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows === 0){
            throw new Exception("Subject name does not exists");
        }
        $stmt->bind_result($subjectID, $subjectCourseID);
        $stmt->fetch();
        $stmt->close();


        $stmt = $this->db->prepare("SELECT course_id FROM course_assignment WHERE teacher_id = ?");
        $stmt->bind_param("i", $teacherID);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows === 0) {
            $stmt->close();
            throw new Exception("Teacher is not assigned to any course");
        }
        $stmt->bind_result($teacherCourseID);
        $stmt->fetch();
        $stmt->close();

        if($teacherCourseID !== $subjectCourseID){
            throw new Exception("Teacher cannot teach the subject");
        }

        $stmt = $this->db->prepare("SELECT id FROM subject_assignment WHERE subject_id = ? AND teacher_id = ?");
        $stmt->bind_param("ii", $subjectID, $teacherID);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows > 0){
            throw new Exception("Teacher already assigned to this subject");
        }
        $stmt->close();

        $stmt = $this->db->prepare("INSERT into subject_assignment(subject_id, teacher_id) VALUES (?, ?)");
        $stmt->bind_param("ii",$subjectID, $teacherID);
        if(!$stmt->execute()){
            throw new Exception("Failed to assign subject: " .$this->db->error);
        }
        $stmt->close();
        return true;
    }

    public function editAssignTeacher($id, $subjectName, $teacherName){
        if(empty($id) || empty($subjectName) || empty($teacherName)){
            throw new Exception("all fields are required");
        }

        $stmt = $this->db->prepare("SELECT id FROM users WHERE fullName = ? AND role = 'teacher'");
        $stmt->bind_param("s", $teacherName);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows === 0){
            throw new Exception("Teacher does not exist");
        }
        $stmt->bind_result($teacherID);
        $stmt->fetch();
        $stmt->close();

        $stmt = $this->db->prepare("SELECT id, course_id FROM subjects WHERE subjectName = ?");
        $stmt->bind_param("s", $subjectName);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows === 0){
            throw new Exception("Subject name does not exists");
        }
        $stmt->bind_result($subjectID, $subjectCourseID);
        $stmt->fetch();
        $stmt->close();


        $stmt = $this->db->prepare("SELECT course_id FROM course_assignment WHERE teacher_id = ?");
        $stmt->bind_param("i", $teacherID);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows === 0) {
            $stmt->close();
            throw new Exception("Teacher is not assigned to any course");
        }
        $stmt->bind_result($teacherCourseID);
        $stmt->fetch();
        $stmt->close();

        if($teacherCourseID !== $subjectCourseID){
            throw new Exception("Teacher cannot teach the subject");
        }

        $stmt = $this->db->prepare("SELECT id FROM subject_assignment WHERE subject_id = ? AND teacher_id = ?");
        $stmt->bind_param("ii", $subjectID, $teacherID);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows > 0){
            throw new Exception("Teacher already assigned to this subject");
        }
        $stmt->close();

        $stmt = $this->db->prepare("SELECT id FROM subject_assignment WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows === 0 ){
            throw new Exception("ID does not exist");
        }
        $stmt->close();

        $stmt = $this->db->prepare("UPDATE subject_assignment SET subject_id = ?, teacher_id = ? WHERE id = ?");
        $stmt->bind_param("ssi", $subjectID, $teacherID, $id);
        if(!$stmt->execute()){
            throw new Exception("Failed to update" .$this->db->error);
        }
        $stmt->close();
        return true;
    }

    public function deleteAssignTeacher($id){
        if(empty($id)){
            throw new Exception("all fields are required");
        }
        $stmt = $this->db->prepare("SELECT id FROM subject_assignment WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows === 0 ){
            throw new Exception("ID does not exist");
        }
        $stmt->close();

        $stmt = $this->db->prepare("DELETE FROM subject_assignment WHERE id = ?");
        $stmt->bind_param("i", $id);
        if(!$stmt->execute()){
            throw new Exception("Failed to delete" .$this->db->error);
        }
        $stmt->close();
        return true;
    }

    public function getAssignSubject(){
        $stmt = $this->db->prepare("
            SELECT
                subject_assignment.id AS id,
                subjects.subjectName as subjectName,
                users.fullName as teacherName
            FROM subject_assignment
            JOIN subjects ON subject_assignment.subject_id = subjects.id
            JOIN users ON subject_assignment.teacher_id = users.id   
        ");
        $stmt->execute();
        return $stmt->get_result();
    }

    public function searchSubject($searchTerm){
        $searchTerm = "%" . $searchTerm . "%";
        $stmt = $this->db->prepare("SELECT subjectCode, subjectName, course_id FROM subjects WHERE subjectCode LIKE ? OR subjectName LIKE ? OR course_id LIKE ?");
        $stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm, $searchTerm);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function searchAssignTeacher($searchTerm){
        $searchTerm = "%" . $searchTerm . "%";
        $stmt = $this->db->prepare("SELECT * FROM subject_assignment WHERE id LIKE ? OR subject_id LIKE ? OR teacher_id LIKE ?");
        $stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
        $stmt->execute();
        return $stmt->get_result();
    }
}
?>