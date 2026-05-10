# 臭狗面板 ChouGou Panel

臭狗面板是一个原创的服务器管理面板骨架，不复制现有面板代码，但参考了常见 Linux 管理面板的操作路径。

当前版本提供：

- 网站管理
- Onion 路由服务入口
- Nginx / PHP / 数据库信息页
- SSL / 防火墙端口视图
- 服务器基础信息
- 反向代理配置页
- Docker 容器页
- 本地 SSH 连接表单
- 面板设置
- 多语言切换

## 支持语言

- 简体中文
- 繁體中文
- English
- Español
- Deutsch
- 日本語
- Français
- 한국어

## 项目结构

- `index.php`：主入口
- `panel.css`：界面样式
- `panel.js`：轻交互
- `src/bootstrap.php`：初始化逻辑
- `src/data.php`：模块数据
- `src/i18n.php`：多语言词典
- `scripts/deploy-random-port.sh`：随机端口部署脚本
- `scripts/setup-onion-service.sh`：Tor Hidden Service 示例脚本

## 本地运行

```bash
php -S 127.0.0.1:8080 -t .
```

打开：

`http://127.0.0.1:8080`

## 通过服务器 IP + 随机端口访问

在 Linux 服务器上执行：

```bash
chmod +x scripts/deploy-random-port.sh
sudo ./scripts/deploy-random-port.sh
```

或者自定义端口：

```bash
sudo ./scripts/deploy-random-port.sh 23341
```

脚本会：

1. 生成 systemd 服务
2. 用 PHP 内置服务启动面板
3. 尝试开放对应防火墙端口
4. 输出 `http://服务器IP:端口`

## 配置 Onion 域名

如果服务器安装了 `tor`，可以执行：

```bash
chmod +x scripts/setup-onion-service.sh
sudo ./scripts/setup-onion-service.sh chougou-panel 23341
```

它会为本地 `23341` 端口生成一个 `.onion` Hidden Service 映射。

## 下一步适合继续补的能力

1. 登录认证和权限系统
2. 真正的命令执行后端
3. WebSSH 终端
4. Docker API 控制
5. Nginx / 防火墙配置写入
6. 数据库管理和备份任务

## 说明

这个仓库当前是“可跑的面板骨架 + 多语言 UI + 部署脚本”，重点是把结构搭对，方便继续扩展成真正可用的运维面板。
