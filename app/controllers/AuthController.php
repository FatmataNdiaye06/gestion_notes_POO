<?php
    require_once PATHBASE."/app/models/ElevesModels.php";

function login(){
    if ($_SERVER['REQUEST_METHOD']=='POST'){
        $email=$_POST['email'];
        $password=$_POST['password'];

        $result=getUser($email);

        if ($result[0]['motdepasse']==$password ) {
            set_session('connexion',$result[0]);
            header("Location:http://localhost:8000/");
        }

    }
    require_once(PATHBASE."/app/views/connexion.html.php");
}
function logout(){
    

            header("Location:http://localhost:8000/logout");
}

