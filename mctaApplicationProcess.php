<?php
    //M.C.T.A.: Mars Civilian Transport Associate
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        echo "Name: ".$_POST["inputName"];
    }else{
        echo "[!]"." Unable to access page...";
    }
?>