<?php
$conn = new mysqli("localhost", "root", "", "gpu_cms");
if ($conn->connect_error) die("Erreur : " . $conn->connect_error);

$result = $conn->query("SELECT * FROM gpu");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GPU CMS - Catalogue</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            color: #333;
        }

        /* En-tête */
        .header {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            padding: 2rem;
            text-align: center;
            margin-bottom: 2rem;
        }

        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }

        .header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Conteneur principal */
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        /* Barre d'actions */
        .actions-bar {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 2rem;
        }

        .btn-add {
            background: #2c3e50;
            color: white;
            padding: 0.8rem 1.5rem;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-add:hover {
            background: #1a2632;
            transform: translateY(-2px);
        }

        /* Grille des produits */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
        }

        /* Carte produit */
        .product-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        /* Image */
        .product-image {
            width: 100%;
            height: 200px;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .product-image img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            transition: transform 0.3s ease;
        }

        .product-card:hover .product-image img {
            transform: scale(1.05);
        }

        /* Infos produit */
        .product-info {
            padding: 1.2rem;
        }

        .product-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #1a1a2e;
        }

        .product-specs {
            font-size: 0.85rem;
            color: #666;
            margin-bottom: 0.8rem;
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .product-specs span {
            background: #f0f0f0;
            padding: 0.2rem 0.6rem;
            border-radius: 20px;
        }

        .product-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 0.8rem;
        }

        .product-price small {
            font-size: 0.8rem;
            font-weight: normal;
            color: #666;
        }

        .product-stock {
            font-size: 0.8rem;
            margin-bottom: 1rem;
        }

        .stock-in {
            color: #27ae60;
        }

        .stock-out {
            color: #e74c3c;
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 2rem;
            margin-top: 3rem;
            background: #1a1a2e;
            color: #aaa;
            font-size: 0.8rem;
        }

        @media (max-width: 768px) {
            .container {
                padding: 0 1rem;
            }
            .header h1 {
                font-size: 1.8rem;
            }
            .products-grid {
                gap: 1rem;
            }
        }
    </style>
</head>
<body>

<div class="header">
    <h1>🎮 Catalogue GPU</h1>
    <p>Les meilleures cartes graphiques pour le gaming et la création</p>
</div>

<div class="container">
    <div class="actions-bar">
        <a href="ajouter.php" class="btn-add">➕ Ajouter un GPU</a>
    </div>

    <div class="products-grid">
        <?php while($gpu = $result->fetch_assoc()) : ?>
        <div class="product-card">
            <div class="product-image">
                <?php if (!empty($gpu['image']) && file_exists('uploads/' . $gpu['image'])): ?>
                    <img src="uploads/<?= htmlspecialchars($gpu['image']) ?>" alt="<?= htmlspecialchars($gpu['nom']) ?>">
                <?php else: ?>
                    <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='100' viewBox='0 0 24 24' fill='none' stroke='%23999' stroke-width='1' stroke-linecap='round' stroke-linejoin='round'%3E%3Crect x='2' y='4' width='20' height='16' rx='2'%3E%3C/rect%3E%3Cpath d='M8 12h8'%3E%3C/path%3E%3C/svg%3E" alt="GPU">
                <?php endif; ?>
            </div>
            <div class="product-info">
                <div class="product-title"><?= htmlspecialchars($gpu['nom']) ?></div>
                <div class="product-specs">
                    <span><?= htmlspecialchars($gpu['chipset']) ?></span>
                    <span><?= htmlspecialchars($gpu['constructeur']) ?></span>
                    <span><?= $gpu['vram'] ?> Go VRAM</span>
                </div>
                <div class="product-price"><?= number_format($gpu['prix'], 2, ',', ' ') ?> € <small>TTC</small></div>
                <div class="product-stock">
                    <?php if($gpu['stock'] > 0): ?>
                        <span class="stock-in">✔️ En stock (<?= $gpu['stock'] ?> dispo)</span>
                    <?php else: ?>
                        <span class="stock-out">❌ Rupture de stock</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<div class="footer">
    <p>GPU CMS - Tous droits réservés | Site inspiré des meilleures boutiques e-commerce</p>
</div>

</body>
</html>
