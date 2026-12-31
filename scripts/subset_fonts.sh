#!/bin/bash
# Rebuild the theme's fonts with only the OpenType features Arabic shaping and kerning need,
# so the home page stays inside the 110 KB font budget:
# - IBM Plex Sans Arabic (text): one WOFF2 per weight with Arabic, Arabic-Indic digits, basic Latin and punctuation.
# - Noto Naskh Arabic Bold (headings): Arabic letters and digits only; Latin in headings falls back to Plex.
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
npm pack @fontsource/noto-naskh-arabic@6.0.1 --silent >/dev/null
mkdir naskh && tar xzf fontsource-noto-naskh-arabic-6.0.1.tgz -C naskh
pyftsubset naskh/package/files/noto-naskh-arabic-arabic-700-normal.woff2 \
  --unicodes="U+0020,U+00A0,U+060C,U+061B,U+061F,U+0621-065F,U+0660-066D,U+0670,U+067E,U+0686,U+06A4,U+06AF,U+06CC,U+06F0-06F9,U+200C-200F" \
  --layout-features="$FEATURES" --flavor=woff2 --output-file="$OUT/noto-naskh-arabic-700.woff2"
cp naskh/package/LICENSE "$OUT/LICENSE-noto-naskh-arabic.txt"
ls -la "$OUT"
