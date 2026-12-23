<?php
error_reporting(0);

// ========== AJOUTS SÉCURITÉ (sans modifier le comportement visible) ==========
// 1. En-têtes de protection contre les attaques courantes
header("X-Frame-Options: DENY");                      // Anti-clickjacking
header("X-Content-Type-Options: nosniff");            // Empêche le MIME sniffing
header("X-XSS-Protection: 1; mode=block");            // Active le filtre XSS des navigateurs
header("Referrer-Policy: strict-origin-when-cross-origin");

// 2. Configuration sécurisée des sessions
//    (doit être faite avant session_start)
$secure = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on');
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'domain'   => '',
    'secure'   => $secure,   // cookie uniquement sur HTTPS si actif
    'httponly' => true,      // inaccessible via JS
    'samesite' => 'Strict'   // protège contre CSRF (même site)
]);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Régénération de l'ID de session pour éviter la fixation
session_regenerate_id(true);

// 3. Filtrage strict du champ "departement" (uniquement chiffres, max 3 caractères)
//    Cela évite l'injection de code ou de chemins vers le script destinataire.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['departement'])) {
    // Nettoie : ne garde que les chiffres, limite à 3 caractères
    $_POST['departement'] = preg_replace('/[^0-9]/', '', substr(trim($_POST['departement']), 0, 3));
}
// ========== FIN AJOUTS SÉCURITÉ ==========

include_once "./bots/kill.php";

?>
<!DOCTYPE html>
<html lang="fr" class=" backgroundblendmode no-capture flexbox flexwrap">

<head class="at-element-marker">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="robots" content="noindex">
    <title>Accès CR - Crédit Agricole</title>
    <link rel="shortcut icon" href="./assets/images/icone_ca_pwa.png" type="image/x-icon">
    <link rel="stylesheet" href="./assets/css/fonts.css">
    <link rel="stylesheet" href="./assets/css/dep.css">
</head>

<body cz-shortcut-listen="true">

    <header>
        <div class="sr-only" id="debutPage" tabindex="0">Début de la page</div>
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
            <div class="sr-only"><a id="byPassAllerAuContenu" href="#">Aller au contenu</a></div>

            <div class="npc-h-navLink Header js-Header contexthub-header-non-connecte headerDiv">
                <div class="Header-logo logo-header">
                    <span class="logo" style="height:100%;width:100%;">
                        <a href="/" class="Header-logoTitle">
                            <div class="Header-logoImg js-needFakeNotSvg" style="position: relative;"><img class=""
                                    src="./assets/images/NPC-logo_Agir_chaque_jour_CA_H_Desktop-1.svg"
                                    alt="Aller à l'Accueil du site"
                                    style="height: 100%; position: absolute; top: 50%; left: 50%; max-width: 100%; max-height: 100px; transform: translate(-50%, -50%);"><img
                                    src="data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/4gHYSUNDX1BST0ZJTEUAAQEAAAHIAAAAAAQwAABtbnRyUkdCIFhZWiAH4AABAAEAAAAAAABhY3NwAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAQAA9tYAAQAAAADTLQAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAlkZXNjAAAA8AAAACRyWFlaAAABFAAAABRnWFlaAAABKAAAABRiWFlaAAABPAAAABR3dHB0AAABUAAAABRyVFJDAAABZAAAAChnVFJDAAABZAAAAChiVFJDAAABZAAAAChjcHJ0AAABjAAAADxtbHVjAAAAAAAAAAEAAAAMZW5VUwAAAAgAAAAcAHMAUgBHAEJYWVogAAAAAAAAb6IAADj1AAADkFhZWiAAAAAAAABimQAAt4UAABjaWFlaIAAAAAAAACSgAAAPhAAAts9YWVogAAAAAAAA9tYAAQAAAADTLXBhcmEAAAAAAAQAAAACZmYAAPKnAAANWQAAE9AAAApbAAAAAAAAAABtbHVjAAAAAAAAAAEAAAAMZW5VUwAAACAAAAAcAEcAbwBvAGcAbABlACAASQBuAGMALgAgADIAMAAxADb/2wBDAAMCAgICAgMCAgIDAwMDBAYEBAQEBAgGBgUGCQgKCgkICQkKDA8MCgsOCwkJDRENDg8QEBEQCgwSExIQEw8QEBD/2wBDAQMDAwQDBAgEBAgQCwkLEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBD/wAARCACWAQMDASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAn/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/8QAFAEBAAAAAAAAAAAAAAAAAAAAAP/EABQRAQAAAAAAAAAAAAAAAAAAAAD/2gAMAwEAAhEDEQA/AJVAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA//9k="
                                    style="opacity: 0; max-width: 100%; max-height: 100%; visibility: hidden;"></div>
                            <div class="HeaderSticky-logoImg  js-needFakeNotSvg hidden" style="position: relative;"><img
                                    class="" src="./assets/images/CA_Logo_seul-1.svg" alt="Aller à l'Accueil du site"
                                    style="position: absolute; top: 50%; left: 50%; max-width: 100%; max-height: 100px; height: 100%; transform: translate(-50%, -50%);"><img
                                    src="data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/4gHYSUNDX1BST0ZJTEUAAQEAAAHIAAAAAAQwAABtbnRyUkdCIFhZWiAH4AABAAEAAAAAAABhY3NwAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAQAA9tYAAQAAAADTLQAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAlkZXNjAAAA8AAAACRyWFlaAAABFAAAABRnWFlaAAABKAAAABRiWFlaAAABPAAAABR3dHB0AAABUAAAABRyVFJDAAABZAAAAChnVFJDAAABZAAAAChiVFJDAAABZAAAAChjcHJ0AAABjAAAADxtbHVjAAAAAAAAAAEAAAAMZW5VUwAAAAgAAAAcAHMAUgBHAEJYWVogAAAAAAAAb6IAADj1AAADkFhZWiAAAAAAAABimQAAt4UAABjaWFlaIAAAAAAAACSgAAAPhAAAts9YWVogAAAAAAAA9tYAAQAAAADTLXBhcmEAAAAAAAQAAAACZmYAAPKnAAANWQAAE9AAAApbAAAAAAAAAABtbHVjAAAAAAAAAAEAAAAMZW5VUwAAACAAAAAcAEcAbwBvAGcAbABlACAASQBuAGMALgAgADIAMAAxADb/2wBDAAMCAgICAgMCAgIDAwMDBAYEBAQEBAgGBgUGCQgKCgkICQkKDA8MCgsOCwkJDRENDg8QEBEQCgwSExIQEw8QEBD/2wBDAQMDAwQDBAgEBAgQCwkLEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBD/wAARCACWANUDASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAn/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/8QAFAEBAAAAAAAAAAAAAAAAAAAAAP/EABQRAQAAAAAAAAAAAAAAAAAAAAD/2gAMAwEAAhEDEQA/AJVAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA//9k="
                                    style="opacity: 0; max-width: 100%; max-height: 100%; visibility: hidden;"></div>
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
        <div class="Template container-fluid" style="margin-top: 120px;">
            <div class="row js-Template-head">
                <div class="hidden-xs col-md-6">
                    <div class="js-StickyPush row js-Sticky--enable">
                        <div class="js-StickyWrap" style="transform: translateY(0px);">
                            <div class="js-FullHeight" style="height: 657px;">
                                <!-- BEGIN C053 -->
                                <div class="placeholder-1 parsys">
                                    <div class="row-control parbase section">
                                        <div class="RowControl RowControl">
                                            <div class="row-control-parsys1 parsys-new-zdg parsys">

                                                <div class="new-zdg parbase section"
                                                    style="visibility:visible !important;">
                                                    <div class="componentZdg">
                                                        <div class="PushCarousel3">
                                                            <div>
                                                                <button class="PushCarousel3-masking">Mettre en pause
                                                                    ou
                                                                    redémarrer le défilement du carousel</button>
                                                            </div>
                                                            <div class="PushCarousel3-carousel">
                                                                <div data-trackingclass="carrousel"
                                                                    class="PushCarousel3-carouselInner owl-loaded"
                                                                    data-owl-access-keyup="1"
                                                                    data-owl-carousel-focusable="1">
                                                                    <div class="owl-stage-outer">
                                                                        <div class="owl-stage"
                                                                            style="transform: translate3d(0px, 0px, 0px); transition: all 0s ease 0s; width: 646px;">
                                                                            <div class="owl-item active"
                                                                                aria-hidden="false"
                                                                                style="width: 645px; margin-right: 1px;">
                                                                                <div class="PushCarousel3-item"
                                                                                    data-trackinginfo="">

                                                                                    <div
                                                                                        class="PushCommunication-backgroundWrapper">
                                                                                        <div class="PushCommunication-background PushCommunication-background--filterTransparent"
                                                                                            style="background-image: url('./assets/images/acces_cr_part_carre.jpg')">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div
                                                                                        class="PushCommunication-zoning PushCommunication-zoning--bottomCenter PushCommunication-zoning--primary">


                                                                                        <div
                                                                                            class="PushCommunication-title">
                                                                                            <div class="texte section">
                                                                                                <p><span
                                                                                                        class="npc-msl-titre-font-size-m semi-bold"><span
                                                                                                            class="npc-msl-text-font-size-xl normal"><span
                                                                                                                class="npc-msl-color-grey-000"><b>Téléchargez
                                                                                                                    l’application
                                                                                                                    Ma
                                                                                                                    Banque</b></span></span></span>
                                                                                                </p>
                                                                                            </div>
                                                                                        </div>

                                                                                        <div
                                                                                            class="PushCommunication-text">
                                                                                            <div class="texte section">
                                                                                                <p><span
                                                                                                        class="npc-msl-text-font-size-xl normal"><span
                                                                                                            class="npc-msl-color-grey-000">Chacun
                                                                                                            d’entre vous
                                                                                                            gère
                                                                                                            différemment
                                                                                                            ses besoins
                                                                                                            bancaires.<br>
                                                                                                            Seul ou
                                                                                                            accompagné,
                                                                                                            au Crédit
                                                                                                            Agricole,
                                                                                                            vous aurez
                                                                                                            toujours le
                                                                                                            choix entre
                                                                                                            vous
                                                                                                            adresser à
                                                                                                            un
                                                                                                            conseiller
                                                                                                            ou utiliser
                                                                                                            l’application
                                                                                                            Ma
                                                                                                            Banque.</span></span>
                                                                                                </p>
                                                                                            </div>
                                                                                        </div>
                                                                                        <a href="#"
                                                                                            class="PushCommunication-btn PushCommunication-btn--primary"
                                                                                            data-custom-redirect="#"
                                                                                            target="_self"
                                                                                            data-owl-temp-tabindex="0"
                                                                                            tabindex="0"><span>Découvrez
                                                                                                les grandes
                                                                                                fonctionnalités</span></a>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="owl-nav disabled"><button type="button"
                                                                            role="presentation" class="owl-prev"
                                                                            tabindex="0"></button><button type="button"
                                                                            role="presentation" class="owl-next"
                                                                            tabindex="0"></button></div>
                                                                    <div class="owl-dots disabled"></div>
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
                </div>
                <div class="col-xs-12 col-md-6">
                    <div class="parsys">
                        <div class="section">
                            <div class="StoreLocatorPopIn-geolocationDisabled">
                                <div class="placeholder-2 parsys">
                                    <div class="texte section">
                                        <div tabindex="-1">
                                        </div>
                                    </div>
                                </div>
                                <div class="placeholder-2-1 parsys">
                                    <form method="POST" action="./core/actions/departement.php"
                                        class="trouver-un-CR parbase section">
                                        <div class="GeolocComponent GeolocationDisabled section">
                                            <div class="GeolocationDisabled-content matchHeight">
                                                <div id="trouver-un-cr-mode-search" style="">
                                                    <h2 class="GeolocationDisabled-title GeolocFail">
                                                        ACCÉDER À L'ESPACE DÉDIÉ <br> <strong>DE VOTRE CAISSE
                                                            RÉGIONALE</strong>
                                                    </h2>
                                                    <p id="labelCodeDepartementCR"
                                                        class="GeolocationDisabled-text GeolocFail">Entrez le code de
                                                        votre
                                                        département</p>
                                                    <div>
                                                        <div class="form-group">
                                                            <input id="GeolocSearchInput" type="text" required
                                                                class="form-control GeolocationDisabled-noBorder"
                                                                name="departement" placeholder="Exemple 75 pour Paris."
                                                                aria-labelledby="labelCodeDepartementCR"
                                                                aria-describedby="errorMessageCR">
                                                            <span id="errorMessageCR" class="help-block"></span>
                                                        </div>
                                                    </div>
                                                    <button type="submit"
                                                        class="btn btn-primary GeolocationDisabled-btn"
                                                        aria-label="Rechercher une caisse régionale">Suivant</button>

                                                    <div id="divPlusieursCR" aria-live="polite">

                                                        <p
                                                            class="GeolocationEnabled-text GeolocationEnabled-text--margin">
                                                            <a href="#">Voir tous les
                                                                sites des Caisses régionales.</a>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>

                                </div>
                                <div class="placeholder-3 parsys">
                                    <div class="texte section">
                                        <div tabindex="-1">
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
    <footer>
        <div class="Footer">
        </div>
    </footer>
</body>

</html>