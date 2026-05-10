<?php
declare(strict_types=1);

function chougou_sections(): array
{
    return [
        'overview' => ['key' => 'overview', 'label' => 'nav.overview', 'icon' => '◫'],
        'sites' => ['key' => 'sites', 'label' => 'nav.sites', 'icon' => '⌘'],
        'onion' => ['key' => 'onion', 'label' => 'nav.onion', 'icon' => '◎'],
        'proxy' => ['key' => 'proxy', 'label' => 'nav.proxy', 'icon' => '⇄'],
        'stack' => ['key' => 'stack', 'label' => 'nav.stack', 'icon' => '◩'],
        'firewall' => ['key' => 'firewall', 'label' => 'nav.firewall', 'icon' => '⛨'],
        'docker' => ['key' => 'docker', 'label' => 'nav.docker', 'icon' => '▣'],
        'ssh' => ['key' => 'ssh', 'label' => 'nav.ssh', 'icon' => '⌂'],
        'settings' => ['key' => 'settings', 'label' => 'nav.settings', 'icon' => '⚙'],
    ];
}

function chougou_stats(): array
{
    return [
        ['label' => 'stat.cpu', 'value' => 'stat.cpu_value', 'note' => 'stat.cpu_note'],
        ['label' => 'stat.memory', 'value' => 'stat.memory_value', 'note' => 'stat.memory_note'],
        ['label' => 'stat.port', 'value' => 'stat.port_value', 'note' => 'stat.port_note'],
        ['label' => 'stat.services', 'value' => 'stat.services_value', 'note' => 'stat.services_note'],
    ];
}

function chougou_panels(): array
{
    return [
        'overview' => [
            [
                'eyebrow' => 'overview.server_eyebrow',
                'title' => 'overview.server_title',
                'badge' => 'badge.live',
                'badge_style' => 'live',
                'type' => 'kv',
                'items' => [
                    ['label' => 'overview.server_ip', 'value' => 'overview.server_ip_value'],
                    ['label' => 'overview.server_os', 'value' => 'overview.server_os_value'],
                    ['label' => 'overview.server_panel', 'value' => 'overview.server_panel_value'],
                    ['label' => 'overview.server_access', 'value' => 'overview.server_access_value'],
                ],
            ],
            [
                'eyebrow' => 'overview.modules_eyebrow',
                'title' => 'overview.modules_title',
                'type' => 'list',
                'items' => [
                    ['title' => 'module.onion', 'body' => 'module.onion_body', 'status' => 'status.ready', 'status_style' => 'online'],
                    ['title' => 'module.reverse_proxy', 'body' => 'module.reverse_proxy_body', 'status' => 'status.ready', 'status_style' => 'online'],
                    ['title' => 'module.local_ssh', 'body' => 'module.local_ssh_body', 'status' => 'status.beta', 'status_style' => 'warn'],
                ],
            ],
            [
                'eyebrow' => 'overview.ports_eyebrow',
                'title' => 'overview.ports_title',
                'type' => 'ports',
                'items' => [
                    ['port' => '23341', 'label' => 'port.panel_http'],
                    ['port' => '80', 'label' => 'port.nginx'],
                    ['port' => '443', 'label' => 'port.ssl'],
                    ['port' => '3306', 'label' => 'port.mysql'],
                ],
            ],
            [
                'eyebrow' => 'overview.terminal_eyebrow',
                'title' => 'overview.terminal_title',
                'badge' => 'badge.stream',
                'badge_style' => 'neutral',
                'type' => 'terminal',
                'wide' => true,
                'content' => 'terminal.overview',
            ],
        ],
        'sites' => [
            [
                'eyebrow' => 'sites.table_eyebrow',
                'title' => 'sites.table_title',
                'wide' => true,
                'type' => 'table',
                'columns' => ['sites.col.domain', 'sites.col.stack', 'sites.col.root', 'sites.col.ssl', 'sites.col.status'],
                'rows' => [
                    ['sites.row1.domain', 'sites.row1.stack', 'sites.row1.root', 'sites.row1.ssl', 'sites.row1.status'],
                    ['sites.row2.domain', 'sites.row2.stack', 'sites.row2.root', 'sites.row2.ssl', 'sites.row2.status'],
                    ['sites.row3.domain', 'sites.row3.stack', 'sites.row3.root', 'sites.row3.ssl', 'sites.row3.status'],
                ],
            ],
            [
                'eyebrow' => 'sites.form_eyebrow',
                'title' => 'sites.form_title',
                'type' => 'form',
                'fields' => [
                    ['label' => 'field.domain', 'placeholder' => 'placeholder.domain'],
                    ['label' => 'field.root', 'placeholder' => 'placeholder.root'],
                    ['label' => 'field.php', 'type' => 'select', 'options' => ['option.php82', 'option.php83']],
                    ['label' => 'field.index', 'placeholder' => 'placeholder.index'],
                ],
            ],
        ],
        'onion' => [
            [
                'eyebrow' => 'onion.service_eyebrow',
                'title' => 'onion.service_title',
                'type' => 'form',
                'wide' => true,
                'fields' => [
                    ['label' => 'field.onion_name', 'placeholder' => 'placeholder.onion_name'],
                    ['label' => 'field.onion_target', 'placeholder' => 'placeholder.onion_target'],
                    ['label' => 'field.onion_port', 'placeholder' => 'placeholder.onion_port', 'type' => 'number'],
                    ['label' => 'field.onion_note', 'placeholder' => 'placeholder.onion_note', 'type' => 'textarea'],
                ],
            ],
            [
                'eyebrow' => 'onion.routes_eyebrow',
                'title' => 'onion.routes_title',
                'type' => 'list',
                'items' => [
                    ['title' => 'onion.route1.title', 'body' => 'onion.route1.body', 'status' => 'status.active', 'status_style' => 'online'],
                    ['title' => 'onion.route2.title', 'body' => 'onion.route2.body', 'status' => 'status.standby', 'status_style' => 'warn'],
                ],
            ],
        ],
        'proxy' => [
            [
                'eyebrow' => 'proxy.form_eyebrow',
                'title' => 'proxy.form_title',
                'wide' => true,
                'type' => 'form',
                'fields' => [
                    ['label' => 'field.proxy_domain', 'placeholder' => 'placeholder.proxy_domain'],
                    ['label' => 'field.proxy_upstream', 'placeholder' => 'placeholder.proxy_upstream'],
                    ['label' => 'field.proxy_mode', 'type' => 'select', 'options' => ['option.http_proxy', 'option.stream_proxy']],
                    ['label' => 'field.proxy_headers', 'type' => 'textarea', 'placeholder' => 'placeholder.proxy_headers'],
                ],
            ],
            [
                'eyebrow' => 'proxy.live_eyebrow',
                'title' => 'proxy.live_title',
                'type' => 'kv',
                'items' => [
                    ['label' => 'proxy.live_domains', 'value' => 'proxy.live_domains_value'],
                    ['label' => 'proxy.live_cache', 'value' => 'proxy.live_cache_value'],
                    ['label' => 'proxy.live_tls', 'value' => 'proxy.live_tls_value'],
                ],
            ],
        ],
        'stack' => [
            [
                'eyebrow' => 'stack.nginx_eyebrow',
                'title' => 'stack.nginx_title',
                'type' => 'kv',
                'items' => [
                    ['label' => 'stack.nginx.version', 'value' => 'stack.nginx.version_value'],
                    ['label' => 'stack.nginx.status', 'value' => 'stack.nginx.status_value'],
                    ['label' => 'stack.nginx.conf', 'value' => 'stack.nginx.conf_value'],
                ],
            ],
            [
                'eyebrow' => 'stack.php_eyebrow',
                'title' => 'stack.php_title',
                'type' => 'kv',
                'items' => [
                    ['label' => 'stack.php.version', 'value' => 'stack.php.version_value'],
                    ['label' => 'stack.php.pool', 'value' => 'stack.php.pool_value'],
                    ['label' => 'stack.php.opcache', 'value' => 'stack.php.opcache_value'],
                ],
            ],
            [
                'eyebrow' => 'stack.db_eyebrow',
                'title' => 'stack.db_title',
                'wide' => true,
                'type' => 'table',
                'columns' => ['stack.db.col.name', 'stack.db.col.engine', 'stack.db.col.size', 'stack.db.col.backup'],
                'rows' => [
                    ['stack.db.row1.name', 'stack.db.row1.engine', 'stack.db.row1.size', 'stack.db.row1.backup'],
                    ['stack.db.row2.name', 'stack.db.row2.engine', 'stack.db.row2.size', 'stack.db.row2.backup'],
                ],
            ],
        ],
        'firewall' => [
            [
                'eyebrow' => 'firewall.rules_eyebrow',
                'title' => 'firewall.rules_title',
                'wide' => true,
                'type' => 'table',
                'columns' => ['firewall.col.port', 'firewall.col.protocol', 'firewall.col.scope', 'firewall.col.status'],
                'rows' => [
                    ['firewall.row1.port', 'firewall.row1.protocol', 'firewall.row1.scope', 'firewall.row1.status'],
                    ['firewall.row2.port', 'firewall.row2.protocol', 'firewall.row2.scope', 'firewall.row2.status'],
                    ['firewall.row3.port', 'firewall.row3.protocol', 'firewall.row3.scope', 'firewall.row3.status'],
                ],
            ],
            [
                'eyebrow' => 'firewall.form_eyebrow',
                'title' => 'firewall.form_title',
                'type' => 'form',
                'fields' => [
                    ['label' => 'field.firewall_port', 'placeholder' => 'placeholder.firewall_port', 'type' => 'number'],
                    ['label' => 'field.firewall_protocol', 'type' => 'select', 'options' => ['option.tcp', 'option.udp']],
                    ['label' => 'field.firewall_source', 'placeholder' => 'placeholder.firewall_source'],
                ],
            ],
        ],
        'docker' => [
            [
                'eyebrow' => 'docker.list_eyebrow',
                'title' => 'docker.list_title',
                'wide' => true,
                'type' => 'table',
                'columns' => ['docker.col.name', 'docker.col.image', 'docker.col.ports', 'docker.col.status'],
                'rows' => [
                    ['docker.row1.name', 'docker.row1.image', 'docker.row1.ports', 'docker.row1.status'],
                    ['docker.row2.name', 'docker.row2.image', 'docker.row2.ports', 'docker.row2.status'],
                ],
            ],
            [
                'eyebrow' => 'docker.form_eyebrow',
                'title' => 'docker.form_title',
                'type' => 'form',
                'fields' => [
                    ['label' => 'field.docker_name', 'placeholder' => 'placeholder.docker_name'],
                    ['label' => 'field.docker_image', 'placeholder' => 'placeholder.docker_image'],
                    ['label' => 'field.docker_ports', 'placeholder' => 'placeholder.docker_ports'],
                    ['label' => 'field.docker_env', 'placeholder' => 'placeholder.docker_env', 'type' => 'textarea'],
                ],
            ],
        ],
        'ssh' => [
            [
                'eyebrow' => 'ssh.quick_eyebrow',
                'title' => 'ssh.quick_title',
                'type' => 'form',
                'fields' => [
                    ['label' => 'field.ssh_host', 'placeholder' => 'placeholder.ssh_host'],
                    ['label' => 'field.ssh_port', 'placeholder' => 'placeholder.ssh_port', 'type' => 'number'],
                    ['label' => 'field.ssh_user', 'placeholder' => 'placeholder.ssh_user'],
                    ['label' => 'field.ssh_password', 'placeholder' => 'placeholder.ssh_password', 'type' => 'password'],
                ],
            ],
            [
                'eyebrow' => 'ssh.session_eyebrow',
                'title' => 'ssh.session_title',
                'wide' => true,
                'type' => 'terminal',
                'content' => 'terminal.ssh',
            ],
        ],
        'settings' => [
            [
                'eyebrow' => 'settings.general_eyebrow',
                'title' => 'settings.general_title',
                'wide' => true,
                'type' => 'form',
                'fields' => [
                    ['label' => 'field.panel_name', 'placeholder' => 'placeholder.panel_name'],
                    ['label' => 'field.random_port', 'placeholder' => 'placeholder.random_port', 'type' => 'number'],
                    ['label' => 'field.default_lang', 'type' => 'select', 'options' => ['lang.zh-hans', 'lang.zh-hant', 'lang.en', 'lang.es', 'lang.de', 'lang.ja', 'lang.fr', 'lang.ko']],
                    ['label' => 'field.login_notice', 'placeholder' => 'placeholder.login_notice', 'type' => 'textarea'],
                ],
            ],
            [
                'eyebrow' => 'settings.modules_eyebrow',
                'title' => 'settings.modules_title',
                'type' => 'list',
                'items' => [
                    ['title' => 'settings.module1.title', 'body' => 'settings.module1.body', 'status' => 'status.enabled', 'status_style' => 'online'],
                    ['title' => 'settings.module2.title', 'body' => 'settings.module2.body', 'status' => 'status.enabled', 'status_style' => 'online'],
                    ['title' => 'settings.module3.title', 'body' => 'settings.module3.body', 'status' => 'status.pending', 'status_style' => 'warn'],
                ],
            ],
        ],
    ];
}
