#!/usr/bin/env bash
set -euo pipefail

PROJECT_DIR="$HOME/LAL-D"
PORT=8000
LOCAL_URL="http://127.0.0.1:$PORT"
STATE_DIR="$HOME/.local/state/lald"
LARAVEL_LOG="$STATE_DIR/laravel-serve.log"
TUNNEL_LOG="$STATE_DIR/cloudflared.log"
CLOUDFLARED="$HOME/.local/bin/cloudflared"

export PATH="$HOME/.local/bin:$HOME/.config/herd-lite/bin:$PATH"

mkdir -p "$STATE_DIR"

# ---------- 1. Laravel ----------
if curl -fsS --max-time 2 "$LOCAL_URL" >/dev/null 2>&1; then
  echo "[OK] Laravel ya está corriendo en $LOCAL_URL"
else
  echo "[..] Arrancando Laravel..."
  cd "$PROJECT_DIR"
  setsid nohup php artisan serve --host=127.0.0.1 --port="$PORT" > "$LARAVEL_LOG" 2>&1 < /dev/null &

  for _ in $(seq 1 30); do
    sleep 1
    if curl -fsS --max-time 2 "$LOCAL_URL" >/dev/null 2>&1; then
      break
    fi
  done

  if ! curl -fsS --max-time 2 "$LOCAL_URL" >/dev/null 2>&1; then
    echo "[ERROR] Laravel no ha arrancado. Revisa $LARAVEL_LOG" >&2
    exit 1
  fi
  echo "[OK] Laravel arrancado en $LOCAL_URL"
fi

# ---------- 2. cloudflared ----------
extract_url() {
  grep -oE 'https://[a-zA-Z0-9-]+\.trycloudflare\.com' "$1" 2>/dev/null | head -1 || true
}

if pgrep -x cloudflared >/dev/null 2>&1; then
  echo "[OK] cloudflared ya está corriendo"
  if [ ! -s "$TUNNEL_LOG" ]; then
    pid=$(pgrep -x cloudflared | head -1)
    existing_log=$(readlink -f "/proc/$pid/fd/1" 2>/dev/null || true)
    if [ -n "$existing_log" ] && [ -f "$existing_log" ]; then
      TUNNEL_LOG="$existing_log"
    fi
  fi
  URL=$(extract_url "$TUNNEL_LOG")
  if [ -z "$URL" ]; then
    echo "[ERROR] cloudflared está activo pero no encuentro la URL en $TUNNEL_LOG" >&2
    exit 1
  fi
else
  echo "[..] Arrancando cloudflared..."
  if [ ! -x "$CLOUDFLARED" ]; then
    echo "[ERROR] No existe $CLOUDFLARED" >&2
    exit 1
  fi
  : > "$TUNNEL_LOG"
  setsid nohup "$CLOUDFLARED" tunnel --protocol http2 --url "$LOCAL_URL" --no-autoupdate > "$TUNNEL_LOG" 2>&1 < /dev/null &

  URL=""
  for _ in $(seq 1 30); do
    sleep 1
    URL=$(extract_url "$TUNNEL_LOG")
    if [ -n "$URL" ]; then
      break
    fi
  done

  if [ -z "$URL" ]; then
    echo "[ERROR] No se pudo obtener la URL del túnel. Revisa $TUNNEL_LOG" >&2
    exit 1
  fi
  echo "[OK] cloudflared arrancado"
fi

# ---------- 3. Esperar a que la URL pública responda ----------
host="${URL#https://}"
echo "[..] Comprobando acceso público $URL ..."

ready=0
for i in $(seq 1 180); do
  # 1) Comprobar DNS global vía DoH
  doh=$(curl -fsS --max-time 10 -H 'accept: application/dns-json' \
    "https://cloudflare-dns.com/dns-query?name=$host&type=A" 2>/dev/null || true)
  ip=$(printf '%s' "$doh" | grep -oE '"data":"[0-9.]+"' | head -1 | cut -d'"' -f4 || true)

  # 2) Si hay IP, probar la URL contra Cloudflare directamente
  if [ -n "$ip" ] && curl -fsS -o /dev/null --max-time 10 \
      --resolve "$host:443:$ip" "$URL" >/dev/null 2>&1; then
    ready=1
    break
  fi

  if (( i % 6 == 0 )); then
    echo "[..] Esperando publicación del DNS de Cloudflare ($((i * 5))s)..."
  fi
  sleep 5
done

echo
echo "============================================================"
if [ "$ready" -eq 1 ]; then
  echo " TODO LISTO"
  echo " URL pública: $URL"
else
  echo " Túnel arrancado, pero el DNS de Cloudflare aún tarda."
  echo " URL pública: $URL"
  echo " Espera unos minutos y ábrela; no reinicies el túnel."
fi
echo "============================================================"
echo "Laravel local: $LOCAL_URL"
echo "No apagues el PC. Para volver a arrancarlo: cd ~/LAL-D && ./iniciar-lald.sh"
