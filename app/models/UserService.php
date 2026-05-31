
<?php
include_once __DIR__ . '/entity/User.php';
class UserService{

    private mysqli $conn;

    public function __construct(mysqli $conn){
        $this->conn = $conn;
    }

    private function dataCover(array $row) : User{
        $user = new User();
        $user->setUid($row['ID']);
        $user->setFirstName($row['FIRST_NAME']);
        $user->setLastName($row['LAST_NAME']);
        $user->setPasswordMD5($row['PASSWORD_MD5']);
        $user->setPhone($row['PHONE']);
        $user->setEmail($row['EMAIL']);
        $user->settype($row['USER_TYPE']);
        return $user;
    }
    
    public function checkLogin(string $email, string $password ): User|null{     
    
        $sql="SELECT * FROM USERS WHERE email=? AND password_md5=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $email, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows == 0){
            return null;
        }

        //get records
        $userList = $result->fetch_assoc();
        $name = $userList['FIRST_NAME'];
        $uid = $userList['ID'];
        $type=$userList['USER_TYPE'];
        //set result to user object
        $user = new User();
        $user->setFirstName($name);
        $user->setUid($uid);
        $user->setType($type);
        $stmt->close();
        return $user;
    }

    public function checkEmail(string $email):int {
        $query_emails="SELECT * FROM USERS WHERE email=?";
    
        $stmt = $this->conn->prepare($query_emails);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $emails = $stmt->get_result();
        $stmt->close();
      
        return $emails->num_rows;
    }


    public function insertUser(string $firstName, string $lastName,string $phone,string $email, string $password, string $type): int{

        $insert_user = "INSERT INTO USERS(first_name, last_name, password_md5, phone, email, user_type) 
        VALUES (?, ?, ?, ?, ?, ?)";
    
        $new_password=md5($password);
        $stmt = $this->conn->prepare($insert_user);
        $stmt->bind_param("ssssss", $firstName, $lastName,$new_password, $phone, $email, $type);
        $result = $stmt->execute();
       
        //get id
        $id = 0;
        if ($result === TRUE) {
            $id=$this->conn->insert_id;
            $stmt->close();     
        } else {
            echo "Error: " . $insert_user . "\n" . $this->conn->error;
        }
       return $id;
       
    }


    public function getAllClients(): array{
        $sql="SELECT * FROM USERS WHERE USER_TYPE = 1";

        $stmt= $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        $clientsList = array();

        while($row = $result->fetch_assoc()){
            $user = $this->dataCover($row);
            $clientsList[] = $user;
        }

        return $clientsList;
    }

    public function getActiveBookingClients(): array{
        $sql="SELECT u.ID,FIRST_NAME,LAST_NAME,PASSWORD_MD5,PHONE,EMAIL,USER_TYPE from booking_information b left join users u on b.user_id = u.id where DATE_FORMAT(NOW(), '%Y-%m-%d %H:%i') 
                between DATE_FORMAT(TIMESTAMP(b.BOOKING_DATE, b.START_TIME), '%Y-%m-%d %H:%i')
                and DATE_FORMAT(TIMESTAMP(b.BOOKING_DATE, b.END_TIME), '%Y-%m-%d %H:%i');";

        $stmt= $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        $clientsList = array();

        while($row = $result->fetch_assoc()){
            $user = $this->dataCover($row);
            $clientsList[] = $user;
        }

        return $clientsList;
    }





}
?>