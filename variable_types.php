<?php

    //Variables always start with $ sign.
    //Based on the data assigned the type auto declared.

    $status = 404;
    print_r('Status variable type is '. gettype($status). "\r\n");

    $status = "active";
    print_r('Status variable type is '. gettype($status). "\r\n");

    $status = true;
    print_r('Status variable type is '. gettype($status). "\r\n");

?>