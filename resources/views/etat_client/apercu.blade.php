<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rapport + Facture</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f3f4f6;
    }

    /* Mise en page uniforme écran/print */
    .page-frame,
    .cover-page,
    .invoice,
    .invoice1,
    .invoice2,
    .invoice3,
    .invoice4,
    .invoice5,
    .invoice6,
    .invoice7 {
      width: 800px;               /* ~ A4 width @96dpi */
      margin: 40px auto;          /* espace autour pour l'écran */
      background: #fff;
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    /* Espacements pour éviter l'effet "collé" */
    .invoice-header,
    .invoice1-header,
    .invoice2-header,
    .invoice3-header,
    .invoice4-header,
    .invoice5-header,
    .invoice6-header,
    .invoice7-header {
      margin-bottom: 12px;
      border-bottom: 1px solid #e5e7eb;
      padding-bottom: 12px;
    }

    .section,
    .bloc,
    .block,
    .content-section {
      margin: 16px 0;             /* aère les sections */
    }

    table {
      width: 90%;
      margin: 10px auto 20px auto; /* ajoute de l'espace au-dessus et en dessous */
      border-collapse: collapse;
    }

    table th,
    table td {
      padding: 8px 10px;          /* évite le texte collé aux bordures */
    }

    /* Impression: garder un rendu identique à l'écran */
    @page {
      size: A4;                   /* format A4 */
      margin: 10mm;               /* marges imprimante */
    }


    /* === PAGE DE GARDE === */
    .cover-page {
      width: 800px;
      height: 1100px;
      background: #fff;
      margin: 40px auto;
      position: relative;
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .cover-header {
      background: #0a2342;
      height: 250px;
      padding: 20px;
      color: #fff;
      position: relative;
    }

    .cover-header .logo {
      width: 60px;
      margin-bottom: 10px;
    }

    .cover-header .slogan {
      font-size: 0.9rem;
      opacity: 0.8;
    }

    .cover-photo {
      position: absolute;
      top: 150px;
      left: 50%;
      transform: translateX(-50%);
      width: 350px;
      height: 350px;
      border-radius: 50%;
      border: 10px solid #fff;
      overflow: hidden;
      z-index: 2;
    }

    .cover-photo img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .shape {
      position: absolute;
      border-radius: 20px;
      transform: rotate(30deg);
    }

    .shape.blue {
      width: 70px;
      height: 20px;
      background: #152343;
      bottom: 420px;
      left: 200px;
    }

    .shape.orange {
      width: 90px;
      height: 30px;
      background: #500f1a;
      top: 430px;
      right: 220px;
    }

    .shape.circle-blue {
      width: 25px;
      height: 25px;
      background: #152343;
      border-radius: 50%;
      bottom: 380px;
      right: 240px;
    }

    .shape.circle-orange {
      width: 25px;
      height: 25px;
      background: #500f1a;
      border-radius: 50%;
      top: 470px;
      left: 230px;
    }

    .cover-content {
      position: absolute;
      bottom: 100px;
      width: 100%;
      text-align: center;
      padding: 0 40px;
    }

    .cover-content h1 {
      font-size: 2.5rem;
      color: #0a2342;
      margin: 0;
    }

    .cover-content h2 {
      font-size: 5rem;
      color: #0a2342;
      margin: 10px 0;
      font-weight: 800;
    }

    .cover-content p {
      font-size: 1rem;
      color: #444;
      margin: 5px 0;
      line-height: 1.5;
    }

    .dots {
      margin-top: 15px;
      letter-spacing: 8px;
      font-size: 1.5rem;
      color: #0a2342;
    }

    /* === FACTURE === */
    .invoice {
      width: 800px;
      background: #fff;
      margin: 40px auto;
      display: flex;
  flex-direction: column;   /* organisation en colonne */
  min-height: 1100px;
    }

    .invoice-header {
      display: flex;
      background: transparent;
      color: black;
      padding: 20px;
      align-items: center;
      justify-content: space-between;
    }

    .invoice-header .logo {
      width: 120px;
    }

    .invoice-header .info {
      display: flex;
      gap: 40px;
      font-size: 0.9rem;
    }

    .invoice-header .info div {
      line-height: 1.4;
    }


    .invoice1 {
      width: 800px;
      background: #fff;
      margin: 40px auto;
      display: flex;
  flex-direction: column;   /* organisation en colonne */
  min-height: 1100px;
    }

    .invoice1-header {
      display: flex;
      background: transparent;
      color: black;
      padding: 20px;
      align-items: center;
      justify-content: space-between;
    }

    .invoice1-header .logo {
      width: 120px;
    }

    .invoice1-header .info {
      display: flex;
      gap: 40px;
      font-size: 0.9rem;
    }

    .invoice1-header .info div {
      line-height: 1.4;
    }


        .invoice2 {
      width: 800px;
      background: #fff;
      margin: 40px auto;
      display: flex;
  flex-direction: column;   /* organisation en colonne */
  min-height: 1100px;
    }

    .invoice2-header {
      display: flex;
      background: transparent;
      color: black;
      padding: 20px;
      align-items: center;
      justify-content: space-between;
    }

    .invoice2-header .logo {
      width: 120px;
    }

    .invoice2-header .info {
      display: flex;
      gap: 40px;
      font-size: 0.9rem;
    }

    .invoice2-header .info div {
      line-height: 1.4;
    }

        .invoice3 {
      width: 800px;
      background: #fff;
      margin: 40px auto;
      display: flex;
  flex-direction: column;   /* organisation en colonne */
  min-height: 1100px;
    }

    .invoice3-header {
      display: flex;
      background: transparent;
      color: black;
      padding: 20px;
      align-items: center;
      justify-content: space-between;
    }

    .invoice3-header .logo {
      width: 120px;
    }

    .invoice3-header .info {
      display: flex;
      gap: 40px;
      font-size: 0.9rem;
    }

    .invoice3-header .info div {
      line-height: 1.4;
    }

    .invoice4 {
      width: 800px;
      background: #fff;
      margin: 40px auto;
      display: flex;
  flex-direction: column;   /* organisation en colonne */
  min-height: 1100px;
    }

    .invoice4-header {
      display: flex;
      background: transparent;
      color: black;
      padding: 20px;
      align-items: center;
      justify-content: space-between;
    }

    .invoice4-header .logo {
      width: 120px;
    }

    .invoice4-header .info {
      display: flex;
      gap: 40px;
      font-size: 0.9rem;
    }

    .invoice4-header .info div {
      line-height: 1.4;
    }


        .invoice5 {
      width: 800px;
      background: #fff;
      margin: 40px auto;
      display: flex;
  flex-direction: column;   /* organisation en colonne */
  min-height: 1100px;
    }

    .invoice5-header {
      display: flex;
      background: transparent;
      color: black;
      padding: 20px;
      align-items: center;
      justify-content: space-between;
    }

    .invoice5-header .logo {
      width: 120px;
    }

    .invoice5-header .info {
      display: flex;
      gap: 40px;
      font-size: 0.9rem;
    }

    .invoice5-header .info div {
      line-height: 1.4;
    }


    .invoice6 {
      width: 800px;
      background: #fff;
      margin: 40px auto;
      display: flex;
  flex-direction: column;   /* organisation en colonne */
  min-height: 1100px;
    }

    .invoice6-header {
      display: flex;
      background: transparent;
      color: black;
      padding: 20px;
      align-items: center;
      justify-content: space-between;
    }

    .invoice6-header .logo {
      width: 120px;
    }

    .invoice6-header .info {
      display: flex;
      gap: 40px;
      font-size: 0.9rem;
    }

    .invoice6-header .info div {
      line-height: 1.4;
    }


    .invoice7 {
      width: 800px;
      background: #fff;
      margin: 40px auto;
      display: flex;
  flex-direction: column;   /* organisation en colonne */
  min-height: 1100px;
    }

    .invoice7-header {
      display: flex;
      background: transparent;
      color: black;
      padding: 20px;
      align-items: center;
      justify-content: space-between;
    }

    .invoice7-header .logo {
      width: 120px;
    }

    .invoice7-header .info {
      display: flex;
      gap: 40px;
      font-size: 0.9rem;
    }

    .invoice7-header .info div {
      line-height: 1.4;
    }


    table {
      width: 90%;
      border-collapse: collapse;
      margin-left: 5.7%;

    }

    thead {
      background: #fbbf24;
      color: #fff;
    }

    thead th {
      padding: 10px;
      text-align: left;
      font-size: 0.9rem;
    }

    tbody td {
      padding: 12px;
      border: 1px solid #e5e7eb;
      font-size: 0.9rem;
    }

    .payment, .totals {
      display: flex;
      justify-content: space-between;
      padding: 20px;
      font-size: 0.9rem;
    }

    .payment {
      background: #e0f2fe;
      border-top: 2px solid #1d4ed8;
      border-bottom: 2px solid #1d4ed8;
    }

    .payments {
      background: #e0f2fe;
      border-top: 2px solid #1d4ed8;
      border-bottom: 2px solid #1d4ed8;
      text-align:center;
      width: 80%;
      margin-left: 75px;
        padding: 10px;
        border-radius: 15px;
        border-left: 2px solid #1d4ed8;
      border-right: 2px solid #1d4ed8;
    }

    .totals strong {
      font-size: 1.2rem;
      color: #1d4ed8;
    }

    .terms {
      padding: 20px;
      background: #f9fafb;
      font-size: 0.85rem;
      border-top: 1px solid #e5e7eb;
    }

    .terms h4 {
      margin-bottom: 8px;
      color: #1d4ed8;
    }

    .footer {
      background: #0a2342;
      padding: 15px;
      display: flex;
      justify-content: center;
      gap: 30px;
      color: #fff;
      font-size: 0.9rem;
    margin-top: auto;
    }



  </style>
</head>
<body>
  <style>
    /* Masquer le bouton lors de l'impression/PDF */
    @media print {
      #downloadPdfBtn { display: none !important; }
    }
  </style>
  <style>
    /* Correctifs d'impression pour éviter pages blanches et décalages */
@media print {
  @page {
        size: A4;
        margin: 20mm;  /* Marges A4 standard : 2cm sur tous les côtés */
  }

      html, body {
    background: #fff !important;
        height: auto !important;
        -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
        margin: 0 !important;
        padding: 0 !important;
  }

      /* Styles uniformes pour toutes les pages - respectant les marges A4 */
  .cover-page,
      .invoice,
      .invoice1,
      .invoice2,
      .invoice3,
      .invoice4,
      .invoice5,
      .invoice6,
      .invoice7 {
        width: 100% !important;            /* Utilise toute la largeur disponible dans les marges */
        max-width: 100% !important;        /* Respecte les marges A4 */
        margin: 0 !important;              /* Pas de marges supplémentaires */
        padding: 0 !important;             /* Pas de padding qui pourrait déborder */
        box-shadow: none !important;       /* pas d'ombres à l'impression */
        min-height: 100vh !important;      /* Hauteur complète de la page */
        max-height: 100vh !important;      /* Hauteur maximale pour éviter le débordement */
        page-break-after: always !important; /* chaque bloc sur une nouvelle page */
        background: #fff !important;
        box-sizing: border-box !important; /* Inclut padding et border dans la largeur */
        display: flex !important;          /* Flexbox pour positionner le footer en bas */
        flex-direction: column !important; /* Direction verticale */
        overflow: hidden !important;       /* Empêche le débordement */
      }

      /* Header des factures - style uniforme avec marges A4 */
      .invoice-header,
      .invoice1-header,
      .invoice2-header,
      .invoice3-header,
      .invoice4-header,
      .invoice5-header,
      .invoice6-header,
      .invoice7-header {
        margin: 0 !important;
        padding: 15mm 20mm 10mm 20mm !important; /* Respecte les marges A4 : 20mm sur les côtés */
        border-bottom: 1px solid #e5e7eb !important;
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        box-sizing: border-box !important;
      }

      .invoice-header .logo,
      .invoice1-header .logo,
      .invoice2-header .logo,
      .invoice3-header .logo,
      .invoice4-header .logo,
      .invoice5-header .logo,
      .invoice6-header .logo,
      .invoice7-header .logo {
        max-height: 50px !important;
        width: auto !important;
      }

      .invoice-header .info,
      .invoice1-header .info,
      .invoice2-header .info,
      .invoice3-header .info,
      .invoice4-header .info,
      .invoice5-header .info,
      .invoice6-header .info,
      .invoice7-header .info {
        text-align: right !important;
        font-size: 14px !important;
        line-height: 1.4 !important;
      }

      /* Section payments - style uniforme avec marges A4 - cadre plus petit et centré */
      .payments {
        background: #f8f9fa !important;
        padding: 8mm 15mm !important; /* Padding réduit pour un cadre plus petit */
        margin: 10mm auto !important; /* Centré avec marges automatiques */
        max-width: 80% !important;    /* Largeur maximale réduite */
        text-align: center !important;
        font-weight: bold !important;
        font-size: 14px !important;   /* Taille de police réduite */
        border-radius: 5px !important;
        box-sizing: border-box !important;
        border: 2px solid #1d4ed8 !important; /* Bordure bleue comme dans l'image */
      }

      /* Tableaux - style uniforme avec marges A4 - taille réduite */
      table {
        width: 100% !important;
        margin: 5mm 0 !important; /* Marges réduites */
        padding: 0 20mm !important; /* Respecte les marges A4 : 20mm sur les côtés */
        border-collapse: collapse !important;
        font-size: 11px !important; /* Taille de police réduite */
        box-sizing: border-box !important;
      }

      /* Centrage spécifique pour les tableaux de invoice1 */
      .invoice1 table {
        padding: 0 !important;              /* Neutralise le padding horizontal global */
        width: 90% !important;              /* Largeur réduite pour un vrai centrage */
        margin: 5mm auto !important;        /* Centre horizontalement */
        max-width: 90% !important;
        table-layout: auto !important;
      }

      .invoice1 .table-responsive {
        padding: 0 !important;              /* Neutralise le padding horizontal global */
        margin: 0 auto !important;          /* Centre le conteneur */
        max-width: 96% !important;          /* Aligne avec la table centrée (plus large) */
      }

      /* Réduction forte des tableaux pour tenir sur une page (invoice & invoice1) */
      .invoice table,
      .invoice1 table {
        width: 96% !important;              /* Plus large pour occuper la page */
        margin: 3mm auto !important;        /* Marges verticales réduites */
        font-size: 9px !important;          /* Texte légèrement plus petit */
        table-layout: auto !important;      /* défaut pour invoice */
      }

      .invoice table th,
      .invoice table td,
      .invoice1 table th,
      .invoice1 table td {
        padding: 4px 6px !important;        /* Cellules plus compactes */
        line-height: 1.15 !important;       /* Hauteur de ligne réduite */
        word-break: break-word !important;  /* Évite les débordements */
      }

      .invoice table thead th,
      .invoice1 table thead th {
        font-size: 10px !important;         /* Légèrement plus grand pour l'entête */
        padding: 5px 6px !important;
      }

      /* Gestion des textes longs pour invoice1 (Prestataire) */
      .invoice1 table {
        table-layout: fixed !important;     /* Fixe la largeur des colonnes pour forcer le retour à la ligne */
      }
      /* Largeurs des colonnes: N°, Prestataire, Montant */
      .invoice1 table th:nth-child(1),
      .invoice1 table td:nth-child(1) { width: 10% !important; }
      .invoice1 table th:nth-child(2),
      .invoice1 table td:nth-child(2) { width: 70% !important; }
      .invoice1 table th:nth-child(3),
      .invoice1 table td:nth-child(3) { width: 20% !important; }

      /* Permettre les retours à la ligne et éviter tout débordement horizontal */
      .invoice1 table td,
      .invoice1 table th {
        white-space: normal !important;
        overflow-wrap: anywhere !important; /* Coupe au besoin */
        word-break: break-word !important;
      }

      /* Spécifique à la colonne Prestataire: police un peu plus petite si très longue */
      .invoice1 table td:nth-child(2) {
        line-height: 1.1 !important;
        font-size: 8.8px !important;
      }

      /* Styles spécifiques pour invoice2 - identique à invoice1 */
      .invoice2 {
        display: flex !important;
        flex-direction: column !important;
        overflow: visible !important;
        min-height: 100vh !important;      /* occupe toute la page */
        height: auto !important;
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    box-shadow: none !important;
        background: #fff !important;
        box-sizing: border-box !important;
        page-break-after: always !important;
      }

      /* Header des factures invoice2 - identique à invoice1 */
      .invoice2-header {
        margin: 0 !important;
        padding: 15mm 20mm 10mm 20mm !important; /* Respecte les marges A4 : 20mm sur les côtés */
        border-bottom: 1px solid #e5e7eb !important;
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        box-sizing: border-box !important;
      }

      .invoice2-header .logo {
        max-height: 50px !important;
        width: auto !important;
      }

      .invoice2-header .info {
        text-align: right !important;
        font-size: 14px !important;
        line-height: 1.4 !important;
      }

      /* Section payments invoice2 - très compacte */
      .invoice2 .payments {
        background: #f8f9fa !important;
        padding: 4mm 8mm !important;  /* Padding très réduit */
        margin: 5mm auto !important;  /* Marges minimales */
        max-width: 70% !important;    /* Largeur très réduite */
        text-align: center !important;
        font-weight: bold !important;
        font-size: 12px !important;   /* Police plus petite */
        border-radius: 5px !important;
        box-sizing: border-box !important;
        border: 2px solid #1d4ed8 !important; /* Bordure bleue comme dans l'image */
      }

      /* Centrage spécifique pour les tableaux de invoice2 - très compact */
      .invoice2 table {
        padding: 0 !important;              /* Neutralise le padding horizontal global */
        width: 85% !important;              /* Largeur encore plus réduite */
        margin: 1mm auto !important;        /* Marges minimales */
        max-width: 85% !important;
        table-layout: fixed !important;     /* Fixe la largeur des colonnes */
        font-size: 7.5px !important;        /* Texte très petit */
      }

      .invoice2 .table-responsive {
        padding: 0 !important;              /* Neutralise le padding horizontal global */
        margin: 0 auto !important;          /* Centre le conteneur */
        max-width: 85% !important;          /* Aligne avec la table centrée */
      }

      /* Largeurs des colonnes pour invoice2: Type de garantie, Montant */
      .invoice2 table th:nth-child(1),
      .invoice2 table td:nth-child(1) { width: 80% !important; }
      .invoice2 table th:nth-child(2),
      .invoice2 table td:nth-child(2) { width: 20% !important; }

      /* Permettre les retours à la ligne pour invoice2 - très compact */
      .invoice2 table td,
      .invoice2 table th {
        white-space: normal !important;
        overflow-wrap: anywhere !important;
        word-break: break-word !important;
        padding: 2px 3px !important;        /* Padding minimal */
        line-height: 1.05 !important;       /* Line-height très réduit */
      }

      .invoice2 table thead th {
        font-size: 8px !important;          /* Police d'en-tête très petite */
        padding: 3px 3px !important;        /* Padding d'en-tête minimal */
      }

      /* Footer pour invoice2 */
      .invoice2 > .footer {
        margin-top: auto !important;
        flex-shrink: 0 !important;
      }

      /* Pagination invoice2 - identique à invoice1 */
      .invoice2 + .invoice2 {
        page-break-before: always !important;
        break-before: page !important;
      }

      /* Pages vides masquées pour invoice2 */
      .invoice2:empty {
        display: none !important;
      }

      /* Contrôler les sauts de page pour invoice2 - seulement si nécessaire */
      .invoice2:has(table:empty) {
        page-break-after: avoid !important;
        break-after: avoid !important;
      }

      /* Saut de page seulement si c'est la dernière page avec du contenu */
      .invoice2:has(table:not(:empty)):last-of-type {
        page-break-after: always !important;
        break-after: page !important;
      }

      /* Pas de saut de page automatique pour les pages intermédiaires */
      .invoice2:has(table:not(:empty)):not(:last-of-type) {
        page-break-after: auto !important;
        break-after: auto !important;
      }

      /* Répéter les en-têtes de table pour invoice2 */
      .invoice2 table thead { display: table-header-group !important; }
      .invoice2 table tfoot { display: table-footer-group !important; }
      .invoice2 table { page-break-inside: auto !important; break-inside: auto !important; }
      .invoice2 table tr,
      .invoice2 table td,
      .invoice2 table th { page-break-inside: avoid !important; break-inside: avoid !important; }

      /* Règles simples pour invoice2 - identique à invoice1 */
      .invoice2 {
        clear: both !important;
        float: none !important;
      }

      /* Autoriser la pagination naturelle pour invoice1 (ne pas couper au bout de 100vh) */
      .invoice1 {
        display: flex !important;
        flex-direction: column !important;
        overflow: visible !important;
        min-height: 100vh !important;      /* occupe toute la page */
        height: auto !important;
      }

      .invoice1 .invoice-body {
        overflow: visible !important;
        max-height: none !important;
        height: auto !important;
        flex: 1 !important;                 /* prend l'espace restant */
      }

      /* Footer toujours collé au pied de la page */
      .invoice1 > .footer,
      .invoice > .footer {
        margin-top: auto !important;
        flex-shrink: 0 !important;
      }

      /* S'assurer que les pages de continuation sont bien séparées */
      .invoice1 + .invoice1 {
        page-break-before: always !important;
        break-before: page !important;
      }

      /* Chaque page invoice1 doit être une page complète - sauf si vide */
      .invoice1:not(:empty) {
        page-break-after: always !important;
        break-after: page !important;
      }

      /* Éviter les pages blanches avec des conteneurs vides */
      .invoice1:empty {
        display: none !important;
      }

      /* Éviter que le contenu se mélange entre les pages */
      .invoice1 .page-break + .invoice1 {
        clear: both !important;
        position: relative !important;
        z-index: 1 !important;
      }

      /* Éviter les pages blanches avec des entêtes vides */
      .invoice1-header:empty,
      .invoice1:has(.invoice1-header:empty) {
        display: none !important;
      }

      /* Contrôler les sauts de page pour éviter les pages blanches */
      .invoice1:has(table:empty),
      .invoice1:has(.table-responsive:empty) {
        page-break-after: avoid !important;
        break-after: avoid !important;
      }

      /* S'assurer que les pages avec contenu ont bien leurs sauts */
      .invoice1:has(table:not(:empty)) {
        page-break-after: always !important;
        break-after: page !important;
      }

      /* Règles générales pour éviter les pages blanches sur tous les invoices */
      .invoice:empty,
      .invoice1:empty,
      .invoice2:empty,
      .invoice3:empty,
      .invoice4:empty,
      .invoice5:empty,
      .invoice6:empty,
      .invoice7:empty {
        display: none !important;
      }

      /* Éviter les sauts de page sur les conteneurs vides */
      .invoice:not(:has(*:not(.footer))),
      .invoice1:not(:has(*:not(.footer))),
      .invoice2:not(:has(*:not(.footer))),
      .invoice3:not(:has(*:not(.footer))),
      .invoice4:not(:has(*:not(.footer))),
      .invoice5:not(:has(*:not(.footer))),
      .invoice6:not(:has(*:not(.footer))),
      .invoice7:not(:has(*:not(.footer))) {
        page-break-after: avoid !important;
        break-after: avoid !important;
      }

      /* Répéter les en-têtes de table et autoriser les coupures entre lignes */
      .invoice1 table thead { display: table-header-group !important; }
      .invoice1 table tfoot { display: table-footer-group !important; }
      .invoice1 table { page-break-inside: auto !important; break-inside: auto !important; }
      .invoice1 table tr,
      .invoice1 table td,
      .invoice1 table th { page-break-inside: avoid !important; break-inside: avoid !important; }

      table th,
      table td {
        padding: 6px 8px !important; /* Padding réduit */
        vertical-align: middle !important;
        border: 1px solid #dee2e6 !important;
        line-height: 1.2 !important; /* Hauteur de ligne réduite */
      }

      table th {
        background: #343a40 !important;
        color: #fff !important;
        text-align: center !important;
        font-weight: bold !important;
      }

      table tbody tr:nth-child(even) {
        background: #f8f9fa !important;
      }

      /* Sections et blocs - espacement uniforme avec marges A4 */
      .section,
      .bloc,
      .block,
      .content-section {
        margin: 0 !important;
        padding: 0 20mm !important; /* Respecte les marges A4 : 20mm sur les côtés */
        box-sizing: border-box !important;
      }

      /* Footer - style uniforme avec marges A4 - positionné en bas */
      .footer {
        background: transparent !important;
        padding: 10mm 20mm !important; /* Respecte les marges A4 : 20mm sur les côtés */
        margin: 0 !important;
        margin-top: auto !important;   /* Pousse le footer vers le bas avec flexbox */

        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        font-size: 12px !important;
        color: #6c757d !important;
        position: static !important;
        box-sizing: border-box !important;
        flex-shrink: 0 !important;     /* Empêche le footer de se rétrécir */
        width: 100% !important;        /* Largeur complète */
      }

      .footer span {
        margin: 0 10px !important;
      }

      /* Éviter les coupures disgracieuses */
      table { page-break-inside: auto !important; }
      tr, td, th { page-break-inside: avoid !important; }
      .no-break { page-break-inside: avoid !important; }

      /* Tables: répéter les en-têtes */
      thead { display: table-header-group !important; }
      tfoot { display: table-footer-group !important; }

      /* Responsive tables */
      .table-responsive {
        overflow: visible !important;
        max-width: 100% !important;
      }

      /* Canvas */
      canvas {
        max-width: 100% !important;
        height: auto !important;
      }

      /* Sauts de page explicites */
      .page-break {
        page-break-before: always !important;
        break-before: page !important;
      }

      /* Conteneurs de contenu - respect des marges A4 et positionnement flexbox */
      .invoice-body,
      .invoice1-body,
      .invoice2-body,
      .invoice3-body,
      .invoice4-body,
      .invoice5-body,
      .invoice6-body,
      .invoice7-body {
        padding: 0 20mm !important; /* Respecte les marges A4 : 20mm sur les côtés */
        margin: 0 !important;
        box-sizing: border-box !important;
        flex: 1 !important;          /* Prend tout l'espace disponible */
        display: flex !important;    /* Flexbox pour le contenu */
        flex-direction: column !important; /* Direction verticale */
        min-height: 0 !important;    /* Permet au contenu de se rétrécir si nécessaire */
        overflow-y: auto !important; /* Scroll si le contenu dépasse */
        max-height: calc(100vh - 120px) !important; /* Hauteur maximale pour laisser place au footer */
      }

      /* Canvas et graphiques - respect des marges A4 - taille réduite */
      .chart-container,
      canvas {
        margin: 5mm 20mm !important; /* Marges réduites pour économiser l'espace */
        padding: 0 !important;
        box-sizing: border-box !important;
        max-width: calc(100% - 40mm) !important; /* Largeur totale moins les marges */
        max-height: 200px !important; /* Hauteur maximale réduite pour le graphique */
      }

      /* Tableaux responsives - respect des marges A4 */
      .table-responsive {
        margin: 0 !important;
        padding: 0 20mm !important; /* Respecte les marges A4 : 20mm sur les côtés */
        box-sizing: border-box !important;
        overflow: visible !important;
        max-width: 100% !important;
      }

      /* Titres et textes - respect des marges A4 */
      h1, h2, h3, h4, h5, h6 {
        margin-left: 20mm !important; /* Alignement avec les marges A4 */
        margin-right: 20mm !important;
        box-sizing: border-box !important;
      }

      /* Paragraphes et textes généraux */
      p, div, span {
        box-sizing: border-box !important;
      }

      /* Contenu principal qui pousse le footer vers le bas */
      .invoice .payments,
      .invoice .table-responsive,
      .invoice .chart-container,
      .invoice .section,
      .invoice .bloc,
      .invoice .block,
      .invoice .content-section {
        flex-shrink: 0 !important; /* Empêche le contenu de se rétrécir */
      }

      /* Styles spécifiques pour invoice1 - même comportement que invoice */
      .invoice1 .payments,
      .invoice1 .table-responsive,
      .invoice1 .chart-container,
      .invoice1 .section,
      .invoice1 .bloc,
      .invoice1 .block,
      .invoice1 .content-section {
        flex-shrink: 0 !important; /* Empêche le contenu de se rétrécir */
      }

      /* Zone de contenu flexible qui peut s'étendre */
      .invoice .main-content {
        flex: 1 !important;
        display: flex !important;
        flex-direction: column !important;
        min-height: 0 !important;
      }

      /* Zone de contenu flexible pour invoice1 */
      .invoice1 .main-content {
        flex: 1 !important;
        display: flex !important;
        flex-direction: column !important;
        min-height: 0 !important;
      }

      /* S'assurer que le footer reste en bas même avec peu de contenu */
      .invoice:not(:has(.footer)) .invoice-body::after {
        content: "" !important;
        flex: 1 !important;
      }

      /* S'assurer que le footer de invoice1 reste en bas même avec peu de contenu */
      .invoice1:not(:has(.footer))::after {
        content: "" !important;
        flex: 1 !important;
      }

      /* Styles spécifiques pour le contenu de invoice1 */
      .invoice1 > *:not(.footer) {
        flex-shrink: 0 !important;
      }

      /* S'assurer que le contenu principal de invoice1 pousse le footer vers le bas */
      .invoice1 .payments,
      .invoice1 table,
      .invoice1 .table-responsive,
      .invoice1 .chart-container {
        flex-shrink: 0 !important;
      }
    }
  </style>

  <button id="downloadPdfBtn" type="button" class="btn btn-primary" onclick="downloadApercuPdf()" style="position: fixed; top: 16px; right: 16px; z-index: 9999; box-shadow: 0 2px 6px rgba(0,0,0,.2);">
    Télécharger en PDF
  </button>

  <!-- === PAGE DE GARDE === -->
  <div class="cover-page">
    <div class="cover-header">

    </div>
    <div class="cover-photo">
      <img src="{{ asset('thm/img/personne-travaillant-html-sur-ordinateur.jpg') }}" alt="Photo principale">
    </div>
    <div class="shape blue"></div>
    <div class="shape orange"></div>
    <div class="shape circle-blue"></div>
    <div class="shape circle-orange"></div>
    <div class="cover-content">
        <h1>ETATS STATISTIQUES</h1>
        <h3>{{ $client->nomcli }}</h3>
        <p>Période : {{ \Carbon\Carbon::parse($date_debut)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($date_fin)->format('d/m/Y') }}</p>
      <img src="{{ asset('thm/img/images__1_-removebg-preview.png') }}" alt="Photo principale">
    </div>
  </div>

  <!-- === FACTURE === -->
  <div class="invoice">
    <div class="invoice-header">
      <img src="{{ asset('thm/img/images__1_-removebg-preview.png') }}" alt="Logo" class="logo">
      <div class="info">
        <div>
          <strong>{{ $client->nomcli }}</strong><br>
        </div>
      </div>
    </div>
<div class="payments">
      <div>
        <strong>NOMBRE DE BENEFICIARES ET DE CONSOMMATIONS PAR FILIATION</strong><br>
      </div>
</div><br>

      @php($rowsPharma = $donnees['consommations_pharmacie'] ?? [])
        @php($totConsommations = 0)
        @php($totBeneficiaires = 0)
        @php($totMontantTotal = 0)

        @php($groupedByProduct = [])
        @foreach($rowsPharma as $row)
            @php($prod = $row->libprod ?? 'Produit non défini')
            @php($groupedByProduct[$prod] = $groupedByProduct[$prod] ?? [])
            @php($groupedByProduct[$prod][] = $row)
            @if(($row->libfiliation ?? '') !== 'TOTAL')
                @php($totConsommations += (int)($row->nombre_consommations ?? 0))
                @php($totBeneficiaires += (int)($row->nombre_beneficiaires ?? 0))
                @php($totMontantTotal += (float)($row->montant_total ?? 0))
            @endif
        @endforeach

        @php($itemsPerPageConsos = 3) {{-- Nombre de produits par page pour consommations --}}
        @php($totalProductsConsos = count($groupedByProduct))
        @php($totalPagesConsos = ceil($totalProductsConsos / $itemsPerPageConsos))
        @php($productIndexConsos = 0)

        @for($pageConsos = 1; $pageConsos <= $totalPagesConsos; $pageConsos++)
            @if($pageConsos > 1)
            <div class="page-break"></div>
                <!-- Nouvelle page facture pour consommations -->
                <div class="invoice" style="display:flex; flex-direction:column; min-height:100%;">
                    <div class="invoice-header">
                        <img src="{{ asset('thm/img/images__1_-removebg-preview.png') }}" alt="Logo" class="logo">
                        <div class="info">
                            <div>
                                <strong>Billing to:</strong><br>
                            </div>
                        </div>
                    </div>
                    <div class="invoice-body">
                    <div class="payments">
                        <div>
                            <strong>NOMBRE DE BENEFICIARES ET DE CONSOMMATIONS PAR FILIATION (Suite)</strong><br>
                        </div>
                    </div>
            @endif

            @foreach($groupedByProduct as $prodLib => $rows)
                @if($productIndexConsos >= ($pageConsos - 1) * $itemsPerPageConsos && $productIndexConsos < $pageConsos * $itemsPerPageConsos)
                    @php($subTotConsos = 0)
                    @php($subTotBenefs = 0)
                    @php($subTotMontant = 0)
                    @php($bodyRows = [])
                    @foreach($rows as $item)
                        @if(($item->libfiliation ?? '') !== 'TOTAL')
                            @php($subTotConsos += (int)($item->nombre_consommations ?? 0))
                            @php($subTotBenefs += (int)($item->nombre_beneficiaires ?? 0))
                            @php($subTotMontant += (float)($item->montant_total ?? 0))
                            @php($bodyRows[] = $item)
                        @endif
                    @endforeach

                    @php($rowChunks = collect($bodyRows)->chunk(25))
                    @foreach($rowChunks as $chunkIndexLocal => $chunkRows)
                        @if($chunkIndexLocal > 0)
                            <div class="footer" style="margin-top:auto;">
                                <span>🌐 sogemadsante.com</span>
                                <span>sogemadsante@hotmail.com</span>
                                <span>+225 27 20 09 79</span>
                            </div>
                            </div> {{-- ferme .invoice-body si existant --}}
                            </div> {{-- ferme .invoice --}}
                            <div class="page-break"></div>
                            <div class="invoice" style="display:flex; flex-direction:column; min-height:100%;">
                                <div class="invoice-header">
                                    <img src="{{ asset('thm/img/images__1_-removebg-preview.png') }}" alt="Logo" class="logo">
                                    <div class="info">
                                        <div>
                                            <strong>Billing to:</strong><br>
                                        </div>
                                    </div>
                                </div>
                                <div class="invoice-body">
                                <div class="payments">
                                    <div>
                                        <strong>NOMBRE DE BENEFICIARES ET DE CONSOMMATIONS PAR FILIATION (Suite)</strong><br>
                                    </div>
                                </div>
                        @endif

                        <div class="mb-3">
                            <h5 class="mb-2" style="margin-left:40px;">{{ $prodLib }} @if($chunkIndexLocal>0) (Suite) @endif</h5>
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-break">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Filiation</th>
                                            <th>Nombre de consommations</th>
                                            <th>Nombre de bénéficiaires</th>
                                            <th>Montant total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($chunkRows as $item)
                                            <tr>
                                                <td>{{ $item->libfiliation }}</td>
                                                <td class="text-center fw-bold">{{ $item->nombre_consommations }}</td>
                                                <td class="text-center fw-bold">{{ $item->nombre_beneficiaires }}</td>
                                                <td class="text-center fw-bold">{{ number_format($item->montant_total ?? 0, 0, ',', ' ') }} FCFA</td>
                                            </tr>
                                        @endforeach
                                        @if($loop->last)
                                            <tr>
                                                <td class="text-end fw-bold">TOTAL {{ $prodLib }}</td>
                                                <td class="text-center fw-bold"><strong>{{ $subTotConsos }}</strong></td>
                                                <td class="text-center fw-bold"><strong>{{ $subTotBenefs }}</strong></td>
                                                <td class="text-center fw-bold"><strong>{{ number_format($subTotMontant, 0, ',', ' ') }} FCFA</strong></td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach
                @endif
                @php($productIndexConsos++)
            @endforeach

            @if($pageConsos > 1)
                <div class="footer" style="margin-top:auto;">
                    <span>🌐 sogemadsante.com</span>
                    <span>sogemadsante@hotmail.com</span>
                    <span>+225 27 20 09 79</span>
                </div>
                </div> {{-- ferme .invoice-body --}}
                </div> {{-- ferme .invoice --}}
            @endif
        @endfor

        @if($totalProductsConsos == 0)
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-break">
                    <tbody>
                        <tr>
                            <td class="text-center text-muted">Aucune donnée disponible</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @endif


    <div class="chart-container mt-3" style="margin-left:40px;">
        <canvas id="chartConsommationsPharmacie" height="220"></canvas>
    </div>

    @if(!empty($rowsPharma))
        <div class="table-responsive">
                                <table class="table table-striped table-bordered table-break">
                <tbody>
                    <tr>
                        <td class="text-end fw-bold">TOTAL GÉNÉRAL</td>
                        <td class="text-center fw-bold"><strong>{{ $totConsommations }}</strong></td>
                        <td class="text-center fw-bold"><strong>{{ $totBeneficiaires }}</strong></td>
                        <td class="text-center fw-bold"><strong>{{ number_format($totMontantTotal, 0, ',', ' ') }} FCFA</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
    @endif







    <div class="footer" style="margin-top:auto;">
      <span>🌐 sogemadsante.com</span>
      <span>sogemadsante@hotmail.com</span>
      <span>+225 27 20 09 79</span>
    </div>
  </div>
  <div class="page-break"></div>
  <!-- === FACTURE === -->
  <div class="invoice1">
    <div class="invoice1-header">
      <img src="{{ asset('thm/img/images__1_-removebg-preview.png') }}" alt="Logo" class="logo">
      <div class="info">
        <div>
          <strong>{{ $client->nomcli }}</strong><br>
        </div>
      </div>
    </div>
<div class="payments">
      <div>
        <strong>ETATS CUMULE DES FACTURES RECEPTIONNEES PAR PRESTATAIRES</strong><br>
      </div>
      <!-- <div>
        <div>SUB TOTAL: $0.00</div>
        <div>TAX: 0.00%</div>
        <div><strong>TOTAL: $0.00</strong></div>
      </div> -->
    </div><br>
    @php($rowsPresta = $donnees['cumul_factures_par_prestataire'] ?? [])
    @php($totMont = collect($rowsPresta)->sum(function($r){ return (float)($r->montant_total ?? 0); }))
    @php($chunksPresta = collect($rowsPresta)->chunk(20))

    @if($chunksPresta->isEmpty())
        <table class="table table-striped table-bordered table-break">
            <tbody>
                <tr>
                    <td class="text-center text-muted">Aucune donnée par prestataire</td>
                </tr>
            </tbody>
        </table>
    @else
        @foreach($chunksPresta as $chunkIndex => $pageRows)
            @if($chunkIndex === 0)
                <table class="table table-striped table-bordered table-break">
                  <thead class="table-dark">
                    <tr>
                        <th>N°</th>
                        <th>Prestataire</th>
                        {{-- <th>Nombre de factures</th> --}}
                        <th>Montant total</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($pageRows as $row)
                        <tr>
                            <td class="text-center fw-bold">{{ $loop->iteration }}</td>
                            <td>{{ ($row->nompresta ?? '')  }}</td>
                            {{-- <td class="text-center fw-bold">{{ $row->nombre_factures }}</td> --}}
                            <td class="text-center fw-bold">{{ number_format($row->montant_total ?? 0, 0, ',', ' ') }} FCFA</td>
                        </tr>
                    @endforeach
                    @if($chunksPresta->count() === 1)
                        <tr>
                            <td colspan="2" class="text-end fw-bold"><strong>TOTAL DU MONTANT DES FACTURES</strong></td>
                            <td class="text-center fw-bold"><strong>{{ number_format($totMont, 0, ',', ' ') }} FCFA</strong></td>
                        </tr>
                    @endif
                  </tbody>
                </table>
              @if($chunksPresta->count() > 1)
                <div class="footer" style="margin-top:auto;">
                  <span>🌐 sogemadsante.com</span>
                  <span>sogemadsante@hotmail.com</span>
                  <span>+225 27 20 09 79</span>
                </div>
                </div> <!-- close first .invoice1 -->
                <div class="page-break"></div>
                @endif
             @else
            <div class="page-break"></div>
                <!-- Nouvelle page facture pour prestataires (Suite) -->
                <div class="invoice1">
                    <div class="invoice1-header">
                      <img src="{{ asset('thm/img/images__1_-removebg-preview.png') }}" alt="Logo" class="logo">
                      <div class="info">
                        <div>
                          <strong>{{ $client->nomcli }}</strong><br>
                        </div>
                      </div>
                    </div>
                        <div class="payments">
                      <div>
                        <strong>ETATS CUMULE DES FACTURES RECEPTIONNEES PAR PRESTATAIRES (Suite)</strong><br>
                      </div>
                    </div>
                    <table class="table table-striped table-bordered table-break">
                      <thead class="table-dark">
                        <tr>
                            <th>N°</th>
                            <th>Prestataire</th>
                            {{-- <th>Nombre de factures</th> --}}
                            <th>Montant total</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach($pageRows as $row)
                            <tr>
                                <td class="text-center fw-bold">{{ $loop->iteration + ($chunkIndex*20) }}</td>
                                <td>{{ ($row->nompresta ?? '')  }}</td>
                                {{-- <td class="text-center fw-bold">{{ $row->nombre_factures }}</td> --}}
                                <td class="text-center fw-bold">{{ number_format($row->montant_total ?? 0, 0, ',', ' ') }} FCFA</td>
                            </tr>
                        @endforeach
                        @if($chunkIndex === ($chunksPresta->count() - 1))
                            <tr>
                                <td colspan="2" class="text-end fw-bold"><strong>TOTAL DU MONTANT DES FACTURES</strong></td>
                                <td class="text-center fw-bold"><strong>{{ number_format($totMont, 0, ',', ' ') }} FCFA</strong></td>
                            </tr>
                        @endif
                      </tbody>
                    </table>

                    <div class="footer" style="margin-top:auto;">
                      <span>🌐 sogemadsante.com</span>
                      <span>sogemadsante@hotmail.com</span>
                      <span>+225 27 20 09 79</span>
                    </div>
            </div> <!-- ferme .invoice1 -->
            @endif
        @endforeach
    @endif






    <div class="footer" style="margin-top:auto;">
      <span>🌐 sogemadsante.com</span>
      <span>sogemadsante@hotmail.com</span>
      <span>+225 27 20 09 79</span>
    </div>
  </div>
  <div class="page-break"></div>
  <!-- === FACTURE === -->
  <div class="invoice2">
    <div class="invoice2-header">
      <img src="{{ asset('thm/img/images__1_-removebg-preview.png') }}" alt="Logo" class="logo">
      <div class="info">
        <div>
          <strong>{{ $client->nomcli }}</strong><br>
        </div>
      </div>
    </div>
    <div class="payments">
        <div>
        <strong>ETAT DES VENTILATIONS DES ACTES MEDICAUX</strong><br>
    </div>
    </div>

    @php($rowsGaranties = $donnees['garanties_par_produit'] ?? [])
    @php($totGaranties = 0)
    @php($totMontant = 0)

    @php($groupedByProduct = [])
    @foreach($rowsGaranties as $row)
        @php($prod = $row->libprod ?? 'Produit non défini')
        @php($groupedByProduct[$prod] = $groupedByProduct[$prod] ?? [])
        @php($groupedByProduct[$prod][] = $row)
        @php($totMontant += (float)($row->montant_total ?? 0))
    @endforeach

    @php($itemsPerPage = 3) {{-- Nombre de produits par page --}}
    @php($totalProducts = count($groupedByProduct))
    @php($totalPages = ceil($totalProducts / $itemsPerPage))
    @php($currentPage = 1)
    @php($productIndex = 0)

    @for($page = 1; $page <= $totalPages; $page++)
        @if($page > 1)
            <div class="page-break"></div>
            <!-- Nouvelle page facture -->
            <div class="invoice2">
                <div class="invoice2-header">
                    <img src="{{ asset('thm/img/images__1_-removebg-preview.png') }}" alt="Logo" class="logo">
                    <div class="info">
                        <div>
                            <strong>Billing to:</strong><br>
                        </div>
                    </div>
                </div>
                <div class="payments">
                    <div>
                        <strong>ETAT DES VENTILATIONS DES ACTES MEDICAUX (Suite)</strong><br>
                    </div>
                </div>
        @endif

        @foreach($groupedByProduct as $prodLib => $rows)
            @if($productIndex >= ($page - 1) * $itemsPerPage && $productIndex < $page * $itemsPerPage)
                @php($subTotMontant = 0)
                @foreach($rows as $tmp)
                    @php($subTotMontant += (float)($tmp->montant_total ?? 0))
                @endforeach
                @php($rowChunks = collect($rows)->chunk(25))
                @foreach($rowChunks as $chunkIndexLocal => $chunkRows)
                    @if($chunkIndexLocal > 0)
                        <div class="footer">
                            <span>🌐 sogemadsante.com</span>
                            <span>sogemadsante@hotmail.com</span>
                            <span>+225 27 20 09 79</span>
                        </div>
                        </div>
                        <div class="page-break"></div>
                        <div class="invoice2">
                            <div class="invoice2-header">
                                <img src="{{ asset('thm/img/images__1_-removebg-preview.png') }}" alt="Logo" class="logo">
                                <div class="info">
                                    <div>
                                        <strong>Billing to:</strong><br>
                                    </div>
                                </div>
                            </div>
                            <div class="payments">
                                <div>
                                    <strong>ETAT DES VENTILATIONS DES ACTES MEDICAUX (Suite)</strong><br>
                                </div>
                            </div>
                    @endif

                    <h5 class="mb-2" style="margin-left:40px;">{{ $prodLib }} @if($chunkIndexLocal>0) (Suite) @endif</h5>
                    <table class="table table-striped table-bordered table-break">
                        <thead class="table-dark">
                            <tr>
                                <th>Type de garantie</th>
                                <th style="text-align: center;">Montant</th>
                                <th>Pourcentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($chunkRows as $item)
                                <tr>
                                    <td>{{ $item->libtypgar }}</td>
                                    <td class="text-center fw-bold">{{ number_format($item->montant_total ?? 0, 0, ',', ' ') }} FCFA</td>
                                    <td class="text-center fw-bold">{{ number_format($item->pourcentage ?? 0, 0, ',', ' ') }} %</td>
                                </tr>
                            @endforeach
                            @if($loop->last)
                                <tr>
                                    <td class="text-end fw-bold">TOTAL {{ $prodLib }}</td>
                                    <td class="text-center fw-bold">{{ number_format($subTotMontant, 0, ',', ' ') }} FCFA</td>
                                    <td class="text-center fw-bold">
                                        {{ $totMontant > 0 ? number_format(($subTotMontant / $totMontant) * 100, 0, ',', ' ') : number_format(0, 0, ',', ' ') }} %
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                @endforeach

                @php($canvasId = 'chartGaranties_' . \Illuminate\Support\Str::slug($prodLib))
                <div class="chart-container mt-3">
                    <canvas id="{{ $canvasId }}" height="220"></canvas>
                </div>
            @endif
            @php($productIndex++)
        @endforeach

        @if($page > 1)
            <div class="footer">
                <span>🌐 sogemadsante.com</span>
                <span>sogemadsante@hotmail.com</span>
                <span>+225 27 20 09 79</span>
            </div>
            </div>
        @endif
    @endfor

    @if($totalProducts == 0)
        <div class="table-responsive">
                                <table class="table table-striped table-bordered table-break">
                <tbody>
                    <tr>
                        <td class="text-center text-muted">Aucune donnée disponible</td>
                    </tr>
                </tbody>
            </table>
        </div>
    @endif

        {{-- <div class="chart-container mt-3">
            <canvas id="chartGarantiesPharmacie" height="220"></canvas>
        </div> --}}

        @if(!empty($rowsGaranties))
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-break">
                    <tbody>
                        <tr>
                            <td class="text-end fw-bold">TOTAL GÉNÉRAL</td>
                            <td class="text-center fw-bold">{{ number_format($totMontant, 0, ',', ' ') }} FCFA</td>
                            <td class="text-center fw-bold">100 %</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @endif




    <div class="footer">
      <span>🌐 sogemadsante.com</span>
      <span>sogemadsante@hotmail.com</span>
      <span>+225 27 20 09 79</span>
    </div>
  </div>

  <div class="page-break"></div>
  <!-- === FACTURE === -->
  <div class="invoice3">
    <div class="invoice3-header">
      <img src="{{ asset('thm/img/images__1_-removebg-preview.png') }}" alt="Logo" class="logo">
      <div class="info">
        <div>
          <strong>{{ $client->nomcli }}</strong><br>
        </div>
      </div>
    </div>
<div class="payments">
      <div>
        <strong>ETATS GLOBAL DES CONSOMMATIONS PAR FAMILLE</strong><br>
      </div>


      <!-- <div>
        <div>SUB TOTAL: $0.00</div>
        <div>TAX: 0.00%</div>
        <div><strong>TOTAL: $0.00</strong></div>
      </div> -->
    </div><br>
    @php($rowsMontants = $donnees['montants_par_assure'] ?? [])
        @php($groupedByProduct = [])
        @php($totConsommations = 0)
        @php($totMontantTotal = 0)

        @foreach($rowsMontants as $row)
            @php($productKey = $row->libprod ?? 'Produit inconnu')
            @php($groupedByProduct[$productKey] = $groupedByProduct[$productKey] ?? [])
            @php($groupedByProduct[$productKey][] = $row)
            @php($totConsommations += (int)($row->nombre_consommations ?? 0))
            @php($totMontantTotal += (float)($row->montant_total_consomme ?? 0))
        @endforeach

                 @php($itemsPerPageMontants = 3) {{-- Nombre de produits par page pour montants par assuré --}}
         @php($totalProductsMontants = count($groupedByProduct))
         @php($totalPagesMontants = ceil($totalProductsMontants / $itemsPerPageMontants))
         @php($productIndexMontants = 0)

         @for($pageMontants = 1; $pageMontants <= $totalPagesMontants; $pageMontants++)
             @if($pageMontants > 1)
                 <div class="page-break"></div>
                 <!-- Nouvelle page facture pour montants par assuré -->
                <div class="invoice2">
               <div class="invoice2" style="display:flex; flex-direction:column; min-height:100%;">
                     <div class="invoice2-header">
                         <img src="{{ asset('thm/img/images__1_-removebg-preview.png') }}" alt="Logo" class="logo">
                         <div class="info">
                             <div>
                                 <strong>{{ $client->nomcli }}</strong><br>
                             </div>
                         </div>
                     </div>
                    <div class="payments">
                    <div class="invoice-body">
                    <div class="payments">
                         <div>
                             <strong>ETATS GLOBAL DES CONSOMMATIONS PAR FAMILLE (Suite)</strong><br>
                         </div>
                     </div>
             @endif

             @foreach($groupedByProduct as $productName => $rows)
                 @if($productIndexMontants >= ($pageMontants - 1) * $itemsPerPageMontants && $productIndexMontants < $pageMontants * $itemsPerPageMontants)
                    <h5 class="mb-2" style="margin-left:40px;">{{ $productName }}</h5>
                    <table class="table table-striped table-bordered table-break">
                      <thead class="table-dark">
                        <tr>
                           <th>N°</th>
                            <th>Assuré</th>
                            <th>Montant total consommé</th>
                        </tr>
                      </thead>
                      <tbody>
                        @php($subTotConsos = 0)
                        @php($subTotMontant = 0)
                        @foreach($rows as $item)
                            @php($subTotMontant += (float)($item->montant_total_consomme ?? 0))
                            <tr>
                                <td class="text-center fw-bold">{{ $loop->iteration }}</td>
                                <td>{{ ($item->nom_assure ?? '') }}</td>
                                <td class="text-center fw-bold text-primary">{{ number_format($item->montant_total_consomme ?? 0, 0, ',', ' ') }} FCFA</td>
                            </tr>
                        @endforeach
                        <tr class="table-info">
                            <td colspan="2" class="text-end fw-bold">TOTAL {{ $productName }}</td>
                            <td class="text-center fw-bold">{{ number_format($subTotMontant, 0, ',', ' ') }} FCFA</td>
                        </tr>
                    </tbody>
                    </table>
                    @php($rowChunks = collect($rows)->chunk(25))
                    @php($runningIndex = 0)
                    @foreach($rowChunks as $chunkIdx => $rowChunk)
                        @if($chunkIdx > 0)
                            <div class="page-break"></div>
                            <div class="invoice2" style="display:flex; flex-direction:column; min-height:100%;">
                                <div class="invoice2-header">
                                    <img src="{{ asset('thm/img/images__1_-removebg-preview.png') }}" alt="Logo" class="logo">
                                    <div class="info">
                                        <div>
                                            <strong>{{ $client->nomcli }}</strong><br>
                                        </div>
                                    </div>
                                </div>
                                <div class="invoice-body">
                                <div class="payments">
                                    <div>
                                        <strong>ETATS GLOBAL DES CONSOMMATIONS PAR FAMILLE (Suite)</strong><br>
                                    </div>
                                </div>
                        @endif

                        <h5 class="mb-2" style="margin-left:40px;">{{ $productName }} @if($chunkIdx>0) (Suite) @endif</h5>
                        <table class="table table-striped table-bordered table-break">
                          <thead class="table-dark">
                            <tr>
                                <th>N°</th>
                                <th>Assuré</th>
                                <th>Montant total consommé</th>
                            </tr>
                          </thead>
                          <tbody>
                            @php($subTotMontant = 0)
                            @foreach($rowChunk as $item)
                                @php($subTotMontant += (float)($item->montant_total_consomme ?? 0))
                                @php($runningIndex++)
                                <tr>
                                    <td class="text-center fw-bold">{{ $runningIndex }}</td>
                                    <td>{{ ($item->nom_assure ?? '') }}</td>
                                    <td class="text-center fw-bold text-primary">{{ number_format($item->montant_total_consomme ?? 0, 0, ',', ' ') }} FCFA</td>
                                </tr>
                            @endforeach
                            @if($chunkIdx === ($rowChunks->count() - 1))
                                <tr class="table-info">
                                    <td colspan="2" class="text-end fw-bold">TOTAL {{ $productName }}</td>
                                    <td class="text-center fw-bold">{{ number_format($subTotMontant, 0, ',', ' ') }} FCFA</td>
                                </tr>
                            @endif
                          </tbody>
                        </table>

                       @if($chunkIdx > 0)
                                <div class="footer" style="margin-top:auto;">
                                    <span>🌐 sogemadsante.com</span>
                                    <span>sogemadsante@hotmail.com</span>
                                    <span>+225 27 20 09 79</span>
                                </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                 @endif
                 @php($productIndexMontants++)
             @endforeach

             @if($pageMontants > 1)
                 <div class="footer" style="margin-top:auto;">
                     <span>🌐 sogemadsante.com</span>
                     <span>sogemadsante@hotmail.com</span>
                     <span>+225 27 20 09 79</span>
                 </div>
                 </div>
             @endif
         @endfor

         @if($totalProductsMontants == 0)
             <div class="table-responsive">
                 <table class="table table-striped table-bordered table-break">
                     <tbody>
                         <tr>
                             <td colspan="7" class="text-center text-muted">Aucune donnée disponible</td>
                         </tr>
                     </tbody>
                 </table>
             </div>
         @endif




    <div class="footer">
      <span>🌐 sogemadsante.com</span>
      <span>sogemadsante@hotmail.com</span>
      <span>+225 27 20 09 79</span>
    </div>
  </div>


  <!-- === FACTURE === -->
  <div class="invoice4">
    <div class="invoice4-header">
      <img src="{{ asset('thm/img/images__1_-removebg-preview.png') }}" alt="Logo" class="logo">
      <div class="info">
        <div>
          <strong>{{ $client->nomcli }}</strong><br>
        </div>
      </div>
    </div>
<div class="payments">
      <div>
        <strong>ETAT DE CONSOMMATIONS PAR PATHOLOGIES DES ASSURES PRINCIPAUX</strong><br>
      </div>


      <!-- <div>
        <div>SUB TOTAL: $0.00</div>
        <div>TAX: 0.00%</div>
        <div><strong>TOTAL: $0.00</strong></div>
      </div> -->
    </div><br>
    <div style="text-align: center;">

      </div><br>
    @php($rowsAP = $donnees['pathologies_assures_principaux'] ?? [])
    @php($chunksAP = collect($rowsAP)->chunk(25))
    @php($totalAPAssures = collect($rowsAP)->sum(function($i){ return (int)($i->nombre_assures ?? 0); }))
    @php($totalAPPathos = collect($rowsAP)->sum(function($i){ return (int)($i->nombre_pathologies ?? 0); }))

    @if($chunksAP->isEmpty())
        <table class="table table-striped table-bordered table-break" style="margin-top: 10px;">
            <tbody>
                <tr>
                    <td class="text-center text-muted">Aucune donnée disponible</td>
                </tr>
            </tbody>
        </table>
    @else
        @foreach($chunksAP as $chunkIndex => $pageRows)
            @if($chunkIndex === 0)
                <table class="table table-striped table-bordered table-break" style="margin-top: 10px;">
                    <thead class="table-dark">
                        <tr>
                            <th>N°</th>
                            <th>Type pathologie</th>
                            <th>Nombre d'assurés principaux</th>
                            <th>Nombre de pathologies</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pageRows as $item)
                            <tr>
                                <td class="text-center fw-bold">{{ $loop->iteration }}</td>
                                <td>{{ $item->libtypat }}</td>
                                <td class="text-center fw-bold">{{ $item->nombre_assures }}</td>
                                <td class="text-center fw-bold">{{ $item->nombre_pathologies }}</td>
                            </tr>
                        @endforeach
                        @if($chunksAP->count() === 1)
                            <tr>
                                <td colspan="2" class="text-end fw-bold">TOTAL</td>
                                <td class="text-center fw-bold">{{ $totalAPAssures }}</td>
                                <td class="text-center fw-bold">{{ $totalAPPathos }}</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            @else
                <!-- Nouvelle page pour continuer le tableau Assurés principaux -->
                <div class="page-break"></div>
                <!-- Nouvelle page pour continuer le tableau Assurés principaux -->
                <div class="invoice4" style="display:flex; flex-direction:column; min-height:100%;">
                     <div class="invoice4-header">
                         <img src="{{ asset('thm/img/images__1_-removebg-preview.png') }}" alt="Logo" class="logo">
                         <div class="info">
                             <div>
                                 <strong>{{ $client->nomcli }}</strong><br>
                             </div>
                         </div>
                     </div>
                     <div class="invoice-body">
                     <div class="payments" style="margin-top:10px;">
                         <div>
                             <strong>ETAT DE CONSOMMATIONS PAR PATHOLOGIES DES ASSURES PRINCIPAUX (Suite)</strong>
                         </div>
                     </div>
                     <table class="table table-striped table-bordered table-break" style="margin-top: 10px;">
                         <thead class="table-dark">
                             <tr>
                                 <th>N°</th>
                                 <th>Type pathologie</th>
                                 <th>Nombre d'assurés principaux</th>
                                 <th>Nombre de pathologies</th>
                             </tr>
                         </thead>
                         <tbody>
                             @foreach($pageRows as $item)
                                 <tr>
                                     <td class="text-center fw-bold">{{ $loop->iteration + ($chunkIndex*25) }}</td>
                                     <td>{{ $item->libtypat }}</td>
                                     <td class="text-center fw-bold">{{ $item->nombre_assures }}</td>
                                     <td class="text-center fw-bold">{{ $item->nombre_pathologies }}</td>
                                 </tr>
                             @endforeach
                             @if($chunkIndex === ($chunksAP->count() - 1))
                                 <tr>
                                     <td colspan="2" class="text-end fw-bold">TOTAL</td>
                                     <td class="text-center fw-bold">{{ $totalAPAssures }}</td>
                                     <td class="text-center fw-bold">{{ $totalAPPathos }}</td>
                                 </tr>
                             @endif
                         </tbody>
                     </table>
                     <div class="footer" style="margin-top:auto;">
                       <span>🌐 sogemadsante.com</span>
                       <span>sogemadsante@hotmail.com</span>
                       <span>+225 27 20 09 79</span>
                     </div>
                 </div>
            @endif
        @endforeach
    @endif
    <div class="page-break"></div>


    <div class="chart-container mt-3" style="margin-left: 40px;">
        <canvas id="chartPathologiesAssuresPrincipaux" height="220"></canvas>
    </div>


{{-- <div class="payment">
      <div>
        <strong>PAYMENT METHOD:</strong><br>
        A constellation consists of stars that form a pattern.
      </div>
      <div>
        <div>SUB TOTAL: $0.00</div>
        <div>TAX: 0.00%</div>
        <div><strong>TOTAL: $0.00</strong></div>
      </div>
    </div> --}}



    <div class="footer">
      <span>🌐 sogemadsante.com</span>
      <span>sogemadsante@hotmail.com</span>
      <span>+225 27 20 09 79</span>
    </div>
  </div>

<!-- === FACTURE === -->
  <div class="invoice5">
    <div class="invoice5-header">
      <img src="{{ asset('thm/img/images__1_-removebg-preview.png') }}" alt="Logo" class="logo">
      <div class="info">
        <div>
          <strong>{{ $client->nomcli }}</strong><br>
        </div>
      </div>
    </div>
<div class="payments">
      <div>
        <strong>ETAT DE CONSOMMATIONS PAR PATHOLOGIES DES BENEFICIAIRES</strong>
      </div>


      <!-- <div>
        <div>SUB TOTAL: $0.00</div>
        <div>TAX: 0.00%</div>
        <div><strong>TOTAL: $0.00</strong></div>
      </div> -->
    </div><br>
    <div style="text-align: center;">

      </div><br>
    @php($rowsPB = $donnees['pathologies_beneficiaires'] ?? [])
    @php($chunksPB = collect($rowsPB)->chunk(25))
    @php($totalPBBeneficiaires = collect($rowsPB)->sum(function($i){ return (int)($i->nombre_beneficiaires ?? 0); }))
    @php($totalPBPathos = collect($rowsPB)->sum(function($i){ return (int)($i->nombre_pathologies ?? 0); }))

    @if($chunksPB->isEmpty())
        <table class="table table-striped table-bordered table-break">
            <tbody>
                <tr>
                    <td class="text-center text-muted">Aucune donnée disponible</td>
                </tr>
            </tbody>
        </table>
    @else
        @foreach($chunksPB as $chunkIndex => $pageRows)
            @if($chunkIndex === 0)
                <table class="table table-striped table-bordered table-break">
                    <thead class="table-dark">
                        <tr>
                            {{-- <th>Filiation</th> --}}
                            <th>N°</th>
                            {{-- <th>Filiation</th> --}}
                            <th>Type pathologie</th>
                            <th>Nombre de bénéficiaires</th>
                            <th>Nombre de pathologies</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pageRows as $item)
                            @php($isTotal = ($item->libfiliation ?? '') === 'TOTAL')
                            <tr>
                                {{-- <td>{{ $item->libfiliation }}</td> --}}
                                <td class="text-center fw-bold">{{ $loop->iteration }}</td>
                                {{-- <td>{{ $item->libfiliation }}</td> --}}
                                <td>{{ $item->libtypat }}</td>
                                <td class="text-center fw-bold">{{ $item->nombre_beneficiaires }}</td>
                                <td class="text-center fw-bold">{{ $item->nombre_pathologies }}</td>
                            </tr>
                        @endforeach
                        @if($chunksPB->count() === 1)
                            <tr>
                                <td colspan="2" class="text-end fw-bold">TOTAL</td>
                                <td></td>
                                <td class="text-center fw-bold">{{ $totalPBBeneficiaires }}</td>
                                <td class="text-center fw-bold">{{ $totalPBPathos }}</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            @else
                <!-- Nouvelle page pour continuer le tableau Bénéficiaires -->
                <div class="invoice5">
                    <div class="invoice5-header">
                        <img src="{{ asset('thm/img/images__1_-removebg-preview.png') }}" alt="Logo" class="logo">
                        <div class="info">
                            <div>
                                <strong>{{ $client->nomcli }}</strong><br>
                            </div>
                        </div>
                    </div>
                    <div class="payments" style="margin-top:10px;">
                        <div>
                            <strong>ETAT DE CONSOMMATIONS PAR PATHOLOGIES DES BENEFICIAIRES (Suite)</strong>
                        </div>
                    </div>
                    <table class="table table-striped table-bordered table-break">
                        <thead class="table-dark">
                            <tr>
                                {{-- <th>Filiation</th> --}}
                                <th>N°</th>
                                {{-- <th>Filiation</th> --}}
                                <th>Type pathologie</th>
                                <th>Nombre de bénéficiaires</th>
                                <th>Nombre de pathologies</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pageRows as $item)
                                <tr>
                                    {{-- <td>{{ $item->libfiliation }}</td> --}}
                                    <td class="text-center fw-bold">{{ $loop->iteration + ($chunkIndex*25) }}</td>
                                    {{-- <td>{{ $item->libfiliation }}</td> --}}
                                    <td>{{ $item->libtypat }}</td>
                                    <td class="text-center fw-bold">{{ $item->nombre_beneficiaires }}</td>
                                    <td class="text-center fw-bold">{{ $item->nombre_pathologies }}</td>
                                </tr>
                            @endforeach
                            @if($chunkIndex === ($chunksPB->count() - 1))
                                <tr>
                                    <td colspan="2" class="text-end fw-bold">TOTAL</td>
                                    <td></td>
                                    <td class="text-center fw-bold">{{ $totalPBBeneficiaires }}</td>
                                    <td class="text-center fw-bold">{{ $totalPBPathos }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    <div class="footer">
                      <span>🌐 sogemadsante.com</span>
                      <span>sogemadsante@hotmail.com</span>
                      <span>+225 27 20 09 79</span>
                    </div>
                </div>
            @endif
        @endforeach
    @endif
    <div class="chart-container mt-3" style="margin-left:40px;">
        <canvas id="chartPathologiesBeneficiaires" height="220"></canvas>
    </div>
{{-- <div class="payment">
      <div>
        <strong>PAYMENT METHOD:</strong><br>
        A constellation consists of stars that form a pattern.
      </div>
      <div>
        <div>SUB TOTAL: $0.00</div>
        <div>TAX: 0.00%</div>
        <div><strong>TOTAL: $0.00</strong></div>
      </div>
    </div> --}}



    <div class="footer">
      <span>🌐 sogemadsante.com</span>
      <span>sogemadsante@hotmail.com</span>
      <span>+225 27 20 09 79</span>
    </div>
  </div>



  <!-- === FACTURE === -->
  <div class="invoice6">
    <div class="invoice6-header">
      <img src="{{ asset('thm/img/images__1_-removebg-preview.png') }}" alt="Logo" class="logo">
      <div class="info">
        <div>
          <strong>{{ $client->nomcli }}</strong><br>
        </div>
      </div>
    </div>
<div class="payments">
      <div>
        <strong>RECAPITULATIF GLOBAL PAR PRODUIT</strong>
      </div>


      <!-- <div>
        <div>SUB TOTAL: $0.00</div>
        <div>TAX: 0.00%</div>
        <div><strong>TOTAL: $0.00</strong></div>
      </div> -->
    </div><br>
    <div style="text-align: center;">

      </div><br>
      @if(!empty($groupedByProduct))
    @php($productNames = array_keys($groupedByProduct))
    @php($chunksRecap = collect($productNames)->chunk(25))
    @foreach($chunksRecap as $chunkIndex => $nameChunk)
        <table class="table table-striped table-bordered table-break">
            <thead class="table-success">
                <tr>
                    <th>Produit</th>
                    <th>Nombre d'assurés</th>
                    <th>Total consommations</th>
                    <th>Total montants</th>
                    <th>Moyenne par consommation</th>
                </tr>
            </thead>
            <tbody>
                @foreach($nameChunk as $productName)
                    @php($rows = $groupedByProduct[$productName] ?? [])
                    @php($productTotConsos = 0)
                    @php($productTotMontant = 0)
                    @foreach($rows as $item)
                        @php($productTotConsos += (int)($item->nombre_consommations ?? 0))
                        @php($productTotMontant += (float)($item->montant_total_consomme ?? 0))
                    @endforeach
                    <tr>
                        <td class="fw-bold text-primary">{{ $productName }}</td>
                        <td class="text-center fw-bold">{{ count($rows) }}</td>
                        <td class="text-center fw-bold">{{ $productTotConsos }}</td>
                        <td class="text-center fw-bold text-success">{{ number_format($productTotMontant, 0, ',', ' ') }} FCFA</td>
                        <td class="text-center fw-bold">{{ $productTotConsos > 0 ? number_format($productTotMontant / $productTotConsos, 0, ',', ' ') : 0 }} FCFA</td>
                    </tr>
                @endforeach
                @if($chunkIndex === ($chunksRecap->count() - 1))
                    <tr class="table-warning">
                        <td class="text-end fw-bold">TOTAL GÉNÉRAL</td>
                        <td class="text-center fw-bold">{{ count($rowsMontants) }}</td>
                        <td class="text-center fw-bold">{{ $totConsommations }}</td>
                        <td class="text-center fw-bold">{{ number_format($totMontantTotal, 0, ',', ' ') }} FCFA</td>
                        <td class="text-center fw-bold">{{ $totConsommations > 0 ? number_format($totMontantTotal / $totConsommations, 0, ',', ' ') : 0 }} FCFA</td>
                    </tr>
                @endif
            </tbody>
        </table>
        @if($chunkIndex < $chunksRecap->count() - 1)
            <div class="footer">
              <span>🌐 sogemadsante.co</span>
              <span>sogemadsante@hotmail.com</span>
              <span>+225 27 20 09 79</span>
            </div>
            <div class="invoice6">
                <div class="invoice6-header">
                  <img src="{{ asset('thm/img/images__1_-removebg-preview.png') }}" alt="Logo" class="logo">
                  <div class="info">
                    <div>
                      <strong>{{ $client->nomcli }}</strong><br>
                    </div>
                  </div>
                </div>
                <div class="payments" style="margin-top:10px;">
                  <div>
                    <strong>RECAPITULATIF GLOBAL PAR PRODUIT (Suite)</strong>
                  </div>
                </div>
        @endif
    @endforeach
    @if(isset($chunkIndex) && $chunkIndex < $chunksRecap->count())

    @endif
    @endif


{{-- <div class="payment">
      <div>
        <strong>PAYMENT METHOD:</strong><br>
        A constellation consists of stars that form a pattern.
      </div>
      <div>
        <div>SUB TOTAL: $0.00</div>
        <div>TAX: 0.00%</div>
        <div><strong>TOTAL: $0.00</strong></div>
      </div>
    </div> --}}



    <div class="footer" style="margin-top:auto;">
      <span>🌐 sogemadsante.com</span>
      <span>sogemadsante@hotmail.com</span>
      <span>+225 27 20 09 79</span>
    </div>
  </div>


  <!-- === FACTURE === -->
  <div class="invoice7">
    <div class="invoice7-header">
      <img src="{{ asset('thm/img/images__1_-removebg-preview.png') }}" alt="Logo" class="logo">
      <div class="info">
        <div>
          <strong>{{ $client->nomcli }}</strong><br>
        </div>
      </div>
    </div>
<div class="payments">
      <div>
        <strong>ETAT DE CONSOMMATIONS PAR PATHOLOGIES DES BENEFICIAIRES</strong>
      </div>


      <!-- <div>
        <div>SUB TOTAL: $0.00</div>
        <div>TAX: 0.00%</div>
        <div><strong>TOTAL: $0.00</strong></div>
      </div> -->
    </div><br>
    <div style="text-align: center;">

      </div><br>
    <table class="table table-striped table-bordered table-break">
        <thead class="table-dark">
            <tr>
                <th>Filiation</th>
                <th>Produit</th>
                <th>Nombre de bénéficiaires</th>
            </tr>
        </thead>
        <tbody>
            @php($totBeneficiaires = 0)
            @forelse($donnees['beneficiaires_par_filiation_produit'] as $item)
                @if($item->libfiliation !== 'TOTAL')
                    @php($totBeneficiaires += (int)($item->nombre_beneficiaires ?? 0))
                @endif

                <tr>
                    <td>{{ $item->libfiliation }}</td>
                    <td>{{ $item->libprod }}</td>
                    <td class="text-center fw-bold">{{ $item->nombre_beneficiaires }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">Aucune donnée disponible</td>
                </tr>
            @endforelse
            @if(!empty($donnees['beneficiaires_par_filiation_produit']))
                <tr>
                    <td colspan="2" class="text-end fw-bold">TOTAL</td>
                    <td class="text-center fw-bold">{{ $totBeneficiaires }}</td>
                </tr>
            @endif
        </tbody>
    </table>

        <div class="chart-container mt-3">
            <canvas id="chartBeneficiaires" height="220"></canvas>
        </div>
        {{-- <div class="mt-2">
            <button type="button" class="btn btn-sm btn-outline-secondary" data-chart-target="chartBeneficiaires" data-chart-type="pie">Pie</button>
            <button type="button" class="btn btn-sm btn-outline-primary" data-chart-target="chartBeneficiaires" data-chart-type="doughnut">Doughnut</button>
        </div> --}}
        @if(isset($pagination['bfp']) && ($pagination['bfp']['last'] ?? 1) > 1)
        <div class="d-flex justify-content-between align-items-center mt-2">
            <span class="small text-muted">Page {{ $pagination['bfp']['current'] }} / {{ $pagination['bfp']['last'] }}</span>
            <div class="btn-group">
                <button class="btn btn-sm btn-outline-secondary" onclick="changeApercuPage('bfp', {{ max(1, $pagination['bfp']['current'] - 1) }})">Précédent</button>
                <button class="btn btn-sm btn-outline-primary" onclick="changeApercuPage('bfp', {{ min($pagination['bfp']['last'], $pagination['bfp']['current'] + 1) }})">Suivant</button>
            </div>
        </div>
        @endif

{{-- <div class="payment">
      <div>
        <strong>PAYMENT METHOD:</strong><br>
        A constellation consists of stars that form a pattern.
      </div>
      <div>
        <div>SUB TOTAL: $0.00</div>
        <div>TAX: 0.00%</div>
        <div><strong>TOTAL: $0.00</strong></div>
      </div>
    </div> --}}



    <div class="footer">
      <span>🌐 sogemadsante.com</span>
      <span>sogemadsante@hotmail.com</span>
      <span>+225 27 20 09 79</span>
    </div>
  </div>
  <script type="application/json" id="json-beneficiaires">{!! json_encode($donnees['beneficiaires_par_filiation_produit'] ?? []) !!}</script>
  <script type="application/json" id="json-beneficiaires-ayant-consomme">{!! json_encode($donnees['beneficiaires_ayant_consomme'] ?? []) !!}</script>
  <script type="application/json" id="json-consommations">{!! json_encode($donnees['consommations_par_famille_produit'] ?? []) !!}</script>
  <script type="application/json" id="json-consommations-pharmacie">{!! json_encode($donnees['consommations_pharmacie'] ?? []) !!}</script>
  <script type="application/json" id="json-garanties">{!! json_encode($donnees['garanties_par_produit'] ?? []) !!}</script>
  <script type="application/json" id="json-garanties-pharmacie">{!! json_encode($donnees['garanties_par_produit_pharmacie'] ?? []) !!}</script>
  <script type="application/json" id="json-pathologies-assure-principal">{!! json_encode($donnees['pathologies_assures_principaux'] ?? []) !!}</script>
  <script type="application/json" id="json-pathologies-beneficiaire">{!! json_encode($donnees['pathologies_beneficiaires'] ?? []) !!}</script>
  <div id="apercu-params" data-client-id="{{ $client->numcli }}" data-date-debut="{{ $date_debut }}" data-date-fin="{{ $date_fin }}"></div>
</body>
</html>


    <!-- Données JSON pour le graphique -->




<style>
.etat-client-apercu { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
.page-garde { border-bottom: 3px solid #3498db; }
.section-rapport { background: #fff; padding: 20px; border-radius: 10px; border-left: 4px solid #3498db; box-shadow: 0 2px 4px rgba(0,0,0,.06); }
.section-title { color: #2c3e50; font-size: 1.05rem; display: flex; align-items: center; gap: .5rem; border-bottom: 2px solid #e9ecef; padding-bottom: .5rem; }
.bullet { display:inline-block; width:10px; height:10px; border-radius:50%; }
.bullet-primary { background:#3498db; }
.bullet-danger { background:#e74c3c; }
.bullet-warning { background:#f39c12; }
.bullet-info { background:#17a2b8; }
.kpi { border: 1px solid #ecf0f1; }
.kpi-primary { border-top: 4px solid #3498db; }
.kpi-danger { border-top: 4px solid #e74c3c; }
.kpi-warning { border-top: 4px solid #f39c12; }
.chart-container { height: 260px; }
.table th { background-color: #2c3e50 !important; color: #fff !important; }
/* Simple mychart styling */
.mychart { height: 120px; display:flex; align-items:center; justify-content:center; border-radius: 12px; background: linear-gradient(135deg, #f8f9fa, #eceff1); border: 1px solid #ecf0f1; box-shadow: 0 1px 2px rgba(0,0,0,.05) inset; }
.mychart span { font-size: 1.1rem; font-weight: 600; color: #2c3e50; }

/* ---- New visual theme inspired by provided HTML (frontend only) ---- */
body { background:#f3f4f6; }
.cover-page { width: 100%; max-width: 800px; height: 1100px; background:#fff; margin: 40px auto; position: relative; box-shadow: 0 8px 20px rgba(0,0,0,0.15); }
.cover-header { background:#0a2342; height: 220px; padding: 20px; color:#fff; position: relative; }
.cover-photo { position:absolute; top: 140px; left:50%; transform: translateX(-50%); width: 320px; height:320px; border-radius:50%; border:10px solid #fff; overflow:hidden; z-index:2; }
.cover-photo img { width:100%; height:100%; object-fit:cover; }
.shape { position:absolute; border-radius:20px; transform: rotate(30deg); }
.shape.blue { width:70px; height:20px; background:#152343; bottom:420px; left: 20%; }
.shape.orange { width:90px; height:30px; background:#500f1a; top:430px; right: 20%; }
.shape.circle-blue { width:25px; height:25px; background:#152343; border-radius:50%; bottom:380px; right: 24%; }
.shape.circle-orange { width:25px; height:25px; background:#500f1a; border-radius:50%; top:470px; left: 26%; }
.cover-content { position:absolute; bottom: 100px; width:100%; text-align:center; padding:0 40px; }
.cover-content h1 { font-size: 2.2rem; color:#0a2342; margin:0; }
.cover-content h2 { font-size: 3rem; color:#0a2342; margin:10px 0; font-weight:800; }
.cover-content p { font-size: 1rem; color:#444; margin:5px 0; line-height:1.5; }

/* Section blocks styled like invoices */
.invoice-like { width: 100%; max-width: 800px; background:#fff; margin: 40px auto; display:flex; flex-direction: column; min-height: 1100px; box-shadow: 0 8px 20px rgba(0,0,0,0.08); }
.invoice-like .header { display:flex; align-items:center; justify-content: space-between; padding: 20px; }
.invoice-like .payments { background:#e0f2fe; border-top: 2px solid #1d4ed8; border-bottom: 2px solid #1d4ed8; text-align:center; width: 86%; margin: 10px auto; padding: 10px; border-radius: 12px; border-left:2px solid #1d4ed8; border-right:2px solid #1d4ed8; }
.payments { margin-bottom: 12px; }
.invoice-like .footer { background:#0a2342; padding: 12px; display:flex; justify-content:center; gap: 30px; color:#fff; font-size:.9rem; margin-top:auto; }
.invoice-body { flex: 1; display: flex; flex-direction: column; }

/* Tables: orange header like sample */
.invoice-like table thead th, .section-rapport .table thead th { background:#fbbf24 !important; color:#fff !important; border-color:#f59e0b !important; }
.invoice-like table tbody td, .section-rapport .table tbody td { border-bottom: 1px solid #e5e7eb; }

/* Page break and table overflow handling */
.page-break { page-break-before: always; }
.table-break { page-break-inside: avoid; }
.section-break { page-break-before: always; }

/* Table overflow handling */
.table-responsive {
    overflow-x: auto;
    page-break-inside: avoid;
}

/* Force page break for large tables */
.large-table {
    page-break-inside: avoid;
}


  </style>
  <div id="printFooter" class="footer" style="display:none;">
    <span>🌐 sogemadsante.com</span>
    <span>sogemadsante@hotmail.com</span>
    <span>+225 27 20 09 79</span>
  </div>
<!-- Chargement explicite de Chart.js (évite les échecs si le chargement dynamique est bloqué) -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0/dist/chartjs-plugin-datalabels.min.js" defer></script>

<script>
window.initEtatClientCharts = window.initEtatClientCharts || function initCharts() {
    function ensureChartJs(cb){
        if (window.Chart) return cb();
        var load = function(src, next){
            var s = document.createElement('script');
            s.src = src;
            s.onload = next;
            s.onerror = next;
            document.head.appendChild(s);
        };
        load('https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js', function(){
            if (window.Chart) return cb();
            load('https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.js', function(){
                if (window.Chart) return cb();
                load('https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.3/chart.umd.min.js', cb);
            });
        });
    }

    ensureChartJs(function(){
        try {
            // Registry to safely (re)create charts without canvas conflicts
            window.__etatCharts = window.__etatCharts || {};
            function renderChartById(canvasId, config){
                var canvas = document.getElementById(canvasId);
                if (!canvas) return null;
                // Détruire une instance référencée dans notre registre
                if (window.__etatCharts[canvasId]) {
                    try { window.__etatCharts[canvasId].destroy(); } catch(e) {}
                    window.__etatCharts[canvasId] = null;
                }
                // Détruire toute instance attachée au même canvas (ex: création hors registre)
                try {
                    if (window.Chart && typeof window.Chart.getChart === 'function') {
                        var existing = window.Chart.getChart(canvas);
                        if (existing) { existing.destroy(); }
                    }
                } catch(_) {}
                var chart = new Chart(canvas, config);
                window.__etatCharts[canvasId] = chart;
                return chart;
            }
            // Graphique des bénéficiaires par filiation par produit
            var benefScript = document.getElementById('json-beneficiaires');
            var benef = [];
            if (benefScript && benefScript.textContent) {
                try { benef = JSON.parse(benefScript.textContent); } catch(e) { benef = []; }
            }
            var labels1 = benef.map(function(it){ return (it.libfiliation || '') + ' - ' + (it.libprod || ''); });
            var values1 = benef.map(function(it){ return Number(it.nombre_beneficiaires || 0); });
            var ctx1 = document.getElementById('chartBeneficiaires');
            function renderChart1(type){
                type = (type === 'doughnut') ? 'doughnut' : 'pie';
                if (!ctx1 || !labels1.length) return;
                renderChartById('chartBeneficiaires', {
                    type: type,
                    data: {
                        labels: labels1,
                        datasets: [{
                            label: 'Bénéficiaires',
                            data: values1,
                            backgroundColor: labels1.map(function(_, i){ return 'hsl(' + (i*37 % 360) + ',70%,60%)'; }),
                            borderColor: '#ffffff',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive:true,
                        maintainAspectRatio:false,
                        plugins: {
                            legend: { display: true, position: 'bottom' },
                            tooltip: { enabled: true },
                            title: { display: false }
                        }
                    }
                });
            }
            renderChart1('pie');
            document.querySelectorAll('[data-chart-target="chartBeneficiaires"]').forEach(function(btn){
                btn.addEventListener('click', function(){
                    renderChart1(this.getAttribute('data-chart-type'));
                });
            });

            // Graphique des bénéficiaires ayant consommé
            var benefConsommeScript = document.getElementById('json-beneficiaires-ayant-consomme');
            var benefConsomme = [];
            if (benefConsommeScript && benefConsommeScript.textContent) {
                try { benefConsomme = JSON.parse(benefConsommeScript.textContent); } catch(e) { benefConsomme = []; }
            }
            var rows2 = Array.isArray(benefConsomme) ? benefConsomme.filter(function(it){
                var n = Number(it && it.nombre_beneficiaires);
                return Number.isFinite(n) && n >= 0;
            }) : [];
            // Limiter le nombre de barres pour lisibilité si dataset volumineux
            if (rows2.length > 50) { rows2 = rows2.slice(0, 50); }
            var labels2 = rows2.map(function(it){ return (it.libfiliation || '') + ' - ' + (it.libprod || ''); });
            var values2 = rows2.map(function(it){ return Number(it.nombre_beneficiaires || 0); });
            var ctx2 = document.getElementById('chartBeneficiairesAyantConsomme');
            if (ctx2){
                var renderLabels = labels2;
                var renderValues = values2;
                if (!rows2.length){
                    renderLabels = ['Aucune donnée'];
                    renderValues = [0];
                }
                renderChartById('chartBeneficiairesAyantConsomme', { type: 'bar', data: { labels: renderLabels, datasets: [{ label: 'Bénéficiaires ayant consommé', data: renderValues, backgroundColor: 'rgba(231,76,60,0.5)', borderColor: 'rgba(231,76,60,0.9)', borderWidth: 1 }] }, options: { responsive:true, maintainAspectRatio:false, scales:{ y:{ beginAtZero:true } } } });
            }

            // Graphique des consommations par famille par produit
            var consommationsScript = document.getElementById('json-consommations');
            var consommations = [];
            if (consommationsScript && consommationsScript.textContent) {
                try { consommations = JSON.parse(consommationsScript.textContent); } catch(e) { consommations = []; }
            }

            // Graphique des consommations pharmacie
            var consommationsPharmacieScript = document.getElementById('json-consommations-pharmacie');
            var consommationsPharmacie = [];
            if (consommationsPharmacieScript && consommationsPharmacieScript.textContent) {
                try { consommationsPharmacie = JSON.parse(consommationsPharmacieScript.textContent); } catch(e) { consommationsPharmacie = []; }
            }
            var labels3 = consommations.map(function(it){ return (it.libfiliation || '') + ' - ' + (it.libprod || ''); });
            var values3 = consommations.map(function(it){ return Number(it.montant_total || 0); });
            var ctx3 = document.getElementById('chartConsommations');
            if (ctx3){
                var renderLabels3 = labels3 && labels3.length ? labels3 : ['Aucune donnée'];
                var renderValues3 = values3 && values3.length ? values3 : [0];
                renderChartById('chartConsommations', { type: 'bar', data: { labels: renderLabels3, datasets: [{ label: 'Consommations', data: renderValues3, backgroundColor: 'rgba(231,76,60,0.8)', borderColor: 'rgba(231,76,60,1)', borderWidth: 1 }] }, options: { responsive:true, maintainAspectRatio:false, scales:{ y:{ beginAtZero:true, suggestedMax: (Number.isFinite(max3) && max3 > 0) ? undefined : 1 } } } });
            }

            // Consommations pharmacie (bar) - groupées par filiation (somme des montants)
            var map4 = {};
            for (var i4 = 0; i4 < consommationsPharmacie.length; i4++){
                var it4 = consommationsPharmacie[i4] || {};
                var key4 = (it4.libfiliation || '');
                var val4 = Number(it4.montant_total || 0);
                if (!Number.isFinite(val4)) val4 = 0;
                map4[key4] = (map4[key4] || 0) + val4;
            }
            var labels4 = Object.keys(map4);
            var values4 = labels4.map(function(k){ return map4[k]; });
            var ctx4 = document.getElementById('chartConsommationsPharmacie');
            if (ctx4){
                var renderLabels4 = labels4 && labels4.length ? labels4 : ['Aucune donnée'];
                var renderValues4 = values4 && values4.length ? values4 : [0];
                renderChartById('chartConsommationsPharmacie', { type: 'bar', data: { labels: renderLabels4, datasets: [{ label: 'Montant consommé (FCFA)', data: renderValues4, backgroundColor: 'rgba(23,162,184,0.8)', borderColor: 'rgba(23,162,184,1)', borderWidth: 1 }] }, options: { responsive:true, maintainAspectRatio:false, scales:{ y:{ beginAtZero:true, suggestedMax: (Number.isFinite(max4) && max4 > 0) ? undefined : 1 } } } });
            }

            // Graphique des garanties par produit pharmacie
            var garantiesPharmacieScript = document.getElementById('json-garanties-pharmacie');
            var garantiesPharmacie = [];
            if (garantiesPharmacieScript && garantiesPharmacieScript.textContent) {
                try { garantiesPharmacie = JSON.parse(garantiesPharmacieScript.textContent); } catch(e) { garantiesPharmacie = []; }
            }
            var labels5 = garantiesPharmacie.map(function(it){ return (it.libprod || '') + ' - ' + (it.libtypgar || ''); });
            var values5 = garantiesPharmacie.map(function(it){ return Number(it.montant_total || 0); });
            var ctx5 = document.getElementById('chartGarantiesPharmacie');
            if (ctx5){
                var renderLabels5 = labels5 && labels5.length ? labels5 : ['Aucune donnée'];
                var renderValues5 = values5 && values5.length ? values5 : [0];
                renderChartById('chartGarantiesPharmacie', { type: 'pie', data: { labels: renderLabels5, datasets: [{ label: 'Garanties pharmacie', data: renderValues5, backgroundColor: 'rgba(231,76,60,0.8)', borderColor: 'rgba(231,76,60,1)', borderWidth: 1 }] }, options: { responsive:true, maintainAspectRatio:false, scales:{ y:{ beginAtZero:true, suggestedMax: (Number.isFinite(max5) && max5 > 0) ? undefined : 1 } } } });
            }

            // Graphique pathologies des assurés principaux (bar: nombre de pathologies par type)
            var apScript = document.getElementById('json-pathologies-assure-principal');
            var apRows = [];
            if (apScript && apScript.textContent){
                try { apRows = JSON.parse(apScript.textContent); } catch(e){ apRows = []; }
            }
            var apLabels = apRows.map(function(it){ return it.libtypat || ''; });
            var apValues = apRows.map(function(it){ return Number(it.nombre_pathologies || 0); });
            var ctxAP = document.getElementById('chartPathologiesAssuresPrincipaux');
            if (ctxAP){
                var rLabelsAP = apLabels && apLabels.length ? apLabels : ['Aucune donnée'];
                var rValuesAP = apValues && apValues.length ? apValues : [0];
                renderChartById('chartPathologiesAssuresPrincipaux', {
                    type: 'bar',
                    data: { labels: rLabelsAP, datasets: [{ label: "Pathologies (assurés principaux)", data: rValuesAP, backgroundColor: 'rgba(52,152,219,0.8)', borderColor: 'rgba(52,152,219,1)', borderWidth: 1 }] },
                    options: { responsive:true, maintainAspectRatio:false, scales:{ y:{ beginAtZero:true } } }
                });
            }

            // Graphique pathologies des bénéficiaires (bar: libfiliation - type -> nombre de pathologies)
            var pbScript = document.getElementById('json-pathologies-beneficiaire');
            var pbRows = [];
            if (pbScript && pbScript.textContent){
                try { pbRows = JSON.parse(pbScript.textContent); } catch(e){ pbRows = []; }
            }
            // Limiter pour lisibilité
            if (Array.isArray(pbRows) && pbRows.length > 60) { pbRows = pbRows.slice(0, 60); }
            var pbLabels = pbRows.map(function(it){ return (it.libfiliation || '') + ' - ' + (it.libtypat || ''); });
            var pbValues = pbRows.map(function(it){ return Number(it.nombre_pathologies || 0); });
            var ctxPB = document.getElementById('chartPathologiesBeneficiaires');
            if (ctxPB){
                var rLabelsPB = pbLabels && pbLabels.length ? pbLabels : ['Aucune donnée'];
                var rValuesPB = pbValues && pbValues.length ? pbValues : [0];
                renderChartById('chartPathologiesBeneficiaires', {
                    type: 'bar',
                    data: { labels: rLabelsPB, datasets: [{ label: "Pathologies (bénéficiaires)", data: rValuesPB, backgroundColor: 'rgba(243,156,18,0.8)', borderColor: 'rgba(243,156,18,1)', borderWidth: 1 }] },
                    options: { responsive:true, maintainAspectRatio:false, scales:{ y:{ beginAtZero:true } } }
                });
            }

            // Graphique des garanties par produit
            var garantiesScript = document.getElementById('json-garanties');
            var garanties = [];
            if (garantiesScript && garantiesScript.textContent) {
                try { garanties = JSON.parse(garantiesScript.textContent); } catch(e) { garanties = []; }
            }

            // Regrouper les garanties par filiation similaire
            var garantiesGrouped = {};
            garanties.forEach(function(it) {
                var libprod = it.libprod || '';
                var libtypgar = it.libtypgar || '';
                var montant = Number(it.montant_total || 0);

                // Créer une clé de regroupement basée sur la similarité des noms
                var key = libprod;

                // Si le libtypgar contient des mots similaires, les regrouper
                if (libtypgar.toLowerCase().indexOf('hospitalisation') !== -1 || libtypgar.toLowerCase().indexOf('hosp') !== -1) {
                    key += ' - Hospitalisation';
                } else if (libtypgar.toLowerCase().indexOf('consultation') !== -1 || libtypgar.toLowerCase().indexOf('consult') !== -1) {
                    key += ' - Consultation';
                } else if (libtypgar.toLowerCase().indexOf('pharmacie') !== -1 || libtypgar.toLowerCase().indexOf('medicament') !== -1) {
                    key += ' - Pharmacie';
                } else if (libtypgar.toLowerCase().indexOf('analyse') !== -1 || libtypgar.toLowerCase().indexOf('laboratoire') !== -1) {
                    key += ' - Analyses';
                } else if (libtypgar.toLowerCase().indexOf('chirurgie') !== -1 || libtypgar.toLowerCase().indexOf('operation') !== -1) {
                    key += ' - Chirurgie';
                } else if (libtypgar.toLowerCase().indexOf('dentaire') !== -1 || libtypgar.toLowerCase().indexOf('dent') !== -1) {
                    key += ' - Soins dentaires';
                } else if (libtypgar.toLowerCase().indexOf('optique') !== -1 || libtypgar.toLowerCase().indexOf('lunette') !== -1) {
                    key += ' - Optique';
                } else {
                    key += ' - ' + libtypgar;
                }

                if (garantiesGrouped[key]) {
                    garantiesGrouped[key] += montant;
                } else {
                    garantiesGrouped[key] = montant;
                }
            });

            var labels6 = Object.keys(garantiesGrouped);
            var values6 = Object.values(garantiesGrouped);

            var ctx6 = document.getElementById('chartGaranties');
            if (ctx6){
                var renderLabels6 = labels6 && labels6.length ? labels6 : ['Aucune donnée'];
                var renderValues6 = values6 && values6.length ? values6 : [0];
                var colors6 = renderLabels6.map(function(_, i) { return 'hsl(' + ((i * 137.5) % 360) + ', 70%, 60%)'; });
                var total6 = renderValues6.reduce(function(sum, val) { return sum + val; }, 0);

                // Créer un conteneur pour les pourcentages au-dessus du graphique
                var chartContainer = document.getElementById('chartGaranties').parentElement;
                var percentageContainer = document.createElement('div');
                percentageContainer.className = 'mb-2 text-center';
                percentageContainer.style.cssText = 'font-size: 14px; font-weight: bold; color: #2c3e50;';

                // Calculer et afficher les pourcentages
                var percentages = renderValues6.map(function(value, index) {
                    var percentage = total6 > 0 ? ((value / total6) * 100).toFixed(1) : 0;
                    return renderLabels6[index] + ': ' + percentage + '%';
                });

                percentageContainer.innerHTML = percentages.join(' | ');
                chartContainer.insertBefore(percentageContainer, document.getElementById('chartGaranties'));

                renderChartById('chartGaranties', {
                    type: 'pie',
                    data: {
                        labels: renderLabels6,
                        datasets: [{
                            label: 'Garanties',
                            data: renderValues6,
                            backgroundColor: colors6,
                            borderColor: '#ffffff',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'right', align: 'start' },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        var value = context.parsed;
                                        var percentage = total6 > 0 ? ((value / total6) * 100).toFixed(1) : 0;
                                        return context.label + ': ' + value.toLocaleString() + ' FCFA (' + percentage + '%)';
                                    }
                                }
                            }
                        }
                    }
                });
            }




        } catch(e) { console.error('initEtatClientCharts error', e); }
    });
};
// Exécuter au chargement initial
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function(){ try { window.initEtatClientCharts && window.initEtatClientCharts(); } catch(e){} });
} else {
    try { window.initEtatClientCharts && window.initEtatClientCharts(); } catch(e){}
}

// Fallback pagination handler if not provided by parent
if (typeof window.changeApercuPage !== 'function') {
    window.changeApercuPage = function(section, page){
        var params = document.getElementById('apercu-params');
        if (!params) return;
        var body = {
            client_id: params.getAttribute('data-client-id'),
            date_debut: params.getAttribute('data-date-debut'),
            date_fin: params.getAttribute('data-date-fin')
        };
        body['page_' + section] = page;
        var getToken = function(){
            var meta = document.querySelector('meta[name="csrf-token"]');
            if (meta) return meta.getAttribute('content');
            var hid = document.querySelector('input[name="_token"]');
            return hid ? hid.value : '';
        };
        fetch('{{ route('etat_client.apercu') }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': getToken() },
            body: JSON.stringify(body)
        }).then(function(r){ return r.text(); })
        .then(function(html){ var c = document.getElementById('contenuApercu'); if (c) { c.innerHTML = html; } try { window.initEtatClientCharts && window.initEtatClientCharts(); } catch(e){} })
        .catch(function(){});
    };
}
</script>

<!-- Rendu classique et direct des graphiques par ID -->
<script>
document.addEventListener('DOMContentLoaded', function(){
    try {
        if (!window.Chart) return;

        function safeParseJsonById(jsonId){
            var el = document.getElementById(jsonId);
            if (!el || !el.textContent) return [];
            try { return JSON.parse(el.textContent); } catch(e){ return []; }
        }

        function renderSimpleBar(canvasId, labels, values, label, bg, border){
            var canvas = document.getElementById(canvasId);
            if (!canvas) return;
            try {
                if (typeof Chart.getChart === 'function'){
                    var existing = Chart.getChart(canvas);
                    if (existing) existing.destroy();
                }
            } catch(_){}
            var renderLabels = labels && labels.length ? labels : ['Aucune donnée'];
            var renderValues = values && values.length ? values : [0];
            new Chart(canvas, {
                type: 'bar',
                data: { labels: renderLabels, datasets: [{ label: label, data: renderValues, backgroundColor: bg, borderColor: border, borderWidth: 1 }] },
                options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
            });
        }

        function renderSimplePie(canvasId, labels, values, label){
            var canvas = document.getElementById(canvasId);
            if (!canvas) return;
            try {
                if (typeof Chart.getChart === 'function'){
                    var existing = Chart.getChart(canvas);
                    if (existing) existing.destroy();
                }
            } catch(_){}
            var renderLabels = labels && labels.length ? labels : ['Aucune donnée'];
            var renderValues = values && values.length ? values : [0];
            var bgColors = renderLabels.map(function(_, i){ return 'hsl(' + ((i * 137.5) % 360) + ',70%,60%)'; });
            new Chart(canvas, {
                type: 'pie',
                data: { labels: renderLabels, datasets: [{ label: label, data: renderValues, backgroundColor: bgColors, borderColor: '#ffffff', borderWidth: 1 }] },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'right', align: 'start' } } }
            });
        }

        // Consommations par famille par produit
        (function(){
            var rows = safeParseJsonById('json-consommations');
            var labels = rows.map(function(it){ return (it.libfiliation || '') + ' - ' + (it.libprod || ''); });
            var values = rows.map(function(it){ return Number(it.nombre_consommations || 0); });
            renderSimpleBar('chartConsommations', labels, values, 'Consommations', 'rgba(231,76,60,0.8)', 'rgba(231,76,60,1)');
        })();

        // Consommations pharmacie (groupées par filiation)
        (function(){
            var rows = safeParseJsonById('json-consommations-pharmacie') || [];
            var map = {};
            for (var i = 0; i < rows.length; i++){
                var it = rows[i] || {};
                var key = (it.libfiliation || '');
                var val = Number(it.montant_total || 0);
                if (!Number.isFinite(val)) val = 0;
                map[key] = (map[key] || 0) + val;
            }
            var labels = Object.keys(map);
            var values = labels.map(function(k){ return map[k]; });
            renderSimpleBar('chartConsommationsPharmacie', labels, values, 'Montant consommé (FCFA)', 'rgba(23,162,184,0.8)', 'rgba(23,162,184,1)');
        })();

        // Garanties (pie par produit) - rendu sous chaque tableau produit
        (function(){
            var rows = safeParseJsonById('json-garanties');
            // Construire un map produit -> { libtypgar: montant }
            var byProduct = {};
            for (var i = 0; i < rows.length; i++){
                var it = rows[i] || {};
                var prod = it.libprod || 'Produit';
                var gar = it.libtypgar || 'Autre';
                var amt = Number(it.montant_total || 0);
                if (!Number.isFinite(amt)) amt = 0;
                byProduct[prod] = byProduct[prod] || {};
                byProduct[prod][gar] = (byProduct[prod][gar] || 0) + amt;
            }

            // Pour chaque canvas spécifique inséré près du tableau, dessiner le pie du produit correspondant
            var productCharts = document.querySelectorAll('[id^="chartGaranties_"]');
            if (!productCharts || !productCharts.length) return;

            function slugifyForMatch(str){
                try {
                    return (str || '')
                        .toString()
                        .normalize('NFD')
                        .replace(/\p{Diacritic}+/gu, '')
                        .toLowerCase()
                        .trim()
                        .replace(/[^a-z0-9\s-]/g, '')
                        .replace(/\s+/g, '-')
                        .replace(/-+/g, '-');
                } catch(_) {
                    // Fallback simple
                    return (str || '').toString().toLowerCase().trim().replace(/\s+/g, '-');
                }
            }

            for (var j = 0; j < productCharts.length; j++){
                var canvas = productCharts[j];
                var id = canvas.id || '';
                // Le suffixe de l'ID est déjà slugifié côté Blade via Str::slug
                var idSlug = id.replace(/^chartGaranties_/, '');
                // Chercher la clé produit correspondant le mieux en slugifiant les clés JS
                var keys = Object.keys(byProduct);
                var matchKey = keys.find(function(k){ return slugifyForMatch(k) === idSlug; })
                              || keys.find(function(k){ return k && k.toLowerCase() === idSlug.toLowerCase(); })
                              || keys.find(function(k){ return (k||'').indexOf(idSlug) !== -1; });
                var gmap = byProduct[matchKey] || {};
                var glabels = Object.keys(gmap);
                var gvalues = glabels.map(function(k){ return gmap[k]; });
                renderSimplePie(id, glabels, gvalues, 'Garanties');
            }
        })();

        // Pathologies des assurés principaux (fallback simple)
        (function(){
            var rows = safeParseJsonById('json-pathologies-assure-principal');
            var labels = rows.map(function(it){ return it.libtypat || ''; });
            var values = rows.map(function(it){ return Number(it.nombre_pathologies || 0); });
            renderSimpleBar('chartPathologiesAssuresPrincipaux', labels, values, "Pathologies (assurés principaux)", 'rgba(52,152,219,0.8)', 'rgba(52,152,219,1)');
        })();

        // Pathologies des bénéficiaires (fallback simple)
        (function(){
            var rows = safeParseJsonById('json-pathologies-beneficiaire') || [];
            if (rows.length > 60) rows = rows.slice(0,60);
            var labels = rows.map(function(it){ return (it.libtypat || ''); });
            var values = rows.map(function(it){ return Number(it.nombre_pathologies || 0); });
            renderSimpleBar('chartPathologiesBeneficiaires', labels, values, "Pathologies (bénéficiaires)", 'rgba(243,156,18,0.8)', 'rgba(243,156,18,1)');
        })();

    } catch(e) {
        console.error('classic charts render error', e);
    }
});
</script>

