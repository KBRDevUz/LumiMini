#!/usr/bin/env sh
# Read-only capability probe for the Lumi Mini self-hosted inference host.
# It intentionally prints no environment variables, tokens, or credentials.
set -u

section() { printf '\n== %s ==\n' "$1"; }
has() { command -v "$1" >/dev/null 2>&1; }

section "OS and architecture"
uname -a 2>/dev/null || true
printf 'machine='
uname -m 2>/dev/null || printf 'unknown\n'
printf 'kernel='
uname -s 2>/dev/null || printf 'unknown\n'

section "CPU"
if has getconf; then
  printf 'online_processors='
  getconf _NPROCESSORS_ONLN 2>/dev/null || printf 'unknown\n'
fi
if [ -r /proc/cpuinfo ]; then
  awk -F: '/^model name|^Hardware|^Processor/ {gsub(/^[ \t]+/, "", $2); print "cpu=" $2; exit}' /proc/cpuinfo
fi

section "Memory"
if has free; then free -h 2>/dev/null || true
elif [ -r /proc/meminfo ]; then
  awk '/^(MemTotal|MemAvailable|SwapTotal|SwapFree):/ {print}' /proc/meminfo
else
  printf 'memory_details=unavailable\n'
fi

section "Disk"
df -h . 2>/dev/null || true

section "Process and resource limits"
printf 'ulimit_nofile='
ulimit -n 2>/dev/null || printf 'unknown\n'
printf 'ulimit_processes='
ulimit -u 2>/dev/null || printf 'unknown\n'
printf 'background_process_test='
( sleep 2 >/dev/null 2>&1 & child=$!; kill -0 "$child" 2>/dev/null && { printf 'allowed\n'; wait "$child" 2>/dev/null || true; } || printf 'blocked\n' )
printf 'systemd='
if has systemctl && systemctl --user show-environment >/dev/null 2>&1; then printf 'user-session-available\n'; else printf 'not-detected\n'; fi
printf 'tmux='; if has tmux; then printf 'available\n'; else printf 'not-installed\n'; fi
printf 'screen='; if has screen; then printf 'available\n'; else printf 'not-installed\n'; fi

section "Compiler and runtime tools"
for tool in php composer cc gcc clang cmake make git curl wget python3; do
  if has "$tool"; then printf '%s=' "$tool"; command -v "$tool"; else printf '%s=missing\n' "$tool"; fi
done
if has php; then
  php -r 'printf("php_version=%s\n", PHP_VERSION); printf("php_sapi=%s\n", PHP_SAPI); printf("pdo=%s\n", extension_loaded("pdo") ? "yes" : "no"); printf("curl_extension=%s\n", extension_loaded("curl") ? "yes" : "no");' 2>/dev/null || true
fi

section "Existing local inference runtimes"
for tool in llama-server llama-cli ollama vllm; do
  if has "$tool"; then printf '%s=' "$tool"; command -v "$tool"; else printf '%s=not-found\n' "$tool"; fi
done

section "GPU visibility"
if has nvidia-smi; then nvidia-smi --query-gpu=name,memory.total --format=csv,noheader 2>/dev/null || printf 'nvidia_smi_present_but_query_failed\n'
else printf 'nvidia_smi=not-found\n'; fi

section "Notes"
printf 'This probe is read-only apart from a short-lived background sleep process. It does not install packages or start an inference server.\n'
printf 'Review the output before choosing model weights; never paste secrets or full environment dumps.\n'
