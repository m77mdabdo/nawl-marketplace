"""Design consistency checks run after every task. Usage:
python3 scripts/check_design.py <path-to-canvas-project-folder>
Exit code 1 if any check fails."""
import re, sys, glob, os
proj = sys.argv[1] if len(sys.argv) > 1 else "design/canvas-project"
screens = {os.path.basename(f): open(f, encoding="utf-8").read() for f in glob.glob(os.path.join(proj, "*.dc.html"))}
docs = {f: open(f, encoding="utf-8").read() for f in glob.glob("docs/**/*.md", recursive=True)}
results = []
def check(name, ok, detail=""):
    results.append(ok); print(f"{'PASS' if ok else 'FAIL'}  {name}" + (f" — {detail}" if detail and not ok else ""))

# T1 commission
ph = [f for f, s in screens.items() if re.search(r"\[(نسبة العمولة|المبلغ|الصافي|صافي الربح|عدد الأيام)\]", s)]
check("T1 no commission placeholders in screens", not ph, ph)
check("T1 ADR 0017 exists", os.path.exists("docs/architecture/adr/0017-commission-fifteen-percent.md"))
# T2 food documents
food = docs.get("docs/compliance/food-safety-by-country.md", "")
missing = [c for c in ["Saudi Arabia", "UAE", "Kuwait", "Qatar", "Bahrain", "Oman", "Egypt"] if f"| {c} |" not in food]
check("T2 food documents cover KSA, GCC and Egypt", not missing, missing)
check("T2 no food-document placeholder in screens", not [f for f, s in screens.items() if "[مستند سلامة الغذاء]" in s])
check("T2 registration names the health certificate", "الشهادة الصحية" in screens.get("Register.dc.html", ""))
check("T2 Country config has food_documents", "'food_documents'" in docs.get("docs/architecture/multi-country.md", ""))
# T3 Tabby and Tamara
check("T3 no instalment placeholders", not [f for f, s in screens.items() if "[مزود التقسيط]" in s or "[Tabby أو Tamara]" in s])
for f in ["Checkout.dc.html", "DCheckout.dc.html", "Product.dc.html", "DProduct.dc.html", "APayments.dc.html"]:
    s = screens.get(f, ""); check(f"T3 {f} shows Tabby and Tamara", ("تابي" in s or "tabby" in s) and ("تمارا" in s or "tamara" in s))
check("T3 integrations doc names both", "Tabby and Tamara" in docs.get("docs/architecture/integrations.md", ""))
# T7 seasonal dates: Gregorian and Hijri must agree (Umm al-Qura)
try:
    from hijridate import Gregorian
    AR = str.maketrans("٠١٢٣٤٥٦٧٨٩", "0123456789")
    MONTHS = {"يناير": 1, "فبراير": 2, "مارس": 3, "أبريل": 4, "مايو": 5, "يونيو": 6, "يوليو": 7, "أغسطس": 8, "سبتمبر": 9, "أكتوبر": 10, "نوفمبر": 11, "ديسمبر": 12}
    HM = {"رمضان": 9, "شوال": 10, "ذو الحجة": 12}
    pairs = [(f, m) for f, s in screens.items() for m in re.finditer(r"([٠-٩]+) (يناير|فبراير|مارس|أبريل|مايو|يونيو|يوليو|أغسطس|سبتمبر|أكتوبر|نوفمبر|ديسمبر) · ([٠-٩]+) (رمضان|شوال|ذو الحجة)", s)]
    wrong = [f"{f}: {m.group(0)}" for f, m in pairs if (lambda h: (h.month, h.day) != (HM[m.group(4)], int(m.group(3).translate(AR))))(Gregorian(2027, MONTHS[m.group(2)], int(m.group(1).translate(AR))).to_hijri())]
    check(f"T7 Gregorian/Hijri date pairs agree ({len(pairs)} found)", bool(pairs) and not wrong, wrong)
except ImportError:
    check("T7 hijridate installed (pip install hijridate)", False)
# links between screens (all tasks)
broken = {f: [h for h in re.findall(r'href="([^"#]+\.dc\.html)"', s) if h not in screens] for f, s in screens.items()}
broken = {k: v for k, v in broken.items() if v}
check("All screen links resolve", not broken, broken)
check("No template holes in copy", not [f for f, s in screens.items() if "{{" in s])
sys.exit(0 if all(results) else 1)
