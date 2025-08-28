<?php
class User{
    private $db;

    public function __construct($dbConnection){
        $this->db = $dbConnection;
    }

    public function createUser($userCode, $name, $email, $password, $retype, $role){
        if(empty($name) || empty($email) || empty($password) || empty($retype) || empty($userCode)){
            throw new Exception("All fields are required");
        }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            throw new Exception("Invalid Email");
        }elseif($password !== $retype){
            throw new Exception("Password does not match");
        }else{
            $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();
            if($stmt->num_rows > 0){
                throw new Exception("Email existed");
            }else{
                $stmt->close();

                $stmt =$this->db->prepare("SELECT id FROM users WHERE userCode = ?");
                $stmt->bind_param("s", $userCode);
                $stmt->execute();
                $stmt->store_result();
                if($stmt->num_rows > 0){
                    throw new Exceptio("ID existed");
                }else{
                    $stmt->close();

                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $this->db->prepare("INSERT INTO users(userCode, fullName, email, password, role) VALUES (?, ?, ?, ?, ?)");
                    $stmt->bind_param("sssss", $userCode, $name,$email,$hashedPassword, $role);
                    if (!$stmt->execute()) {
                        throw new Exception("Failed to create user: " . $this->db->error);
                    }
                    return true;
                    stmt->close();
                }
            }
        }

    }

    public function editUser($userCode, $newPassword, $newRetype){
        if(empty($userCode) || empty($newPassword) || empty($newRetype)){
            throw new Exception("All fields are required");
        }elseif($newPassword !== $newRetype){
            throw new Exception("Password does not match");
        }else{
            $stmt =$this->db->prepare("SELECT id FROM users WHERE userCode = ?");
            $stmt->bind_param("s", $userCode);
            $stmt->execute();
            $stmt->store_result();
            if($stmt->num_rows === 0){
                throw new Exceptio("ID does not exist");                
            }else{
                $stmt->close();

                $newHashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                $stmt = $this->db->prepare("UPDATE users SET password = ?");
                $stmt->bind_param("s", $newHashedPassword);
                if(!$stmt->execute()){
                    throw new Exception("Failed to reset password" .$this->db->error);
                }
                return true;
                $stmt->close();
            }
        }
    }

    public function deleteUser($userCode){
        if(empty($userCode)){
            throw new Exception("All fields are required");
        }else{
            $stmt =$this->db->prepare("SELECT id FROM users WHERE userCode = ?");
            $stmt->bind_param("s", $userCode);
            $stmt->execute();
            $stmt->store_result();
            if($stmt->num_rows === 0){
                throw new Exception("ID does not exist");                
            }else{
                $stmt->close();

                $stmt =$this->db->prepare("DELETE FROM users WHERE userCode = ?");
                $stmt->bind_param("s", $userCode);
                if(!$stmt->execute()){
                    throw new Exception("Failed to delete user" .$this->db->error);
                };
                return true;
                $stmt->close();
            }
        }
    }

    public function searchUsersByRole($role, $searchTerm) {
        $searchTerm = "%" . $searchTerm . "%";
        $stmt = $this->db->prepare("SELECT * FROM users WHERE role = ? AND (fullName LIKE ? OR userCode LIKE ? OR email LIKE ?)");
        $stmt->bind_param("ssss", $role, $searchTerm, $searchTerm, $searchTerm);
        $stmt->execute();
        return $stmt->get_result();
    }

    //get all users by role
    public function getUsersByRole($role){
        $stmt = $this->db->prepare("SELECT userCode, fullName, email FROM users WHERE role = ?");
        $stmt->bind_param("s", $role);
        $stmt->execute();
        return $stmt->get_result();
    }
}
?>