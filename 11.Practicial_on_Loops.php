<?php

//The Easiest Here is While Loop (Maintainability --> Easy To Edit Later)

while(true){ //Condition
    echo"Enter a Number: ";
    $number = fgets(STDIN);
    if($number < 0){
        echo "You Entered A Negative Number" . "\n";
        break; //To Break The Loop If user Entered A Negative Number
    } else if($number >=0 ){
        echo "You Entered A Positive Number". "\n";
    }
}


// With For_Loop
//for( ;Condition; ){Code;}

for( ;true;){
    echo "Enter A Number: " . "\n";
    $number = fgets(STDIN);
if($number < 0){
    echo "You Entered A Negative Number" . "\n";
    break;
} else if($number >= 0){
    echo "You Entered A Posititve Number" . "\n" ;
}
}

//The End OF The Lesson
//Thanks To God
//Mohamed Abdel Baqi
//Abdel Baqi Code Art
?>