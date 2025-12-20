<?php require_once __DIR__ . "/../config/database.php";
// Start session to access logged-in user info
session_start();
// Include header (navigation, etc.)
$action = $_GET['action'] ?? null;
?>

<?php 
// DELETE category (safe)
if (isset($action) && $action === 'delete' && isset($_GET['id'])) {

    $categoryId = (int) $_GET['id'];

    // 1️⃣ Check if quizzes exist for this category
    $check = $pdo->prepare(
        "SELECT COUNT(*) FROM quiz WHERE categorie_id = :id"
    );
    $check->bindValue(':id', $categoryId, PDO::PARAM_INT);
    $check->execute();

    if ($check->fetchColumn() > 0) {
        $error = "Impossible de supprimer cette catégorie : des quiz y sont associés.";
    } else {
        $stmt = $pdo->prepare("DELETE FROM category WHERE id = :id");
        $stmt->bindValue(':id', $categoryId, PDO::PARAM_INT);
        $stmt->execute();

        header("Location: categories.php");
        exit;
    }
}
// Fetch category to edit
if (isset($action) && $action === 'edit' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM category WHERE id = :id");
    $stmt->bindValue(':id', $_GET['id'], PDO::PARAM_INT);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        die("Catégorie introuvable");
    }
}

?>
<?php 
//modify a category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_category'])) {

    $id = $_POST['id'];
    $nom = trim($_POST['nom']);
    $description = trim($_POST['description']);

    if (!empty($nom)) {
        $sql = "UPDATE category 
                SET nom = :nom, description = :description 
                WHERE id = :id";

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':nom', $nom);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        $stmt->execute();

        
    } else {
        $error = "Le nom est obligatoire";
    }
}
?>

<?php
// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_category'])) {
    
    // Get the data from form and clean it
    $nom = trim($_POST['nom']);
    $description = trim($_POST['description']);
    $created_by = $_SESSION['userid'];
    if (!empty($nom)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO category (nom, description,created_by) VALUES (:nom, :description , :created_by)");
            // Replace placeholders with actual values
            $stmt->bindParam(':nom', $nom);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':created_by', $created_by);
            
            $stmt->execute();
        } catch (PDOException $e) {
            // If error, save error message
            $error = "Erreur lors de la création de la catégorie: " . $e->getMessage();
        }
    } else {
        // If name is empty, show error
        $error = "Le nom de la catégorie est obligatoire.";
    }
}

// FETCH ALL CATEGORIES
try {
    // Get all categories, ordered by newest first
    $stmt = $pdo->prepare("SELECT * FROM category ORDER BY created_at DESC");
    $stmt->execute();
    
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    $categories = [];
    $error = "Erreur lors du chargement des catégories: " . $e->getMessage();
}
?>

<?php require_once __DIR__ . "/../includes/header.php"; ?>
<!-- Include the modal (form) -->
<?php include "add_categorie.php"; ?>


<?php if (isset($error)): ?>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            ✗ <?php echo htmlspecialchars($error); ?>
        </div>
    </div>
<?php endif; ?>

<!-- Categories Section -->
<section id="categories" class="section-content">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">Gestion des Catégories</h2>
                <p class="text-gray-600 mt-2">Organisez vos quiz par catégories</p>
            </div>
            <a href="categories.php?action=create" class="bg-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">
                <i class="fas fa-plus mr-2"></i>Nouvelle Catégorie
            </a>
        </div>

        <!--DISPLAY CATEGORIES (LOOP)-->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <?php if (empty($categories)): ?>
                <!-- If no categories, show this message -->
                <div class="col-span-3 text-center py-12">
                    <i class="fas fa-folder-open text-6xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500 text-lg">Aucune catégorie pour le moment.</p>
                    <p class="text-gray-400">Cliquez sur "Nouvelle Catégorie" pour commencer.</p>
                </div>
            <?php else: ?>
                <?php 
                // Array of colors for variety
                $colors = ['blue', 'purple', 'green', 'red', 'yellow', 'pink'];
                $colorIndex = 0;
                ?>
                <?php foreach ($categories as $category): ?>
                    <?php 
                    // Get a color for this category
                    $color = $colors[$colorIndex % count($colors)];
                    $colorIndex++;
                    ?>
                    
                    <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-<?php echo $color; ?>-500">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <!-- Display category name -->
                                <h3 class="text-xl font-bold text-gray-900">
                                    <?php echo htmlspecialchars($category['nom']); ?>
                                </h3>
                                <!-- Display category description (or default text if empty) -->
                                <p class="text-gray-600 text-sm mt-1">
                                    <?php echo htmlspecialchars($category['description'] ?: 'Pas de description'); ?>
                                </p>
                            </div>
                            <div class="flex gap-2">
                                <!-- Edit button (we'll implement this later) -->
                                <a href="categories.php?action=edit&id=<?php echo $category['id']; ?>" class="text-blue-600 hover:text-blue-700">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <!-- Delete button (we'll implement this later) -->
                                <a href="categories.php?action=delete&id=<?php echo $category['id']; ?>" class="text-red-600 hover:text-red-700" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-500"><i class="fas fa-clipboard-list mr-2"></i>
                            <?php 
                            $totalquizes = 0;
                            $query = $pdo->prepare("SELECT COUNT(*) FROM quiz WHERE categorie_id = :category_id");
                            $query->bindValue(':category_id', $category['id'], PDO::PARAM_INT);
                            $query->execute();
                            $totalquizes = $query->fetchColumn();
                            echo $totalquizes;
                            ?>
                            </span>
                            
                            <?php if (isset($category['created_at'])): ?>
                                <span class="text-gray-500">
                                    <i class="fas fa-calendar mr-2"></i>
                                    <?php echo date('d/m/Y', strtotime($category['created_at'])); ?>
                                </span>
                            <?php else: ?>
                                <span class="text-gray-500">
                                    <i class="fas fa-calendar mr-2"></i>
                                    Aujourd'hui
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>