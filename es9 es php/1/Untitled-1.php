<?php

// // 1.
// $arr = [1,2,3,5,10];
// $media = 0;
// $totNum = 0;
// for ($i=0; $i <sizeof($arr) ; $i++) { 
//     if ($arr[$i]%2==0) {
//         $media += $arr[$i];
//         $totNum ++;
//     }
// };
// $media = $media/$totNum;
// echo($media);




// // 2.
// $persons = [
//     [
//         'name' => 'Ciccio',
//         'surname' => 'Ciacci',
//         'gender' => 'm'
//     ],

//     [
//         'name' => 'Ciccia',
//         'surname' => 'Ciaccia',
//         'gender' => 'f'
//     ],

//     [
//         'name' => 'Piripicchio',
//         'surname' => 'Piripacchio',
//         'gender' => 'm'
//     ]
// ];

// foreach ($persons as $person) {
//     if ($person['gender']=='m') {
//         echo "Buongiorno Sig."." ".$person['name']." ".$person['surname']."\n";
//     }
//     else if ($person['gender']=='f') {
//         echo "Buongiorno Sig.ra"." ".$person['name']." ".$person['surname']."\n";
//     };
// };




// // 3.
// for ($i=1; $i <= 100; $i++) { 
//     if ($i%15==0) {
//         echo "HACKADEMY57" ." ";
//     }
//     else if ($i%5==0) {
//         echo "JAVASCRIPT" ." ";
//     }
//     else if ($i%3==0) {
//         echo "PHP" ." ";
//     }
//     else {
//         echo "$i" ." ";
//     }  
// }