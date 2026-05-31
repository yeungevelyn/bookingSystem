<?php
include_once __DIR__ . '/entity/Location.php';
include_once __DIR__ . '/entity/BookingInformation.php';
class BookingService {
    private mysqli $conn;

    public function __construct(mysqli $conn){
        $this->conn = $conn;
    }

    private function locationDataCover (array $row): Location{
        $location = new Location();
       
        $location->setId($row['LOCATION_ID']);
        $location->setName($row['LOCATION_NAME']);
        $location->setDescription($row['LOCATION_DESCRIPTION']);
        $location->setStudioNum($row['STUDIO_NUM']);
        $location->setCostPerHour($row['COST_PER_HOUR']);

        return $location;
    }

    private function bookingDataCover (array $row): BookingInformation{
        $bookingInformation = new BookingInformation();
       
        $bookingInformation->setId($row['ID']);
        $bookingInformation->setBookingDate($row['BOOKING_DATE']);
        $bookingInformation->setStartTime($row['START_TIME']);
        $bookingInformation->setEndTime($row['END_TIME']);
        $bookingInformation->setDuration($row['DURATION']);
        $bookingInformation->setLocationId($row['LOCATION_ID']);
        $bookingInformation->setLocationName($row['LOCATION_NAME']);
        $bookingInformation->setUId($row['USER_ID']);
        return $bookingInformation;
    }


    public function getLocationNames(): array{
        $locationNames = array();
     
        $stmt=$this->conn->prepare("SELECT LOCATION_NAME FROM LOCATIONS");
        $stmt->execute();
        $result = $stmt->get_result();

        //fetch data
        while ($row = $result->fetch_assoc()) {
            $locationNames[] = $row['LOCATION_NAME'];
        }        
        
        $result ->free_result();
        $stmt->close();
       
       
        return $locationNames;
    }


    public function getAllLocations() : array {
       
        $locations = array();
       
        $stmt = $this->conn->prepare("SELECT * FROM LOCATIONS");
        $stmt->execute();

        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $location = $this->locationDataCover($row);
            $locations[] = $location;
        }

        $result ->free_result();
        $stmt->close();
       

        return $locations;
    }

    public function getLocationById(int $id): Location{
       
        $sql = "SELECT * FROM LOCATIONS WHERE location_id=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i",$id);
        $stmt->execute();

        $result = $stmt->get_result();
        $data = $result->fetch_assoc();
    
        $location = $this->locationDataCover($data);

        $result ->free_result();
        $stmt->close();
       
       
         return $location;

    }

    public function addNewLocation(string $name, string $description, int $studioNum, float $costPerHour) : int {
        $sql = "INSERT INTO LOCATIONS (location_name, location_description, studio_num, cost_per_hour) VALUES (?, ?, ?, ?)";
        $affected_rows = 0;
       
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssid", $name, $description, $studioNum, $costPerHour);
        $stmt->execute();
        
        $affected_rows = $stmt->affected_rows;
       
       
        return $affected_rows;
    }


    public function updateLocation(int $id, Location $location ): int{
        $sql = "UPDATE LOCATIONS SET location_description=?, studio_num=?, cost_per_hour=? WHERE location_id =?  ";
        $affected_rows = 0;
        $description = $location->getDescription();
        $studioNum = $location->getStudioNum();
        $costPerHour = $location->getCostPerHour();
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sidi", $description, $studioNum, $costPerHour,$id);
        $stmt->execute();

        $affected_rows = $stmt->affected_rows;
    

        $stmt->close();
       

        return $affected_rows;
    }

    public function deleteLocation (int $id): int{
        $sql ="DELETE FROM LOCATIONS WHERE location_id =?";
        $affected_rows = 0;
      
        $stmt = $this->conn->prepare($sql);
        $stmt -> bind_param("i",$id);
        $stmt->execute();

        $affected_rows = $stmt->affected_rows;
        $stmt->close();
       
      
        return $affected_rows;
    }

    public function getAllBooking ():array{
        $sql ="SELECT b.ID, b.BOOKING_DATE, b.START_TIME, b.END_TIME, b.DURATION, b.LOCATION_ID, b.USER_ID, l.LOCATION_NAME, u.EMAIL
                FROM BOOKING_INFORMATION b LEFT JOIN USERS u ON u.ID = b.USER_ID LEFT JOIN LOCATIONS l ON b.LOCATION_ID = l.LOCATION_ID;";
        $bookingList = array();
      
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        $result = $stmt->get_result();
        //fetch data
        while ($row = $result->fetch_assoc()){
            $bookingInformation = $this->bookingDataCover($row);
            //add email column
            $bookingInformation->setEmail($row['EMAIL']);
            $bookingList[] = $bookingInformation;
        }

        $result->free_result();
        $stmt->close();
       
       
        return $bookingList;
    }

    public function getAllBookingByUserId (int $uid):array{
        $sql ="SELECT * FROM BOOKING_INFORMATION b Left join LOCATIONS l on b.LOCATION_ID = l.LOCATION_ID
            WHERE DATE_FORMAT(TIMESTAMP(b.BOOKING_DATE, b.END_TIME), '%Y-%m-%d %H:%i')>=DATE_FORMAT(NOW(), '%Y-%m-%d %H:%i')
            AND b.user_id=?;";
        $bookingList = array();
      
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $uid);
        $stmt->execute();

        $result = $stmt->get_result();
        //fetch data
        while ($row = $result->fetch_assoc()){
            $bookingInformation = $this->bookingDataCover($row);
            $bookingList[] = $bookingInformation;
        }

        $result->free_result();
        $stmt->close();
       
       
        return $bookingList;
    }

     public function getBookingById (int $id): BookingInformation{
        $sql ="SELECT * FROM BOOKING_INFORMATION b Left join LOCATIONS l on b.LOCATION_ID = l.LOCATION_ID WHERE ID=?";
        $bookingInformation = new BookingInformation();
       
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        //fetch data
        while ($row = $result->fetch_assoc()){
            $bookingInformation = $this->bookingDataCover($row);
        }

        $result->free_result();
        $stmt->close();
       
      
        return $bookingInformation;
    }

    public function getHistory(int $uid): array{
        $sql = "SELECT * FROM BOOKING_INFORMATION b Left join LOCATIONS l on b.LOCATION_ID = l.LOCATION_ID 
                WHERE DATE_FORMAT(TIMESTAMP(b.BOOKING_DATE, b.END_TIME), '%Y-%m-%d %H:%i')<DATE_FORMAT(NOW(), '%Y-%m-%d %H:%i')
                AND USER_ID=?";
        $bookingList = array();
       
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $uid);
        $stmt->execute();

        $result = $stmt->get_result();
            //fetch data
        while ($row = $result->fetch_assoc()){
            $bookingInformation = $this->bookingDataCover($row);
            $bookingList[]=$bookingInformation;
        }

        $result->free_result();
        $stmt->close();
       
       
        return $bookingList;

    }


    public function addNewBooking(BookingInformation $bookingInformation) : int {
        $sql = "INSERT INTO BOOKING_INFORMATION (BOOKING_DATE, START_TIME, END_TIME, DURATION, LOCATION_ID,USER_ID) VALUES (?, ?, ?, ?, ?,?)";
        $affected_rows = 0;
        $date = $bookingInformation->getBookingDate();
        $sTime = $bookingInformation->getStartTime();
        $eTime = $bookingInformation->getEndTime();
        $duration = $bookingInformation->getDuration();
        $locationId = $bookingInformation->getLocationId();
        $uid = $bookingInformation->getUId();
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssiii", $date, $sTime, $eTime, $duration,$locationId,$uid);
        $stmt->execute();
        
        $affected_rows = $stmt->affected_rows;

        $stmt->close();
       
       
        return $affected_rows;
    }

    public function getAvailableLocations() : array {
        $sql = "SELECT * from LOCATIONS a WHERE a.LOCATION_ID NOT IN
            (SELECT b.LOCATION_ID LOCATION_ID from BOOKING_INFORMATION b left join LOCATIONS l on l.LOCATION_ID= b.LOCATION_ID
            where DATE_FORMAT(TIMESTAMP(b.BOOKING_DATE, b.END_TIME), '%Y-%m-%d %H:%i')>=DATE_FORMAT(NOW(), '%Y-%m-%d %H:%i')
            group by b.LOCATION_ID,l.STUDIO_NUM
            HAVING count(*)>= l.STUDIO_NUM);
            ";
                
        $availableLocations = array();
       
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        
        $result = $stmt->get_result();
        while($row=$result->fetch_assoc()){
            $location = $this->locationDataCover($row);
            $availableLocations[]=$location;
        }
        $result->free_result();
        $stmt->close();
       
    
        return $availableLocations;
    }

    public function getFullyBookedLocationss() : array {
        $sql = "SELECT * from LOCATIONS a WHERE a.LOCATION_ID IN
            (SELECT b.LOCATION_ID LOCATION_ID from BOOKING_INFORMATION b left join LOCATIONS l on l.LOCATION_ID= b.LOCATION_ID
            where DATE_FORMAT(TIMESTAMP(b.BOOKING_DATE, b.END_TIME), '%Y-%m-%d %H:%i')>=DATE_FORMAT(NOW(), '%Y-%m-%d %H:%i')
            group by b.LOCATION_ID,l.STUDIO_NUM
            HAVING count(*)>= l.STUDIO_NUM);";
                
        $availableLocations = array();
       
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        
        $result = $stmt->get_result();
        while($row=$result->fetch_assoc()){
            $location = $this->locationDataCover($row);
            $availableLocations[]=$location;
        }
        $result->free_result();
        $stmt->close();
       
    
        return $availableLocations;
    }


    public function searchLocations(Location $location): array{
        $sql = "SELECT * FROM LOCATIONS WHERE ";
        $name = $location->getName();
        $description =$location->getDescription();
        $studioNum = $location->getStudioNum();
        $cost = $location->getCostPerHour();

        $conditions = [];
        $params = [];
        $types ="";

        if ($name !==null && $name !== ""){
            $conditions [] = "location_name = ? ";
            $params[] = $name;
            $types.="s";
        }

        if ($description !==null && $description !== ""){
            $conditions [] = "location_description = ? ";
            $params[] = $description;
            $types.="s";
        }
        
        if ($studioNum !==null && $studioNum !== 0){
            $conditions [] = "studio_num = ? ";
            $params[] = $studioNum;
            $types.="i";
        }
        
        if ($cost !==null && $cost !== 0.0){
            $conditions [] = "cost_per_hour = ? ";
            $params[] = $cost;
            $types.="d";
        }
        
        
        if(!empty($conditions)){
            $sql .= implode(" AND ", $conditions);
        }

        $stmt= $this->conn->prepare($sql);
        if(!empty($params)){
             $stmt->bind_param($types, ...$params);
        }
       
        $stmt->execute();
        $result = $stmt->get_result();

        $locations = array();

        while($row = $result->fetch_assoc()){
            $location = $this->locationDataCover($row);
            $locations[] =  $location;
        }
        return $locations;

    }




    public function updateBooking(int $id, BookingInformation $bookingInformation ): int{
        $sql = "UPDATE BOOKING_INFORMATION SET booking_date=?, start_time=?, end_time=?, duration=?,location_id=?,user_id =?
        WHERE id =?  ";
        $affected_rows = 0;
        $date = $bookingInformation->getBookingDate();
        $sTime = $bookingInformation->getStartTime();
        $eTime = $bookingInformation->getEndTime();
        $duartion = $bookingInformation->getDuration();
        $locationId = $bookingInformation->getLocationId();
        $uid = $bookingInformation->getUId();
    
  
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssiiii", $date, $sTime, $eTime, $duartion,$locationId,$uid,$id);
        $stmt->execute();

        $affected_rows = $stmt->affected_rows;


        $stmt->close();
       
                
       
        return $affected_rows;
    }

    public function cancelBooking (int $id): int{
        $sql ="DELETE FROM BOOKING_INFORMATION WHERE ID =?";
        $affected_rows = 0;
       
        $stmt = $this->conn->prepare($sql);
        $stmt -> bind_param("i",$id);
        $stmt->execute();

        $affected_rows = $stmt->affected_rows;
        $stmt->close();
       
     
        return $affected_rows;
    }

   
}
?>