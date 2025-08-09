

<?php

// #1 create a conditipnal statement. if 18 above na, "pwede naka mo sulod ani nga websitem",
// if imong edad equal to is equal to 5, "bata paka"
// if 100 years old na imong edad. "tigulang na kaayo ka"
// if wala paka ka abot ug 18, " 18+ lang ang makasulod",

$edad = 18;

if ( $edad >= 18 ) {
    echo "pwede naka mo sulod ani nga website";
}

else if ( $edad === 5) {
    echo "bata paka";
}

else {
    echo "18+ lang ang makasulod";
}



// #2 create a else if statement and convert to ternary operator
// if tinood nga student ka. " pwede ka muslod"
// if dili ka estudyante "ayaw og sulod"

$student = true;

if ($student) {
    echo "pwede ka muslod";
}
else {
    echo "ayaw og sulod";
}



echo $student == true ? "pwede ka musolod" : "ayaw og sulod";


// #3 create a ternary operator
// if imong grado is 60 pataas. "pasar ka" if dili "bagsak"
// ternary

$grade = 80;

echo $grade >= 60 ? "pasar ka" : "bagsak";




// #4 create an if else statement and translate it to swtich.
// if imong grado is A, "great", if B "good", if C "okay lang"
// if D " sege nalang" if F "bagsak" if invalid ang input, $grado
// is not a valid grade

$grado = "A";

if ($grado == "A" ) {
    echo "great";
}
else if ($grado == "B") {
    echo "good";
}
else if ($grado == "C") {
    echo "okay lng";
}
else if ($grado == "D") {
    echo "sege nalang";
}
else if ($grado == "F") {
    echo "bagsak";
}
else {
    echo "its not a valid grade";
}



switch ($grado) {
        case"A";
            echo "great";
        break;
        case"B":
            echo "good";
        break;
         case"C":
            echo "okay lang";
        break;
         case"D":
            echo "sege nalang";
        break;
         case"F":
            echo "bagsak";
        break;
        default:
            echo "its not a valid grade";

}




// #5 create a conditional statement. i-calculate pilay sweldo sa usa ka employee.
// nagtrabaho siya ug 40hrs sa isa ka semana,
// iyang rate is 15. Pila iyang simana

$oras = 40 ;
$rate = 15 ;
$weeklypay = null;


if ($weeklypay = ($oras * $rate) ) {
    echo "karon nga week, imong sweldo kay $weeklypay";
}


    