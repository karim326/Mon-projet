<?php
<?php
$success = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $success = true;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Site Pro</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background: linear-gradient(135deg, #f8fff8 0%, #e6f9e6 100%);
        }
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #4CAF50;
            padding: 14px 30px;
            border-radius: 10px;
            box-shadow: 0 4px 16px rgba(76,175,80,0.10);
            margin-bottom: 40px;
            animation: fadeSlideIn 1s cubic-bezier(.77,0,.18,1) forwards;
        }
        .navbar .menu {
            display: flex;
            gap: 24px;
        }
        .navbar a {
            color: #fff;
            text-decoration: none;
            font-weight: bold;
            font-size: 1.1rem;
            transition: color 0.2s;
        }
        .navbar a:hover {
            color: #43e97b;
        }
        .navbar .socials {
            display: flex;
            gap: 16px;
        }
        .navbar .socials a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #fff;
            transition: background 0.2s, transform 0.2s;
            box-shadow: 0 2px 8px rgba(76,175,80,0.10);
        }
        .navbar .socials a:hover {
            background: #43e97b;
            transform: scale(1.12);
        }
        .navbar .socials img {
            width: 20px;
            height: 20px;
        }
        .container {
            max-width: 500px;
            margin: auto;
        }
        form {
            margin: auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            animation: fadeSlideIn 1s cubic-bezier(.77,0,.18,1) forwards;
            opacity: 0;
            transform: translateY(40px);
            box-shadow: 0 8px 32px rgba(76,175,80,0.10);
            background: linear-gradient(135deg, #f8fff8 0%, #e6f9e6 100%);
        }
        @keyframes fadeSlideIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        label {
            display: block;
            margin-bottom: 8px;
        }
        input[type="text"], input[type="email"] {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 2px 8px rgba(76,175,80,0.10);
        }
        input[type="submit"]:hover {
            background-color: #43e97b;
            transform: scale(1.07) translateY(-2px);
            box-shadow: 0 8px 24px rgba(76,175,80,0.18);
        }
        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            text-align: center;
            animation: fadeSlideIn 1s;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="menu">
            <a href="#">Accueil</a>
            <a href="#">Contact</a>
            <a href="#">À propos</a>
        </div>
        <div class="socials">
            <a href="https://www.instagram.com/krm_ans_/" target="_blank" title="Instagram">
                <img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/instagram.svg" alt="Instagram">
            </a>
            <a href="https://www.facebook.com/amiri.jsk" target="_blank" title="Facebook">
                <img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/facebook.svg" alt="Facebook">
            </a>
            <a href="https://github.com/karim326" target="_blank" title="GitHub">
                <img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/github.svg" alt="GitHub">
            </a>
        </div>
    </nav>
    <div class="container">
        <?php if ($success): ?>
            <div class="success">
                Merci <?php echo $name; ?>, votre message a bien été envoyé !
            </div>
        <?php endif; ?>
        <form action="" method="post">
            <label for="name">Nom :</label>
            <input type="text" id="name" name="name" required>
            <label for="email">Email :</label>
            <input type="email" id="email" name="email" required>
            <input type="submit" value="Envoyer">
        </form>
    </div>

</body>
</html>
