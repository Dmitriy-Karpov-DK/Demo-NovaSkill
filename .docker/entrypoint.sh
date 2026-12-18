#!/bin/bash

dotenv_value_or_default() {
  local dotenv_bin="/usr/local/bin/shdotenv"
  local env_file_path="${BASE_DIR}/.env"
  local dotenv_dialect="${DOTENV_DIALECT:-php}"
  local value=""
  local key="$1"
  local default_value="$2"

  if [ -x "${dotenv_bin}" ] && [ -f "${env_file_path}" ]; then
    value="$("${dotenv_bin}" -d "${dotenv_dialect}" -e "${env_file_path}" export -sv -- "${key}" 2>/dev/null || true)"
  fi

  if [ -z "${value}" ]; then
    printf '%s' "${default_value}"

    return 0
  fi

  printf '%s' "${value}"
}

BASE_DIR="/var/www/html"
CACHE_DIR="${BASE_DIR}/cache"
LOGS_DIR="${BASE_DIR}/logs"
STORAGE_ROOT_PATH="$(dotenv_value_or_default "STORAGE_ROOT_PATH" "/storage")"
STORAGE_DIR_PERMISSIONS="$(dotenv_value_or_default "STORAGE_DIR_PERMISSIONS" "0755")"
STORAGE_FILE_PERMISSIONS="$(dotenv_value_or_default "STORAGE_FILE_PERMISSIONS" "0644")"
STORAGE_DIR="${BASE_DIR}${STORAGE_ROOT_PATH}"
MARKER_FILE="${BASE_DIR}/.installed"

if [ ! -f "$MARKER_FILE" ]; then
    if [ -d "${CACHE_DIR}" ]; then
      chown -R www-data:www-data "${CACHE_DIR}"
      chmod -R 0755 "${CACHE_DIR}"
    fi

    if [ -d "${LOGS_DIR}" ]; then
      chown -R www-data:www-data "${LOGS_DIR}"
      chmod -R 0755 "${LOGS_DIR}"
    fi

    if [ -d "${STORAGE_DIR}" ]; then
      chown -R www-data:www-data "${STORAGE_DIR}"
      find "${STORAGE_DIR}" -type d -exec chmod "${STORAGE_DIR_PERMISSIONS}" {} + 2>/dev/null || true
      find "${STORAGE_DIR}" -type f -exec chmod "${STORAGE_FILE_PERMISSIONS}" {} + 2>/dev/null || true
    fi

    cd "${BASE_DIR}"

    if [ -f "${BASE_DIR}/composer.json" ]; then
        echo "Установка зависимостей composer..."
        composer install --optimize-autoloader || exit 1
    else
        echo "Ошибка: composer.json не найден"
        exit 1
    fi

    if [ -f "${BASE_DIR}/package.json" ]; then
        echo "Установка зависимостей npm..."
        npm install || exit 1
        echo "Сборка фронта..."
        npm run build || exit 1
    else
        echo "Ошибка: package.json не найден"
        exit 1
    fi

    touch "$MARKER_FILE"
    chown www-data:www-data "$MARKER_FILE"
else
    echo "Зависимости уже установлены, пропускаем установку"
fi

cron

exec "$@"
