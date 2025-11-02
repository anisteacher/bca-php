
<?php

class Counter {
    
    
    public static $instanceCount = 0;
    
    public function __construct() {
       
        self::$instanceCount++;
    }

    
    public static function getInstanceCount() {
        return self::$instanceCount;
    }

    
    public function getAndIncrementCallCount() {
       
        static $callCount = 0;
        $callCount++;
        
        echo "Method called $callCount time(s).\n";
    }
}


echo "Initial instance count: " . Counter::getInstanceCount() . "\n";
echo "-----------------------------------------\n";


$c1 = new Counter(); 
echo "Instance 1 created.\n";


$c1->getAndIncrementCallCount();
$c1->getAndIncrementCallCount();
echo "--- Instance C1 call count complete ---\n";


$c2 = new Counter(); 
echo "Instance 2 created.\n";

$c2->getAndIncrementCallCount();
$c2->getAndIncrementCallCount();
$c2->getAndIncrementCallCount();
echo "--- Instance C2 call count complete ---\n";


echo "-----------------------------------------\n";
echo "Final Instance Count (Static Property): " . Counter::getInstanceCount() . "\n";

?>