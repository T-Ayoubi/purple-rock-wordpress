#!/bin/sh
# Builds the theme and packs the installable ZIP files into dist/.
set -e
cd "$(dirname "$0")"
root=$PWD
rm -rf dist && mkdir dist

(cd wp-content/themes/purplerock && npm run --silent build)
(cd wp-content/themes && zip -rqX "$root/dist/purplerock.zip" purplerock -x '*/node_modules/*' '*.DS_Store')

for plugin in purplerock-core purplerock-demo; do
	(cd wp-content/plugins && zip -rqX "$root/dist/$plugin.zip" "$plugin" -x '*.DS_Store')
done

ls -lh dist
