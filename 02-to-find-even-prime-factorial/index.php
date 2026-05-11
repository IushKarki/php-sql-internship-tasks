<?php

    # check if even
    function isEven($number){
        return $number % 2 == 0;
    }

    # check if prime
    function isPrime($number){
        if ($number <= 1){
            return false;
        }

        for ($i = 2; $i <= sqrt($number); $i++){
            if ($number % $i == 0){
                return false;
            }
        }
        return true;
    }

    # Calculate factorial
    function factorial($number){
        $fact = 1;
        for ($i = 1; $i <= $number; $i++){
            $fact *= $i;
        }
        return $fact;
    }

    # Print even num 1 to 50
    echo "<h3>Even Numbers (1 to 50)</h3>";
    for ($i = 1; $i <=50; $i++){
        if (isEven($i)){
            echo $i . " ";
        }
    }

    # Print prime num 1 to 50
    echo "<h3>Prime Numbers (1 to 50)</h3>";
    for ($i= 1; $i <= 50; $i++){
        if(isPrime($i)){
            echo $i . " ";
        }
    }

/*
    function isEven($number){
        return $number % 2 == 0;
    }

    function isPrime($number){
        if($number <= 1){
            return false;
        }

        for($i = 2; $i <= sqrt($number); $i++){
            if($number % $i == 0){
                return false;
            }
        }
        return true;
    }

    function factorial($number){
        $fact = 1;
        for($i = 1; $i <= $number; $i++){
            $fact *= $i;
        }
        return $fact;
    }

    echo "<h3>Even number from 1 to 50</h3>";
    for ($i= 1; $i <= 50; $i++){
        if (isEven($i)){
            echo $i . " ";
        }
    }

    echo "<h3>Prime number from 1 to 50</h3>";
    for ($i = 1; $i <= 50; $i++){
        if (isPrime($i)){
            echo $i . " ";
        }
    }
*/
?>
