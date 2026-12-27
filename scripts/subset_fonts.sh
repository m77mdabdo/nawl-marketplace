#!/bin/bash
# Rebuild the theme's IBM Plex Sans Arabic files: one WOFF2 per weight holding Arabic,
# Arabic-Indic digits, basic Latin and punctuation, with only the OpenType features
# Arabic shaping and kerning need. Keeps the home page fonts inside the 110 KB budget.
# Needs: npm, python3, pip install fonttools brotli
set -e
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
OUT="$ROOT/themes/nawl-theme/assets/fonts"
TMP="$(mktemp -d)"
cd "$TMP"
npm pack @ibm/plex-sans-arabic@1.1.0 --silent >/dev/null
tar xzf ibm-plex-sans-arabic-1.1.0.tgz
UNICODES="U+0020-007E,U+00A0,U+00A9,U+00AB,U+00BB,U+00D7,U+00F7,U+0600-061F,U+0621-065F,U+0660-066D,U+0670,U+067E,U+0686,U+06A4,U+06AF,U+06CC,U+06F0-06F9,U+200C-200F,U+2010-2014,U+2018-201E,U+2022,U+2026,U+2066-2069,U+20AC,U+20C1,U+FD3E-FD3F,U+FDFC"
FEATURES="ccmp,locl,isol,init,medi,fina,rlig,liga,calt,curs,kern,mark,mkmk"
for pair in Regular:400 Medium:500 SemiBold:600; do
  pyftsubset "package/fonts/complete/woff2/IBMPlexSansArabic-${pair%%:*}.woff2" \
    --unicodes="$UNICODES" --layout-features="$FEATURES" --flavor=woff2 \
    --output-file="$OUT/ibm-plex-sans-arabic-${pair##*:}.woff2"
done
cp package/LICENSE.txt "$OUT/LICENSE-ibm-plex-sans-arabic.txt"
ls -la "$OUT"
