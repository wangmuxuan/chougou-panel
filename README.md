# 臭狗面板 ChouGou Panel

一个原创的服务器管理面板前端原型。

它参考了常见服务器面板的使用习惯，比如：

- 左侧导航
- 总览仪表盘
- 网站/数据库/文件/安全/计划任务模块
- 快捷运维入口

但这不是任何现有面板的代码拷贝，而是一套单独实现的 UI 原型，适合继续接入你自己的后端 API。

## 当前内容

- `index.html`：主界面
- `styles.css`：样式
- `app.js`：基础交互和模拟数据

## 适合继续扩展的方向

1. 接入真实服务器 API
2. 增加登录页和权限系统
3. 文件管理器
4. 站点创建向导
5. Docker / Supervisor / Cron 管理
6. SSH Web Terminal

## 本地运行

直接双击 `index.html` 即可预览。

如果你想用本地静态服务：

```bash
python -m http.server 8080
```

然后访问：

`http://localhost:8080`

## 发布到 GitHub

1. 在 GitHub 新建一个仓库，比如 `chougou-panel`
2. 把本目录文件上传进去
3. 如果你要用 GitHub Pages：
   - 打开仓库 `Settings`
   - 打开 `Pages`
   - Source 选 `Deploy from a branch`
   - Branch 选 `main` / `/root`
4. 保存后几分钟就会生成静态访问地址

## 说明

这个版本是“能展示、能继续开发”的前端 MVP。

如果你下一步要，我可以继续给你补：

- 登录页
- WebSSH 终端页
- 文件管理页
- 网站创建弹窗
- Docker 管理页
- 真实 PHP / Node 后端
