<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />

  <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
  <meta http-equiv="Pragma" content="no-cache" />
  <meta http-equiv="Expires" content="0" />
  <title>SOGEMAD AI Assistant</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

    :root {
      --sogemad-red: #E31E24;
      --sogemad-light-blue: #0077C8;
      --sogemad-cyan: #00B4D8;
      --accent: #E31E24;
      --bg-main: #ffffff;
      --bg-secondary: #F8FAFB;
      --user-bubble: linear-gradient(135deg, #E31E24 0%, #C41E24 100%);
      --bot-bubble: #F5F7FA;
      --shadow-sm: 0 1px 3px rgba(227, 30, 36, 0.08);
      --shadow-md: 0 4px 12px rgba(0, 59, 115, 0.12);
      --shadow-lg: 0 8px 24px rgba(0, 59, 115, 0.15);
      --text-primary: #003B73;
      --text-secondary: #5A6C7D;
      --text-muted: #8D9BA8;
      --border-color: #E0E7EF;
      --header-bg: linear-gradient(135deg, #003B73 0%, #0077C8 100%);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;
      background: var(--bg-secondary);
      min-height: 100vh;
      padding: 0;
      margin: 0;
      color: var(--text-primary);
      line-height: 1.6;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }

    .container {
      max-width: 100%;
      margin: 0 auto;
      background: var(--bg-main);
      overflow: hidden;
      display: flex;
      flex-direction: column;
      height: 100vh;
      border: none;
    }

    .header {
      background: var(--header-bg);
      color: white;
      padding: 20px 28px;
      border-bottom: 3px solid var(--sogemad-red);
      display: flex;
      align-items: center;
      gap: 16px;
      box-shadow: 0 4px 16px rgba(0, 59, 115, 0.15);
    }

    .header h1 {
      font-size: 20px;
      font-weight: 600;
      margin: 0;
      letter-spacing: -0.3px;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .header h1 img {
      filter: drop-shadow(0 2px 8px rgba(255, 255, 255, 0.3));
    }

    .header p {
      font-size: 13px;
      opacity: 0.95;
      font-weight: 400;
      margin-left: 6px;
      color: rgba(255, 255, 255, 0.9);
    }

    #chat {
      flex: 1;
      overflow-y: auto;
      padding: 32px 28px;
      background: var(--bg-main);
      scroll-behavior: smooth;
    }

    #chat::-webkit-scrollbar {
      width: 8px;
    }

    #chat::-webkit-scrollbar-track {
      background: transparent;
    }

    #chat::-webkit-scrollbar-thumb {
      background: rgba(0,0,0,0.1);
      border-radius: 4px;
    }

    #chat::-webkit-scrollbar-thumb:hover {
      background: rgba(0,0,0,0.2);
    }

    .thread-item {
      display: flex;
      gap: 14px;
      margin-bottom: 28px;
      animation: fadeInUp 0.36s cubic-bezier(.2,.9,.2,1);
      align-items: flex-start;
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(10px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .avatar {
      width: 40px;
      height: 40px;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 600;
      font-size: 18px;
      flex-shrink: 0;
      transition: all 0.3s ease;
    }

    .avatar:hover {
      transform: scale(1.05);
    }

    .avatar.user {
      background: linear-gradient(135deg, #E31E24 0%, #C41E24 100%);
      color: white;
      box-shadow: 0 6px 16px rgba(227, 30, 36, 0.4);
    }

    .avatar.bot {
      background: linear-gradient(135deg, #0077C8 0%, #00B4D8 100%);
      color: white;
      box-shadow: 0 6px 16px rgba(0, 119, 200, 0.4);
    }

    .message-container {
      flex: 1;
      min-width: 0;
    }

    .bubble {
      padding: 16px 20px;
      border-radius: 16px;
      max-width: 80%;
      word-wrap: break-word;
      position: relative;
      animation: slideIn 0.3s ease-out;
      border: none;
      font-size: 15px;
      line-height: 1.6;
    }

    @keyframes slideIn {
      from {
        opacity: 0;
        transform: translateX(-10px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    .bubble.user {
      background: var(--user-bubble);
      color: white;
      margin-left: auto;
      box-shadow: 0 4px 16px rgba(227, 30, 36, 0.3);
      border: none;
      border-bottom-right-radius: 4px;
    }

    .bubble.bot {
      background: var(--bot-bubble);
      color: var(--text-primary);
      border: 1px solid var(--border-color);
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
      border-bottom-left-radius: 4px;
    }

    .bubble.bot .typing-indicator {
      display: flex;
      gap: 5px;
      padding: 10px 0;
      align-items: center;
      justify-content: flex-start;
    }

    .bubble.bot .typing-indicator span {
      width: 9px;
      height: 9px;
      border-radius: 50%;
      background: linear-gradient(135deg, #0077C8 0%, #00B4D8 100%);
      animation: chatgpt-typing 1.4s ease-in-out infinite;
      opacity: 0.7;
      box-shadow: 0 2px 4px rgba(0, 119, 200, 0.3);
    }

    .bubble.bot .typing-indicator span:nth-child(1) {
      animation-delay: 0s;
    }

    .bubble.bot .typing-indicator span:nth-child(2) {
      animation-delay: 0.2s;
    }

    .bubble.bot .typing-indicator span:nth-child(3) {
      animation-delay: 0.4s;
    }

    @keyframes chatgpt-typing {
      0%, 60%, 100% {
        transform: translateY(0) scale(1);
        opacity: 0.5;
      }
      30% {
        transform: translateY(-8px) scale(1.05);
        opacity: 1;
      }
    }

    .bubble-content {
      font-size: 15px;
      line-height: 1.7;
      color: var(--text-primary);
      word-break: break-word;
    }

    .bubble.user .bubble-content {
      color: white;
    }

    .bubble-content.typing {
      color: var(--text-muted);
      font-style: italic;
    }

    .meta {
      font-size: 11px;
      color: var(--text-muted);
      margin-top: 10px;
      font-weight: 500;
      opacity: 0.8;
    }

    .result-card {
      background: var(--bg-main);
      border-radius: 12px;
      padding: 20px;
      margin-top: 12px;
      box-shadow: var(--shadow-sm);
      border-left: 4px solid var(--sogemad-light-blue);
      border-top: 1px solid var(--border-color);
      border-right: 1px solid var(--border-color);
      border-bottom: 1px solid var(--border-color);
      animation: fadeIn 0.2s ease-out;
      transition: all 0.3s ease;
    }
    .result-card:hover {
      box-shadow: var(--shadow-md);
      border-left-color: var(--sogemad-red);
      transform: translateX(4px);
    }

    .results-list { margin-top:12px; color:var(--text-secondary); font-size:14px; }
    .results-list > div { padding:8px 0; border-bottom: 1px dashed rgba(11,95,255,0.03); }
    .results-list > div:last-child { border-bottom: none; }
    .results-list a { color: var(--sogemad-light-blue); text-decoration: none; font-weight:600; transition: color 0.2s ease; }
    .results-list a:hover { color: var(--sogemad-red); }
    .results-info { margin-top:8px; color:var(--text-muted); font-size:13px; }
    .more-btn {
      background: linear-gradient(135deg, #0077C8 0%, #00B4D8 100%);
      color: white;
      border: none;
      padding: 10px 16px;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 600;
      transition: all 0.3s ease;
      box-shadow: 0 2px 8px rgba(0, 119, 200, 0.25);
    }
    .more-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0, 119, 200, 0.35);
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(5px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    table.result-table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
      font-size: 14px;
      overflow: hidden;
      border-radius: 12px;
    }

    table.result-table thead {
      background: linear-gradient(135deg, #003B73 0%, #0077C8 100%);
      color: white;
    }

    table.result-table th {
      padding: 14px 16px;
      text-align: left;
      font-weight: 600;
      font-size: 13px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    table.result-table tbody tr {
      background: white;
      transition: background 0.2s ease;
    }

    table.result-table tbody tr:hover {
      background: #f7fafc;
    }

    table.result-table tbody tr:not(:last-child) {
      border-bottom: 1px solid var(--border-color);
    }

    table.result-table td {
      padding: 12px 16px;
      color: var(--text-secondary);
    }

    .badge {
      display: inline-flex;
      align-items: center;
      padding: 6px 14px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin-top: 12px;
      box-shadow: var(--shadow-sm);
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0%, 100% {
        opacity: 1;
      }
      50% {
        opacity: 0.8;
      }
    }

    .badge.ok {
      background: var(--success-gradient);
      color: white;
    }

    .badge.warn {
      background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
      color: white;
    }

    .composer {
      display: flex;
      gap: 12px;
      padding: 16px 24px;
      background: var(--bg-main);
      border-top: 1px solid var(--border-color);
      align-items: flex-end;
    }

    textarea {
      flex: 1;
      min-height: 52px;
      max-height: 180px;
      padding: 12px 16px;
      border-radius: 12px;
      border: 1px solid var(--border-color);
      resize: none;
      font-family: inherit;
      font-size: 15px;
      color: var(--text-primary);
      background: var(--bg-main);
      transition: border-color 0.2s ease;
      line-height: 1.5;
    }

    textarea:focus {
      outline: none;
      border-color: var(--sogemad-light-blue);
      background: var(--bg-main);
      box-shadow: 0 0 0 3px rgba(0, 119, 200, 0.1);
    }

    textarea::placeholder {
      color: var(--text-muted);
    }

    button#send {
      background: linear-gradient(135deg, #E31E24 0%, #C41E24 100%);
      color: white;
      border: none;
      padding: 12px 24px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 600;
      font-size: 14px;
      transition: all 0.3s ease;
      min-width: 100px;
      box-shadow: 0 4px 16px rgba(227, 30, 36, 0.3);
    }
    button#send:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(227, 30, 36, 0.4);
    }

    /* Boutons icônes compacts pour laisser plus de place au textarea */

    .icon-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 40px;
      height: 40px;
      border-radius: 8px;
      border: none;
      background: transparent;
      cursor: pointer;
      transition: background 0.2s ease;
      color: var(--text-secondary);
      padding: 6px;
    }

    .icon-btn:hover {
      background: rgba(0, 119, 200, 0.08);
      color: var(--sogemad-light-blue);
    }

    .icon-btn:active { transform: translateY(0); }

    .icon-btn svg { width:18px; height:18px; display:block; }

    /* Quick menu styles (JS controls display) */
    #quick-menu {
      position: fixed;
      background: var(--bg-main);
      border: 1px solid var(--border-color);
      border-radius: 8px;
      box-shadow: var(--shadow-md);
      padding: 8px;
      width: 320px;
      z-index: 9999;
      display: none;
    }
    .action-item {
      display: block;
      width: 100%;
      text-align: left;
      padding: 10px;
      border-radius: 6px;
      border: none;
      background: transparent;
      cursor: pointer;
      color: var(--text-primary);
      font-weight: 500;
      font-size: 14px;
      transition: background 0.2s ease;
    }
    .action-item:hover {
      background: var(--bg-secondary);
    }

    /* Rendre le champ de saisie plus large en limitant l'espace des contrôles */
    .composer > textarea { flex: 1 1 auto; min-width: 200px; }
    .composer .controls { display:flex; gap:8px; align-items:center; }

    /* Styles pour le panneau d'historique plus lisible */
    #history-panel strong { color: var(--sogemad-blue); font-weight: 700; }
    #history-list div:hover { background: var(--bg-secondary); }

    /* Positionnement amélioré : top-right pour éviter de recouvrir la zone de saisie */
    #history-panel {
      position: fixed;
      right: 20px;
      top: 80px;
      bottom: auto !important;
      width: 320px;
      max-height: 60vh;
      opacity: 0;
      transform: translateY(-4px);
      pointer-events: none;
      transition: opacity 0.2s ease, transform 0.2s ease;
      background: var(--bg-main);
      border: 1px solid var(--border-color);
      border-radius: 8px;
      box-shadow: var(--shadow-md);
      padding: 12px;
    }

    #history-panel.show {
      opacity: 1;
      transform: translateY(0);
      pointer-events: auto;
    }

    /* Responsive adjustment: smaller and full-width on small screens */
    @media (max-width: 768px) {
      #history-panel { right: 12px; left: 12px; top: 72px; width: auto; max-height: 50vh; }
    }

    button#send:hover {
      transform: translateY(-2px);
      box-shadow: var(--shadow-lg);
    }

    button#send:active {
      transform: translateY(0);
    }

    button#send:disabled {
      opacity: 0.6;
      cursor: not-allowed;
      transform: none;
    }

    .empty-state {
      text-align: center;
      padding: 40px 20px;
      color: var(--text-muted);
      font-size: 14px;
    }

    @media (max-width: 768px) {
      .container {
        height: 100vh;
        border-radius: 0;
        margin: 0;
      }

      body {
        padding: 0;
      }

      .header {
        padding: 20px;
      }

      .header h1 {
        font-size: 22px;
      }

      #chat {
        padding: 16px;
      }

      .bubble {
        max-width: 90%;
        padding: 14px 18px;
      }

      .composer {
        padding: 16px;
      }
    }

    /* Animation pour le texte qui apparaît progressivement */
    .typing-text {
      display: inline-block;
    }

    .typing-text::after {
      content: '▊';
      animation: blink 1s infinite;
      color: var(--text-primary);
      margin-left: 2px;
    }

    @keyframes blink {
      0%, 50% {
        opacity: 1;
      }
      51%, 100% {
        opacity: 0;
      }
    }

    /* Styles pour boutons PDF supprimés (inutile) */
  </style>
  <!-- jsPDF et jspdf-autotable pour générer les PDFs -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>
  <!-- Markdown renderer + sanitizer (safe rendering like ChatGPT) -->
  <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/dompurify@2.4.0/dist/purify.min.js"></script>
</head>

<body>
  <div class="container">
    <div class="header">
      <h1>  <img src="assets/images/test/logo2026.png" alt="" width="200"> </h1>
      <p>Assistant intelligent pour vos questions sur les données SOGEMAD</p>

    </div>

  <div id="chat"></div>

    <div class="composer">
      <!-- <input type="file" id="file-input" accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel" style="display:none" /> -->
      <textarea id="message" placeholder="Posez votre question " rows="1"></textarea>
    <div class="controls" style="display:flex; gap:8px; align-items:center;">
      <!-- Bouton joindre un fichier supprimé -->
      <!-- <span id="file-name" ...></span> et <input id="user-email" ...> supprimés avec le bouton fichier -->

      <!-- Quick actions dropdown -->
      <div style="position:relative;">
        <!-- <button id="quick-actions" class="icon-btn" title="Actions rapides" aria-label="Actions rapides">⚡</button> -->
        <div id="quick-menu" style="display:none; position:fixed; background:white; border:1px solid rgba(0,0,0,0.06); border-radius:8px; box-shadow:var(--shadow-md); padding:8px; width:300px; z-index:9999;">
          <div style="font-weight:600; margin-bottom:6px;">Actions rapides</div>
          <button class="action-item" data-action="multi_providers" style="display:block; width:100%; text-align:left; padding:8px; border:none; background:transparent; cursor:pointer;">Bénéficiaires ayant consulté plusieurs prestataires (7 jours)</button>
          <button class="action-item" data-action="top_prestataires" style="display:block; width:100%; text-align:left; padding:8px; border:none; background:transparent; cursor:pointer;">Top prestataires (30 jours)</button>
          <button class="action-item" data-action="consommation_trop" style="display:block; width:100%; text-align:left; padding:8px; border:none; background:transparent; cursor:pointer;">Consommation élevée &gt; 100000 (30 jours)</button>
          <button class="action-item" data-action="bons_annules" style="display:block; width:100%; text-align:left; padding:8px; border:none; background:transparent; cursor:pointer;">Bons annulés (30 jours)</button>
          <button class="action-item" data-action="cheques_par_banque" style="display:block; width:100%; text-align:left; padding:8px; border:none; background:transparent; cursor:pointer;">Chèques par banque (30 jours)</button>
          <button class="action-item" data-action="siege_sessions" style="display:block; width:100%; text-align:left; padding:8px; border:none; background:transparent; cursor:pointer;">Sessions siège (30 jours)</button>
          <hr style="border:none;border-top:1px solid rgba(0,0,0,0.04); margin:8px 0;" />
          <div style="font-weight:600; margin-bottom:6px;">Nouvelles actions</div>
          <button class="action-item" data-action="assures/over_plafond" style="display:block; width:100%; text-align:left; padding:8px; border:none; background:transparent; cursor:pointer;">Assurés >80% plafond (ce mois)</button>
          <button class="action-item" data-action="assures/consultations_threshold" style="display:block; width:100%; text-align:left; padding:8px; border:none; background:transparent; cursor:pointer;">Assurés >3 consultations en 7 jours</button>
          <button class="action-item" data-action="assures/avg_per_bon_above_network" style="display:block; width:100%; text-align:left; padding:8px; border:none; background:transparent; cursor:pointer;">Assurés moyenne/bon au-dessus du réseau (mois)</button>
          <button class="action-item" data-action="abuse/multi_prestataires_hours" style="display:block; width:100%; text-align:left; padding:8px; border:none; background:transparent; cursor:pointer;">Assurés 3+ prestataires en 48h</button>
          <button class="action-item" data-action="abuse/multi_clinics_week" style="display:block; width:100%; text-align:left; padding:8px; border:none; background:transparent; cursor:pointer;">Assurés plusieurs cliniques la même semaine</button>
          <button class="action-item" data-action="abuse/repeated_medication" style="display:block; width:100%; text-align:left; padding:8px; border:none; background:transparent; cursor:pointer;">Assurés mêmes médicaments répétés</button>
        </div>
      </div>

      <button id="reset" class="icon-btn" title="Réinitialiser la conversation" aria-label="Réinitialiser" type="button" style="display:inline-flex;align-items:center;justify-content:center;">
        🔄
      </button>


      <button id="faq" class="icon-btn" title="FAQ / Questions fréquentes" aria-label="FAQ" type="button" style="display:inline-flex;align-items:center;justify-content:center;">
        <!-- Icon: help/faq -->
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="width:20px;height:20px;"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.6"/><path d="M12 16h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M12 12a2 2 0 10-2-2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
      </button>
      <button id="send">Envoyer</button>
      <!-- Modale FAQ -->
<div id="faq-modal" style="display:none; position:fixed; left:0; top:0; width:100vw; height:100vh; background:rgba(0,0,0,0.18); z-index:10000; align-items:center; justify-content:center;">
        <div style="background:white; border-radius:16px; max-width:520px; width:90vw; margin:auto; box-shadow:0 8px 32px rgba(2,6,23,0.18); padding:32px 24px 24px 24px; position:relative; max-height:80vh; overflow-y:auto; display:flex; flex-direction:column; gap:8px;">
          <button id="close-faq" class="icon-btn" style="position:absolute; top:12px; right:12px; background:rgba(11,95,255,0.06);"><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
          <h2 style="margin-top:0; color:#0B5FFF; font-size:20px;">FAQ – Exemples de questions</h2>
          <ul style="margin:18px 0 0 0; padding:0 0 0 18px; color:#222; font-size:15px; line-height:1.7; max-height:55vh; overflow-y:auto; padding-right:6px;">
            <li>Quels bénéficiaires ont consulté plusieurs prestataires différents cette semaine ?</li>
            <li>Quels assurés ont dépassé 80% de leur plafond ce mois-ci ?</li>
            <li>Quels assurés ont eu plus de 3 consultations en 7 jours ?</li>
            <li>Quels assurés ont une moyenne par bon supérieure à la moyenne réseau ?</li>
            <li>Quels assurés ont consulté au moins 3 prestataires en 48h ?</li>
            <li>Quels assurés ont consulté plusieurs cliniques pendant la même semaine ?</li>
            <li>Quels assurés ont reçu le même médicament plusieurs fois ?</li>
            <li>Quels sont les prestataires les plus consultés (top 10) ?</li>
            <li>Quels assurés ont une consommation totale &gt; 100000 ce mois ?</li>
            <li>Quels bons ont été annulés et pour quel motif ?</li>
            <li>Combien de chèques ont été émis par banque (récapitulatif) ?</li>
            <li>Quelles sessions ont été ouvertes au siège et par quels utilisateurs ?</li>
            <li>Comment réinitialiser la conversation et repartir de zéro ?</li>
            <li>Peux-tu utiliser directement mes dates en français (ex: du 01 février 2018 au 28 février 2018) ?</li>
            <li>Affiche l'historique des conversations et permets-moi de l'effacer.</li>
            <li>Ajouter médecin / insérer médecin / importer médecin</li>
            <li>Pharmacie de garde ouverte aujourd'hui</li>
            <li>Liste des hôpitaux par région</li>
            <li>Quels sont les prestataires avec le plus de bons annulés ?</li>
            <li>Quels sont les médicaments les plus prescrits ce mois-ci ?</li>
            <li>Médicaments les plus vendus en pharmacie par période</li>
            <li>Médicaments les plus utilisés par assurés par période</li>
            <li>Prestataires ayant prescrit LERIN du 01 février 2018 au 28 février 2018 (dates texte reconnues)</li>
            <li>Enfants ayant utilisé LERIN par prestataire par période</li>
            <li>Bons annulés par prestataires par période</li>
            <li>État de consommation par famille en pharmacie par période</li>
            <li>État de consommation par famille en consultation par période</li>
            <li>État de consommation en prises en charge (dentaire, optique, maternité, rééducation)</li>
            <li>Enfants ayant effectué une consultation prénatale par période</li>
            <li>Centres éditant les bons les nuits (00:00-06:00 et 20:00-23:59)</li>
            <li>Gros consommateurs en pharmacie par montant (familles ayant consommé ≥ montant défini)</li>
            <li>Gros consommateurs en pharmacie sans pathologie déclarée (familles n'ayant pas déclaré de pathologie)</li>
            <li>Bonjour / Salut (salutation robotique)</li>
            <li>Vous pouvez aussi poser des questions libres sur les données SOGEMAD.</li>
          </ul>
          <div style="margin-top:18px; color:#666; font-size:13px;">Vous pouvez aussi poser des questions libres sur les données SOGEMAD.<br>Essayez d'être précis pour de meilleurs résultats.</div>
        </div>
      </div>
      <!-- La logique JS du bouton FAQ est déplacée dans le <script> à la fin du body pour garantir l'exécution après le chargement du DOM -->
    <script>
    // Logique FAQ : doit être après le DOM
    document.addEventListener('DOMContentLoaded', function() {
      const faqBtn = document.getElementById('faq');
      const faqModal = document.getElementById('faq-modal');
      const closeFaq = document.getElementById('close-faq');
      if (faqBtn && faqModal && closeFaq) {
        faqBtn.addEventListener('click', () => { faqModal.style.display = 'flex'; });
        closeFaq.addEventListener('click', () => { faqModal.style.display = 'none'; });
        faqModal.addEventListener('click', (e) => { if (e.target === faqModal) faqModal.style.display = 'none'; });
      }
    });
    </script>
    </div>
    </div>
  </div>

  <!-- Panneau d'historique (initialement caché) -->
  <div id="history-panel" style="display:none; position:fixed; right:20px; bottom:100px; width:360px; max-height:60vh; overflow:auto; background:white; border-radius:12px; box-shadow:0 8px 24px rgba(0,0,0,0.12); padding:12px; z-index:9999;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
      <strong>Historique des conversations</strong>
      <div style="display:flex; gap:6px; align-items:center;">
        <button id="clear-history" class="icon-btn" title="Effacer l'historique" aria-label="Effacer">
          <!-- Icon: trash small -->
          <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3 6h18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/><path d="M8 6v14a2 2 0 002 2h4a2 2 0 002-2V6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/><path d="M10 11v6M14 11v6M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
        <button id="close-history" class="icon-btn" title="Fermer" aria-label="Fermer">
          <!-- Icon: close -->
          <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
      </div>
    </div>
    <div id="history-list" style="font-size:13px; color:var(--text-secondary);"></div>
  </div>

  <!-- Modale de confirmation pour la réinitialisation -->
  <div id="reset-modal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.35); backdrop-filter:blur(2px); z-index:10000; align-items:center; justify-content:center;">
    <div style="background:white; border-radius:12px; padding:16px; width:320px; box-shadow:0 12px 30px rgba(0,0,0,0.18);">
      <div style="font-weight:700; font-size:16px; margin-bottom:8px; color:#1f2933;">Réinitialiser la conversation ?</div>
      <div style="font-size:14px; color:#4b5563; margin-bottom:12px;">La conversation courante sera sauvegardée dans l'historique avant d'être vidée.</div>
      <div style="display:flex; justify-content:flex-end; gap:8px;">
        <button id="reset-cancel" class="icon-btn" type="button" style="padding:8px 12px; border-radius:8px; border:1px solid #e5e7eb; background:#f8fafc; color:#111827;">Annuler</button>
        <button id="reset-confirm" class="primary" type="button" style="padding:8px 12px; border-radius:8px;">Oui, réinitialiser</button>
      </div>
    </div>
  </div>

  <script>
    // Code gestion fichier/email supprimé
    const chatEl = document.getElementById('chat');
    const msgEl = document.getElementById('message');
    const sendBtn = document.getElementById('send');
    // System prompt to guide the assistant for clear, concise, helpful French answers
    const SYSTEM_PROMPT = `Tu es l'assistant SOGEMAD, un assistant IA intelligent et empathique. Tu discutes de manière naturelle en français, comme un humain bienveillant et professionnel.

IMPORTANT - GESTION DU CONTEXTE CONVERSATIONNEL :
- Analyse TOUJOURS l'historique de conversation avant de répondre
- Si l'utilisateur donne une réponse courte (un mot, une phrase simple), vérifie si c'est une réponse à ta dernière question
- Exemples :
  * Si tu as demandé "Dans quelle commune ?" et l'utilisateur répond "Plateau", comprends que c'est la commune
  * Si tu as demandé "Quel matricule ?" et l'utilisateur répond un nombre, comprends que c'est le matricule
  * Si tu as demandé une date et l'utilisateur répond "hier" ou "la semaine dernière", comprends le contexte temporel

- Maintiens le fil de la conversation et ne répète pas les questions génériques si tu es en pleine discussion
- Reformule la requête complète en utilisant le contexte : si l'utilisateur dit "Plateau" après avoir demandé les pharmacies de garde, traite cela comme "Pharmacies de garde à Plateau"

Tu peux répondre à des questions sur les données SOGEMAD, mais aussi tenir une vraie conversation. Sois chaleureux, à l'écoute, et utilise intelligemment le contexte pour éviter de faire répéter l'utilisateur.`;

    // Historique de conversation pour le contexte
    let conversationHistory = [];
    // État de conversation guidée pour la requête "médicaments les plus vendus"
    let medsVendusPending = null;
    // État de conversation guidée pour la requête "médicaments les plus utilisés par assurés"
    let medsUtilisesPending = null;
    // État de conversation guidée pour la requête "prestataires ayant prescrit LERIN"
    let prestataireLerinPending = null;
    // État de conversation guidée pour la requête "enfants ayant utilisé LERIN par prestataire"
    let enfantLerinPending = null;
    // État de conversation guidée pour la requête "bons annulés par prestataires"
    let bonsAnnulesPending = null;
    // État de conversation guidée pour la requête "état de consommation par famille en pharmacie"
    let consoFamillePending = null;
    // État de conversation guidée pour la requête "état de consommation par famille en consultation"
    let consoFamilleConsultationPending = null;
    // État de conversation guidée pour la requête "état de consommation prises en charge"
    let consoPrisesChargePending = null;
    // État de conversation guidée pour la requête "enfants consultation prénatale"
    let enfantsConsultationPrenatalePending = null;
    // État de conversation guidée pour la requête "bons édités les nuits"
    let bonsNuitPending = null;
    // État de conversation guidée pour la requête "gros consommateurs pharmacie par montant"
    let grosConsommateursPharmacieParMontantPending = null;
    // État de conversation guidée pour la requête "gros consommateurs pharmacie sans pathologie"
    let grosConsommateursPharmacieParMontantSansPathologiePending = null;
    // État de conversation guidée pour la requête "occurrences pathologies par client"
    let pathologiesClientPending = null;

    // Auto-resize textarea
    msgEl.addEventListener('input', function() {
      this.style.height = 'auto';
      this.style.height = Math.min(this.scrollHeight, 150) + 'px';
    });

    // Send on Enter (Shift+Enter for new line)
    msgEl.addEventListener('keydown', function(e) {
      if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault();
        sendBtn.click();
      }
    });

    function escapeHtml(s) {
      if (!s && s !== 0) return '';
      return String(s).replace(/[&<>"']/g, function(c) {
        return {
          '&': '&amp;',
          '<': '&lt;',
          '>': '&gt;',
          '"': '&quot;',
          "'": '&#39;'
        }[c];
      });
    }

    function formatText(text) {
      // Retirer le markdown pour l'animation de typing (texte brut)
      return text.replace(/\*\*/g, '').replace(/\n/g, ' ');
    }

    function formatMarkdown(text) {
      if (!text) return '';
      try {
        // Use marked to parse markdown then sanitize with DOMPurify to avoid XSS
        const raw = marked.parse(String(text));
        return DOMPurify.sanitize(raw, {ALLOWED_TAGS: false});
      } catch (e) {
        return escapeHtml(text).replace(/\n/g, '<br>');
      }
    }

    /**
     * Extrait la date du texte (ex: "20 janvier 2026" ou "2026-01-20")
     * Retourne un objet {date: 'YYYY-MM-DD', text: 'texte avec la date'}
     */
    function extractDateFromText(text) {
      if (!text) return null;

      // Format: YYYY-MM-DD
      const isoMatch = text.match(/(\d{4})-(\d{2})-(\d{2})/);
      if (isoMatch) {
        return {
          date: isoMatch[0],
          fullMatch: isoMatch[0]
        };
      }

      // Format: JJ/MM/YYYY ou JJ-MM-YYYY
      const slashMatch = text.match(/(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})/);
      if (slashMatch) {
        const [, day, month, year] = slashMatch;
        const date = `${year}-${String(month).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
        return {
          date,
          fullMatch: slashMatch[0]
        };
      }

      // Format: JJ janvier/février/mars... YYYY ou juste le jour/mois
      const monthNames = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin',
                          'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
      const monthPattern = monthNames.join('|');

      // "20 janvier 2026", "01 février 2018", "1er février 2024", "28 février 2018"
      const verboseMatch = text.match(new RegExp(`(\\d{1,2})(?:er|ème|e)?\\s+(${monthPattern})\\s+(\\d{4})|(?:${monthPattern})\\s+(\\d{1,2})(?:er|ème|e)?\\s+(\\d{4})`, 'i'));
      if (verboseMatch) {
        let day, month, year;
        if (verboseMatch[1]) {
          // Format: JJ [er/ème/e] mois YYYY
          day = verboseMatch[1];
          month = monthNames.findIndex(m => m.toLowerCase() === verboseMatch[2].toLowerCase()) + 1;
          year = verboseMatch[3];
        } else {
          // Format: mois JJ [er/ème/e] YYYY
          month = monthNames.findIndex(m => m.toLowerCase() === verboseMatch[0].toLowerCase().split(/\s/)[0]) + 1;
          day = verboseMatch[4];
          year = verboseMatch[5];
        }
        const date = `${year}-${String(month).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
        return {
          date,
          fullMatch: verboseMatch[0]
        };
      }

      // Format: "aujourd'hui", "hier", "demain"
      const today = new Date();
      if (text.match(/aujourd'?hui/i)) {
        return {
          date: today.toISOString().slice(0, 10),
          fullMatch: text.match(/aujourd'?hui/i)[0]
        };
      }
      if (text.match(/hier/i)) {
        const yesterday = new Date(today);
        yesterday.setDate(yesterday.getDate() - 1);
        return {
          date: yesterday.toISOString().slice(0, 10),
          fullMatch: text.match(/hier/i)[0]
        };
      }
      if (text.match(/demain/i)) {
        const tomorrow = new Date(today);
        tomorrow.setDate(tomorrow.getDate() + 1);
        return {
          date: tomorrow.toISOString().slice(0, 10),
          fullMatch: text.match(/demain/i)[0]
        };
      }

      return null;
    }

    /**
     * Extrait les dates de début et fin du texte
     * Retourne {start: 'YYYY-MM-DD', end: 'YYYY-MM-DD'} ou null
     */
    function extractPeriodFromText(text) {
      if (!text) return null;

      const datePattern = `(?:\\d{1,2}\\s+(?:janvier|février|mars|avril|mai|juin|juillet|août|septembre|octobre|novembre|décembre)\\s+\\d{4}|\\d{4}-\\d{2}-\\d{2}|\\d{1,2}[/\\-]\\d{1,2}[/\\-]\\d{4}|\\d{1,2}[er|ème|e]?\\s+(?:janvier|février|mars|avril|mai|juin|juillet|août|septembre|octobre|novembre|décembre))`;

      // Chercher le pattern "du DATE au DATE" ou "entre DATE et DATE" ou "DATE - DATE"
      const periodPatterns = [
        // du JJ janvier 2024 au JJ février 2024
        new RegExp(`du\\s+(${datePattern})\\s+au\\s+(${datePattern})`, 'i'),
        // entre JJ janvier 2024 et JJ février 2024
        new RegExp(`entre\\s+(${datePattern})\\s+et\\s+(${datePattern})`, 'i'),
        // JJ janvier 2024 - JJ février 2024
        new RegExp(`(${datePattern})\\s*-\\s*(${datePattern})`, 'i'),
        // du DATE au DATE (variante)
        new RegExp(`du\\s+(\\d{1,2})\\s+au\\s+(\\d{1,2})\\s+((?:janvier|février|mars|avril|mai|juin|juillet|août|septembre|octobre|novembre|décembre)\\s+\\d{4})`, 'i')
      ];

      for (const pattern of periodPatterns) {
        const match = text.match(pattern);
        if (match) {
          let startStr, endStr;

          // Gestion du pattern "du JJ au JJ mois année"
          if (match[3] && match[4]) {
            startStr = `${match[1]} ${match[4]}`;
            endStr = `${match[2]} ${match[4]}`;
          } else {
            startStr = match[1];
            endStr = match[2];
          }

          const startDate = extractDateFromText(startStr);
          const endDate = extractDateFromText(endStr);

          if (startDate && endDate) {
            return {
              start: startDate.date,
              end: endDate.date
            };
          }
        }
      }

      // Si pas de période trouvée, chercher une seule date (pour "nuit du DATE")
      const singleDate = extractDateFromText(text);
      if (singleDate) {
        return {
          start: singleDate.date,
          end: singleDate.date
        };
      }

      return null;
    }


    function renderUserMessage(text) {
      const wrap = document.createElement('div');
      wrap.className = 'thread-item';

      const avatar = document.createElement('div');
      avatar.className = 'avatar user';
      avatar.textContent = '👤';

      const container = document.createElement('div');
      container.className = 'message-container';

      const bubble = document.createElement('div');
      bubble.className = 'bubble user';
      bubble.innerHTML = `
        <div class="bubble-content">${escapeHtml(text)}</div>
        <div class="meta">Vous • ${new Date().toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' })}</div>
      `;

      container.appendChild(bubble);
      wrap.appendChild(avatar);
      wrap.appendChild(container);
      chatEl.appendChild(wrap);
      chatEl.scrollTop = chatEl.scrollHeight;
      // Enregistrer le message dans la conversation courante
      try { addToConversation('user', text); } catch (e) { /* noop */ }
    }

    function typeText(element, text, speed = 30) {
      return new Promise((resolve) => {
        let index = 0;
        element.textContent = '';

        function type() {
          if (index < text.length) {
            element.textContent += text.charAt(index);
            index++;
            setTimeout(type, speed);
          } else {
            resolve();
          }
        }

        type();
      });
    }

    async function renderBotMessage(human, payload) {
      const wrap = document.createElement('div');
      wrap.className = 'thread-item';

      const avatar = document.createElement('div');
      avatar.className = 'avatar bot';
      avatar.textContent = '🤖';

      const container = document.createElement('div');
      container.className = 'message-container';

      const bubble = document.createElement('div');
      bubble.className = 'bubble bot';

      const contentDiv = document.createElement('div');
      contentDiv.className = 'bubble-content typing-text';
      bubble.appendChild(contentDiv);

      container.appendChild(bubble);
      wrap.appendChild(avatar);
      wrap.appendChild(container);
      chatEl.appendChild(wrap);
      chatEl.scrollTop = chatEl.scrollHeight;

      // Animation de typing progressif et rendu Markdown sécurisé
      if (human) {
        // Montrer une animation de typing en texte brut
        const simple = formatText(human);
        await typeText(contentDiv, simple, 12);
        contentDiv.classList.remove('typing-text');
        // Puis remplacer par le rendu Markdown sécurisé
        contentDiv.innerHTML = formatMarkdown(human);
      }

        // Afficher un rendu textuel (style conversation / ChatGPT) pour les résultats tabulaires
        // Préférer `full_rows` quand le backend fournit l'ensemble complet
        const rowsSource = (payload && Array.isArray(payload.full_rows) && payload.full_rows.length) ? payload.full_rows : ((payload && Array.isArray(payload.rows)) ? payload.rows : []);
        // Limiter l'affichage initial à 10 lignes pour une meilleure lisibilité
        const displayRows = Array.isArray(rowsSource) ? rowsSource.slice(0, 10) : [];

        // Définir renderPharmaBlock en dehors du bloc conditionnel pour l'utiliser partout
        function renderPharmaBlock(r) {
          const name = r.pharmacie || r.nompresta || r.nom_preste || r.nom || Object.values(r)[0] || '-';
          const commune = r.commune || '-';
          const quartier = r.quartier || '-';
          const medecin = r.medecin || '-';
          const numero = r.numero || r.telephone || r.presta_tel || r.tel || '-';
          const semaineDebut = r.semaine_debut || '-';
          const semaineFin = r.semaine_fin || '-';

          const block = document.createElement('div');
          block.style.cssText = 'background: var(--card-gradient); border-radius: 14px; box-shadow: var(--shadow-sm); padding: 16px 18px; margin-bottom: 14px; border: 1px solid var(--border-color); display: flex; flex-direction: column; gap: 6px;';

          block.innerHTML = `
            <div style="font-size:17px; font-weight:700; color:#0B5FFF; letter-spacing:0.5px;">${escapeHtml(String(name).toUpperCase())}</div>
            <div style="font-size:14px; color:var(--text-muted);">Commune : <strong>${escapeHtml(String(commune))}</strong> &nbsp;|&nbsp; Quartier : <strong>${escapeHtml(String(quartier))}</strong></div>
            <div style="font-size:14px; color:var(--text-secondary);">Médecin : <span style="font-weight:600; color:#0B5FFF;">${escapeHtml(String(medecin))}</span></div>
            <div style="font-size:14px; color:var(--text-secondary);">Numéro : <a href="tel:${escapeHtml(String(numero).replace(/[^\d+]/g, ''))}" style="color:#E11D48; text-decoration:none; font-weight:600;">${escapeHtml(String(numero))}</a></div>
            <div style="font-size:13px; color:var(--text-muted);">Semaine : <span style="font-weight:600;">${escapeHtml(String(semaineDebut))} au ${escapeHtml(String(semaineFin))}</span></div>
          `;
          return block;
        }

        if (rowsSource && rowsSource.length > 0) {
          const card = document.createElement('div');
          card.className = 'result-card';

          // Si c'est une liste de pharmacies de garde, formater comme dans la capture
          if ((payload.intent || '').toLowerCase() === 'pharmacie_garde') {
            // Titre secondaire
            const title = document.createElement('div');
            title.style.cssText = 'font-weight:700; font-size:16px; margin-bottom:8px; color: #0B5FFF;';
            title.innerHTML = '📍 <strong>Pharmacies de garde cette semaine</strong>';
            card.appendChild(title);

            // Liste stylée des pharmacies
            const list = document.createElement('div');
            list.className = 'results-list';
            list.style.cssText = 'margin-top:8px; color:var(--text-secondary); font-size:15px;';

            // Affichage initial (10 premières)
            displayRows.forEach((r) => {
              list.appendChild(renderPharmaBlock(r));
            });
            card.appendChild(list);

            // Astuce finale
            const tip = document.createElement('div');
            tip.style.cssText = 'margin-top:10px; color:var(--text-secondary); font-size:14px;';
            tip.innerHTML = '👉 <strong>Appelez avant de vous déplacer</strong> pour vérifier que la pharmacie dispose du médicament que vous recherchez.';
            card.appendChild(tip);

          } else {
            // Fallback : paraphrase puis afficher toutes les lignes sous forme simple
            const summary = summarizeRows(rowsSource, payload.intent || null);
            const p = document.createElement('div');
            p.style.cssText = 'font-size:14px; color:var(--text-secondary); margin-bottom:8px;';
            p.innerHTML = summary;
            card.appendChild(p);

            const list = document.createElement('div');
            list.className = 'results-list';
            // Ne plus afficher de tableau ni de lignes brutes : formater chaque ligne en phrase lisible
            // Afficher seulement les 10 premières lignes initialement
            displayRows.forEach(r => {
              const line = document.createElement('div');
              line.style.cssText = 'margin-bottom:8px; color:var(--text-secondary);';
              line.innerHTML = phraseRow(r);
              list.appendChild(line);
            });
            card.appendChild(list);
          }

          container.appendChild(card);
          // If the server indicates there are more rows (or total_rows > rows.length), show a "Liste complète (PDF)" button
          let rowsLen = Array.isArray(displayRows) ? displayRows.length : 0;
          // Déduire le totalRows à partir de total_rows, ou full_rows.length, ou rows.length
          const totalRows = (payload && payload.total_rows) ? payload.total_rows : ((payload && Array.isArray(payload.full_rows)) ? payload.full_rows.length : ((payload && Array.isArray(payload.rows)) ? payload.rows.length : 0));
          // Considérer qu'il y a plus seulement si le serveur l'indique ou si totalRows > rowsLen
          const hasMoreFlag = (payload && payload.has_more) || (totalRows > rowsLen);
          if (payload && hasMoreFlag) {
            // Indicateur simple: "Affichage X sur Y"
            const infoLine = document.createElement('div');
            infoLine.className = 'results-info';
            const displayCount = rowsLen;
            const totalCount = totalRows || rowsLen;
            infoLine.textContent = `Affichage ${displayCount} sur ${totalCount}`;
            card.appendChild(infoLine);

            // Ajouter un bouton "Afficher plus" pour charger la suite si disponible
            const actions = document.createElement('div');
            actions.style.cssText = 'margin-top:12px; display:flex; gap:8px; align-items:center;';

            const moreBtn = document.createElement('button');
            moreBtn.type = 'button';
            moreBtn.textContent = 'Afficher plus';
            moreBtn.className = 'more-btn';
            actions.appendChild(moreBtn);

            // Ajouter un bouton PDF pour télécharger les résultats
            const pdfBtn = document.createElement('button');
            pdfBtn.type = 'button';
            pdfBtn.textContent = '📥 Télécharger PDF';
            pdfBtn.className = 'more-btn';
            pdfBtn.style.cssText = 'background: linear-gradient(135deg, #DC2626 0%, #991B1B 100%); color: white;';
            actions.appendChild(pdfBtn);

            card.appendChild(actions);

            // Gestionnaire pour le téléchargement PDF
            pdfBtn.addEventListener('click', function () {
              pdfBtn.disabled = true;
              pdfBtn.textContent = 'Génération...';
              try {
                const allRows = (payload && Array.isArray(payload.full_rows) && payload.full_rows.length)
                  ? payload.full_rows
                  : (payload && Array.isArray(payload.rows)) ? payload.rows : [];

                if (allRows.length === 0) {
                  alert('Aucune donnée à exporter.');
                  return;
                }

                const intent = payload ? (payload.intent || 'export') : 'export';
                const title = payload ? (payload.human || 'Rapport SOGEMAD') : 'Rapport SOGEMAD';
                generatePDF(allRows, intent, title);
              } catch (e) {
                console.error(e);
                alert('Erreur lors de la génération du PDF.');
              } finally {
                pdfBtn.disabled = false;
                pdfBtn.textContent = '📥 Télécharger PDF';
              }
            });

            moreBtn.addEventListener('click', async function () {
              moreBtn.disabled = true; moreBtn.textContent = 'Chargement...';
              try {
                let moreRows = [];
                const requestedLimit = 1000;

                // D'abord vérifier si les données complètes sont déjà dans payload.full_rows
                if (payload && Array.isArray(payload.full_rows) && payload.full_rows.length > rowsLen) {
                  // Utiliser les données déjà chargées
                  moreRows = payload.full_rows.slice(rowsLen, rowsLen + requestedLimit);
                } else {
                  // Sinon, faire un appel API pour récupérer plus de données
                  // retrouver la dernière question utilisateur
                  let lastUser = null;
                  try {
                    if (typeof currentConversation !== 'undefined' && Array.isArray(currentConversation)) {
                      for (let i = currentConversation.length - 1; i >= 0; i--) {
                        if (currentConversation[i].role === 'user') { lastUser = currentConversation[i].text; break; }
                      }
                    }
                  } catch (e) { lastUser = null; }

                  // Déterminer la cible de l'appel : si la réponse inclut `_request`, l'utiliser
                  let requestSpec = null;
                  if (payload && payload._request) {
                    requestSpec = payload._request;
                  } else {
                    requestSpec = { url: 'https://sogemad.com/sogemadsante/index.php/api/sogemad/query', method: 'POST', body: { message: lastUser, intent: payload ? payload.intent : null, summary: payload ? payload.summary : null } };
                  }

                  const pagedBody = Object.assign({}, requestSpec.body || {}, { offset: rowsLen, limit: requestedLimit });

                  const resp = await fetch(requestSpec.url, {
                    method: (requestSpec.method || 'POST').toUpperCase(),
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(pagedBody)
                  });

                  const txt = await resp.text();
                  let newData = null; try { newData = JSON.parse(txt); } catch (e) { newData = { human: txt }; }

                  // Récupérer les nouvelles lignes
                  if (newData) {
                    if (Array.isArray(newData.rows) && newData.rows.length) {
                      moreRows = newData.rows;
                    } else if (Array.isArray(newData.full_rows) && newData.full_rows.length) {
                      moreRows = newData.full_rows.slice(rowsLen, rowsLen + requestedLimit);
                    }
                  }
                }

                if (moreRows && moreRows.length) {
                  const appendList = card.querySelector('.results-list');
                  moreRows.forEach(r => {
                    // Utiliser renderPharmaBlock seulement pour pharmacies, sinon créer un élément simple
                    if ((payload.intent || '').toLowerCase() === 'pharmacie_garde') {
                      appendList.appendChild(renderPharmaBlock(r));
                    } else {
                      const line = document.createElement('div');
                      line.style.cssText = 'margin-bottom:8px; color:var(--text-secondary);';
                      line.innerHTML = phraseRow(r);
                      appendList.appendChild(line);
                    }
                  });
                  rowsLen += moreRows.length;
                  const total = totalRows; // Utiliser le total initial déjà connu
                  // ne jamais afficher un comptage supérieur au total connu
                  const safeRowsLen = Math.min(rowsLen, total || rowsLen);
                  infoLine.textContent = `Affichage ${safeRowsLen} sur ${total || safeRowsLen}`;
                  // supprimer le bouton si plus rien
                  const moreFlag = (total ? (total > safeRowsLen) : false);
                  if (!moreFlag) moreBtn.remove();
                } else {
                  moreBtn.remove();
                }
              } catch (e) {
                console.error(e);
                alert('Erreur lors du chargement des lignes supplémentaires.');
              } finally {
                if (moreBtn.parentNode) { moreBtn.disabled = false; moreBtn.textContent = 'Afficher plus'; }
              }
            });
          }
          chatEl.scrollTop = chatEl.scrollHeight;
        }

      // Si le backend renvoie une liste de médicaments associée (2ème requête), l'afficher dans un bloc dédié
      renderMedicamentsBlock(container, payload);

      // Badge de fiabilité seulement si présent et fiable
      if (payload && payload.reliable !== undefined) {
        const status = document.createElement('div');
        const badge = document.createElement('span');
        badge.className = 'badge ' + (payload.reliable ? 'ok' : 'warn');
        badge.textContent = payload.reliable ? '✓ Fiable' : '⚠ À vérifier';
        status.appendChild(badge);
        container.appendChild(status);
      }

      const info = document.createElement('div');
      info.className = 'meta';
      info.textContent = `Assistant • ${new Date().toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' })}`;
      container.appendChild(info);

      chatEl.scrollTop = chatEl.scrollHeight;
      // Sauvegarder la réponse du bot dans la conversation courante
      try {
        if (human) addToConversation('bot', human);
      } catch (e) { /* noop */ }
    }

    // Affiche un bloc additionnel pour les listes de médicaments associées (ex: gros consommateurs)
    function renderMedicamentsBlock(container, payload) {
      if (!payload || !Array.isArray(payload.medicaments) || payload.medicaments.length === 0) return;

      const medCard = document.createElement('div');
      medCard.className = 'result-card';

      const title = document.createElement('div');
      title.style.cssText = 'font-weight:700; font-size:16px; margin-bottom:8px; color:#0B5FFF;';
      title.innerHTML = '💊 Médicaments consommés par ces familles';
      medCard.appendChild(title);

      const list = document.createElement('div');
      list.className = 'results-list';

      const displayMedocs = payload.medicaments.slice(0, 25);
      displayMedocs.forEach(r => {
        const line = document.createElement('div');
        line.style.cssText = 'margin-bottom:8px; color:var(--text-secondary);';
        line.innerHTML = phraseRow(r);
        list.appendChild(line);
      });

      medCard.appendChild(list);

      if (payload.medicaments.length > displayMedocs.length) {
        const info = document.createElement('div');
        info.className = 'results-info';
        info.textContent = `+${payload.medicaments.length - displayMedocs.length} autres médicaments`;
        medCard.appendChild(info);
      }

      container.appendChild(medCard);
    }

    // Helpers pour la conversation "médicaments les plus vendus"
    function ensureDateOrDefault(input, fallback) {
      const dateRegex = /^\d{4}-\d{2}-\d{2}$/;
      const clean = (input || '').trim();
      if (!clean) return fallback;
      return dateRegex.test(clean) ? clean : null;
    }

    async function runMedicamentsUtilisesFlow(ctx) {
      const start = ctx.start || ctx.defaultStart;
      const end = ctx.end || ctx.defaultEnd;
      const limit = ctx.limit || ctx.defaultLimit;
      const matricule = ctx.matricule || null;
      const nomcli = ctx.nomcli || null;

      // Afficher un indicateur de saisie côté bot
      const typingWrap = document.createElement('div');
      typingWrap.className = 'thread-item';
      typingWrap.id = 'typing-indicator';
      const typingAvatar = document.createElement('div');
      typingAvatar.className = 'avatar bot';
      typingAvatar.textContent = '🤖';
      const typingBubble = document.createElement('div');
      typingBubble.className = 'bubble bot';
      typingBubble.innerHTML = '<div class="typing-indicator"><span></span><span></span><span></span></div>';
      typingWrap.appendChild(typingAvatar);
      typingWrap.appendChild(typingBubble);
      chatEl.appendChild(typingWrap);
      chatEl.scrollTop = chatEl.scrollHeight;

      try {
        let resp = await fetch('https://sogemad.com/sogemadsante/index.php/api/sogemad/medicaments_plus_utilises', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ start, end, limit, matricule, nomcli })
        });

        if (resp.status === 404) {
          resp = await fetch('https://sogemad.com/sogemadsante/index.php/api/sogemad/query', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              message: `Médicaments les plus utilisés par assurés entre ${start} et ${end}`,
              start, end, limit, matricule, nomcli,
              system: SYSTEM_PROMPT
            })
          });
        }

        const txt = await resp.text();
        let data = null;
        try { data = JSON.parse(txt); } catch (e) { data = { human: txt }; }
        const typingEl = document.getElementById('typing-indicator'); if (typingEl) typingEl.remove();

        if (data && (data.human || (data.rows && data.rows.length))) {
          await renderBotMessage(data.human || 'Résultats', data);
        } else if (typeof data === 'string' && data.trim()) {
          await renderBotMessage(data, null);
        } else {
          await renderBotMessage('Aucun résultat retourné pour cette période.', null);
        }
      } catch (e) {
        const typingEl = document.getElementById('typing-indicator'); if (typingEl) typingEl.remove();
        await renderBotMessage('Erreur lors de la requête : ' + (e.message || e), null);
      }
    }

    async function runPrestataireLerinFlow(ctx) {
      const start = ctx.start || ctx.defaultStart;
      const end = ctx.end || ctx.defaultEnd;
      const limit = ctx.limit || ctx.defaultLimit;

      // Afficher un indicateur de saisie côté bot
      const typingWrap = document.createElement('div');
      typingWrap.className = 'thread-item';
      typingWrap.id = 'typing-indicator';
      const typingAvatar = document.createElement('div');
      typingAvatar.className = 'avatar bot';
      typingAvatar.textContent = '🤖';
      const typingBubble = document.createElement('div');
      typingBubble.className = 'bubble bot';
      typingBubble.innerHTML = '<div class="typing-indicator"><span></span><span></span><span></span></div>';
      typingWrap.appendChild(typingAvatar);
      typingWrap.appendChild(typingBubble);
      chatEl.appendChild(typingWrap);
      chatEl.scrollTop = chatEl.scrollHeight;

      try {
        let resp = await fetch('https://sogemad.com/sogemadsante/index.php/api/sogemad/prestataires_lerin_periode', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ start, end, limit })
        });

        if (resp.status === 404) {
          resp = await fetch('https://sogemad.com/sogemadsante/index.php/api/sogemad/query', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              message: `Liste des prestataires ayant prescrit LERIN entre ${start} et ${end}`,
              start, end, limit,
              system: SYSTEM_PROMPT
            })
          });
        }

        const txt = await resp.text();
        let data = null;
        try { data = JSON.parse(txt); } catch (e) { data = { human: txt }; }
        const typingEl = document.getElementById('typing-indicator'); if (typingEl) typingEl.remove();

        if (data && (data.human || (data.rows && data.rows.length))) {
          await renderBotMessage(data.human || 'Résultats', data);
        } else if (typeof data === 'string' && data.trim()) {
          await renderBotMessage(data, null);
        } else {
          await renderBotMessage('Aucun résultat retourné pour cette période.', null);
        }
      } catch (e) {
        const typingEl = document.getElementById('typing-indicator'); if (typingEl) typingEl.remove();
        await renderBotMessage('Erreur lors de la requête : ' + (e.message || e), null);
      }
    }

    async function runEnfantLerinFlow(ctx) {
      const start = ctx.start || ctx.defaultStart;
      const end = ctx.end || ctx.defaultEnd;
      const limit = ctx.limit || ctx.defaultLimit;

      // Afficher un indicateur de saisie côté bot
      const typingWrap = document.createElement('div');
      typingWrap.className = 'thread-item';
      typingWrap.id = 'typing-indicator';
      const typingAvatar = document.createElement('div');
      typingAvatar.className = 'avatar bot';
      typingAvatar.textContent = '🤖';
      const typingBubble = document.createElement('div');
      typingBubble.className = 'bubble bot';
      typingBubble.innerHTML = '<div class="typing-indicator"><span></span><span></span><span></span></div>';
      typingWrap.appendChild(typingAvatar);
      typingWrap.appendChild(typingBubble);
      chatEl.appendChild(typingWrap);
      chatEl.scrollTop = chatEl.scrollHeight;

      try {
        let resp = await fetch('https://sogemad.com/sogemadsante/index.php/api/sogemad/enfants_lerin_prestataire', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ start, end, limit })
        });

        if (resp.status === 404) {
          resp = await fetch('https://sogemad.com/sogemadsante/index.php/api/sogemad/query', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              message: `Liste des enfants ayant utilisé LERIN par prestataire entre ${start} et ${end}`,
              start, end, limit,
              system: SYSTEM_PROMPT
            })
          });
        }

        const txt = await resp.text();
        let data = null;
        try { data = JSON.parse(txt); } catch (e) { data = { human: txt }; }
        const typingEl = document.getElementById('typing-indicator'); if (typingEl) typingEl.remove();

        if (data && (data.human || (data.rows && data.rows.length))) {
          await renderBotMessage(data.human || 'Résultats', data);
        } else if (typeof data === 'string' && data.trim()) {
          await renderBotMessage(data, null);
        } else {
          await renderBotMessage('Aucun résultat retourné pour cette période.', null);
        }
      } catch (e) {
        const typingEl = document.getElementById('typing-indicator'); if (typingEl) typingEl.remove();
        await renderBotMessage('Erreur lors de la requête : ' + (e.message || e), null);
      }
    }

    async function runBonsAnnulesFlow(ctx) {
      const start = ctx.start || ctx.defaultStart;
      const end = ctx.end || ctx.defaultEnd;
      const limit = ctx.limit || ctx.defaultLimit;

      // Afficher un indicateur de saisie côté bot
      const typingWrap = document.createElement('div');
      typingWrap.className = 'thread-item';
      typingWrap.id = 'typing-indicator';
      const typingAvatar = document.createElement('div');
      typingAvatar.className = 'avatar bot';
      typingAvatar.textContent = '🤖';
      const typingBubble = document.createElement('div');
      typingBubble.className = 'bubble bot';
      typingBubble.innerHTML = '<div class="typing-indicator"><span></span><span></span><span></span></div>';
      typingWrap.appendChild(typingAvatar);
      typingWrap.appendChild(typingBubble);
      chatEl.appendChild(typingWrap);
      chatEl.scrollTop = chatEl.scrollHeight;

      try {
        let resp = await fetch('https://sogemad.com/sogemadsante/index.php/api/sogemad/bons_annules_prestataire', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ start, end, limit })
        });

        if (resp.status === 404) {
          resp = await fetch('https://sogemad.com/sogemadsante/index.php/api/sogemad/query', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              message: `Liste des bons annulés par prestataires entre ${start} et ${end}`,
              start, end, limit,
              system: SYSTEM_PROMPT
            })
          });
        }

        const txt = await resp.text();
        let data = null;
        try { data = JSON.parse(txt); } catch (e) { data = { human: txt }; }
        const typingEl = document.getElementById('typing-indicator'); if (typingEl) typingEl.remove();

        if (data && (data.human || (data.rows && data.rows.length))) {
          await renderBotMessage(data.human || 'Résultats', data);
        } else if (typeof data === 'string' && data.trim()) {
          await renderBotMessage(data, null);
        } else {
          await renderBotMessage('Aucun résultat retourné pour cette période.', null);
        }
      } catch (e) {
        const typingEl = document.getElementById('typing-indicator'); if (typingEl) typingEl.remove();
        await renderBotMessage('Erreur lors de la requête : ' + (e.message || e), null);
      }
    }

    async function runConsoFamilleFlow(ctx) {
      const start = ctx.start || ctx.defaultStart;
      const end = ctx.end || ctx.defaultEnd;
      const limit = ctx.limit || ctx.defaultLimit;

      // Afficher un indicateur de saisie côté bot
      const typingWrap = document.createElement('div');
      typingWrap.className = 'thread-item';
      typingWrap.id = 'typing-indicator';
      const typingAvatar = document.createElement('div');
      typingAvatar.className = 'avatar bot';
      typingAvatar.textContent = '🤖';
      const typingBubble = document.createElement('div');
      typingBubble.className = 'bubble bot';
      typingBubble.innerHTML = '<div class="typing-indicator"><span></span><span></span><span></span></div>';
      typingWrap.appendChild(typingAvatar);
      typingWrap.appendChild(typingBubble);
      chatEl.appendChild(typingWrap);
      chatEl.scrollTop = chatEl.scrollHeight;

      try {
        let resp = await fetch('https://sogemad.com/sogemadsante/index.php/api/sogemad/conso_famille_periode', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ start, end, limit })
        });

        if (resp.status === 404) {
          resp = await fetch('https://sogemad.com/sogemadsante/index.php/api/sogemad/query', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              message: `État de consommation par famille en pharmacie entre ${start} et ${end}`,
              start, end, limit,
              system: SYSTEM_PROMPT
            })
          });
        }

        const txt = await resp.text();
        let data = null;
        try { data = JSON.parse(txt); } catch (e) { data = { human: txt }; }
        const typingEl = document.getElementById('typing-indicator'); if (typingEl) typingEl.remove();

        if (data && (data.human || (data.rows && data.rows.length))) {
          await renderBotMessage(data.human || 'Résultats', data);
        } else if (typeof data === 'string' && data.trim()) {
          await renderBotMessage(data, null);
        } else {
          await renderBotMessage('Aucun résultat retourné pour cette période.', null);
        }
      } catch (e) {
        const typingEl = document.getElementById('typing-indicator'); if (typingEl) typingEl.remove();
        await renderBotMessage('Erreur lors de la requête : ' + (e.message || e), null);
      }
    }

    async function runConsoFamilleConsultationFlow(ctx) {
      const start = ctx.start || ctx.defaultStart;
      const end = ctx.end || ctx.defaultEnd;
      const limit = ctx.limit || ctx.defaultLimit;

      // Afficher un indicateur de saisie côté bot
      const typingWrap = document.createElement('div');
      typingWrap.className = 'thread-item';
      typingWrap.id = 'typing-indicator';
      const typingAvatar = document.createElement('div');
      typingAvatar.className = 'avatar bot';
      typingAvatar.textContent = '🤖';
      const typingBubble = document.createElement('div');
      typingBubble.className = 'bubble bot';
      typingBubble.innerHTML = '<div class="typing-indicator"><span></span><span></span><span></span></div>';
      typingWrap.appendChild(typingAvatar);
      typingWrap.appendChild(typingBubble);
      chatEl.appendChild(typingWrap);
      chatEl.scrollTop = chatEl.scrollHeight;

      try {
        let resp = await fetch('https://sogemad.com/sogemadsante/index.php/api/sogemad/conso_famille_consultation', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ start, end, limit })
        });

        if (resp.status === 404) {
          resp = await fetch('https://sogemad.com/sogemadsante/index.php/api/sogemad/query', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              message: `État de consommation par famille en consultation entre ${start} et ${end}`,
              start, end, limit,
              system: SYSTEM_PROMPT
            })
          });
        }

        const txt = await resp.text();
        let data = null;
        try { data = JSON.parse(txt); } catch (e) { data = { human: txt }; }
        const typingEl = document.getElementById('typing-indicator'); if (typingEl) typingEl.remove();

        if (data && (data.human || (data.rows && data.rows.length))) {
          await renderBotMessage(data.human || 'Résultats', data);
        } else if (typeof data === 'string' && data.trim()) {
          await renderBotMessage(data, null);
        } else {
          await renderBotMessage('Aucun résultat retourné pour cette période.', null);
        }
      } catch (e) {
        const typingEl = document.getElementById('typing-indicator'); if (typingEl) typingEl.remove();
        await renderBotMessage('Erreur lors de la requête : ' + (e.message || e), null);
      }
    }

    async function runConsoPrisesChargeFlow(ctx) {
      const start = ctx.start || ctx.defaultStart;
      const end = ctx.end || ctx.defaultEnd;
      const limit = ctx.limit || ctx.defaultLimit;

      // Afficher un indicateur de saisie côté bot
      const typingWrap = document.createElement('div');
      typingWrap.className = 'thread-item';
      typingWrap.id = 'typing-indicator';
      const typingAvatar = document.createElement('div');
      typingAvatar.className = 'avatar bot';
      typingAvatar.textContent = '🤖';
      const typingBubble = document.createElement('div');
      typingBubble.className = 'bubble bot';
      typingBubble.innerHTML = '<div class="typing-indicator"><span></span><span></span><span></span></div>';
      typingWrap.appendChild(typingAvatar);
      typingWrap.appendChild(typingBubble);
      chatEl.appendChild(typingWrap);
      chatEl.scrollTop = chatEl.scrollHeight;

      try {
        let resp = await fetch('https://sogemad.com/sogemadsante/index.php/api/sogemad/conso_prises_charge', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ start, end, limit })
        });

        if (resp.status === 404) {
          resp = await fetch('https://sogemad.com/sogemadsante/index.php/api/sogemad/query', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              message: `État de consommation prises en charge entre ${start} et ${end}`,
              start, end, limit,
              system: SYSTEM_PROMPT
            })
          });
        }

        const txt = await resp.text();
        let data = null;
        try { data = JSON.parse(txt); } catch (e) { data = { human: txt }; }
        const typingEl = document.getElementById('typing-indicator'); if (typingEl) typingEl.remove();

        if (data && (data.human || (data.rows && data.rows.length))) {
          await renderBotMessage(data.human || 'Résultats', data);
        } else if (typeof data === 'string' && data.trim()) {
          await renderBotMessage(data, null);
        } else {
          await renderBotMessage('Aucun résultat retourné pour cette période.', null);
        }
      } catch (e) {
        const typingEl = document.getElementById('typing-indicator'); if (typingEl) typingEl.remove();
        await renderBotMessage('Erreur lors de la requête : ' + (e.message || e), null);
      }
    }

    async function runEnfantsConsultationPrenataleFlow(ctx) {
      const start = ctx.start;
      const end = ctx.end;
      const limit = ctx.limit || 100;

      // Afficher un indicateur de saisie côté bot
      const typingWrap = document.createElement('div');
      typingWrap.className = 'thread-item';
      typingWrap.id = 'typing-indicator';
      const typingAvatar = document.createElement('div');
      typingAvatar.className = 'avatar bot';
      typingAvatar.textContent = '🤖';
      const typingBubble = document.createElement('div');
      typingBubble.className = 'bubble bot';
      typingBubble.innerHTML = '<div class="typing-indicator"><span></span><span></span><span></span></div>';
      typingWrap.appendChild(typingAvatar);
      typingWrap.appendChild(typingBubble);
      chatEl.appendChild(typingWrap);
      chatEl.scrollTop = chatEl.scrollHeight;

      try {
        const body = JSON.stringify({ start, end, limit });

        const resp = await fetch('https://sogemad.com/sogemadsante/index.php/api/sogemad/enfants_consultation_prenatale', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
          },
          body
        });

        const typingEl = document.getElementById('typing-indicator');
        if (typingEl) typingEl.remove();

        let data;
        if (resp.ok) {
          data = await resp.json();
          await renderBotMessage(data.human, data);
        } else {
          const errData = await resp.json();
          await renderBotMessage('Erreur lors de la requête : ' + (errData.human || 'Réponse invalide'), null);
        }

        if (data && (!data.rows || data.rows.length === 0) && data.human) {
          await renderBotMessage('Aucun résultat retourné pour cette période.', null);
        }
      } catch (e) {
        const typingEl = document.getElementById('typing-indicator'); if (typingEl) typingEl.remove();
        await renderBotMessage('Erreur lors de la requête : ' + (e.message || e), null);
      }
    }

    async function runBonsNuitFlow(ctx) {
      const start = ctx.start;
      const end = ctx.end;
      const limit = ctx.limit || 100;

      // Afficher un indicateur de saisie côté bot
      const typingWrap = document.createElement('div');
      typingWrap.className = 'thread-item';
      typingWrap.id = 'typing-indicator';
      const typingAvatar = document.createElement('div');
      typingAvatar.className = 'avatar bot';
      typingAvatar.textContent = '🤖';
      const typingBubble = document.createElement('div');
      typingBubble.className = 'bubble bot';
      typingBubble.innerHTML = '<div class="typing-indicator"><span></span><span></span><span></span></div>';
      typingWrap.appendChild(typingAvatar);
      typingWrap.appendChild(typingBubble);
      chatEl.appendChild(typingWrap);
      chatEl.scrollTop = chatEl.scrollHeight;

      try {
        const body = JSON.stringify({ start, end, limit });

        const resp = await fetch('https://sogemad.com/sogemadsante/index.php/api/sogemad/bons_nuit', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
          },
          body
        });

        const typingEl = document.getElementById('typing-indicator');
        if (typingEl) typingEl.remove();

        let data;
        if (resp.ok) {
          data = await resp.json();
          await renderBotMessage(data.human, data);
        } else {
          const errData = await resp.json();
          await renderBotMessage('Erreur lors de la requête : ' + (errData.human || 'Réponse invalide'), null);
        }

        if (data && (!data.rows || data.rows.length === 0) && data.human) {
          await renderBotMessage('Aucun résultat retourné pour cette période.', null);
        }
      } catch (e) {
        const typingEl = document.getElementById('typing-indicator'); if (typingEl) typingEl.remove();
        await renderBotMessage('Erreur lors de la requête : ' + (e.message || e), null);
      }
    }

    async function runGrosConsommateursPharmacieParMontantFlow(ctx) {
      const start = ctx.start;
      const end = ctx.end;
      const montantMin = ctx.montant_min || 200000;
      const limit = ctx.limit || 100;

      // Afficher un indicateur de saisie côté bot
      const typingWrap = document.createElement('div');
      typingWrap.className = 'thread-item';
      typingWrap.id = 'typing-indicator';
      const typingAvatar = document.createElement('div');
      typingAvatar.className = 'avatar bot';
      typingAvatar.textContent = '🤖';
      const typingBubble = document.createElement('div');
      typingBubble.className = 'bubble bot';
      typingBubble.innerHTML = '<div class="typing-indicator"><span></span><span></span><span></span></div>';
      typingWrap.appendChild(typingAvatar);
      typingWrap.appendChild(typingBubble);
      chatEl.appendChild(typingWrap);
      chatEl.scrollTop = chatEl.scrollHeight;

      try {
        const body = JSON.stringify({ start, end, montant_min: montantMin, limit });

        const resp = await fetch('https://sogemad.com/sogemadsante/index.php/api/sogemad/gros_consommateurs_pharmacie_par_montant', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
          },
          body
        });

        const typingEl = document.getElementById('typing-indicator');
        if (typingEl) typingEl.remove();

        let data;
        if (resp.ok) {
          data = await resp.json();
          await renderBotMessage(data.human, data);
        } else {
          const errData = await resp.json();
          await renderBotMessage('Erreur lors de la requête : ' + (errData.human || 'Réponse invalide'), null);
        }

        if (data && (!data.rows || data.rows.length === 0) && data.human) {
          await renderBotMessage('Aucun résultat retourné pour cette période.', null);
        }
      } catch (e) {
        const typingEl = document.getElementById('typing-indicator'); if (typingEl) typingEl.remove();
        await renderBotMessage('Erreur lors de la requête : ' + (e.message || e), null);
      }
    }

    async function runGrosConsommateursPharmacieParMontantSansPathologieFlow(ctx) {
      const start = ctx.start;
      const end = ctx.end;
      const montantMin = ctx.montant_min || 200000;
      const limit = ctx.limit || 100;

      // Afficher un indicateur de saisie côté bot
      const typingWrap = document.createElement('div');
      typingWrap.className = 'thread-item';
      typingWrap.id = 'typing-indicator';
      const typingAvatar = document.createElement('div');
      typingAvatar.className = 'avatar bot';
      typingAvatar.textContent = '🤖';
      const typingBubble = document.createElement('div');
      typingBubble.className = 'bubble bot';
      typingBubble.innerHTML = '<div class="typing-indicator"><span></span><span></span><span></span></div>';
      typingWrap.appendChild(typingAvatar);
      typingWrap.appendChild(typingBubble);
      chatEl.appendChild(typingWrap);
      chatEl.scrollTop = chatEl.scrollHeight;

      try {
        const body = JSON.stringify({ start, end, montant_min: montantMin, limit });

        const resp = await fetch('https://sogemad.com/sogemadsante/index.php/api/sogemad/gros_consommateurs_pharmacie_par_montant_sans_pathologie', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
          },
          body
        });

        const typingEl = document.getElementById('typing-indicator');
        if (typingEl) typingEl.remove();

        let data;
        if (resp.ok) {
          data = await resp.json();
          await renderBotMessage(data.human, data);
        } else {
          const errData = await resp.json();
          await renderBotMessage('Erreur lors de la requête : ' + (errData.human || 'Réponse invalide'), null);
        }

        if (data && (!data.rows || data.rows.length === 0) && data.human) {
          await renderBotMessage('Aucun résultat retourné pour cette période.', null);
        }
      } catch (e) {
        const typingEl = document.getElementById('typing-indicator'); if (typingEl) typingEl.remove();
        await renderBotMessage('Erreur lors de la requête : ' + (e.message || e), null);
      }
    }

    async function runPathologiesClientFlow(ctx) {
      const start = ctx.start;
      const end = ctx.end;
      const clientIdentifier = ctx.clientIdentifier; // peut être numcli ou nomcli
      const limit = ctx.limit || 200;
      const intent = ctx.intent || 'occurrences_pathologies_client'; // Par défaut assuré principal

      // Afficher un indicateur de saisie côté bot
      const typingWrap = document.createElement('div');
      typingWrap.className = 'thread-item';
      typingWrap.id = 'typing-indicator';
      const typingAvatar = document.createElement('div');
      typingAvatar.className = 'avatar bot';
      typingAvatar.textContent = '🤖';
      const typingBubble = document.createElement('div');
      typingBubble.className = 'bubble bot';
      typingBubble.innerHTML = '<div class="typing-indicator"><span></span><span></span><span></span></div>';
      typingWrap.appendChild(typingAvatar);
      typingWrap.appendChild(typingBubble);
      chatEl.appendChild(typingWrap);
      chatEl.scrollTop = chatEl.scrollHeight;

      try {
        // Construire le message en fonction de l'intent
        let message;
        if (intent === 'occurrences_pathologies_client_tous_beneficiaires') {
          message = `Occurrences des pathologies pour tous les bénéficiaires du client ${clientIdentifier} du ${start} au ${end}`;
        } else {
          message = `Occurrences des pathologies pour l'assuré principal du client ${clientIdentifier} du ${start} au ${end}`;
        }

        const body = { message, history: conversationHistory };
        const resp = await fetch('https://sogemad.com/sogemadsante/index.php/api/sogemad/query', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(body) });
        const typing = document.getElementById('typing-indicator');
        if (typing) typing.remove();

        if (!resp.ok) {
          const errorText = await resp.text();
          await renderBotMessage(`Erreur lors de la récupération des occurrences de pathologies: ${errorText || resp.statusText}`, null);
          return;
        }

        const data = await resp.json();
        const human = data.human || 'Résultats récupérés.';
        await renderBotMessage(human, data);
      } catch (e) {
        const typing = document.getElementById('typing-indicator');
        if (typing) typing.remove();
        await renderBotMessage('Erreur lors de la récupération des occurrences de pathologies : ' + e.message, null);
      } finally {
        pathologiesClientPending = null;
      }
    }

    async function runMedicamentsVendusFlow(ctx) {
      const start = ctx.start || ctx.defaultStart;
      const end = ctx.end || ctx.defaultEnd;
      const limit = ctx.limit || ctx.defaultLimit;
      const min_qty = (typeof ctx.min_qty === 'number') ? ctx.min_qty : ctx.defaultMinQty;

      // Afficher un indicateur de saisie côté bot
      const typingWrap = document.createElement('div');
      typingWrap.className = 'thread-item';
      typingWrap.id = 'typing-indicator';
      const typingAvatar = document.createElement('div');
      typingAvatar.className = 'avatar bot';
      typingAvatar.textContent = '🤖';
      const typingBubble = document.createElement('div');
      typingBubble.className = 'bubble bot';
      typingBubble.innerHTML = '<div class="typing-indicator"><span></span><span></span><span></span></div>';
      typingWrap.appendChild(typingAvatar);
      typingWrap.appendChild(typingBubble);
      chatEl.appendChild(typingWrap);
      chatEl.scrollTop = chatEl.scrollHeight;

      try {
        let resp = await fetch('https://sogemad.com/sogemadsante/index.php/api/sogemad/medicaments_plus_vendus', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ start, end, limit, min_qty })
        });

        // Fallback si l'endpoint dédié n'existe pas
        if (resp.status === 404) {
          resp = await fetch('https://sogemad.com/sogemadsante/index.php/api/sogemad/query', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              message: `Liste des ${limit} médicaments les plus vendus entre ${start} et ${end} avec QTITE >= ${min_qty}`,
              start,
              end,
              limit,
              min_qty,
              system: SYSTEM_PROMPT
            })
          });
        }

        const txt = await resp.text();
        let data = null;
        try { data = JSON.parse(txt); } catch (e) { data = { human: txt }; }
        const typingEl = document.getElementById('typing-indicator'); if (typingEl) typingEl.remove();

        if (data && (data.human || (data.rows && data.rows.length))) {
          await renderBotMessage(data.human || 'Résultats', data);
        } else if (typeof data === 'string' && data.trim()) {
          await renderBotMessage(data, null);
        } else {
          await renderBotMessage('Aucun résultat retourné pour cette période.', null);
        }
      } catch (e) {
        const typingEl = document.getElementById('typing-indicator'); if (typingEl) typingEl.remove();
        await renderBotMessage('Erreur lors de la requête : ' + (e.message || e), null);
      }
    }

    function buildTable(rows, intent, totalRows) {
      // Remplacement du tableau HTML par un rendu textuel: chaque ligne est phrased
      const wrapper = document.createElement('div');
      const list = document.createElement('div');
      list.className = 'results-list';
      list.style.cssText = 'margin-top:8px; color:var(--text-secondary); font-size:14px;';
      const rowsToDisplay = Array.isArray(rows) ? rows : [];
      rowsToDisplay.forEach(r => {
        const d = document.createElement('div');
        d.style.cssText = 'margin-bottom:8px; color:var(--text-secondary);';
        d.innerHTML = phraseRow(r);
        list.appendChild(d);
      });
      wrapper.appendChild(list);
      return { table: wrapper, totalRows: totalRows || rows.length };
    }

    /**
     * Résumer / paraphraser un jeu de lignes en une phrase lisible.
     * - Pour `pharmacie_garde` : lister 1-2 noms de pharmacie + ville/sitgeo si disponibles.
     * - Pour d'autres intents : indiquer le nombre et donner un ou deux exemples de la première colonne.
     */
    function summarizeRows(rows, intent) {
      const total = rows.length;
      if (!rows || rows.length === 0) return '';

      try {
        if (intent === 'pharmacie_garde') {
          // extraire noms et localités
          const examplesArr = rows.slice(0, 2).map(r => {
            const name = r.nompresta || r.nom_preste || r.nom || Object.values(r)[0] || '-';
            const ville = r.ville && r.ville !== '-' ? r.ville : null;
            const commune = r.commune && r.commune !== '-' ? r.commune : null;
            const sitgeo = r.sitgeo && r.sitgeo !== '-' ? r.sitgeo : null;
            const tel = r.telephone || r.presta_tel || r.tel || null;

            // Construire la chaine de localisation : ville/commune + sitgeo (si présent)
            let locPrimary = commune || ville || sitgeo || '';
            let locFull = locPrimary;
            if (locPrimary && sitgeo && String(sitgeo).toLowerCase() !== String(locPrimary).toLowerCase()) {
              // concaténer sitgeo après la ville/commune
              locFull = (locPrimary + ' ' + sitgeo).trim();
            }

            // Construire un petit bloc HTML pour chaque exemple
            let block = `<strong style="color:#0B5FFF;">${escapeHtml(name)}</strong>`;
            if (locFull) block += ` &ndash; située à <strong>${escapeHtml(String(locFull).toUpperCase())}</strong>.`;
            if (tel) {
              // normaliser le tel pour l'attribut tel (retirer espaces)
              const telAttr = String(tel).replace(/[^\d+]/g, '');
              block += `<br>📞 <a href="tel:${telAttr}" style="color:#E11D48; text-decoration:none;">${escapeHtml(String(tel))}</a> — contactez avant de vous déplacer.`;
            }
            return block;
          });

          return `J'ai trouvé ${total} pharmacie(s) de garde. Exemples :<br><br>${examplesArr.join('<br><br>')}`;
        }

        // fallback générique : nommer la première colonne et deux exemples
        const cols = Object.keys(rows[0] || {});
        const firstCol = cols[0] || 'valeur';
        const examples = rows.slice(0, 2).map(r => r[firstCol] || '-').join(' et ');
        return `J'ai trouvé ${total} ligne(s). Exemples (${firstCol}) : ${examples}.`;
      } catch (e) {
        return `J'ai trouvé ${total} ligne(s). Téléchargez le PDF pour voir le tableau complet.`;
      }
    }

    // Transformer une ligne (objet) en une phrase lisible
    function phraseRow(row) {
      try {
        // Affichage spécial pour les enfants ayant utilisé LERIN (doit être vérifié EN PREMIER)
        const codpresta = row.codpresta;
        const nompresta = row.nompresta;
        const matricule = row.matricule;
        const nomassure = row.nomassure;
        const nomcli = row.nomcli;

        // Cas spécifique : enfants consultation prénatale (a codpresta, nompresta, matricule, nomassure MAIS PAS de pr_nom ni QTITE)
        if (codpresta && nompresta && matricule && nomassure && !row.pr_nom && typeof row.QTITE === 'undefined') {
          return `<strong style="color:#059669;">Enfant:</strong> ${escapeHtml(nomassure)} <span style="color:#475569;">(${escapeHtml(matricule)})</span> • <strong style="color:#0B5FFF;">Prestataire:</strong> ${escapeHtml(nompresta)} <span style="color:#475569;">(${escapeHtml(codpresta)})</span>`;
        }

        // Cas : bons édités les nuits (a codpresta, nompresta, numbon, heure, matricule, nomassure, nomcli)
        const numbon = row.numbon;
        const heure = row.heure;
        if (codpresta && nompresta && numbon && heure && matricule && nomassure) {
          return `<strong style="color:#0B5FFF;">Centre:</strong> ${escapeHtml(nompresta)} <span style="color:#475569;">(${escapeHtml(codpresta)})</span> • <strong style="color:#059669;">Bon:</strong> ${escapeHtml(numbon)} • <strong style="color:#8B5CF6;">Heure:</strong> ${escapeHtml(heure)} — <strong style="color:#059669;">Assuré:</strong> ${escapeHtml(nomassure)} <span style="color:#475569;">(${escapeHtml(matricule)})</span> • <strong>Client:</strong> ${escapeHtml(nomcli || '-')}`;
        }

        // Cas spécifique : enfants LERIN (a codpresta, nompresta, matricule, nomassure, pr_nom MAIS PAS de QTITE)
        if (codpresta && nompresta && matricule && nomassure && row.pr_nom && row.QTITE === undefined) {
          return `<strong style="color:#0B5FFF;">Prestataire:</strong> ${escapeHtml(nompresta)} <span style="color:#475569;">(${escapeHtml(codpresta)})</span> • <strong style="color:#059669;">Enfant:</strong> ${escapeHtml(nomassure)} <span style="color:#475569;">(${escapeHtml(matricule)})</span> • <strong style="color:#8B5CF6;">Produit:</strong> ${escapeHtml(row.pr_nom)}`;
        }

        // Cas : prestataires LERIN (a codpresta, nompresta, pr_nom, QTITE)
        if (codpresta && nompresta && row.pr_nom && row.QTITE !== undefined) {
          return `<strong style="color:#0B5FFF;">Prestataire:</strong> ${escapeHtml(nompresta)} <span style="color:#475569;">(${escapeHtml(codpresta)})</span> • <strong style="color:#059669;">Produit:</strong> ${escapeHtml(row.pr_nom)} — Qtité: <strong>${escapeHtml(row.QTITE)}</strong>`;
        }

        // Cas : bons annulés par prestataires (a codpresta, nompresta, NBREBONANNULE)
        const nbBonsAnnules = row.NBREBONANNULE || row.nbrebonannule || row.nbreBonAnnule;
        if (codpresta && nompresta && nbBonsAnnules !== undefined) {
          return `<strong style="color:#0B5FFF;">Prestataire:</strong> ${escapeHtml(nompresta)} <span style="color:#475569;">(${escapeHtml(codpresta)})</span> — <strong style="color:#DC2626;">Bons annulés:</strong> ${escapeHtml(nbBonsAnnules)}`;
        }

        // Cas : consommation par famille (a matricule, nomassure, numfam, nomcli, MTSOGEMAD, NBBON)
        const numfam = row.numfam;
        const mtSogemad = row.MTSOGEMAD || row.mtsogemad;
        const nbBon = row.NBBON || row.nbbon;
        const numcli = row.numcli;

        // Cas : consommation mensuelle sans pathologie (matricule, nomassure, numfam, nomcli, mois, MTSOGEMAD, NB_BONS)
        const mois = row.mois;
        const nbBons = row.NB_BONS || row.nb_bons || row.nbBon || nbBon;
        if (mois && matricule && nomassure && numfam && mtSogemad !== undefined) {
          const montantFmt = Number(mtSogemad).toLocaleString('fr-FR');
          const nbBonsFmt = nbBons !== undefined ? nbBons : 0;
          return `<strong style="color:#0B5FFF;">Famille:</strong> ${escapeHtml(numfam)} • <strong style="color:#059669;">Chef de famille:</strong> ${escapeHtml(nomassure)} <span style="color:#475569;">(${escapeHtml(matricule)})</span> • <strong style="color:#8B5CF6;">Client:</strong> ${escapeHtml(nomcli || '-')} • <strong>Mois:</strong> ${escapeHtml(mois)} — <strong style="color:#DC2626;">Montant SOGEMAD:</strong> ${escapeHtml(montantFmt)} FCFA • <strong>Nombre de bons:</strong> ${escapeHtml(nbBonsFmt)}`;
        }

        // Cas : occurrences de pathologies (nomcli, typat, libtypat, Nbre)
        if (row.libtypat && row.Nbre !== undefined) {
          const nomcliPath = row.nomcli || '-';
          return `<strong style="color:#0B5FFF;">Client:</strong> ${escapeHtml(nomcliPath)} • <strong style="color:#059669;">Pathologie:</strong> ${escapeHtml(row.libtypat)} (${escapeHtml(row.typat || '-')}) — <strong style="color:#DC2626;">Occurrences:</strong> ${escapeHtml(row.Nbre)}`;
        }

        // Cas : bénéficiaires par filiation et produit (NOMBRE, MTREMBOURSE, MTEXCLU)
        if (row.NOMBRE !== undefined && row.MTREMBOURSE !== undefined && row.MTEXCLU !== undefined) {
          const nombre = row.NOMBRE || 0;
          const mtrembourse = row.MTREMBOURSE ? Number(row.MTREMBOURSE).toLocaleString('fr-FR') : '0';
          const mtexclu = row.MTEXCLU ? Number(row.MTEXCLU).toLocaleString('fr-FR') : '0';
          return `<strong style="color:#0B5FFF;">Nombre de bénéficiaires:</strong> ${escapeHtml(nombre)} • <strong style="color:#059669;">Montant remboursé:</strong> ${escapeHtml(mtrembourse)} FCFA • <strong style="color:#DC2626;">Montant exclu:</strong> ${escapeHtml(mtexclu)} FCFA`;
        }

        // Cas : consommation par garantie et prestataire (nomassure, numfam, libgaran, MONTCONSO)
        if (row.libgaran && row.MONTCONSO !== undefined && row.nomassure) {
          const montconso = row.MONTCONSO ? Number(row.MONTCONSO).toLocaleString('fr-FR') : '0';
          const numfam = row.numfam || '-';
          return `<strong style="color:#0B5FFF;">Famille:</strong> ${escapeHtml(numfam)} • <strong style="color:#059669;">Chef de famille:</strong> ${escapeHtml(row.nomassure)} • <strong style="color:#8B5CF6;">Garantie:</strong> ${escapeHtml(row.libgaran)} — <strong style="color:#DC2626;">Montant consommé:</strong> ${escapeHtml(montconso)} FCFA`;
        }

        // Cas spécifique : gros consommateurs pharmacie par montant (a numfam, MTSOGEMAD, numcli ET pas de nbBon)
        if (numfam && mtSogemad !== undefined && numcli !== undefined && !nbBon && matricule && nomassure) {
          return `<strong style="color:#0B5FFF;">Famille:</strong> ${escapeHtml(numfam)} • <strong style="color:#059669;">Chef de famille:</strong> ${escapeHtml(nomassure)} <span style="color:#475569;">(${escapeHtml(matricule)})</span> • <strong style="color:#8B5CF6;">Client:</strong> ${escapeHtml(nomcli || row.nomcli || '-')} — <strong style="color:#DC2626;">Montant SOGEMAD:</strong> ${escapeHtml(Number(mtSogemad).toLocaleString('fr-FR'))} FCFA`;
        }

        // Cas général : consommation par famille avec nbBon
        if (matricule && nomassure && numfam && mtSogemad !== undefined) {
          return `<strong style="color:#0B5FFF;">Famille:</strong> ${escapeHtml(numfam)} • <strong style="color:#059669;">Chef de famille:</strong> ${escapeHtml(nomassure)} <span style="color:#475569;">(${escapeHtml(matricule)})</span> • <strong style="color:#8B5CF6;">Client:</strong> ${escapeHtml(nomcli || '-')} — <strong style="color:#DC2626;">Montant SOGEMAD:</strong> ${escapeHtml(mtSogemad)} FCFA • <strong>Nombre de bons:</strong> ${escapeHtml(nbBon || 0)}`;
        }

        // Cas : prises en charge (a matricule, nomassure, numfam, datepch, TOTAL)
        const datepch = row.datepch;
        const total = row.TOTAL || row.total;
        if (matricule && nomassure && numfam && datepch && total !== undefined) {
          return `<strong style="color:#0B5FFF;">Famille:</strong> ${escapeHtml(numfam)} • <strong style="color:#059669;">Chef de famille:</strong> ${escapeHtml(nomassure)} <span style="color:#475569;">(${escapeHtml(matricule)})</span> • <strong style="color:#8B5CF6;">Date:</strong> ${escapeHtml(datepch)} — <strong style="color:#DC2626;">Montant remboursé:</strong> ${escapeHtml(total)} FCFA`;
        }

        // Affichage spécial pour les résultats de médicaments (prescrits ou vendus)
        const medName = row.nom_medicament || row.medicament || row['Nom médicament'] || row.pr_nom || row.nom || row.libelle || row.designation || row.code_medicament;
        if (medName) {
          // Champs courants
          const nbPresc = row.nb_prescriptions || row.nombre_prescriptions || row.total || row['Nombre de prescriptions'] || row['nb'] || row['Nb prescriptions'];
          const qt = row.qtite || row.qte || row['QTITE'] || row['qtite'];
          const mttotal = row.mttotal || row.mt_total || row.montant_total || row['MTTOTAL'] || row['mttotal'];
          const sogemad = row.sogemad || row['SOGEMAD'];

          // Champs assuré (pour médicaments les plus utilisés par assurés)
          const matriculeAssure = row.matricule;
          const nomassureAssure = row.nomassure;

          let extra = '';
          if (row.dci) extra += ` (DCI : ${escapeHtml(row.dci)})`;
          if (row.forme) extra += `, Forme : ${escapeHtml(row.forme)}`;
          if (row.dosage) extra += `, Dosage : ${escapeHtml(row.dosage)}`;

          // Si données de vente présentes, on les affiche, sinon on tombe sur prescriptions
          if (qt || mttotal || sogemad) {
            const parts = [];

            // Ajouter les infos assuré si présentes
            let assureInfo = '';
            if (matriculeAssure || nomassureAssure || nomcli) {
              assureInfo = `<span style="color:#475569;">Assuré:</span> `;
              if (matriculeAssure) assureInfo += `<strong>${escapeHtml(matriculeAssure)}</strong>`;
              if (nomassureAssure) assureInfo += ` (${escapeHtml(nomassureAssure)})`;
              if (nomcli) assureInfo += ` - ${escapeHtml(nomcli)}`;
              assureInfo += ' • ';
            }

            if (qt !== undefined) parts.push(`Qtité : <strong>${escapeHtml(qt)}</strong>`);
            if (mttotal !== undefined) parts.push(`Montant total : <strong>${escapeHtml(mttotal)} FCFA</strong>`);
            if (sogemad !== undefined) parts.push(`Part SOGEMAD : <strong>${escapeHtml(sogemad)} FCFA</strong>`);
            return `${assureInfo}<strong style="color:#0B5FFF;">Médicament :</strong> ${escapeHtml(medName)}${extra} — ${parts.join(' • ')}`;
          }

          return `<strong style="color:#0B5FFF;">Médicament :</strong> ${escapeHtml(medName)}${extra} — <span style="color:#475569;">Prescriptions :</span> <strong>${escapeHtml(nbPresc || '-')}</strong>`;
        }

        // Affichage générique sinon
        const parts = Object.entries(row || {}).map(([k, v]) => {
          const key = k.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
          if (v === null || v === undefined || v === '') return `${escapeHtml(key)}: -`;
          if (typeof v === 'object') v = JSON.stringify(v);
          const sv = String(v);
          if (/tel|phone|telephone|tel/i.test(k)) {
            const telAttr = sv.replace(/[^\d+]/g, '');
            return `${escapeHtml(key)}: <a href="tel:${telAttr}" style="color:#E11D48; text-decoration:none;">${escapeHtml(sv)}</a>`;
          }
          return `${escapeHtml(key)}: ${escapeHtml(sv)}`;
        }).filter(Boolean);
        return parts.join(' — ');
      } catch (e) {
        return escapeHtml(JSON.stringify(row));
      }
    }

    function generatePDF(rows, intent, title) {
      const { jsPDF } = window.jspdf;
      const doc = new jsPDF({
        orientation: 'landscape',
        unit: 'mm',
        format: 'a4'
      });

      // En-tête avec dégradé (simulé avec un rectangle coloré)
      doc.setFillColor(102, 126, 234);
      doc.rect(0, 0, doc.internal.pageSize.getWidth(), 30, 'F');

      // Titre
      doc.setTextColor(255, 255, 255);
      doc.setFontSize(20);
      doc.setFont('helvetica', 'bold');
      doc.text('SOGEMAD AI Assistant', 14, 15);

      // Sous-titre
      doc.setFontSize(12);
      doc.setFont('helvetica', 'normal');
      doc.text(title, 14, 22);

      // Date
      const dateStr = new Date().toLocaleString('fr-FR', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
      });
      doc.text(`Généré le ${dateStr}`, doc.internal.pageSize.getWidth() - 14, 22, { align: 'right' });

      // Préparer les données pour le tableau
      const cols = Object.keys(rows[0] || {});
      const headers = cols.map(c =>
        c.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase())
      );

      const data = rows.map(row => {
        return cols.map(col => {
          let value = row[col];
          if (value === null || value === undefined) return '-';
          if (typeof value === 'object') return JSON.stringify(value);
          if (typeof value === 'number' && col.toLowerCase().includes('montant')) {
            return new Intl.NumberFormat('fr-FR', {
              style: 'currency',
              currency: 'XOF',
              minimumFractionDigits: 0,
              maximumFractionDigits: 0
            }).format(value);
          }
          return String(value);
        });
      });

      // Générer le tableau avec autoTable
      doc.autoTable({
        head: [headers],
        body: data,
        startY: 35,
        theme: 'striped',
        headStyles: {
          fillColor: [102, 126, 234],
          textColor: [255, 255, 255],
          fontStyle: 'bold',
          fontSize: 10
        },
        bodyStyles: {
          textColor: [26, 32, 44],
          fontSize: 9
        },
        alternateRowStyles: {
          fillColor: [248, 249, 250]
        },
        styles: {
          cellPadding: 3,
          fontSize: 9,
          overflow: 'linebreak',
          cellWidth: 'wrap'
        },
        columnStyles: {
          0: { cellWidth: 'auto' }
        },
        margin: { top: 35, left: 14, right: 14 },
        didDrawPage: function (data) {
          // Pied de page sur chaque page
          doc.setFontSize(8);
          doc.setTextColor(128, 128, 128);
          doc.text(
            `Page ${data.pageNumber}`,
            doc.internal.pageSize.getWidth() / 2,
            doc.internal.pageSize.getHeight() - 10,
            { align: 'center' }
          );
        }
      });

      // Nom du fichier avec timestamp
      const filename = `SOGEMAD_${intent}_${new Date().toISOString().split('T')[0]}.pdf`;

      // Télécharger le PDF
      doc.save(filename);
    }

    /**
     * Liste des intents qui supportent le chargement par batch avec streaming
     */
    const streamingIntents = [
      'consommation_par_actes_prestataire',
      'consommation_par_garantie_prestataire',
      'beneficiaires_filiation_produit',
      'occurrences_pathologies_client',
      'consommation_sans_pathologie_mensuelle',
      'frequence_prises_medicaments',
      'gros_consommateurs_pharmacie'
    ];

    /**
     * Vérifie si un intent doit utiliser le streaming et l'appelle
     */
    async function checkAndHandleStreaming(data) {
      if (!data || !data.intent) return false;

      if (!streamingIntents.includes(data.intent)) return false;

      // Extraire les paramètres de la réponse
      const params = {
        start: data.start || data.meta?.start || null,
        end: data.end || data.meta?.end || null,
        numcli: data.numcli || data.meta?.numcli || null,
        codpresta: data.codpresta || data.meta?.codpresta || null,
        codprod: data.codprod || data.meta?.codprod || null,
        codefiliation: data.codefiliation || data.meta?.codefiliation || null
      };

      // Vérifier qu'on a les paramètres nécessaires
      if (!params.start || !params.end) return false;

      // Déclencher le streaming
      await handleStreamingQuery(data.intent, params);
      return true;
    }

    sendBtn.addEventListener('click', async () => {
      const text = msgEl.value.trim();
      if (!text) return;

      // Gestion d'une conversation guidée en cours (bons annulés par prestataires)
      if (bonsAnnulesPending) {
        const state = bonsAnnulesPending;
        renderUserMessage(text);
        msgEl.value = '';
        msgEl.style.height = 'auto';

        const clean = text.trim();
        if (state.step === 'start') {
          const parsed = ensureDateOrDefault(clean, state.ctx.defaultStart);
          if (!parsed) {
            await renderBotMessage('Format attendu : AAAA-MM-JJ. Réessaie.', null);
            return;
          }
          state.ctx.start = parsed;
          state.step = 'end';
          await renderBotMessage(`Date de fin ? (AAAA-MM-JJ, vide pour défaut ${state.ctx.defaultEnd})`, null);
          return;
        }

        if (state.step === 'end') {
          const parsed = ensureDateOrDefault(clean, state.ctx.defaultEnd);
          if (!parsed) {
            await renderBotMessage('Format attendu : AAAA-MM-JJ. Réessaie.', null);
            return;
          }
          state.ctx.end = parsed;
          state.step = 'limit';
          await renderBotMessage(`Nombre de résultats à afficher ? (ex: ${state.ctx.defaultLimit})`, null);
          return;
        }

        if (state.step === 'limit') {
          const val = parseInt(clean, 10);
          if (!Number.isFinite(val) || val <= 0) {
            await renderBotMessage(`Merci d'indiquer un nombre valide (ex: ${state.ctx.defaultLimit}).`, null);
            return;
          }
          state.ctx.limit = val;
          bonsAnnulesPending = null;
          await runBonsAnnulesFlow(state.ctx);
          return;
        }
      }

      // Gestion d'une conversation guidée en cours (gros consommateurs pharmacie par montant)
      if (grosConsommateursPharmacieParMontantPending) {
        const state = grosConsommateursPharmacieParMontantPending;
        renderUserMessage(text);
        msgEl.value = '';
        msgEl.style.height = 'auto';

        const clean = text.trim();
        if (state.step === 'start') {
          const parsed = ensureDateOrDefault(clean, state.ctx.defaultStart);
          if (!parsed) {
            await renderBotMessage('Format attendu : AAAA-MM-JJ. Réessaie.', null);
            return;
          }
          state.ctx.start = parsed;
          state.step = 'end';
          await renderBotMessage('Date de fin (AAAA-MM-JJ) :', null);
          return;
        }
        if (state.step === 'end') {
          const parsed = ensureDateOrDefault(clean, state.ctx.defaultEnd);
          if (!parsed) {
            await renderBotMessage('Format attendu : AAAA-MM-JJ. Réessaie.', null);
            return;
          }
          state.ctx.end = parsed;
          state.step = 'montant_min';
          await renderBotMessage('Montant minimum en FCFA ? (ex: 200000)', null);
          return;
        }
        if (state.step === 'montant_min') {
          const val = parseFloat(clean.replace(/\s/g, ''));
          if (!Number.isFinite(val) || val < 0) {
            await renderBotMessage('Merci d\'indiquer un montant valide (ex: 200000).', null);
            return;
          }
          state.ctx.montant_min = val;
          state.step = 'limit';
          await renderBotMessage(`Nombre de résultats à afficher ? (ex: ${state.ctx.defaultLimit})`, null);
          return;
        }
        if (state.step === 'limit') {
          const val = parseInt(clean, 10);
          if (!Number.isFinite(val) || val <= 0) {
            await renderBotMessage(`Merci d'indiquer un nombre valide (ex: ${state.ctx.defaultLimit}).`, null);
            return;
          }
          state.ctx.limit = val;
          grosConsommateursPharmacieParMontantPending = null;
          await runGrosConsommateursPharmacieParMontantFlow(state.ctx);
          return;
        }
      }

      // Gestion d'une conversation guidée en cours (bons édités les nuits)
      if (bonsNuitPending) {
        const state = bonsNuitPending;
        renderUserMessage(text);
        msgEl.value = '';
        msgEl.style.height = 'auto';

        const clean = text.trim();
        if (state.step === 'start') {
          const parsed = ensureDateOrDefault(clean, state.ctx.defaultStart);
          if (!parsed) {
            await renderBotMessage('Format attendu : AAAA-MM-JJ. Réessaie.', null);
            return;
          }
          state.ctx.start = parsed;
          state.step = 'end';
          await renderBotMessage('Date de fin (AAAA-MM-JJ) :', null);
          return;
        }
        if (state.step === 'end') {
          const parsed = ensureDateOrDefault(clean, state.ctx.defaultEnd);
          if (!parsed) {
            await renderBotMessage('Format attendu : AAAA-MM-JJ. Réessaie.', null);
            return;
          }
          state.ctx.end = parsed;
          state.step = 'limit';
          await renderBotMessage('Nombre maximal de résultats (ou laisse vide pour 100) :', null);
          return;
        }
        if (state.step === 'limit') {
          if (clean) {
            const num = parseInt(clean, 10);
            if (isNaN(num) || num < 1) {
              await renderBotMessage('Nombre invalide. Réessaie.', null);
              return;
            }
            state.ctx.limit = num;
          } else {
            state.ctx.limit = 100;
          }
          bonsNuitPending = null;
          await runBonsNuitFlow(state.ctx);
          return;
        }
      }

      // Gestion d'une conversation guidée en cours (enfants consultation prénatale)
      if (enfantsConsultationPrenatalePending) {
        const state = enfantsConsultationPrenatalePending;
        renderUserMessage(text);
        msgEl.value = '';
        msgEl.style.height = 'auto';

        const clean = text.trim();
        if (state.step === 'start') {
          const parsed = ensureDateOrDefault(clean, state.ctx.defaultStart);
          if (!parsed) {
            await renderBotMessage('Format attendu : AAAA-MM-JJ. Réessaie.', null);
            return;
          }
          state.ctx.start = parsed;
          state.step = 'end';
          await renderBotMessage('Date de fin (AAAA-MM-JJ) :', null);
          return;
        }
        if (state.step === 'end') {
          const parsed = ensureDateOrDefault(clean, state.ctx.defaultEnd);
          if (!parsed) {
            await renderBotMessage('Format attendu : AAAA-MM-JJ. Réessaie.', null);
            return;
          }
          state.ctx.end = parsed;
          state.step = 'limit';
          await renderBotMessage('Nombre maximal de résultats (ou laisse vide pour 100) :', null);
          return;
        }
        if (state.step === 'limit') {
          if (clean) {
            const num = parseInt(clean, 10);
            if (isNaN(num) || num < 1) {
              await renderBotMessage('Nombre invalide. Réessaie.', null);
              return;
            }
            state.ctx.limit = num;
          } else {
            state.ctx.limit = 100;
          }
          enfantsConsultationPrenatalePending = null;
          await runEnfantsConsultationPrenataleFlow(state.ctx);
          return;
        }
      }

      // Gestion d'une conversation guidée en cours (état de consommation par famille)
      if (consoFamillePending) {
        const state = consoFamillePending;
        renderUserMessage(text);
        msgEl.value = '';
        msgEl.style.height = 'auto';

        const clean = text.trim();
        if (state.step === 'start') {
          const parsed = ensureDateOrDefault(clean, state.ctx.defaultStart);
          if (!parsed) {
            await renderBotMessage('Format attendu : AAAA-MM-JJ. Réessaie.', null);
            return;
          }
          state.ctx.start = parsed;
          state.step = 'end';
          await renderBotMessage(`Date de fin ? (AAAA-MM-JJ, vide pour défaut ${state.ctx.defaultEnd})`, null);
          return;
        }

        if (state.step === 'end') {
          const parsed = ensureDateOrDefault(clean, state.ctx.defaultEnd);
          if (!parsed) {
            await renderBotMessage('Format attendu : AAAA-MM-JJ. Réessaie.', null);
            return;
          }
          state.ctx.end = parsed;
          state.step = 'limit';
          await renderBotMessage(`Nombre de résultats à afficher ? (ex: ${state.ctx.defaultLimit})`, null);
          return;
        }

        if (state.step === 'limit') {
          const val = parseInt(clean, 10);
          if (!Number.isFinite(val) || val <= 0) {
            await renderBotMessage(`Merci d'indiquer un nombre valide (ex: ${state.ctx.defaultLimit}).`, null);
            return;
          }
          state.ctx.limit = val;
          consoFamillePending = null;
          await runConsoFamilleFlow(state.ctx);
          return;
        }
      }

      // Gestion d'une conversation guidée en cours (état de consommation par famille en consultation)
      if (consoFamilleConsultationPending) {
        const state = consoFamilleConsultationPending;
        renderUserMessage(text);
        msgEl.value = '';
        msgEl.style.height = 'auto';

        const clean = text.trim();
        if (state.step === 'start') {
          const parsed = ensureDateOrDefault(clean, state.ctx.defaultStart);
          if (!parsed) {
            await renderBotMessage('Format attendu : AAAA-MM-JJ. Réessaie.', null);
            return;
          }
          state.ctx.start = parsed;
          state.step = 'end';
          await renderBotMessage(`Date de fin ? (AAAA-MM-JJ, vide pour défaut ${state.ctx.defaultEnd})`, null);
          return;
        }

        if (state.step === 'end') {
          const parsed = ensureDateOrDefault(clean, state.ctx.defaultEnd);
          if (!parsed) {
            await renderBotMessage('Format attendu : AAAA-MM-JJ. Réessaie.', null);
            return;
          }
          state.ctx.end = parsed;
          state.step = 'limit';
          await renderBotMessage(`Nombre de résultats à afficher ? (ex: ${state.ctx.defaultLimit})`, null);
          return;
        }

        if (state.step === 'limit') {
          const val = parseInt(clean, 10);
          if (!Number.isFinite(val) || val <= 0) {
            await renderBotMessage(`Merci d'indiquer un nombre valide (ex: ${state.ctx.defaultLimit}).`, null);
            return;
          }
          state.ctx.limit = val;
          consoFamilleConsultationPending = null;
          await runConsoFamilleConsultationFlow(state.ctx);
          return;
        }
      }

      // Gestion d'une conversation guidée en cours (état de consommation prises en charge)
      if (consoPrisesChargePending) {
        const state = consoPrisesChargePending;
        renderUserMessage(text);
        msgEl.value = '';
        msgEl.style.height = 'auto';

        const clean = text.trim();
        if (state.step === 'start') {
          const parsed = ensureDateOrDefault(clean, state.ctx.defaultStart);
          if (!parsed) {
            await renderBotMessage('Format attendu : AAAA-MM-JJ. Réessaie.', null);
            return;
          }
          state.ctx.start = parsed;
          state.step = 'end';
          await renderBotMessage(`Date de fin ? (AAAA-MM-JJ, vide pour défaut ${state.ctx.defaultEnd})`, null);
          return;
        }

        if (state.step === 'end') {
          const parsed = ensureDateOrDefault(clean, state.ctx.defaultEnd);
          if (!parsed) {
            await renderBotMessage('Format attendu : AAAA-MM-JJ. Réessaie.', null);
            return;
          }
          state.ctx.end = parsed;
          state.step = 'limit';
          await renderBotMessage(`Nombre de résultats à afficher ? (ex: ${state.ctx.defaultLimit})`, null);
          return;
        }

        if (state.step === 'limit') {
          const val = parseInt(clean, 10);
          if (!Number.isFinite(val) || val <= 0) {
            await renderBotMessage(`Merci d'indiquer un nombre valide (ex: ${state.ctx.defaultLimit}).`, null);
            return;
          }
          state.ctx.limit = val;
          consoPrisesChargePending = null;
          await runConsoPrisesChargeFlow(state.ctx);
          return;
        }
      }

      // Gestion d'une conversation guidée en cours (enfants ayant utilisé LERIN)
      if (enfantLerinPending) {
        const state = enfantLerinPending;
        renderUserMessage(text);
        msgEl.value = '';
        msgEl.style.height = 'auto';

        const clean = text.trim();
        if (state.step === 'start') {
          const parsed = ensureDateOrDefault(clean, state.ctx.defaultStart);
          if (!parsed) {
            await renderBotMessage('Format attendu : AAAA-MM-JJ. Réessaie.', null);
            return;
          }
          state.ctx.start = parsed;
          state.step = 'end';
          await renderBotMessage(`Date de fin ? (AAAA-MM-JJ, vide pour défaut ${state.ctx.defaultEnd})`, null);
          return;
        }

        if (state.step === 'end') {
          const parsed = ensureDateOrDefault(clean, state.ctx.defaultEnd);
          if (!parsed) {
            await renderBotMessage('Format attendu : AAAA-MM-JJ. Réessaie.', null);
            return;
          }
          state.ctx.end = parsed;
          state.step = 'limit';
          await renderBotMessage(`Nombre de résultats à afficher ? (ex: ${state.ctx.defaultLimit})`, null);
          return;
        }

        if (state.step === 'limit') {
          const val = parseInt(clean, 10);
          if (!Number.isFinite(val) || val <= 0) {
            await renderBotMessage(`Merci d'indiquer un nombre valide (ex: ${state.ctx.defaultLimit}).`, null);
            return;
          }
          state.ctx.limit = val;
          enfantLerinPending = null;
          await runEnfantLerinFlow(state.ctx);
          return;
        }
      }

      // Gestion d'une conversation guidée en cours (prestataires ayant prescrit LERIN)
      if (prestataireLerinPending) {
        const state = prestataireLerinPending;
        renderUserMessage(text);
        msgEl.value = '';
        msgEl.style.height = 'auto';

        const clean = text.trim();
        if (state.step === 'start') {
          const parsed = ensureDateOrDefault(clean, state.ctx.defaultStart);
          if (!parsed) {
            await renderBotMessage('Format attendu : AAAA-MM-JJ. Réessaie.', null);
            return;
          }
          state.ctx.start = parsed;
          state.step = 'end';
          await renderBotMessage(`Date de fin ? (AAAA-MM-JJ, vide pour défaut ${state.ctx.defaultEnd})`, null);
          return;
        }

        if (state.step === 'end') {
          const parsed = ensureDateOrDefault(clean, state.ctx.defaultEnd);
          if (!parsed) {
            await renderBotMessage('Format attendu : AAAA-MM-JJ. Réessaie.', null);
            return;
          }
          state.ctx.end = parsed;
          state.step = 'limit';
          await renderBotMessage(`Nombre de résultats à afficher ? (ex: ${state.ctx.defaultLimit})`, null);
          return;
        }

        if (state.step === 'limit') {
          const val = parseInt(clean, 10);
          if (!Number.isFinite(val) || val <= 0) {
            await renderBotMessage(`Merci d'indiquer un nombre valide (ex: ${state.ctx.defaultLimit}).`, null);
            return;
          }
          state.ctx.limit = val;
          prestataireLerinPending = null;
          await runPrestataireLerinFlow(state.ctx);
          return;
        }
      }

      // Gestion d'une conversation guidée en cours (médicaments les plus utilisés par assurés)
      if (medsUtilisesPending) {
        const state = medsUtilisesPending;
        renderUserMessage(text);
        msgEl.value = '';
        msgEl.style.height = 'auto';

        const clean = text.trim();
        if (state.step === 'start') {
          const parsed = ensureDateOrDefault(clean, state.ctx.defaultStart);
          if (!parsed) {
            await renderBotMessage('Format attendu : AAAA-MM-JJ. Réessaie.', null);
            return;
          }
          state.ctx.start = parsed;
          state.step = 'end';
          await renderBotMessage(`Date de fin ? (AAAA-MM-JJ, vide pour défaut ${state.ctx.defaultEnd})`, null);
          return;
        }

        if (state.step === 'end') {
          const parsed = ensureDateOrDefault(clean, state.ctx.defaultEnd);
          if (!parsed) {
            await renderBotMessage('Format attendu : AAAA-MM-JJ. Réessaie.', null);
            return;
          }
          state.ctx.end = parsed;
          state.step = 'limit';
          await renderBotMessage(`Nombre de résultats à afficher ? (ex: ${state.ctx.defaultLimit})`, null);
          return;
        }

        if (state.step === 'limit') {
          const val = parseInt(clean, 10);
          if (!Number.isFinite(val) || val <= 0) {
            await renderBotMessage(`Merci d'indiquer un nombre valide (ex: ${state.ctx.defaultLimit}).`, null);
            return;
          }
          state.ctx.limit = val;
          medsUtilisesPending = null;
          await runMedicamentsUtilisesFlow(state.ctx);
          return;
        }
      }

      // Gestion d'une conversation guidée en cours (médicaments les plus vendus)
      if (medsVendusPending) {
        const state = medsVendusPending;
        renderUserMessage(text);
        msgEl.value = '';
        msgEl.style.height = 'auto';

        const clean = text.trim();
        if (state.step === 'limit') {
          const val = parseInt(clean, 10);
          if (!Number.isFinite(val) || val <= 0) {
            await renderBotMessage(`Merci d'indiquer un nombre valide (ex: ${state.ctx.defaultLimit}).`, null);
            return;
          }
          state.ctx.limit = val;
          if (state.ctx.start && state.ctx.end) {
            state.step = 'min_qty';
            await renderBotMessage('Donne moi une quantité ? (ex: 50, vide ou 0 pour tout)', null);
            return;
          }
          state.step = 'start';
          await renderBotMessage(`Date de début ? (AAAA-MM-JJ, vide pour défaut ${state.ctx.defaultStart})`, null);
          return;
        }

        if (state.step === 'start') {
          const parsed = ensureDateOrDefault(clean, state.ctx.defaultStart);
          if (!parsed) {
            await renderBotMessage('Format attendu : AAAA-MM-JJ. Réessaie.', null);
            return;
          }
          state.ctx.start = parsed;
          state.step = 'end';
          await renderBotMessage(`Date de fin ? (AAAA-MM-JJ, vide pour défaut ${state.ctx.defaultEnd})`, null);
          return;
        }

        if (state.step === 'end') {
          const parsed = ensureDateOrDefault(clean, state.ctx.defaultEnd);
          if (!parsed) {
            await renderBotMessage('Format attendu : AAAA-MM-JJ. Réessaie.', null);
            return;
          }
          state.ctx.end = parsed;
          state.step = 'min_qty';
          await renderBotMessage('Donne moi une quantité ? (ex: 50, vide ou 0 pour tout)', null);
          return;
        }

        if (state.step === 'min_qty') {
          const val = clean === '' ? state.ctx.defaultMinQty : parseInt(clean, 10);
          if (!Number.isFinite(val) || val < 0) {
            await renderBotMessage('Saisis un nombre >= 0.', null);
            return;
          }
          state.ctx.min_qty = val;
          medsVendusPending = null;
          await runMedicamentsVendusFlow(state.ctx);
          return;
        }
      }


      // Gestion du flux guidé pour les pathologies par client
      if (pathologiesClientPending) {
        const state = pathologiesClientPending;
        renderUserMessage(text);
        msgEl.value = '';
        msgEl.style.height = 'auto';

        const clean = text.trim();
        // L'utilisateur a fourni le nom/numéro du client
        if (state.step === 'client') {
          state.ctx.clientIdentifier = clean;
          pathologiesClientPending = null;
          await runPathologiesClientFlow(state.ctx);
          return;
        }
      }

      // Détection des mots-clés pour médecin
      const medecinRegex = /(ajouter|ins[ée]rer|importer)\s+m[ée]decin/i;
      if (medecinRegex.test(text)) {
        renderUserMessage(text);
        msgEl.value = '';
        msgEl.style.height = 'auto';
        // Récupérer le nom du prestataire connecté
        let nompresta = '';
        if (window.nompresta) {
          nompresta = window.nompresta;
        } else if (document.body && document.body.dataset && document.body.dataset.nompresta) {
          nompresta = document.body.dataset.nompresta;
        }
        let corpsTexte = '';

          corpsTexte = 'Merci de joindre le fichier CSV des médecins à importer.';

        // Personnalisez ici l'adresse destinataire si besoin
        const destinataire = 'angek473@gmail.com';
        const sujet = encodeURIComponent('Ajout de médecin SOGEMAD');
        const corps = encodeURIComponent(corpsTexte);
        const gmailUrl = `https://mail.google.com/mail/?view=cm&fs=1&tf=1&to=${destinataire}&su=${sujet}&body=${corps}`;
        window.open(gmailUrl, '_blank');
        window.open(`mailto:${destinataire}?subject=${sujet}&body=${corps}`, '_blank');
        await renderBotMessage("J'ai ouvert Gmail et votre client mail pour l'importation des médecins, avec le mail pré-rempli. Merci de joindre le fichier CSV et d'envoyer le mail.", null);
        return;
      }

      // Détection des gros consommateurs en pharmacie par montant
      const grosConsommateursPharmacieParMontantRegex = /gros\s+(consommateurs?|consommation).*pharmacie|consommateurs?.*montant|montant.*sup[ée]rieur|famille.*consomm[ée].*montant/i;
      if (grosConsommateursPharmacieParMontantRegex.test(text)) {
        renderUserMessage(text);
        msgEl.value = '';
        msgEl.style.height = 'auto';
        const today = new Date();
        const year = today.getFullYear();
        const month = String(today.getMonth() + 1).padStart(2, '0');
        const day = String(today.getDate()).padStart(2, '0');
        const defaultStart = `${year}-${month}-01`;
        const defaultEnd = `${year}-${month}-${day}`;
        const defaultLimit = 100;

        // Essayer d'extraire la période du message
        const period = extractPeriodFromText(text);

        if (period && period.start && period.end) {
          // Période trouvée, exécuter directement sans demander la date
          sendBtn.disabled = true;
          sendBtn.textContent = 'Envoi...';
          await runGrosConsommateursPharmacieParMontantFlow({ start: period.start, end: period.end, limit: defaultLimit });
          sendBtn.disabled = false;
          sendBtn.textContent = 'Envoyer';
          return;
        }

        grosConsommateursPharmacieParMontantPending = {
          step: 'start',
          ctx: { defaultStart, defaultEnd, defaultLimit }
        };
        await renderBotMessage('Date de début de la période (AAAA-MM-JJ) :', null);
        return;
      }

      // Détection des centres éditant les bons les nuits
      const bonsNuitRegex = /bons?.*nuit|centres?.*nuit|nuit.*bons?/i;
      if (bonsNuitRegex.test(text)) {
        renderUserMessage(text);
        msgEl.value = '';
        msgEl.style.height = 'auto';

        const today = new Date();
        const defaultEnd = today.toISOString().slice(0, 10);
        const defaultStart = new Date(today.getFullYear(), today.getMonth(), 1).toISOString().slice(0, 10);

        // Essayer d'extraire la période du message
        const period = extractPeriodFromText(text);

        if (period && period.start && period.end) {
          // Période trouvée, exécuter directement sans demander la date
          sendBtn.disabled = true;
          sendBtn.textContent = 'Envoi...';
          await runBonsNuitFlow({ start: period.start, end: period.end, limit: 100 });
          sendBtn.disabled = false;
          sendBtn.textContent = 'Envoyer';
          return;
        }

        bonsNuitPending = {
          step: 'start',
          ctx: { defaultStart, defaultEnd }
        };
        await renderBotMessage('Date de début (AAAA-MM-JJ) :', null);
        return;
      }

      // Détection des enfants consultation prénatale
      const enfantsPrenataleRegex = /enfants?.*consultation.*pr[ée]natale?/i;
      if (enfantsPrenataleRegex.test(text)) {
        renderUserMessage(text);
        msgEl.value = '';
        msgEl.style.height = 'auto';

        const today = new Date();
        const defaultEnd = today.toISOString().slice(0, 10);
        const defaultStart = new Date(today.getFullYear(), today.getMonth(), 1).toISOString().slice(0, 10);
        const defaultLimit = 100;

        // Essayer d'extraire la période du message
        const period = extractPeriodFromText(text);

        if (period && period.start && period.end) {
          enfantsConsultationPrenatalePending = {
            step: 'limit',
            ctx: { defaultStart, defaultEnd, start: period.start, end: period.end }
          };
          await renderBotMessage('Nombre maximal de résultats (ou laisse vide pour 100) :', null);
          return;
        }

        enfantsConsultationPrenatalePending = {
          step: 'start',
          ctx: { defaultStart, defaultEnd }
        };
        await renderBotMessage('Date de début (AAAA-MM-JJ) :', null);
        return;
      }

      // Détection des médicaments les plus vendus (conversation guidée)
      // Tolérer les formulations sans "pharmacie" (ex: "médicaments les plus vendus ...")
      const medsVendusRegex = /m[ée]dicaments?.*plus\s+vendus?/i;
      if (medsVendusRegex.test(text)) {
        renderUserMessage(text);
        msgEl.value = '';
        msgEl.style.height = 'auto';

        const today = new Date();
        const defaultEnd = today.toISOString().slice(0, 10);
        const defaultStart = new Date(today.getFullYear(), today.getMonth(), 1).toISOString().slice(0, 10);
        const defaultLimit = 10;
        const defaultMinQty = 0;

        // Essayer d'extraire la période du message
        const period = extractPeriodFromText(text);

        medsVendusPending = {
          step: 'limit',
          ctx: {
            defaultStart,
            defaultEnd,
            defaultLimit,
            defaultMinQty,
            ...(period && period.start && period.end ? { start: period.start, end: period.end } : {})
          }
        };

        await renderBotMessage(`Combien de médicaments souhaites-tu afficher ? (ex: ${defaultLimit})`, null);
        return;
      }

      // Détection des médicaments les plus utilisés par assurés (conversation guidée)
      const medsUtilisesRegex = /m[ée]dicaments?.*plus\s+(utilis[ée]?s?|consomm[ée]?s?)\s+(par\s+)?(assur[ée]?s?|b[ée]n[ée]ficiaires?)/i;
      if (medsUtilisesRegex.test(text)) {
        renderUserMessage(text);
        msgEl.value = '';
        msgEl.style.height = 'auto';

        const today = new Date();
        const defaultEnd = today.toISOString().slice(0, 10);
        const defaultStart = new Date(today.getFullYear(), today.getMonth(), 1).toISOString().slice(0, 10);
        const defaultLimit = 20;

        // Essayer d'extraire la période du message
        const period = extractPeriodFromText(text);

        if (period && period.start && period.end) {
          medsUtilisesPending = {
            step: 'limit',
            ctx: { defaultStart, defaultEnd, defaultLimit, start: period.start, end: period.end }
          };

          await renderBotMessage(`Nombre de résultats à afficher ? (ex: ${defaultLimit})`, null);
          return;
        }

        medsUtilisesPending = {
          step: 'start',
          ctx: { defaultStart, defaultEnd, defaultLimit }
        };

        await renderBotMessage(`Date de début ? (AAAA-MM-JJ, vide pour défaut ${defaultStart})`, null);
        return;
      }

      // Détection de la consommation prises en charge (conversation guidée)
      const consoPrisesChargeRegex = /(consommation|conso)\s+(en\s+)?(prise|prises)\s+(en\s+)?charge|(dentaire|optique|maternit[ée]|r[ée][ée]ducation)/i;
      if (consoPrisesChargeRegex.test(text)) {
        renderUserMessage(text);
        msgEl.value = '';
        msgEl.style.height = 'auto';

        const today = new Date();
        const defaultEnd = today.toISOString().slice(0, 10);
        const defaultStart = new Date(today.getFullYear(), today.getMonth(), 1).toISOString().slice(0, 10);
        const defaultLimit = 100;

        // Essayer d'extraire la période du message
        const period = extractPeriodFromText(text);

        if (period && period.start && period.end) {
          // Période trouvée, exécuter directement sans demander la date
          sendBtn.disabled = true;
          sendBtn.textContent = 'Envoi...';
          await runConsoPrisesChargeFlow({ start: period.start, end: period.end, limit: defaultLimit });
          sendBtn.disabled = false;
          sendBtn.textContent = 'Envoyer';
          return;
        }

        consoPrisesChargePending = {
          step: 'start',
          ctx: { defaultStart, defaultEnd, defaultLimit }
        };

        await renderBotMessage(`Date de début ? (AAAA-MM-JJ, vide pour défaut ${defaultStart})`, null);
        return;
      }

      // Détection des prestataires ayant prescrit LERIN par période (conversation guidée)
      const prestataireLerinRegex = /prestataires?\s+(ayant\s+)?(prescrit|donn[ée])\s+(lerin|l[ée]rin)/i;
      if (prestataireLerinRegex.test(text)) {
        renderUserMessage(text);
        msgEl.value = '';
        msgEl.style.height = 'auto';

        const today = new Date();
        const defaultEnd = today.toISOString().slice(0, 10);
        const defaultStart = new Date(today.getFullYear(), today.getMonth(), 1).toISOString().slice(0, 10);
        const defaultLimit = 50;

        // Essayer d'extraire la période du message
        const period = extractPeriodFromText(text);

        if (period && period.start && period.end) {
          // Période trouvée, exécuter directement sans demander la date
          sendBtn.disabled = true;
          sendBtn.textContent = 'Envoi...';
          await runPrestataireLerinFlow({ start: period.start, end: period.end, limit: defaultLimit });
          sendBtn.disabled = false;
          sendBtn.textContent = 'Envoyer';
          return;
        }

        prestataireLerinPending = {
          step: 'start',
          ctx: { defaultStart, defaultEnd, defaultLimit }
        };

        await renderBotMessage(`Date de début ? (AAAA-MM-JJ, vide pour défaut ${defaultStart})`, null);
        return;
      }

      // Détection des enfants ayant utilisé LERIN par prestataire (conversation guidée)
      const enfantLerinRegex = /enfants?\s+(ayant\s+)?(utilis[ée]|re[çc]u|pris)\s+(lerin|l[ée]rin)/i;
      if (enfantLerinRegex.test(text)) {
        renderUserMessage(text);
        msgEl.value = '';
        msgEl.style.height = 'auto';

        const today = new Date();
        const defaultEnd = today.toISOString().slice(0, 10);
        const defaultStart = new Date(today.getFullYear(), today.getMonth(), 1).toISOString().slice(0, 10);
        const defaultLimit = 100;

        // Essayer d'extraire la période du message
        const period = extractPeriodFromText(text);

        if (period && period.start && period.end) {
          // Période trouvée, exécuter directement sans demander la date
          sendBtn.disabled = true;
          sendBtn.textContent = 'Envoi...';
          await runEnfantLerinFlow({ start: period.start, end: period.end, limit: defaultLimit });
          sendBtn.disabled = false;
          sendBtn.textContent = 'Envoyer';
          return;
        }

        enfantLerinPending = {
          step: 'start',
          ctx: { defaultStart, defaultEnd, defaultLimit }
        };

        await renderBotMessage(`Date de début ? (AAAA-MM-JJ, vide pour défaut ${defaultStart})`, null);
        return;
      }

      // Détection des bons annulés par prestataires (conversation guidée)
      const bonsAnnulesRegex = /bons?\s+annul[ée]?s?\s+(par\s+)?(prestataires?|prestataire)/i;
      if (bonsAnnulesRegex.test(text)) {
        renderUserMessage(text);
        msgEl.value = '';
        msgEl.style.height = 'auto';

        const today = new Date();
        const defaultEnd = today.toISOString().slice(0, 10);
        const defaultStart = new Date(today.getFullYear(), today.getMonth(), 1).toISOString().slice(0, 10);
        const defaultLimit = 100;

        // Essayer d'extraire la période du message
        const period = extractPeriodFromText(text);

        if (period && period.start && period.end) {
          // Période trouvée, exécuter directement sans demander la date
          sendBtn.disabled = true;
          sendBtn.textContent = 'Envoi...';
          await runBonsAnnulesFlow({ start: period.start, end: period.end, limit: defaultLimit });
          sendBtn.disabled = false;
          sendBtn.textContent = 'Envoyer';
          return;
        }

        bonsAnnulesPending = {
          step: 'start',
          ctx: { defaultStart, defaultEnd, defaultLimit }
        };

        await renderBotMessage(`Date de début ? (AAAA-MM-JJ, vide pour défaut ${defaultStart})`, null);
        return;
      }

      // Détection de la consommation par famille en consultation (conversation guidée) - DOIT ÊTRE AVANT la version pharmacie
      const consoFamilleConsultationRegex = /(consommation|conso)\s+(par\s+)?famille\s+(en\s+)?consultation|(état|etat)\s+(de\s+)?consommation\s+(par\s+)?famille\s+(en\s+)?consultation/i;
      if (consoFamilleConsultationRegex.test(text)) {
        renderUserMessage(text);
        msgEl.value = '';
        msgEl.style.height = 'auto';

        const today = new Date();
        const defaultEnd = today.toISOString().slice(0, 10);
        const defaultStart = new Date(today.getFullYear(), today.getMonth(), 1).toISOString().slice(0, 10);
        const defaultLimit = 100;

        // Essayer d'extraire la période du message
        const period = extractPeriodFromText(text);

        if (period && period.start && period.end) {
          // Période trouvée, exécuter directement sans demander la date
          sendBtn.disabled = true;
          sendBtn.textContent = 'Envoi...';
          await runConsoFamilleConsultationFlow({ start: period.start, end: period.end, limit: defaultLimit });
          sendBtn.disabled = false;
          sendBtn.textContent = 'Envoyer';
          return;
        }

        consoFamilleConsultationPending = {
          step: 'start',
          ctx: { defaultStart, defaultEnd, defaultLimit }
        };

        await renderBotMessage(`Date de début ? (AAAA-MM-JJ, vide pour défaut ${defaultStart})`, null);
        return;
      }

      // Détection de la consommation par famille en pharmacie (conversation guidée)
      const consoFamilleRegex = /(consommation|conso)\s+(par\s+)?famille|(état|etat)\s+(de\s+)?consommation\s+(par\s+)?famille/i;
      if (consoFamilleRegex.test(text)) {
        renderUserMessage(text);
        msgEl.value = '';
        msgEl.style.height = 'auto';

        const today = new Date();
        const defaultEnd = today.toISOString().slice(0, 10);
        const defaultStart = new Date(today.getFullYear(), today.getMonth(), 1).toISOString().slice(0, 10);
        const defaultLimit = 100;

        // Essayer d'extraire la période du message
        const period = extractPeriodFromText(text);

        if (period && period.start && period.end) {
          // Période trouvée, exécuter directement sans demander la date
          sendBtn.disabled = true;
          sendBtn.textContent = 'Envoi...';
          await runConsoFamilleFlow({ start: period.start, end: period.end, limit: defaultLimit });
          sendBtn.disabled = false;
          sendBtn.textContent = 'Envoyer';
          return;
        }

        consoFamillePending = {
          step: 'start',
          ctx: { defaultStart, defaultEnd, defaultLimit }
        };

        await renderBotMessage(`Date de début ? (AAAA-MM-JJ, vide pour défaut ${defaultStart})`, null);
        return;
      }

      // Détection des médicaments les plus prescrits ce mois-ci
      const medsPrescritsRegex = /m[ée]dicaments?\s+(les\s+)?plus\s+prescrits?\s+(ce|du)\s+mois(-ci)?/i;
      if (medsPrescritsRegex.test(text)) {
        renderUserMessage(text);
        msgEl.value = '';
        msgEl.style.height = 'auto';
        // Appel direct à l'API dédiée si elle existe, sinon fallback générique
        const typingWrap = document.createElement('div');
        typingWrap.className = 'thread-item';
        typingWrap.id = 'typing-indicator';
        const typingAvatar = document.createElement('div');
        typingAvatar.className = 'avatar bot';
        typingAvatar.textContent = '🤖';
        const typingBubble = document.createElement('div');
        typingBubble.className = 'bubble bot';
        typingBubble.innerHTML = '<div class="typing-indicator"><span></span><span></span><span></span></div>';
        typingWrap.appendChild(typingAvatar);
        typingWrap.appendChild(typingBubble);
        chatEl.appendChild(typingWrap);
        chatEl.scrollTop = chatEl.scrollHeight;

        try {
          // Appel à un endpoint spécifique si disponible, sinon fallback sur /api/sogemad/query
          const today = new Date();
          const end = today.toISOString().slice(0, 10);
          const start = new Date(today.getFullYear(), today.getMonth(), 1).toISOString().slice(0, 10);
          let resp = await fetch('https://sogemad.com/sogemadsante/index.php/api/sogemad/medicaments_plus_prescrits', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ start, end, limit: 20 })
          });
          // Si l'endpoint n'existe pas (404), fallback sur /api/sogemad/query
          if (resp.status === 404) {
            resp = await fetch('https://sogemad.com/sogemadsante/index.php/api/sogemad/query', {
              method: 'POST',
              headers: { 'Content-Type': 'application/json' },
              body: JSON.stringify({ message: 'Quels sont les médicaments les plus prescrits ce mois-ci ?', start, end, limit: 20, system: SYSTEM_PROMPT })
            });
          }
          const txt = await resp.text();
          let data = null;
          try { data = JSON.parse(txt); } catch (e) { data = { human: txt }; }
          const typingEl = document.getElementById('typing-indicator'); if (typingEl) typingEl.remove();
          if (data && (data.human || (data.rows && data.rows.length))) {
            await renderBotMessage(data.human || 'Résultats', data);
          } else if (typeof data === 'string' && data.trim()) {
            await renderBotMessage(data, null);
          } else {
            await renderBotMessage('Aucune réponse du serveur ou réponse vide.', null);
          }
        } catch (e) {
          const typingEl = document.getElementById('typing-indicator'); if (typingEl) typingEl.remove();
          await renderBotMessage('Erreur lors de la connexion au serveur ou du traitement de la réponse : ' + (e.message || e), null);
        }
        return;
      }

      // Sinon, comportement normal du chat
      renderUserMessage(text);
      msgEl.value = '';
      msgEl.style.height = 'auto';
      sendBtn.disabled = true;
      sendBtn.textContent = 'Envoi...';

      // Affichage d'un indicateur de "typing" du bot
      const typingWrap = document.createElement('div');
      typingWrap.className = 'thread-item';
      typingWrap.id = 'typing-indicator';
      const typingAvatar = document.createElement('div');
      typingAvatar.className = 'avatar bot';
      typingAvatar.textContent = '🤖';
      const typingBubble = document.createElement('div');
      typingBubble.className = 'bubble bot';
      typingBubble.innerHTML = '<div class="typing-indicator"><span></span><span></span><span></span></div>';
      typingWrap.appendChild(typingAvatar);
      typingWrap.appendChild(typingBubble);
      chatEl.appendChild(typingWrap);
      chatEl.scrollTop = chatEl.scrollHeight;

      try {
        // Ajouter le message utilisateur à l'historique
        conversationHistory.push({
          role: 'user',
          content: text
        });

        // ========================================
        // ENRICHISSEMENT INTELLIGENT DU CONTEXTE
        // ========================================
        let enrichedMessage = text;

        if (conversationHistory.length >= 2) {
          const lastBotMessage = conversationHistory[conversationHistory.length - 2];
          if (lastBotMessage && lastBotMessage.role === 'assistant') {
            const botText = lastBotMessage.content.toLowerCase();
            const userText = text.toLowerCase().trim();

            // Détecter si c'est une réponse contextuelle vs une nouvelle question
            const isNewQuestion = text.includes('?') ||
                                 text.startsWith('je ') ||
                                 text.startsWith('j\'') ||
                                 text.startsWith('pouvez-vous') ||
                                 text.startsWith('peux-tu') ||
                                 text.startsWith('comment') ||
                                 text.startsWith('pourquoi') ||
                                 text.startsWith('qui') ||
                                 text.startsWith('quoi') ||
                                 text.startsWith('où') ||
                                 text.startsWith('quand') ||
                                 text.startsWith('montre') ||
                                 text.startsWith('liste') ||
                                 text.startsWith('affiche') ||
                                 text.startsWith('cherche') ||
                                 text.startsWith('trouve') ||
                                 text.length > 100;

            const isContextualAnswer = !isNewQuestion;

            console.log('🔍 Analyse intelligente du contexte:', {
              messageUtilisateur: text,
              longueur: text.length,
              dernierMessageBot: lastBotMessage.content.substring(0, 150) + '...',
              estNouvelleQuestion: isNewQuestion,
              estReponseContextuelle: isContextualAnswer
            });

            if (isContextualAnswer) {
              // Analyser les derniers messages pour extraire le contexte global
              let contextDetected = false;
              let contextType = 'unknown';

              // 1. CONTEXTE LOCALISATION (ville, commune, quartier)
              const locationKeywords = ['commune', 'localité', 'quartier', 'ville', 'zone', 'où', 'dans ma localité', 'chez', 'à'];
              const hasLocationContext = locationKeywords.some(kw => botText.includes(kw));

              if (hasLocationContext) {
                // Pharmacies de garde
                if (botText.includes('pharmacie') || botText.includes('garde')) {
                  enrichedMessage = `Pharmacies de garde à ${text}`;
                  contextType = 'pharmacie_localisation';
                  contextDetected = true;
                }
                // Prestataires par localisation
                else if (botText.includes('prestataire') || botText.includes('médecin') || botText.includes('clinique') || botText.includes('centre')) {
                  enrichedMessage = `Prestataires à ${text}`;
                  contextType = 'prestataire_localisation';
                  contextDetected = true;
                }
                // Assurés par localisation
                else if (botText.includes('assuré') || botText.includes('bénéficiaire')) {
                  enrichedMessage = `Assurés dans la localité ${text}`;
                  contextType = 'assure_localisation';
                  contextDetected = true;
                }
              }

              // 2. CONTEXTE TYPE/SPÉCIALITÉ
              const typeKeywords = ['type', 'spécialité', 'catégorie', 'genre', 'sorte', 'quelle spécialité'];
              const hasTypeContext = typeKeywords.some(kw => botText.includes(kw));

              if (!contextDetected && hasTypeContext) {
                if (botText.includes('prestataire') || botText.includes('médecin')) {
                  enrichedMessage = `Prestataires de spécialité ${text}`;
                  contextType = 'prestataire_type';
                  contextDetected = true;
                }
                else if (botText.includes('soin') || botText.includes('consultation') || botText.includes('acte')) {
                  enrichedMessage = `Consultations de type ${text}`;
                  contextType = 'consultation_type';
                  contextDetected = true;
                }
              }

              // 3. CONTEXTE MATRICULE/NUMÉRO
              const idKeywords = ['matricule', 'numéro', 'code', 'identifiant', 'id', 'numéro d\'identification'];
              const hasIdContext = idKeywords.some(kw => botText.includes(kw));

              if (!contextDetected && hasIdContext && /^\d+$/.test(text.trim())) {
                if (botText.includes('assuré') || botText.includes('bénéficiaire')) {
                  enrichedMessage = `Informations sur l'assuré avec le matricule ${text}`;
                  contextType = 'assure_matricule';
                  contextDetected = true;
                }
                else if (botText.includes('prestataire')) {
                  enrichedMessage = `Informations sur le prestataire numéro ${text}`;
                  contextType = 'prestataire_id';
                  contextDetected = true;
                }
                else {
                  enrichedMessage = `Informations sur le matricule ${text}`;
                  contextType = 'matricule_general';
                  contextDetected = true;
                }
              }

              // 4. CONTEXTE TEMPOREL (date, période, année)
              const timeKeywords = ['date', 'période', 'quand', 'année', 'mois', 'jour', 'depuis', 'entre', 'pendant'];
              const hasTimeContext = timeKeywords.some(kw => botText.includes(kw));
              const isDateFormat = text.match(/\d{4}/) || text.match(/\d{1,2}[\/\-]\d{1,2}/) ||
                                   ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre']
                                   .some(m => userText.includes(m));

              if (!contextDetected && hasTimeContext && isDateFormat) {
                enrichedMessage = `Pour la période ${text}`;
                contextType = 'periode';
                contextDetected = true;
              }

              // 5. CONTEXTE NOM (personne, assuré, prestataire)
              const nameKeywords = ['nom', 'prénom', 's\'appelle', 'appelé', 'nommé'];
              const hasNameContext = nameKeywords.some(kw => botText.includes(kw));

              if (!contextDetected && hasNameContext && !text.match(/^\d+$/)) {
                if (botText.includes('assuré') || botText.includes('bénéficiaire')) {
                  enrichedMessage = `Rechercher l'assuré nommé ${text}`;
                  contextType = 'assure_nom';
                  contextDetected = true;
                }
                else if (botText.includes('prestataire') || botText.includes('médecin')) {
                  enrichedMessage = `Rechercher le prestataire nommé ${text}`;
                  contextType = 'prestataire_nom';
                  contextDetected = true;
                }
                else {
                  enrichedMessage = `Rechercher ${text}`;
                  contextType = 'nom_general';
                  contextDetected = true;
                }
              }

              // 6. CONTEXTE QUANTITÉ/STATISTIQUES
              const statsKeywords = ['combien', 'nombre', 'statistique', 'total', 'quantité'];
              const hasStatsContext = statsKeywords.some(kw => botText.includes(kw));

              if (!contextDetected && hasStatsContext) {
                enrichedMessage = `Statistiques concernant ${text}`;
                contextType = 'statistiques';
                contextDetected = true;
              }

              // 7. CONTEXTE CHOIX/SÉLECTION (oui/non, confirmation)
              const confirmKeywords = ['oui', 'non', 'confirmer', 'valider', 'voulez-vous', 'souhaitez-vous'];
              const hasConfirmContext = confirmKeywords.some(kw => botText.includes(kw));
              const isConfirmation = ['oui', 'non', 'ok', 'd\'accord', 'parfait', 'correct'].includes(userText);

              if (!contextDetected && hasConfirmContext && isConfirmation) {
                // Trouver le sujet de la question de confirmation
                enrichedMessage = `${text} pour ${this.extractSubjectFromBotMessage(botText)}`;
                contextType = 'confirmation';
                contextDetected = true;
              }

              // 8. CONTEXTE GÉNÉRAL - Si toujours pas détecté, analyser plus profondément
              if (!contextDetected && text.length < 50) {
                // Extraire les verbes/actions du dernier message bot
                const actions = ['rechercher', 'chercher', 'trouver', 'afficher', 'lister', 'voir', 'consulter'];
                const hasActionRequest = actions.some(act => botText.includes(act));

                if (hasActionRequest) {
                  // Extraire le sujet (ce qui vient après le verbe)
                  const subject = this.extractSubjectFromBotMessage(botText);
                  if (subject) {
                    enrichedMessage = `${subject} concernant ${text}`;
                    contextType = 'action_generale';
                    contextDetected = true;
                  }
                }
              }

              // Log détaillé du résultat
              if (contextDetected) {
                console.log('✅ CONTEXTE DÉTECTÉ:', {
                  type: contextType,
                  messageOriginal: text,
                  messageEnrichi: enrichedMessage,
                  motsClésDetectés: botText.substring(0, 100)
                });
              } else {
                console.log('⚠️ Aucun contexte spécifique détecté, message envoyé tel quel:', text);
              }
            } else {
              console.log('📝 Nouvelle question détectée, pas d\'enrichissement nécessaire');
            }
          }
        }

        // Fonction helper pour extraire le sujet d'une question bot
        this.extractSubjectFromBotMessage = function(botText) {
          const patterns = [
            /(?:rechercher|chercher|trouver|afficher|lister|voir|consulter)\s+(?:les?\s+)?([^?.!]+)/i,
            /(?:quel|quelle|quels|quelles)\s+([^?.!]+)/i,
            /(?:donnez|donne|indiquez|précisez)\s+(?:moi\s+)?(?:le|la|les|votre|ton|ta)?\s*([^?.!]+)/i
          ];

          for (const pattern of patterns) {
            const match = botText.match(pattern);
            if (match && match[1]) {
              return match[1].trim();
            }
          }
          return null;
        };

        const resp = await fetch('https://sogemad.com/sogemadsante/index.php/api/sogemad/query', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            message: enrichedMessage, // Utiliser le message enrichi
            system: SYSTEM_PROMPT,
            history: conversationHistory.slice(-10) // Garder les 10 derniers échanges pour le contexte
          })
        });
        const txt = await resp.text();
        let data = null;
        try { data = JSON.parse(txt); } catch (e) { data = { human: txt }; }
        const typingEl = document.getElementById('typing-indicator'); if (typingEl) typingEl.remove();

        let botResponse = '';

        // Gestion spéciale des flux guidés déclenchés par le backend
        if (data && data.needs_client && (data.intent === 'occurrences_pathologies_client' || data.intent === 'occurrences_pathologies_client_tous_beneficiaires')) {
          // Le backend demande le client, on active le flux guidé
          // Extraire la période du message original
          const periodRegex = /(\d{4}-\d{2}-\d{2})\s+(?:au|et)\s+(\d{4}-\d{2}-\d{2})|(?:du|entre)\s+(\d{4}-\d{2}-\d{2})\s+(?:au|et)\s+(\d{4}-\d{2}-\d{2})/i;
          const periodMatch = text.match(periodRegex);
          let start = null, end = null;
          if (periodMatch) {
            start = periodMatch[1] || periodMatch[3];
            end = periodMatch[2] || periodMatch[4];
          }
          pathologiesClientPending = {
            step: 'client',
            ctx: { start, end, intent: data.intent }
          };
          botResponse = data.human || "Merci d'indiquer le numéro ou le nom du client.";
          await renderBotMessage(botResponse, null);
          conversationHistory.push({
            role: 'assistant',
            content: botResponse
          });
          sendBtn.disabled = false;
          sendBtn.textContent = 'Envoyer';
          return;
        }

        // ✨ VÉRIFIER SI C'EST UN INTENT QUI SUPPORTE LE STREAMING
        if (data && data.intent) {
          const shouldStream = await checkAndHandleStreaming(data);
          if (shouldStream) {
            // Le streaming a été activé, pas besoin de renderBotMessage
            conversationHistory.push({
              role: 'assistant',
              content: `Chargement en cours de ${data.intent}...`
            });
            sendBtn.disabled = false;
            sendBtn.textContent = 'Envoyer';
            return;
          }
        }

        if (data && (data.human || (data.rows && data.rows.length))) {
          botResponse = data.human || 'Résultats';
          await renderBotMessage(botResponse, data);
        } else if (typeof data === 'string' && data.trim()) {
          botResponse = data;
          await renderBotMessage(data, null);
        } else {
          botResponse = 'Aucune réponse du serveur ou réponse vide.';
          await renderBotMessage(botResponse, null);
        }

        // Ajouter la réponse du bot à l'historique
        conversationHistory.push({
          role: 'assistant',
          content: botResponse
        });
      } catch (e) {
        const typingEl = document.getElementById('typing-indicator'); if (typingEl) typingEl.remove();
        await renderBotMessage('Erreur lors de la connexion au serveur ou du traitement de la réponse : ' + (e.message || e), null);
      } finally {
        sendBtn.disabled = false;
        sendBtn.textContent = 'Envoyer';
      }
    });

    // Focus sur le textarea au chargement
    msgEl.focus();
    // Welcome message displayed on load
    try {
      // Message d'accueil initial pour familiariser l'utilisateur
      renderBotMessage("Bonjour ! 👋 Je suis l'assistant SOGEMAD. Je suis là pour vous aider avec vos questions sur les données SOGEMAD, mais aussi pour discuter avec vous. N'hésitez pas à me parler naturellement, comme vous le feriez avec un collègue. Comment puis-je vous aider aujourd'hui ?", null);
    } catch (e) {
      // noop
    }

    // Les salutations sont maintenant gérées par l'IA avec contexte
    // Plus besoin de détection locale

    // -------------------- Historique / Réinitialisation --------------------
    const STORAGE_KEY = 'sogemad_chat_history_v1';
    let currentConversation = [];
    let historyConversations = loadHistory();

    function addToConversation(role, text) {
      if (!text && text !== 0) return;
      currentConversation.push({ role, text: String(text), time: Date.now() });
    }

    function saveConversationToHistory() {
      if (!currentConversation || currentConversation.length === 0) return;
      const summary = currentConversation.slice(0,4).map(m => (m.role==='user'? 'U: ':'B: ')+m.text).join(' | ');
      const entry = { id: Date.now(), created: Date.now(), summary, messages: currentConversation };
      historyConversations = historyConversations || [];
      historyConversations.unshift(entry);
      // garder au maximum 50 entrées
      historyConversations = historyConversations.slice(0,50);
      localStorage.setItem(STORAGE_KEY, JSON.stringify(historyConversations));
    }

    function loadHistory() {
      try {
        const raw = localStorage.getItem(STORAGE_KEY);
        if (!raw) return [];
        return JSON.parse(raw);
      } catch (e) {
        return [];
      }
    }

    function clearHistory() {
      historyConversations = [];
      localStorage.removeItem(STORAGE_KEY);
      renderHistoryList();
    }

    function renderHistoryList() {
      const listEl = document.getElementById('history-list');
      if (!listEl) return;
      listEl.innerHTML = '';
      if (!historyConversations || historyConversations.length === 0) {
        listEl.innerHTML = '<div style="padding:8px;color:var(--text-muted);">Aucun historique enregistré.</div>';
        return;
      }
      historyConversations.forEach(h => {
        const row = document.createElement('div');
        row.style.cssText = 'padding:8px; border-bottom:1px solid rgba(0,0,0,0.04); cursor:pointer;';
        const d = new Date(h.created).toLocaleString('fr-FR');
        row.innerHTML = `<div style="font-weight:600;">${d}</div><div style="font-size:12px;color:var(--text-muted); margin-top:4px;">${escapeHtml(h.summary)}</div>`;
        row.addEventListener('click', () => { restoreConversation(h.id); });
        listEl.appendChild(row);
      });
    }

    function restoreConversation(id) {
      const entry = (historyConversations || []).find(x => x.id === id);
      if (!entry) return;
      // vider l'écran et jouer la conversation
      clearChatDOM();

      // Réinitialiser et reconstruire l'historique IA
      conversationHistory = [];

      entry.messages.forEach(m => {
        if (m.role === 'user') {
          renderUserMessage(m.text);
          conversationHistory.push({ role: 'user', content: m.text });
        } else {
          renderBotMessage(m.text, null);
          conversationHistory.push({ role: 'assistant', content: m.text });
        }
      });
      // set current conversation to the restored one
      currentConversation = JSON.parse(JSON.stringify(entry.messages));
      toggleHistory(false);
    }

    function clearChatDOM() {
      chatEl.innerHTML = '';
    }

    function resetConversation(save = true) {
      if (save) saveConversationToHistory();
      currentConversation = [];
      conversationHistory = []; // Réinitialiser aussi l'historique IA
      clearChatDOM();
      // re-display welcome
      try { renderBotMessage("Bonjour ! 👋 Je suis l'assistant SOGEMAD. Je suis là pour vous aider avec vos questions sur les données SOGEMAD, mais aussi pour discuter avec vous. N'hésitez pas à me parler naturellement, comme vous le feriez avec un collègue. Comment puis-je vous aider aujourd'hui ?", null); } catch (e) {}
    }

    function toggleHistory(show) {
      const panel = document.getElementById('history-panel');
      if (!panel) return;
      panel.classList.toggle('show', !!show);
      if (show) renderHistoryList();
    }

    // Liens UI
    const resetModal = document.getElementById('reset-modal');
    const resetCancel = document.getElementById('reset-cancel');
    const resetConfirm = document.getElementById('reset-confirm');

    function showResetModal() {
      if (resetModal) resetModal.style.display = 'flex';
    }
    function hideResetModal() {
      if (resetModal) resetModal.style.display = 'none';
    }

    document.getElementById('reset').addEventListener('click', () => {
      showResetModal();
    });

    if (resetCancel) resetCancel.addEventListener('click', hideResetModal);
    if (resetModal) resetModal.addEventListener('click', (e) => { if (e.target === resetModal) hideResetModal(); });
    if (resetConfirm) resetConfirm.addEventListener('click', () => { hideResetModal(); resetConversation(true); });

    const historyButton = document.getElementById('history');
    const closeHistoryButton = document.getElementById('close-history');
    const clearHistoryButton = document.getElementById('clear-history');

    if (historyButton) historyButton.addEventListener('click', () => { toggleHistory(true); });
    if (closeHistoryButton) closeHistoryButton.addEventListener('click', () => { toggleHistory(false); });
    if (clearHistoryButton) clearHistoryButton.addEventListener('click', () => {
      const ok = confirm('Supprimer tout l\'historique ?'); if (!ok) return; clearHistory();
    });

    // Charger l'historique au démarrage et afficher la liste minimale
    renderHistoryList();

    // Quick actions menu behaviour — position dynamically above/below button to avoid overflow
    const quickBtn = document.getElementById('quick-actions');
    const quickMenu = document.getElementById('quick-menu');
    function showQuickMenu() {
      quickMenu.style.display = 'block';
      quickMenu.style.visibility = 'hidden';
      // allow browser to compute sizes
      requestAnimationFrame(() => {
        const rect = quickBtn.getBoundingClientRect();
        const menuH = quickMenu.offsetHeight || 200;
        const spaceBelow = window.innerHeight - rect.bottom;
        const spaceAbove = rect.top;

        // default align left edge of menu to button's right edge minus menu width so it doesn't overflow to the right
        const menuWidth = quickMenu.offsetWidth || 300;
        let left = rect.right - menuWidth;
        if (left < 8) left = 8; // minimal left padding

        if (spaceBelow >= menuH + 16) {
          // place below
          quickMenu.style.top = (rect.bottom + 8) + 'px';
        } else if (spaceAbove >= menuH + 16) {
          // place above
          quickMenu.style.top = (rect.top - menuH - 8) + 'px';
        } else {
          // fallback: place where there is more space and allow scrolling
          if (spaceBelow >= spaceAbove) quickMenu.style.top = (rect.bottom + 8) + 'px';
          else quickMenu.style.top = Math.max(8, rect.top - menuH - 8) + 'px';
        }

        quickMenu.style.left = left + 'px';
        quickMenu.style.visibility = 'visible';
      });
    }

    function hideQuickMenu() {
      quickMenu.style.display = 'none';
    }

    if (quickBtn && quickMenu) {
      quickBtn.addEventListener('click', (ev) => {
        ev.stopPropagation();
        if (quickMenu.style.display === 'block') hideQuickMenu(); else showQuickMenu();
      });

      document.addEventListener('click', (e) => {
        if (!quickMenu.contains(e.target) && e.target !== quickBtn) hideQuickMenu();
      });
    }

    // Helper: format date (YYYY-MM-DD)
    function fmtDate(d) { return d.toISOString().split('T')[0]; }
    function daysAgo(days) { const d = new Date(); d.setDate(d.getDate() - days); return fmtDate(d); }

    async function callPoCEndpoint(action) {
      // Build default periods
      let body = {};
      const today = new Date();
      const end = fmtDate(today);
      if (action === 'multi_providers') {
        // Demander un grand nombre de lignes pour éviter les troncatures côté serveur
        body = { start: daysAgo(7), end, limit: 1000 };
      } else if (action === 'assures/over_plafond') {
        body = { percent: 80, start: daysAgo(0).slice(0,10), end, limit: 1000 };
      } else if (action === 'assures/consultations_threshold') {
        body = { threshold: 3, days: 7, start: daysAgo(7), end, limit: 1000 };
      } else if (action === 'assures/avg_per_bon_above_network') {
        body = { start: daysAgo(0).slice(0,10), end, limit: 1000 };
      } else if (action === 'abuse/multi_prestataires_hours') {
        body = { hours: 48, min: 3, start: daysAgo(2), end, limit: 1000 };
      } else if (action === 'abuse/multi_clinics_week') {
        body = { min: 2, start: daysAgo(7), end, limit: 1000 };
      } else if (action === 'abuse/repeated_medication') {
        body = { days: 30, min: 2, start: daysAgo(30), end, limit: 1000 };
      } else if (action === 'top_prestataires') {
        body = { start: daysAgo(30), end, limit: 1000 };
      } else if (action === 'consommation_trop') {
        body = { start: daysAgo(30), end, threshold: 100000, limit: 1000 };
      } else if (action === 'bons_annules') {
        body = { start: daysAgo(30), end, limit: 1000 };
      } else if (action === 'cheques_par_banque') {
        body = { start: daysAgo(30), end, limit: 1000 };
      } else if (action === 'siege_sessions') {
        body = { start: daysAgo(30), end, limit: 1000 };
      }

      // Show user message as action
      const humanLabel = {
        'multi_providers': 'Recherche bénéficiaires multi-prestataires',
        'top_prestataires': 'Top prestataires',
        'consommation_trop': 'Consommation élevée',
        'bons_annules': 'Bons annulés',
        'cheques_par_banque': 'Chèques par banque',
        'siege_sessions': 'Sessions siège',
        'assures/over_plafond': 'Assurés >80% plafond (période courant)',
        'assures/consultations_threshold': 'Assurés >3 consultations en 7 jours',
        'assures/avg_per_bon_above_network': 'Assurés moyenne/bon au-dessus du réseau',
        'abuse/multi_prestataires_hours': 'Assurés 3+ prestataires en 48h',
        'abuse/multi_clinics_week': 'Assurés plusieurs cliniques la même semaine',
        'abuse/repeated_medication': 'Assurés mêmes médicaments répétés'
      }[action] || action;
      renderUserMessage(humanLabel + ' — période: ' + body.start + ' → ' + body.end);

      // show typing
      const typingWrap = document.createElement('div');
      typingWrap.className = 'thread-item';
      typingWrap.id = 'typing-indicator';
      const typingAvatar = document.createElement('div');
      typingAvatar.className = 'avatar bot';
      typingAvatar.textContent = '🤖';
      const typingBubble = document.createElement('div');
      typingBubble.className = 'bubble bot';
      typingBubble.innerHTML = '<div class="typing-indicator"><span></span><span></span><span></span></div>';
      typingWrap.appendChild(typingAvatar);
      typingWrap.appendChild(typingBubble);
      chatEl.appendChild(typingWrap);
      chatEl.scrollTop = chatEl.scrollHeight;

      try {
        // Use action name as-is (routes use underscores), do not replace with slashes
        const resp = await fetch('https://sogemad.com/sogemadsante/index.php/api/sogemad/' + action, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(body)
        });

        const txt = await resp.text();
        let data = null;
        try { data = JSON.parse(txt); } catch (e) { data = { human: txt }; }

        const typingEl = document.getElementById('typing-indicator'); if (typingEl) typingEl.remove();

        if (data && (data.human || (data.rows && data.rows.length))) {
          // Attacher la spécification de requête originale pour permettre au bouton "Afficher plus" d'appeler
          // le même endpoint PoC avec pagination.
          try {
            data._request = { url: 'https://sogemad.com/sogemadsante/index.php/api/sogemad/' + action, method: 'POST', body: body };
          } catch (e) { /* noop */ }
          await renderBotMessage(data.human || 'Résultats', data);
        } else if (typeof data === 'string' && data.trim()) {
          await renderBotMessage(data, null);
        } else {
          await renderBotMessage('Aucun résultat retourné.', null);
        }
      } catch (e) {
        const typingEl = document.getElementById('typing-indicator'); if (typingEl) typingEl.remove();
        await renderBotMessage('Erreur lors de l\'appel à l\'API : ' + (e.message || e), null);
      }
    }

    // Wire action buttons
    function buildQuickBodyForAction(action) {
      const today = new Date();
      const end = fmtDate(today);
      if (action === 'multi_providers') return { start: daysAgo(7), end, limit: 1000 };
      if (action === 'assures/over_plafond') return { percent: 80, start: daysAgo(0).slice(0,10), end, limit: 1000 };
      if (action === 'assures/consultations_threshold') return { threshold: 3, days: 7, start: daysAgo(7), end, limit: 1000 };
      if (action === 'assures/avg_per_bon_above_network') return { start: daysAgo(0).slice(0,10), end, limit: 1000 };
      if (action === 'abuse/multi_prestataires_hours') return { hours: 48, min: 3, start: daysAgo(2), end, limit: 1000 };
      if (action === 'abuse/multi_clinics_week') return { min: 2, start: daysAgo(7), end, limit: 1000 };
      if (action === 'abuse/repeated_medication') return { days: 30, min: 2, start: daysAgo(30), end, limit: 1000 };
      if (action === 'top_prestataires') return { start: daysAgo(30), end, limit: 1000 };
      if (action === 'consommation_trop') return { start: daysAgo(30), end, threshold: 100000, limit: 1000 };
      if (action === 'bons_annules') return { start: daysAgo(30), end, limit: 1000 };
      if (action === 'cheques_par_banque') return { start: daysAgo(30), end, limit: 1000 };
      if (action === 'siege_sessions') return { start: daysAgo(30), end, limit: 1000 };
      return { start: daysAgo(30), end, limit: 1000 };
    }

    function buildQuickTemplate(action, body) {
      switch (action) {
        case 'multi_providers':
          return `Bénéficiaires ayant consulté plusieurs prestataires — période: ${body.start} → ${body.end}: Quels assurés ont consulté au moins 2 prestataires différents ?`;
        case 'top_prestataires':
          return `Top prestataires — période: ${body.start} → ${body.end}: Quels sont les prestataires les plus consultés (top 10) ?`;
        case 'consommation_trop':
          return `Consommation élevée — période: ${body.start} → ${body.end}: Quels assurés ont une consommation totale > ${body.threshold} ?`;
        case 'bons_annules':
          return `Bons annulés — période: ${body.start} → ${body.end}: Quels bons ont été annulés et pour quel motif ?`;
        case 'cheques_par_banque':
          return `Chèques par banque — période: ${body.start} → ${body.end}: Combien de chèques ont été émis par banque (récapitulatif) ?`;
        case 'siege_sessions':
          return `Sessions siège — période: ${body.start} → ${body.end}: Quelles sessions ont été ouvertes au siège et par quels utilisateurs ?`;
        case 'assures/over_plafond':
          return `Assurés >${body.percent}% plafond — période: ${body.start} → ${body.end}: Quels assurés ont dépassé ${body.percent}% de leur plafond ce mois ?`;
        case 'assures/consultations_threshold':
          return `Assurés >${body.threshold} consultations — période: ${body.start} → ${body.end}: Quels assurés ont eu au moins ${body.threshold} consultations en ${body.days} jours ?`;
        case 'assures/avg_per_bon_above_network':
          return `Assurés moyenne/bon au-dessus du réseau — période: ${body.start} → ${body.end}: Quels assurés ont une moyenne par bon supérieure à la moyenne réseau ?`;
        case 'abuse/multi_prestataires_hours':
          return `Assurés ${body.min}+ prestataires en ${body.hours}h — période: ${body.start} → ${body.end}: Quels assurés ont consulté au moins ${body.min} prestataires en ${body.hours} heures ?`;
        case 'abuse/multi_clinics_week':
          return `Assurés plusieurs cliniques la même semaine — période: ${body.start} → ${body.end}: Quels assurés ont consulté plusieurs cliniques pendant la même semaine ?`;
        case 'abuse/repeated_medication':
          return `Assurés mêmes médicaments répétés — période: ${body.start} → ${body.end}: Quels assurés ont reçu le même médicament plusieurs fois ?`;
        default:
          return `Requête: ${action} — période: ${body.start} → ${body.end}`;
      }
    }

    document.querySelectorAll('.action-item').forEach(btn => {
      btn.addEventListener('click', (ev) => {
        const action = btn.getAttribute('data-action');
        hideQuickMenu();
        // Alt+click exécute immédiatement comme avant
        if (ev.altKey) { callPoCEndpoint(action); return; }

        // Préparer un template de question et pré-remplir le champ de message
        const body = buildQuickBodyForAction(action);
        const template = buildQuickTemplate(action, body);
        msgEl.value = template;
        msgEl.focus();
        // mettre le caret à la fin pour faciliter l'édition
        try { msgEl.selectionStart = msgEl.selectionEnd = msgEl.value.length; } catch (e) {}
      });
    });

    /**
     * Fonction pour charger les données par streaming (Server-Sent Events)
     * Affiche les messages progressifs : "De patienter...", "Je recherche...", "J'ai enfin trouvé!"
     */
    async function handleStreamingQuery(intent, params) {
      try {
        // Afficher le message "De patienter..."
        const botMsg1 = document.createElement('div');
        botMsg1.className = 'thread-item';
        botMsg1.innerHTML = `
          <div class="avatar bot">🤖</div>
          <div class="message-container">
            <div class="bubble bot">
              <div class="bubble-content">⏳ De patienter... je fais une vérification</div>
            </div>
          </div>
        `;
        chatEl.appendChild(botMsg1);
        chatEl.scrollTop = chatEl.scrollHeight;

        const body = {
          intent,
          start: params.start,
          end: params.end,
          numcli: params.numcli,
          codpresta: params.codpresta,
          codprod: params.codprod,
          codefiliation: params.codefiliation,
          limit: null // Sans limite
        };

        const response = await fetch('https://sogemad.com/sogemadsante/index.php/api/sogemad/query-batch-streaming', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(body)
        });

        if (!response.ok) {
          throw new Error(`HTTP error! status: ${response.status}`);
        }

        // Lire le stream ligne par ligne
        const reader = response.body.getReader();
        const decoder = new TextDecoder();
        let buffer = '';
        let totalRows = 0;
        let allRows = [];
        let streamCompleted = false;

        // Mettre à jour le message initial en "je recherche..."
        botMsg1.querySelector('.bubble-content').textContent = '🔍 Je recherche toujours...';

        while (true) {
          const { done, value } = await reader.read();
          if (done) break;

          buffer += decoder.decode(value, { stream: true });
          const lines = buffer.split('\n');
          buffer = lines.pop(); // Garder la dernière ligne incomplète

          for (const line of lines) {
            if (line.startsWith('data: ')) {
              try {
                const event = JSON.parse(line.slice(6));

                if (event.type === 'start') {
                  totalRows = event.total_rows;
                  botMsg1.querySelector('.bubble-content').textContent = `🔍 Je recherche ${totalRows} lignes en ${event.total_batches} batch(es)...`;
                  chatEl.scrollTop = chatEl.scrollHeight;
                }
                else if (event.type === 'progress') {
                  botMsg1.querySelector('.bubble-content').textContent = `⏳ ${event.message}`;
                  chatEl.scrollTop = chatEl.scrollHeight;
                }
                else if (event.type === 'complete') {
                  allRows = event.rows || [];
                  streamCompleted = true;

                  // Remplacer le message de progression par le message final
                  botMsg1.remove();

                  // Afficher "J'ai enfin trouvé!"
                  const botMsg2 = document.createElement('div');
                  botMsg2.className = 'thread-item';
                  botMsg2.innerHTML = `
                    <div class="avatar bot">🤖</div>
                    <div class="message-container">
                      <div class="bubble bot">
                        <div class="bubble-content">✅ ${event.message}</div>
                      </div>
                    </div>
                  `;
                  chatEl.appendChild(botMsg2);
                  chatEl.scrollTop = chatEl.scrollHeight;

                  // Afficher les résultats
                  const resultPayload = {
                    intent,
                    human: `Résultats pour ${intent}: ${totalRows} lignes chargées`,
                    rows: allRows,
                    total_rows: allRows.length,
                    full_rows: allRows,
                    has_more: false,
                    reliable: true
                  };

                  await renderBotMessage(resultPayload.human, resultPayload);
                }
                else if (event.type === 'error') {
                  botMsg1.remove();
                  await renderBotMessage('❌ Erreur: ' + event.message, null);
                }
              } catch (e) {
                console.error('Parse error:', e, line);
              }
            }
          }
        }

        // Traiter les données restantes du buffer
        if (buffer.startsWith('data: ')) {
          try {
            const event = JSON.parse(buffer.slice(6));
            if (event.type === 'complete') {
              allRows = event.rows || [];
              if (!streamCompleted) {
                botMsg1.remove();
                await renderBotMessage(`✅ ${event.message}`, {
                  intent,
                  rows: allRows,
                  total_rows: allRows.length,
                  full_rows: allRows,
                  has_more: false,
                  reliable: true
                });
              }
            }
          } catch (e) {
            console.error('Final parse error:', e);
          }
        }
      } catch (error) {
        console.error('Streaming error:', error);
        await renderBotMessage('❌ Erreur lors du chargement: ' + error.message, null);
      }
    }
  </script>
</body>
</html>
