<?php
include_once __DIR__ . '/../../core/Controller.php';
class BookController extends Controller{
    private BookingService $bookingService;
    private UserService $userService;
    
    public function __construct(BookingService $service,UserService $userService) {
        $this->bookingService = $service;
        $this->userService = $userService;
    }

    public function bookingDashboard(){
        //get user info
        $uid= $_SESSION['uid'];
        $userType = $_SESSION['type'];
        // get location list
        $locations = $this->bookingService->getAllLocations();
        //get booking list
        if($userType === 0){
            //get all booking 
            $bookings = $this->bookingService->getAllBooking();
        }else{
            $bookings = $this->bookingService->getAllBookingByUserId($uid);
        }
        
        $this->render('Booking',['locations'=>$locations,
            'booking'=>$bookings
            ]);
        
    }

    public function addNewBooking(){
        //get locations
        $locations = $this->bookingService->getAllLocations();
        //get user type
        $userType = $_SESSION['type'];
         //get all clients
        $users = $this->userService->getAllClients();
       
            
        if($_SERVER['REQUEST_METHOD']=='POST'){
            if($userType === 0){
                $uid= $_POST['userId'];
            }else{
                $uid= $_SESSION['uid'];
            }

            $locationId = $_POST['locationId'];
            $date =$_POST['sDate'];
            $startTime =$_POST['sTime'];
            $duration = $_POST['duration'];
            //valiation
            if(empty($locationId)|| empty($date)|| empty($startTime) || empty($duration)){
                if($userType === 0){
                    $this->render('add_new_booking',["locations" => $locations,'booking'=>$_POST,
                   "users"=>$users
                    ]);
                }else{
                    $this->render('add_new_booking',["locations" => $locations,'booking'=>$_POST]);
                }
                
                $this->render("Message", ["msg" => "Fields can not be empty"]);
                exit;
            }
            
            $time = explode(":", $startTime);
            $time[0]+=$duration;
            $endTime= implode(":",$time);
                 
            //check booking time
           if ($startTime < "10:00" || $startTime > "22:00") {
                if($userType === 0){
                    $this->render('add_new_booking',["locations" => $locations,'booking'=>$_POST,
                   "users"=>$users
                    ]);
                }else{
                    $this->render('add_new_booking',["locations" => $locations,"booking"=>$_POST]);
                }
                
                $this->render("Message", ["msg" => "Invaild start time. Daily booking time from 10:00 to 22:00."]);
                exit;
            }
            //check end time
            if($endTime > "22:00"){
                if($userType === 0){
                    $this->render('add_new_booking',["locations" => $locations,'booking'=>$_POST,
                   "users"=>$users
                    ]);
                }else{
                    $this->render('add_new_booking',["locations" => $locations,'booking'=>$_POST]);
                }
                
                $this->render("Message", ["msg" => "Invaild duration. Daily booking time from 10:00 to 22:00."]);
                exit;
            }

            //check booking date
            if($date < date("Y-m-d")){
                if($userType === 0){
                    $this->render('add_new_booking',["locations" => $locations,'booking'=>$_POST,
                   "users"=>$users
                    ]);
                }else{
                    $this->render('add_new_booking',["locations" => $locations,'booking'=>$_POST]);
                }
                
                $this->render("Message", ["msg" => "Invaild date."]);
                exit;
            }

            //determine whether location is available
            //get avaliable location list
            $locations = $this->bookingService->getAvailableLocations();
            $availableId = array();
            foreach($locations as $location){
                $availableId[] = $location->getId();
            }
            if(!in_array($locationId,$availableId)){
                if($userType === 0){
                    $this->render('add_new_booking',["locations" => $locations,'booking'=>$_POST,
                   "users"=>$users
                    ]);
                }else{
                    $this->render('add_new_booking',["locations" => $locations,'booking'=>$_POST]);
                }
         
                $this->render("Message", ["msg" => "Invaild location. Please check available locations."]);
                exit;
            }
            

            //save
            $bookingInformation = new BookingInformation();
            $bookingInformation->setBookingDate($date);
            $bookingInformation->setStartTime($startTime);
            $bookingInformation->setDuration($duration);
            $bookingInformation->setEndTime($endTime);
            $bookingInformation->setLocationId($locationId);         
            $bookingInformation->setUId($uid);
            //get location detail
            $locationDetail = $this->bookingService->getLocationById($locationId);
            $bookingInformation->setLocationName($locationDetail->getName());

            $result = $this->bookingService->addNewBooking($bookingInformation);
            if ($result > 0){
                // Successfully added new booking, redirect to notification page
                //get cost fee               
                $fee = $locationDetail->getCostPerHour();
                //calculate
                $totalFee = $fee*$duration;
                $this->render('Notification',['cost'=>$totalFee,
                    'book'=>$bookingInformation
                ]);
                exit;
            }else{
                // Failed to add new location, show error message
                $this->render("Message", ["msg" => "Failed to book. Please try again."]);
                exit;
            }

        }else{
            if($userType === 0){
                //choose user
                $this->render("add_new_booking",["locations"=>$locations,"users"=>$users]);
            }else{
                $this->render("add_new_booking",["locations"=>$locations]);
            }
            
            
        }

    }

    public function viewAvailableLocations(){
        //get user type
        $type= $_SESSION['type'];
        //get locations
        $locations = $this->bookingService->getAvailableLocations();
        if ($type === 0){
            //render admin location list
            $this->render("Admin",["locations"=>$locations]);
        }else{         
            //render list view
            $this->render("add_new_booking",["locations"=>$locations]);

        }      
    }



    public function history(){
        //get user id
        $uid= $_SESSION['uid'];
      
        //get booking list
        $bookings = $this->bookingService->getHistory($uid);
        $this->render('History',['booking'=>$bookings ]);

    }

    public function updateBooking(){
        $id = $_POST['id'];
        //get user type
        $userType = $_SESSION['type'];
        //check time
        $bookingDetail= $this->bookingService->getBookingById($id);
        $sTime = $bookingDetail->getStartTime();
        $date = $bookingDetail->getBookingDate();
        $bookingDate = $date." ".$sTime;
        //get locations
        $locations = $this->bookingService->getAllLocations();
        $booking = $this->bookingService->getBookingById($id);
        //check time
        //client && session is started
        if($userType===1 &&date("Y-m-d H:i:s")>$bookingDate){
            //redirect to amdin page
            $_SESSION['message'] = "Booking session is started. You can not update it! Please contract with administrator";
            header("Location: /assignment/public/bookingDashboard");
            exit;
        }
        
       if($userType===0){
        //get all clients
        $users = $this->userService->getAllClients();
        $this->render('update_booking',[
                'locations'=>$locations,
                'booking'=>$booking,
                'users'=>$users 
            ]);

       }else{

            $this->render('update_booking',[
                'locations'=>$locations,
                'booking'=>$booking
            ]);
       }

        

    }


    public function update(){
        $id =$_POST['id'];
        $locationId = $_POST['locationId'];
        $date =$_POST['sDate'];
        $startTime =$_POST['sTime'];
        $duration = $_POST['duration'];
        $userType = $_SESSION['type'];
        if($userType===0){
            $uid = $_POST['userId'];
        }else{
            $uid = $_SESSION['uid'];
        }
    
        
        $time = explode(":", $startTime);
        $time[0]+=$duration;
        $endTime= implode(":",$time);

        $bookInformation = new BookingInformation();
        $bookInformation->setId($id);
        $bookInformation->setBookingDate($date);
        $bookInformation->setStartTime($startTime);
        $bookInformation->setDuration($duration);
        $bookInformation->setEndTime($endTime);
        $bookInformation->setLocationId($locationId);    
        $bookInformation->setUId($uid);
        
        $locations = $this->bookingService->getAllLocations();
        $users = $this->userService->getAllClients();
        //return data
        $rData = array();
        $rData['locations'] = $locations;
        $rData['booking'] = $bookInformation;
        if($userType === 0){
            $rData['users'] = $users;
        }
        //valiation
        if(empty($locationId)|| empty($date)|| empty($startTime) || empty($duration)){
           
            $this->render('update_booking',$rData);     
            $this->render("Message", ["msg" => "Fields can not be empty"]);
            exit;
        }
        //check booking time
        if ($startTime < "10:00" || $startTime > "22:00") {
            $this->render('update_booking',$rData);   
            $this->render("Message", ["msg" => "Invaild start time. Daily booking time from 10:00 to 22:00."]);
            exit;
        }
        //check end time
        if($endTime > "22:00"){
            $this->render('update_booking',$rData);   
            $this->render("Message", ["msg" => "Invaild duration. Daily booking time from 10:00 to 22:00."]);
            exit;
        }

        //check booking date
        if($date < date("Y-m-d")){
            $this->render('update_booking',$rData);
            $this->render("Message", ["msg" => "Invaild date."]);
            exit;
        }

        //get avaliable location list
            $locations = $this->bookingService->getAvailableLocations();
            $availableId = array();
            foreach($locations as $location){
                $availableId[] = $location->getId();
            }
            if(!in_array($locationId,$availableId)){
                $this->render('update_booking',$rData);   
                $this->render("Message", ["msg" => "Invaild location. Please check available locations."]);
                exit;
        }

        //get location detail
        $locationDetail = $this->bookingService->getLocationById($locationId);
        $bookInformation->setLocationName($locationDetail->getName());
        //save
        $result = $this->bookingService->updateBooking($id,$bookInformation);
        if($result>0){
                // Successfully added new booking, redirect to notification page
                //get cost fee               
                $fee = $locationDetail->getCostPerHour();
                //calculate
                $totalFee = $fee*$duration;
                $this->render('Notification',['cost'=>$totalFee,
                    'book'=>$bookInformation
                ]);
                exit;
        }elseif($result==0){
                $_SESSION['message'] = "Please change details.";
                $this->render('update_booking',$rData);  
                exit;
        }

    }


    public function cancelBooking(){
        //get data
        $id = $_POST['id'];
        //get user info
        $userType = $_SESSION['type'];
        //check time
        $bookingDetail= $this->bookingService->getBookingById($id);
        $sTime = $bookingDetail->getStartTime();
        $date = $bookingDetail->getBookingDate();
        $bookingDate = $date." ".$sTime;
        //client && session is started
        if($userType===1 && date("Y-m-d H:i:s")>$bookingDate){
            //redirect to booking page
            $_SESSION['message'] = "Booking session is started. You can not cancel it!";
            header("Location: /assignment/public/bookingDashboard");
            exit;
        }

        $result = $this->bookingService->cancelBooking($id);
        if($result > 0){
            //redirect to booking page
            $_SESSION['message'] = "Successfully deleted booking.";
            header("Location: /assignment/public/bookingDashboard");
            exit; 
        }else{
                $this->render("Message",["msg"=>"Failed to delete booking. Please try again."]);
                exit;
        }
    }


    public function search(){
        //get data
        $name = $_GET['name'];
        $description = $_GET['description'];
        $studioNum = $_GET['studioNum'];
        $cost = $_GET['cost'];

        $location = new Location();
        $location->setName($name);
        $location->setDescription($description);
        $location->setCostPerHour(floatval($cost));
        $location->setStudioNum(intval($studioNum));

     

        if(empty($name) && empty($description) && empty($studioNum) && empty($cost) ){
            //redirect to amdin page
            $_SESSION['message'] = "Please enter at least one field!";
            if($_SESSION['type'] === 0){
                header("Location: /assignment/public/locationDashboard");
            }else{
                header("Location: /assignment/public/bookingDashboard");
            }
        }else{
            $locations = $this->bookingService->searchLocations($location);
            if($_SESSION['type'] === 0){
                $this->render('Admin',['locations'=>$locations]);
            }else{
                $this->render("add_new_booking",["locations"=>$locations]);
            }
           


            
        }

    }

}
?>