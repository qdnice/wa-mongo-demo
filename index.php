<?php
$config = require __DIR__ . '/config.php';
$message = '';
$error = '';
$posts = [];

if (!extension_loaded('mongodb')) {
    $error = 'PHP MongoDB 扩展未安装，请安装 php-mongodb 后重试。';
} else {
    try {
        $manager = new MongoDB\Driver\Manager($config['uri']);
        $namespace = $config['database'] . '.' . $config['collection'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title'] ?? '');
            $content = trim($_POST['content'] ?? '');
            $author = trim($_POST['author'] ?? '匿名');
            $tag = trim($_POST['tag'] ?? '随笔');
            if ($title === '' || $content === '') {
                $error = '标题和内容不能为空';
            } else {
                $doc = [
                    'title' => $title,
                    'content' => $content,
                    'author' => $author === '' ? '匿名' : $author,
                    'tag' => $tag === '' ? '随笔' : $tag,
                    'created_at' => time(),
                ];
                $bulk = new MongoDB\Driver\BulkWrite();
                $bulk->insert($doc);
                $manager->executeBulkWrite($namespace, $bulk);
                $message = '发布成功';
            }
        }

        $query = new MongoDB\Driver\Query([], ['sort' => ['created_at' => -1], 'limit' => 50]);
        $cursor = $manager->executeQuery($namespace, $query);
        foreach ($cursor as $doc) {
            $posts[] = $doc;
        }
    } catch (Throwable $e) {
        $error = 'MongoDB 连接失败：' . $e->getMessage();
    }
}
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="zh-CN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>MongoDB 演示站 · 网英平台</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#08111f;color:#e5edf8;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI","Microsoft YaHei",sans-serif}
.wrap{max-width:1040px;margin:0 auto;padding:44px 20px 70px}
.hero{display:flex;justify-content:space-between;align-items:flex-end;gap:20px;margin-bottom:28px}
.badge{display:inline-flex;align-items:center;gap:8px;padding:7px 12px;border-radius:999px;background:rgba(34,197,94,.12);color:#4ade80;border:1px solid rgba(34,197,94,.35);font-size:12px}
.dot{width:7px;height:7px;border-radius:50%;background:#22c55e;box-shadow:0 0 10px #22c55e}
h1{font-size:32px;margin:12px 0 8px}p.lead{color:#93a8c2;margin:0;line-height:1.8}
.meta{color:#60758f;font-size:12px;text-align:right;line-height:1.9}
.grid{display:grid;grid-template-columns:1.45fr 1fr;gap:18px;align-items:start}
.card{background:#0c1829;border:1px solid #22344d;border-radius:16px;padding:20px}
.card h2{font-size:16px;margin:0 0 16px;color:#f1f5fb}
.post{padding:15px 0;border-bottom:1px solid #1d2d43}.post:last-child{border:0;padding-bottom:0}
.post h3{margin:0 0 6px;font-size:17px}.post p{margin:0;color:#93a8c2;line-height:1.75;font-size:13.5px}
.post .tag{display:inline-block;margin-top:9px;padding:3px 8px;border-radius:6px;background:#10243a;color:#7dd3fc;font-size:11px}
.post small{float:right;color:#5f748e;font-weight:400}
input,textarea,select{width:100%;background:#081422;border:1px solid #2a405c;border-radius:9px;color:#e5edf8;padding:10px 12px;margin:0 0 10px;font:inherit;font-size:13px}
textarea{min-height:100px;resize:vertical}.row{display:grid;grid-template-columns:1fr 1fr;gap:10px}
button{width:100%;border:0;border-radius:9px;background:#16a34a;color:#fff;padding:11px;font-weight:700;cursor:pointer}button:hover{background:#15803d}
.msg{padding:11px 13px;border-radius:9px;margin-bottom:14px;font-size:13px}.ok{background:rgba(34,197,94,.12);color:#4ade80;border:1px solid rgba(34,197,94,.3)}.err{background:rgba(239,68,68,.12);color:#fca5a5;border:1px solid rgba(239,68,68,.3)}
.empty{color:#60758f;text-align:center;padding:24px;font-size:13px}
@media(max-width:760px){.grid{grid-template-columns:1fr}.hero{display:block}.meta{text-align:left;margin-top:12px}}
</style>
</head>
<body>
<div class="wrap">
<div class="hero">
<div>
<div class="badge"><span class="dot"></span> MongoDB · Git 部署</div>
<h1>MongoDB 演示站</h1>
<p class="lead">这个站点从 Git 仓库部署，内容读取自 MongoDB。<br>下面可以直接写入一条演示文章。</p>
</div>
<div class="meta">
数据库：<?php echo e($config['database']); ?><br>
集合：<?php echo e($config['collection']); ?><br>
PHP：<?php echo e(PHP_VERSION); ?>
</div>
</div>
<?php if ($message): ?><div class="msg ok" id="flashMsg"><?php echo e($message); ?></div><?php endif; ?>
<?php if ($error): ?><div class="msg err"><?php echo e($error); ?></div><?php endif; ?>
<div class="grid">
<div class="card">
<h2>最新文章</h2>
<?php if (!$posts): ?>
<div class="empty">暂时没有文章，先从右侧发布一条。</div>
<?php else: foreach ($posts as $post): ?>
<div class="post">
<h3><a href="post.php?id=<?php echo e((string)$post->_id); ?>" style="color:#f1f5fb;text-decoration:none"><?php echo e($post->title ?? '未命名'); ?></a><small><?php echo e(date('Y-m-d H:i', (int)($post->created_at ?? time()))); ?></small></h3>
<p><?php echo nl2br(e(mb_substr((string)($post->content ?? ''), 0, 180, 'UTF-8'))); ?><?php if (mb_strlen((string)($post->content ?? ''), 'UTF-8') > 180) echo '…'; ?></p>
<span class="tag"><?php echo e($post->tag ?? '随笔'); ?> · <?php echo e($post->author ?? '匿名'); ?></span> <a href="post.php?id=<?php echo e((string)$post->_id); ?>" style="color:#4ade80;font-size:12px;margin-left:8px;text-decoration:none">阅读全文 →</a>
</div>
<?php endforeach; endif; ?>
</div>
<div class="card">
<h2>发布文章</h2>
<form method="post">
<input name="title" placeholder="文章标题" maxlength="80" required>
<div class="row"><input name="author" placeholder="作者" value="访客"><input name="tag" placeholder="标签" value="演示"></div>
<textarea name="content" placeholder="写点什么…" required></textarea>
<button type="submit">发布到 MongoDB</button>
</form>
</div>
</div>
</div>
<script>
setTimeout(function(){var m=document.getElementById('flashMsg');if(m){m.style.transition='opacity .25s';m.style.opacity='0';setTimeout(function(){m.style.display='none';},260);}},2000);
</script>
</body>
</html>
