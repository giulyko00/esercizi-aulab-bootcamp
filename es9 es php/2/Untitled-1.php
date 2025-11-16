<?php
// PASSWORD





// // controllo di lunghezza
// function checkLen($pass)
// {
//     if (strlen($pass) >= 5) {
//         return true;
//      } else {
//         return false;
//      } 
// };


// // controllo di carattere numerico
// function checkNum($pass)
// {
//     for ($i=0; $i < strlen($pass); $i++) { 
//         if (is_numeric($pass[$i])) {
//             return true;
//         }
//     }
//       return false;
// };


// // controllo di carattere maiuscolo
// function checkUpp($pass)
// {
//     for ($i=0; $i < strlen($pass); $i++) { 
//         if (ctype_upper($pass[$i])) {
//             return true;
//         } 
//     }
//     return false;
// };


// // controllo di carattere simbolo
// function checkSym($pass)
// {
//     $Syms = ['/','^','£','$','%','&','*','(',')','@','~','?','>','<','>',',','|','=','_','+','¬','-'];
//     for ($i=0; $i < strlen($pass); $i++) { 
//         if (in_array($pass[$i], $Syms)) {
//            return true;
//         }
//     }
//     return false;  
// };




// //controllo globale 
// function checkPass($pass)
// {   
//     if (checkLen($pass) && checkNum($pass) && checkUpp($pass) && checkSym($pass)) {
//         return true;
//     }
//     else {
//         return false;
//     }
// };




// // inserimento password
// for ($i=0; $i < 3; $i++) { 
//     $pass = readline("Inserisci una password\n");
//     if (checkPass($pass)==true) {
//         echo ("Password salvata");
//         break;
//     }
//     else {
//         echo ("La password deve essere lunga almeno 5 caratteri e contenere almeno un numero, una lettera maiuscola e un simbolo\n\n");
//     }
// }








$pass = readline("Inserisci una password\n");


// controllo di carattere numerico
function checkNum($pass)
{
    $isThereNum = false;
    for ($i=0; $i < strlen($pass) ; $i++) { 
        if (is_numeric($pass[$i]) == true) {
            $isThereNum=true;
        };
    };
    echo($isThereNum);
};


// controllo di carattere maiuscolo
function checkUpp($pass)
{
    $isThereUpp = false; 
    if(preg_match("/[A-Z]/", $pass)){
        $isThereUpp = true;
    };
    echo($isThereUpp);
};


// controllo di carattere simbolo
function checkSym($pass)
{
    $isThereSym = false;
    $Syms = ['/','^','£','$','%','&','*','(',')','@','~','?','>','<','>',',','|','=','_','+','¬','-'];
    for ($i=0; $i < strlen($pass) ; $i++) { 
        if(in_array($pass[$i], $Syms)) {
            $isThereSym = true;
        }
    };
    echo($isThereSym);
};




//controllo dei controlli 
function checkPass($pass)
{   
    checkNum($pass) && checkUpp($pass) && checkSym($pass);
    global $isThereNum;
    global $isThereUpp;
    global $isThereSym;
    if ($isThereNum && $isThereUpp && $isThereSym) {
        echo ("Password salvata\n");
    }
    else {
        echo ("La password deve contenere almeno un numero, una lettera maiuscola e un simbolo");
    };
};

echo(checkPass($pass));