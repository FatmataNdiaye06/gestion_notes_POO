<?php

    define('PATHBASE',dirname(__DIR__));

    require_once PATHBASE."/app/core/sessionManager.php";
    init_session();
    require_once PATHBASE."/app/controllers/controllers.php";
    require_once PATHBASE."/app/core/Router.php";
    

