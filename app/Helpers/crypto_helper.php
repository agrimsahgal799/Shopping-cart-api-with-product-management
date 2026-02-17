<?php

// use Illuminate\Support\Facades\Crypt;

if( !function_exists('encrypt_data') ){
    function encrypt_data($value){
        // return Crypt::encryptString((string)$value);
        return base64_encode((string)$value.'@#'.$value);
    }
}

if( !function_exists('decrypt_data') ){
    function decrypt_data($value){
        try{
            // return Crypt::decryptString($value);
            $decode = base64_decode($value);
            $split = explode("@#", $decode);
            return $split[0];
        }
        catch(\Exception $e){
            return null;
        }        
    }
}

