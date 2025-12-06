<?php 
require_once "headerVeterinaire.php";
require_once "../Back-End/Back-Veterinaire.php";
require_once "../Back-End/pdo.php";
require_once "../Back-End/RecuperationInformation-Back.php";

$id_veterinaire = getInfosUtilisateurMail($connexion, $_SESSION['User_Mail'])['id_utilisateur'];

// Traitement formulaire
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['creer_rdv'])) {
    $client_type = $_POST['client_type'];
    
    // Nouveau client ?
    if ($client_type == 'nouveau') {
        $nom = $_POST['nouveau_nom'];
        $prenom = $_POST['nouveau_prenom'];
        $email = $_POST['nouveau_email'];
        $telephone = $_POST['nouveau_telephone'] ?? '';
        
        // Créer l'utilisateur
        $sql = "INSERT INTO Utilisateur (nom, prenom, email, telephone, mot_de_passe, role) VALUES (:nom, :prenom, :email, :tel, :mdp, 'client')";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':nom', $nom);
        $stmt->bindValue(':prenom', $prenom);
        $stmt->bindValue(':email', $email);
        $stmt->bindValue(':tel', $telephone);
        $stmt->bindValue(':mdp', password_hash('temp123', PASSWORD_DEFAULT));
        $stmt->execute();
        $id_client = $connexion->lastInsertId();
        
        // Créer l'animal
        $animal_nom = $_POST['animal_nom'];
        $animal_espece = $_POST['animal_espece'];
        $sql = "INSERT INTO Animal (nom, espece, id_proprietaire, id_veterinaire) VALUES (:nom, :espece, :prop, :vet)";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':nom', $animal_nom);
        $stmt->bindValue(':espece', $animal_espece);
        $stmt->bindValue(':prop', $id_client, PDO::PARAM_INT);
        $stmt->bindValue(':vet', $id_veterinaire, PDO::PARAM_INT);
        $stmt->execute();
        $id_animal = $connexion->lastInsertId();
    } else {
        $id_animal = (int)$_POST['animal'];
    }
    
    $date = $_POST['date_rdv'];
    $heure = $_POST['heure_rdv'];
    $motif = $_POST['motif'];
    $commentaire = $_POST['commentaire'] ?? '';
    
    creerRDVParVeterinaire($connexion, $id_veterinaire, $id_animal, $date, $heure, $motif, $commentaire);
    
    header('Location: pagePrendreRDV.php?success=1');
    exit();
}

// AJAX
if (isset($_GET['ajax'])) {
    header('Content-Type: application/json');
    if ($_GET['ajax'] == 'animaux' && isset($_GET['client_id'])) {
        echo json_encode(getAnimauxClient($connexion, (int)$_GET['client_id']));
    }
    exit();
}

$clients = getAllClients($connexion);
$disponibilites = getDisponibilitesVeterinaire($connexion, $id_veterinaire);
?>
<link rel="stylesheet" href="cssVeterinaire/pagePrendreRDV.css">

<h1>Prendre un rendez-vous</h1>

<?php if (isset($_GET['success'])) { ?>
<div class="message-success">✅ Rendez-vous créé avec succès ! <a href="pageprochainrdv.php">Voir l'agenda</a></div>
<?php } ?>

<div class="form-container">
    <form method="POST" id="formRDV">
        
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
                    <select name="client" id="selectClient" onchange="chargerAnimaux()">
                        <option value="">-- Choisir un client --</option>
                        <?php foreach ($clients as $c) { ?>
                        <option value="<?php echo $c['id_utilisateur']; ?>"><?php echo htmlspecialchars($c['nom'] . ' ' . $c['prenom'] . ' (' . $c['email'] . ')'); ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Animal</label>
                    <select name="animal" id="selectAnimal">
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
            
            <?php if (count($disponibilites) > 0) { ?>
            <div class="dispos-rapides">
                <p>📅 Disponibilités rapides :</p>
                <div class="dispos-list">
                    <?php foreach (array_slice($disponibilites, 0, 5) as $d) { 
                        $dateObj = new DateTime($d['date_dispo']);
                    ?>
                    <button type="button" class="dispo-btn" onclick="setDateTime('<?php echo $d['date_dispo']; ?>', '<?php echo substr($d['heure_debut'], 0, 5); ?>')">
                        <?php echo $dateObj->format('d/m'); ?> à <?php echo substr($d['heure_debut'], 0, 5); ?>
                    </button>
                    <?php } ?>
                </div>
            </div>
            <?php } ?>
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
        
        <button type="submit" name="creer_rdv" class="btn-submit">✓ Créer le rendez-vous</button>
    </form>
</div>

<script>
function toggleClientType() {
    const type = document.querySelector('input[name="client_type"]:checked').value;
    document.getElementById('sectionExistant').style.display = type === 'existant' ? 'block' : 'none';
    document.getElementById('sectionNouveau').style.display = type === 'nouveau' ? 'block' : 'none';
}

function chargerAnimaux() {
    const clientId = document.getElementById('selectClient').value;
    const selectAnimal = document.getElementById('selectAnimal');
    
    if (!clientId) {
        selectAnimal.innerHTML = '<option value="">-- Choisir d\'abord un client --</option>';
        return;
    }
    
    fetch('?ajax=animaux&client_id=' + clientId)
        .then(r => r.json())
        .then(data => {
            selectAnimal.innerHTML = '<option value="">-- Choisir un animal --</option>';
            data.forEach(a => {
                selectAnimal.innerHTML += `<option value="${a.id_animal}">${a.nom} (${a.espece || 'N/A'})</option>`;
            });
        });
}

function setDateTime(date, heure) {
    document.getElementById('dateRDV').value = date;
    document.getElementById('heureRDV').value = heure;
}
</script>

<?php include "footerVeterinaire.php"; ?>
