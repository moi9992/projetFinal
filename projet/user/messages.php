<?php
require '../config/db.php';
session_start();

if (!isset($_SESSION['isLog']) || !$_SESSION['isLog']) {
    header('Location: /projet/auth/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    exit;
}

$userId = $_SESSION['user']['id'];

// Liste des conversations (dernier message de chaque interlocuteur)
$conversations = $pdo->prepare("
    SELECT
        m.*,
        u.username AS other_username,
        u.id AS other_id,
        SUM(m2.is_read = 0 AND m2.to_user_id = :uid) AS unread_count
    FROM messages m
    JOIN users u ON u.id = CASE
        WHEN m.from_user_id = :uid2 THEN m.to_user_id
        ELSE m.from_user_id
    END
    JOIN messages m2 ON (
        (m2.from_user_id = u.id AND m2.to_user_id = :uid3) OR
        (m2.from_user_id = :uid4 AND m2.to_user_id = u.id)
    )
    WHERE (m.from_user_id = :uid5 OR m.to_user_id = :uid6)
    AND m.id = (
        SELECT MAX(m3.id) FROM messages m3
        WHERE (m3.from_user_id = :uid7 AND m3.to_user_id = u.id)
           OR (m3.from_user_id = u.id AND m3.to_user_id = :uid8)
    )
    GROUP BY u.id
    ORDER BY m.created_at DESC
");
$conversations->execute([
    ':uid'  => $userId, ':uid2' => $userId, ':uid3' => $userId,
    ':uid4' => $userId, ':uid5' => $userId, ':uid6' => $userId,
    ':uid7' => $userId, ':uid8' => $userId,
]);
$conversations = $conversations->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messagerie — D2JSP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<?php include '../includes/header.php'; ?>

<div class="container my-5">
    <h2 class="fw-bold mb-4"><i class="bi bi-envelope me-2"></i>Messagerie</h2>

    <?php if (empty($conversations)): ?>
        <p class="text-muted">Aucune conversation pour le moment.</p>
    <?php else: ?>
        <div class="list-group">
            <?php foreach ($conversations as $conv): ?>
                <a href="/projet/user/conversation.php?user_id=<?= $conv['other_id'] ?>"
                   class="list-group-item list-group-item-action py-3 <?= $conv['unread_count'] > 0 ? 'fw-bold' : '' ?>">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <i class="bi bi-person-circle me-2"></i>
                            <?= htmlspecialchars($conv['other_username']) ?>
                            <?php if ($conv['unread_count'] > 0): ?>
                                <span class="badge bg-danger ms-1"><?= $conv['unread_count'] ?></span>
                            <?php endif; ?>
                            <br>
                            <small class="text-muted fw-normal">
                                <?= htmlspecialchars(mb_strimwidth($conv['content'], 0, 60, '...')) ?>
                            </small>
                        </div>
                        <small class="text-muted"><?= date('d/m/Y à H:i', strtotime($conv['created_at'])) ?></small>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>
