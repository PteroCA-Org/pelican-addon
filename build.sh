#!/usr/bin/env bash
# Builds the two release files in dist/: the plugin archive and the update feed Pelican reads.
set -euo pipefail
cd "$(dirname "$0")"

version=$(sed -n 's/^ *"version": "\(.*\)",$/\1/p' plugin.json)
url="https://github.com/PteroCA-Org/pelican-addon/releases/download/v$version/pteroca.zip"

rm -rf dist && mkdir dist
git archive --format=zip --prefix=pteroca/ -o dist/pteroca.zip HEAD plugin.json config src LICENSE.md README.md
sha256=$(sha256sum dist/pteroca.zip | cut -d' ' -f1)
cat > dist/update.json <<EOF
{
    "*": {
        "version": "$version",
        "download_url": "$url",
        "sha256": "$sha256"
    }
}
EOF
echo "Version $version: dist/pteroca.zip, dist/update.json"
