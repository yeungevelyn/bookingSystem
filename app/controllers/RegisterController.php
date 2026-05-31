<?php
include_once __DIR__ . '/../../core/Controller.php';
// include __DIR__ . '/../models/User.php';
class RegisterController extends Controller{
    private UserService $userService;
    
    public function __construct(private UserService $service) {
        $this->userService = $service;
    }

    public function validation_empty(string $data){
        //validate input 
        if ($data === '' || $data === null) {
            $this->render("Message",['msg' => "Please fill in all the field"]);
            return false;
        }else {
            return true;
        }
    }

    public function validation_email(string $email){
        //validate email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->render("Message",['msg' => "Invalid email format. Please enter a valid email address"]);
            return false;
        }else {
            return true;
        }
    }

    public function validation_phone(string $phone){
        //validate phone number format
        if (!preg_match("/^\d{10}$/", $phone)) {
            $this->render("Message",['msg' => "Invalid phone number format. Please enter a 10-digit phone number"]);
            return false;       
        }else {
            return true;
        }
    }

    public function validation_password(string $password, string $confirm_password){
        //validate password strength and confirm password match
         if (strlen($password) < 8) {
            //validate password strength    
            $this->render("Message",['msg' => "Password must be at least 8 characters long."]);
            return false;
        }elseif ($password !== $confirm_password) {
            //validate password and confirm password match
            $this->render("Message",['msg' => "Password and confirm password do not match. Please try again."]);
            return false;
        }else {
            return true;
        }
    }

    public function register(){
        $this->render_html('register');
        //get data
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $firstName=$_POST['firstName'];
            $lastName=$_POST['lastName'];
            $phone=$_POST['phone'];
            $email=$_POST['email'];
            $password=$_POST['password'];
            $confirm_password=$_POST['confirm_password'];
            $type = $_POST['type'];

        //validation empty
            if ($this->validation_empty($firstName) && $this->validation_empty($lastName) && $this->validation_empty($phone)
                && $this->validation_empty($email) && $this->validation_empty($password) && $this->validation_empty($confirm_password)) {
                 //validate  format
                if($this->validation_email($email)&& $this->validation_phone($phone) && $this->validation_password($password,$confirm_password)){
                    //save data
                    
                    //check email 
                    $num = $this->userService->checkEmail($email);
                    if($num !== 0 ){
                        $this->render("Message",['msg' => "The email address is already registered. Please try again with a different email address"]);
                        exit;
                    }
                       //insert
                    $id = $this->userService->insertUser($firstName,$lastName,$phone,$email,$password,$type);      
                    if($id > 0){
                        //set id into session
                        $_SESSION['uid']=$id;
                        $_SESSION['type']=$type;
                        $_SESSION['firstName']=$firstName;
                        //render success page
                        header("Location: /assignment/public/registerSuccessfully");
                            
                    }else {
                        $this->render('Message', ['msg' => "Failed to create user account. Please try again."]);
                    }
                }
            }
        }        
    }

    public function success(){
        $this->render('RegisterSuccessfully');
    }



}
?>