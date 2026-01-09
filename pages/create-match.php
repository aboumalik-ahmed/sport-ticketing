<?php
/**
 * Page de création de match
 */

// Protéger la page
requireUserType('organizer');

$pageTitle = "Créer un match";

// Récupérer toutes les équipes
$teams = Team::getAll();

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = [];
    
    // Validation
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $errors[] = "Token de sécurité invalide";
    }
    
    if (empty($_POST['team1_id']) || empty($_POST['team2_id'])) {
        $errors[] = "Les deux équipes sont requises";
    }
    
    if ($_POST['team1_id'] == $_POST['team2_id']) {
        $errors[] = "Les deux équipes doivent être différentes";
    }
    
    if (empty($_POST['match_date'])) {
        $errors[] = "La date du match est requise";
    } elseif (strtotime($_POST['match_date']) < time()) {
        $errors[] = "La date du match doit être dans le futur";
    }
    
    if (empty($_POST['venue'])) {
        $errors[] = "Le lieu est requis";
    }
    
    if (empty($_POST['total_seats']) || $_POST['total_seats'] > MAX_SEATS_PER_MATCH) {
        $errors[] = "Le nombre de places doit être entre 1 et " . MAX_SEATS_PER_MATCH;
    }
    
    // Validation des catégories (minimum 1, maximum 3)
    $categories = [];
    if (isset($_POST['categories']) && is_array($_POST['categories'])) {
        foreach ($_POST['categories'] as $cat) {
            if (!empty($cat['name']) && !empty($cat['price']) && !empty($cat['seats'])) {
                $categories[] = [
                    'name' => sanitize($cat['name']),
                    'price' => (float)$cat['price'],
                    'available_seats' => (int)$cat['seats']
                ];
            }
        }
    }
    
    if (empty($categories)) {
        $errors[] = "Au moins une catégorie est requise";
    } elseif (count($categories) > MAX_CATEGORIES) {
        $errors[] = "Maximum " . MAX_CATEGORIES . " catégories autorisées";
    }
    
    // Vérifier que le total des places des catégories ne dépasse pas le total
    $totalCategorySeats = array_sum(array_column($categories, 'available_seats'));
    if ($totalCategorySeats > $_POST['total_seats']) {
        $errors[] = "Le total des places des catégories dépasse le nombre total de places";
    }
    
    if (empty($errors)) {
        $organizer = new Organizer();
        $organizer->setId($_SESSION['user_id']);
        
        $matchData = [
            'team1_id' => (int)$_POST['team1_id'],
            'team2_id' => (int)$_POST['team2_id'],
            'match_date' => $_POST['match_date'],
            'venue' => sanitize($_POST['venue']),
            'duration' => !empty($_POST['duration']) ? (int)$_POST['duration'] : 90,
            'total_seats' => (int)$_POST['total_seats']
        ];
        
        $matchId = $organizer->createMatch($matchData, $categories);
        
        if ($matchId) {
            setFlashMessage("Match créé avec succès ! En attente de validation par l'administrateur.", "success");
            redirect('organizer-dashboard');
        } else {
            $errors[] = "Erreur lors de la création du match";
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="create-match-page">
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-plus-circle"></i> Créer un nouveau match</h1>
            <a href="<?php echo BASE_URL; ?>organizer-dashboard" class="btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo escape($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="" class="create-match-form" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

            <!-- Section Équipes -->
            <div class="form-section">
                <h3><i class="fas fa-users"></i> Équipes</h3>

                <div class="form-row">
                    <div class="form-group">
                        <label for="team1_id">Équipe 1 *</label>
                        <select name="team1_id" id="team1_id" required>
                            <option value="">-- Choisir une équipe --</option>
                            <?php foreach ($teams as $team): ?>
                                <option value="<?php echo $team['id']; ?>"
                                        <?php echo (isset($_POST['team1_id']) && $_POST['team1_id'] == $team['id']) ? 'selected' : ''; ?>>
                                    <?php echo escape($team['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="team2_id">Équipe 2 *</label>
                        <select name="team2_id" id="team2_id" required>
                            <option value="">-- Choisir une équipe --</option>
                            <?php foreach ($teams as $team): ?>
                                <option value="<?php echo $team['id']; ?>"
                                        <?php echo (isset($_POST['team2_id']) && $_POST['team2_id'] == $team['id']) ? 'selected' : ''; ?>>
                                    <?php echo escape($team['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    Équipe manquante ? <a href="#" onclick="openTeamModal(); return false;">Créer une nouvelle équipe</a>
                </div>
            </div>

            <!-- Section Détails -->
            <div class="form-section">
                <h3><i class="fas fa-info-circle"></i> Détails du match</h3>

                <div class="form-row">
                    <div class="form-group">
                        <label for="match_date">Date et heure *</label>
                        <input type="datetime-local" name="match_date" id="match_date"
                               value="<?php echo isset($_POST['match_date']) ? $_POST['match_date'] : ''; ?>"
                               min="<?php echo date('Y-m-d\TH:i'); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="duration">Durée (minutes)</label>
                        <input type="number" name="duration" id="duration"
                               value="<?php echo isset($_POST['duration']) ? $_POST['duration'] : 90; ?>"
                               min="60" max="180">
                    </div>
                </div>

                <div class="form-group">
                    <label for="venue">Lieu du match *</label>
                    <input type="text" name="venue" id="venue"
                           value="<?php echo isset($_POST['venue']) ? escape($_POST['venue']) : ''; ?>"
                           placeholder="Ex: Stade Mohammed V, Casablanca" required>
                </div>

                <div class="form-group">
                    <label for="total_seats">Nombre total de places *</label>
                    <input type="number" name="total_seats" id="total_seats"
                           value="<?php echo isset($_POST['total_seats']) ? $_POST['total_seats'] : ''; ?>"
                           min="1" max="<?php echo MAX_SEATS_PER_MATCH; ?>" required>
                    <small>Maximum <?php echo MAX_SEATS_PER_MATCH; ?> places</small>
                </div>
            </div>

            <!-- Section Catégories -->
            <div class="form-section">
                <h3><i class="fas fa-tags"></i> Catégories de billets</h3>
                <p class="section-description">Définissez jusqu'à 3 catégories de billets</p>

                <div id="categories-container">
                    <!-- Catégorie 1 (par défaut) -->
                    <div class="category-group">
                        <div class="category-header">
                            <h4>Catégorie 1</h4>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Nom de la catégorie *</label>
                                <input type="text" name="categories[0][name]"
                                       placeholder="Ex: VIP, Tribune, Pelouse"
                                       value="<?php echo isset($_POST['categories'][0]['name']) ? escape($_POST['categories'][0]['name']) : ''; ?>"
                                       required>
                            </div>
                            <div class="form-group">
                                <label>Prix (MAD) *</label>
                                <input type="number" name="categories[0][price]" step="0.01" min="0"
                                       placeholder="0.00"
                                       value="<?php echo isset($_POST['categories'][0]['price']) ? $_POST['categories'][0]['price'] : ''; ?>"
                                       required>
                            </div>
                            <div class="form-group">
                                <label>Nombre de places *</label>
                                <input type="number" name="categories[0][seats]" min="1"
                                       placeholder="100"
                                       value="<?php echo isset($_POST['categories'][0]['seats']) ? $_POST['categories'][0]['seats'] : ''; ?>"
                                       required>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="button" class="btn-secondary" id="addCategoryBtn">
                    <i class="fas fa-plus"></i> Ajouter une catégorie
                </button>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary btn-large">
                    <i class="fas fa-check"></i> Créer le match
                </button>
                <a href="<?php echo BASE_URL; ?>organizer-dashboard" class="btn-secondary btn-large">
                    <i class="fas fa-times"></i> Annuler
                </a>
            </div>
        </form>
    </div>
</section>

<!-- Modal pour créer une équipe -->
<div id="teamModal" class="modal">
    <div class="modal-content">
        <span class="modal-close">&times;</span>
        <h3><i class="fas fa-shield-alt"></i> Créer une nouvelle équipe</h3>

        <form id="teamForm" method="POST" action="<?php echo BASE_URL; ?>process-ticket" enctype="multipart/form-data">
            <input type="hidden" name="action" value="create_team">
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

            <div class="form-group">
                <label for="team_name">Nom de l'équipe *</label>
                <input type="text" name="team_name" id="team_name" required>
            </div>

            <div class="form-group">
                <label for="team_logo">Logo de l'équipe (optionnel)</label>
                <input type="file" name="team_logo" id="team_logo" accept="image/*">
                <small>Formats acceptés: JPG, PNG, GIF (max 5MB)</small>
            </div>

            <button type="submit" class="btn-primary btn-block">
                <i class="fas fa-save"></i> Créer l'équipe
            </button>
        </form>
    </div>
</div>

<script>
// Gestion des catégories dynamiques
let categoryCount = 1;
const maxCategories = <?php echo MAX_CATEGORIES; ?>;

document.getElementById('addCategoryBtn').addEventListener('click', function() {
    if (categoryCount >= maxCategories) {
        alert('Maximum ' + maxCategories + ' catégories autorisées');
        return;
    }

    categoryCount++;
    const container = document.getElementById('categories-container');
    const categoryHTML = `
        <div class="category-group" id="category-${categoryCount}">
            <div class="category-header">
                <h4>Catégorie ${categoryCount}</h4>
                <button type="button" class="btn-sm btn-danger" onclick="removeCategory(${categoryCount})">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Nom de la catégorie *</label>
                    <input type="text" name="categories[${categoryCount - 1}][name]"
                           placeholder="Ex: VIP, Tribune, Pelouse" required>
                </div>
                <div class="form-group">
                    <label>Prix (MAD) *</label>
                    <input type="number" name="categories[${categoryCount - 1}][price]"
                           step="0.01" min="0" placeholder="0.00" required>
                </div>
                <div class="form-group">
                    <label>Nombre de places *</label>
                    <input type="number" name="categories[${categoryCount - 1}][seats]"
                           min="1" placeholder="100" required>
                </div>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', categoryHTML);

    if (categoryCount >= maxCategories) {
        this.style.display = 'none';
    }
});

function removeCategory(id) {
    document.getElementById('category-' + id).remove();
    categoryCount--;
    document.getElementById('addCategoryBtn').style.display = 'block';
}

// Modal équipe
function openTeamModal() {
    document.getElementById('teamModal').style.display = 'block';
}

document.querySelector('#teamModal .modal-close').addEventListener('click', function() {
    document.getElementById('teamModal').style.display = 'none';
});

window.addEventListener('click', function(event) {
    const modal = document.getElementById('teamModal');
    if (event.target === modal) {
        modal.style.display = 'none';
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>