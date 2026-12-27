#!/bin/bash
# Makes the two ZIP files that are uploaded to WordPress.
set -e
cd "$(dirname "$0")/.."
zip -qr -FS shan-clicks-theme.zip shan-clicks-theme
zip -qr -FS shan-clicks-core.zip shan-clicks-core
ls -la ./*.zip
