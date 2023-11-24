<?php
    function my_count_five($nbr){
        $nbr ++;
        for($i = 0; $i <= 4; $i++){
            echo $nbr++ . PHP_EOL;
        }
    }