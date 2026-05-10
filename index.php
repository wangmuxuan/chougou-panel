<?php
declare(strict_types=1);

require __DIR__ . '/src/bootstrap.php';

$state = chougou_bootstrap($_GET, $_COOKIE);
$lang = $state['lang'];
$section = $state['section'];
$strings = $state['strings'];
$sections = $state['sections'];
$languages = $state['languages'];
$stats = $state['stats'];
$panels = $state['panels'];

header('Content-Type: text/html; charset=utf-8');
setcookie('chougou_lang', $lang, [
    'expires' => time() + 31536000,
    'path' => '/',
    'samesite' => 'Lax',
]);
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= chougou_t($strings, 'brand.full') ?></title>
    <meta name="description" content="<?= chougou_t($strings, 'meta.description') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./panel.css">
</head>
<body data-section="<?= htmlspecialchars($section, ENT_QUOTES, 'UTF-8') ?>">
    <div class="app-shell">
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-mark">CG</div>
                <div>
                    <p class="eyebrow"><?= chougou_t($strings, 'brand.kicker') ?></p>
                    <h1><?= chougou_t($strings, 'brand.full') ?></h1>
                </div>
            </div>

            <nav class="nav">
                <?php foreach ($sections as $item): ?>
                    <a
                        class="nav-item<?= $item['key'] === $section ? ' active' : '' ?>"
                        href="?section=<?= urlencode($item['key']) ?>&lang=<?= urlencode($lang) ?>"
                    >
                        <span class="nav-icon"><?= htmlspecialchars($item['icon'], ENT_QUOTES, 'UTF-8') ?></span>
                        <span><?= chougou_t($strings, $item['label']) ?></span>
                    </a>
                <?php endforeach; ?>
            </nav>

            <section class="server-card">
                <div class="server-head">
                    <div>
                        <p class="eyebrow"><?= chougou_t($strings, 'server.current_node') ?></p>
                        <h2><?= chougou_t($strings, 'server.name') ?></h2>
                    </div>
                    <span class="status-pill online"><?= chougou_t($strings, 'server.status_online') ?></span>
                </div>
                <dl class="server-meta">
                    <div><dt><?= chougou_t($strings, 'server.public_ip') ?></dt><dd><?= chougou_t($strings, 'server.public_ip_value') ?></dd></div>
                    <div><dt><?= chougou_t($strings, 'server.os') ?></dt><dd><?= chougou_t($strings, 'server.os_value') ?></dd></div>
                    <div><dt><?= chougou_t($strings, 'server.port') ?></dt><dd><?= chougou_t($strings, 'server.port_value') ?></dd></div>
                    <div><dt><?= chougou_t($strings, 'server.version') ?></dt><dd><?= chougou_t($strings, 'server.version_value') ?></dd></div>
                </dl>
            </section>
        </aside>

        <main class="main">
            <header class="topbar">
                <div>
                    <p class="eyebrow"><?= chougou_t($strings, 'topbar.kicker') ?></p>
                    <h2><?= chougou_t($strings, $sections[$section]['label']) ?></h2>
                </div>
                <div class="topbar-actions">
                    <form method="get" class="language-picker">
                        <input type="hidden" name="section" value="<?= htmlspecialchars($section, ENT_QUOTES, 'UTF-8') ?>">
                        <label for="lang"><?= chougou_t($strings, 'settings.language') ?></label>
                        <select id="lang" name="lang" onchange="this.form.submit()">
                            <?php foreach ($languages as $code => $label): ?>
                                <option value="<?= htmlspecialchars($code, ENT_QUOTES, 'UTF-8') ?>"<?= $code === $lang ? ' selected' : '' ?>>
                                    <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                    <button type="button" class="ghost-button"><?= chougou_t($strings, 'action.open_terminal') ?></button>
                    <button type="button" class="primary-button"><?= chougou_t($strings, 'action.quick_deploy') ?></button>
                </div>
            </header>

            <section class="hero">
                <div class="hero-copy">
                    <p class="eyebrow"><?= chougou_t($strings, 'hero.kicker') ?></p>
                    <h3><?= chougou_t($strings, 'hero.title') ?></h3>
                    <p><?= chougou_t($strings, 'hero.body') ?></p>
                </div>
                <div class="hero-metrics">
                    <?php foreach ($stats as $metric): ?>
                        <div class="metric-card">
                            <span><?= chougou_t($strings, $metric['label']) ?></span>
                            <strong><?= chougou_t($strings, $metric['value']) ?></strong>
                            <small><?= chougou_t($strings, $metric['note']) ?></small>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="panel-grid">
                <?php foreach ($panels[$section] as $panel): ?>
                    <article class="card<?= !empty($panel['wide']) ? ' wide' : '' ?>">
                        <div class="card-head">
                            <div>
                                <p class="eyebrow"><?= chougou_t($strings, $panel['eyebrow']) ?></p>
                                <h3><?= chougou_t($strings, $panel['title']) ?></h3>
                            </div>
                            <?php if (!empty($panel['badge'])): ?>
                                <span class="status-pill <?= htmlspecialchars($panel['badge_style'] ?? 'neutral', ENT_QUOTES, 'UTF-8') ?>">
                                    <?= chougou_t($strings, $panel['badge']) ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <?php if ($panel['type'] === 'kv'): ?>
                            <div class="kv-list">
                                <?php foreach ($panel['items'] as $item): ?>
                                    <div class="kv-row">
                                        <span><?= chougou_t($strings, $item['label']) ?></span>
                                        <strong><?= chougou_t($strings, $item['value']) ?></strong>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php elseif ($panel['type'] === 'list'): ?>
                            <div class="stack-list">
                                <?php foreach ($panel['items'] as $item): ?>
                                    <div class="stack-row">
                                        <div>
                                            <strong><?= chougou_t($strings, $item['title']) ?></strong>
                                            <span><?= chougou_t($strings, $item['body']) ?></span>
                                        </div>
                                        <?php if (!empty($item['status'])): ?>
                                            <em class="status-pill <?= htmlspecialchars($item['status_style'] ?? 'neutral', ENT_QUOTES, 'UTF-8') ?>">
                                                <?= chougou_t($strings, $item['status']) ?>
                                            </em>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php elseif ($panel['type'] === 'ports'): ?>
                            <div class="port-grid">
                                <?php foreach ($panel['items'] as $item): ?>
                                    <div class="port-chip">
                                        <span><?= htmlspecialchars($item['port'], ENT_QUOTES, 'UTF-8') ?></span>
                                        <strong><?= chougou_t($strings, $item['label']) ?></strong>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php elseif ($panel['type'] === 'terminal'): ?>
                            <pre class="terminal"><?= htmlspecialchars(chougou_t($strings, $panel['content']), ENT_QUOTES, 'UTF-8') ?></pre>
                        <?php elseif ($panel['type'] === 'form'): ?>
                            <form class="config-form" onsubmit="return false;">
                                <?php foreach ($panel['fields'] as $field): ?>
                                    <label class="field">
                                        <span><?= chougou_t($strings, $field['label']) ?></span>
                                        <?php if (($field['type'] ?? 'text') === 'textarea'): ?>
                                            <textarea rows="4" placeholder="<?= chougou_t($strings, $field['placeholder']) ?>"></textarea>
                                        <?php elseif (($field['type'] ?? 'text') === 'select'): ?>
                                            <select>
                                                <?php foreach ($field['options'] as $option): ?>
                                                    <option><?= chougou_t($strings, $option) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        <?php else: ?>
                                            <input type="<?= htmlspecialchars($field['type'] ?? 'text', ENT_QUOTES, 'UTF-8') ?>" placeholder="<?= chougou_t($strings, $field['placeholder']) ?>">
                                        <?php endif; ?>
                                    </label>
                                <?php endforeach; ?>
                                <div class="form-actions">
                                    <button type="button" class="ghost-button small"><?= chougou_t($strings, 'action.preview') ?></button>
                                    <button type="button" class="primary-button small"><?= chougou_t($strings, 'action.save') ?></button>
                                </div>
                            </form>
                        <?php elseif ($panel['type'] === 'table'): ?>
                            <div class="table-wrap">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <?php foreach ($panel['columns'] as $column): ?>
                                                <th><?= chougou_t($strings, $column) ?></th>
                                            <?php endforeach; ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($panel['rows'] as $row): ?>
                                            <tr>
                                                <?php foreach ($row as $cell): ?>
                                                    <td><?= chougou_t($strings, $cell) ?></td>
                                                <?php endforeach; ?>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </section>
        </main>
    </div>

    <script src="./panel.js"></script>
</body>
</html>
