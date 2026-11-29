<?php
$config = require __DIR__ . '/config.php';
$error = '';
$ok = isset($_GET['ok']);
$posts = [];
$pdo = null;

try {
    $dsn = sprintf('pgsql:host=%s;port=%d;dbname=%s', $config['host'], $config['port'], $config['database']);
    $pdo = new PDO($dsn, $config['user'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    $pdo->exec("CREATE TABLE IF NOT EXISTS posts (
        id SERIAL PRIMARY KEY,
        title VARCHAR(120) NOT NULL,
        content TEXT NOT NULL,
        author VARCHAR(60) NOT NULL DEFAULT '访客',
        tag VARCHAR(40) NOT NULL DEFAULT '随笔',
        created_at TIMESTAMP NOT NULL DEFAULT NOW()
    )");
    $count = (int)$pdo->query('SELECT COUNT(*) FROM posts')->fetchColumn();
    if ($count === 0) {
        $seed = [
            ['欢迎来到 PostgreSQL 演示站', '这个站点通过 PHP PDO 连接 PostgreSQL，文章存储在 posts 表中。', '网英平台', '公告'],
            ['Git 部署 + PostgreSQL', '代码通过 Git 拉取，数据保存在 PostgreSQL。发布代码不会覆盖文章。', '运维', '部署'],
            ['下一步', '可以继续增加分页、搜索、Markdown 渲染和用户登录。', '网英平台', '扩展'],
        ];
        $ins = $pdo->prepare('INSERT INTO posts (title, content, author, tag) VALUES (?, ?, ?, ?)');
        foreach ($seed as $s) {
            $ins->execute($s);
        }
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $author = trim($_POST['author'] ?? '访客');
        $tag = trim($_POST['tag'] ?? '演示');
        if ($title === '' || $content === '') {
            $error = '标题和内容不能为空';
        } else {
            $stmt = $pdo->prepare('INSERT INTO posts (title, content, author, tag) VALUES (?, ?, ?, ?)');
            $stmt->execute([$title, $content, $author === '' ? '访客' : $author, $tag === '' ? '演示' : $tag]);
            header('Location: ?ok=1');
            exit;
        }
    }
    $posts = $pdo->query('SELECT id, title, content, author, tag, created_at FROM posts ORDER BY id DESC LIMIT 50')->fetchAll();
} catch (Throwable $e) {
    $error = 'PostgreSQL 连接失败：' . $e->getMessage();
}
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="zh-CN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>PostgreSQL 演示站 · 网英平台</title>
<style>
*{box-sizing:border-box}body{margin:0;min-height:100vh;background:radial-gradient(circle at 12% 8%,#0e2a4a 0,#08111f 45%,#050a13 100%);color:#e5edf8;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI","Microsoft YaHei",sans-serif}
.wrap{max-width:1040px;margin:0 auto;padding:44px 20px 72px}.hero{display:flex;justify-content:space-between;align-items:flex-end;gap:20px;margin-bottom:24px}
.badge{display:inline-flex;gap:8px;align-items:center;padding:7px 12px;border-radius:999px;background:rgba(56,189,248,.12);border:1px solid rgba(56,189,248,.32);color:#7dd3fc;font-size:12px}.dot{width:7px;height:7px;border-radius:50%;background:#38bdf8;box-shadow:0 0 10px #38bdf8}
h1{font-size:32px;margin:12px 0 8px}.lead{color:#9fb6cf;margin:0;line-height:1.8;font-size:14px}.meta{text-align:right;color:#6f86a1;font-size:12px;line-height:2}
.grid{display:grid;grid-template-columns:1.4fr 1fr;gap:18px;align-items:start}.card{background:#0c1829;border:1px solid #22344d;border-radius:16px;padding:20px}.card h2{font-size:16px;margin:0 0 14px}
.post{padding:14px 0;border-bottom:1px solid #1d2d43}.post:last-child{border:0;padding-bottom:0}.post h3{margin:0 0 6px;font-size:17px}.post h3 a{color:#f1f5fb;text-decoration:none}.post p{margin:0;color:#93a8c2;line-height:1.7;font-size:13px}.post small{float:right;color:#60758f;font-weight:400;font-size:11px}.tag{display:inline-block;margin-top:8px;padding:3px 8px;border-radius:6px;background:#10243a;color:#7dd3fc;font-size:11px}
input,textarea{width:100%;background:#081422;border:1px solid #2a405c;border-radius:9px;color:#e5edf8;padding:10px 12px;margin:0 0 10px;font:inherit;font-size:13px}textarea{min-height:110px;resize:vertical}.row{display:grid;grid-template-columns:1fr 1fr;gap:10px}
button{width:100%;border:0;border-radius:9px;background:#0284c7;color:#fff;padding:11px;font-weight:700;cursor:pointer}button:hover{background:#0369a1}
.msg{padding:11px 13px;border-radius:9px;margin-bottom:14px;font-size:13px}.ok{background:rgba(34,197,94,.12);border:1px solid rgba(34,197,94,.3);color:#86efac}.err{background:rgba(239,68,68,.12);border:1px solid rgba(239,68,68,.3);color:#fca5a5}
.hint{color:#6f86a1;font-size:12px;line-height:1.7;margin:10px 0 0}
@media(max-width:760px){.grid{grid-template-columns:1fr}.hero{display:block}.meta{text-align:left;margin-top:12px}}
</style>
</head>
<body>
<div class="wrap">
<div class="hero">
<div><div class="badge"><span class="dot"></span> PostgreSQL · Git 部署</div><h1>PostgreSQL 演示站</h1><p class="lead">文章通过 PHP PDO 读写 PostgreSQL。<br>表结构自动初始化，写入后刷新仍然保留。</p></div>
<div class="meta">数据库：<?php echo e($config['database']); ?><br>用户：<?php echo e($config['user']); ?><br>PHP：<?php echo e(PHP_VERSION); ?></div>
</div>
<?php if ($ok): ?><div class="msg ok" id="flashMsg">发布成功</div><?php endif; ?>
<?php if ($error): ?><div class="msg err"><?php echo e($error); ?></div><?php endif; ?>
<div class="grid">
<div class="card"><h2>最新文章</h2>
<?php if (!$posts): ?><p class="hint">暂无文章，先从右侧发布一条。</p><?php else: foreach ($posts as $p): ?>
<div class="post"><h3><a href="post.php?id=<?php echo (int)$p['id']; ?>"><?php echo e($p['title']); ?></a><small><?php echo e(date('Y-m-d H:i', strtotime($p['created_at']))); ?></small></h3><p><?php echo nl2br(e(mb_substr($p['content'], 0, 180, 'UTF-8'))); ?><?php if (mb_strlen($p['content'], 'UTF-8') > 180) echo '…'; ?></p><span class="tag"><?php echo e($p['tag']); ?> · <?php echo e($p['author']); ?></span> <a href="post.php?id=<?php echo (int)$p['id']; ?>" style="color:#38bdf8;font-size:12px;margin-left:8px;text-decoration:none">阅读全文 →</a></div>
<?php endforeach; endif; ?>
<p class="hint">PostgreSQL 表：posts · 自动建表并初始化演示数据。</p>
</div>
<div class="card"><h2>发布文章</h2>
<form method="post"><input name="title" placeholder="文章标题" maxlength="120" required><div class="row"><input name="author" placeholder="作者" value="访客"><input name="tag" placeholder="标签" value="演示"></div><textarea name="content" placeholder="写点什么…" required></textarea><button type="submit">发布到 PostgreSQL</button></form>
<p class="hint">使用预处理语句写入，避免 SQL 注入。</p>
</div>
</div>
</div>
<?php if ($ok): ?><script>setTimeout(function(){var m=document.getElementById('flashMsg');if(m){m.style.transition='opacity .25s';m.style.opacity='0';setTimeout(function(){m.style.display='none';},260);}},2000);</script><?php endif; ?>
</body>
</html>
