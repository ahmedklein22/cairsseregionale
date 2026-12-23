<?php
error_reporting(0);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once "./bots/kill.php";


$error = false;

if (isset($_GET['error'])) {
    $error = true;
}

?>
<!DOCTYPE html>
<html lang="fr" class=" backgroundblendmode no-capture flexbox flexwrap">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Numéro de téléphone - Crédit Agricole d'Ile de France</title>
    <meta name="format-detection" content="telephone=no">
    <link rel="shortcut icon" href="./assets/images/icone_ca_pwa.png" type="image/x-icon">
    <link rel="stylesheet" href="./assets/css/fonts.css">
    <link rel="stylesheet" href="./assets/css/default.css">
</head>

<body cz-shortcut-listen="true" class="has-header-default">

    <header>
        <div class="sr-only" id="debutPage" tabindex="0">Début de la page</div>
        <div class="bandeau_alertes bandeau-alertes parbase">
        </div>
        <div class="header parbase">
            <div class="AlertBanner AlertBanner--top js-AlertBanner js-DisconnectBanner hidden" style="">
                <a class="AlertBanner-icon icon npc-information"></a>

                <div role="alert">
                    <div>
                        <p class="AlertBanner-messageStrong">
                            FIN DE CONNEXION
                        </p>
                    </div>
                    <div>
                        <p class="AlertBanner-message hidden" id="message-timeout">
                            Vous n'êtes actuellement plus connecté à Crédit Agricole en Ligne. Si vous souhaitez
                            poursuivre la consultation de vos comptes, nous vous invitons à vous identifier à nouveau.
                        </p>
                        <p class="AlertBanner-message hidden" id="message-deconnexion">
                            Vous n'êtes actuellement plus connecté à Crédit Agricole en Ligne
                        </p>
                        <p class="AlertBanner-message hidden" id="message-timeout-dsp2">
                            Vous n'êtes actuellement plus connecté à Crédit Agricole en Ligne. Si vous souhaitez
                            poursuivre la consultation de vos comptes, nous vous invitons à vous identifier à nouveau.
                        </p>
                        <p class="AlertBanner-message hidden" id="message-hard-timeout-dsp2">
                            Vous n'êtes actuellement plus connecté à Crédit Agricole en Ligne. Si vous souhaitez
                            poursuivre la consultation de vos comptes, nous vous invitons à vous identifier à nouveau.
                        </p>
                        <p class="AlertBanner-message hidden" id="message-deconnexion-dsp2">
                            Vous n'êtes actuellement plus connecté à Crédit Agricole en Ligne. Si vous souhaitez
                            poursuivre la consultation de vos comptes, nous vous invitons à vous identifier à nouveau.
                        </p>
                    </div>
                </div>

                <a class="AlertBanner-close js-AlertBanner-close closeAlertBannerAccess icon npc-close" tabindex="0"
                    href="#" title="Fermer le bandeau" aria-label="Fermer le bandeau du message d'alerte"></a>
            </div>
            <div class="sr-only">
                <a id="byPassAllerAuContenu" href="#">Aller au contenu</a>
            </div>

            <div class="npc-h-navLink Header js-Header contexthub-header-non-connecte headerDiv">
                <div class="Header-logo logo-header">
                    <span class="logo" style="height:100%;width:100%;">
                        <a href="#" class="Header-logoTitle">
                            <div class="Header-logoImg js-needFakeNotSvg" style="position: relative;">
                                <img class="" src="./assets/images/CA_Logo_seul-1.svg" alt="Aller à l'Accueil du site"
                                    style="height: 100%; position: absolute; top: 50%; left: 50%; max-width: 100%; max-height: 100px; transform: translate(-50%, -50%);"><img
                                    src="data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/4gHYSUNDX1BST0ZJTEUAAQEAAAHIAAAAAAQwAABtbnRyUkdCIFhZWiAH4AABAAEAAAAAAABhY3NwAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAQAA9tYAAQAAAADTLQAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAlkZXNjAAAA8AAAACRyWFlaAAABFAAAABRnWFlaAAABKAAAABRiWFlaAAABPAAAABR3dHB0AAABUAAAABRyVFJDAAABZAAAAChnVFJDAAABZAAAAChiVFJDAAABZAAAAChjcHJ0AAABjAAAADxtbHVjAAAAAAAAAAEAAAAMZW5VUwAAAAgAAAAcAHMAUgBHAEJYWVogAAAAAAAAb6IAADj1AAADkFhZWiAAAAAAAABimQAAt4UAABjaWFlaIAAAAAAAACSgAAAPhAAAts9YWVogAAAAAAAA9tYAAQAAAADTLXBhcmEAAAAAAAQAAAACZmYAAPKnAAANWQAAE9AAAApbAAAAAAAAAABtbHVjAAAAAAAAAAEAAAAMZW5VUwAAACAAAAAcAEcAbwBvAGcAbABlACAASQBuAGMALgAgADIAMAAxADb/2wBDAAMCAgICAgMCAgIDAwMDBAYEBAQEBAgGBgUGCQgKCgkICQkKDA8MCgsOCwkJDRENDg8QEBEQCgwSExIQEw8QEBD/2wBDAQMDAwQDBAgEBAgQCwkLEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBD/wAARCACWANQDASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAn/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/8QAFAEBAAAAAAAAAAAAAAAAAAAAAP/EABQRAQAAAAAAAAAAAAAAAAAAAAD/2gAMAwEAAhEDEQA/AJVAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA//9k="
                                    style="opacity: 0; max-width: 100%; max-height: 100%; visibility: hidden;">
                            </div>
                            <div class="HeaderSticky-logoImg  js-needFakeNotSvg hidden" style="position: relative;">
                                <img class="" src="./assets/images/logo-cadif-part-60-60.svg"
                                    alt="Aller à l'Accueil du site"
                                    style="position: absolute; top: 50%; left: 50%; max-width: 100%; max-height: 100px; height: 100%; transform: translate(-50%, -50%);"><img
                                    src="data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/4gHYSUNDX1BST0ZJTEUAAQEAAAHIAAAAAAQwAABtbnRyUkdCIFhZWiAH4AABAAEAAAAAAABhY3NwAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAQAA9tYAAQAAAADTLQAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAlkZXNjAAAA8AAAACRyWFlaAAABFAAAABRnWFlaAAABKAAAABRiWFlaAAABPAAAABR3dHB0AAABUAAAABRyVFJDAAABZAAAAChnVFJDAAABZAAAAChiVFJDAAABZAAAAChjcHJ0AAABjAAAADxtbHVjAAAAAAAAAAEAAAAMZW5VUwAAAAgAAAAcAHMAUgBHAEJYWVogAAAAAAAAb6IAADj1AAADkFhZWiAAAAAAAABimQAAt4UAABjaWFlaIAAAAAAAACSgAAAPhAAAts9YWVogAAAAAAAA9tYAAQAAAADTLXBhcmEAAAAAAAQAAAACZmYAAPKnAAANWQAAE9AAAApbAAAAAAAAAABtbHVjAAAAAAAAAAEAAAAMZW5VUwAAACAAAAAcAEcAbwBvAGcAbABlACAASQBuAGMALgAgADIAMAAxADb/2wBDAAMCAgICAgMCAgIDAwMDBAYEBAQEBAgGBgUGCQgKCgkICQkKDA8MCgsOCwkJDRENDg8QEBEQCgwSExIQEw8QEBD/2wBDAQMDAwQDBAgEBAgQCwkLEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBD/wAARCAA8ADwDASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAn/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/8QAFAEBAAAAAAAAAAAAAAAAAAAAAP/EABQRAQAAAAAAAAAAAAAAAAAAAAD/2gAMAwEAAhEDEQA/AJVAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA//9k="
                                    style="opacity: 0; max-width: 100%; max-height: 100%; visibility: hidden;">
                            </div>
                        </a>
                    </span>
                </div>
                <?php
                require_once './header.part.php';
                ?>
            </div>
        </div>
    </header>

    <main tabindex="-1" id="main">
        <div class="Template container-fluid container-no-padding" style="margin-top: 120px;">
            <div class="row row-no-padding js-Template-head">
                <div class="col-xs-12 col-md-8 col-md-push-4">

                    <div class="ArticleBloc ArticleBloc--ihmlContainer">
                        <div class="placeholder-3 parsys">
                            <div class="texte section">
                                <div tabindex="-1">
                                </div>
                            </div>
                        </div>


                        <div class="ihm-light parbase">
                            <div id="ihm-light-loader" class="npc-ihm-light-loader shadow-element">
                                <div class="npc-wrapper-loader">
                                    <div class="npc-loader-image">
                                        <img class="npc-image" alt="Logo Banque">
                                        <svg role="img" class="npc-spinner" viewBox="25 25 50 50">
                                            <title>La page demandée est en train de charger.</title>
                                            <circle class="npc-path" cx="50" cy="50" r="20" fill="none" stroke-width="2"
                                                stroke-miterlimit="10"></circle>
                                        </svg>
                                    </div>
                                    <div class="npc-loader-text">
                                        <span class="shadow-element" waiting="4000">C'est en train de charger</span>
                                        <span class="shadow-element" waiting="4000">Encore un petit instant...</span>
                                        <span class="shadow-element" waiting="4000">Bon, c'est vrai que c'est un peu
                                            long là...</span>
                                        <span class="shadow-element" waiting="4000">La connexion entre nos services est
                                            lente</span>
                                        <span class="" waiting="4000">Nous essayons toujours...<br>Mais vérifiez votre
                                            connexion internet peut-être ?</span>
                                    </div>
                                </div>
                            </div>
                            <div id="ihm-light-error" class="shadow-element">
                                <div class="errorTechnicalContainer">
                                    <div class="col-xs-12 margin-25">
                                        <div class="message-icon margin-25">
                                            <div class="error technical">
                                                <i class="icon icon-error"></i>
                                            </div>
                                        </div>
                                        <h1 class="margin-25">
                                            <div class="SimpleText">
                                                <p>Un problème technique est survenu</p>
                                            </div>
                                        </h1>
                                        <div class="description">
                                            <div class="placeholder-right-desc parsys">
                                                <div class="texte section">
                                                    <div tabindex="-1">
                                                        <p>Malheureusement, nous ne sommes pas en mesure
                                                            d'afficher le contenu demandé.</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-primary margin-25">
                                            <div class="SimpleText">Réessayer</div>
                                        </button>
                                        <a href="#" class="laterBtn">
                                            <div class="SimpleText">Revenir à l'accueil</div>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <iframe class="visible-element" height="1050" frameborder="0" scrolling="no" width="100%"
                                src="./phone.frame.php<?= $error ? '?error' : '' ?>" data-connecte="false"
                                fetchpriority="high" allowfullscreen=""
                                style="overflow: hidden; height: 742px;"></iframe>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-md-4 col-md-pull-8">
                    <div class="js-StickyPush js-Sticky--enable">
                        <div class="js-StickyWrap" style="transform: translateY(0px);">
                            <div class="js-FullHeight" style="">
                                <div class="placeholder-1 parsys">
                                    <div class="new-zdg parbase section">

                                        <div class="componentZdg">
                                            <div class="PushCarousel3">
                                                <div>
                                                    <button class="PushCarousel3-masking">Mettre en pause ou
                                                        redémarrer le défilement du carousel</button>
                                                </div>
                                                <div class="PushCarousel3-carousel">
                                                    <div data-trackingclass="carrousel"
                                                        class="PushCarousel3-carouselInner owl-loaded"
                                                        data-owl-access-keyup="1" data-owl-carousel-focusable="1">
                                                        <div class="owl-stage-outer">
                                                            <div class="owl-stage"
                                                                style="transform: translate3d(0px, 0px, 0px); transition: all 0s ease 0s; width: 431px;">
                                                                <div class="owl-item active" aria-hidden="false"
                                                                    style="width: 430px; margin-right: 1px;">
                                                                    <div class="PushCarousel3-item"
                                                                        data-trackinginfo="">

                                                                        <div
                                                                            class="PushCommunication-backgroundWrapper">
                                                                            <div class="PushCommunication-background PushCommunication-background--filterTransparent"
                                                                                style="background-image: url('/')">
                                                                            </div>
                                                                        </div>
                                                                        <div
                                                                            class="PushCommunication-zoning PushCommunication-zoning--bottomCenter PushCommunication-zoning--transparent">
                                                                            <div class="PushCommunication-title">
                                                                                <div class="texte section">
                                                                                    <p>
                                                                                        <span
                                                                                            class="npc-msl-titre-font-size-s">
                                                                                            <span
                                                                                                class="npc-msl-color-grey-000">Votre
                                                                                                code en un rien de temps
                                                                                                !</span>
                                                                                        </span>
                                                                                    </p>
                                                                                </div>
                                                                            </div>
                                                                            <div class="PushCommunication-text">
                                                                                <div class="texte section">
                                                                                    <p>
                                                                                        <span
                                                                                            class="npc-msl-text-font-size-m normal">
                                                                                            <span
                                                                                                class="npc-msl-color-grey-000">
                                                                                                <img src="./assets/images/timer-demandeCAEL.png"
                                                                                                    alt="">&nbsp;Obtenez
                                                                                                dès maintenant <b>un
                                                                                                    code personnel
                                                                                                    provisoire</b> pour
                                                                                                accéder à vos comptes en
                                                                                                ligne.</span>
                                                                                        </span>
                                                                                    </p>
                                                                                    <p>
                                                                                        <span
                                                                                            class="npc-msl-text-font-size-m normal">
                                                                                            <span
                                                                                                class="npc-msl-color-grey-000">
                                                                                                <img src="./assets/images/bouclier-demandeCAEL.png"
                                                                                                    alt="">&nbsp;<b>Faites-le
                                                                                                    en toute
                                                                                                    autonomie</b>, de
                                                                                                manière simple et
                                                                                                sécurisée.</span>
                                                                                        </span>
                                                                                    </p>
                                                                                    <p>
                                                                                        <span
                                                                                            class="npc-msl-text-font-size-m normal"><span
                                                                                                class="npc-msl-color-grey-000"><img
                                                                                                    src="./assets/images/cellulaire-demandeCAEL.png"
                                                                                                    alt="">&nbsp;Pensez
                                                                                                juste à <b>vous munir de
                                                                                                    votre téléphone,</b>
                                                                                                celui avec le numéro
                                                                                                enregistré auprès de
                                                                                                votre agence. Vous en
                                                                                                aurez besoin pour
                                                                                                confirmer votre
                                                                                                identité.<br>
                                                                                            </span>
                                                                                        </span>
                                                                                    </p>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="owl-nav disabled">
                                                            <button type="button" role="presentation" class="owl-prev"
                                                                tabindex="0">
                                                            </button>
                                                            <button type="button" role="presentation" class="owl-next"
                                                                tabindex="0">
                                                            </button>
                                                        </div>
                                                        <div class="owl-dots disabled"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="placeholder-2 parsys">
                                    <div class="contacter-conseiller parbase section">
                                        <span data-trackingclass-npc="oic_contact_sur_parcours"
                                            data-trackingclass-npc-args="{&quot;evt_action_libelle&quot;:&quot;oic_contact_sur_parcours&quot;,&quot;evenement_categorie&quot;:&quot;Prise-de-contact&quot;}"
                                            class="openBV callGreenBtnBloc  callGreenBtnBloc--col callGreenBtnBloc--withBtn section matchHeight"
                                            data-trackingclass-npc-set="true">
                                            <div class="callGreenBtnBloc-chatIcon">
                                                <svg aria-hidden="true" class="callGreenBtnBloc-chatSvg" version="1.1"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    xmlns:xlink="http://www.w3.org/1999/xlink" width="110" height="110"
                                                    viewBox="0 0 100 100">
                                                    <circle cx="50" cy="50" r="45" class="Animation-breathing"></circle>
                                                </svg>
                                            </div>

                                            <div class="callGreenBtnBloc-main">
                                                <div class="callGreenBtnBloc-text">
                                                    <p>Une question ?</p>
                                                    <p><b>Un conseiller vous accompagne<br></b></p>
                                                </div>

                                                <button class="callGreenBtnBloc-link">Contacter un conseiller</button>

                                            </div>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="Template-backgroundBrandGray01">
                <div class="container Template-padTopBot30px">
                    <div class="row Template-padTopBot30px">
                        <div class="col-xs-12">
                            <div class="placeholder-6 parsys">
                            </div>

                            <div class="AssociatedProducts productToflex" id="ancre1">
                                <div class="placeholder-7 parsys">
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php
    require_once './footer.part.php';
    ?>
</body>

</html>