"""Build themes/nawl-theme/theme.json from brand/tokens.json (the source of truth).

Usage:
  python scripts/build_theme_json.py          write theme.json
  python scripts/build_theme_json.py --check  fail if theme.json is out of date
"""
import json
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
TOKENS = ROOT / "brand" / "tokens.json"
OUT = ROOT / "themes" / "nawl-theme" / "theme.json"
FONTS = "file:./assets/fonts/"

ARABIC_RANGE = "U+0020, U+0600-06FF, U+0750-077F, U+0870-088E, U+0890-0891, U+0897-08E1, U+08E3-08FF, U+200C-200E, U+2010-2011, U+204F, U+2E41, U+FB50-FDFF, U+FE70-FE74, U+FE76-FEFC, U+102E0-102FB, U+10E60-10E7E, U+10EC2-10EC4, U+10EFC-10EFF, U+1EE00-1EEFF"

# Type scale slugs used by the theme, mapped from token style names.
SIZE_SLUGS = {
    "caption": "caption",
    "small": "small",
    "body": "body",
    "body-lg": "body-lg",
    "h3": "heading-3",
    "h2": "heading-2",
    "h1": "heading-1",
    "display-lg": "display-lg",
    "display-xl": "display-xl",
}
# Display sizes and Naskh headings shrink on phones; the rest stay fixed so Arabic body text is never below 16 px.
FLUID = {"display-lg": {"min": "32px", "max": "40px"}, "display-xl": {"min": "36px", "max": "56px"}, "h1": {"min": "28px", "max": "36px"}, "h2": {"min": "26px", "max": "30px"}}


# IBM Plex Sans Arabic ships as one subset file per weight (Arabic, Arabic-Indic digits,
# basic Latin and punctuation), made with scripts/subset_fonts.sh, so a page loads one file per weight.
def plex_faces(weights):
    return [
        {
            "fontFamily": "IBM Plex Sans Arabic",
            "fontStyle": "normal",
            "fontWeight": str(weight),
            "fontDisplay": "swap",
            "src": [f"{FONTS}ibm-plex-sans-arabic-{weight}.woff2"],
        }
        for weight in weights
    ]


# Noto Naskh Arabic (headings) holds Arabic letters and digits only, made with scripts/subset_fonts.sh.
# Its unicode-range keeps Latin out, so English headings use IBM Plex Sans Arabic's Latin.
def naskh_faces(weights):
    return [
        {
            "fontFamily": "Noto Naskh Arabic",
            "fontStyle": "normal",
            "fontWeight": str(weight),
            "fontDisplay": "swap",
            "src": [f"{FONTS}noto-naskh-arabic-{weight}.woff2"],
            "unicodeRange": ARABIC_RANGE,
        }
        for weight in weights
    ]


def build(tokens):
    colors = [
        {"slug": t["name"], "name": t["name"].replace("-", " ").title(), "color": t["value"]["light"]}
        for t in tokens["color"]["tokens"]
    ]
    styles = {s["name"]: s for g in tokens["type"]["groups"] for s in g["styles"]}
    sizes = []
    for name, slug in SIZE_SLUGS.items():
        entry = {"slug": slug, "name": slug.replace("-", " ").title(), "size": styles[name]["fontSize"], "fluid": False}
        if name in FLUID:
            entry["fluid"] = FLUID[name]
        sizes.append(entry)
    spacing = [
        {"slug": t["name"].split("-")[1], "name": t["name"], "size": t["value"]} for t in tokens["spacing"]["tokens"]
    ]
    radius = {t["name"].replace("radius-", ""): t["value"] for t in tokens["radius"]["tokens"]}
    shadows = [
        {"slug": t["name"].replace("shadow-", ""), "name": t["name"], "shadow": t["value"]["light"]}
        for t in tokens["shadow"]["tokens"]
    ]
    c = lambda slug: f"var(--wp--preset--color--{slug})"
    fs = lambda slug: f"var(--wp--preset--font-size--{slug})"
    sp = lambda n: f"var(--wp--preset--spacing--{n})"

    return {
        "$schema": "https://schemas.wp.org/trunk/theme.json",
        "version": 3,
        "settings": {
            "appearanceTools": True,
            "useRootPaddingAwareAlignments": True,
            "layout": {"contentSize": "720px", "wideSize": "1216px"},
            "color": {
                "palette": colors,
                "defaultPalette": False,
                "defaultGradients": False,
                "defaultDuotone": False,
                "custom": False,
                "customGradient": False,
            },
            "typography": {
                "fluid": True,
                "defaultFontSizes": False,
                "customFontSize": False,
                "fontSizes": sizes,
                "fontFamilies": [
                    {
                        "slug": "sans",
                        "name": "IBM Plex Sans Arabic",
                        "fontFamily": tokens["type"]["families"]["sans"].replace('"IBM Plex Sans", ', ""),
                        "fontFace": plex_faces((400, 500, 600)),
                    },
                    {
                        "slug": "display",
                        "name": "Noto Naskh Arabic",
                        "fontFamily": tokens["type"]["families"]["display"],
                        "fontFace": naskh_faces((700,)),
                    },
                ],
            },
            "spacing": {
                "defaultSpacingSizes": False,
                "spacingSizes": spacing,
                "units": ["px", "rem", "%", "vw", "vh"],
            },
            "shadow": {"defaultPresets": False, "presets": shadows},
            "custom": {"radius": radius, "tapTarget": "44px"},
        },
        "styles": {
            "color": {"background": c("wool"), "text": c("ink")},
            "typography": {"fontFamily": "var(--wp--preset--font-family--sans)", "fontSize": fs("body"), "lineHeight": "1.75"},
            "spacing": {
                "blockGap": sp("4"),
                "padding": {"left": sp("4"), "right": sp("4"), "top": "0", "bottom": "0"},
            },
            "elements": {
                "link": {
                    "color": {"text": c("nila")},
                    "typography": {"textDecoration": "underline"},
                    ":hover": {"color": {"text": c("ink")}},
                },
                "heading": {"color": {"text": c("ink")}, "typography": {"fontWeight": "600", "lineHeight": "1.4"}},
                "h1": {"typography": {"fontFamily": "var(--wp--preset--font-family--display)", "fontSize": fs("heading-1"), "fontWeight": "700", "lineHeight": "1.5"}},
                "h2": {"typography": {"fontFamily": "var(--wp--preset--font-family--display)", "fontSize": fs("heading-2"), "fontWeight": "700", "lineHeight": "1.55"}},
                "h3": {"typography": {"fontSize": fs("heading-3")}},
                "h4": {"typography": {"fontSize": fs("body-lg")}},
                "button": {
                    "color": {"background": c("fuwwa"), "text": c("on-fuwwa")},
                    "border": {"radius": "var(--wp--custom--radius--md)"},
                    "spacing": {"padding": {"top": "10px", "bottom": "10px", "left": "20px", "right": "20px"}},
                    "typography": {"fontSize": fs("body"), "fontWeight": "500", "lineHeight": "1.5"},
                    ":hover": {"color": {"background": c("fuwwa-strong"), "text": c("on-fuwwa")}},
                    ":focus": {"color": {"background": c("fuwwa-strong"), "text": c("on-fuwwa")}},
                },
                "caption": {"color": {"text": c("ink-muted")}, "typography": {"fontSize": fs("small")}},
            },
            "blocks": {
                "core/search": {
                    "border": {"radius": "var(--wp--custom--radius--md)"},
                    "typography": {"fontSize": fs("body")},
                },
                "core/navigation": {"typography": {"fontSize": fs("small"), "fontWeight": "500"}},
                "core/post-title": {"typography": {"fontWeight": "700"}},
                "core/separator": {"color": {"text": c("border")}},
                "woocommerce/product-price": {"typography": {"fontSize": fs("heading-3"), "fontWeight": "600"}, "color": {"text": c("ink")}},
            },
        },
        "templateParts": [
            {"name": "header", "title": "Header", "area": "header"},
            {"name": "footer", "title": "Footer", "area": "footer"},
        ],
        "customTemplates": [],
    }


def main():
    data = json.dumps(build(json.loads(TOKENS.read_text())), ensure_ascii=False, indent="\t") + "\n"
    if "--check" in sys.argv:
        if not OUT.exists() or OUT.read_text() != data:
            print("FAIL  themes/nawl-theme/theme.json is out of date. Run: python scripts/build_theme_json.py")
            sys.exit(1)
        print("PASS  theme.json matches brand/tokens.json")
        return
    OUT.write_text(data)
    print(f"wrote {OUT.relative_to(ROOT)}")


if __name__ == "__main__":
    main()
