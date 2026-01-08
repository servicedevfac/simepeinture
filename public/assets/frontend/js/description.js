const contents = [
    "Le simegrès est un revêtement de peinture épais int-ext avec un aspect grésé-ribbé aux copolymères acryliques en dispersion aqueuse. il est présenté sous forme de pâte onctueuse principalement utilisé pour les facades de vos bâtiments et pour la décoration intérieur ",
    `
    <ul style = "width: 100%;">
      <li>Résistant aux chocs, aux intempéries et imperméables</li>
      <li>Laisse respirer le support</li>
      <li>Confère au support un aspect décoratif très esthétique</li>
      <li>Haut pouvoir garnissant</li>
      <li><b>Masquage des défauts:</b> Structure épaisse qui couvre les irrégularités</li>
    </ul>`,
    `
    <ul>
      <li><b>Liant:</b>Copolymères acrylique en dispersion aqueuse</li>
      <li><b>Aspect en pot:</b>Pâte onctueuse/li>
      <li><b>Aspect du feuil sec:</b>Structuré, aspect grésé-ribbé</li>
      <li><b>Densité:</b> 1,75%+-0,03%</li>
      <li><b>Extrait sec en poids:</b> 75%+-2%</li>
      <li><b>Séchage:</b>sec au tourner: 5-6h environs,variable en fonction des conditions climatiques plus long par temps froid et humide.</li>
      <li><b>Rendement:</b> 3kg/m² selon le support</li>
    </ul>`,
    `
    <div style="width: 100%">
        <table style =" width: 100%; border-collapse: collapse;margin-bottom: 40px;" >
            <tr>
            <th style = "border: 1px solid #aaa; padding: 8px; text-align: left;">Support<br>(Intérieur & Extérieur)</th>
            <td style = "border: 1px solid #aaa; padding: 8px; text-align: left;">Support conforme après préparation</td>
            </tr>
            <tr>
            <th style = "border: 1px solid #aaa; padding: 8px; text-align: left;">Impression</th>
            <td style = "border: 1px solid #aaa; padding: 8px; text-align: left;">1 couche de SIME GRÈS</td>
            </tr>
            <tr>
            <th style = "border: 1px solid #aaa; padding: 8px; text-align: left;">Finition</th>
            <td style = "border: 1px solid #aaa; padding: 8px; text-align: left;">1 à 2 couches de SIME GRÈS (en fonction du besoin)</td>
            </tr>
        </table>

        <p style="margin-top: 15px;">
            <strong>- Neufs :</strong> durs, sains, compacts, secs et bien nettoyés. Béton brut de type parement soigné. Béton ragréé adhérent, non friable et qui ne présente pas de laitance.<br>
            <strong>- Anciens :</strong> de même nature que les supports neufs, recouverts ou non d'anciennes peintures. Une reconnaissance préalable est nécessaire pour déterminer la nature des préparations éventuelles.<br>
            Les supports doivent être propres, secs et sains.
        </p>
    </div>
`
  ];

  function showContent(index, button) {
    document.getElementById("dynamicText").innerHTML = contents[index];

    // Retirer la classe active de tous les boutons
    const buttons = document.querySelectorAll(".menus button");
    buttons.forEach(btn => btn.classList.remove("active"));

    // Ajouter la classe active au bouton cliqué
    button.classList.add("active");
  }