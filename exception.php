<?php

class Calculator {
    public function divide($numerator, $denominator) {
        if ($denominator === 0) {
            throw new Exception("Cannot divide by zero.");
        }
        return $numerator / $denominator;
    }
}

$calc = new Calculator();
$a = 10;
$b = 0; 

try {
    echo "Attempting to calculate $a / $b...\n";
    $result = $calc->divide($a, $b);
    echo "Result: " . $result . "\n";
    
} catch (Exception $e) {
    
    echo "Caught an exception! 💥\n";
    echo "Message: " . $e->getMessage() . "\n";
    // echo "File: " . $e->getFile() . " on line " . $e->getLine() . "\n";
    
} finally {

    echo "Calculation attempt finished.\n";
}

?>