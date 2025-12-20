<?php require_once __DIR__ . "/../includes/header.php"; ?>
<?php
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
// Only show modal if action=create
$showModal = (isset($action) && $action === 'create' || $action === 'edit' );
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
                <?php if ($action === 'edit'): ?>
                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                <?php endif; ?>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Nom de la catégorie *
                    </label>
                    <input type="text" name="nom" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent" placeholder="Ex: HTML/CSS" value="<?php if($_GET['action'] == "edit") {echo $row['nom'];}?>">
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Description
                    </label>
                    <textarea name="description" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent" placeholder="Décrivez cette catégorie..." ><?php if($_GET['action'] == "edit") {echo $row['description'];}?></textarea>
                </div>

                <div class="flex gap-3">
                    <a href="categories.php" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition text-center">
                        Annuler
                    </a>
                    <button type="submit" name="<?= ($action === 'edit') ? 'update_category' : 'create_category' ?>" class="flex-1 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                        <i class="fas fa-check mr-2"></i>Créer
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>