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
CANVAS = sys.argv[1] if len(sys.argv) > 1 else None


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

fails = [r for r in results if not r[1]]
for name, ok, detail in results:
    print(("PASS " if ok else "FAIL ") + name + (f"  ({detail})" if detail and not ok else ""))
print(f"\n{len(results) - len(fails)} passed, {len(fails)} failed")
sys.exit(1 if fails else 0)
