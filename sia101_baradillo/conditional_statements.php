<?php

// conditional satements
// if , else method control structure


// example #1 if else

// $cj = 1;

// if ($cj !== "1") {
//     echo "sakto";
// }
// else {
//    echo "dili sakto";
// }


// ternary

// echo $cj == 1 ? "sakto" : "dili sakto";


// example #2 if else

// $num = 19;
// $num2 = 30;

// if ( $num == $num2 
//     echo "tama";
// )
// else {
//     echo "mali";
// }

// ternary




// example #3

// $age = 18;

// if ($age >= 20) {
//     echo "mal am naka";
// }

// else if($age >= 12 and $age < 19){
//     echo "teen age paka";
// }

// else if ( $age >= 0 and $age <12) {
//     echo "bata pa";
// }

// else {
//     echo "ambot";
// }


// ternary

// echo $age >= 80 ? "mal am naka" : "bata pa";

// example #4

$number = 1;

// if ($number == 1) {
//     echo "1";
// }
// else if ( $number ==2) {
//     echo "2";
// }
// else {
//     echo "NAN";
// }


// switch
// USED TO PERFORM DIFFERENT ACTIONS BASED ON DIFFERENT CONDITIONS.
// replacement to using many else if statements 

switch ($number){
    case 1:
    echo "1";
    break;

    case 2:
    echo "2";
    break;

    default:
    echo "Nan";
}




// assigning operator
// == equal, same value
// === strict, same value, same datatype

// ternary operator
// to make the code shorter and more readable; alternative
// if else statement.
//syntax
// condition ? expression 1 ; expression

