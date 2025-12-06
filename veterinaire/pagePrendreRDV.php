<?php 
require_once "headerVeterinaire.php";
require_once "../Back-End/Back-Veterinaire.php";
require_once "../Back-End/pdo.php";
require_once "../Back-End/RecuperationInformation-Back.php";

$id_veterinaire = getInfosUtilisateurMail($connexion, $_SESSION['User_Mail'])['id_utilisateur'];

// Traitement du formulaire
if (isset($_POST['creer_rdv'])) {
    $id_animal = (int)$_POST['animal'];
    $date = $_POST['date'];
    $heure = $_POST['heure'];
    $motif = $_POST['motif'];
    $commentaire = isset($_POST['commentaire']) ? $_POST['commentaire'] : '';
    
    $id_rdv = creerRDVParVeterinaire($connexion, $id_veterinaire, $id_animal, $date, $heure, $motif, $commentaire);
    
    header('Location: pagePrendreRDV.php?msg=success&id=' . $id_rdv);
    exit();
}

// Récupérer les clients et leurs animaux
$clients = getAllClients($connexion);
$motifs = getMotifs($connexion);

// Récupérer les disponibilités pour le calendrier
$disponibilites = getDisponibilitesVeterinaire($connexion, $id_veterinaire);

// AJAX : Récupérer les animaux d'un client
if (isset($_GET['ajax']) && $_GET['ajax'] == 'animaux' && isset($_GET['client_id'])) {
    header('Content-Type: application/json');
    $animaux = getAnimauxClient($connexion, (int)$_GET['client_id']);
    echo json_encode($animaux);
    exit();
}

// AJAX : Récupérer les créneaux d'une disponibilité
if (isset($_GET['ajax']) && $_GET['ajax'] == 'creneaux' && isset($_GET['dispo_id'])) {
    header('Content-Type: application/json');
    $creneaux = getCreneauxDisponibles($connexion, (int)$_GET['dispo_id']);
    echo json_encode($creneaux);
    exit();
}
?>

<link rel="stylesheet" href="cssVeterinaire/pagePrendreRDV.css">

<h1>Prendre un rendez-vous</h1>

<?php if (isset($_GET['msg']) && $_GET['msg'] == 'success') { ?>
    <section class="message-success">
        ✅ Rendez-vous créé avec succès ! 
        <a href="pageprochainrdv.php">Voir l'agenda</a>
    </section>
<?php } ?>

<section class="prise-rdv">
    <form method="POST" action="" id="formRDV">
        
        <!-- ÉTAPE 1 : SÉLECTION DU CLIENT -->
        <section class="etape">
            <h2>1. Sélectionner le client</h2>
            <select name="client" id="selectClient" required>
                <option value="">-- Choisir un client --</option>
                <?php foreach ($clients as $client) { ?>
                    <option value="<?php echo $client['id_utilisateur']; ?>">
                        <?php echo htmlspecialchars($client['nom'] . ' ' . $client['prenom'] . ' (' . $client['email'] . ')'); ?>
                    </option>
                <?php } ?>
            </select>
        </section>
        
        <!-- ÉTAPE 2 : SÉLECTION DE L'ANIMAL -->
        <section class="etape" id="etapeAnimal" style="display:none;">
            <h2>2. Sélectionner l'animal</h2>
            <select name="animal" id="selectAnimal" required>
                <option value="">-- Choisir un animal --</option>
            </select>
        </section>
        
        <!-- ÉTAPE 3 : DATE ET HEURE -->
        <section class="etape" id="etapeDate" style="display:none;">
            <h2>3. Date et heure</h2>
            
            <section class="choix-date">
                <label for="selectDispo">Choisir une disponibilité :</label>
                <select id="selectDispo">
                    <option value="">-- Sélectionner une date --</option>
                    <?php foreach ($disponibilites as $dispo) { 
                        if ($dispo['est_disponible']) {
                            $date_obj = new DateTime($dispo['date_dispo']);
                    ?>
                        <option value="<?php echo $dispo['id_disponibilite']; ?>" 
                                data-date="<?php echo $dispo['date_dispo']; ?>">
                            <?php echo $date_obj->format('d/m/Y') . ' (' . substr($dispo['heure_debut'], 0, 5) . ' - ' . substr($dispo['heure_fin'], 0, 5) . ')'; ?>
                        </option>
                    <?php } } ?>
                </select>
            </section>
            
            <section class="choix-creneau" id="choixCreneau" style="display:none;">
                <label>Choisir un créneau :</label>
                <section class="liste-creneaux" id="listeCreneaux">
                    <!-- Créneaux chargés dynamiquement -->
                </section>
            </section>
            
            <input type="hidden" name="date" id="inputDate">
            <input type="hidden" name="heure" id="inputHeure">
        </section>
        
        <!-- ÉTAPE 4 : MOTIF -->
        <section class="etape" id="etapeMotif" style="display:none;">
            <h2>4. Motif de la consultation</h2>
            <select name="motif" id="selectMotif" required>
                <option value="">-- Choisir un motif --</option>
                <?php foreach ($motifs as $motif) { ?>
                    <option value="<?php echo htmlspecialchars($motif['nom_motif']); ?>">
                        <?php echo htmlspecialchars($motif['nom_motif']); ?>
                    </option>
                <?php } ?>
                <option value="Autre">Autre</option>
            </select>
            
            <label for="commentaire">Commentaire (optionnel) :</label>
            <textarea name="commentaire" id="commentaire" rows="3" placeholder="Notes supplémentaires..."></textarea>
        </section>
        
        <!-- RÉSUMÉ ET VALIDATION -->
        <section class="etape resume" id="etapeResume" style="display:none;">
            <h2>5. Résumé du rendez-vous</h2>
            <section class="recap">
                <p><strong>Client :</strong> <span id="recapClient">-</span></p>
                <p><strong>Animal :</strong> <span id="recapAnimal">-</span></p>
                <p><strong>Date :</strong> <span id="recapDate">-</span></p>
                <p><strong>Heure :</strong> <span id="recapHeure">-</span></p>
                <p><strong>Motif :</strong> <span id="recapMotif">-</span></p>
            </section>
            
            <button type="submit" name="creer_rdv" class="btn btn-confirmer">✓ Confirmer le rendez-vous</button>
        </section>
        
    </form>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectClient = document.getElementById('selectClient');
    const selectAnimal = document.getElementById('selectAnimal');
    const selectDispo = document.getElementById('selectDispo');
    const selectMotif = document.getElementById('selectMotif');
    
    const etapeAnimal = document.getElementById('etapeAnimal');
    const etapeDate = document.getElementById('etapeDate');
    const etapeMotif = document.getElementById('etapeMotif');
    const etapeResume = document.getElementById('etapeResume');
    
    const choixCreneau = document.getElementById('choixCreneau');
    const listeCreneaux = document.getElementById('listeCreneaux');
    
    const inputDate = document.getElementById('inputDate');
    const inputHeure = document.getElementById('inputHeure');
    
    // Quand on sélectionne un client
    selectClient.addEventListener('change', function() {
        if (this.value) {
            fetch('?ajax=animaux&client_id=' + this.value)
                .then(response => response.json())
                .then(data => {
                    selectAnimal.innerHTML = '<option value="">-- Choisir un animal --</option>';
                    data.forEach(animal => {
                        selectAnimal.innerHTML += `<option value="${animal.id_animal}">${animal.nom} (${animal.espece || 'Non spécifié'})</option>`;
                    });
                    etapeAnimal.style.display = 'block';
                    document.getElementById('recapClient').textContent = selectClient.options[selectClient.selectedIndex].text;
                });
        } else {
            etapeAnimal.style.display = 'none';
        }
    });
    
    // Quand on sélectionne un animal
    selectAnimal.addEventListener('change', function() {
        if (this.value) {
            etapeDate.style.display = 'block';
            document.getElementById('recapAnimal').textContent = selectAnimal.options[selectAnimal.selectedIndex].text;
        }
    });
    
    // Quand on sélectionne une disponibilité
    selectDispo.addEventListener('change', function() {
        if (this.value) {
            fetch('?ajax=creneaux&dispo_id=' + this.value)
                .then(response => response.json())
                .then(data => {
                    listeCreneaux.innerHTML = '';
                    if (data.length === 0) {
                        listeCreneaux.innerHTML = '<p class="no-creneau">Aucun créneau disponible</p>';
                    } else {
                        data.forEach(creneau => {
                            listeCreneaux.innerHTML += `
                                <button type="button" class="btn-creneau" 
                                        data-date="${selectDispo.options[selectDispo.selectedIndex].dataset.date}"
                                        data-heure="${creneau.heure_debut}">
                                    ${creneau.heure_debut} - ${creneau.heure_fin}
                                </button>`;
                        });
                        
                        // Ajouter les événements sur les créneaux
                        document.querySelectorAll('.btn-creneau').forEach(btn => {
                            btn.addEventListener('click', function() {
                                document.querySelectorAll('.btn-creneau').forEach(b => b.classList.remove('selected'));
                                this.classList.add('selected');
                                inputDate.value = this.dataset.date;
                                inputHeure.value = this.dataset.heure;
                                
                                const dateObj = new Date(this.dataset.date);
                                document.getElementById('recapDate').textContent = dateObj.toLocaleDateString('fr-FR');
                                document.getElementById('recapHeure').textContent = this.dataset.heure;
                                
                                etapeMotif.style.display = 'block';
                            });
                        });
                    }
                    choixCreneau.style.display = 'block';
                });
        }
    });
    
    // Quand on sélectionne un motif
    selectMotif.addEventListener('change', function() {
        if (this.value && inputDate.value && inputHeure.value) {
            document.getElementById('recapMotif').textContent = this.value;
            etapeResume.style.display = 'block';
        }
    });
});
</script>

<?php include "footerVeterinaire.php"; ?>
