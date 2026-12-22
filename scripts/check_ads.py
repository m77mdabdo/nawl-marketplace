"""Ads and tracking checks. Usage: python3 scripts/check_ads.py <canvas-project-folder>"""
import sys, os, re
proj = sys.argv[1]
doc = open("docs/ads.md", encoding="utf-8").read()
res = []
def check(n, ok, d=""):
    res.append(ok); print(f"{'PASS' if ok else 'FAIL'}  {n}" + (f" — {d}" if d and not ok else ""))
events = ["view_item", "add_to_cart", "begin_checkout", "purchase", "sign_up_family", "family_approved"]
m = open(os.path.join(proj, "AMarketing.dc.html"), encoding="utf-8").read() if os.path.exists(os.path.join(proj, "AMarketing.dc.html")) else ""
check("Admin ads screen exists", bool(m))
for e in events:
    check(f"Event {e} in spec and admin screen", f"`{e}`" in doc and e in m)
check("purchase is sent only after server confirmation", "Only after the payment is confirmed on the server" in doc)
check("Consent gates pixels", "off until the visitor turns them on" in doc)
cookies = open(os.path.join(proj, "Cookies.dc.html"), encoding="utf-8").read()
check("Cookie banner has a separate ads switch", "ملفات الإعلانات" in cookies)
check("Hashing of identifiers specified", "SHA-256" in doc)
check("UTM format specified", "utm_campaign" in doc)
check("Influencer licence rule present", "Mawthooq" in doc)
check("City landing page exists", os.path.exists(os.path.join(proj, "DCity.dc.html")))
sys.exit(0 if all(res) else 1)
