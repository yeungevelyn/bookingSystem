<?php
include_once __DIR__ . '/../../core/Controller.php';
class AdminController extends Controller{

    private BookingService $bookingService;
    private UserService $userService;
    
    public function __construct(BookingService $bookingService, UserService $userService) {
        $this->bookingService = $bookingService;
        $this->userService = $userService;

    }
    public function adminDashboard(){      
        // get location list
        $locations = $this->bookingService->getAllLocations();
        $this->render('Admin', ['locations' => $locations]);
    }

    public function addNewLocation(){
        if($_SERVER['REQUEST_METHOD'] === 'POST'){    
            //get data
            $locationName= $_POST['location'];
            $locationDescription = $_POST['description'];
            $studioNum = (int)$_POST['studio_num'];
            $costPerHour = $_POST['cost_per_hour'];
            if(empty($locationName)|| empty($locationDescription)|| empty($studioNum) || empty($costPerHour)){
                $this->render('add_new_location',["location" => $_POST]);
                $this->render("Message", ["msg" => "Fields can not be empty."]);
                exit;
            }

            //check location name
            $names = $this->bookingService->getLocationNames();

            if(in_array($locationName,$names)){
                //error msg
                $this->render('add_new_location',["location" => $_POST]);
                $this->render("Message", ["msg" => "Duplicated name. Please change another name."]);
                exit;
            }else{
                //add
                $result =$this->bookingService->addNewLocation($locationName, $locationDescription, intval($studioNum), floatval($costPerHour));

                if($result > 0){
                    // Successfully added new location, show success message, redirect 
                    $_SESSION['message']=  "Location added successfully.";
                    header("Location: /assignment/public/locationDashboard");
                    exit;
                }else{
                    // Failed to add new location, show error message
                    $this->render_html('add_new_location');
                    $this->render("Message", ["msg" => "Failed to add new location. Please try again."]);
                    exit;
                }
            }
        }else{
             $this->render('add_new_location');
    
        }
    }

    public function editLocation(){      
        //get id
        $locationId = $_POST['id'];
        //get information
        $location = $this->bookingService->getLocationById($locationId);
        $this->render("update_location",["location"=>$location]);
       
    }

    public function save(){
        //get data
        $location = new Location();
        $id =$_POST['id'];
        $locationName = $_POST['name'];
        $location->setId($id);
        $location->setName($locationName);
        $location->setStudioNum($_POST['studio_num']);
        $location->setDescription($_POST['description']);
        $location->setCostPerHour($_POST['cost_per_hour']);

        if(empty($_POST['studio_num'])|| empty($_POST['description']) || empty($_POST['cost_per_hour'])){
            $this->render("update_location",["location"=>$location]);
            $this->render("Message", ["msg" => "Fields can not be empty."]);
            exit;
        }

        // check location name
        $locationDetail = $this->bookingService->getLocationById($id);
        if($locationName!== $locationDetail->getName()){
            //error msg
            $this->render("update_location",["location"=>$location]);
            $this->render("Message", ["msg" => "You can not change location name."]);
            exit;
        }else{
            //update
            $result = $this->bookingService->updateLocation($id,$location);
            if($result>0){
                //redirect to amdin page
                $_SESSION['message'] = "Successfully edited the location.";
                header("Location: /assignment/public/locationDashboard");
                exit;
            }elseif($result==0){
                $_SESSION['message'] = "Please change details.";
                $this->render("update_location",["location"=>$location]);
                exit;
            }

        }
    }



    public function deleteLocation(){
        //get id 
        $locationId = $_POST['id'];

        $result = $this->bookingService->deleteLocation($locationId);
        if($result > 0){
            //redirect to amdin page
            $_SESSION['message'] = "Successfully deleted location.";
            header("Location: /assignment/public/locationDashboard");
            exit; 
        }else{
            $this->render("Message",["msg"=>"Failed to delete the location. Please try again."]);
        }

    }
    
    public function viewFullyBookedLocations(){        
        //get locations
        $locations = $this->bookingService->getFullyBookedLocationss();     
        //render admin location list
        $this->render("Admin",["locations"=>$locations]);
            
    }

    public function allClients(){
        //get clients list
        $users = $this->userService->getAllClients();
        $this->render('view_user_dashboard',['users'=>$users]);
    }


    public function activeBookingClients(){
        //get client list
        $users = $this->userService->getActiveBookingClients();
        $this->render('view_user_dashboard',['users'=>$users]);
    }

}

?>