<?php
require 'config/db.php';

// Stats globales
$nbUsers  = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$nbTrades = $pdo->query("SELECT COUNT(*) FROM trades")->fetchColumn();
$nbPosts  = $pdo->query("SELECT COUNT(*) FROM forum_posts")->fetchColumn();

// Dernières annonces de trading
$recentTrades = $pdo->query("
    SELECT t.*, u.username
    FROM trades t
    JOIN users u ON t.user_id = u.id
    WHERE t.status = 'open'
    ORDER BY t.created_at DESC
    LIMIT 5
")->fetchAll();

// Derniers topics du forum
$recentTopics = $pdo->query("
    SELECT ft.*, u.username, fc.name AS category_name
    FROM forum_topics ft
    JOIN users u ON ft.user_id = u.id
    JOIN forum_categories fc ON ft.category_id = fc.id
    ORDER BY ft.updated_at DESC
    LIMIT 5
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>D2JSP — Accueil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/projet/assets/css/style.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<!-- Hero -->
<div class="bg-dark text-white py-5">
    <div class="container text-center">
        <h1 class="display-4 fw-bold">Bienvenue sur D2JSP</h1>
        <p class="lead text-muted">La plateforme de trading d'items pour les joueurs</p>
        <?php if (!isset($_SESSION['isLog']) || !$_SESSION['isLog']): ?>
            <div class="mt-4">
                <a href="/projet/auth/register.php" class="btn btn-primary btn-lg me-3">Rejoindre</a>
                <a href="/projet/auth/login.php" class="btn btn-outline-light btn-lg">Se connecter</a>
            </div>
        <?php else: ?>
            <div class="mt-4">
                <a href="/projet/trade/index.php" class="btn btn-primary btn-lg me-3">Voir les annonces</a>
                <a href="/projet/forum/index.php" class="btn btn-outline-light btn-lg">Aller au forum</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Stats -->
<div class="bg-secondary text-white py-3">
    <div class="container">
        <div class="row text-center">
            <div class="col-4">
                <h4 class="fw-bold mb-0"><?= number_format($nbUsers) ?></h4>
                <small>Membres</small>
            </div>
            <div class="col-4">
                <h4 class="fw-bold mb-0"><?= number_format($nbTrades) ?></h4>
                <small>Annonces</small>
            </div>
            <div class="col-4">
                <h4 class="fw-bold mb-0"><?= number_format($nbPosts) ?></h4>
                <small>Messages</small>
            </div>
        </div>
    </div>
</div>

<!-- Contenu principal -->
<div class="container my-5">
    <div class="row g-4">

        <!-- Dernières annonces -->
        <div class="col-lg-6">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-tags me-2"></i>Dernières annonces</h5>
                <a href="/projet/trade/index.php" class="btn btn-sm btn-outline-primary">Voir tout</a>
            </div>
            <?php if (empty($recentTrades)): ?>
                <p class="text-muted">Aucune annonce pour le moment.</p>
            <?php else: ?>
                <div class="list-group">
                    <?php foreach ($recentTrades as $trade): ?>
                        <a href="/projet/trade/trade.php?id=<?= $trade['id'] ?>" class="list-group-item list-group-item-action">
                            <div class="d-flex justify-content-between">
                                <span>
                                    <span class="badge <?= $trade['type'] === 'sell' ? 'bg-success' : 'bg-primary' ?> me-2">
                                        <?= $trade['type'] === 'sell' ? 'Vente' : 'Achat' ?>
                                    </span>
                                    <?= htmlspecialchars($trade['title']) ?>
                                </span>
                                <span class="text-warning fw-bold"><?= $trade['price_fg'] ?> FG</span>
                            </div>
                            <small class="text-muted">
                                <?= htmlspecialchars($trade['game']) ?> — par <?= htmlspecialchars($trade['username']) ?>
                            </small>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Derniers topics -->
        <div class="col-lg-6">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-chat-dots me-2"></i>Derniers topics</h5>
                <a href="/projet/forum/index.php" class="btn btn-sm btn-outline-primary">Voir tout</a>
            </div>
            <?php if (empty($recentTopics)): ?>
                <p class="text-muted">Aucun topic pour le moment.</p>
            <?php else: ?>
                <div class="list-group">
                    <?php foreach ($recentTopics as $topic): ?>
                        <a href="/projet/forum/topic.php?id=<?= $topic['id'] ?>" class="list-group-item list-group-item-action">
                            <div class="d-flex justify-content-between">
                                <span><?= htmlspecialchars($topic['title']) ?></span>
                                <small class="text-muted"><?= $topic['views'] ?> vues</small>
                            </div>
                            <small class="text-muted">
                                <?= htmlspecialchars($topic['category_name']) ?> — par <?= htmlspecialchars($topic['username']) ?>
                            </small>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
