#!/usr/bin/env bash
set -Eeuo pipefail
umask 077

base="${1:?Missing deployment path}"
archive="${2:?Missing tested artifact}"
target_sha="${3:?Missing tested commit}"
health="${4:?Missing health URL}"

[[ "$base" == "/home/patrozen/htdocs/patrozen.com" ]]
[[ "$target_sha" =~ ^[a-f0-9]{40}$ ]]
[[ "$health" == "https://patrozen.com/services/technical-seo" ]]
[[ "$(id -un)" == "patrozen" ]]
[[ "$archive" =~ ^/home/patrozen/patrozen-[a-f0-9]{40}-[0-9]+-[0-9]+\.tar\.gz$ ]]
test -f "$archive"
test -d "$base/.git"
test -f "$base/.env"
test -d "$base/storage"
test -f "$base/artisan"
test -d "$base/vendor"

cd "$base"
exec 9>/home/patrozen/.patrozen-deploy.lock
flock -w 120 9

# Refuse local edits instead of overwriting them.
[[ -z "$(git status --porcelain --untracked-files=normal)" ]] || {
    echo "Deployment refused: production checkout contains local changes or untracked files."; exit 1;
}
[[ "$(git branch --show-current)" == "main" ]] || { echo "Expected production branch main."; exit 1; }
test ! -e storage/framework/down || { echo "Site already in maintenance mode; inspect manually."; exit 1; }
previous="$(git rev-parse HEAD)"
git fetch --no-tags https://github.com/RajukrRaja/patrozen.git main
[[ "$(git rev-parse FETCH_HEAD)" == "$target_sha" ]] || { echo "A newer main revision exists, deploy its tested run instead."; exit 1; }
git merge-base --is-ancestor "$previous" "$target_sha" || { echo "Production branch diverged; inspect before deployment."; exit 1; }

# Database changes require a verified database backup and an explicit migration plan.
if ! git diff --quiet "$previous" "$target_sha" -- database/migrations; then
    echo "Deployment refused: migrations changed. Review and back up the database before deployment."
    exit 1
fi

work="$(mktemp -d /home/patrozen/.patrozen-release.XXXXXX)"
backup_dir="/home/patrozen/deployment-backups"
mkdir -p "$backup_dir"
backup="$(mktemp -d "$backup_dir/${previous:0:12}-XXXXXX")"
maintenance=0
changed=0

rollback() {
    local rc=$?
    trap - EXIT
    if [[ $rc -ne 0 && $changed -eq 1 ]]; then
        echo "Deployment failed. Restoring previous tested source and assets."
        set +e
        php artisan down --retry=60 && maintenance=1
        local rollback_ok=1
        git reset --hard "$previous" || rollback_ok=0
        if [[ -d "$backup/build" ]]; then
            mkdir -p public/build
            rsync -a --delete "$backup/build/" public/build/ || rollback_ok=0
        else
            rm -rf public/build || rollback_ok=0
        fi
        composer install --no-dev --prefer-dist --no-interaction --no-progress --optimize-autoloader || rollback_ok=0
        php artisan config:clear && php artisan route:clear && php artisan view:clear || rollback_ok=0
        php artisan config:cache || rollback_ok=0
        php artisan view:cache || rollback_ok=0
        php artisan queue:restart || rollback_ok=0
        if [[ $rollback_ok -ne 1 ]]; then
            echo "Rollback incomplete; inspect production immediately. Backup: $backup" >&2
            maintenance=0 # Keep the site in maintenance mode until it is repaired.
        fi
        set -e
    fi
    if [[ $maintenance -eq 1 ]]; then
        php artisan up || true
    fi
    rm -rf "$work"
    rm -f "$archive"
    exit "$rc"
}
trap rollback EXIT

# Preserve a local snapshot of the previous source/build; never copy .env or storage into the artifact.
git archive "$previous" > "$backup/source.tar"
printf '%s\n' "$previous" > "$backup/commit"
if [[ -d public/build ]]; then
    cp -a public/build "$backup/build"
fi
tar -xzf "$archive" -C "$work" ./public/build
test -f "$work/public/build/manifest.json"
command -v rsync >/dev/null
command -v composer >/dev/null

php artisan down --retry=60
maintenance=1
changed=1
git merge --ff-only "$target_sha"
[[ "$(git rev-parse HEAD)" == "$target_sha" ]]
composer install --no-dev --prefer-dist --no-interaction --no-progress --optimize-autoloader
mkdir -p public/build
rsync -a --delete "$work/public/build/" public/build/
php artisan config:clear && php artisan route:clear && php artisan view:clear
php artisan config:cache
php artisan view:cache
# Compile route definitions when supported; fall back safely if any route cannot be cached.
if ! php artisan route:cache; then php artisan route:clear; fi
php artisan queue:restart
php artisan up
maintenance=0

# Confirm new SEO content and sitemap on the production host (not just homepage status).
curl -fsS --retry 3 --retry-delay 2 --max-time 20 "$health" > "$work/service.html"
grep -Fq 'How the work connects' "$work/service.html"
curl -fsS --retry 3 --retry-delay 2 --max-time 20 https://patrozen.com/sitemap.xml > "$work/sitemap.xml"
grep -Fq 'https://patrozen.com/services/technical-seo' "$work/sitemap.xml"

echo "PATROZEN deployment verified: $target_sha"
