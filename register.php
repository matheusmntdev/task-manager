<?php
session_start();

require_once 'utils/index.php';

if (isset($_SESSION['session']) && $_SESSION['session'] === true) {
    header('Location: /');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim(filter_input(INPUT_POST, 'name'));
    $email = trim(filter_input(INPUT_POST, 'email'));
    $password = $_POST['password'];

    if (empty($name) || strlen($name) < 3) {
        $errors['name'] = "O nome deve ter pelo menos 3 caracteres.";
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Por favor, insira um e-mail válido.";
    }

    if (empty($password) || strlen($password) < 8) {
        $errors['password'] = "A senha deve ter pelo menos 8 caracteres.";
    }

    require_once 'db/conexao.php';

    $verifyUserWithSameEmail = "SELECT * FROM users WHERE email = :email";

    $stmt = $conexao->prepare($verifyUserWithSameEmail);
    $stmt->bindParam(':email', $email);

    $stmt->execute();

    if ($stmt->rowCount() === 1) {
        $errors['duplicate_email'] = "E-mail já cadastrado.";
    }

    if (empty($errors)) {
        $insertNewUser = "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";
        $stmt = $conexao->prepare($insertNewUser);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $stmt->bindParam(':password', $passwordHash);

        $stmt->execute();

        $_SESSION['success'] = "Cadastro realizado com sucesso!";
    } else {
        $_SESSION['validation_errors'] = $errors;
    }
}
?>

<head>
    <link rel="stylesheet" href="register.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<form action="register.php" method="POST" class="form">
    <div class="form-title">
        <h1 class="title">Cadastro</h1>
        <span class="info">Criar um novo cadastro de usuário</span>

        <?php if (isset($_SESSION['success'])): ?>
            <p class="success">
                <?php
                echo $_SESSION['success'];
                unset($_SESSION['success']);
                ?>
            </p>
        <?php endif; ?>
    </div>

    <div class="input-container">
        <label for="name">Nome</label>
        <input type="name" id="name" name="name">

        <?php if (hasValidationError('name')) { ?>
            <p class="error"><?= $_SESSION['validation_errors']['name']; ?></p>
        <?php } ?>
        <?php unset($_SESSION['validation_errors']['name']); ?>
    </div>

    <div class="input-container">
        <label for="email">E-mail</label>
        <input type="email" id="email" name="email">

        <?php if (hasValidationError('email')) { ?>
            <p class="error"><?= $_SESSION['validation_errors']['email']; ?></p>
        <?php } ?>
        <?php unset($_SESSION['validation_errors']['email']); ?>

        <?php if (hasValidationError('duplicate_email')) { ?>
            <p class="error"><?= $_SESSION['validation_errors']['duplicate_email']; ?></p>
        <?php } ?>
        <?php unset($_SESSION['validation_errors']['duplicate_email']); ?>
    </div>

    <div class="input-container">
        <label for="password">Senha</label>
        <div class="input-wrapper">
            <input type="password" id="password" name="password" minlength="8"> 
            <i id="eye-icon" class="fa-solid fa-eye fa-sm"></i>
        </div>
        

        <?php if (hasValidationError('password')) { ?>
            <p class="error"><?= $_SESSION['validation_errors']['password']; ?></p>
        <?php } ?>
        <?php unset($_SESSION['validation_errors']['password']); ?>
    </div>

    <button type="submit" class="btn-submit">Cadastrar</button>

    <div class="login-link-container">
        <span>Já tem uma conta?</span>
        <a href="login.php">Fazer login</a>
    </div>
</form>

<script src="register.js"></script>