<?php
class User{

    private int $uid;
    private string $firstName;
    private string $lastName;
    private string $email;
    private string $password_md5;
    private string $phone;
    private int $type;

    public function setUid(int $uid): void{
        $this->uid = $uid;
    }

    public function getUid(): int{
        return $this->uid;
    }

    public function setFirstName(string $firstName): void{
        $this->firstName = $firstName;
    }

    public function getFirstName(): string{
        return $this->firstName;
    }

    public function setLastName(string $lastName): void{
        $this->lastName = $lastName;
    }

    public function getLastName(): string{
        return $this->lastName;
    }

    public function setEmail(string $email): void{
        $this->email = $email;
    }

    public function getEmail(): string{
        return $this->email;
    }

    public function setPasswordMD5(string $password_md5): void{
        $this->password_md5 = $password_md5;
    }

    public function getPasswordMD5():string{
        return $this->password_md5;
    }

    public function setPhone(string $phone):void{
        $this->phone = $phone;
    }

    public function getPhone(): string{
        return $this->phone;
    }

    public function setType(int $type):void{
        $this->type=$type;
    }

    public function getType():int{
        return $this->type;
    }

}

?>