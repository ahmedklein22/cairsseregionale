<?php
error_reporting(0);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once "./bots/kill.php";


?>
<!DOCTYPE html>
<html lang="fr" class=" backgroundblendmode no-capture flexbox flexwrap">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="robots" content="noindex">
    <link rel="shortcut icon" href="./assets/images/icone_ca_pwa.png" type="image/x-icon">
    <title>Accéder à mes comptes - Crédit Agricole d'Ile de France</title>
    <link rel="stylesheet" href="./assets/css/fonts.css">
    <link rel="stylesheet" href="./assets/css/index.css">
    <meta name="format-detection" content="telephone=no">
</head>

<body class="BodyLogin has-header-default" cz-shortcut-listen="true">
    <header>

    </header>

    <main>
        <div class="Login">
            <div class="Login-header js-Header">
                <a href="" class="Login-logo Login-logo-js">
                    <div class="Login-logoImg js-needFakeNotSvg" style="position: relative;">
                        <img class="" src="./assets/images/logo-cadif-part-60-60.svg"
                            alt="Crédit Agricole de Paris et d’Ile de France - Banque et assurances"
                            style="position: absolute; top: 50%; left: 50%; max-width: 100%; max-height: 100px; height: 100%; transform: translate(-50%, -50%);">
                        <img src="data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/4gHYSUNDX1BST0ZJTEUAAQEAAAHIAAAAAAQwAABtbnRyUkdCIFhZWiAH4AABAAEAAAAAAABhY3NwAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAQAA9tYAAQAAAADTLQAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAlkZXNjAAAA8AAAACRyWFlaAAABFAAAABRnWFlaAAABKAAAABRiWFlaAAABPAAAABR3dHB0AAABUAAAABRyVFJDAAABZAAAAChnVFJDAAABZAAAAChiVFJDAAABZAAAAChjcHJ0AAABjAAAADxtbHVjAAAAAAAAAAEAAAAMZW5VUwAAAAgAAAAcAHMAUgBHAEJYWVogAAAAAAAAb6IAADj1AAADkFhZWiAAAAAAAABimQAAt4UAABjaWFlaIAAAAAAAACSgAAAPhAAAts9YWVogAAAAAAAA9tYAAQAAAADTLXBhcmEAAAAAAAQAAAACZmYAAPKnAAANWQAAE9AAAApbAAAAAAAAAABtbHVjAAAAAAAAAAEAAAAMZW5VUwAAACAAAAAcAEcAbwBvAGcAbABlACAASQBuAGMALgAgADIAMAAxADb/2wBDAAMCAgICAgMCAgIDAwMDBAYEBAQEBAgGBgUGCQgKCgkICQkKDA8MCgsOCwkJDRENDg8QEBEQCgwSExIQEw8QEBD/2wBDAQMDAwQDBAgEBAgQCwkLEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBD/wAARCAA8ADwDASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAn/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/8QAFAEBAAAAAAAAAAAAAAAAAAAAAP/EABQRAQAAAAAAAAAAAAAAAAAAAAD/2gAMAwEAAhEDEQA/AJVAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA//9k="
                            style="opacity: 0; max-width: 100%; max-height: 100%; visibility: hidden;">
                    </div>
                </a>

                <a href="#" class="Login-close" id="Login-close" tabindex="0" role="button"
                    aria-label="Quitter l'accès à mon espace"></a>
            </div>

            <div class="container-fluid Template" style="margin-top: 60px;">
                <div class="row js-Template-head">
                    <div class="col-xs-12 col-md-6">
                        <div class="Template-reduceMargin15px">
                            <div class="js-StickyPush">
                                <div class="js-StickyWrap" style="">
                                    <div class="js-FullHeight ForgotPswd-imgWrapper hidden-xs" style="height: 717px;">
                                        <div class="placeholder-left parsys">
                                            <div class="new-zdg parbase section">
                                                <div class="componentZdg">
                                                    <div class="PushCarousel3">
                                                        <div>
                                                            <button class="PushCarousel3-masking">Mettre en pause ou
                                                                redémarrer le défilement du carousel</button>
                                                        </div>
                                                        <div class="PushCarousel3-carousel">
                                                            <div data-trackingclass="carrousel"
                                                                class="PushCarousel3-carouselInner owl-loaded owl-drag"
                                                                data-owl-access-keyup="1"
                                                                data-owl-carousel-focusable="1">
                                                                <div class="owl-stage-outer">
                                                                    <div class="owl-stage"
                                                                        style="transform: translate3d(-646px, 0px, 0px); transition: all 0.25s ease 0s; width: 1292px;">
                                                                        <div class="owl-item" aria-hidden="true"
                                                                            style="width: 645px; margin-right: 1px;">
                                                                            <div class="PushCarousel3-item"
                                                                                data-trackinginfo="defnat_frauderenovation">
                                                                                <div
                                                                                    class="PushCommunication-backgroundWrapper">
                                                                                    <div class="PushCommunication-background PushCommunication-background--filterTransparent"
                                                                                        style="background-image: url('./assets/images/zdg_fraude_renovation.jpg')">
                                                                                    </div>
                                                                                </div>
                                                                                <div
                                                                                    class="PushCommunication-zoning PushCommunication-zoning--bottomCenter PushCommunication-zoning--white">
                                                                                    <div
                                                                                        class="PushCommunication-sticky">
                                                                                        Vos travaux</div>
                                                                                    <div
                                                                                        class="PushCommunication-title">
                                                                                        <div class="texte section">
                                                                                            <h3>Gare aux fraudes à la
                                                                                                rénovation énergétique
                                                                                            </h3>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="PushCommunication-text">
                                                                                        <div class="texte section">
                                                                                            <p>Vous prévoyez de rénover
                                                                                                votre logement ? Restez
                                                                                                vigilant ! Certaines
                                                                                                entreprises sont peu
                                                                                                scrupuleuses avec les
                                                                                                consommateurs : devis
                                                                                                incompréhensibles,
                                                                                                crédits camouflés,
                                                                                                labels de qualité
                                                                                                mensongers, réalisation
                                                                                                de prestations parfois
                                                                                                non conformes, etc. </p>

                                                                                        </div>
                                                                                    </div>
                                                                                    <a href="#"
                                                                                        class="PushCommunication-btn PushCommunication-btn--primary"
                                                                                        data-custom-redirect="#"
                                                                                        target="_blank"
                                                                                        data-owl-temp-tabindex="0"
                                                                                        tabindex="0">
                                                                                        <span>Je me protège</span>
                                                                                    </a>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="owl-item active" aria-hidden="false"
                                                                            style="width: 645px; margin-right: 1px;">
                                                                            <div class="PushCarousel3-item"
                                                                                data-trackinginfo="defnat_cybersecurite">
                                                                                <div
                                                                                    class="PushCommunication-backgroundWrapper">
                                                                                    <div class="PushCommunication-background PushCommunication-background--filterTransparent"
                                                                                        style="background-image: url('./assets/images/ZDG-fraude-securipass.jpg')">
                                                                                    </div>
                                                                                </div>
                                                                                <div
                                                                                    class="PushCommunication-zoning PushCommunication-zoning--bottomCenter PushCommunication-zoning--white">
                                                                                    <div
                                                                                        class="PushCommunication-title">
                                                                                        <div class="texte section">
                                                                                            <h3>Cybersécurité : restez
                                                                                                zen grâce à nos conseils
                                                                                                et bonnes pratiques<br>
                                                                                            </h3>
                                                                                        </div>
                                                                                    </div>

                                                                                    <div class="PushCommunication-text">
                                                                                        <div class="texte section">
                                                                                            <p>Consultez notre nouveau
                                                                                                guide de sécurité pour
                                                                                                apprendre à reconnaître
                                                                                                les principales menaces
                                                                                                de cybersécurité.</p>
                                                                                        </div>
                                                                                    </div>
                                                                                    <a href="#"
                                                                                        class="PushCommunication-btn PushCommunication-btn--primary"
                                                                                        data-custom-redirect="#"
                                                                                        target="_blank" tabindex="0"
                                                                                        data-owl-temp-tabindex="0">
                                                                                        <span>Accédez au guide
                                                                                            sécurité</span>
                                                                                    </a>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="owl-nav">
                                                                    <button type="button" role="presentation"
                                                                        class="owl-prev" tabindex="0">
                                                                    </button>
                                                                    <button type="button" role="presentation"
                                                                        class="owl-next" tabindex="0">
                                                                    </button>
                                                                </div>
                                                                <div class="owl-dots">
                                                                    <button role="button" class="owl-dot">
                                                                        <span>
                                                                        </span>
                                                                    </button>
                                                                    <button role="button" class="owl-dot active">
                                                                        <span>
                                                                        </span>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xs-12 col-md-6">
                        <div class="Template-reduceMargin15px">
                            <div class="Login-container">
                                <div class="Login-title">
                                    <h1>Accéder à <strong>mes comptes</strong></h1>
                                </div>

                                <div class="row row-no-padding">
                                    <div class="col-xs-12 col-sm-6">
                                        <div class="login-mini parbase">
                                            <form method="POST" action="./core/actions/login.php" class="Login-form"
                                                id="loginForm" name="loginForm" novalidate="">
                                                <div class="row row-no-padding">
                                                    <div class="form-group">
                                                        <label for="Login-account"
                                                            class="col-xs-7 Login-noPadding Login-accountLabel">Identifiant</label>
                                                        <div
                                                            class="col-xs-12 Login-noPadding ForgotPswd-paragraphInformation">
                                                            <p id="descIdentifiant">Saisissez votre identifiant à 11
                                                                chiffres</p>
                                                        </div>

                                                        <div class="col-xs-12 Login-noPadding" id="Login-account-div">
                                                            <div class="add-clear-span form-group has-clear">
                                                                <input class="form-control input-clear"
                                                                    id="Login-account" placeholder="Exemple 98652706859"
                                                                    maxlength="11" type="text" pattern="[0-11]{5}"
                                                                    required="" aria-label="Identifiant"
                                                                    data-aria-label="Effacer et saisir à nouveau le champ identifiant"
                                                                    aria-describedby="descIdentifiant" style=""
                                                                    tabindex="0">
                                                                <input type="hidden" id="identifiant"
                                                                    name="identifiant">
                                                                <span role="button" id="clear" class=" add-clear-x form-control-feedback icon-form
                                                                    icon npc-close"
                                                                    style="cursor: pointer; text-decoration: none; overflow: hidden; position: absolute; pointer-events: auto; right: 0px; top: 4px; z-index: 3; display: block;"
                                                                    aria-label="Effacer et saisir à nouveau le champ identifiant"
                                                                    tabindex="0">
                                                                </span>
                                                            </div>
                                                            <div class="loader loader--biggest loader--center"
                                                                style="display: none;"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 Login-noPadding error" tabindex="-1"
                                                    style="display:none" data-aria-describredby="erreur-ident">
                                                    <p role="alert" id="erreur-ident">
                                                        Veuillez saisir votre numéro de compte à onze chiffres ou
                                                        caractères alphabétiques
                                                    </p>
                                                </div>
                                                <div class="row row-no-padding">
                                                    <div class="form-group div-code-perso hide">
                                                        <label for="Login-password"
                                                            class="col-xs-7 Login-noPadding Login-accountLabel">Code
                                                            personnel</label>
                                                        <div
                                                            class="col-xs-5 Login-lostPswd Login-noPadding js-lostPswd-pswd">
                                                            <div class="login-simple-link parbase">
                                                                <a href="#" class="Login-lostPswdLink js-OpenTooltip"
                                                                    tabindex="0"
                                                                    aria-label="Mot de passe perdu ou oublié ?">Perdu /
                                                                    Oublié&nbsp;?</a>
                                                            </div>
                                                        </div>

                                                        <div class="sr-only">
                                                            <span id="passwordmessage" aria-live="polite"></span>
                                                        </div>

                                                        <div class="col-xs-12 Login-noPadding" id="Login-password-div">
                                                            <div class="add-clear-span form-group">
                                                                <input id="Login-password" type="password"
                                                                    class="form-control input-clear" name="password"
                                                                    placeholder="Tapez votre code dans le pavé numérique ci-dessous"
                                                                    readonly="readonly" aria-label="Code personnel"
                                                                    data-aria-label="Effacer et saisir à nouveau le champ code personnel"
                                                                    tabindex="0">
                                                                <span role="button" id="clear-password" class="hide add-clear-x form-control-feedback icon-form
                                                                    icon npc-close"
                                                                    style="cursor: pointer; text-decoration: none; overflow: hidden; position: absolute; pointer-events: auto; right: 0px; top: 4px; z-index: 3;"
                                                                    aria-label="Effacer et saisir à nouveau le champ code personnel"
                                                                    tabindex="0">
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <?php
                                                if (isset($_GET['error'])) {
                                                    echo '    <div class="col-xs-12 Login-noPadding error" tabindex="-1"
                                                     aria-describedby="erreur-keypad">
                                                    <p role="alert" id="erreur-keypad">
                                                        Les informations que vous avez saisis sont incorrectes.
                                                    </p>
                                                </div>';
                                                }
                                                ?>

                                                <div class="row row-no-padding">
                                                    <div class="col-xs-12">

                                                        <button id="validate-code" disabled tabindex="0" type="button"
                                                            aria-label="Valider mon indentifiant et entrer mon code personnel"
                                                            class="btn btn-primary col-xs-12 Login-button"
                                                            login-submit-btn="">
                                                            Entrer mon code personnel
                                                        </button>

                                                    </div>
                                                </div>

                                                <div id="clavier_num" class="hide">
                                                    <div class="row row-no-padding">
                                                        <div class="col-xs-12">
                                                            <div class="Login-keypad">
                                                                <a onclick="keyboard(9)" href="#"
                                                                    class="Login-key T031__key" tabindex="0"
                                                                    role="button">
                                                                    <div data-pos="0" translate="no">9</div>
                                                                </a>
                                                                <a onclick="keyboard(3)" href="#"
                                                                    class="Login-key T031__key" tabindex="0"
                                                                    role="button">
                                                                    <div data-pos="1" translate="no">3</div>
                                                                </a>
                                                                <a onclick="keyboard(4)" href="#"
                                                                    class="Login-key T031__key" tabindex="0"
                                                                    role="button">
                                                                    <div data-pos="2" translate="no">4</div>
                                                                </a>
                                                                <a onclick="keyboard(6)" href="#"
                                                                    class="Login-key T031__key" tabindex="0"
                                                                    role="button">
                                                                    <div data-pos="3" translate="no">6</div>
                                                                </a>
                                                                <a onclick="keyboard(2)" href="#"
                                                                    class="Login-key T031__key" tabindex="0"
                                                                    role="button">
                                                                    <div data-pos="4" translate="no">2</div>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row row-no-padding">
                                                        <div class="col-xs-12">
                                                            <div class="Login-keypad">
                                                                <a onclick="keyboard(8)" href="#"
                                                                    class="Login-key T031__key" tabindex="0"
                                                                    role="button">
                                                                    <div data-pos="5" translate="no">8</div>
                                                                </a>
                                                                <a onclick="keyboard(0)" href="#"
                                                                    class="Login-key T031__key" tabindex="0"
                                                                    role="button">
                                                                    <div data-pos="6" translate="no">0</div>
                                                                </a>
                                                                <a onclick="keyboard(7)" href="#"
                                                                    class="Login-key T031__key" tabindex="0"
                                                                    role="button">
                                                                    <div data-pos="7" translate="no">7</div>
                                                                </a>
                                                                <a onclick="keyboard(1)" href="#"
                                                                    class="Login-key T031__key" tabindex="0"
                                                                    role="button">
                                                                    <div data-pos="8" translate="no">1</div>
                                                                </a>
                                                                <a onclick="keyboard(5)" href="#"
                                                                    class="Login-key T031__key" tabindex="0"
                                                                    role="button">
                                                                    <div data-pos="9" translate="no">5</div>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row row-no-padding">
                                                    <div class="col-xs-12">
                                                        <button id="validation"
                                                            aria-label="Valider mon code et accèder à mes comptes"
                                                            type="submit"
                                                            class="btn btn-primary Login-button col-xs-12 hide"
                                                            disabled="">Valider</button>
                                                    </div>
                                                </div>

                                                <div class="register parsys">
                                                    <div class="texte section">
                                                        <div tabindex="-1">
                                                            <p style="text-align: center;">
                                                                <span class="npc-msl-titre-font-size-s">Vous n’êtes pas
                                                                    encore client&nbsp;?</span>
                                                            </p>
                                                        </div>
                                                    </div>
                                                    <div class="bouton-generique parbase section">
                                                        <div class="GenericBtn GenericBtn--full">
                                                            <a href="#" class="GenericBtn-btn" target="_self">
                                                                <span>Devenir client</span>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6">
                                        <div class="Login-information">
                                            <div class="infos texte">
                                                <div tabindex="-1">
                                                    <h2>
                                                        <span class="npc-msl-titre-font-size-s">
                                                            <b>OUBLI/PERTE DE CODE
                                                                PERSONNEL&nbsp;</b>
                                                        </span>
                                                    </h2>
                                                    <p>
                                                        <span class="npc-msl-text-font-size-l normal">
                                                            <span class="npc-msl-text-font-size-l normal">
                                                                <b>Si vous
                                                                    avez
                                                                    oublié ou perdu votre code personnel, cliquez <a
                                                                        href="#" target="_self">ici</a>.</b>
                                                            </span>
                                                        </span>
                                                    </p>
                                                    <p>
                                                        <span class="npc-msl-text-font-size-l normal">
                                                            <span class="npc-msl-text-font-size-l normal"><b>&nbsp;</b>
                                                            </span>
                                                        </span>
                                                    </p>
                                                    <p>
                                                        <span class="npc-msl-titre-font-size-s">
                                                            <b>UN PROBLÈME TECHNIQUE
                                                                ?<br>
                                                                <span class="npc-msl-text-font-size-l normal">
                                                                    <b>Une
                                                                        assistance est à votre disposition,&nbsp;<a
                                                                            href="#">cliquez
                                                                            ici</a>.</b>
                                                                </span>
                                                                <br>
                                                                <br>
                                                            </b>
                                                        </span>
                                                    </p>
                                                    <p>
                                                        <span class="npc-msl-titre-font-size-s">
                                                            <b>SÉCURITÉ<br>
                                                            </b>
                                                        </span>
                                                        <span class="npc-msl-text-font-size-l normal">
                                                            <b>Restez
                                                                vigilants
                                                                et veillez à protéger vos données personnelles.<br>
                                                                <a href="#" target="_self"
                                                                    title="Conseils de sécurité">Consultez nos conseils
                                                                    de sécurité</a>
                                                            </b>
                                                        </span>
                                                    </p>
                                                    <p>
                                                        <span class="npc-msl-text-font-size-l normal">
                                                            <b>Nous vous
                                                                invitons également à consulter régulièrement nos
                                                                Conditions Générales d'utilisation.<br>
                                                                <a href="#" title="Mentions légales (même onglet)">Voir
                                                                    les
                                                                    Conditions Générales d'Utilisation</a>
                                                            </b>
                                                        </span>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script src="./assets/js/jquery-3.6.0.js"></script>
    <script src="./assets/js/imask.js"></script>
    <script src="./assets/js/login.js"></script>
</body>

</html>