<style type="text/css">

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    line-height: 1.7;
    color: #1a1a1a;
    background: white;
    padding: 40px;
}

/* En-tête du document */
.header-section {
    text-align: center;
    margin-bottom: 2rem;
    border-bottom: 3px solid #58b8e5;
    padding-bottom: 1.5rem;
}

.header-title {
    font-size: 48px;
    font-weight: 700;
    color: #2f1c9c;
    background: linear-gradient(135deg, #58b8e5 0%, #2f1c9c 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    letter-spacing: 2px;
    margin-bottom: 1rem;
}

.header-subtitle {
    font-size: 14px;
    color: #666;
    letter-spacing: 1px;
    text-transform: uppercase;
    font-weight: 600;
}

/* Corps du document */
#corps1 {
    font-size: 15px;
    line-height: 1.8;
    color: #333;
    margin-bottom: 2rem;
}

#corps2 {
    font-size: 15px;
    text-align: center;
    font-weight: 600;
    color: #2f1c9c;
    margin-top: 3rem;
}

/* Paragraphes */
p {
    margin: 0.8rem 0;
    text-align: justify;
    color: #333;
    font-size: 15px;
}

/* Titres d'articles */
h3 {
    font-size: 16px;
    font-weight: 700;
    color: #2f1c9c;
    margin-top: 1.5rem;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #58b8e5;
    display: inline-block;
}

u {
    text-decoration: underline;
    text-decoration-color: #58b8e5;
    text-decoration-thickness: 2px;
    text-underline-offset: 4px;
}

/* Tableaux */
table {
    font-size: 15px;
    width: 100%;
    border-collapse: collapse;
    margin: 1rem 0;
}

table[align="center"] {
    width: auto;
    margin: 0 auto 2rem;
}

table[align="center"] tr td {
    background: linear-gradient(135deg, #58b8e5 0%, #2f1c9c 100%);
    color: white;
    padding: 20px 40px;
    text-align: center;
    font-size: 48px;
    font-weight: 700;
    letter-spacing: 3px;
    box-shadow: 0 8px 24px rgba(88, 184, 229, 0.3);
    border-radius: 0;
}

/* Tableaux de signature */
table:not([align="center"]) {
    width: 100%;
    margin-top: 3rem;
    border-spacing: 2rem;
}

table:not([align="center"]) tr td {
    text-align: center;
    padding: 2rem 1rem;
    border-top: 2px solid #2f1c9c;
    font-weight: 600;
    color: #2f1c9c;
    font-size: 14px;
}

table:not([align="center"]) tr td h3 {
    margin-top: 0;
    border: none;
    padding-bottom: 0;
    font-size: 15px;
}

table:not([align="center"]) tr td:empty {
    border-top: none;
    padding: 0;
}

/* Mention spéciale */
#mention {
    font-size: 14px;
    font-weight: 600;
    color: #56ab2f;
    background: #f0fff4;
    padding: 1rem;
    border-left: 4px solid #56ab2f;
    margin: 1rem 0;
    border-radius: 4px;
}

/* Mention spéciale warning */
.note-warning {
    font-size: 14px;
    font-weight: 600;
    color: #f59e0b;
    background: #fffef3;
    padding: 1rem;
    border-left: 4px solid #f59e0b;
    margin: 1rem 0;
    border-radius: 4px;
}

/* Strong */
strong {
    color: #2f1c9c;
    font-weight: 700;
}

/* Espaces vides */
.spacer {
    height: 0.5rem;
}

.spacer-lg {
    height: 1.5rem;
}

/* Section "Entre" et "Et" */
.parties-section {
    background: #f8fafc;
    padding: 1.5rem;
    border-radius: 8px;
    margin: 1.5rem 0;
    border-left: 4px solid #58b8e5;
}

.parties-section p {
    text-align: justify;
    margin: 0.6rem 0;
}

.parties-label {
    font-weight: 700;
    color: #2f1c9c;
    font-size: 16px;
    margin-top: 1rem;
    margin-bottom: 0.5rem;
}

/* Mise en forme générale */
.document-wrapper {
    max-width: 850px;
    margin: 0 auto;
    background: white;
}

/* Page break pour l'impression */
@media print {
    body {
        padding: 20px;
    }

    .header-section {
        page-break-after: avoid;
    }

    h3 {
        page-break-after: avoid;
    }

    p {
        orphans: 3;
        widows: 3;
    }
}

/* Responsive */
@media (max-width: 768px) {
    body {
        padding: 20px;
    }

    .header-title {
        font-size: 32px;
    }

    table:not([align="center"]) {
        border-spacing: 1rem;
    }

    table:not([align="center"]) tr td {
        padding: 1.5rem 0.5rem;
    }

    p {
        text-align: left;
        font-size: 14px;
    }

    #corps1 {
        font-size: 14px;
    }
}

</style>

<div id="corps1">

    <!-- En-tête du document -->
    <div class="header-section">
        <div class="header-title">CONVENTION</div>
        <div class="header-subtitle">Accord de Prestation Médicale</div>
    </div>

    <!-- Section des parties -->
    <h3 style="margin-top: 0;"><u>PARTIES À LA CONVENTION</u></h3>

    <div class="parties-section">
        <p class="parties-label">📋 PREMIÈRE PARTIE</p>
        <p>
            <strong>SOGEMAD</strong> - Société de Gestion Maladie<br>
            <strong>Siège Social :</strong> Plateau, Boulevard de la Delafosse, SICOGI cité Esculape Bat. G 2ème étage face BCEAO<br>
            <strong>Adresse :</strong> 11 B.P. 1310 Abidjan 11<br>
            <strong>Contact :</strong> Tél. 20.22.09.48/71 | Fax. 20.22.09.56<br>
            <strong>Représentant :</strong> Monsieur KOUADIO KOUAME LUCIEN, Directeur
        </p>
    </div>

    <div class="parties-section">
        <p class="parties-label">🏥 DEUXIÈME PARTIE</p>
        <p>
            <strong><?php echo $nomPresta ; ?></strong><br>
            <strong>Localisation :</strong> <?php echo $villePresta ; ?><br>
            <strong>Contact :</strong> <?php echo $contact ; ?><br>
            <strong>Adresse :</strong> <?php echo $adressPresta ; ?><br>
            <strong>Représentant :</strong> <?php echo $representant ; ?>
        </p>
    </div>

    <p style="text-align: center; margin: 2rem 0; font-weight: 600; color: #2f1c9c;">
        Il a été convenu ce qui suit :
    </p>

    <!-- Articles de la convention -->
    <div class="spacer-lg"></div>

    <h3><u>ARTICLE 1 :</u> OBJET DE LA CONVENTION</h3>
    <p>
        Par la présente Convention, l'Hôpital général s'engage à fournir des soins aux personnes dont la couverture médicale est assurée par la société SOGEMAD ci-dessus désignée selon les modalités précisées ci-dessous.
    </p>

    <h3><u>ARTICLE 2 :</u> CONDITIONS D'ACCÈS AUX PRESTATIONS</h3>
    <p>
        L'Hôpital général s'engage à offrir les soins aux assurés bénéficiant de la présente convention conformément aux règles de l'art et en respectant la déontologie médicale.
    </p>
    <p><strong>Les prestations accordées sont :</strong></p>
    <p style="margin-left: 1.5rem;">
        ✓ Les soins généraux<br>
        ✓ Les consultations médicales<br>
        ✓ Les actes chirurgicaux<br>
        ✓ Les accouchements<br>
        ✓ Les hospitalisations<br>
        ✓ Les examens diagnostiques
    </p>
    <div id="mention">
        <strong>⚠ IMPORTANT :</strong> Les fournitures de médicaments ne sont pas prises en compte dans les bons de prise en charge.
    </div>

    <h3><u>ARTICLE 3 :</u> MODIFICATIONS APPORTÉES À LA CONVENTION</h3>
    <p>
        Des dispositions spéciales peuvent être envisagées par un avenant signé par l'Hôpital Général et la société concernée.
    </p>

    <h3><u>ARTICLE 4 :</u> CONDITIONS D'ACCÈS AUX PRESTATIONS</h3>
    <p>
        <strong>4.1 - Prestations programmées :</strong><br>
        Pour toutes prestations programmées, l'adhérent devra présenter sa carte d'assuré maladie en cours de validité établie par la SOGEMAD ainsi qu'une fiche de déclaration de maladie délivrée par elle. La fiche de déclaration fait office de bon de prise en charge.
    </p>
    <p>
        <strong>4.2 - Cas d'urgence :</strong><br>
        En cas d'urgence, L'Hôpital Général examinera le malade sur présentation de sa carte d'assuré maladie de la SOGEMAD. L'Hôpital Général informera la SOGEMAD, qui s'engage à faire parvenir la fiche de déclaration de maladie par les soins d'une personne physique ou par tout autre moyen de transmission appropriée dans les 48 heures qui suivent la date d'admission du malade.
    </p>
    <p>
        <strong>4.3 - Vérification d'identité :</strong><br>
        Dans la mesure du possible, L'Hôpital Général effectuera un contrôle sur l'identité du patient, en possession de sa carte d'assuré maladie, au vu d'une des pièces suivantes :
    </p>
    <p style="margin-left: 1.5rem;">
        • Passeport<br>
        • Carte Nationale d'Identité<br>
        • Carte de séjour<br>
        • Permis de conduire
    </p>

    <h3><u>ARTICLE 5 :</u> TARIFS</h3>
    <p>
        Les prestations accordées aux assurés seront facturées selon les tarifs en vigueur.
    </p>

    <h3><u>ARTICLE 6 :</u> LA FACTURATION</h3>
    <p>
        <strong>6.1 - Modalités de facturation :</strong><br>
        La facturation des actes établie en double exemplaire, fera apparaître les mentions suivantes :
    </p>
    <p style="margin-left: 1.5rem;">
        • L'identité du patient (code adhérent)<br>
        • Le numéro de la chambre (cas d'hospitalisation)<br>
        • La désignation de chaque acte<br>
        • La valeur de chaque acte<br>
        • Le nombre de prestations fournies<br>
        • La durée de séjour (cas d'hospitalisation)<br>
        • Le montant total des prestations<br>
        • Le net à payer en chiffre et en lettres<br>
        • La date et le numéro de la facture<br>
        • La signature et le cachet du Directeur de L'Hôpital Général
    </p>
    <div id="mention">
        <strong>📝 NOTE :</strong> Les factures d'hospitalisation sont individuelles.
    </div>
    <p>
        <strong>6.2 - Délai de contestation d'une facture :</strong><br>
        Hormis le cas d'urgence, la société a <strong>15 jours</strong> pour contester les éléments de facturation. Passé ce délai, la facture est considérée comme acceptée. Sur demande du Médecin-conseil, le Médecin traitant pourra adresser un rapport médical sous pli confidentiel.
    </p>

    <h3><u>ARTICLE 7 :</u> RÈGLEMENT DES FACTURES</h3>
    <p>
        <strong>7.1 - Transmission du dossier de règlement :</strong><br>
        L'hôpital effectuera mensuellement le décompte des prestations exécutées, et transmettra les factures à la société, accompagnées des pièces suivantes :
    </p>
    <p style="margin-left: 1.5rem;">
        • Les originaux des fiches de déclaration de maladie<br>
        • Un relevé récapitulatif des factures<br>
        • Les notes d'honoraires signées par les assurés ou leurs accompagnants<br>
        • Le nom de la société
    </p>
    <p>
        <strong>7.2 - Délai de règlement :</strong><br>
        La SOGEMAD s'engage à régler les factures dans un délai de <strong><?php echo $affichageMomentDeReglt; ?> jours</strong> maximum à compter de la date de réception. Passé ce délai, l'Hôpital Général pourra suspendre ses prestations au profit des adhérents moyennant préavis de <strong>30 jours</strong>.
    </p>
    <p>
        Après réception du règlement, l'Hôpital Général dispose de <strong>15 jours</strong> pour présenter ses réclamations. Après ce délai, aucune réclamation n'est recevable concernant ce dit règlement.
    </p>
    <p>
        À la fin de chaque exercice au plus tard le <strong>30 Avril</strong> de l'année en cours, l'Hôpital Général a l'obligation de produire à SOGEMAD l'attestation de non redevance au titre de l'année écoulée.
    </p>

    <h3><u>ARTICLE 8 :</u> FRAUDES</h3>
    <p>
        L'Hôpital Général s'engage à porter sans délai à la connaissance de la SOGEMAD, tout fait ou toute pratique qui lui paraîtrait anormal.
    </p>
    <p>
        En cas de fraudes commises par un adhérent, la société SOGEMAD se chargera de payer les sommes dues à l'Hôpital Général et engagera les poursuites judiciaires à l'encontre de l'individu mis en cause.
    </p>
    <p>
        Toute fraude commise par un tiers entraîne systématiquement l'application du paiement direct et total des frais sans préjudice des poursuites judiciaires susvisées.
    </p>

    <h3><u>ARTICLE 9 :</u> RÉSILIATION - RÉVISION</h3>
    <p>
        La révision ou la résiliation du présent accord peut intervenir à l'initiative de l'une ou de l'autre des parties.
    </p>
    <p>
        La demande de résiliation est signifiée par lettre recommandée avec accusé de réception un mois avant la date d'effet. Les factures et les encours engagés avant la révision ou la résiliation devront être régularisés.
    </p>

    <h3><u>ARTICLE 10 :</u> LITIGES</h3>
    <p>
        Tous les litiges seront portés devant les tribunaux d'Abidjan seuls compétents. Les parties gardent la faculté de régler leur différend à l'amiable.
    </p>

    <h3><u>ARTICLE 11 :</u> DURÉE DE LA CONVENTION</h3>
    <p>
        La présente convention est souscrite pour une durée d'<strong>un an (12 mois)</strong> et prend effet à la date de sa signature. Elle se renouvelle par tacite reconduction à la même date (celle de sa signature) chaque année sauf dénonciation par l'une ou l'autre partie.
    </p>

    <!-- Pied de page avec date -->
    <div class="spacer-lg"></div>
    <div id="corps2">
        <p style="margin: 0;">Fait à Abidjan, le <?php echo dateheure(6); ?></p>
    </div>

    <!-- Signatures -->
    <div class="spacer-lg"></div>
    <table style="margin-top: 4rem;">
        <tr>
            <td>
                <h3 style="border: none; padding: 0; margin: 0;">POUR LE CENTRE</h3>
                <p style="margin-top: 3rem; font-size: 13px; color: #666;">Signature et cachet</p>
            </td>
            <td style="border-top: none;"></td>
            <td style="border-top: none;"></td>
            <td>
                <h3 style="border: none; padding: 0; margin: 0;">POUR SOGEMAD</h3>
                <p style="margin-top: 3rem; font-size: 13px; color: #666;">Signature et cachet</p>
            </td>
        </tr>
    </table>

</div>
