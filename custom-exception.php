<?php

class User {
    private $username;
    
    public function setUsername($name) {
        if (!is_string($name) || strlen($name) < 3) {
        
            throw new InvalidValueException("Username must be a string and at least 3 characters long.", 500);
        }
        $this->username = $name;
        echo "Username set to: " . $this->username . "\n";
    }
}

$user = new User();
$invalidName = "ab";

try {
    $user->setUsername($invalidName);

} catch (InvalidValueException $e) {
    
    echo "\n--- Custom Exception Caught ---\n";
    echo $e->customErrorMessage() . "\n"; 
    
} catch (Exception $e) {
   
    echo "\n--- General Exception Caught ---\n";
    echo "General Error: " . $e->getMessage() . "\n";
    
} finally {
    echo "User configuration process complete.\n";
}

?>