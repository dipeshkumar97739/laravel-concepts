<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ResultController extends Controller
{
    function getResult(Request $request)
    {
        // $string =  "Hello";

        // $i=0;
        // while(isset($string[$i])) $i++;

        // for($x=($i-1); $x >=0; $x--){
        //     echo $string[$x];
        // }

        // $arr = [2,5,7,9,1,5,7,7];
        // $dup = [];
        // $found = [];

        // for($x=0; $x < count($arr); $x++){
        //     for($y=($x+1); $y < count($arr); $y++){
        //          if($arr[$x] == $arr[$y]){
        //             for($z=0; $z < count($dup); $z++){
        //                 if($dup[$z] == $arr[$x]) {
        //                     $found[$arr[$x]] = true;
        //                     break;
        //                 };
        //             }
        //             if(!(isset($found[$arr[$x]]) && $found[$arr[$x]] == true)){
        //                 $dup[] = $arr[$x];
        //             }
        //          }
        //     }
        // }

        $arr = [2, 5, 7, 9, 1, 5, 7, 7];

        $duplicates = [];

        foreach ($arr as $i => $value) {

            $count = 0;

            foreach ($arr as $item) {
                if ($value == $item) {
                    $count++;
                }
            }

            if ($count > 1) {

                $exists = false;

                foreach ($duplicates as $duplicate) {
                    if ($duplicate == $value) {
                        $exists = true;
                        break;
                    }
                }

                if (!$exists) {
                    $duplicates[] = $value;
                }
            }
        }

        print_r($duplicates);

        // $result = print("Hello");

        // echo $result;

        $arry = [10, 20, 30];

        // echo $arry;
        print $arry;
        print_r($arry);



        

        // return response()->json(['result' => $dup]);
    }
}
