"""Task-based audit of the family dashboard and the admin dashboard.
Each task names the screen that must exist and words that must appear on it, and the screen must be reachable
from the dashboard home within 3 clicks. Usage: python3 scripts/audit_dashboards.py <canvas-project-folder>"""
import re, sys, glob, os
from collections import deque
proj = sys.argv[1]
S = {os.path.basename(f)[:-8]: open(f, encoding="utf-8").read() for f in glob.glob(os.path.join(proj, "*.dc.html"))}
G = {k: {h[:-8] for h in re.findall(r'href="([^"#]+)\.dc\.html"', v) and [x + ".dc.html" for x in re.findall(r'href="([^"#]+)\.dc\.html"', v)]} for k, v in S.items()}
def dist(a, b):
    q, seen = deque([(a, 0)]), {a}
    while q:
        n, d = q.popleft()
        if n == b: return d
        for m in G.get(n, ()):
            if m not in seen: seen.add(m); q.append((m, d + 1))
    return None
FAMILY = [("See today's orders", "VHome", ["طلبات اليوم"]), ("Prepare and ship an order", "VOrder", ["تم الشحن"]),
 ("Print packing slip and food label", "VPrint", ["ملصق"]), ("Add or edit a product", "VProduct", ["إرسال للمراجعة"]),
 ("Add many products", "VBulk", ["القالب"]), ("Answer a custom request", "VOffer", ["أرسلي العرض"]),
 ("Reply to messages", "VMessages", []), ("Reply to reviews", "VReviews", []), ("Handle cancellations", "VCancels", []),
 ("Answer a dispute", "VDispute", []), ("See balance and request payout", "Wallet", ["اطلبي سحبًا"]),
 ("Download commission tax invoices and statement", "VInvoices", ["فاتورة"]), ("See sales reports", "VReports", []),
 ("Edit store profile and story", "VStoreProfile", ["قصة"]), ("Track document expiry", "VInvoices", ["الشهادة الصحية"]),
 ("Create discount codes", "VCoupons", []), ("Vacation mode", "VSettings", ["وضع الإجازة"]), ("Change bank account", "VBank", [])]
ADMIN = [("KPIs and what needs attention", "ADashboard", ["يحتاج انتباهك"]), ("Approve families", "AApplications", []),
 ("Manage families and suspend", "AFamilies", ["إيقاف"]), ("Review products", "AProducts", []), ("Orders and refunds", "AOrders", []),
 ("Disputes", "ADisputes", []), ("Chat reports", "AChatReports", []), ("Payouts", "APayouts", []),
 ("Finance: reconciliation with gateway, Tabby, Tamara and VAT export", "AFinance", ["تابي", "تمارا", "الضريبة"]),
 ("Buyers and data requests (PDPL)", "ABuyers", ["طلبات البيانات"]), ("Nawl campaigns and coupons", "ACampaigns", ["حملة"]),
 ("Support inbox", "ASupport", ["تذكرة"]), ("Categories, cities and waiting list", "ATaxonomy", ["قائمة الانتظار"]),
 ("Banners", "ABanners", []), ("Payment gateway and BNPL", "APayments", ["تابي"]), ("Webhook log", "AWebhooks", []),
 ("Notification templates", "ATemplates", []), ("Users and roles", "ARoles", []), ("Audit log", "AAudit", []),
 ("Document expiry across families", "AFamilies", ["تنتهي"]), ("SEO settings", "ASeo", ["خريطة الموقع"]), ("Ads and tracking settings", "AMarketing", ["بكسل"])]
fails = 0
for title, home, tasks in [("Family dashboard", "VHome", FAMILY), ("Admin dashboard", "ADashboard", ADMIN)]:
    print(f"## {title}")
    for name, screen, words in tasks:
        exists = screen in S
        missing = [w for w in words if exists and w not in S[screen]]
        d = dist(home, screen) if exists else None
        ok = exists and not missing and d is not None and d <= 3
        fails += not ok
        why = "no screen" if not exists else (f"missing words {missing}" if missing else (f"not reachable" if d is None else (f"{d} clicks" if d > 3 else "")))
        print(f"{'PASS' if ok else 'FAIL'}  {name} ({screen}{', ' + str(d) + ' clicks' if ok else ''}) {why}")
print(f"\n{fails} failing")
sys.exit(1 if fails else 0)
