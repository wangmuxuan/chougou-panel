#!/usr/bin/env bash
set -euo pipefail

PANEL_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
PORT="${1:-$(shuf -i 20000-40000 -n 1)}"
SERVICE_NAME="chougou-panel"
SYSTEMD_FILE="/etc/systemd/system/${SERVICE_NAME}.service"

if ! command -v php >/dev/null 2>&1; then
  echo "php is required" >&2
  exit 1
fi

cat > "${SYSTEMD_FILE}" <<EOF
[Unit]
Description=ChouGou Panel PHP Server
After=network.target

[Service]
Type=simple
WorkingDirectory=${PANEL_DIR}
ExecStart=/usr/bin/php -S 0.0.0.0:${PORT} -t ${PANEL_DIR}
Restart=always
RestartSec=3
User=root

[Install]
WantedBy=multi-user.target
EOF

systemctl daemon-reload
systemctl enable --now "${SERVICE_NAME}"

if command -v ufw >/dev/null 2>&1; then
  ufw allow "${PORT}/tcp" >/dev/null 2>&1 || true
fi

if command -v firewall-cmd >/dev/null 2>&1; then
  firewall-cmd --add-port="${PORT}/tcp" --permanent >/dev/null 2>&1 || true
  firewall-cmd --reload >/dev/null 2>&1 || true
fi

IP="$(hostname -I | awk '{print $1}')"
echo "ChouGou Panel is running at: http://${IP}:${PORT}"
echo "Systemd service: ${SERVICE_NAME}"
