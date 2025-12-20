<?php require_once __DIR__ . '/../config/database.php'; ?>
<?php
session_start();
$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['connect'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    if (empty($email)) {
        $error .= "<p>'error': enter un email valid</p>";
    }
    if (empty($password)) {
        $error .= "<p>'error': password invalid </p>";
    }

    if (empty($error)) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM user WHERE email = :email");
            $stmt->bindValue(':email', $email);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($row) {
                if (password_verify($password, $row['password_hash'])) {
                    $_SESSION['userid'] = $row['id'];
                    $_SESSION['user'] = $row;
                    $_SESSION['nom'] = $row['nom'];
                    $_SESSION['email'] = $row['email'];

                    echo "<script>window.location.href='/qodex/enseignant/dashboard.php';</script>";
                    exit();
                } else {
                    $error .= "<p>'error' : password non valid. </p>";
                }
            } else {
                $error .= "<p>'error'No user exist with this email adress.</p>";
            }
        } catch (PDOException $e) {
            $error .= "<p>'query failed.</p>";
        }
    }
}
?>

<!-- <?php if (!empty($error)) : ?>
    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
        <?= $error ?>
    </div>
<?php endif; ?> -->

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuizMaster - Espace Enseignant</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-50 ">
    <section class="flex items-center justify-center min-h-screen bg-gray-100">
        <div class="w-full max-w-md">
            <div class="bg-white shadow-xl rounded-lg px-8 pt-6 pb-8 mb-4">

                <div class="flex flex-col items-center mb-6">
                    <i class="fas fa-user-graduate text-5xl text-indigo-600"></i>
                    <h1 class="text-3xl font-bold text-gray-900 mt-4">Connexion</h1>
                </div>

                <form id="loginForm" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="email">
                            Adresse E-mail
                        </label>
                        <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="email" type="email" name="email" placeholder="votre.email@example.com" required>
                    </div>
                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="password">
                            Mot de passe
                        </label>
                        <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 mb-3 leading-tight focus:outline-none focus:shadow-outline" id="password" type="password" name="password" placeholder="********" required>
                    </div>
                    <div class="flex items-center justify-between">
                        <button class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition duration-150" type="submit" name="connect">
                            Se connecter
                        </button>
                        <a class="inline-block align-baseline font-bold text-sm text-indigo-500 hover:text-indigo-800" href="register.php">
                            Créer un compte
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </section>
    <?php require_once __DIR__ . '/../includes/footer.php'; ?>