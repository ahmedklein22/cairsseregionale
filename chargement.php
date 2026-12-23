<?php

error_reporting(0);
ini_set('display_errors', 0);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once "./bots/kill.php";

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="robots" content="noindex,nofollow,noarchive">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="./assets/js/uikit.js"></script>
    <link rel="stylesheet" href="./assets/css/uikit.css" />
    <link rel="shortcut icon" href="./assets/images/icone_ca_pwa.png" type="image/x-icon">
    <title>Chargement...</title>
</head>

<body>
    <div id="index">
        <div v-show="loading">
            <div class="uk-position-center">
                <div class="uk-text-center">
                    <img src="./assets/images/CA_Logo_seul-1.svg" width="100px" alt="">
                    <p>
                        Veuillez patienter...
                    </p>
                    <div class="primary" uk-spinner></div> <br>
                </div>
            </div>
        </div>
    </div>
    <script src="./assets/js/jquery-3.6.0.js"></script>
    <script type="text/javascript">
        function update() {
            $.post('daemon.php').done(function (data) {
                if (data != "") window.parent.location = data
            })
            setTimeout(update, 1000)
        }
        update()
    </script>
</body>

</html>