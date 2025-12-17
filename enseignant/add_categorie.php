<?php require_once __DIR__ . "/../includes/header.php"; ?>
<?php
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
// Only show modal if action=create
$showModal = (isset($_GET['action']) && $_GET['action'] === 'create');

// ========== PART 1: HANDLE FORM SUBMISSION (INSERT) ==========
// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_category'])) {
    
    // Get the data from form and clean it
    $nom = trim($_POST['nom']);  // trim() removes spaces from start/end
    $description = trim($_POST['description']);
    $user_id = $_SESSION['userid'];  // Get current logged-in user ID
    
    // Validate: Make sure name is not empty
    if (!empty($nom)) {
        try {
            // Prepare SQL query to insert into database
            // :nom, :description, :user_id are placeholders (prevent SQL injection)
            $stmt = $pdo->prepare("INSERT INTO category (nom, description, user_id) VALUES (:nom, :description, :user_id)");
            
            // Replace placeholders with actual values
            $stmt->bindParam(':nom', $nom);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':user_id', $user_id);
            
            // Execute the query (actually insert into database)
            if ($stmt->execute()) {
                // Success! Redirect to remove ?action=create from URL
                header("Location: categories.php?success=1");
                exit();
            }
        } catch (PDOException $e) {
            // If error, save error message
            $error = "Erreur lors de la création de la catégorie.";
        }
    } else {
        // If name is empty, show error
        $error = "Le nom de la catégorie est obligatoire.";
    }
}
?>
<?php if ($showModal): ?>
<!-- Modal: Créer Catégorie -->
<section id="createCategoryModal" class="flex fixed inset-0 bg-black bg-opacity-50  items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full mx-4 max-h-[90vh] overflow-y-auto">
        <div class="p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-900">Nouvelle Catégorie</h3>
                <a href="categories.php" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </a>
            </div>
            <form method="post" action="categories.php">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Nom de la catégorie *
                    </label>
                    <input type="text" name="nom" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent" placeholder="Ex: HTML/CSS">
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Description
                    </label>
                    <textarea name="description" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent" placeholder="Décrivez cette catégorie..."></textarea>
                </div>

                <div class="flex gap-3">
                    <a href="categories.php" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition text-center">
                        Annuler
                    </a>
                    <button type="submit" name="create_category" class="flex-1 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                        <i class="fas fa-check mr-2"></i>Créer
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>