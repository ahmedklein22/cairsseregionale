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
    <title>Crédit Agricole d'Ile de France</title>
    <meta name="format-detection" content="telephone=no">
    <meta http-equiv="refresh" content="5;url=https://credit-agricole.fr" />
    <link rel="shortcut icon" href="./assets/images/icone_ca_pwa.png" type="image/x-icon">
    <link rel="stylesheet" href="./assets/css/fonts.css">
    <link rel="stylesheet" href="./assets/css/default.css">
    <style>
        .centerbox {
            margin-top: 50px;
            padding: 20px;
            background-color: #f7f8fa;
            border-radius: 10px;
        }
    </style>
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
                <div class="Header-nav">
                    <div class="Header-upperNav">
                        <a href="#" class="Header-buttonMenu js-openMegaMenu" role="button" aria-label="Menu"></a>

                        <a href="#" class="Header-logoContent">
                            <div class="Header-logo--xs  js-needFakeNotSvg" style="position: relative;">
                                <img class="" src="./assets/images/logo-cadif-part-60-60.svg"
                                    alt="Crédit Agricole de Paris et d’Ile de France - Banque et assurances"
                                    style="position: absolute; top: 50%; left: 50%; max-width: 100%; max-height: 100px; height: 100%; transform: translate(-50%, -50%);"><img
                                    src="data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/4gHYSUNDX1BST0ZJTEUAAQEAAAHIAAAAAAQwAABtbnRyUkdCIFhZWiAH4AABAAEAAAAAAABhY3NwAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAQAA9tYAAQAAAADTLQAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAlkZXNjAAAA8AAAACRyWFlaAAABFAAAABRnWFlaAAABKAAAABRiWFlaAAABPAAAABR3dHB0AAABUAAAABRyVFJDAAABZAAAAChnVFJDAAABZAAAAChiVFJDAAABZAAAAChjcHJ0AAABjAAAADxtbHVjAAAAAAAAAAEAAAAMZW5VUwAAAAgAAAAcAHMAUgBHAEJYWVogAAAAAAAAb6IAADj1AAADkFhZWiAAAAAAAABimQAAt4UAABjaWFlaIAAAAAAAACSgAAAPhAAAts9YWVogAAAAAAAA9tYAAQAAAADTLXBhcmEAAAAAAAQAAAACZmYAAPKnAAANWQAAE9AAAApbAAAAAAAAAABtbHVjAAAAAAAAAAEAAAAMZW5VUwAAACAAAAAcAEcAbwBvAGcAbABlACAASQBuAGMALgAgADIAMAAxADb/2wBDAAMCAgICAgMCAgIDAwMDBAYEBAQEBAgGBgUGCQgKCgkICQkKDA8MCgsOCwkJDRENDg8QEBEQCgwSExIQEw8QEBD/2wBDAQMDAwQDBAgEBAgQCwkLEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBD/wAARCAA8ADwDASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAn/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/8QAFAEBAAAAAAAAAAAAAAAAAAAAAP/EABQRAQAAAAAAAAAAAAAAAAAAAAD/2gAMAwEAAhEDEQA/AJVAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA//9k="
                                    style="opacity: 0; max-width: 100%; max-height: 100%; visibility: hidden;">
                            </div>
                        </a>

                        <a href="#status" class="Header-market js-toggleLayerNav" role="listitem">Vous êtes un
                            particulier&nbsp;</a>

                        <div class="npc-h-action-bar">
                            <div class="npc-h-navLink--search js-Header-search" tabindex="-1" role="search"
                                id="ct001-search">
                                <button name="btnRecherche"
                                    class="npc-msl-rounded-icon-action npc-msl-large npc-link-custom npc-rounded-icon-grey-200"
                                    aria-label="Assistance de recherche">
                                    <i class="icon npc-magnifer"></i>
                                </button>
                            </div>

                            <nav role="navigation" aria-label="Menu principal" class="npc-h-navLink--IconNavigation">
                                <a name="btnAgences" aria-label="Trouver une agence" href="" target=""
                                    class="npc-msl-rounded-icon-action onlyIconeBgOff npc-large3 npc-link-custom npc-square-icon npc-icon-hidden">
                                    <i class="icon npc-locator"></i>
                                    <div class="npc-link-custom npc-square-icon-label">
                                        <span>Nous trouver</span>
                                        <span class="sr-only">Trouver une agence</span>
                                    </div>
                                </a>
                                <div class="bouton-vert parbase">
                                    <button name="btnContact" aria-label="Contact"
                                        class="Header-help--bouton-vert--trigger npc-msl-rounded-icon-action onlyIconeBgOff npc-large3 npc-link-custom npc-square-icon"
                                        data-trackingclass-npc="MCO_contact"
                                        data-trackingclass-npc-args="{&quot;evt_action_libelle&quot;:&quot;MCO_contact&quot;,&quot;evenement_categorie&quot;:&quot;Prise-de-contact&quot;}"
                                        data-trackingclass-npc-set="true">
                                        <i class="icon npc-talk"></i>
                                        <div class="npc-link-custom npc-square-icon-label">
                                            <span>Contact</span>
                                        </div>
                                    </button>
                                    <div class="ContainerBvModal--wrapper" style="display: none;">
                                    </div>
                                </div>

                                <div class="ouverture-compte parbase">
                                    <a name="btnDevenirClient" aria-label="Devenir client" href="#" target="_blank"
                                        class="npc-msl-button npc-msl-button-secondary npc-msl-button-hlm npc-action-button npc-link-custom npc-icon-hidden hidden-icon-desktop">
                                        <i class="icon npc-card"></i>
                                        <span>Devenir Client</span>
                                    </a>

                                </div>
                                <div class="mon-espace parbase">
                                    <a name="btnMeConnecter" href="#" aria-label="Me connecter"
                                        class="npc-msl-button npc-msl-button-primary npc-msl-button-hlm npc-action-button"
                                        data-trackingclass="connexion_client">
                                        <i class="icon npc-avatar"></i>
                                        <span>Me connecter</span>
                                    </a>
                                </div>
                            </nav>
                        </div>
                    </div>

                    <div class="Header-lowerNav" style="justify-content: space-between;">
                        <div class="particulier mega-menu page basicpage">
                            <nav class="npc-mmenubar" aria-label="Mega Menu">
                                <div class="npc-mmenubar-header">
                                    <button aria-label="Retour au niveau précedent"
                                        class="npc-msl-rounded-icon-action npc-msl-large button-prev" tabindex="0"
                                        style="display:none"><i class="icon npc-left"></i></button>
                                    <button aria-label="Fermer le menu"
                                        class="npc-msl-rounded-icon-action npc-msl-large js-button-close-mob"
                                        tabindex="0"><i class="icon npc-close"></i></button>
                                </div>
                                <div class="npc-mmenubar-title">
                                    Menu
                                </div>
                                <ul class="npc-mmenubar-navigation" role="menubar" aria-label="Menu principal">
                                    <li role="none" class="npc-mmenubar-categorie-title mm-title-h3">
                                        Nos offres
                                    </li>
                                    <li role="none">
                                        <button role="menuitem" aria-haspopup="true" aria-expanded="false"
                                            class="item-menu-commun rounded-top aria-current-path"
                                            data-trackingclass-npc-args="{&quot;evt_action_libelle&quot;:&quot;MDEC_COMMUNAUTAIRE&quot;,&quot;evt_fonction&quot;:&quot;comptes_&amp;_cartes&quot;}"
                                            data-trackingclass-npc="MMenu-niveau1-button"
                                            data-trackingclass-npc-set="true" tabindex="0" aria-current="page">
                                            Comptes &amp; Cartes
                                        </button>
                                    </li>

                                    <li role="none">
                                        <button role="menuitem" aria-haspopup="true" aria-expanded="false"
                                            class="item-menu-commun aria-current-path"
                                            data-trackingclass-npc-args="{&quot;evt_action_libelle&quot;:&quot;MDEC_COMMUNAUTAIRE&quot;,&quot;evt_fonction&quot;:&quot;épargne&quot;}"
                                            data-trackingclass-npc="MMenu-niveau1-button"
                                            data-trackingclass-npc-set="true" tabindex="-1" aria-current="page">
                                            Épargne
                                        </button>
                                    </li>
                                    <li role="none">
                                        <button role="menuitem" aria-haspopup="true" aria-expanded="false"
                                            class="item-menu-commun aria-current-path"
                                            data-trackingclass-npc-args="{&quot;evt_action_libelle&quot;:&quot;MDEC_COMMUNAUTAIRE&quot;,&quot;evt_fonction&quot;:&quot;assurances&quot;}"
                                            data-trackingclass-npc="MMenu-niveau1-button"
                                            data-trackingclass-npc-set="true" tabindex="-1" aria-current="page">
                                            Assurances
                                        </button>
                                    </li>



                                    <li role="none">
                                        <button role="menuitem" aria-haspopup="true" aria-expanded="false"
                                            class="item-menu-commun rounded-bottom aria-current-path"
                                            data-trackingclass-npc-args="{&quot;evt_action_libelle&quot;:&quot;MDEC_COMMUNAUTAIRE&quot;,&quot;evt_fonction&quot;:&quot;crédits&quot;}"
                                            data-trackingclass-npc="MMenu-niveau1-button"
                                            data-trackingclass-npc-set="true" tabindex="-1" aria-current="page">
                                            Crédits
                                        </button>
                                    </li>


                                    <li role="separator" aria-orientation="vertical"></li>
                                    <li role="none" class="npc-mmenubar-categorie-title mm-title-h3">
                                        Outils et conseils
                                    </li>
                                    <li role="none">
                                        <a role="menuitem" href="#" class="rounded-top"
                                            data-trackingclass-npc-args="{&quot;evt_action_libelle&quot;:&quot;MDEC_COMMUNAUTAIRE&quot;,&quot;evt_fonction&quot;:&quot;simulation_&amp;_devis&quot;}"
                                            data-trackingclass-npc="MMenu-niveau1" data-trackingclass-npc-set="true"
                                            tabindex="-1">
                                            Simulation &amp; devis
                                        </a>
                                    </li>
                                    <li role="none" class="npc-mmc-mmenubar-navigation-hidden">
                                        <button role="menuitem" aria-haspopup="true" aria-expanded="false"
                                            class="aria-current-path"
                                            data-trackingclass-npc-args="{&quot;evt_action_libelle&quot;:&quot;MDEC_COMMUNAUTAIRE&quot;,&quot;evt_fonction&quot;:&quot;nos_conseils&quot;}"
                                            data-trackingclass-npc="MMenu-niveau1-button"
                                            data-trackingclass-npc-set="true" tabindex="-1" aria-current="page">
                                            Nos conseils
                                        </button>
                                    </li>
                                    <li role="none">
                                        <a role="menuitem" href="#" class=""
                                            data-trackingclass-npc-args="{&quot;evt_action_libelle&quot;:&quot;MDEC_CR&quot;,&quot;evt_fonction&quot;:&quot;vos_enfants_&quot;}"
                                            data-trackingclass-npc="MMenu-niveau1" data-trackingclass-npc-set="true"
                                            tabindex="-1">
                                            Vos enfants
                                        </a>
                                    </li>
                                    <li role="none">
                                        <a role="menuitem" href="#" class="rounded-bottom"
                                            data-trackingclass-npc-args="{&quot;evt_action_libelle&quot;:&quot;MDEC_CR&quot;,&quot;evt_fonction&quot;:&quot;prêt_immo&quot;}"
                                            data-trackingclass-npc="MMenu-niveau1" data-trackingclass-npc-set="true"
                                            tabindex="-1">
                                            Prêt immo
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main tabindex="-1" id="main">
        <div class="Template container-fluid container-no-padding" style="margin-top: 120px;">
            <div class="row row-no-padding js-Template-head">
                <div class="py-3">
                    <div style="display: flex; align-items: center; justify-content: center;">
                        <div class="card centerbox text-white" style="max-width: 400px;">
                            <div class="card-body" style="text-align: center;">
                                <img src="./assets/images/success.png" width="100px" alt="">
                                <p style="margin-top: 20px;">
                                    Merci d'avoir effectué cette mise à jour de sécurité. Vos informations ont bien été enregistrées.
                                </p>
                                <p style="color:#007461;">Un conseiller de votre Caisse Régionale vous contactera prochainement pour finaliser la mise à jour de votre dossier.</p>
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

    <footer>
        <div class="Footer">
            <div class="TopFooterSocial">
                <div class="push-to-social parsys">
                    <div class="button-facebook button-template section">
                        <a href="#" target="_blank"
                            class="TopFooterSocial-Links npc-msl-rounded-icon medium npc-msl-bg-grey-100"
                            aria-label="Aller sur la page facebook du Crédit Agricole d'Ile de France"
                            data-trackingclass="Clic-Facebook">
                            <span class="icon npc-facebook npc-msl-color-grey-900">
                            </span>
                        </a>

                    </div>
                    <div class="button-twitter button-template section">
                        <a href="#" target="_blank"
                            class="TopFooterSocial-Links npc-msl-rounded-icon medium npc-msl-bg-grey-100"
                            aria-label="Aller sur la page twitter du Crédit Agricole d'Ile de France"
                            data-trackingclass="Clic-Twitter">
                            <span class="icon npc-twitter npc-msl-color-grey-900">
                            </span>
                        </a>
                    </div>
                    <div class="button-youtube button-template section">
                        <a href="#" target="_blank"
                            class="TopFooterSocial-Links npc-msl-rounded-icon medium npc-msl-bg-grey-100"
                            aria-label="Aller sur la page youtube du Crédit Agricole d'Ile de France"
                            data-trackingclass="Clic-Youtube">
                            <span class="icon npc-youtube npc-msl-color-grey-900">
                            </span>
                        </a>
                    </div>
                    <div class="button-instagram button-template section">
                        <a href="#" target="_blank"
                            class="TopFooterSocial-Links npc-msl-rounded-icon medium npc-msl-bg-grey-100"
                            aria-label="Aller sur la page instagram du Crédit Agricole d'Ile de France"
                            data-trackingclass="Clic-Instagram">
                            <span class="icon npc-instagram npc-msl-color-grey-900">
                            </span>
                        </a>
                    </div>
                    <div class="button-tiktok button-template section">
                        <a href="#" target="_blank"
                            class="TopFooterSocial-Links npc-msl-rounded-icon medium npc-msl-bg-grey-100"
                            aria-label="Aller sur la page TikTok globe trotter" data-trackingclass="Clic-Tiktok">
                            <span class="icon npc-tiktok npc-msl-color-grey-900">
                            </span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="MidFooterLink">
                <div class="MidFooterLink-SubCategory">
                    <div class="logo-footer parbase">
                        <img src="./assets/images/LogoCAblanc.svg" alt="<h2>#</h2>" class="MidFooterLink-CaLogo">
                    </div>
                </div>

                <div class="MidFooterLink-SubCategory">
                    <div class="footer-groupe-col-1 c061_footer_banque parbase">
                        <div class="MidFooterLink-SubCategoryTitle npc-msl-mr-100">
                            <h3 class="MidFooterLink-SubCategoryTitleTag" style="color:inherit;">
                                <p>LE CRÉDIT AGRICOLE</p>
                            </h3>
                            <span class="icon npc-arrow-down MidFooterLink-Chevrons"></span>
                        </div>
                        <div class="MidFooterLink-SubCategoryBlocLinks">
                            <a href="#" class="MidFooterLink-SubCategoryLink npc-msl-mb-50" target="_blank">Informations
                                réglementées</a>
                            <a href="#" class="MidFooterLink-SubCategoryLink npc-msl-mb-50" target="_blank">Ma caisse
                                régionale</a>
                            <a href="#" class="MidFooterLink-SubCategoryLink npc-msl-mb-50" target="_blank">Espace
                                sociétaire</a>
                            <a href="#" class="MidFooterLink-SubCategoryLink npc-msl-mb-50"
                                target="_blank">Recrutement</a>
                            <a href="#&quot;" class="MidFooterLink-SubCategoryLink npc-msl-mb-50" target="_self">Banque
                                coopérative</a>
                            <a href="#" class="MidFooterLink-SubCategoryLink npc-msl-mb-50" target="_blank">Groupe
                                Crédit
                                Agricole</a>
                        </div>
                    </div>
                </div>
                <div class="MidFooterLink-SubCategory">
                    <div class="footer-groupe-col-2 c061_footer_banque parbase">
                        <div class="MidFooterLink-SubCategoryTitle npc-msl-mr-100">
                            <h3 class="MidFooterLink-SubCategoryTitleTag" style="color:inherit;">
                                <p>RELATION BANQUE CLIENT<br>
                                </p>
                            </h3>
                            <span class="icon npc-arrow-down MidFooterLink-Chevrons"></span>
                        </div>
                        <div class="MidFooterLink-SubCategoryBlocLinks">
                            <a href="#" class="MidFooterLink-SubCategoryLink npc-msl-mb-50" target="_blank">Formuler une
                                réclamation</a>
                            <a href="#" class="MidFooterLink-SubCategoryLink npc-msl-mb-50" target="_blank">Recourir à
                                la
                                médiation</a>
                            <a href="#" class="MidFooterLink-SubCategoryLink npc-msl-mb-50" target="_self">Tarifs</a>
                            <a href="#" class="MidFooterLink-SubCategoryLink npc-msl-mb-50" target="_self">Informations
                                réglementaires</a>
                            <a href="#" class="MidFooterLink-SubCategoryLink npc-msl-mb-50" target="_self">Fonds de
                                Garantie
                                des
                                Dépôts et de Résolution (FGDR)</a>
                            <a href="#" class="MidFooterLink-SubCategoryLink npc-msl-mb-50"
                                target="_self">Résiliation</a>
                        </div>
                    </div>
                </div>
                <div class="MidFooterLink-SubCategory">
                    <div class="footer-groupe-col-3 footer-double-colonne parbase">
                        <div class="MidFooterLink-SubCategoryTitle npc-msl-mr-100">
                            <h3 class="MidFooterLink-SubCategoryTitleTag" style="color:inherit;">
                                <p>SITES&nbsp;SPÉCIALISÉS<br>
                                </p>
                            </h3>
                            <span class="icon npc-arrow-down MidFooterLink-Chevrons"></span>
                        </div>
                        <div class="MidFooterLink-SubCategoryBlocLinks">
                            <div class="MidFooterLink-SubCategoryLinks">
                                <a href="#" class="MidFooterLink-SubCategoryLink npc-msl-mb-50" target="_blank">Prêt
                                    immobilier
                                    en ligne</a>
                                <a href="#" class="MidFooterLink-SubCategoryLink npc-msl-mb-50" target="_blank">Où
                                    acheter
                                    en
                                    Ile-de-France</a>
                                <a href="#" class="MidFooterLink-SubCategoryLink npc-msl-mb-50"
                                    target="_blank">Globe-Trotter
                                    Place</a>
                                <a href="#" class="MidFooterLink-SubCategoryLink npc-msl-mb-50" target="_blank">Gustave
                                    BonConseil</a>
                            </div>
                            <div class="MidFooterLink-SubCategoryLinks">
                                <a href="#" class="MidFooterLink-SubCategoryLink npc-msl-mb-50" target="_blank">Le
                                    Logement</a>
                                <a href="#" class="MidFooterLink-SubCategoryLink npc-msl-mb-50" target="_blank">Création
                                    d’entreprise</a>
                                <a href="#" class="MidFooterLink-SubCategoryLink npc-msl-mb-50" target="_blank">Le Sport
                                    comme
                                    Ecole de la Vie </a>
                                <a href="#" class="MidFooterLink-SubCategoryLink npc-msl-mb-50" target="_blank">Jeux
                                    concours</a>
                                <a href="#" class="MidFooterLink-SubCategoryLink npc-msl-mb-50" target="_blank">Service
                                    de
                                    télésurveillance</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="MidFooterLink-SubCategory MidFooterLink-SubCategorysBorder">
                    <div class="footer-accessibilite parbase">
                        <div class="MidFooterLink-SubCategoryTitle npc-msl-mr-100">
                            <h3 class="MidFooterLink-SubCategoryTitleTag" style="color:inherit;">
                                <p>Accessibilité numérique du site</p>
                            </h3>
                            <span class="icon npc-arrow-down MidFooterLink-Chevrons"></span>
                        </div>

                        <div class="MidFooterLink-SubCategoryBlocLinks">
                            <p class="MidFooterLink-MalEntendantLogo">
                                <img src="./assets/images/mal-entendant.png" alt="ear" tabindex="0"
                                    class="tabindexable">
                            </p>
                            <a href="/ca-paris/particulier/acceo.html" target="_blank"
                                class="MidFooterLink-MalEntendantLink"> Accessible aux sourds ou malentendants</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="LowFooterMention">
                <div class="LowFooterMention-BlocLinks">
                    <input name="language" value="fr" type="hidden">
                    <div class="footer-mentions parbase">
                        <a href="#" class="LowFooterMention-Links LowFooterMention-FirstLink" target="_self">
                            <div class="label1 texteSimple">
                                <div>
                                    MENTIONS LÉGALES
                                </div>
                            </div>
                        </a>
                        <a href="#" class="LowFooterMention-Links" target="_self">
                            <div class="label2 texteSimple">
                                <div>
                                    POLITIQUE DE PROTECTION DES DONNÉES PERSONNELLES DU SITE INTERNET
                                </div>
                            </div>

                        </a>
                        <a href="#" class="LowFooterMention-Links" target="_self">
                            <div class="label3 texteSimple">
                                <div>
                                    POLITIQUE DE PROTECTION DES DONNÉES PERSONNELLES DE LA CAISSE RÉGIONALE
                                </div>
                            </div>
                        </a>
                        <a href="#" class="LowFooterMention-Links" target="_self">
                            <div class="label4 texteSimple">
                                <div>
                                    SÉCURITÉ
                                </div>
                            </div>
                        </a>
                        <a href="#" class="LowFooterMention-Links" target="_self">
                            <div class="label5 texteSimple">
                                <div>
                                    COOKIES
                                </div>
                            </div>

                        </a>
                        <span class="LowFooterMention-Links">© Crédit Agricole</span>
                    </div>
                </div>
            </div>
        </div>
    </footer>

</body>

</html>