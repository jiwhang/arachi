<?php
namespace arachi\lib;

use arachi\system\errors\crit;
use arachi\system\errors\php;
use const arachi\config\path\DIR_SRC_LIB;
use const arachi\config\path\DIR_SRC_TPL;
use const local\config\path\DIR;

/**
 *
 *
 *
 */
function arachi_autoload($cls = NULL) {

    static $sh_autoloads = [];

    $file = NULL;
    $extension = NULL;
    $base_path = NULL;
    $path = NULL;

    if(empty($cls)) {
        return $sh_autoloads;
    }
    $a_namespace = explode('\\', $cls);

    //Figure out base bath
    if($a_namespace[0] == 'arachi') {
    //core arachi lib
        $base_path = DIR_SRC_LIB;
    }
    /*
    elseif (defined("\\{$a_namespace[0]}\\config\\path\\DIR_BASE")) {
    //Other libs based on arachi
        $base_path = constant("\\{$a_namespace[0]}\\config\\path\\DIR_BASE");
    }
    */
    elseif($a_namespace[0] == 'apps') {
    //Apps    
        $base_path = DIR;
    } else {
    //Not arachi based lib.    
        return FALSE;
    }

    /*
    Figure out extention
    arachi.trt.php arachi/implementations
    arachi/business.trt.php arachi/business/implementations
    arachi/core/params.trt.php arachi/core/params/implementations 
     */
    $namespace_last = end($a_namespace);
    if($namespace_last == 'implementations')  {
    //Trait
        $extension = 'trt';
        array_pop($a_namespace);
    } elseif($namespace_last == 'contracts') {
    //Interface
        $extension = 'itf';
        array_pop($a_namespace);
    } else {
    //Class
        $extension = 'cls';
    }

    //Figure out path 
    $path = implode('/', $a_namespace);

    //The full path to the file
    $file = "$base_path/$path.$extension.php";
    if(FALSE === include_once($file)) {
        $sh_autoloads[] = ['result' => FALSE, 'file' => $file];
        return new crit(['message' => "Cannot autoload '$file'."]);
    }
    $sh_autoloads[] = ['result' => TRUE, 'file' => $file];

    return TRUE;
}

/**
 *
 *
 *
 */
function arachi_shutdown() {

    if(!empty($h_error = error_get_last())) {
        new php(['code' => $h_error['type'], 'message' => $h_error['message']]);
    }

    if(!empty($GLOBALS['\arachi\config\environment\DISPLAY_PROFILE'])) {
        include_once(DIR_SRC_TPL . '/partial-profile.tpl.php');
    }
}

function arachi_handle($num, $str, $file, $line) {

    new php(['code' => $num, 'message' => $str]);
}