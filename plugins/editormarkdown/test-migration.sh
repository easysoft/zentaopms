#!/bin/bash
# Exercise prepare-migration.sh against temporary deployments, without a live site.
set -euo pipefail
cd "$(dirname "$0")/../.."
temp=${TMPDIR:-/tmp}
work=$(mktemp -d "${temp%/}/zentao-migration-test.XXXXXXXX")
trap 'rm -rf -- "$work"' EXIT
site="$work/test site"
script=plugins/editormarkdown/prepare-migration.sh
feature=f18d2a50b47
base=394a2c0932f
added=lib/zin/wg/editor/js/markdown.js
mkdir -p "$site" "$work/original" "$work/feature"
while IFS= read -r file; do
    mkdir -p "$work/original/${file%/*}" "$work/feature/${file%/*}"
    git cat-file blob "$feature:$file" > "$work/feature/$file"
    if [[ "$file" != "$added" ]]; then git cat-file blob "$base:$file" > "$work/original/$file"; fi
done < <(git diff --no-renames --name-only "$base" "$feature" -- config lib module www)

checkRollback()
{
    local caseName=$1 count=$2
    local out="$work/$caseName"
    mkdir "$out"
    cp -R "$site" "$out/before"
    TMPDIR="$out" bash "$script" "$site" > "$out/result"
    diff -r "$out/before" "$site"
    if ((count)); then
        local patch=("$out"/zentao-migration.*/restore-22.7.patch)
        local archive="${patch[0]%/*}/before.tar.gz"
        [[ $(grep -c '^diff --git ' "${patch[0]}") == "$count" ]]
        [[ $(tar -tzf "$archive" | grep -vc '/\._') == "$count" ]]
        git -C "$site" -c core.fileMode=false apply "${patch[0]}"
        diff -r "$work/original" "$site"
        cp -R "$site" "$out/recovered"
        tar -xzf "$archive" -C "$out/recovered"
        diff -r "$out/before" "$out/recovered"
    else
        [[ -z $(find "$out" -name 'zentao-migration.*') ]]
    fi
    echo "PASS $caseName"
}

checkRejection()
{
    local out="$work/$1"
    mkdir "$out"
    if TMPDIR="$out" bash "$script" "$site" > "$out/result" 2>&1; then exit 1; fi
    grep -Fq 'config/config.php' "$out/result"
    [[ -z $(find "$out" -name 'zentao-migration.*') ]]
    echo "PASS $1"
}

cp -R "$work/feature/." "$site/"
checkRollback full 13
checkRollback already-restored 0

cp -R "$work/feature/." "$site/"
cp "$work/original/config/config.php" "$site/config/config.php"
checkRollback config-already-restored 12

cp -R "$work/feature/." "$site/"
rm "$site/$added"
checkRollback markdown-already-removed 12

echo 'local customization' >> "$site/config/config.php"
checkRejection local-changes
rm "$site/config/config.php"
checkRejection missing-config
ln -s "$work/original/config/config.php" "$site/config/config.php"
checkRejection linked-config
