$(document).ready(function () {

	window.PDF_rapport = async function (pdfTitre, pdfLabel, dateDebut, dateFin, resultats, mode = 'view') {
	    const { jsPDF } = window.jspdf;

	    const doc = new jsPDF({
		    orientation: 'p',
		    unit: 'mm',
		    format: "a4"
		});

	    const pdfFilename = pdfTitre + " - " + pdfLabel + " - " + formatDateFR(dateDebut) + " au " +
	   	formatDateFR(dateFin);
	    doc.setProperties({ title: pdfFilename });

	    let yPoss = 0;
	    let yPos = 30;

	    let mLeft = 10;

	    const color1 = "#280ea0"; // Bleu
	    const color2 = "#fb0005"; // Rouge
	    const color3 = "#000000"; // Rouge

	    const color1Grph = "#190982"; // Bleu
	    const color2Grph = "#b50a0a"; // Rouge

	    const gridcolor1 = "#efefef"; // Gris ciel

	    const W = doc.internal.pageSize.getWidth();
	    const H = doc.internal.pageSize.getHeight();

	    const arondiX = 1.1;

	    // -----------------------------------------------------------------------
	    async function pageCouverture(yPos) {
	        let leftMargin = 0;

	        // === 1) Image d'en-tête ===
	        const logoSrc = "../assets/images/test/design.png";
	        const logoWidth = 380;
	        const logoHeight = 230;
	        const hero = await loadImage(logoSrc);
	        doc.addImage(hero, "PNG", leftMargin - 100, yPoss - 70, logoWidth, logoHeight);

	        // === 2) Gros titre ===
	        doc.setFont("helvetica", "bold");
	        doc.setFontSize(28);
	        doc.setTextColor(color1);

	        const mainTitle = "ASSURANCE MALADIE";
	        const mainWidth = 150;

	        const textWidthT = doc.getTextWidth(mainTitle);
	        const extraSpaceT = mainWidth - textWidthT;
	        const charSpacing = extraSpaceT / (mainTitle.length - 1);

	        let spacedTextT = "";
	        for (let i = 0; i < mainTitle.length; i++) {
	            spacedTextT += mainTitle[i];
	            if (i < mainTitle.length - 1) {
	                spacedTextT += " ".repeat(
	                    Math.max(1, Math.round(charSpacing / doc.getTextWidth(" ")))
	                );
	            }
	        }

	        doc.text(spacedTextT, W / 2, yPos + 150, { align: "center" });

	        // === Sous-titre ===
	        drawSpacedText(
	            doc,
	            pdfTitre,
	            W / 2,
	            yPos + 157,
	            mainWidth,
	            { font: "helvetica", style: "normal", size: 13, color: [40, 14, 160] }
	        );

	        function drawSpacedText(doc, text, xCenter, y, targetWidth, options = {}) {
	            const {
	                font = "helvetica",
	                style = "normal",
	                size = 18,
	                color = [0, 0, 0],
	            } = options;

	            doc.setFont(font, style);
	            doc.setFontSize(size);
	            doc.setTextColor(...color);

	            const textWidth = doc.getTextWidth(text);
	            let extraSpace = 0;
	            if (text.length > 1) {
	                extraSpace = (targetWidth - textWidth) / text.length;
	            }

	            const startX = xCenter - targetWidth / 2;
	            let cursorX = startX;
	            for (let i = 0; i < text.length; i++) {
	                const char = text[i];
	                doc.text(char, cursorX, y);
	                cursorX += doc.getTextWidth(char) + extraSpace;
	            }
	        }

	        // === 4) Bandeau bleu ===
	        // dates venant des inputs type="date"
			const dateDebutFR = formatDateFR(dateDebut);
			const dateFinFR   = formatDateFR(dateFin);

			const pillText = dateDebutFR + " AU " + dateFinFR;
	        doc.setFont("helvetica", "bold");
	        doc.setFontSize(13);

	        const textWidth = doc.getTextWidth(pillText);
	        const extraSpace = (mainWidth - textWidth) / (pillText.length - 1);

	        let spacedText = "";
	        for (let i = 0; i < pillText.length; i++) {
	            spacedText += pillText[i];
	            if (i < pillText.length - 1) {
	                spacedText += " ".repeat(
	                    Math.max(1, Math.round(extraSpace / 2))
	                );
	            }
	        }

	        const pillW = mainWidth + 16;
	        const pillH = 10;
	        const pillX = (W - pillW) / 2;
	        const pillY = yPos + 164;
	        const r = pillH / 3;

	        doc.setFillColor(color2);
	        doc.roundedRect(pillX, pillY - pillH / 2, pillW, pillH, r, r, "F");

	        doc.setTextColor(255, 255, 255);
	        doc.text(spacedText, W / 2, pillY, {
	            align: "center",
	            baseline: "middle",
	        });

	        // === 5) Référence ===
			doc.setFont("helvetica", "bold");
			doc.setFontSize(25);
			doc.setTextColor(color1);

			// Texte centré
			doc.text(pdfLabel, W / 2, pillY + 35, { align: "center" });

			// Mesurer la largeur du texte
			const textWidthL = doc.getTextWidth(pdfLabel);

			// Tracer la ligne exactement sous le texte
			doc.setDrawColor(color1);
			doc.setLineWidth(0.6);
			doc.line((W / 2) - textWidthL / 2, pillY + 38, (W / 2) + textWidthL / 2, pillY + 38);
			doc.line((W / 2) - textWidthL / 2, pillY + 25, (W / 2) + textWidthL / 2, pillY + 25);


	        // === 6) Logo du bas ===
	        const footerLogo = "../assets/images/test/logo.png";
	        const logoW = 50;
	        const logoH = 25;
	        const footer = await loadImage(footerLogo);
	        doc.addImage(footer, "PNG", W / 2 - 25, pillY + 55, logoW, logoH);
	    }

	    async function loadImage(src) {
	        return new Promise((resolve) => {
	            const img = new Image();
	            img.src = src;
	            img.onload = () => resolve(img);
	        });
	    }

	    async function titreLabel(label, color, y) {
	        // === Bandeau titre style "orange à gauche, arrondi à droite" ===
	        const title = label;
	        doc.setFont("helvetica", "bold");
	        doc.setFontSize(12);

	        // Padding autour du texte
	        const paddingX = 6;
	        const paddingY = 3;

	        // Largeur du texte
	        const textWidth = doc.getTextWidth(title);
	        const boxW = textWidth + 5 + paddingX * 2;
	        const boxH = 7;
	        const boxX = 0; // démarre complètement à gauche du PDF
	        const boxY = y;
	        const radius = boxH / 2;

	        // Bande rectangulaire (de x=0 jusqu’avant l’arrondi)
	        doc.setFillColor(color); // orange (#F7931E)
	        doc.roundedRect(boxX - 10, boxY - boxH + 2, boxW + mLeft, boxH, 3, 3, "F");

	        // Texte en blanc par-dessus
	        doc.setTextColor(255, 255, 255);
	        doc.text(title, boxX + mLeft, boxY);
	    }

	    async function afficherTexteCentre(doc, text, y, f,color = "black") {
		    const pageWidth = doc.internal.pageSize.getWidth(); // largeur page
		    const pageHeight = doc.internal.pageSize.getHeight(); // hauteur page si besoin
		    const width = pageWidth;      // on centre sur toute la largeur
		    const height = 50;            // hauteur du rectangle, tu peux ajuster
		    const fontSize = f;          // taille de police

		    doc.setFont("Helvetica", "bold");
		    doc.setFontSize(fontSize);
		    doc.setTextColor(color);

		    const textWidth = doc.getTextWidth(text);
		    const textHeight = fontSize * 0.35; // coefficient pour centrer verticalement

		    const posX = (width / 2) - (textWidth / 2);
		    const posY = y;

		    doc.text(text, posX, posY);
		}

		async function formatFCFA(prix) {

			// S'assure que c'est bien un nombre
		    const number = Number(prix) || 0;

		    // Formate avec séparateur de milliers français
		    return number.toLocaleString('fr-FR');
		}

	    async function addTable(doc, columns, body, fontS, startY, color1, customParseCell = null, extraOptions = {}) {

		    const footerHeight = 15;     // hauteur du footer (ligne + logo + texte)
	        const minBottomMargin = 0;  // marge de sécurité au-dessus du footer

	        const tableWidth = doc.internal.pageSize.getWidth() - 20; // largeur utile
	        const colCount = columns.length;
	        const colWidth = tableWidth / colCount;

	        const columnStyles = {};
	        for (let i = 0; i < colCount; i++) {
	            columnStyles[i] = { cellWidth: colWidth };
	        }

	        // === Vérifie si la zone restante est suffisante pour le tableau ===
	        if (startY + 40 > H - (footerHeight + minBottomMargin)) {
	            doc.addPage();
	            startY = 40; // recommencer plus haut
	            console.log(`Nouvelle page forcée → startY = ${startY}`);
	        }

		    doc.autoTable({
		        startY: startY,
		        head: [columns],
		        body: body,
		        theme: "grid",
		        tableWidth: tableWidth,
		        margin: { left: 10, right: 10, top: 20, bottom: 18 },

		        headStyles: {
		            fillColor: color1,
		            textColor: [255, 255, 255],
		            halign: "center",
		            valign: "middle",
		        },

		        styles: {
		            fontSize: fontS,
		            cellPadding: 1,
		            halign: "left",
		            valign: "middle",
		            // textColor: [0, 0, 0],          // 🟢 texte noir dans toutes les cellules
		            lineColor: color1,
        			lineWidth: 0.1,
		        },

		        bodyStyles: {
			        // textColor: [0, 0, 0],          // 🟢 sécurité : texte noir dans le corps
			    },

			    // Appliquer la couleur #280ea0 au header ET bordures
			    tableLineColor: color1,
			    tableLineWidth: 0.1,

		        // 🔥🔥🔥 le custom doit être ici, PAS dans didDrawPage
		        didParseCell: function (data) {

				    // --- Ton if existant ---
				    if (typeof customParseCell === "function") {
				        customParseCell(data, body);
				    }

				    // --- Ajout demandé : columnStyles ici ---
				    data.table.settings.columnStyles = {
				        0: { cellWidth: 10 }
				    };
				},

		        didDrawPage: (data) => {
	                // position finale du tableau (après rendu)
	                const cursorY = data.cursor.y;
	                // console.log(
	                //     `Page ${doc.internal.getCurrentPageInfo().pageNumber} → startY = ${startY} | cursorY = ${cursorY}`
	                // );

	                // si le tableau est descendu trop bas → forcer nouvelle page
	                if (cursorY + minBottomMargin > H - footerHeight) {
	                    doc.addPage();
	                    startY = 40;
	                    // console.log(
	                    //     `⚠️ Tableau proche du footer → on ajoute une nouvelle page, startY = ${startY}`
	                    // );
	                }
	            },

	            ...extraOptions,  // <-- ici on passe columnStyles
		    });

		    return startY;
		}

	    async function addGraphPiePDF(doc, data, layout, x, y, w, h) {
	        const scale = 3; // upscale pour meilleure qualité

	        // Création du conteneur hors écran
	        const div = document.createElement("div");
	        div.style.width = w * scale + "px";
	        div.style.height = h * scale + "px";
	        div.style.position = "absolute";
	        div.style.left = "-9999px";
	        div.style.background = "transparent"; // ✅ fond transparent
	        document.body.appendChild(div);

	        try {
	            // Génération du graphique Plotly
	            await Plotly.newPlot(div, data, layout);

	            // Export en image haute résolution
	            const imgData = await Plotly.toImage(div, {
	                format: "png",
	                width: w * scale,
	                height: h * scale,
	                scale: scale
	            });

	            // === Centrage automatique ===
	            const pageWidth = doc.internal.pageSize.getWidth();
	            const centerX = (pageWidth - w) / 2;

	            // Ajout au PDF
	            doc.addImage(imgData, "PNG", centerX, y, w, h);
	        } finally {
	            // Nettoyage
	            document.body.removeChild(div);
	        }
	    }

	    async function addGraphBarPDF(doc, data, layout, x, y, w, h) {
	        const scale = 3; // upscale pour meilleure qualité

	        const div = document.createElement("div");
	        div.style.width = w * scale + "px";
	        div.style.height = h * scale + "px";
	        div.style.position = "absolute";
	        div.style.left = "-9999px";
	        div.style.background = "transparent";
	        document.body.appendChild(div);

	        try {
	            await Plotly.newPlot(div, data, layout);

	            const imgData = await Plotly.toImage(div, {
	                format: "png",
	                width: w * scale,
	                height: h * scale,
	                scale: scale
	            });

	            const pageWidth = doc.internal.pageSize.getWidth();
	            const centerX = (pageWidth - w) / 2;

	            doc.addImage(imgData, "PNG", centerX, y, w, h);
	        } finally {
	            document.body.removeChild(div);
	        }
	    }

	    async function addGraphLineBarPDF(doc, data, layout, x, y, w, h) {
	        const scale = 3;

	        const div = document.createElement("div");
	        div.style.width = w * scale + "px";
	        div.style.height = h * scale + "px";
	        div.style.position = "absolute";
	        div.style.left = "-9999px";
	        div.style.background = "transparent";
	        // div.style.height = (h * scale + 40) + "px"; // +40px de marge haute
	        document.body.appendChild(div);

	        try {
	            await Plotly.newPlot(div, data, layout);

	            const imgData = await Plotly.toImage(div, {
	                format: "png",
	                width: w * scale,
	                height: h * scale,
	                scale: scale
	            });

	            const pageWidth = doc.internal.pageSize.getWidth();
	            const centerX = (pageWidth - w) / 2;

	            doc.addImage(imgData, "PNG", centerX, y, w, h);
	        } finally {
	            document.body.removeChild(div);
	        }
	    }

	    async function addFooter(pageNumber, totalPages, pageWidth, pageHeight) {
	        if (pageNumber < 2) return; // à partir de la page 2

	        const footerHeight = 15;
	        const y = pageHeight - footerHeight;

	        // Ligne horizontale bleue
	        doc.setDrawColor(color1); // bleu
	        doc.setLineWidth(1);
	        doc.line(10, y, pageWidth - 10, y);

	        // === Logo à gauche ===
	        // Remplace "logoBase64" par ton image en base64 (PNG ou JPG)
	        const logoSrcF = "../assets/images/test/logo.png";
	        const logoWidth = 24;
	        const logoHeight = 8;
	        const heroF = await loadImage(logoSrcF);
	        doc.addImage(heroF, "PNG", mLeft - 2, y + 3, logoWidth, logoHeight);

	        // // === Texte centré ===
	        const textFooter = pdfTitre + " - " + pdfLabel;
	        doc.setFont("helvetica", "normal");
	        doc.setCharSpace(0.3);
	        doc.setFontSize(7);
	        doc.setTextColor(color1); // bleu foncé
	        doc.text(
	            textFooter,
	            mLeft + 25,
	            y + 9,
	        );
	        doc.setCharSpace(0);

	        // // === Cercle numéro de page à droite ===
	        const circleRadius = 4;
	        const circleX = pageWidth - 15;
	        const circleY = y + 8;

	        doc.setFillColor(color1);
	        doc.circle(circleX, circleY, circleRadius, "F");

	        // // Numéro de page (blanc, centré dans le cercle)
	        doc.setTextColor(255, 255, 255);
	        doc.setFontSize(10);
	        doc.setFont("helvetica", "bold");
	        doc.text(`${pageNumber}`, circleX, circleY + 1.5, { align: "center" });
	    }

	    // -----------------------------------------------------------------------

	    function formatDateFR(dateString) {
		    const date = new Date(dateString);

		    return date.toLocaleDateString('fr-FR', {
		        day: 'numeric',
		        month: 'long',
		        year: 'numeric'
		    });
		}

	    function computeTick(maxValue, arrondi = false) {
		    if (maxValue <= 0) return 1;

		    // Tick brut
		    let rawTick = maxValue / 10;

		    // On arrondit à une valeur propre (1,2,5 * 10^n)
		    const magnitude = Math.pow(10, Math.floor(Math.log10(rawTick)));
		    const normalized = rawTick / magnitude;

		    let rounded;
		    if (normalized <= 1) rounded = 1;
		    else if (normalized <= 2) rounded = 2;
		    else if (normalized <= 5) rounded = 5;
		    else rounded = 10;

		    if (arrondi) {
		    	return rounded * magnitude;
		    }

		    return rawTick;
		}

		// -----------------------------------------------------------------------

	    async function pageConsommationsFiliation(doc, yPos, donnees) {
		    let y = yPos - 10;

		    // --- TITRE ---
		    await titreLabel(
		        "NOMBRE DE BENEFICIAIRES ET DE CONSOMMATIONS PAR FILIATION",
		        color2,
		        y
		    );

		    let utiles;

		    if (donnees.length > 0) {

			    const rows = Array.isArray(donnees) ? donnees : [];

			    // Regrouper les lignes
			    const regroup = {};

			    rows.forEach((r,i) => {
			        if (!r.libfiliation || r.libfiliation === "TOTAL") return;

			        if (!regroup[r.libfiliation]) {
			            regroup[r.libfiliation] = {
			                libfiliation: r.libfiliation,
			                nombre_total: 0,
			                nombre_beneficiaires: 0,
			                montant_total: 0
			            };
			        }

			        regroup[r.libfiliation].nombre_total += Number(r.nombre_total) || 0;
			        regroup[r.libfiliation].nombre_beneficiaires += Number(r.nombre_beneficiaires) || 0;
			        regroup[r.libfiliation].montant_total += Number(r.montant_rembourse) || 0;
			    });

			    utiles = Object.values(regroup);

			    const labels = utiles.map(r => r.libfiliation);
			    const nombre_total = utiles.map(r => r.nombre_total);
			    const beneficiaires = utiles.map(r => r.nombre_beneficiaires);

			    const data = [
				    {
				        type: "pie",
				        hole: 0.6,
				        values: nombre_total,
				        labels: labels,
				        name: "Nbre Total",
				        domain: { row: 0, column: 0 }, // premier donut
				        textinfo: "percent",
				        textposition: "inside",
				        insidetextfont: { color: "#fff", size: 11 },
				        marker: { line: { color: "#fff", width: 1 } }
				    },
				    {
				        type: "pie",
				        hole: 0.6,
				        values: beneficiaires,
				        labels: labels,
				        name: "Bénéficiaires",
				        domain: { row: 0, column: 1 }, // deuxième donut
				        textinfo: "percent",
				        textposition: "inside",
				        insidetextfont: { color: "#fff", size: 11 },
				        marker: { line: { color: "#fff", width: 1 } }
				    }
				];

				// layout
				const layout = {
				    grid: { rows: 1, columns: 2 },
				    paper_bgcolor: "rgba(0,0,0,0)",
				    plot_bgcolor: "rgba(0,0,0,0)",
				    margin: { l: 20, r: 20, t: 40, b: 60 },
				    showlegend: true,
				    legend: {
				        orientation: "h",
				        x: 0.5,
				        xanchor: "center",
				        y: -0.2,
				        font: { family: "Arial", size: 12, color: "#000" }
				    },
				    annotations: [
					    {
					        text: "Nbre Total<br>Total: " + nombre_total.reduce((a,b)=>a+b,0),
					        x: 0.19,   // ✅ centre du donut gauche
		                    y: 0.5,
		                    showarrow: false,
					        font: { size: 9, color: "#000", family: "Arial", weight: "bold" },
					        xref: 'paper',     // ou 'x domain' selon besoin
					        yref: 'paper',     // ou 'y domain'
					        align: 'center',
					    },
					    {
					        text: "Bénéficiaires<br>Total: " + beneficiaires.reduce((a,b)=>a+b,0),
					        x: 0.82,   // ✅ centre du donut droit
		                    y: 0.5,
		                    showarrow: false,
					        font: { size: 9, color: "#000", family: "Arial", weight: "bold" },
					        xref: 'paper',
					        yref: 'paper',
					        align: 'center',
					    }
					]
				};

		   		await addGraphPiePDF(doc, data, layout, null, y + 5, 200, 80);
		   	}

		    const columns = [
		    	"N°",
		        "Filiation",
		        "Nbre Total",
		        "Nbre Bénéf",
		        "Montant Total"
		    ];

		    let body = [];

		    if (donnees.length === 0) {
		        // 👉 Ligne unique : aucune donnée
		        body = [
			        [
			            {
			                content: "Aucune donnée n'a été trouvée",
			                colSpan: 5,
			                styles: {
			                    halign: "center",
			                    fontStyle: "bold",
			                    fontSize: 12,
			                    textColor: "#FFFFFF",
			                    fillColor: [114, 114, 114]
			                }
			            }
			        ]
			    ];
		    } else {
		        // 👉 Données normales
		        body = utiles.map((r, index) => [
		        	String(index + 1),
				    r.libfiliation,
				    String(r.nombre_total),
				    String(r.nombre_beneficiaires),
				    Number(r.montant_total || 0).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")
				]);

		        // 👉 Ajout de la ligne TOTAL
		        const totalConso = utiles.reduce(
		            (sum, r) => sum + Number(r.nombre_total || 0),
		            0
		        );
		        const totalBene = utiles.reduce(
		            (sum, r) => sum + Number(r.nombre_beneficiaires || 0),
		            0
		        );
		        const totalMontant = utiles.reduce(
		            (sum, r) => sum + Number(r.montant_total || 0),
		            0
		        );

		        body.push([
				    "TOTAL",
				    "",
				    totalConso,
				    totalBene,
				    totalMontant.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")
				]);
		    }

		    const customParseCell = function (data) {
		        const lastRowIndex = body.length - 1;

		        if (data.column.index === 0 && data.row.section === "body" && donnees.length > 0) {
				    data.cell.styles.fontStyle = "bold";
				    data.cell.styles.textColor = "#000000";
				}

				// Centrer le texte des colonnes
			    if ([2, 3, 4].includes(data.column.index) && data.row.section === "body" && donnees.length > 0) {
			        data.cell.styles.halign = 'center';
			    }

				// Vérifie si c'est la dernière ligne (TOTAL)
				if (data.row.index === lastRowIndex && donnees.length > 0) {
				    data.cell.styles.fontStyle = "bold";
				    data.cell.styles.fontSize = 12;
				    data.cell.styles.halign = "center";

				    if (data.column.index === 0) {
		                data.cell.colSpan = 2;
		                data.cell.styles.textColor = "#FFFFFF";
				    	data.cell.styles.fillColor = [114, 114, 114];
		            }

		            if (data.column.index === 1) {
		                data.cell.hidden = true;
		            }

		            if ([2, 3, 4].includes(data.column.index)) {
		                data.cell.styles.textColor = "#FFFFFF";
				    	data.cell.styles.fillColor = color2;
		            }
				}

		    };

		   	if (donnees.length === 0) {
		   		startY = y + 15;
		   	} else {
		   		startY = y + 100;
		   	}

		    await addTable(doc, columns, body, 10, startY, color1, customParseCell);
		}

		async function pageConsoFamilleProd(doc, yPos, donnees) {
		    let y = yPos - 10;

		    await titreLabel(
		    	"CONSOMMATION PAR FAMILLE PAR PRODUIT",
		    	color2,
		    	y
		    );

		    const rows = Array.isArray(donnees) ? donnees : [];

		    if (rows.length === 0) {
		   		await afficherTexteCentre(doc, "Aucune donnée disponible", y + 15, 15,"red");
		        return;
		   	}

		    const groupedByProduct = {};
		    rows.forEach(r => {
		        const prod = r.libfiliation || "Inconnu";
		        groupedByProduct[prod] = groupedByProduct[prod] || [];
		        groupedByProduct[prod].push(r);
		    });

		    const columns = ["N°", "Produit", "Nbre Total", "Nbre Bénéf", "Montant"];

		    startY = y + 10;

		    const pageHeight = doc.internal.pageSize.getHeight();
		    const marginBottom = 25; // marge de sécurité en bas de page
		    const topMargin = 20;

		    doc.setTextColor(0, 0, 0);

		    let productIndex = 0;

			Object.entries(groupedByProduct).forEach(([productName, productRows]) => {

			    // Avant d'écrire le texte, s'assurer que startY est valide
				if (typeof startY !== "number" || isNaN(startY)) startY = 20;

				// s'assurer que productName est une string
				const titreProduit = String(productName || "Inconnu");

			    if (productIndex > 0) { // 20 = hauteur approximative titre
			        // doc.addPage();
			        // startY = topMargin;
			    }

			    // --- Titre produit ---
			    doc.setFont("helvetica", "bold");
			    doc.setFontSize(12);
			    doc.text(titreProduit, 15, startY);
			    startY += 8;

			    // --- Construire le body du tableau ---
			    const body = [];
			    let totalNbreTotal = 0;
			    let totalNbreCons = 0;
			    let totalMontant = 0;

			    // ✅ 2ème foreach pour parcourir chaque élément du produit
			    productRows.forEach((item, index) => {
			        const nbreTotal = Number(item.nombre_total || 0);
			        totalNbreTotal += nbreTotal;

			        const nbreCons = Number(item.nombre_beneficiaires || 0);
			        totalNbreCons += nbreCons;

			        const nbreMont = Number(item.montant_rembourse || 0);
			        totalMontant += nbreMont;

			        body.push([
			            String(index + 1),
			            ((item.libprod || "Néant")).trim(),
			            Number(item.nombre_total || 0),
			            Number(item.nombre_beneficiaires || 0),
			            Number(item.montant_rembourse || 0).toString()
		                .replace(/\B(?=(\d{3})+(?!\d))/g, "."),
			        ]);
			    });

			    // --- Ligne TOTAL ---
			    body.push([
			        "TOTAL",
			        "",
			        totalNbreTotal,
			        totalNbreCons,
			        totalMontant.toString()
		                .replace(/\B(?=(\d{3})+(?!\d))/g, "."),
			    ]);

			    // --- Customisation TOTAL ---
			    const customParseCell = function (data) {
			        const lastRowIndex = body.length - 1;

			        if ([0, 1].includes(data.column.index) && data.row.section === "body" && donnees.length > 0) {
					    data.cell.styles.fontStyle = "bold";
					    data.cell.styles.textColor = "#000000";
					}

					// Centrer le texte des colonnes
				    if ([2, 3, 4].includes(data.column.index) && data.row.section === "body" && donnees.length > 0) {
				        data.cell.styles.halign = 'center';
				    }

					// Vérifie si c'est la dernière ligne (TOTAL)
					if (data.row.index === lastRowIndex && donnees.length > 0) {
					    data.cell.styles.fontStyle = "bold";
					    data.cell.styles.fontSize = 12;
					    data.cell.styles.halign = "center";

					    if (data.column.index === 0) {
			                data.cell.colSpan = 2;
			                data.cell.styles.textColor = "#FFFFFF";
					    	data.cell.styles.fillColor = [114, 114, 114];
			            }

			            if (data.column.index === 1) {
			                data.cell.hidden = true;
			            }

			            if ([2, 3, 4].includes(data.column.index)) {
			                data.cell.styles.textColor = "#FFFFFF";
					    	data.cell.styles.fillColor = color2;
			            }
					}

			    };

			    // --- Ajouter le tableau ---
			    addTable(doc, columns, body, 8, startY, color1, customParseCell);

			    // Seulement si CE N’EST PAS le dernier produit
				const isLastProduct = productIndex === Object.keys(groupedByProduct).length - 1;

				// 1️⃣ Position du bas du tableau
				const tableEndY = doc.lastAutoTable.finalY;

				if (!isLastProduct) {

				    // 2️⃣ Calcul de l’espace restant
				    const pageHeight = doc.internal.pageSize.getHeight();
				    const remainingSpace = pageHeight - tableEndY;

				    // 3️⃣ Si espace < 40 → nouvelle page
				    if (remainingSpace < 40 + 20 + 8 + 20) {
				        doc.addPage();
				        startY = 20;
				    } else {
				        startY = tableEndY + 20;
				    }

				} else {
				    // Si dernier tableau → juste continuer naturellement
				    startY = tableEndY + 20;
				}

				productIndex++;

			});
		}

		async function pageCumulFacture(doc, yPos, donnees) {
		    let y = yPos - 10;

		    await titreLabel(
		        "CUMULE DES FACTURES RECUES",
		        color2,
		        y
		    );

		    const columns = ["N°", "Prestataire", "Nombre de factures", "Montant total"];

		    let body = [];

		    if (donnees.length === 0) {
		        // 👉 Ligne unique : aucune donnée
		        body = [
			        [
			            {
			                content: "Aucune donnée n'a été trouvée",
			                colSpan: 4,
			                styles: {
			                    halign: "center",
			                    fontStyle: "bold",
			                    fontSize: 12,
			                    textColor: "#FFFFFF",
			                    fillColor: [114, 114, 114]
			                }
			            }
			        ]
			    ];
		    } else {
		        // 👉 Données normales
		        body = donnees.map((r, index) => [
		            String(index + 1),
		            r.nompresta || "",
		            String(r.nombre_factures || 0),
		            Number(r.montant_total || 0)
		                .toString()
		                .replace(/\B(?=(\d{3})+(?!\d))/g, ".")
		        ]);

		        // 👉 Ajout de la ligne TOTAL
		        const totalFactures = donnees.reduce(
		            (sum, r) => sum + Number(r.nombre_factures || 0),
		            0
		        );
		        const totalMontant = donnees.reduce(
		            (sum, r) => sum + Number(r.montant_total || 0),
		            0
		        );

		        body.push([
		            "TOTAL",
		            "",
		            String(totalFactures),
		            totalMontant
		                .toString()
		                .replace(/\B(?=(\d{3})+(?!\d))/g, ".")
		        ]);
		    }

		    const customParseCell = function (data) {
		        const lastRowIndex = body.length - 1;

		        if (data.column.index === 0 && data.row.section === "body" && donnees.length > 0) {
				    data.cell.styles.fontStyle = "bold";
				    data.cell.styles.textColor = "#000000";
				}

				// Centrer le texte des colonnes
			    if ([2, 3].includes(data.column.index) && data.row.section === "body" && donnees.length > 0) {
			        data.cell.styles.halign = 'center';
			    }

				// Vérifie si c'est la dernière ligne (TOTAL)
				if (data.row.index === lastRowIndex && donnees.length > 0) {
				    data.cell.styles.fontStyle = "bold";
				    data.cell.styles.fontSize = 12;
				    data.cell.styles.halign = "center";

				    if (data.column.index === 0) {
		                data.cell.colSpan = 2;
		                data.cell.styles.textColor = "#FFFFFF";
				    	data.cell.styles.fillColor = [114, 114, 114];
		            }

		            if (data.column.index === 1) {
		                data.cell.hidden = true;
		            }

		            if ([2, 3].includes(data.column.index)) {
		                data.cell.styles.textColor = "#FFFFFF";
				    	data.cell.styles.fillColor = color2;
		            }
				}

		    };

		    let startY = y + 10;

		    await addTable(doc, columns, body, 9, startY, color1, customParseCell);
		}

		async function pageBeneConsomer(doc, yPos, donnees) {
		    let y = yPos - 10;

		    await titreLabel(
		    	"NOMBRE DE BENEFICIAIRES PAR FILIATION PAR PRODUIT AYANT CONSOMME",
		    	color2,
		    	y
		    );

		    let startY = y + 15;

			const produits = {};

			const rows = Array.isArray(donnees) ? donnees : [];

		    if (donnees.length > 0) {

				rows.forEach((r,index) => {
				    if (!produits[r.libprod]) {
				        produits[r.libprod] = {};
				    }

				    if (!produits[r.libprod][r.libfiliation]) {
				        produits[r.libprod][r.libfiliation] = 0;
				    }

				    produits[r.libprod][r.libfiliation] += Number(r.nombre_beneficiaires) || 0;
				});

				const produitsArr = Object.entries(produits).map(([libprod, filiations]) => ({
				    libprod,
				    ...filiations
				}));

				const codeMap = {};
				const labels = produitsArr.map((p, index) => {
				    const code = "Prod " + (index + 1);
				    codeMap[code] = p.libprod;
				    return code;
				});

				function getValues(key) {
				    return produitsArr.map(p => Number(p[key]) || 0);
				}

				const valuesAdherent             = getValues("Adherent(e)");
				const valuesConjoint             = getValues("Conjoint(e)");
				const valuesEnfantMineur         = getValues("Enfant mineur");
				const valuesEnfantMineurScolaris = getValues("Enfant majeur Scolaris");
				const valuesEnfantHorsFamille    = getValues("Enfant hors famille");

				const data = [
				    {
				        type: "bar",
				        x: labels,
				        y: valuesAdherent,
				        text: valuesAdherent.map(v => v),
				        textposition: "auto",
				        name: "Adherent(e)",
				        marker: {
				            color: "#1f77b4", // bleu
				            line: { color: "#fff", width: 1 }
				        }
				    },
				    {
				        type: "bar",
				        x: labels,
				        y: valuesConjoint,
				        text: valuesConjoint.map(v => v),
				        textposition: "auto",
				        name: "Conjoint(e)",
				        marker: {
				            color: "#d62728", // rouge
				            line: { color: "#fff", width: 1 }
				        }
				    },
				    {
				        type: "bar",
				        x: labels,
				        y: valuesEnfantMineur,
				        text: valuesEnfantMineur.map(v => v),
				        textposition: "auto",
				        name: "Enfant mineur",
				        marker: {
				            color: "#ff7f0e", // orange
				            line: { color: "#fff", width: 1 }
				        }
				    },
				    {
				        type: "bar",
				        x: labels,
				        y: valuesEnfantMineurScolaris,
				        text: valuesEnfantMineurScolaris.map(v => v),
				        textposition: "auto",
				        name: "Enfant majeur Scolaris",
				        marker: {
				            color: "#2ca02c", // vert
				            line: { color: "#fff", width: 1 }
				        }
				    },
				    {
				        type: "bar",
				        x: labels,
				        y: valuesEnfantHorsFamille,
				        text: valuesEnfantHorsFamille.map(v => v),
				        textposition: "auto",
				        name: "Enfant hors famille",
				        marker: {
				            color: "#9467bd", // violet
				            line: { color: "#fff", width: 1 }
				        }
				    }
				];

				const maxVal = Math.max(
								...valuesAdherent,
								...valuesConjoint,
								...valuesEnfantMineur,
								...valuesEnfantMineurScolaris,
								...valuesEnfantHorsFamille,
								);
				const dtickBar  = computeTick(maxVal, true);

				const layout = {
				    paper_bgcolor: "rgba(0,0,0,0)",
				    plot_bgcolor: "rgba(0,0,0,0)",
				    autosize: true,
				    // margin: { l: 40, r: 20, t: 40, b: 60 },
				    margin: { l: 50, r: 50, t: 40, b: 80 }, // b augmenté un peu pour la légende
				    showlegend: true,
				    legend: {
					    orientation: "h",   // horizontal
					    yanchor: "top",
					    y: -0.3,            // position en dessous du graphe
					    xanchor: "center",
					    x: 0.5
					},
				    xaxis: {
				        title: "Catégories",
				        tickfont: { size: 12, color: "#000" },
				        showgrid: false,
				        zeroline: true,
				        showline: true,
				        linecolor: gridcolor1,
				        linewidth: 1
				    },
				    yaxis: {
				        title: "Valeurs",
				        tickfont: { size: 12, color: "#000" },
				        showgrid: false,
				        zeroline: false,
				        range: [0, maxVal * arondiX],
				        dtick: dtickBar,
				        ticks: "outside",
				        ticklen: 6,
				        tickwidth: 1,
				        tickcolor: gridcolor1,
				        showline: true,
				        linecolor: gridcolor1,
				        linewidth: 1
				    },
				    annotations: [
				        {
				            text: "Graphique",
				            xref: "paper",
				            yref: "paper",
				            x: 0.5,
				            y: 1.2,
				            showarrow: false,
				            font: { size: 14, color: "#000", family: "Arial", weight: "bold" }
				        },
				    ],
				};

			   	await addGraphBarPDF(doc, data, layout, null, y + 10, 200, 100);
			}

			const columns0 = [
			    "N°",
			    "Produit",
			    "Adherent(e)",
			    "Conjoint(e)",
			    "Enfant mineur",
			    "Enfant majeur Scolaris",
			    "Enfant hors famille"
			];

		    let body0 = [];

		    if (donnees.length === 0) {
		        // 👉 Ligne unique : aucune donnée
		        body0 = [
			        [
			            {
			                content: "Aucune donnée n'a été trouvée",
			                colSpan: 7,
			                styles: {
			                    halign: "center",
			                    fontStyle: "bold",
			                    fontSize: 12,
			                    textColor: "#FFFFFF",
			                    fillColor: [114, 114, 114]
			                }
			            }
			        ]
			    ];
		    } else {
		        // 👉 Données normales
		        body0 = Object.entries(produits).map(([libprod, filiations], index) => [
				    "Prod " + String(index + 1),                        // N°
				    libprod,                                  // Produit
				    String(filiations["Adherent(e)"] || 0),   // Adherent(e)
				    String(filiations["Conjoint(e)"] || 0),   // Conjoint(e)
				    String(filiations["Enfant mineur"] || 0), // Enfant mineur
				    String(filiations["Enfant majeur Scolaris"] || 0), // Enfant majeur Scolaris
				    String(filiations["Enfant hors famille"] || 0)     // Enfant hors famille
				]);

		        // 👉 Ajout de la ligne TOTAL
		        const totals = body0.reduce(
				    (acc, row) => {
				        acc.adherent      += Number(row[2]);
				        acc.conjoint      += Number(row[3]);
				        acc.enfantMineur  += Number(row[4]);
				        acc.enfantScol    += Number(row[5]);
				        acc.enfantHorsFam += Number(row[6]);
				        return acc;
				    },
				    { adherent: 0, conjoint: 0, enfantMineur: 0, enfantScol: 0, enfantHorsFam: 0 }
				);

		        body0.push([
				    "TOTAL",       // N°
				    "",            // Produit vide
				    totals.adherent,
				    totals.conjoint,
				    totals.enfantMineur,
				    totals.enfantScol,
				    totals.enfantHorsFam
				]);
		    }

		    const customParseCell0 = function (data) {
		        const lastRowIndex = body0.length - 1;

		        if ([0, 1].includes(data.column.index) && data.row.section === "body" && donnees.length > 0) {
				    data.cell.styles.fontStyle = "bold";
				    data.cell.styles.textColor = "#000000";
				}

				// Centrer le texte des colonnes
			    if ([2, 3, 4, 5, 6].includes(data.column.index) && data.row.section === "body" && donnees.length > 0) {
			        data.cell.styles.halign = 'center';
			    }

				// Vérifie si c'est la dernière ligne (TOTAL)
				if (data.row.index === lastRowIndex && donnees.length > 0) {
				    data.cell.styles.fontStyle = "bold";
				    data.cell.styles.fontSize = 12;
				    data.cell.styles.halign = "center";

				    if (data.column.index === 0) {
		                data.cell.colSpan = 2;
		                data.cell.styles.textColor = "#FFFFFF";
				    	data.cell.styles.fillColor = [114, 114, 114];
		            }

		            if (data.column.index === 1) {
		                data.cell.hidden = true;
		            }

		            if ([2, 3, 4, 5, 6].includes(data.column.index)) {
		                data.cell.styles.textColor = "#FFFFFF";
				    	data.cell.styles.fillColor = color2;
		            }
				}

		    };

		   	if (donnees.length === 0) {
		   		startY = y + 15;
		   	} else {
		   		startY = y + 120;
		   	}

		    await addTable(doc, columns0, body0, 9, startY, color1, customParseCell0,{
			    columnStyles: {
			    	0: { cellWidth: 15 },
				    2: { cellWidth: 20 },
				    3: { cellWidth: 20 },
				    4: { cellWidth: 20 },
				    5: { cellWidth: 20 },
				    6: { cellWidth: 20 },
				}
			});

		   	// if (donnees.length === 0) {
		   	// 	return;
		   	// }

		   	// doc.addPage();

		    // const groupedByProduct = {};
		    // rows.forEach(r => {
		    //     const prod = r.libfiliation || "Inconnu";
		    //     groupedByProduct[prod] = groupedByProduct[prod] || [];
		    //     groupedByProduct[prod].push(r);
		    // });

		    // const columns = ["N°", "Produit", "Nombre de bénéficiaires"];

		    // startY = y + 10;

		    // const pageHeight = doc.internal.pageSize.getHeight();
		    // const marginBottom = 25; // marge de sécurité en bas de page
		    // const topMargin = 20;

		    // doc.setTextColor(0, 0, 0);

		    // let productIndex = 0;

			// Object.entries(groupedByProduct).forEach(([productName, productRows]) => {

			//     // Avant d'écrire le texte, s'assurer que startY est valide
			// 	if (typeof startY !== "number" || isNaN(startY)) startY = 20;

			// 	// s'assurer que productName est une string
			// 	const titreProduit = String(productName || "Inconnu");

			//     if (productIndex > 0) { // 20 = hauteur approximative titre
			//         // doc.addPage();
			//         // startY = topMargin;
			//     }

			//     // --- Titre produit ---
			//     doc.setFont("helvetica", "bold");
			//     doc.setFontSize(12);
			//     doc.text(titreProduit, 15, startY);
			//     startY += 8;

			//     // --- Construire le body du tableau ---
			//     const body = [];
			//     let totalNbreBene = 0;

			//     // ✅ 2ème foreach pour parcourir chaque élément du produit
			//     productRows.forEach((item, index) => {
			//         const nbreCons = Number(item.nombre_beneficiaires || 0);
			//         totalNbreBene += nbreCons;

			//         body.push([
			//             String(index + 1),
			//             ((item.libprod || "Néant")).trim(),
			//             Number(item.nombre_beneficiaires || 0),
			//         ]);
			//     });

			//     // --- Ligne TOTAL ---
			//     body.push([
			//         "TOTAL",
			//         "",
			//         totalNbreBene,
			//     ]);

			//     // --- Customisation TOTAL ---
			//     const customParseCell = function (data) {
			//         const lastRowIndex = body.length - 1;
			//         if (data.row.index === lastRowIndex) {
			//             data.cell.styles.fontStyle = "bold";
			//             data.cell.styles.fontSize = 12;
			//             data.cell.styles.textColor = "#FFFFFF";
			//             data.cell.styles.fillColor = [114, 114, 114];

			//             if (data.column.index === 0) data.cell.colSpan = 2;
			//             if (data.column.index === 1) data.cell.hidden = true;

			//             if (data.column.index === 2) {
			//                 data.cell.hidden = true;
			//                 data.cell.styles.cellWidth = 40;
			//             }
			//         }
			//     };

			//     // --- Ajouter le tableau ---
			//     addTable(doc, columns, body, 9, startY, color1, customParseCell);

			//     // Seulement si CE N’EST PAS le dernier produit
			// 	const isLastProduct = productIndex === Object.keys(groupedByProduct).length - 1;

			// 	if (!isLastProduct) {

			// 	    // 1️⃣ Position du bas du tableau
			// 	    const tableEndY = doc.lastAutoTable.finalY;

			// 	    // 2️⃣ Calcul de l’espace restant
			// 	    const pageHeight = doc.internal.pageSize.getHeight();
			// 	    const remainingSpace = pageHeight - tableEndY;

			// 	    // 3️⃣ Si espace < 40 → nouvelle page
			// 	    if (remainingSpace < 40 + 20 + 8 + 20) {
			// 	        doc.addPage();
			// 	        startY = 20;
			// 	    } else {
			// 	        startY = tableEndY + 20;
			// 	    }

			// 	} else {
			// 	    // Si dernier tableau → juste continuer naturellement
			// 	    startY = doc.lastAutoTable.finalY + 20;
			// 	}

			// 	productIndex++;

			// });
		}

		async function pageProduitBeneFiliation(doc, yPos, donnees) {
		    let y = yPos - 10;

		    await titreLabel(
		    	"NOMBRE DES PRODUITS PAR FILIATION DES BENEFICIAIRES",
		    	color2,
		    	y
		    );

		    let startY = y + 15;

			const produits = {};

			const rows = Array.isArray(donnees) ? donnees : [];

		    if (donnees.length > 0) {

				rows.forEach((r,index) => {
				    if (!produits[r.libprod]) {
				        produits[r.libprod] = {};
				    }

				    if (!produits[r.libprod][r.libfiliation]) {
				        produits[r.libprod][r.libfiliation] = 0;
				    }

				    produits[r.libprod][r.libfiliation] += Number(r.nombre_beneficiaires) || 0;
				});

				const produitsArr = Object.entries(produits).map(([libprod, filiations]) => ({
				    libprod,
				    ...filiations
				}));

				const codeMap = {};
				const labels = produitsArr.map((p, index) => {
				    const code = "Prod " + (index + 1);
				    codeMap[code] = p.libprod;
				    return code;
				});

				function getValues(key) {
				    return produitsArr.map(p => Number(p[key]) || 0);
				}

				const valuesAdherent             = getValues("Adherent(e)");
				const valuesConjoint             = getValues("Conjoint(e)");
				const valuesEnfantMineur         = getValues("Enfant mineur");
				const valuesEnfantMineurScolaris = getValues("Enfant majeur Scolaris");
				const valuesEnfantHorsFamille    = getValues("Enfant hors famille");

				// === Traces pour un bar chart (DEUX BANDES) ===
				const data = [
				    {
				        type: "bar",
				        x: labels,
				        y: valuesAdherent,
				        text: valuesAdherent.map(v => v),
				        textposition: "auto",
				        name: "Adherent(e)",
				        marker: {
				            color: "#1f77b4", // bleu
				            line: { color: "#fff", width: 1 }
				        }
				    },
				    {
				        type: "bar",
				        x: labels,
				        y: valuesConjoint,
				        text: valuesConjoint.map(v => v),
				        textposition: "auto",
				        name: "Conjoint(e)",
				        marker: {
				            color: "#d62728", // rouge
				            line: { color: "#fff", width: 1 }
				        }
				    },
				    {
				        type: "bar",
				        x: labels,
				        y: valuesEnfantMineur,
				        text: valuesEnfantMineur.map(v => v),
				        textposition: "auto",
				        name: "Enfant mineur",
				        marker: {
				            color: "#ff7f0e", // orange
				            line: { color: "#fff", width: 1 }
				        }
				    },
				    {
				        type: "bar",
				        x: labels,
				        y: valuesEnfantMineurScolaris,
				        text: valuesEnfantMineurScolaris.map(v => v),
				        textposition: "auto",
				        name: "Enfant majeur Scolaris",
				        marker: {
				            color: "#2ca02c", // vert
				            line: { color: "#fff", width: 1 }
				        }
				    },
				    {
				        type: "bar",
				        x: labels,
				        y: valuesEnfantHorsFamille,
				        text: valuesEnfantHorsFamille.map(v => v),
				        textposition: "auto",
				        name: "Enfant hors famille",
				        marker: {
				            color: "#9467bd", // violet
				            line: { color: "#fff", width: 1 }
				        }
				    }
				];

				const maxVal = Math.max(
								...valuesAdherent,
								...valuesConjoint,
								...valuesEnfantMineur,
								...valuesEnfantMineurScolaris,
								...valuesEnfantHorsFamille,
								);
				const dtickBar  = computeTick(maxVal, true);

				const layout = {
				    paper_bgcolor: "rgba(0,0,0,0)",
				    plot_bgcolor: "rgba(0,0,0,0)",
				    autosize: true,
				    // margin: { l: 40, r: 20, t: 40, b: 60 },
				    margin: { l: 50, r: 50, t: 40, b: 80 }, // b augmenté un peu pour la légende
				    showlegend: true,
				    legend: {
					    orientation: "h",   // horizontal
					    yanchor: "top",
					    y: -0.3,            // position en dessous du graphe
					    xanchor: "center",
					    x: 0.5
					},
				    xaxis: {
				        title: "Catégories",
				        tickfont: { size: 12, color: "#000" },
				        showgrid: false,
				        zeroline: true,
				        showline: true,
				        linecolor: gridcolor1,
				        linewidth: 1
				    },
				    yaxis: {
				        title: "Valeurs",
				        tickfont: { size: 12, color: "#000" },
				        showgrid: false,
				        zeroline: false,
				        range: [0, maxVal * arondiX],
				        dtick: dtickBar,
				        ticks: "outside",
				        ticklen: 6,
				        tickwidth: 1,
				        tickcolor: gridcolor1,
				        showline: true,
				        linecolor: gridcolor1,
				        linewidth: 1
				    },
				    annotations: [
				        {
				            text: "Graphique",
				            xref: "paper",
				            yref: "paper",
				            x: 0.5,
				            y: 1.2,
				            showarrow: false,
				            font: { size: 14, color: "#000", family: "Arial", weight: "bold" }
				        },
				    ],
				};

			   	await addGraphBarPDF(doc, data, layout, null, y + 10, 200, 100);
			}

			const columns0 = [
			    "N°",
			    "Produit",
			    "Adherent(e)",
			    "Conjoint(e)",
			    "Enfant mineur",
			    "Enfant majeur Scolaris",
			    "Enfant hors famille"
			];

		    let body0 = [];

		    if (donnees.length === 0) {
		        // 👉 Ligne unique : aucune donnée
		        body0 = [
			        [
			            {
			                content: "Aucune donnée n'a été trouvée",
			                colSpan: 7,
			                styles: {
			                    halign: "center",
			                    fontStyle: "bold",
			                    fontSize: 12,
			                    textColor: "#FFFFFF",
			                    fillColor: [114, 114, 114]
			                }
			            }
			        ]
			    ];
		    } else {
		        // 👉 Données normales
		        body0 = Object.entries(produits).map(([libprod, filiations], index) => [
				    "Prod " + String(index + 1),                        // N°
				    libprod,                                  // Produit
				    String(filiations["Adherent(e)"] || 0),   // Adherent(e)
				    String(filiations["Conjoint(e)"] || 0),   // Conjoint(e)
				    String(filiations["Enfant mineur"] || 0), // Enfant mineur
				    String(filiations["Enfant majeur Scolaris"] || 0), // Enfant majeur Scolaris
				    String(filiations["Enfant hors famille"] || 0)     // Enfant hors famille
				]);

		        // 👉 Ajout de la ligne TOTAL
		        const totals = body0.reduce(
				    (acc, row) => {
				        acc.adherent      += Number(row[2]);
				        acc.conjoint      += Number(row[3]);
				        acc.enfantMineur  += Number(row[4]);
				        acc.enfantScol    += Number(row[5]);
				        acc.enfantHorsFam += Number(row[6]);
				        return acc;
				    },
				    { adherent: 0, conjoint: 0, enfantMineur: 0, enfantScol: 0, enfantHorsFam: 0 }
				);

		        body0.push([
				    "TOTAL",       // N°
				    "",            // Produit vide
				    totals.adherent,
				    totals.conjoint,
				    totals.enfantMineur,
				    totals.enfantScol,
				    totals.enfantHorsFam
				]);
		    }

		    const customParseCell0 = function (data) {
		        const lastRowIndex = body0.length - 1;

		        if ([0, 1].includes(data.column.index) && data.row.section === "body" && donnees.length > 0) {
				    data.cell.styles.fontStyle = "bold";
				    data.cell.styles.textColor = "#000000";
				}

				// Centrer le texte des colonnes
			    if ([2, 3, 4, 5, 6].includes(data.column.index) && data.row.section === "body" && donnees.length > 0) {
			        data.cell.styles.halign = 'center';
			    }

				// Vérifie si c'est la dernière ligne (TOTAL)
				if (data.row.index === lastRowIndex && donnees.length > 0) {
				    data.cell.styles.fontStyle = "bold";
				    data.cell.styles.fontSize = 12;
				    data.cell.styles.halign = "center";

				    if (data.column.index === 0) {
		                data.cell.colSpan = 2;
		                data.cell.styles.textColor = "#FFFFFF";
				    	data.cell.styles.fillColor = [114, 114, 114];
		            }

		            if (data.column.index === 1) {
		                data.cell.hidden = true;
		            }

		            if ([2, 3, 4, 5, 6].includes(data.column.index)) {
		                data.cell.styles.textColor = "#FFFFFF";
				    	data.cell.styles.fillColor = color2;
		            }
				}

		    };

		   	if (donnees.length === 0) {
		   		startY = y + 15;
		   	} else {
		   		startY = y + 120;
		   	}

		    await addTable(doc, columns0, body0, 9, startY, color1, customParseCell0,{
			    columnStyles: {
			    	0: { cellWidth: 15 },
				    2: { cellWidth: 20 },
				    3: { cellWidth: 20 },
				    4: { cellWidth: 20 },
				    5: { cellWidth: 20 },
				    6: { cellWidth: 20 },
				}
			});

		   	// if (donnees.length === 0) {
		   	// 	return;
		   	// }

		   	// doc.addPage();

		    // const groupedByProduct = {};
		    // rows.forEach(r => {
		    //     const prod = r.libfiliation || "Inconnu";
		    //     groupedByProduct[prod] = groupedByProduct[prod] || [];
		    //     groupedByProduct[prod].push(r);
		    // });

		    // const columns = ["N°", "Produit", "Nombre de bénéficiaires"];

		    // startY = y + 10;

		    // const pageHeight = doc.internal.pageSize.getHeight();
		    // const marginBottom = 25; // marge de sécurité en bas de page
		    // const topMargin = 20;

		    // doc.setTextColor(0, 0, 0);

		    // let productIndex = 0;

			// Object.entries(groupedByProduct).forEach(([productName, productRows]) => {

			//     // Avant d'écrire le texte, s'assurer que startY est valide
			// 	if (typeof startY !== "number" || isNaN(startY)) startY = 20;

			// 	// s'assurer que productName est une string
			// 	const titreProduit = String(productName || "Inconnu");

			//     if (productIndex > 0) { // 20 = hauteur approximative titre
			//         // doc.addPage();
			//         // startY = topMargin;
			//     }

			//     // --- Titre produit ---
			//     doc.setFont("helvetica", "bold");
			//     doc.setFontSize(12);
			//     doc.text(titreProduit, 15, startY);
			//     startY += 8;

			//     // --- Construire le body du tableau ---
			//     const body = [];
			//     let totalNbreBene = 0;

			//     // ✅ 2ème foreach pour parcourir chaque élément du produit
			//     productRows.forEach((item, index) => {
			//         const nbreCons = Number(item.nombre_beneficiaires || 0);
			//         totalNbreBene += nbreCons;

			//         body.push([
			//             String(index + 1),
			//             ((item.libprod || "Néant")).trim(),
			//             Number(item.nombre_beneficiaires || 0),
			//         ]);
			//     });

			//     // --- Ligne TOTAL ---
			//     body.push([
			//         "TOTAL",
			//         "",
			//         totalNbreBene,
			//     ]);

			//     // --- Customisation TOTAL ---
			//     const customParseCell = function (data) {
			//         const lastRowIndex = body.length - 1;
			//         if (data.row.index === lastRowIndex) {
			//             data.cell.styles.fontStyle = "bold";
			//             data.cell.styles.fontSize = 12;
			//             data.cell.styles.textColor = "#FFFFFF";
			//             data.cell.styles.fillColor = [114, 114, 114];

			//             if (data.column.index === 0) data.cell.colSpan = 2;
			//             if (data.column.index === 1) data.cell.hidden = true;

			//             if (data.column.index === 2) {
			//                 data.cell.hidden = true;
			//                 data.cell.styles.cellWidth = 40;
			//             }
			//         }
			//     };

			//     // --- Ajouter le tableau ---
			//     addTable(doc, columns, body, 9, startY, color1, customParseCell);

			//     // Seulement si CE N’EST PAS le dernier produit
			// 	const isLastProduct = productIndex === Object.keys(groupedByProduct).length - 1;

			// 	if (!isLastProduct) {

			// 	    // 1️⃣ Position du bas du tableau
			// 	    const tableEndY = doc.lastAutoTable.finalY;

			// 	    // 2️⃣ Calcul de l’espace restant
			// 	    const pageHeight = doc.internal.pageSize.getHeight();
			// 	    const remainingSpace = pageHeight - tableEndY;

			// 	    // 3️⃣ Si espace < 40 → nouvelle page
			// 	    if (remainingSpace < 40 + 20 + 8 + 20) {
			// 	        doc.addPage();
			// 	        startY = 20;
			// 	    } else {
			// 	        startY = tableEndY + 20;
			// 	    }

			// 	} else {
			// 	    // Si dernier tableau → juste continuer naturellement
			// 	    startY = doc.lastAutoTable.finalY + 20;
			// 	}

			// 	productIndex++;

			// });
		}

		async function pageVenActeMedico(doc, yPos, donnees) {

		    let y = yPos - 10;

		    await titreLabel(
		        "VENTILATIONS DES ACTES MEDICAUX",
		        color2,
		        y
		    );

		    if (!Array.isArray(donnees) || donnees.length === 0) {
		        const columns = ["N°", "Code", "Type de garantie", "Montant total", "Taux"];
		        const body = [[{
		            content: "Aucune donnée n'a été trouvée",
		            colSpan: 5,
		            styles: {
		                halign: "center",
		                fontStyle: "bold",
		                fontSize: 12,
		                textColor: "#FFFFFF",
		                fillColor: [114, 114, 114]
		            }
		        }]];

		        await addTable(doc, columns, body, 10, y + 15, color1);
		        return;
		    }

		    const rows = [];

		    if (Array.isArray(donnees)) {
		        donnees.forEach(prod => {
		            (prod.garanties || []).forEach(g => {
		                rows.push({
		                    codtypgar: g.codtypgar,
		                    libtypgar: g.libtypgar,
		                    montant_total: Number(g.mt_remb || 0)
		                });
		            });
		        });
		    }

		    const regroup = {};

		    rows.forEach(r => {
		        if (!regroup[r.libtypgar]) {
		            regroup[r.libtypgar] = {
		                libtypgar: r.libtypgar,
		                codtypgar: r.codtypgar,
		                montant_total: 0
		            };
		        }
		        regroup[r.libtypgar].montant_total += r.montant_total;
		    });

		    // =====================================================
		    // 2️⃣ TOTAL GLOBAL
		    // =====================================================
		    const totalGlobal = Object.values(regroup).reduce(
		        (acc, item) => acc + item.montant_total,
		        0
		    );

		    // =====================================================
		    // 3️⃣ POURCENTAGES
		    // =====================================================
		    const utiles = Object.values(regroup).map(item => ({
		        ...item,
		        pourcent: totalGlobal > 0
		            ? (item.montant_total / totalGlobal) * 100
		            : 0
		    }));

		    // =====================================================
		    // 📊 GRAPHIQUE GLOBAL
		    // =====================================================
		    const labels = utiles.map(u => u.codtypgar);
		    const values1 = utiles.map(u => u.montant_total);
		    const totalMontant = values1.reduce((acc, v) => acc + Number(v || 0), 0);

		    const maxValue = Math.max(...values1);
		    const dtickBar = computeTick(maxValue, true);

		    const data = [{
		        type: "bar",
		        x: labels,
		        y: values1,
		        textposition: "outside",
		        textfont: { size: 10 },
		        marker: {
		            color: color2,
		            line: { color: "#fff", width: 1 }
		        }
		    }];

		    const layout = {
		        paper_bgcolor: "rgba(0,0,0,0)",
		        plot_bgcolor: "rgba(0,0,0,0)",
		        margin: { l: 40, r: 20, t: 40, b: 80 },
		        showlegend: false,
		        xaxis: {
		            title: "Catégories",
		            tickfont: { size: 9, color: "#000" },
		            showgrid: false,
		            showline: true,
		            linecolor: gridcolor1
		        },
		        yaxis: {
		            title: "Valeurs",
		            tickfont: { size: 10, color: "#000" },
		            tickformat: "s",
		            range: [0, maxValue * arondiX],
		            dtick: dtickBar,
		            showgrid: false,
		            showline: true,
		            linecolor: gridcolor1
		        },
		        annotations: [{
		            text: "Montant Total : " +
		            	totalMontant.toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."),
		            xref: "paper",
		            yref: "paper",
		            x: 0.5,
		            y: 1.2,
		            showarrow: false,
		            font: { size: 14, color: "#000", weight: "bold" }
		        }]
		    };

		    await addGraphBarPDF(doc, data, layout, null, y + 5, 170, 90);

		    // ================================
		    // 🔁 BOUCLE PAR PRODUIT
		    // ================================

		    y += 95;

		    for (let i = 0; i < donnees.length; i++) {

		    	const prod = donnees[i];

		        // ================================
		        // 🟦 TITRE PRODUIT
		        // ===============================

		        const titreProduit = `${i + 1}. ${String(prod.libprod || "Produit inconnu")}`;

		        doc.setFont("helvetica", "bold");
				doc.setFontSize(12);
				doc.setTextColor(0, 0, 0);
				doc.text(titreProduit, 15, y);
				y += 8;

		        const garanties = Array.isArray(prod.garanties) ? prod.garanties : [];

		        if (garanties.length === 0) continue;

		        // ================================
		        // 🧾 TABLEAU PAR PRODUIT
		        // ================================
		        const columns = ["N°", "Code", "Type de garantie", "Montant total", "Taux"];
		        let body = [];

		        utiles
		            .sort((a, b) => b.montant_total - a.montant_total)
		            .forEach((r, index) => {
		                body.push([
		                    String(index + 1),
		                    r.codtypgar,
		                    r.libtypgar.trim(),
		                    r.montant_total.toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."),
		                    r.pourcent.toFixed(2) + " %"
		                ]);
		            });

		        const totalProduit = garanties.reduce(
		            (sum, g) => sum + Number(g.mt_remb || 0),
		            0
		        );

		        // 🔹 TOTAL PRODUIT
		        body.push([
		            "TOTAL ",
		            "",
		            "",
		            totalProduit.toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."),
		            "100 %",
		        ]);

		        const customParseCell = function (data) {
			        const lastRowIndex = body.length - 1;

			        if ([0, 1, 2].includes(data.column.index) && data.row.section === "body" && donnees.length > 0) {
					    data.cell.styles.fontStyle = "bold";
					    data.cell.styles.textColor = "#000000";
					}

					// Centrer le texte des colonnes
				    if ([3, 4].includes(data.column.index) && data.row.section === "body" && donnees.length > 0) {
				        data.cell.styles.halign = 'center';
				    }

					// Vérifie si c'est la dernière ligne (TOTAL)
					if (data.row.index === lastRowIndex && donnees.length > 0) {
					    data.cell.styles.fontStyle = "bold";
					    data.cell.styles.fontSize = 12;
					    data.cell.styles.halign = "center";

					    if (data.column.index === 0) {
			                data.cell.colSpan = 3;
			                data.cell.styles.textColor = "#FFFFFF";
					    	data.cell.styles.fillColor = [114, 114, 114];
			            }

			            if (data.column.index === 1) {
			                data.cell.hidden = true;
			            }

			            if ([3, 4].includes(data.column.index)) {
			                data.cell.styles.textColor = "#FFFFFF";
					    	data.cell.styles.fillColor = color2;
			            }
					}

			    };

		        await addTable(doc, columns, body, 10, y, color1, customParseCell);

		        const tableEndY = doc.lastAutoTable.finalY;

		        if (i < donnees.length - 1) {

				    // 2️⃣ Calcul de l’espace restant
				    const pageHeight = doc.internal.pageSize.getHeight();
				    const remainingSpace = pageHeight - tableEndY;

				    // 3️⃣ Si espace < 40 → nouvelle page
				    if (remainingSpace < 40 + 10 + 8 + 10) {
				        doc.addPage();
				        y = 20;
				    } else {
				        y = tableEndY + 10;
				    }

				} else {
				    // Si dernier tableau → juste continuer naturellement
				    y = tableEndY + 10;
				}
			}
		}

		async function pageConsoFamile(doc, yPos, donnees) {
		    let y = yPos - 10;

		    await titreLabel("CONSOMMATIONS PAR FAMILLE", color2, y);

		   	let startY = y + 10;

		   	const rows = Array.isArray(donnees) ? donnees : [];

			const regroupGraph = {};

		   	if (donnees.length > 0) {

				rows.forEach((r) => {
				    if (!regroupGraph[r.libprod]) {
				        regroupGraph[r.libprod] = {
				            libprod: r.libprod,
				            montant_total_consomme: 0,
				            nombre_consommations: 0,
				        };
				    }

				    regroupGraph[r.libprod].montant_total_consomme += Number(r.montant_total_consomme) || 0;
				    regroupGraph[r.libprod].nombre_consommations += Number(r.nombre_consommations) || 0;
				});

				// 2️⃣ Calculer la somme totale de tous les montants
				const totalMontantGlobal = Object.values(regroupGraph).reduce(
				    (acc, item) => acc + item.montant_total_consomme,
				    0
				);

				const totalNbreGlobal = Object.values(regroupGraph).reduce(
				    (acc, item) => acc + item.nombre_consommations,
				    0
				);

			   	// Transformation en tableaux
				const labels2 = [];
				const valuesBar2 = [];
				const valuesLine2 = [];
				const codeMap = {};

				Object.values(regroupGraph).forEach((item, index) => {
				    const code = "Prod " + (index + 1);   // 🔥 Code automatique (P1, P2, P3…)

				    codeMap[code] = item.libprod;     // on stocke les correspondances

				    labels2.push(code);   // 🔥 Affichage dans les labels
				    valuesBar2.push(item.nombre_consommations);
				    valuesLine2.push(item.montant_total_consomme);
				});

				const legendText = Object.entries(codeMap)
				    .map(([code, lib]) => `${code} => ${lib}`)
				    .join("<br>");

		        // === Traces ===
		        const datacombo = [
		            // ✅ Trace bar
		            {
		                type: "bar",
		                x: labels2,
		                y: valuesBar2,
		                name: "Barres",
		                // text: valuesBar2.map(v => v), // valeurs visibles dans les barres
		                // textposition: "outside",       // ✅ au-dessus des barres
		                marker: {
		                    color: color1,
		                    line: {
		                        color: "#fff",
		                        width: 1,
		                    }
		                },
		                opacity: 1,
		                yaxis: "y1" // 👉 utilise l'axe de gauche
		            },
		            // ✅ Trace line
		            {
		                type: "scatter",
		                mode: "lines+markers+text",
		                x: labels2,
		                y: valuesLine2,
		                name: "Ligne",
		                line: { color: color2, width: 3 },
		                marker: { size: 8, color: "#005EB8", line: { color: "#fff", width: 1 } },
		                // text: valuesLine2.map(v => v),      // valeurs affichées au-dessus des points
		                textposition: "top center",
		                textfont: {
		                    size: 11,
		                    color: "#000",
		                    family: "Arial"
		                },
		                hoverinfo: "x+y+text",
		                yaxis: "y2" // 👉 utilise l'axe de droite
		            }
		        ];

		        // === Calcul dynamique des axes ===
		        const maxValBar = Math.max(...valuesBar2);
		        const maxValLine = Math.max(...valuesLine2);

				const dtickBar  = computeTick(maxValBar);
				const dtickLine = computeTick(maxValLine, true);

		        // === Layout ===
		        const layoutcombo = {
		            paper_bgcolor: "rgba(0,0,0,0)",
		            plot_bgcolor: "rgba(0,0,0,0)",
		            autosize: false,
		            margin: { l: 50, r: 50, t: 10, b: 150 },
		            showlegend: false,
		            // legend: {
		            //     x: 1.05,   // décale légèrement à droite du graphique
		            //     y: 1,
		            //     xanchor: "center",
		            //     yanchor: "bottom"
		            // },
		            barmode: "group", // "overlay" si tu veux les barres superposées
		            xaxis: {
		                title: "Catégories",
		                tickfont: { size: 12, color: "#000" },
		                type: "category",
		                showgrid: false,
		                zeroline: true,
		                showline: true,         // ✅ affiche la ligne de l’axe
		                linecolor: gridcolor1,      // couleur de la ligne de l’axe
		                linewidth: 1            // épaisseur de la ligne de l’axe
		            },
		            yaxis: {
		                title: "Valeurs",
		                tickfont: { size: 12, color: color1 },
		                showgrid: false,
		                zeroline: true,
		                range: [0, maxValBar * arondiX],
		                dtick: dtickBar,
		                ticks: "outside",       // ticks vers l’extérieur
		                ticklen: 6,             // longueur des ticks
		                tickwidth: 1,           // épaisseur des ticks
		                tickcolor: gridcolor1,      // couleur des ticks
		                showline: true,         // ✅ affiche la ligne de l’axe
		                linecolor: gridcolor1,      // couleur de la ligne de l’axe
		                linewidth: 1            // épaisseur de la ligne de l’axe
		            },
		            // Axe droit (ligne)
		            yaxis2: {
		                title: "Valeurs Ligne",
		                tickfont: { size: 12, color: color2 },
		                overlaying: "y",
		                side: "right",
		                showgrid: false,
		                zeroline: true,
		                range: [0, maxValLine * arondiX],
		                dtick: dtickLine,
		                ticks: "outside",       // ticks vers l’extérieur
		                ticklen: 6,             // longueur des ticks
		                tickwidth: 1,           // épaisseur des ticks
		                tickcolor: gridcolor1,      // couleur des ticks
		                showline: true,         // ✅ affiche la ligne de l’axe
		                linecolor: gridcolor1,      // couleur de la ligne de l’axe
		                linewidth: 1            // épaisseur de la ligne de l’azxe
		            },
		            // annotations: [
					//     {
					//         text:
					//             "<b>Legende :</b><br>" + legendText,
					//         xref: "paper",
					//         yref: "paper",
					//         x: 0.5,
					//         y: -0.55,
					//         showarrow: false,
					//         align: "left",
					//         font: { size: 12, color: "#000" }
					//     },
					// ]
		        };

		        // === Ajout PDF ===
		        await addGraphLineBarPDF(doc, datacombo, layoutcombo, null, startY, 200, 110);
	    	}

	        // Colonnes du tableau
		    const columns0 = [
		    	"N°",
		        "Produit",
		        "Nb Consommations",
		        "Montant Total"
		    ];

		    let body0 = [];

	        // Construction du BODY
	        if (donnees.length === 0) {
		        // 👉 Ligne unique : aucune donnée
		        body0 = [
			        [
			            {
			                content: "Aucune donnée n'a été trouvée",
			                colSpan: 4,
			                styles: {
			                    halign: "center",
			                    fontStyle: "bold",
			                    fontSize: 12,
			                    textColor: "#FFFFFF",
			                    fillColor: [114, 114, 114]
			                }
			            }
			        ]
			    ];
		    } else {

				body0 = Object.values(regroupGraph).map((item, index) => [
				    "Prod " + String(index + 1),
				    item.libprod,
				    String(item.nombre_consommations),
				    Number(item.montant_total_consomme || 0)
				        .toString()
				        .replace(/\B(?=(\d{3})+(?!\d))/g, ".")
				]);

				// Ajout de la ligne TOTAL
				const totalConso0 = Object.values(regroupGraph).reduce(
				    (sum, r) => sum + Number(r.nombre_consommations || 0),
				    0
				);
				const totalMontant0 = Object.values(regroupGraph).reduce(
				    (sum, r) => sum + Number(r.montant_total_consomme || 0),
				    0
				);

		        body0.push([
				    "TOTAL",
				    "",
				    totalConso0,
				    totalMontant0.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")
				]);
			}

		    const customParseCell0 = function (data) {
		        const lastRowIndex = body0.length - 1;

		        if ([0, 1].includes(data.column.index) && data.row.section === "body" && donnees.length > 0) {
				    data.cell.styles.fontStyle = "bold";
				    data.cell.styles.textColor = "#000000";
				}

				// Centrer le texte des colonnes
			    if ([2, 3].includes(data.column.index) && data.row.section === "body" && donnees.length > 0) {
			        data.cell.styles.halign = 'center';
			    }

				// Vérifie si c'est la dernière ligne (TOTAL)
				if (data.row.index === lastRowIndex && donnees.length > 0) {
				    data.cell.styles.fontStyle = "bold";
				    data.cell.styles.fontSize = 12;
				    data.cell.styles.halign = "center";

				    if (data.column.index === 0) {
		                data.cell.colSpan = 2;
		                data.cell.styles.textColor = "#FFFFFF";
				    	data.cell.styles.fillColor = [114, 114, 114];
		            }

		            if (data.column.index === 1) {
		                data.cell.hidden = true;
		            }

		            if ([2, 3].includes(data.column.index)) {
		                data.cell.styles.textColor = "#FFFFFF";
				    	data.cell.styles.fillColor = color2;
		            }
				}

		    };

		   	if (donnees.length === 0) {
		   		startY = y + 15;
		   	} else {
		   		startY = y + 90;
		   	}

		    await addTable(doc, columns0, body0, 10, startY, color1, customParseCell0);

		    if (donnees.length === 0) {
		   		return;
		   	}

		    doc.addPage();

		    const groupedByProduct = {};
		    rows.forEach(r => {
		        const prod = r.libprod || "Produit inconnu";
		        groupedByProduct[prod] = groupedByProduct[prod] || [];
		        groupedByProduct[prod].push(r);
		    });

		    startY = y;

		    const columns = ["N°", "Assuré", "Nb Consommations", "Montant total"];

		    const pageHeight = doc.internal.pageSize.getHeight();
		    const marginBottom = 25; // marge de sécurité en bas de page
		    const topMargin = 20;

		    doc.setTextColor(0, 0, 0);

		    let productIndex = 0;

			Object.entries(groupedByProduct).forEach(([productName, productRows]) => {

			    // Avant d'écrire le texte, s'assurer que startY est valide
				if (typeof startY !== "number" || isNaN(startY)) startY = 20;

				// s'assurer que productName est une string
				const titreProduit = `${productIndex + 1}. ${String(productName || "Produit inconnu")}`;

			    if (productIndex > 0) { // 20 = hauteur approximative titre
			        // doc.addPage();
			        // startY = topMargin;
			    }

			    // --- Titre produit ---
			    doc.setFont("helvetica", "bold");
			    doc.setFontSize(12);
			    doc.text(titreProduit, 15, startY);
			    startY += 8;

			    // --- Construire le body du tableau ---
			    const body = [];
			    let totalMontantProduit = 0;
			    let totalNbreCons = 0;

			    // ✅ 2ème foreach pour parcourir chaque élément du produit
			    productRows.forEach((item, index) => {
			        const montantTotal = Number(item.montant_total_consomme || 0);
			        const nbreCons = Number(item.nombre_consommations || 0);
			        totalNbreCons += nbreCons;
			        totalMontantProduit += montantTotal;

			        body.push([
			            String(index + 1),
			            ((item.nom_assure || "") + " " + (item.prenom_assure || "")).trim(),
			            Number(item.nombre_consommations || 0),
			            montantTotal.toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."),
			        ]);
			    });

			    // --- Ligne TOTAL ---
			    body.push([
			        "TOTAL",
			        "",
			        totalNbreCons,
			        totalMontantProduit.toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."),
			    ]);

			    // --- Customisation TOTAL ---
			    const customParseCell = function (data) {
			        const lastRowIndex = body.length - 1;

			        if ([0].includes(data.column.index) && data.row.section === "body" && donnees.length > 0) {
					    data.cell.styles.fontStyle = "bold";
					    data.cell.styles.textColor = "#000000";
					}

					// Centrer le texte des colonnes
				    if ([2, 3].includes(data.column.index) && data.row.section === "body" && donnees.length > 0) {
				        data.cell.styles.halign = 'center';
				    }

					// Vérifie si c'est la dernière ligne (TOTAL)
					if (data.row.index === lastRowIndex && donnees.length > 0) {
					    data.cell.styles.fontStyle = "bold";
					    data.cell.styles.fontSize = 12;
					    data.cell.styles.halign = "center";

					    if (data.column.index === 0) {
			                data.cell.colSpan = 2;
			                data.cell.styles.textColor = "#FFFFFF";
					    	data.cell.styles.fillColor = [114, 114, 114];
			            }

			            if (data.column.index === 1) {
			                data.cell.hidden = true;
			            }

			            if ([2, 3].includes(data.column.index)) {
			                data.cell.styles.textColor = "#FFFFFF";
					    	data.cell.styles.fillColor = color2;
			            }
					}

			    };
			    // --- Ajouter le tableau ---
			    addTable(doc, columns, body, 8, startY, color1, customParseCell);

			    // Seulement si CE N’EST PAS le dernier produit
				const isLastProduct = productIndex === Object.keys(groupedByProduct).length - 1;

				// 1️⃣ Position du bas du tableau
				const tableEndY = doc.lastAutoTable.finalY;

				if (!isLastProduct) {

				    // 2️⃣ Calcul de l’espace restant
				    const pageHeight = doc.internal.pageSize.getHeight();
				    const remainingSpace = pageHeight - tableEndY;

				    // 3️⃣ Si espace < 40 → nouvelle page
				    if (remainingSpace < 40 + 20 + 8 + 20) {
				        doc.addPage();
				        startY = 20;
				    } else {
				        startY = tableEndY + 20;
				    }

				} else {
				    // Si dernier tableau → juste continuer naturellement
				    startY = tableEndY + 20;
				}

				productIndex++;

			});
		}

		async function pageConsoPathoAssurePrincipo(doc, yPos, donnees)
		{
		    let y = yPos - 10;

		    await titreLabel(
		        "NOMBRE DE PATHOLOGIES DES ASSURES PRINCIPAUX",
		        color2,
		        y
		    );

		    if (donnees.length > 1) {

			    // === Extraction des données depuis pathologies_assures_principaux ===
				// const labels = donnees.map(item => item.libtypat);
				const labels = donnees.map((p, index) => {
				    const code = "P" + (index + 1);
				    return code;
				});
				const values = donnees.map(item => Number(item.nombre) || 0);

				// === Traces pour un bar chart (DEUX BANDES) ===
				const data = [
				    {
				        type: "bar",
				        x: labels,
				        y: values,
				        // text: values.map(v => v),
				        // textposition: "auto",
				        // name: "Nombre d'assurés Principaux",
				        marker: {
				            color: color1,
				            line: { color: "#fff", width: 1 }
				        }
				    },
				];

				// === Max dynamique basé sur les deux séries ===
				const maxVal = Math.max(...values);
				const dtickBar  = computeTick(maxVal, true);

				// === Layout (inchangé) ===
				const layout = {
				    paper_bgcolor: "rgba(0,0,0,0)",
				    plot_bgcolor: "rgba(0,0,0,0)",
				    autosize: true,
				    // margin: { l: 40, r: 20, t: 40, b: 60 },
				    margin: { l: 40, r: 20, t: 40, b: 80 }, // b augmenté un peu pour la légende
				    showlegend: false,
				    legend: {
					    orientation: "h",   // horizontal
					    yanchor: "top",
					    y: -0.3,            // position en dessous du graphe
					    xanchor: "center",
					    x: 0.5
					},
				    xaxis: {
				        title: "Catégories",
				        tickfont: { size: 9, color: "#000" },
				        showgrid: false,
				        zeroline: true,
				        showline: true,
				        linecolor: gridcolor1,
				        linewidth: 1
				    },
				    yaxis: {
				        title: "Valeurs",
				        tickfont: { size: 10, color: "#000" },
				        showgrid: false,
				        zeroline: false,
				        range: [0, maxVal * arondiX],
				        dtick: dtickBar,
				        ticks: "outside",
				        ticklen: 6,
				        tickwidth: 1,
				        tickcolor: gridcolor1,
				        showline: true,
				        linecolor: gridcolor1,
				        linewidth: 1
				    },
				    // annotations: [
				    //     {
				    //         text: "Graphique - Assurés / Pathologies",
				    //         xref: "paper",
				    //         yref: "paper",
				    //         x: 0.5,
				    //         y: 1.2,
				    //         showarrow: false,
				    //         font: { size: 14, color: "#000", family: "Arial", weight: "bold" }
				    //     },
				    // ],
				};

				// Ajout dans le PDF
				await addGraphBarPDF(doc, data, layout, null, y, 200, 100);
			}

		    // Colonnes du tableau
		    const columns = ["N°", "Type pathologie", "Nombre",];

		    let body = [];

		    if (donnees.length === 0) {
		        // 👉 Ligne unique : aucune donnée
		        body = [
			        [
			            {
			                content: "Aucune donnée n'a été trouvée",
			                colSpan: 3,
			                styles: {
			                    halign: "center",
			                    fontStyle: "bold",
			                    fontSize: 12,
			                    textColor: "#FFFFFF",
			                    fillColor: [114, 114, 114]
			                }
			            }
			        ]
			    ];
		    } else {
		        // 👉 Données normales
		        body = donnees.map((r, index) => [
		            "Patho " + String(index + 1),
		            r.libtypat || "",
		            Number(r.nombre || 0),
		        ]);

		        // 👉 Ajout de la ligne TOTAL
		        const total = donnees.reduce(
		            (sum, r) => sum + Number(r.nombre || 0),
		            0
		        );

		        body.push([
		            "TOTAL",
		            "",
		            String(total),
		        ]);
		    }

		    const customParseCell = function (data) {
		        const lastRowIndex = body.length - 1;

		        if ([0].includes(data.column.index) && data.row.section === "body" && donnees.length > 0) {
				    data.cell.styles.fontStyle = "bold";
				    data.cell.styles.textColor = "#000000";
				}

				// Centrer le texte des colonnes
			    if ([2].includes(data.column.index) && data.row.section === "body" && donnees.length > 0) {
			        data.cell.styles.halign = 'center';
			    }

				// Vérifie si c'est la dernière ligne (TOTAL)
				if (data.row.index === lastRowIndex && donnees.length > 0) {
				    data.cell.styles.fontStyle = "bold";
				    data.cell.styles.fontSize = 12;
				    data.cell.styles.halign = "center";

				    if (data.column.index === 0) {
		                data.cell.colSpan = 2;
		                data.cell.styles.textColor = "#FFFFFF";
				    	data.cell.styles.fillColor = [114, 114, 114];
		            }

		            if (data.column.index === 1) {
		                data.cell.hidden = true;
		            }

		            if ([2].includes(data.column.index)) {
		                data.cell.styles.textColor = "#FFFFFF";
				    	data.cell.styles.fillColor = color2;
		            }
				}

		    };

		    let startY = y + 10;

		    if (donnees.length > 1) {
		    	startY += 80;
		    }

		    await addTable(doc, columns, body, 10, startY, color1, customParseCell,{
			    columnStyles: {
			    	0: { cellWidth: 18 },
				    2: { cellWidth: 20 },
				}
			});
		}

		async function pageConsoPathoAssureBene(doc, yPos, donnees)
		{
		    let y = yPos - 10;

		    await titreLabel(
		        "NOMBRE DE PATHOLOGIES DES ASSURES BENEFICIAIRES",
		        color2,
		        y
		    );

		    if (donnees.length > 1) {

			    // === Extraction des données depuis pathologies_assures_principaux ===
				// const labels = donnees.map(item => item.libtypat);
				const labels = donnees.map((p, index) => {
				    const code = "P" + (index + 1);
				    return code;
				});
				const values = donnees.map(item => Number(item.nombre) || 0);

				// === Traces pour un bar chart (DEUX BANDES) ===
				const data = [
				    {
				        type: "bar",
				        x: labels,
				        y: values,
				        // text: values.map(v => v),
				        // textposition: "auto",
				        // name: "Nombre d'assurés Bénéficiaires",
				        marker: {
				            color: color2,
				            line: { color: "#fff", width: 1 }
				        }
				    },
				];

				// === Max dynamique basé sur les deux séries ===
				const maxVal = Math.max(...values);
				const dtickBar  = computeTick(maxVal, true);

				// === Layout (inchangé) ===
				const layout = {
				    paper_bgcolor: "rgba(0,0,0,0)",
				    plot_bgcolor: "rgba(0,0,0,0)",
				    autosize: true,
				    // margin: { l: 40, r: 20, t: 40, b: 60 },
				    margin: { l: 40, r: 20, t: 40, b: 80 }, // b augmenté un peu pour la légende
				    showlegend: false,
				    legend: {
					    orientation: "h",   // horizontal
					    yanchor: "top",
					    y: -0.3,            // position en dessous du graphe
					    xanchor: "center",
					    x: 0.5
					},
				    xaxis: {
				        title: "Catégories",
				        tickfont: { size: 9, color: "#000" },
				        showgrid: false,
				        zeroline: true,
				        showline: true,
				        linecolor: gridcolor1,
				        linewidth: 1
				    },
				    yaxis: {
				        title: "Valeurs",
				        tickfont: { size: 10, color: "#000" },
				        showgrid: false,
				        zeroline: false,
				        range: [0, maxVal * arondiX],
				        dtick: dtickBar,
				        ticks: "outside",
				        ticklen: 6,
				        tickwidth: 1,
				        tickcolor: gridcolor1,
				        showline: true,
				        linecolor: gridcolor1,
				        linewidth: 1
				    },
				    // annotations: [
				    //     {
				    //         text: "Graphique - Assurés / Pathologies",
				    //         xref: "paper",
				    //         yref: "paper",
				    //         x: 0.5,
				    //         y: 1.2,
				    //         showarrow: false,
				    //         font: { size: 14, color: "#000", family: "Arial", weight: "bold" }
				    //     },
				    // ],
				};

				// Ajout dans le PDF
				await addGraphBarPDF(doc, data, layout, null, y, 180, 100);
			}

		    // Colonnes du tableau
		    const columns = ["N°", "Type pathologie", "Nombre",];

		    let body = [];

		    if (donnees.length === 0) {
		        // 👉 Ligne unique : aucune donnée
		        body = [
			        [
			            {
			                content: "Aucune donnée n'a été trouvée",
			                colSpan: 3,
			                styles: {
			                    halign: "center",
			                    fontStyle: "bold",
			                    fontSize: 12,
			                    textColor: "#FFFFFF",
			                    fillColor: [114, 114, 114]
			                }
			            }
			        ]
			    ];
		    } else {
		        // 👉 Données normales
		        body = donnees.map((r, index) => [
		            "Patho " + String(index + 1),
		            r.libtypat || "",
		            Number(r.nombre || 0),
		        ]);

		        // 👉 Ajout de la ligne TOTAL
		        const total = donnees.reduce(
		            (sum, r) => sum + Number(r.nombre || 0),
		            0
		        );

		        body.push([
		            "TOTAL",
		            "",
		            String(total),
		        ]);
		    }

		    const customParseCell = function (data) {
		        const lastRowIndex = body.length - 1;

		        if ([0].includes(data.column.index) && data.row.section === "body" && donnees.length > 0) {
				    data.cell.styles.fontStyle = "bold";
				    data.cell.styles.textColor = "#000000";
				}

				// Centrer le texte des colonnes
			    if ([2].includes(data.column.index) && data.row.section === "body" && donnees.length > 0) {
			        data.cell.styles.halign = 'center';
			    }

				// Vérifie si c'est la dernière ligne (TOTAL)
				if (data.row.index === lastRowIndex && donnees.length > 0) {
				    data.cell.styles.fontStyle = "bold";
				    data.cell.styles.fontSize = 12;
				    data.cell.styles.halign = "center";

				    if (data.column.index === 0) {
		                data.cell.colSpan = 2;
		                data.cell.styles.textColor = "#FFFFFF";
				    	data.cell.styles.fillColor = [114, 114, 114];
		            }

		            if (data.column.index === 1) {
		                data.cell.hidden = true;
		            }

		            if ([2].includes(data.column.index)) {
		                data.cell.styles.textColor = "#FFFFFF";
				    	data.cell.styles.fillColor = color2;
		            }
				}

		    };

		    let startY = y + 10;

		    if (donnees.length > 1) {
		    	startY += 80;
		    }

		    await addTable(doc, columns, body, 10, startY, color1, customParseCell,{
			    columnStyles: {
			    	0: { cellWidth: 18 },
				    2: { cellWidth: 20 },
				}
			});
		}

		async function pageFactureMois(doc, yPos, donnees) {
		    let y = yPos - 10;

		    await titreLabel(
		        "FACTURES RECUES MOIS / MOIS",
		        color2,
		        y
		    );

		    const rows = Array.isArray(donnees) ? donnees : [];

		    if (donnees.length > 0) {

				const moisFrancais = [
				  	"Jan", "Fév", "Mar", "Avr", "Mai", "Jun",
				  	"Jul", "Aoû", "Sep", "Oct", "Nov", "Déc"
				];

				const labels2 = donnees.map(item => {
					// item.mois = "2024-01", on prend juste le numéro du mois
					const moisNum = parseInt(item.mois.split("-")[1], 10);
					return moisFrancais[moisNum - 1]; // -1 car tableau indexé à 0
				});

				const valuesBar2 = donnees.map(item => Number(item.nombre_factures) || 0);
				const valuesLine2 = donnees.map(item => Number(item.montant_total) || 0);

					// === Traces ===
		        const datacombo = [
		            // ✅ Trace bar
		            {
		                type: "bar",
		                x: labels2,
		                y: valuesBar2,
		                name: "Barres",
		                // text: valuesBar2.map(v => v), // valeurs visibles dans les barres
		                // textposition: "outside",       // ✅ au-dessus des barres
		                marker: {
		                    color: color1,
		                    line: {
		                        color: "#fff",
		                        width: 1,
		                    }
		                },
		                opacity: 1,
		                yaxis: "y1" // 👉 utilise l'axe de gauche
		            },
		            // ✅ Trace line
		            {
		                type: "scatter",
		                mode: "lines+markers+text",
		                x: labels2,
		                y: valuesLine2,
		                name: "Ligne",
		                line: { color: color2, width: 3 },
		                marker: { size: 8, color: "#005EB8", line: { color: "#fff", width: 1 } },
		                // text: valuesLine2.map(v => v),      // valeurs affichées au-dessus des points
		                textposition: "top center",
		                textfont: {
		                    size: 11,
		                    color: "#000",
		                    family: "Arial"
		                },
		                hoverinfo: "x+y+text",
		                yaxis: "y2" // 👉 utilise l'axe de droite
		            }
		        ];

		        // === Calcul dynamique des axes ===
		        const maxValBar = Math.max(...valuesBar2);
		        const maxValLine = Math.max(...valuesLine2);

				const dtickBar  = computeTick(maxValBar);
				const dtickLine = computeTick(maxValLine, true);

		        // === Layout ===
		        const layoutcombo = {
		            paper_bgcolor: "rgba(0,0,0,0)",
		            plot_bgcolor: "rgba(0,0,0,0)",
		            autosize: false,
		            margin: { l: 50, r: 50, t: 10, b: 150 },
		            showlegend: false,
		            // legend: {
		            //     x: 1.05,   // décale légèrement à droite du graphique
		            //     y: 1,
		            //     xanchor: "center",
		            //     yanchor: "bottom"
		            // },
		            barmode: "group", // "overlay" si tu veux les barres superposées
		            xaxis: {
		                title: "Catégories",
		                tickfont: { size: 12, color: "#000" },
		                type: "category",
		                showgrid: false,
		                zeroline: true,
		                showline: true,         // ✅ affiche la ligne de l’axe
		                linecolor: gridcolor1,      // couleur de la ligne de l’axe
		                linewidth: 1            // épaisseur de la ligne de l’axe
		            },
		            yaxis: {
		                title: "Valeurs",
		                tickfont: { size: 12, color: color1 },
		                showgrid: false,
		                zeroline: true,
		                range: [0, maxValBar * arondiX],
		                dtick: dtickBar,
		                ticks: "outside",       // ticks vers l’extérieur
		                ticklen: 6,             // longueur des ticks
		                tickwidth: 1,           // épaisseur des ticks
		                tickcolor: gridcolor1,      // couleur des ticks
		                showline: true,         // ✅ affiche la ligne de l’axe
		                linecolor: gridcolor1,      // couleur de la ligne de l’axe
		                linewidth: 1            // épaisseur de la ligne de l’axe
		            },
		            // Axe droit (ligne)
		            yaxis2: {
		                title: "Valeurs Ligne",
		                tickfont: { size: 12, color: color2 },
		                overlaying: "y",
		                side: "right",
		                showgrid: false,
		                zeroline: true,
		                range: [0, maxValLine * arondiX],
		                dtick: dtickLine,
		                ticks: "outside",       // ticks vers l’extérieur
		                ticklen: 6,             // longueur des ticks
		                tickwidth: 1,           // épaisseur des ticks
		                tickcolor: gridcolor1,      // couleur des ticks
		                showline: true,         // ✅ affiche la ligne de l’axe
		                linecolor: gridcolor1,      // couleur de la ligne de l’axe
		                linewidth: 1            // épaisseur de la ligne de l’azxe
		            },
		        };

			    await addGraphLineBarPDF(doc, datacombo, layoutcombo, null, y + 15, 200, 110);
			}

		    // Colonnes du tableau
		    const columns = ["N°", "Mois", "Nbre Factures", "Montant total"];

		    let body = [];

		    if (donnees.length === 0) {
		        // 👉 Ligne unique : aucune donnée
		        body = [
			        [
			            {
			                content: "Aucune donnée n'a été trouvée",
			                colSpan: 4,
			                styles: {
			                    halign: "center",
			                    fontStyle: "bold",
			                    fontSize: 12,
			                    textColor: "#FFFFFF",
			                    fillColor: [114, 114, 114]
			                }
			            }
			        ]
			    ];
		    } else {
		        // 👉 Données normales
		        const moisNoms = [
				    "Janvier", "Février", "Mars", "Avril", "Mai", "Juin",
				    "Juillet", "Août", "Septembre", "Octobre", "Novembre", "Décembre"
				];

		        body = donnees.map((r, index) => {
				    // extrait le mois : "2024-01" → "01" → 1
				    const moisNum = Number(r.mois.split("-")[1]);

				    return [
				        String(index + 1),
				        moisNoms[moisNum - 1] || "",   // <- OK maintenant
				        Number(r.nombre_factures || 0),
				        Number(r.montant_total || 0)
				            .toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."),
				    ];
				});

				const totalMontant = rows.reduce((acc, item) => acc + Number(item.montant_total), 0);
				const totalFacture = rows.reduce((acc, item) => acc + Number(item.nombre_factures), 0);

		        body.push([
		            "TOTAL",
		            "",
		            totalFacture,
		            totalMontant
		                .toString()
		                .replace(/\B(?=(\d{3})+(?!\d))/g, "."),
		        ]);
		    }

		    const customParseCell = function (data) {
		        const lastRowIndex = body.length - 1;

		        if ([0, 1].includes(data.column.index) && data.row.section === "body" && donnees.length > 0) {
				    data.cell.styles.fontStyle = "bold";
				    data.cell.styles.textColor = "#000000";
				}

				// Centrer le texte des colonnes
			    if ([2, 3].includes(data.column.index) && data.row.section === "body" && donnees.length > 0) {
			        data.cell.styles.halign = 'center';
			    }

				// Vérifie si c'est la dernière ligne (TOTAL)
				if (data.row.index === lastRowIndex && donnees.length > 0) {
				    data.cell.styles.fontStyle = "bold";
				    data.cell.styles.fontSize = 12;
				    data.cell.styles.halign = "center";

				    if (data.column.index === 0) {
		                data.cell.colSpan = 2;
		                data.cell.styles.textColor = "#FFFFFF";
				    	data.cell.styles.fillColor = [114, 114, 114];
		            }

		            if (data.column.index === 1) {
		                data.cell.hidden = true;
		            }

		            if ([2, 3].includes(data.column.index)) {
		                data.cell.styles.textColor = "#FFFFFF";
				    	data.cell.styles.fillColor = color2;
		            }
				}

		    };

		    let startY;

		    if (donnees.length === 0) {
		   		startY = y + 15;
		   	} else {
		   		startY = y + 100;
		   	}

		    await addTable(doc, columns, body, 10, startY, color1, customParseCell);
		}

	    // -----------------------------------------------------------------------

		await pageCouverture(yPos);

	    if (resultats.consommations_pharmacie !== undefined) {
		    doc.addPage();
		    await pageConsommationsFiliation(doc, yPos, resultats.consommations_pharmacie);
		    doc.addPage();
		    await pageConsoFamilleProd(doc, yPos, resultats.consommations_pharmacie);
		}

		if (resultats.beneficiaires_par_filiation_produit !== undefined) {
		    doc.addPage();
		    await pageProduitBeneFiliation(doc, yPos, resultats.beneficiaires_par_filiation_produit);
		}

		if (resultats.beneficiaires_ayant_consomme !== undefined) {
		    doc.addPage();
		    await pageBeneConsomer(doc, yPos, resultats.beneficiaires_ayant_consomme);
		}

		if (resultats.pathologies_assures_principaux !== undefined) {
		    doc.addPage();
		    await pageConsoPathoAssurePrincipo(doc, yPos, resultats.pathologies_assures_principaux);
		}

		if (resultats.pathologies_beneficiaires !== undefined) {
		    doc.addPage();
		    await pageConsoPathoAssureBene(doc, yPos, resultats.pathologies_beneficiaires);
		}

		if (resultats.ventilation_acte_medico !== undefined) {
		    doc.addPage();
		    await pageVenActeMedico(doc, yPos, resultats.ventilation_acte_medico);
		}

		if (resultats.conso_famille !== undefined) {
		    doc.addPage();
		    await pageConsoFamile(doc, yPos, resultats.conso_famille);
		}

		if (resultats.etat_factures_mois_mois !== undefined) {
		    doc.addPage();
		    await pageFactureMois(doc, yPos, resultats.etat_factures_mois_mois);
		}

		if (resultats.cumul_factures_par_prestataire !== undefined) {
		    doc.addPage();
		    await pageCumulFacture(doc, yPos, resultats.cumul_factures_par_prestataire);
		}


	    // -----------------------------------------------------------------------
	    const P = doc.internal.getNumberOfPages();

	    for (let i = 1; i <= P; i++) {
	        doc.setPage(i);
	        await addFooter(i, P, W, H);
	    }
	    // -----------------------------------------------------------------------

	    if (mode === 'view') {
		    // voir dns un nouvel onglet
		    const pdfData = doc.output("bloburl");
	    	window.open(pdfData);

		} else if(mode === 'print') {

			// impression directe
			const pdfBlob = doc.output('blob');

			const iframe = document.createElement('iframe');
			iframe.style.display = 'none';
			iframe.src = URL.createObjectURL(pdfBlob);

			document.body.appendChild(iframe);

			iframe.onload = () => {
			    iframe.contentWindow.focus();
			    iframe.contentWindow.print();
			};
		}

	};

});
