<?php
class BookingInformation {
    public int $id;
    public string $bookingDate;
    public string $startTime;
    public string $endTime;
    public int $duration;
    public int $locationId;
    public int $uid;
    public string $locationName;
    public string $email;

    public function setId(int $id): void {
        $this->id = $id;
    }
    public function setBookingDate(string $bookingDate): void {
        $this->bookingDate = $bookingDate;
    }
    public function setStartTime(string $startTime): void {
        $this->startTime = $startTime;
    }
    public function setEndTime(string $endTime): void {
        $this->endTime = $endTime;
    }
    public function setDuration(int $duration): void {
        $this->duration = $duration;
    }

    public function setLocationId(int $locationId): void{
        $this->locationId = $locationId;
    }

    public function setUId(int $uid): void {
        $this->uid = $uid;
    }

    public function setLocationName(string $locationName): void{
        $this->locationName = $locationName;
    }

    public function setEmail (string $email): void{
        $this->email = $email;
    }


    public function getId(): int {
        return $this->id;
    }
    public function getBookingDate(): string {
        return $this->bookingDate; 
    }
    public function getStartTime(): string {
        return $this->startTime;
    }
    public function getEndTime(): string {
        return $this->endTime;
    }
    public function getDuration(): int {
        return $this->duration;
    }

    public function getLocationId() : int{
        return $this->locationId;
    }

    public function getLocationName() : string{
        return $this->locationName;
    }

    public function getUId(): int {
        return $this->uid;
    }

    public function getEmail(): string{
        return $this->email;
    }
}

?>