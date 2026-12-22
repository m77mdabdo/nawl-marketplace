"""SEO checks on the docs and the design. Usage: python3 scripts/check_seo.py <canvas-project-folder>"""
import re, sys, json, glob, os
proj = sys.argv[1]
doc = open("docs/seo.md", encoding="utf-8").read()
canvas = json.load(open(os.path.join(proj, "canvas.json"), encoding="utf-8"))
res = []
def check(n, ok, d=""):
    res.append(ok); print(f"{'PASS' if ok else 'FAIL'}  {n}" + (f" — {d}" if d and not ok else ""))
blocks = re.findall(r"```json\n(.*?)```", doc, re.S)
check("JSON-LD example present", bool(blocks))
for b in blocks:
    try:
        g = json.loads(b)["@graph"]; types = {x["@type"] for x in g}
        prod = next(x for x in g if x["@type"] == "Product")
        check("JSON-LD parses and has Product + BreadcrumbList", {"Product", "BreadcrumbList"} <= types)
        check("Offer has price, currency SAR, availability", all(k in prod["offers"] for k in ("price", "priceCurrency", "availability")) and prod["offers"]["priceCurrency"] == "SAR")
    except Exception as e:
        check("JSON-LD parses", False, str(e))
for k in ["noindex", "canonical", "301", "hreflang", "sitemap", "PreOrder", "OutOfStock", "6 products", "alt"]:
    check(f"Spec covers '{k}'", k in doc)
buyer = [k for k, b in canvas["boards"].items() if b["page"] == "buyer"]
bad_h1 = [f for f in buyer if len(re.findall(r"<h1\b", open(os.path.join(proj, f), encoding="utf-8").read())) != 1]
check("Every buyer screen has exactly one h1", not bad_h1, bad_h1)
noalt = [f for f in glob.glob(os.path.join(proj, "*.dc.html")) for t in re.findall(r"<img\b[^>]*>", open(f, encoding="utf-8").read()) if not re.search(r'alt="[^"]+"', t) and 'alt=""' not in t]
check("Every image has alt text", not noalt, noalt[:3])
check("City landing page designed", os.path.exists(os.path.join(proj, "DCity.dc.html")))
check("Admin SEO screen designed", os.path.exists(os.path.join(proj, "ASeo.dc.html")))
sys.exit(0 if all(res) else 1)
