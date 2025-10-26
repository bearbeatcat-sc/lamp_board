<?php
require __DIR__ .'/db.php';
require __DIR__ .'/functions.php';

$token = issue_csrf_token();

$perPage = 10;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $perPage;

$total = (int)$pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
$pages = max(1, (int)ceil($total / $perPage));

$stmt = $pdo->prepare("SELECT id, name, body, created_at FROM posts ORDER BY id DESC LIMIT :limit OFFSET :offset");
$stmt->bindValue(":limit", $perPage, PDO::PARAM_INT);
$stmt->bindValue(":offset", $offset, PDO::PARAM_INT);
$stmt->execute();
$posts = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <title>簡易掲示板</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body{
            font-family: system-ui, -apple-system, Segoe UI, roboto, sans-serif; max-width:720px;
        }
        header{
            margin-bottom: 1rem;
        }
        form{
            border: 1px solid #ddd; padding: 1rem; border-radius: .5rem;
        }
        label{
            display:block; margin: .5rem 0.25rem;
        }
        input[type="text"], textarea{
            width: 100%; padding: .5rem; 
        }
        button{ padding: .5rem 1rem; cursor: pointer;}
        .post { border-bottom: 1px solid #eee; padding: .75rem 0;}
        .meta { color: #666; font-size: .9rem;}
        nav.pager a, nav.pager strong { margin-right: .5rem;}
    </style>
</head>
<body>
    <header>
        <h1>簡易掲示板</h1>
    </header>

    <section aria-label="投稿フォーム">
        <form action="post.php" method="post" novalidate>
            <input type="hidden" name="csrf_token" value="<?= h($token) ?>">
            <label for="name">名前</label>
                <input type="text" name="name" maxlength="50" required>
            <label for="body">本文</label>
                <textarea name="body" rows="5" maxlength="2000" required></textarea>
            <div style="margin-top:.75rem">
                <button type="submit">投稿する</button>
    </div>
        </form>
    </section>

<hr>
<section aria-label="投稿一覧">
    <?php if(!$posts): ?>
        <p>まだ投稿はありません。</p>
    <?php else: ?>
        <?php foreach($posts as $p): ?>
            <article class="post">
                <div class="meta">
                    <strong><?= h($p['name'])?></strong>
                    <span> / <?= h($p['created_at']) ?></span>
                </div>
                <p><?= nl2br(h($p['body'])) ?></p>
                <form action="delete.php" method="post" style="margin-top:.25rem">
                    <input type="hidden" name="csrf_token" value="<?= h($token) ?>">
                    <input type="hidden" name="id" value="<?= h($p['id']) ?>">
                    <button type="submit" onclick="return confirm('本当に削除しますか？')">削除</button>
        </form>
        </article>
        <?php endforeach; ?>
        <?php endif; ?>
</section>

<?php if ($pages > 1): ?>
    <nav class="pager" aria-label="ページナビゲーション" style="margin-top:1rem">
        <?php for ($i = 1; $i <= $pages; $i++): ?>
            <?php if ($i === $page): ?>
                <strong>[<?= $i ?>]</strong>
            <?php else: ?>
                <a href="?page=<?= $i ?>"><?= $i ?></a>
            <?php endif; ?>
        <?php endfor; ?>
    </nav>
<?php endif; ?>
</body>
</html>
