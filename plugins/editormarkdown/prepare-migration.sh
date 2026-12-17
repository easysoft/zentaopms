#!/bin/bash
# Only for a ZenTao 22.7 site with the original feature patch. Never write to the site.
set -euo pipefail
umask 077
if [[ $# != 1 || ! -d "$1" ]]; then
    echo "用法  bash plugins/editormarkdown/prepare-migration.sh <旧版禅道站点根目录>" >&2
    exit 2
fi
site=$(cd -P -- "$1" && pwd)
cd "$(dirname "$0")/../.."
feature=f18d2a50b47da7bfe95ccb5d4cc72adbb6a63937
base=394a2c0932fff320b993845deaa24c836d435a15
if git -C "$site" rev-parse --is-inside-work-tree >/dev/null 2>&1; then
    echo "站点位于 Git 仓库内，请通过该仓库管理版本。" >&2
    exit 1
fi

# A previous apply can stop after changing only the files in writable directories.
# Accept exact matches to either commit. Only back up and patch the outstanding files.
manifest=$(git diff --no-renames --name-status "$base" "$feature" -- config lib module www)
files=()
restored=0
needAdmin=0
while IFS=$'\t' read -r status file; do
    path="$site/$file"
    if [[ "$status" == A && ! -e "$path" && ! -L "$path" ]]; then
        # A file added by the feature is already restored when absent.
        restored=$((restored + 1))
    elif [[ ! -f "$path" || -L "$path" || ! -r "$path" ]]; then
        echo "站点文件缺失、不可读或为符号链接，已停止。请核对 $file" >&2
        exit 1
    elif [[ "$status" == M ]] && git cat-file blob "$base:$file" | cmp -s - "$path"; then
        restored=$((restored + 1))
    elif [[ "$status" == M || "$status" == A ]] && git cat-file blob "$feature:$file" | cmp -s - "$path"; then
        files+=("$file")
        if [[ ! -w "${path%/*}" || ! -x "${path%/*}" ]]; then needAdmin=1; fi
    else
        echo "站点文件包含其他改动，已停止。请核对 $file" >&2
        exit 1
    fi
done <<< "$manifest"
if ((restored + ${#files[@]} != 13)); then
    echo "旧提交或文件清单不可用，已停止。" >&2
    exit 1
fi
if ((restored == 13)); then
    echo "13 项均已恢复到禅道 22.7 原版，无需再次应用补丁。"
    exit 0
fi

temp=${TMPDIR:-/tmp}
work=$(mktemp -d "${temp%/}/zentao-migration.XXXXXXXX")
patch="$work/restore-22.7.patch"
git diff --no-renames --no-ext-diff --no-textconv --binary --src-prefix=a/ --dst-prefix=b/ "$feature" "$base" -- "${files[@]}" > "$patch"
# Deployments can have different executable bits. The content was checked above.
git -C "$site" -c core.fileMode=false apply --check "$patch"
tar -czf "$work/before.tar.gz" -C "$site" "${files[@]}"

printf '已恢复 %d 项，待恢复 %d 项。站点未修改。\n' "$restored" "${#files[@]}"
printf '本次备份只包含待恢复的文件。请保留首次迁移的完整备份。\n%s\n' "$work/before.tar.gz"
printf '暂停站点写入后，执行以下命令。完成后重新运行本脚本确认结果。\n'
if ((needAdmin)); then
    printf '部分目录需要管理员写权限，请由站点管理员执行。\n'
    printf 'sudo '
fi
printf 'git -C %q -c core.fileMode=false apply %q\n' "$site" "$patch"
