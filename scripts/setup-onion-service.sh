#!/usr/bin/env bash
set -euo pipefail

SERVICE_NAME="${1:-chougou-panel}"
TARGET_PORT="${2:-23341}"
TOR_DIR="/var/lib/tor/${SERVICE_NAME}"
TORRC_DROPIN="/etc/tor/torrc.d/${SERVICE_NAME}.conf"

if ! command -v tor >/dev/null 2>&1; then
  echo "tor is not installed" >&2
  exit 1
fi

mkdir -p /etc/tor/torrc.d

cat > "${TORRC_DROPIN}" <<EOF
HiddenServiceDir ${TOR_DIR}
HiddenServicePort 80 127.0.0.1:${TARGET_PORT}
EOF

systemctl restart tor
sleep 2

if [[ -f "${TOR_DIR}/hostname" ]]; then
  echo "Onion hostname:"
  cat "${TOR_DIR}/hostname"
else
  echo "tor restarted, waiting for hostname generation..."
fi
