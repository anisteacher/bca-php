<?php

class Customer {
   
    private $age;
    
    public function __construct($initialAge) {
        $this->setAge($initialAge); 
    }

   
    public function setAge($newAge) {
        
        if ($newAge > 0 && $newAge < 150) {
            $this->age = $newAge;
            echo "Age successfully set to: " . $this->age . "\n";
        } else {
            echo "Error: Invalid age value provided.\n";
        }
    }

   
    public function getAge() {
        return $this->age;
    }
}


$user = new Customer(30);

$user->setAge(45); 

$user->setAge(300);

$currentAge = $user->getAge();
echo "The customer's current age is: " . $currentAge . "\n";

// echo $user->age; 

?>