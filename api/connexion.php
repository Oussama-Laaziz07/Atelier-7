<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fruit Store - Connexion</title>
    <style>
        body {
            font-family: 'Poppins', 'Segoe UI', sans-serif;
            /* Added a high-quality fruit background */
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), 
                        url('images/login_photo.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.9);
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 400px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.3);
        }
        h2 { text-align: center; color: #1e293b; margin-bottom: 30px; font-size: 28px; }
        .error-banner {
            background-color: #fee2e2;
            color: #dc2626;
            padding: 12px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 20px;
            font-size: 14px;
            border: 1px solid #fecaca;
        }
        label { display: block; margin-bottom: 8px; color: #475569; font-weight: 600; }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 14px;
            margin-bottom: 25px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }
        input[type="text"]:focus, input[type="password"]:focus {
            outline: none;
            border-color: #10b981;
        }
        .actions { display: flex; gap: 15px; }
        input[type="submit"] {
            flex: 2;
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        input[type="submit"]:hover { 
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(16, 185, 129, 0.4);
        }
        input[type="reset"] {
            flex: 1;
            background-color: #f1f5f9;
            color: #64748b;
            border: none;
            padding: 14px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>🍎 Fruit Login</h2>
        <?php
        include 'panier.php';
        if(!empty($_POST["action1"])){
            $login=$_POST["login"];
            $password=$_POST["pass"];
            if($login=="DEV101"&& $password=="123"){
                session_start();
                $_SESSION["spanier"]=new Panier();
                $_SESSION["sid"]=0;
                header("Location:store.php");
                exit;
            } else {
                echo "<div class='error-banner'>Accès refusé ! Vérifiez vos identifiants.</div>";
            }
        }
        ?>
        <form action="connexion.php" method="POST">
            <label>Identifiant</label>
            <input type="text" name="login" placeholder="Ex: DEV101" required>
            
            <label>Mot de passe</label>
            <input type="password" name="pass" placeholder="••••••••" required>
            
            <div class="actions">
                <input type="submit" name="action1" value="Se connecter">
                <input type="reset" value="Annuler">
            </div>
        </form> 
    </div>
</body>
</html>