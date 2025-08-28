<?php 
class Account{

    private $db;

    public function __construct($dbConnection){
        $this->db = $dbConnection;
    }

    public function login($email, $password){
        if(empty($email) || empty($password)){
        throw new Exception("Incorrect email or password!");
        }
        elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            throw new Exception("Incorrect email or password!");
        }else{
            $stmt = $this->db->prepare("SELECT id,email,password,role FROM users WHERE email = ?");
            $stmt->bind_param("s",$email);
            $stmt->execute();
            $result = $stmt->get_result();

            if($result && $result->num_rows === 1){
                $user = $result->fetch_assoc();
                if(password_verify($password,$user['password'])){
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['role'] = $user['role'];

                    if($user['role'] === 'admin'){
                        header("Location: ./admin/dashboard.php");
                    }
                    if($user['role'] === 'teacher'){
                        header("Location: ./teacher/dashboard.php");
                    }
                    if($user['role'] === 'student'){
                        header("Location: ./student/dashboard.php");
                    }
                    exit();
                }else{
                    throw new Exception("Incorrect email or password!");
                }
            }else{
                throw new Exception("Incorrect email or password!");
            }
        }
    }
}
?>