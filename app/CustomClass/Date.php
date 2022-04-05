<?php

namespace Date;


use App\Helpers\systemHelper;

function format($date){

    if (app()->getLocale() == 'tr'){
      return  systemHelper::turkishDateFormat('j F Y',$date) .' | '.systemHelper::timeConvert($date);
    }

    if (app()->getLocale() != 'tr'){
       return date('F m Y H:i',strtotime($date));
    }

}

function time($date){

    if (app()->getLocale() == 'tr'){
        return  systemHelper::timeConvert($date);
    }

    if (app()->getLocale() != 'tr'){
        return date('F m Y H:i',strtotime($date));
    }

}

function formatDate($date){

    if (app()->getLocale() == 'tr'){
        return  systemHelper::turkishDateFormat('j F Y',$date);
    }

    if (app()->getLocale() != 'tr'){
        return date('F m Y H:i',strtotime($date));
    }

}
