"""Cross-document consistency checks for the Nawl design phase.

Each check reads the docs as they are and fails if two documents disagree
or a decision made in one place is missing where it must be applied.
Run: python3 scripts/check_consistency.py [canvas_dir]
"""
import json
import os
import re
import sys

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
CANVAS = sys.argv[1] if len(sys.argv) > 1 else os.path.join(ROOT, "design", "canvas-project")


def read(rel):
    with open(os.path.join(ROOT, rel), encoding="utf-8") as f:
        return f.read()


results = []


def check(name, ok, detail=""):
    results.append((name, ok, detail))


# One list of third-party script domains. Every doc must agree with it.
THIRD_PARTY = {
    "checkout.tabby.sa": "Tabby",
    "cdn.tamara.co": "Tamara",
    "connect.facebook.net": "Meta",
    "sc-static.net": "Snapchat",
    "analytics.tiktok.com": "TikTok",
    "www.googletagmanager.com": "Google",
}
AD_DOMAINS = {"connect.facebook.net", "sc-static.net", "analytics.tiktok.com", "www.googletagmanager.com"}

perf = read("docs/architecture/performance-budget.md")
threat = read("docs/architecture/threat-model.md")
integ = read("docs/architecture/integrations.md")
ads = read("docs/ads.md")

# G1 performance budget
section = perf.split("## 2a.")[1].split("## 3.")[0] if "## 2a." in perf else ""
check("G1 perf budget has a third-party section", bool(section))
for d in THIRD_PARTY:
    check(f"G1 perf budget lists {d}", f"`{d}`" in section)
check("G1 perf budget no longer says 'only the payment gateway SDK'", "only the payment gateway SDK" not in perf)
for line in section.splitlines():
    if any(d in line for d in AD_DOMAINS):
        check(f"G1 ad tag gated by consent: {line.split('|')[1].strip()}", "consent" in line.lower() or "Same" in line)
check("G1 ads.md does not ask for a tag manager", "through one tag manager" not in ads)
check("G1 ad tags kept off payment pages", "never load" in section and "payment" in section)

# G2 threat model
for rid, words in {
    "V8": ["certificate", "expire"],
    "P4": ["allergen"],
    "C8": ["Tabby", "Tamara", "idempotency"],
    "W6": ["Tabby", "Tamara"],
    "N5": ["consent", "SHA-256"],
    "N6": ["Stock alerts"],
    "R7": ["noindex"],
}.items():
    m = re.search(rf"^\| {rid} \|(.*)$", threat, re.M)
    check(f"G2 threat row {rid}", bool(m) and all(w.lower() in m.group(1).lower() for w in words))
a4 = re.search(r"^\| A4 \|(.*)$", threat, re.M).group(1)
check("G2 CSP in A4 points to the fixed third-party list", "performance budget 2a" in a4)
ids = re.findall(r"^\| ([A-Z]\d+) \|", threat, re.M)
check("G2 threat ids are unique", len(ids) == len(set(ids)), str([i for i in ids if ids.count(i) > 1]))

# G3 integrations
for name in ["Meta", "Snapchat", "TikTok", "Google", "Consent manager", "Tabby", "Tamara", "Hijri"]:
    check(f"G3 integrations lists {name}", name in integ)
nums = [int(n) for n in re.findall(r"^\| (\d+) \|", integ, re.M)]
check("G3 integration rows numbered 1..n", nums == list(range(1, len(nums) + 1)), str(nums))

# G4 sitemap: every designed screen (buyer, family, admin) has a route or admin row
SITEMAP_KEY = {
    "Main": "`/`", "DHome": "`/`", "Category": "`/c/{category}`", "DCategory": "`/c/{category}`",
    "Product": "`/p/{slug}`", "DProduct": "`/p/{slug}`", "ProductSoldOut": "Sold out", "ProductPreorder": "pre-order",
    "Cart": "`/cart`", "DCart": "`/cart`", "EmptyCart": "empty cart", "Checkout": "`/checkout`", "DCheckout": "`/checkout`",
    "PayFailed": "Payment didn't go through", "PaymentPending": "`/checkout/pending/{id}`",
    "OrderPlaced": "`/checkout/order-received/{id}`", "Tracking": "per-family tracking",
    "Messages": "`/messages`", "Chat": "`/messages/{id}`", "ChatMenu": "`/messages/{id}`", "CustomRequest": "`/messages/{id}/custom`",
    "Notifications": "`/notifications`", "NotifSettings": "`/account/notifications`",
    "Login": "`/login`", "LoginPassword": "`/login/password`", "ForgotPassword": "`/login/forgot`",
    "Account": "`/account`", "DAccount": "`/account/orders`", "Orders": "`/account/orders`",
    "CancelOrder": "`/account/orders/{id}/cancel`", "RepeatOrder": "`/account/orders/{id}/repeat`",
    "WriteReview": "`/account/orders/{id}/review`", "ReportProblem": "`/account/orders/{id}/problem`",
    "DisputeCase": "`/account/orders/{id}/problem`", "Favorites": "`/account/favorites`",
    "Addresses": "`/account/addresses`", "AddAddress": "`/account/addresses/new`", "DeleteAccount": "`/account/delete`",
    "NotFound": "404", "ServerError": "server error", "Maintenance": "maintenance", "NoResults": "no search results",
    "Cookies": "cookie consent", "FamilyStore": "`/f/{slug}`", "Search": "`/search`", "Filters": "Filters:",
    "Policy": "`/terms`", "Help": "`/help`", "InstallApp": "Install sheet", "Offline": "`/offline`",
    "Welcome": "`/welcome`", "Guarantee": "`/guarantee`", "DCity": "`/{city}/{category}`",
    "Join": "`/join`", "Register": "`/vendor/register`", "VReg1": "`/vendor/register`", "VReg3": "`/vendor/register`",
    "VReg4": "`/vendor/register`", "Review": "`/vendor/register/status`", "VHome": "`/vendor`",
    "VProduct": "`/vendor/products`", "VProducts": "`/vendor/products`", "VBulk": "`/vendor/products/import`",
    "VOrder": "`/vendor/orders`", "VOrders": "`/vendor/orders`", "VCancels": "`/vendor/orders/requests`",
    "VPrint": "`/vendor/orders/{id}/print`", "VMessages": "`/vendor/messages`", "VChat": "`/vendor/messages`",
    "VOffer": "`/vendor/messages/{id}/offer`", "VReviews": "`/vendor/reviews`", "Wallet": "`/vendor/wallet`",
    "VReports": "`/vendor/reports`", "VSettings": "`/vendor/settings`", "VBank": "`/vendor/settings/bank`",
    "VDispute": "cancellation and return requests", "VCoupons": "`/vendor/coupons`",
    "VInvoices": "`/vendor/documents`", "VStoreProfile": "`/vendor/store`",
    "AApplications": "| Family applications", "AChatReports": "| Chat reports", "AWebhooks": "| Payment webhook log",
    "ADashboard": "| KPI dashboard", "AProducts": "| Product review", "ADisputes": "| Orders and disputes",
    "APayouts": "| Payouts", "ACommission": "| Commission and VAT", "ATemplates": "| Notification templates",
    "ARoles": "| Users and roles", "AAudit": "| Audit log", "AFamilies": "| Families", "AOrders": "| Orders and disputes",
    "ATaxonomy": "| Categories and launch cities", "ABanners": "| Home page banners", "APayments": "| Payment gateway settings",
    "AFinance": "| Finance and reconciliation", "ABuyers": "| Buyers and data requests", "ACampaigns": "| Campaigns and coupons",
    "ASupport": "| Support inbox", "ASeo": "| SEO", "AMarketing": "| Ads and tracking",
}
sitemap = read("docs/sitemap.md")
if CANVAS:
    boards = json.load(open(os.path.join(CANVAS, "canvas.json"), encoding="utf-8"))["boards"]
    screens = [k[:-8] for k, v in boards.items() if v["page"] in ("buyer", "vendor", "admin")]
    unmapped = [x for x in screens if x not in SITEMAP_KEY]
    check("G4 every screen has a sitemap key", not unmapped, str(unmapped))
    missing = [x for x in screens if x in SITEMAP_KEY and SITEMAP_KEY[x].lower() not in sitemap.lower()]
    check(f"G4 all {len(screens)} screens are on the sitemap", not missing, str(missing))
else:
    check("G4 canvas folder given", False, "pass the canvas project folder")

# G5 data model and G6 API: every new feature has its storage and its endpoint
sd = read("docs/system-design.md")
for t in ["stock_alerts", "repeat_reminders", "consents", "event_outbox", "data_requests", "expires_at", "_nawl_allergens", "_nawl_bnpl_provider", "_nawl_price_tiers", "_nawl_preorder_until", "_nawl_utm"]:
    check(f"G5 data model has {t}", f"`{t}`" in sd or f"{t}," in sd or f" {t}" in sd)
import yaml
api = yaml.safe_load(read("docs/api/openapi.yaml"))["paths"]
for path, method in [("/vendor/documents", "post"), ("/vendor/documents/{id}/file", "get"), ("/me/stock-alerts", "get"),
                     ("/products/{id}/stock-alerts", "post"), ("/me/repeat-reminders", "get"), ("/consent", "post"),
                     ("/checkout/instalments/{provider}", "post")]:
    check(f"G6 API has {method.upper()} {path}", path in api and method in api[path])
doc_post = api.get("/vendor/documents", {}).get("post", {})
req = doc_post.get("requestBody", {}).get("content", {}).get("multipart/form-data", {}).get("schema", {}).get("required", [])
check("G6 document upload requires an expiry date", "expires_at" in req)

# G7 journeys: every flow that has an ADR has a journey, and seasonal dates are real
uj = read("docs/user-journeys.md")
for h in ["## Returns and disputes journey", "## Custom order journey", "## Food documents journey",
          "## Paying in instalments", "## Seasonal pre-order"]:
    check(f"G7 journey: {h[3:]}", h in uj)
try:
    from hijridate import Gregorian
    for (d, m, hijri) in [(28, 2, "21 Ramadan"), (4, 3, "25 Ramadan")]:
        hd = Gregorian(2027, m, d).to_hijri()
        check(f"G7 {d}/{m}/2027 is {hijri} 1448", hd.year == 1448 and hd.month == 9 and str(hd.day) == hijri.split()[0])
        check(f"G7 journey states {d} {'February' if m == 2 else 'March'} ({hijri})", f"({hijri})" in uj)
    eid = Gregorian(2027, 3, 9).to_hijri()
    check("G7 Eid al-Fitr 1448 is 9 March 2027", (eid.month, eid.day) == (10, 1))
except ImportError:
    check("G7 hijridate installed", False, "pip install hijridate")
v8 = re.search(r"^\| V8 \|(.*)$", threat, re.M).group(1)
check("G7 threat model reminder matches ADR 0018 (30 days)", "30 days" in v8 and "30 and 7" not in v8)

# G9 open decisions: every Proposed ADR points to the decision page, and the page covers it
import glob
dn = read("docs/decisions-needed.md")
for f in sorted(glob.glob(os.path.join(ROOT, "docs/architecture/adr/0*.md"))):
    txt = open(f, encoding="utf-8").read()
    num = os.path.basename(f)[:4]
    if "**Status:** Proposed" in txt:
        check(f"G9 ADR {num} (proposed) links decisions-needed.md", "decisions-needed.md" in txt)
        check(f"G9 decisions-needed.md covers ADR {num}", f"ADR {num}" in dn)
check("G9 Hostinger is not offered as production", "staging with fake data only" in dn)

# G8 README and CI agree with the decisions
readme = read("README.md")
check("G8 README no longer says one instalment provider", "one instalment provider" not in readme)
for w in ["Tabby", "Tamara", "15%", "ADR 0018", "decisions-needed.md", "design-checks.yml"]:
    check(f"G8 README mentions {w}", w in readme)
wf = read(".github/workflows/design-checks.yml")
for sc in sorted(os.listdir(os.path.join(ROOT, "scripts"))):
    if sc.endswith(".py") and not sc.startswith("sim"):
        check(f"G8 CI runs {sc}", f"scripts/{sc}" in wf)

# G10 phase 6 checklist: evidence exists, counts match the repo, stale text gone
cl = read("docs/checklist.md")
links = re.findall(r"\]\(([^)#\s]+)", cl)
missing = [l for l in links if not l.startswith("http") and not os.path.exists(os.path.normpath(os.path.join(ROOT, "docs", l)))]
check("G10 every checklist link exists", not missing, str(missing))
adrs = sorted(glob.glob(os.path.join(ROOT, "docs/architecture/adr/0*.md")))
proposed = [a for a in adrs if "**Status:** Proposed" in open(a, encoding="utf-8").read()]
m = re.search(r"(\d+) ADRs: (\d+) accepted, (\d+) waiting", cl)
check("G10 checklist ADR counts match the ADR files", bool(m) and (int(m.group(1)), int(m.group(3))) == (len(adrs), len(proposed)) and int(m.group(2)) == len(adrs) - len(proposed), m.group(0) if m else "no count")
m = re.search(r"REST API \((\d+) paths", cl)
check("G10 checklist API path count matches openapi.yaml", bool(m) and int(m.group(1)) == len(api), f"{m.group(1) if m else '?'} vs {len(api)}")
boards = json.load(open(os.path.join(CANVAS, "canvas.json"), encoding="utf-8"))["boards"]
check("G10 checklist screen count matches the canvas", f"{len(boards)} screens" in cl, str(len(boards)))
check("G10 every waiting ADR has a launch item", all(f"ADR {os.path.basename(a)[:4]}" in cl for a in proposed))
check("G10 system design has no stale 6-week plan", "over 6 weeks" not in sd and "Moyasar or Tap." not in sd)

# G11 senior review 2: the money path, speed and stale text stay fixed
sd = read("docs/system-design.md")
perf = read("docs/architecture/performance-budget.md")
threat = read("docs/architecture/threat-model.md")
enum = api["/vendor/orders/{id}"]["patch"]["requestBody"]["content"]["application/json"]["schema"]["properties"]["status"]["enum"]
check("G11 R2 the family API cannot complete an order", enum == ["shipped"], str(enum))
check("G11 R2 threat L5 covers self-completion", re.search(r"^\| L5 \|", threat, re.M) is not None)
check("G11 R1 ledger credits gross plus shipping", "(+gross + shipping" in sd)
check("G11 R3 disputes hold money in ledger_holds", "ledger_holds" in sd and "minus active" in sd)
check("G11 R4 every ledger write takes the vendor lock", "Ledger::append()" in sd and "Ledger::append()" in threat)
check("G11 R5 chat poll answered before WordPress loads", "muplugins_loaded" in perf and "4 vCPU" in read("docs/decisions-needed.md"))
check("G11 R6 cached pages are city-neutral", "## 2b." in perf and "S6b" in read("docs/seo.md"))
check("G11 R7 VAT on commission tied to registration", "only while Nawl is VAT-registered" in sd and "## 3. VAT" in read("docs/decisions-needed.md"))
check("G11 R8 OTP has a daily cap", "10 per day" in threat)
tok = {t["name"]: t["value"]["light"] for t in json.load(open(os.path.join(ROOT, "brand/tokens.json")))["color"]["tokens"]}
check("G11 R9 system design tokens match brand/tokens.json", all(tok[n] in sd for n in ["wool", "fuwwa", "ink", "surface"]) and "#C2552D" not in sd)
old_urls = [u for u in ["/become-a-vendor", "`/vendor-dashboard`", "/store/{slug}", "/product/{slug}", "/shop`", "/stores`"] if u in sd]
check("G11 R9 no old URLs in the system design", not old_urls, str(old_urls))
for stale in ["DECIMAL(12,2)", "MVP (6 weeks)", "transfers outside the system", "one Saudi gateway (Moyasar or Tap)"]:
    check(f"G11 R10 stale text gone: {stale}", stale not in sd)
spec = __import__("importlib.util").util.spec_from_file_location("est", os.path.join(ROOT, "scripts/estimate.py"))
est = __import__("importlib.util").util.module_from_spec(spec); spec.loader.exec_module(est)
check("G11 R11 task 24 is in the launch version", 24 in est.LAUNCH)
launch_h = round(sum(est.H[k] for k in est.LAUNCH) * 1.2)
check("G11 R11 estimate.md shows the launch hours", f"| {launch_h:,} |" in read("docs/estimate.md"), str(launch_h))
check("G11 R12 UI screens count matches the canvas", f"{len(boards)} screens" in read("docs/ui-screens.md"))

# G12 owner decisions taken with the recommended option
otp_screens = {}
for f in sorted(os.listdir(CANVAS)):
    if not f.endswith(".dc.html"):
        continue
    h = open(os.path.join(CANVAS, f), encoding="utf-8").read()
    for grp in re.findall(r'role="group" aria-label="رمز التحقق">(.*?)</div>', h, re.S):
        otp_screens[f] = len(re.findall(r"<span|<input", grp))
check("G12 every verification code has 6 boxes", otp_screens and set(otp_screens.values()) == {6}, str(otp_screens))
check("G12 no screen promises a 4-digit code", not any(re.search(r"رمز[ًا]* من ٤ أرقام", open(os.path.join(CANVAS, f), encoding="utf-8").read()) for f in os.listdir(CANVAS) if f.endswith(".dc.html")))
check("G12 threat model A1 says 6 digits", "6-digit code" in threat)
acom = open(os.path.join(CANVAS, "ACommission.dc.html"), encoding="utf-8").read()
check("G12 admin has the VAT registration switch", 'role="switch"' in acom and "مسجّلة في ضريبة القيمة المضافة" in acom)
check("G12 country config has platform_registered", "'platform_registered'" in read("docs/architecture/multi-country.md"))
check("G12 commission check covers the unregistered case", "platform_vat_registered=False" in read("scripts/check_commission.py"))
pilot = sorted(set(est.LAUNCH) - set(est.PILOT_DEFER))
check("G12 pilot keeps every P0 task", all(k in pilot for k, v in est.PRIO.items() if v == "P0"))
ph = round(sum(est.H[k] for k in pilot) * 1.2)
check("G12 estimate shows the pilot hours", f"| {len(pilot)} | {sum(est.H[k] for k in pilot):,} | {ph:,} |" in read("docs/estimate.md"))
check("G12 review-2 has no open owner decision", "owner decision**" not in read("docs/review-2.md") and "Partly fixed" not in read("docs/review-2.md"))

fails = [r for r in results if not r[1]]
for name, ok, detail in results:
    print(("PASS " if ok else "FAIL ") + name + (f"  ({detail})" if detail and not ok else ""))
print(f"\n{len(results) - len(fails)} passed, {len(fails)} failed")
sys.exit(1 if fails else 0)
