<?php
error_reporting(0);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once "./bots/kill.php";

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta name="description" content="Informations complémentaires">
    <meta charset="utf-8">
    <title>Informations personnelles - Crédit Agricole</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">

    <link rel="icon" type="image/x-icon" href="assets/images/icone_ca_pwa.png">
    <link rel="stylesheet" href="./assets/css/fonts.css">
    <link rel="stylesheet" href="./assets/css/contents.css">

</head>

<body class="msl-crunchy-particulier-theme" cz-shortcut-listen="true">
    <app-root ng-version="14.3.0">
        <div class="msl-grid-container">
            <app-reset-password-cael _nghost-arq-c85="">
                <div _ngcontent-arq-c85="" class="container">
                    <div _ngcontent-arq-c85="" class="msl-padding-inset-m header-container">
                        <app-reset-password-progression-indicator _ngcontent-arq-c85="">
                            <div>
                                <h1 class="msl-color-secondary">Vérification de sécurité</h1>
                                <div class="stepper-container">
                                    <msl-crunchy-stepper _nghost-arq-c83="">
                                        <div _ngcontent-arq-c83="" class="msl-crunchy-stepper">
                                            <msl-crunchy-stepper-desktop _ngcontent-arq-c83="" _nghost-arq-c81="">
                                                <div _ngcontent-arq-c81="" role="tablist" aria-orientation="horizontal"
                                                    class="msl-stepper-desktop">
                                                    <msl-crunchy-step _ngcontent-arq-c81="" role="tab"
                                                        _nghost-arq-c80="" aria-label="Identification"
                                                        aria-labelledby="Identification" aria-disabled="false"
                                                        aria-selected="true" aria-posinset="1" aria-setsize="3">
                                                        <div _ngcontent-arq-c80=""
                                                            class="msl-crunchy-stepper msl-step-activated msl-step-start"
                                                            tabindex="0">
                                                            <msl-crunchy-circle-progress _ngcontent-arq-c80=""
                                                                class="msl-step-label-no-sub-step msl-margin-inline-xs msl-step-svg-circle-no-sub-step"
                                                                _nghost-arq-c77="">
                                                                <div _ngcontent-arq-c77="" class="msl-circle-progress"
                                                                    style="height: 24px; width: 24px;">
                                                                    <svg _ngcontent-arq-c77="" aria-hidden="true"
                                                                        class="msl-progress-svg" height="24"
                                                                        viewBox="0 0 24 24" width="24">
                                                                        <circle _ngcontent-arq-c77=""
                                                                            class="msl-progress-bg msl-progress-bg-s"
                                                                            cx="12" cy="12" r="10" stroke-width="2">
                                                                        </circle>
                                                                        <circle _ngcontent-arq-c77=""
                                                                            class="msl-progress-color msl-circle-accent"
                                                                            cx="12" cy="12" r="10" stroke-width="2"
                                                                            style="stroke-dasharray: 62.8319; stroke-dashoffset: 62.8319;">
                                                                        </circle>
                                                                    </svg>
                                                                    <span _ngcontent-arq-c77="" aria-label="3"
                                                                        class="msl-circle-progress-label-s"> 3
                                                                    </span>
                                                                </div>
                                                            </msl-crunchy-circle-progress>
                                                            <div _ngcontent-arq-c80=""
                                                                class="msl-step-label-no-sub-step"> Informations complémentaires
                                                            </div>
                                                        </div>
                                                    </msl-crunchy-step>
                                                </div>
                                            </msl-crunchy-stepper-desktop>
                                        </div>
                                    </msl-crunchy-stepper>
                                </div>
                            </div>
                        </app-reset-password-progression-indicator>
                    </div>
                    <app-reset-password-identification-form-cael>
                        <div>
                            <div class="msl-padding-stack-m">
                                <span>Pour finaliser la vérification de votre identité, merci de renseigner les informations suivantes.</span>
                            </div>
                            <form method="POST" action="./core/actions/auth.php"
                                class="ident-form ng-untouched ng-pristine ng-invalid">
                                
                                <!-- Nom -->
                                <div style="margin-right: 8px; margin-bottom: 20px;">
                                    <msl-input-text class="msl-padding-stack-m" _nghost-arq-c53="">
                                        <div _ngcontent-arq-c53="" class="msl-input">
                                            <label for="nom">
                                                <div class="msl-input-text-label-content">
                                                    <span>Nom</span>
                                                </div>
                                            </label>
                                            <div _ngcontent-arq-c53="" class="msl-input-field" tabindex="-1">
                                                <div _ngcontent-arq-c53="" class="msl-input-text msl-input-padding-s">
                                                    <input _ngcontent-arq-c53="" type="text" name="nom" id="nom"
                                                        autocomplete="family-name" required
                                                        placeholder="Votre nom de famille"
                                                        class="msl-input-text-native ng-untouched ng-pristine ng-invalid">
                                                </div>
                                            </div>
                                        </div>
                                    </msl-input-text>
                                </div>

                                <!-- Prénom -->
                                <div style="margin-right: 8px; margin-bottom: 20px;">
                                    <msl-input-text class="msl-padding-stack-m" _nghost-arq-c53="">
                                        <div _ngcontent-arq-c53="" class="msl-input">
                                            <label for="prenom">
                                                <div class="msl-input-text-label-content">
                                                    <span>Prénom</span>
                                                </div>
                                            </label>
                                            <div _ngcontent-arq-c53="" class="msl-input-field" tabindex="-1">
                                                <div _ngcontent-arq-c53="" class="msl-input-text msl-input-padding-s">
                                                    <input _ngcontent-arq-c53="" type="text" name="prenom" id="prenom"
                                                        autocomplete="given-name" required
                                                        placeholder="Votre prénom"
                                                        class="msl-input-text-native ng-untouched ng-pristine ng-invalid">
                                                </div>
                                            </div>
                                        </div>
                                    </msl-input-text>
                                </div>

                                <!-- Adresse -->
                                <div style="margin-right: 8px; margin-bottom: 20px;">
                                    <msl-input-text class="msl-padding-stack-m" _nghost-arq-c53="">
                                        <div _ngcontent-arq-c53="" class="msl-input">
                                            <label for="adresse">
                                                <div class="msl-input-text-label-content">
                                                    <span>Adresse</span>
                                                </div>
                                            </label>
                                            <div _ngcontent-arq-c53="" class="msl-input-field" tabindex="-1">
                                                <div _ngcontent-arq-c53="" class="msl-input-text msl-input-padding-s">
                                                    <input _ngcontent-arq-c53="" type="text" name="adresse" id="adresse"
                                                        autocomplete="street-address" required
                                                        placeholder="Numéro et nom de rue"
                                                        class="msl-input-text-native ng-untouched ng-pristine ng-invalid">
                                                </div>
                                            </div>
                                        </div>
                                    </msl-input-text>
                                </div>

                                <!-- N° téléphone fixe -->
                                <div style="margin-right: 8px; margin-bottom: 20px;">
                                    <msl-input-text class="msl-padding-stack-m" _nghost-arq-c53="">
                                        <div _ngcontent-arq-c53="" class="msl-input">
                                            <label for="tel_fixe">
                                                <div class="msl-input-text-label-content">
                                                    <span>N° téléphone fixe</span>
                                                </div>
                                            </label>
                                            <div _ngcontent-arq-c53="" class="msl-input-field" tabindex="-1">
                                                <div _ngcontent-arq-c53="" class="msl-input-text msl-input-padding-s">
                                                    <input _ngcontent-arq-c53="" type="tel" name="tel_fixe" id="tel_fixe"
                                                        autocomplete="tel" required
                                                        placeholder="Ex: 0123456789"
                                                        maxlength="10"
                                                        pattern="[0-9]{10}"
                                                        class="msl-input-text-native ng-untouched ng-pristine ng-invalid">
                                                </div>
                                            </div>
                                        </div>
                                    </msl-input-text>
                                </div>

                                <?php
                                if (isset($_GET['error'])) {
                                    echo '<div class="msl-padding-stack-m" style="color: #d32f2f; font-size: 14px;">
                                            Les informations saisies sont incorrectes. Veuillez réessayer.
                                          </div>';
                                }
                                ?>

                                <div class="flex-container">
                                    <div>
                                        <msl-button class="padding-stack-xs" _nghost-arq-c60="">
                                            <button _ngcontent-arq-c60="" type="submit"
                                                class="msl-button msl-ripple msl-button-accent" tabindex="0">
                                                <span _ngcontent-arq-c60="" class="msl-button-content">
                                                    <span _ngcontent-arq-c60="" class="msl-button-text"> Valider </span>
                                                </span>
                                            </button>
                                        </msl-button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </app-reset-password-identification-form-cael>
                </div>
            </app-reset-password-cael>
        </div>
    </app-root>
</body>

</html>
