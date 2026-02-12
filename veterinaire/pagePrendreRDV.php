<?php
// ⚠️ TRAITEMENT AJAX EN TOUT PREMIER
if (isset($_GET['ajax'])) {
    session_start();
    require_once "../Back-End/pdo.php";
    require_once "../Back-End/Back-Veterinaire.php";

    header('Content-Type: application/json'); // JSON response [web:70]

    if ($_GET['ajax'] == 'animaux' && isset($_GET['client_id'])) {
        $animaux = getAnimauxClient($connexion, (int)$_GET['client_id']);
        echo json_encode($animaux);
        exit();
    }

    // ✅ Dispos filtrées par date (optionnel)
    if ($_GET['ajax'] == 'disponibilites' && isset($_GET['vet_id'])) {
        $date = isset($_GET['date']) && $_GET['date'] !== '' ? $_GET['date'] : null;
        $dispos = getDisponibilitesVeterinaire($connexion, (int)$_GET['vet_id'], $date);
        echo json_encode($dispos);
        exit();
    }

    echo json_encode([]);
    exit();
}

require_once __DIR__ . '/../config.php';
require_once "headerVeterinaire.php";
require_once __DIR__ . "/../Back-End/Back-Veterinaire.php";
require_once __DIR__ . "/../Back-End/pdo.php";
require_once __DIR__ . "/../Back-End/RecuperationInformation-Back.php";

$id_veterinaire = (int)getInfosUtilisateurMail($connexion, $_SESSION['User_Mail'])['id_utilisateur'];


// ==============================
// Traitement formulaire (POST)
// ==============================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['creer_rdv'])) {

    $connexion->beginTransaction();

    try {
        $client_type = $_POST['client_type'] ?? 'existant';

        // ---- 1) Créer / récupérer animal
        if ($client_type === 'nouveau') {
            $nom = trim($_POST['nouveau_nom'] ?? '');
            $prenom = trim($_POST['nouveau_prenom'] ?? '');
            $email = trim($_POST['nouveau_email'] ?? '');
            $telephone = trim($_POST['nouveau_telephone'] ?? '');

            if ($nom === '' || $prenom === '' || $email === '') {
                throw new Exception("Infos client incomplètes");
            }

            // Création client
            $sql = "INSERT INTO Utilisateur (nom, prenom, email, telephone, mot_de_passe, role)
                    VALUES (:nom, :prenom, :email, :tel, :mdp, 'client')";
            $stmt = $connexion->prepare($sql);
            $stmt->bindValue(':nom', $nom);
            $stmt->bindValue(':prenom', $prenom);
            $stmt->bindValue(':email', $email);
            $stmt->bindValue(':tel', $telephone);
            $stmt->bindValue(':mdp', password_hash('temp123', PASSWORD_DEFAULT));
            $stmt->execute();

            $id_client = (int)$connexion->lastInsertId();

            // Création animal
            $animal_nom = trim($_POST['animal_nom'] ?? '');
            $animal_espece = $_POST['animal_espece'] ?? '';

            if ($animal_nom === '' || $animal_espece === '') {
                throw new Exception("Infos animal incomplètes");
            }

            $sql = "INSERT INTO Animal (nom, espece, id_proprietaire, id_veterinaire)
                    VALUES (:nom, :espece, :prop, :vet)";
            $stmt = $connexion->prepare($sql);
            $stmt->bindValue(':nom', $animal_nom);
            $stmt->bindValue(':espece', $animal_espece);
            $stmt->bindValue(':prop', $id_client, PDO::PARAM_INT);
            $stmt->bindValue(':vet', $id_veterinaire, PDO::PARAM_INT);
            $stmt->execute();

            $id_animal = (int)$connexion->lastInsertId();
        } else {
            $id_animal = (int)($_POST['animal'] ?? 0);
            if ($id_animal <= 0) {
                throw new Exception("Animal non sélectionné");
            }
        }

        // ---- 2) Données RDV
        $id_vet_rdv = isset($_POST['veterinaire']) ? (int)$_POST['veterinaire'] : $id_veterinaire;

        $date = $_POST['date_rdv'] ?? '';
        $heure = $_POST['heure_rdv'] ?? '';
        $motif = $_POST['motif'] ?? '';
        $commentaire = $_POST['commentaire'] ?? '';

        if ($date === '' || $heure === '' || $motif === '') {
            throw new Exception("Infos RDV incomplètes");
        }

        // ---- 3) Check anti doublon côté PHP
        if (creneauEstPris($connexion, $id_vet_rdv, $date, $heure)) {
            throw new Exception("Créneau déjà pris");
        }

        // ---- 4) Création RDV
        creerRDVParVeterinaire($connexion, $id_vet_rdv, $id_animal, $date, $heure, $motif, $commentaire);

        // ---- 5) Suppression de la dispo en BD (disparaît totalement)
        supprimerDisponibiliteExacte($connexion, $id_vet_rdv, $date, $heure);

        $connexion->commit();
        header('Location: pagePrendreRDV.php?success=1');
        exit();

    } catch (Throwable $e) {
        if ($connexion->inTransaction()) {
            $connexion->rollBack();
        }
        header('Location: pagePrendreRDV.php?error=1');
        exit();
    }
}


// ==============================
// Affichage page
// ==============================
require_once "headerVeterinaire.php";

$clients = getAllClients($connexion);
$disponibilites = getDisponibilitesVeterinaire($connexion, $id_veterinaire, null); // toutes (>= aujourd'hui)
$veterinaires = getAllVeterinaires($connexion);
?>
<link rel="stylesheet" href="<?php echo CSS_VETERINAIRE_URL; ?>pagePrendreRDV.css">

<h1>Prendre un rendez-vous</h1>

<?php if (isset($_GET['success'])) { ?>
<div class="message-success">✅ Rendez-vous créé avec succès ! <a href="pageprochainrdv.php">Voir l'agenda</a></div>
<?php } ?>

<?php if (isset($_GET['error'])) { ?>
<div class="message-error">⚠️ Impossible de créer le rendez-vous (créneau pris ou données invalides).</div>
<?php } ?>

<div class="form-container">
    <form method="POST" id="formRDV">

        <!-- VÉTÉRINAIRE -->
        <div class="form-section">
            <h2>0. Vétérinaire qui assurera le RDV</h2>
            <div class="form-group">
                <label>Vétérinaire *</label>
                <select name="veterinaire" id="selectVeterinaire" required>
                    <?php foreach ($veterinaires as $vet) { ?>
                    <option value="<?php echo $vet['id_utilisateur']; ?>"
                            <?php echo ((int)$vet['id_utilisateur'] === (int)$id_veterinaire) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($vet['nom'] . ' ' . $vet['prenom']); ?>
                    </option>
                    <?php } ?>
                </select>
            </div>
        </div>

        <!-- TYPE DE CLIENT -->
        <div class="form-section">
            <h2>1. Type de client</h2>
            <div class="client-type-selector">
                <label class="type-option">
                    <input type="radio" name="client_type" value="existant" checked onchange="toggleClientType()">
                    <span class="type-box">
                        <span class="type-icon">👤</span>
                        <span class="type-label">Client existant</span>
                    </span>
                </label>
                <label class="type-option">
                    <input type="radio" name="client_type" value="nouveau" onchange="toggleClientType()">
                    <span class="type-box">
                        <span class="type-icon">➕</span>
                        <span class="type-label">Nouveau client</span>
                    </span>
                </label>
            </div>
        </div>

        <!-- CLIENT EXISTANT -->
        <div class="form-section" id="sectionExistant">
            <h2>2. Sélectionner le client et l'animal</h2>
            <div class="form-row">
                <div class="form-group">
                    <label>Client</label>
                    <select name="client" id="selectClient">
                        <option value="">-- Choisir un client --</option>
                        <?php foreach ($clients as $c) { ?>
                        <option value="<?php echo $c['id_utilisateur']; ?>">
                            <?php echo htmlspecialchars($c['nom'] . ' ' . $c['prenom'] . ' (' . $c['email'] . ')'); ?>
                        </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Animal</label>
                    <select name="animal" id="selectAnimal" required>
                        <option value="">-- Choisir d'abord un client --</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- NOUVEAU CLIENT -->
        <div class="form-section" id="sectionNouveau" style="display:none;">
            <h2>2. Informations du nouveau client</h2>
            <div class="form-row">
                <div class="form-group">
                    <label>Nom *</label>
                    <input type="text" name="nouveau_nom" placeholder="Nom">
                </div>
                <div class="form-group">
                    <label>Prénom *</label>
                    <input type="text" name="nouveau_prenom" placeholder="Prénom">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="nouveau_email" placeholder="email@exemple.com">
                </div>
                <div class="form-group">
                    <label>Téléphone</label>
                    <input type="tel" name="nouveau_telephone" placeholder="06 00 00 00 00">
                </div>
            </div>

            <h3>Informations de l'animal</h3>
            <div class="form-row">
                <div class="form-group">
                    <label>Nom de l'animal *</label>
                    <input type="text" name="animal_nom" placeholder="Nom de l'animal">
                </div>
                <div class="form-group">
                    <label>Espèce *</label>
                    <select name="animal_espece">
                        <option value="Chien">Chien</option>
                        <option value="Chat">Chat</option>
                        <option value="Oiseau">Oiseau</option>
                        <option value="Rongeur">Rongeur</option>
                        <option value="Reptile">Reptile</option>
                        <option value="Autre">Autre</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- DATE ET HEURE -->
        <div class="form-section">
            <h2>3. Date et heure du rendez-vous</h2>
            <div class="form-row">
                <div class="form-group">
                    <label>Date *</label>
                    <input type="date" name="date_rdv" id="dateRDV" min="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="form-group">
                    <label>Heure *</label>
                    <input type="time" name="heure_rdv" id="heureRDV" required>
                </div>
            </div>

            <!-- Zone des disponibilités rapides -->
            <div id="dispos-container">
                <?php if (count($disponibilites) > 0) { ?>
                <div class="dispos-rapides">
                    <p>⚡ Disponibilités rapides</p>
                    <div class="dispos-list">
                        <?php foreach (array_slice($disponibilites, 0, 5) as $d) {
                            $dateObj = new DateTime($d['date_dispo']);
                        ?>
                        <button type="button" class="dispo-btn"
                                onclick="setDateTime('<?php echo $d['date_dispo']; ?>', '<?php echo substr($d['heure_debut'], 0, 5); ?>')">
                            <?php echo $dateObj->format('d/m'); ?> · <?php echo substr($d['heure_debut'], 0, 5); ?>
                        </button>
                        <?php } ?>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>

        <!-- MOTIF -->
        <div class="form-section">
            <h2>4. Motif de la consultation</h2>
            <div class="form-group">
                <label>Motif *</label>
                <select name="motif" required>
                    <option value="">-- Choisir --</option>
                    <option value="Consultation générale">Consultation générale</option>
                    <option value="Vaccination">Vaccination</option>
                    <option value="Chirurgie">Chirurgie</option>
                    <option value="Urgence">Urgence</option>
                    <option value="Suivi">Suivi</option>
                    <option value="Autre">Autre</option>
                </select>
            </div>
            <div class="form-group">
                <label>Commentaire</label>
                <textarea name="commentaire" rows="3" placeholder="Notes supplémentaires..."></textarea>
            </div>
        </div>

        <button type="submit" name="creer_rdv" class="btn-submit">✅ Créer le rendez-vous</button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectClient = document.getElementById('selectClient');
    const selectVeterinaire = document.getElementById('selectVeterinaire');
    const dateRDV = document.getElementById('dateRDV');

    selectClient.addEventListener('change', chargerAnimaux);
    selectVeterinaire.addEventListener('change', chargerDisponibilites);
    dateRDV.addEventListener('change', chargerDisponibilites); // ✅ update quand la date change [web:13]

    // Optionnel: si une date est déjà remplie au chargement, charger les dispos filtrées
    if (dateRDV.value) {
        chargerDisponibilites();
    }
});

function toggleClientType() {
    const type = document.querySelector('input[name="client_type"]:checked').value;
    document.getElementById('sectionExistant').style.display = type === 'existant' ? 'block' : 'none';
    document.getElementById('sectionNouveau').style.display = type === 'nouveau' ? 'block' : 'none';

    const selectAnimal = document.getElementById('selectAnimal');
    if (type === 'existant') {
        selectAnimal.setAttribute('required', 'required');
    } else {
        selectAnimal.removeAttribute('required');
    }
}

function chargerAnimaux() {
    const clientId = document.getElementById('selectClient').value;
    const selectAnimal = document.getElementById('selectAnimal');

    selectAnimal.innerHTML = '<option value="">⏳ Chargement...</option>';

    if (!clientId) {
        selectAnimal.innerHTML = '<option value="">-- Choisir d\\\'abord un client --</option>';
        return;
    }

    fetch(`pagePrendreRDV.php?ajax=animaux&client_id=${clientId}`)
        .then(response => response.json())
        .then(data => {
            if (!data || data.length === 0) {
                selectAnimal.innerHTML = '<option value="">❌ Aucun animal pour ce client</option>';
                return;
            }

            selectAnimal.innerHTML = '<option value="">-- Choisir un animal --</option>';
            data.forEach(animal => {
                const option = document.createElement('option');
                option.value = animal.id_animal;
                option.textContent = `${animal.nom} (${animal.espece || 'N/A'})`;
                selectAnimal.appendChild(option);
            });
        })
        .catch(error => {
            console.error('Erreur:', error);
            selectAnimal.innerHTML = '<option value="">⚠️ Erreur de chargement</option>';
        });
}

function chargerDisponibilites() {
    const vetId = document.getElementById('selectVeterinaire').value;
    const date = document.getElementById('dateRDV').value; // YYYY-MM-DD (format normalisé) [web:68]
    const container = document.getElementById('dispos-container');

    if (!vetId) return;

    container.innerHTML = '<p style="text-align:center;">⏳ Chargement des disponibilités...</p>';

    const params = new URLSearchParams();
    params.append('ajax', 'disponibilites');
    params.append('vet_id', vetId);
    if (date) params.append('date', date); // ✅ filtre par date [web:61]

    fetch(`pagePrendreRDV.php?${params.toString()}`)
        .then(response => response.json()) // parse JSON [web:70]
        .then(data => {
            if (!data || data.length === 0) {
                container.innerHTML = '<p style="text-align:center;color:#999;">Aucune disponibilité pour cette date</p>';
                return;
            }

            let html = '<div class="dispos-rapides"><p>⚡ Disponibilités rapides</p><div class="dispos-list">';

            data.slice(0, 5).forEach(dispo => {
                const heure = dispo.heure_debut.substring(0, 5);

                // Évite new Date('YYYY-MM-DD') (risque timezone), on formate en string
                const parts = dispo.date_dispo.split('-'); // YYYY-MM-DD
                const dateStr = `${parts[2]}/${parts[1]}`; // dd/mm

                html += `<button type="button" class="dispo-btn" onclick="setDateTime('${dispo.date_dispo}', '${heure}')">
                    ${dateStr} · ${heure}
                </button>`;
            });

            html += '</div></div>';
            container.innerHTML = html;
        })
        .catch(error => {
            console.error('Erreur:', error);
            container.innerHTML = '<p style="text-align:center;color:#e74c3c;">⚠️ Erreur de chargement</p>';
        });
}

function setDateTime(date, heure) {
    document.getElementById('dateRDV').value = date;
    document.getElementById('heureRDV').value = heure;

    // Optionnel: quand on clique une dispo rapide, on recharge la liste filtrée
    // pour rester cohérent si besoin
    chargerDisponibilites();
}
</script>

<?php include "footerVeterinaire.php"; ?>
