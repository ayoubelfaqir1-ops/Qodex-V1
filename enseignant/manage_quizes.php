<?php require_once __DIR__ . "/../config/database.php"; ?>
<?php require_once __DIR__ . "/../includes/header.php";
?>
<?php
if(isset($_GET['action']) && $_GET['action'] == 'delete') {
    $quizid = $_GET['id'];
    $del = $pdo->prepare("DELETE FROM quiz WHERE id = :id");
    $del->bindValue(':id',$quizid);
    $del->execute();
}elseif(isset($_GET['action']) && $_GET['action'] == 'edit') {
    $quizid = $_GET['id'];
    $edit = $pdo->prepare("SELECT qz.titre,qz.description,qs.question,qs.option1,qs.option2,qs.option3,qs.option4,qs.correct_option FROM quiz AS qz JOIN question AS qs ON qz.id = qs.quiz_id WHERE id = :id");
    $edit->bindValue(':id',$quizid);
    $edit->execute();
}
try {
    $stmt = $pdo->prepare("
        SELECT
            q.id AS quiz_id,
            q.titre AS quiz_nom,
            q.description AS quiz_description,
            c.nom AS category_nom,
            COUNT(que.id) AS total_questions
        FROM quiz q
        JOIN category c ON q.categorie_id = c.id
        LEFT JOIN question que ON que.quiz_id = q.id
        GROUP BY q.id, q.titre, q.description, c.nom
    ");
    $stmt->execute();
    $quizes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $quizes = [];
    error_log($e->getMessage());
}
?>
<?php
try {
    $stmt = $pdo->prepare("SELECT id, nom FROM category");
    $stmt->execute();
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $categories = [];
    echo $e->getMessage();
}
?>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // form submition
    $sql = "INSERT INTO quiz (titre, description, categorie_id, created_at,is_active,enseignant_id) VALUES (:titre, :description, :categorie_id, NOW(), 1, :enseignant_id)";
    $stmt = $pdo->prepare($sql);

    $stmt->bindValue(':titre', $_POST['titre']);
    $stmt->bindValue(':description', $_POST['description']);
    $stmt->bindValue(':categorie_id', $_POST['categorie_id'], PDO::PARAM_INT);
    $stmt->bindParam(':enseignant_id', $_SESSION['userid']);

    $stmt->execute();
    $quizId = $pdo->lastInsertId();

    $qStmt = $pdo->prepare("
    INSERT INTO question (quiz_id, question, option1, option2, option3, option4, correct_option, created_at)
    VALUES (:quiz_id, :question, :o1, :o2, :o3, :o4, :correct, NOW())
    ");

    foreach ($_POST['questions'] as $q) {

        $qStmt->execute([
            ':quiz_id' => $quizId,
            ':question' => $q['question'],
            ':o1' => $q['option1'],
            ':o2' => $q['option2'],
            ':o3' => $q['option3'],
            ':o4' => $q['option4'],
            ':correct' => (int)$q['correct']
        ]);
    }
}
?>
<?php
include 'add_quiz.php';
?>
<!-- Quiz Section -->
<section id="quiz" class="section-content">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">Mes Quiz</h2>
                <p class="text-gray-600 mt-2">Créez et gérez vos quiz</p>
            </div>
            <button onclick="openModal('createQuizModal')" class="bg-indigo-600 text-white px-6 py-3 rounded-lg">
                Créer un Quiz
            </button>
        </div>

        <!-- Quiz List -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if (empty($quizes)): ?>
                <?php echo "no quizes exist" ?>
            <?php endif; ?>
            <?php foreach ($quizes as $quiz): ?>
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full"><?= $quiz['category_nom'] ?></span>
                            <div class="flex gap-2">
                                <button class="text-blue-600 hover:text-blue-700">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <a href="manage_quizes.php?action=delete&id=<?= $quiz['quiz_id'] ?>" class="text-red-600 hover:text-red-700">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2"><?= $quiz['quiz_nom'] ?></h3>
                        <p class="text-gray-600 mb-4 text-sm"><?= $quiz['quiz_description'] ?></p>
                        <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                            <span><i class="fas fa-question-circle mr-1"></i><?= $quiz['total_questions'] ?> questions</span>
                            <span><i class="fas fa-user-friends mr-1"></i>45 participants</span>
                        </div>
                        <button class="w-full bg-indigo-600 text-white py-2 rounded-lg font-semibold hover:bg-indigo-700 transition">
                            <i class="fas fa-eye mr-2"></i>Voir les résultats
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>