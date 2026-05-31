<?php
include_once __DIR__ . '/../../core/Controller.php';
// include __DIR__ . '/../models/User.php';

class LoginController extends Controller{

    private UserService $userService;
    
    public function __construct(UserService $service) {
        $this->userService = $service;
    }
    

    public function login(){
        $this->render_html('login');
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $email=$_POST['email'];
            $password=md5($_POST['password']);
            if(empty($email)|| empty($password)){
                $this->render('Message', [
                    'msg' => 'Fields can not be empty!'
                ]);
                exit;
            }
            //get data from database       
            $user = $this->userService->checkLogin($email,$password);
            if($user !== null){
                //set information into session
                $_SESSION['uid']=$user->getUid();
                $_SESSION['firstName']=$user->getFirstName(); 
                //determine user type 
                $userType = $user->getType();
                $_SESSION['type']= $userType;
                if($userType === 0){
                    //go to admin dashboard
                    header("Location: /assignment/public/locationDashboard");
                    exit;                
                }else{
                    //go to booking dashboard
                    header("Location: /assignment/public/bookingDashboard");
                    exit;  
                }               
                
             }else{       
                $this->render('Message', [
                    'msg' => 'The name/password combination entered is not valid'
                ]);
                exit;
                   
            }
           
        }

    }

    public function logout(){
        //destroy session
        session_destroy();
        // redirect to login page
        header("Location: /assignment/public/login");
        exit;

    }


}
?>