<?php
include_once 'fruit.php';
include_once 'panier.php';
session_start();
if (!isset($_SESSION["spanier"])) {
    $_SESSION["spanier"] = new Panier();
    $_SESSION["sid"] = 1;
}
$f = $_SESSION["spanier"];

if (isset($_POST["add"])) {
    $pommes = (int)$_POST["pomme"];
    $poires = (int)$_POST["poires"];
    $bananes = (int)$_POST["banana"];

    for ($pm = 0; $pm < $pommes; $pm++) {
        $f->ajouter(new Fruit($_SESSION["sid"]++, "pomme", 12, "images/pomme.jpg"));
    }
    for ($pr = 0; $pr < $poires; $pr++) {
        $f->ajouter(new Fruit($_SESSION["sid"]++, "poire", 9, "images/poire.jpg"));
    }
    for ($bn = 0; $bn < $bananes; $bn++) {
        $f->ajouter(new Fruit($_SESSION["sid"]++, "banane", 11, "images/banane.jpg"));
    }
    header("Location: store.php");
    exit;
}
if (isset($_GET["actionsup"])) {
    $id = (int)$_GET["actionsup"];
    $f->supprimer($id);
    header("Location: store.php?actionlist=all");
    exit;
}
if (isset($_GET["actiondec"])) {
    session_destroy();
    header("Location: connexion.php");
    exit;
}
$content = count($f->getTable_fruit());
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Market Dash - Fruits</title>
    <style>
        /* Moving Background */
        @keyframes float {
            0% { transform: translateY(0px) rotate(0deg); opacity: 0.2; }
            50% { transform: translateY(-20px) rotate(10deg); opacity: 0.5; }
            100% { transform: translateY(0px) rotate(0deg); opacity: 0.2; }
        }
        
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0fdf4;
            color: #1e293b;
            margin: 0;
            padding: 40px 20px;
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }

        /* Floating Fruits Background Decorations */
        .bg-fruit {
            position: fixed;
            font-size: 50px;
            z-index: -1;
            animation: float 6s ease-in-out infinite;
        }

        .container { 
            max-width: 800px; 
            margin: 0 auto; 
            background: rgba(255, 255, 255, 0.9);
            padding: 40px;
            border-radius: 30px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.05);
            backdrop-filter: blur(5px);
            border: 1px solid #d1fae5;
        }

        fieldset {
            border: none;
            background: #ffffff;
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 30px;
            box-shadow: inset 0 2px 10px rgba(0,0,0,0.02);
        }

        legend { 
            font-size: 28px; 
            font-weight: 800; 
            color: #059669; 
            margin-bottom: 20px;
            display: block;
            width: 100%;
            text-align: center;
        }

        .counter-badge {
            background: #10b981;
            color: white;
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 18px;
        }

        .input-group { 
            margin-bottom: 20px; 
            display: flex; 
            justify-content: space-between;
            align-items: center;
            background: #f8fafc;
            padding: 15px 25px;
            border-radius: 15px;
            border: 1px solid #f1f5f9;
        }

        .input-group label { font-weight: 600; color: #475569; }

        input[type="number"] { 
            padding: 10px; 
            border: 2px solid #cbd5e1; 
            border-radius: 10px; 
            width: 70px; 
            text-align: center;
            font-weight: bold;
        }

        input[name="add"] {
            background: #1e293b;
            color: #fbbf24;
            border: none;
            padding: 18px;
            border-radius: 15px;
            cursor: pointer;
            font-weight: 800;
            font-size: 16px;
            width: 100%;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s;
        }

        input[name="add"]:hover { background: #0f172a; transform: scale(1.02); }

        .nav-buttons { display: flex; gap: 15px; margin-bottom: 30px; }
        .nav-buttons a {
            flex: 1;
            text-align: center;
            text-decoration: none;
            padding: 15px;
            border-radius: 15px;
            font-weight: bold;
            color: white;
            transition: opacity 0.3s;
        }
        .btn-panier { background: #6366f1; box-shadow: 0 4px 14px rgba(99, 102, 241, 0.4); }
        .btn-deco { background: #f43f5e; }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            margin-top: 20px;
        }
        th { background: #f8fafc; color: #64748b; padding: 20px; text-align: left; }
        td { padding: 15px 20px; border-bottom: 1px solid #f1f5f9; }

        .total-pay {
            background: linear-gradient(to right, #065f46, #047857);
            color: white;
            padding: 25px;
            border-radius: 20px;
            text-align: center;
            margin-top: 30px;
        }

        .delete-link { 
            color: #f43f5e; 
            text-decoration: none;
            font-size: 13px;
            padding: 6px 12px;
            border: 1px solid #fecdd3;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <!-- Floating Background Elements -->
    <div class="bg-fruit" style="top: 10%; left: 10%;">🍎</div>
    <div class="bg-fruit" style="top: 20%; right: 15%; animation-delay: 2s;">🍐</div>
    <div class="bg-fruit" style="bottom: 15%; left: 12%; animation-delay: 4s;">🍌</div>
    <div class="bg-fruit" style="top: 50%; right: 5%;">🍓</div>

    <div class="container">
        <form action="store.php" method="post">
            <fieldset>
                <legend>🍎 Fresh Fruit Market</legend>
                <h2 style="text-align:center; font-weight: 400;">
                    Votre panier: <span class="counter-badge"><?=$content?> items</span>
                </h2>
                
                <div class="input-group">
                    <label>🍎 Pommes (12 DH)</label>
                    <input type="number" name="pomme" min="0" value="0">
                </div>
                <div class="input-group">
                    <label>🍐 Poires (9 DH)</label>
                    <input type="number" name="poires" min="0" value="0">
                </div>
                <div class="input-group">
                    <label>🍌 Bananes (11 DH)</label>
                    <input type="number" name="banana" min="0" value="0">
                </div>
                
                <input type="submit" name="add" value="✨ Ajouter ces articles">
            </fieldset>
        </form>

        <div class="nav-buttons">
            <a href="store.php?actionlist=all" class="btn-panier">🛒 Voir les détails</a>
            <a href="store.php?actiondec=1" class="btn-deco">🚪 Déconnexion</a>
        </div>

        <?php if (isset($_GET["actionlist"])): ?>
            <table>
                <thead>
                    <tr><th>Fruit</th><th>Prix</th><th>Aperçu</th><th></th></tr>
                </thead>
                <tbody>
                <?php foreach ($f->getTable_fruit() as $fruit): ?>
                    <tr>
                        <td style="font-weight:600;"><?= ucfirst(htmlspecialchars($fruit->getNom())) ?></td>
                        <td style="color:#059669; font-weight:bold;"><?= $fruit->getprix() ?> DH</td>
                        <td><img src="<?= $fruit->getPhoto() ?>" width="45" height="45" style="border-radius:10px; object-fit: cover;"></td>
                        <td><a href="store.php?actionsup=<?= $fruit->getId() ?>" class="delete-link">Enlever</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <div class='total-pay'>
                <p style="margin:0; opacity:0.8;">Montant total</p>
                <h1 style="margin:0; font-size: 36px;"><?= $f->prix_total() ?> DH</h1>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>