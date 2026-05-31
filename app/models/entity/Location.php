<?php
class Location{
    private int $id;
    private string $name;
    private string $description;
    private int $studioNum;
    private float $costPerHour;

   
    public function getId(){
        return $this->id;
    }

    public function getName(){
        return $this->name;
    }

    public function getDescription(){
        return $this->description;
    }

    public function getStudioNum(){
        return $this->studioNum;
    }
   
    public function getCostPerHour(){
        return $this->costPerHour;
    }

    public function setId(int $id){
        $this->id = $id;
    }

    public function setName(string $name){
        $this->name = $name;
    }
    
    public function setDescription(string $description){
        $this->description = $description;
    }

    public function setCostPerHour(float $costPerHour){
        $this->costPerHour = $costPerHour;
    }

    public function setStudioNum(int $studioNum){
        $this->studioNum = $studioNum;
    }

}
?>