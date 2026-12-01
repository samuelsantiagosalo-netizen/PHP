
<?php
    #1
    #guarda los datos de los clientes, un array de arrays
    $journeys = [ 
        ["f_name" => "Maria" , "f_surname" => "Garcia", "s_surname" => "Lopez" , "DNI" => 95345657 , "km" => 5454],
        ["f_name" => "Maria" , "f_surname" => "Sanchez", "s_surname" => "Ruiz" , "DNI" => 95645685 , "km" => 54356]
    ];

    #2
    #ver si una función tiene 8 digitos
    function  eightdigits ($DNI) {
        $eight = false;
        if (strlen($DNI) ==8 ){
            $eight = true;
        }
        return $eight;
    }

    #3
    #funcion que calcula la letra
    function dniletter ($DNI)
    {
        $letters = ["T", "R", "W", "A", "G", "M", "Y", "F", "P", "D", "X", "B", "N", "J", "Z", "S", "Q", "V", "H", "L", "C", "K", "E"];
        $remainder = $DNI % 23;
        return $letters [$remainder];
    }

    #4
    #tabla final (sin el html)
    

?>
