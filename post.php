<?php
$config = require __DIR__ . '/config.php';
$id = (int)($_GET['id'] ?? 0);
$post = null;
$error = '';
try {
    $pdo = new PDO(
        sprintf('pgsql:host=%s;port=%d;dbname=%s', $config['host'], $config['port'], $config['database']),
        $config['user'], $config['password'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
    $stmt = $pdo->prepare('SELECT id, title, content, author, tag, created_at FROM posts WHERE id = ?');
    $stmt->execute([$id]);
    $post = $stmt->fetch();
    if (!$post) $error = '文章不存在或已被删除。';
} catch (Throwable $e) {
    $error = 'PostgreSQL 读取失败：' . $e->getMessage();
}
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="zh-CN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?php echo $post ? e($post['title']) . ' · ' : ''; ?>PostgreSQL 演示站</title>
<style>
*{box-sizing:border-box}body{margin:0;min-height:100vh;background:radial-gradient(circle at 15% 10%,#0e2a4a 0,#08111f 45%,#050a13 100%);color:#e5edf8;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI","Microsoft YaHei",sans-serif}
.wrap{max-width:820px;margin:0 auto;padding:46px 22px 80px}.back{display:inline-flex;color:#7dd3fc;text-decoration:none;font-size:13px;margin-bottom:22px}.card{background:rgba(9,20,35,.9);border:1px solid #22344d;border-radius:18px;padding:34px 38px;box-shadow:0 28px 80px rgba(0,0,0,.4)}
.badge{display:inline-block;padding:5px 10px;border-radius:999px;background:rgba(56,189,248,.12);color:#7dd3fc;border:1px solid rgba(56,189,248,.3);font-size:12px}h1{font-size:30px;line-height:1.4;margin:16px 0 10px;color:#f8fafc}.meta{color:#6f86a1;font-size:12px;margin-bottom:24px}.content{color:#c7d5e6;line-height:2;font-size:15px;border-top:1px solid #1e3048;padding-top:24px}.tag{display:inline-block;margin-top:26px;padding:4px 9px;border-radius:6px;background:#10243a;color:#7dd3fc;font-size:11px}.err{color:#fca5a5;background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.25);padding:16px;border-radius:10px}@media(max-width:600px){.wrap{padding:28px 14px 60px}.card{padding:24px 20px}h1{font-size:24px}}
</style>
</head>
<body><div class="wrap"><a class="back" href="./">← 返回文章列表</a><div class="card">
<?php if ($error): ?><div class="err"><?php echo e($error); ?></div><?php else: ?>
<div class="badge">PostgreSQL 文章</div><h1><?php echo e($post['title']); ?></h1><div class="meta"><?php echo e(date('Y-m-d H:i', strtotime($post['created_at']))); ?> · <?php echo e($post['author']); ?></div><div class="content"><?php echo nl2br(e($post['content'])); ?></div><span class="tag"><?php echo e($post['tag']); ?></span>
<?php endif; ?>
</div></div></body></html>
