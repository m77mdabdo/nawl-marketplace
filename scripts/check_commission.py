"""Checks the commission examples in ADR 0017 and in the screens: 15% of products, VAT 15% on the commission,
half-up rounding to the halala in integer minor units. Usage: python3 scripts/check_commission.py"""
RATE_BP, VAT_BP = 1500, 1500  # basis points
def split(products_minor, shipping_minor=0, platform_vat_registered=True):
    commission = (products_minor * RATE_BP + 5000) // 10000
    vat = (commission * VAT_BP + 5000) // 10000 if platform_vat_registered else 0
    return commission, vat, products_minor + shipping_minor - commission - vat
CASES = [("Join calculator", 300000, 0, 248250), ("Order 10248", 19000, 2000, 17722),
         ("Custom offer", 22000, 0, 18205), ("Monthly report", 342000, 0, 283005)]
ADMIN = (4608000, 691200, 103680)  # admin finance screen: products, commission, VAT
fail = 0
for name, p, s, expected in CASES:
    c, v, net = split(p, s)
    ok = net == expected and c + v + net == p + s
    fail += not ok
    print(f"{'PASS' if ok else 'FAIL'}  {name}: commission {c/100:.2f}, VAT {v/100:.2f}, family {net/100:.2f}")
c, v, _ = split(ADMIN[0]); ok = (c, v) == ADMIN[1:]; fail += not ok
print(f"{'PASS' if ok else 'FAIL'}  Admin finance: commission {c/100:.2f}, VAT {v/100:.2f}")
# Nawl not VAT-registered (admin switch off): commission only, ADR 0017
for name, p, s_, expected in [("100 SAR sale, not registered", 10000, 0, 8500), ("Order 10248, not registered", 19000, 2000, 18150)]:
    c, v, net = split(p, s_, platform_vat_registered=False)
    ok = net == expected and v == 0 and c + net == p + s_
    fail += not ok
    print(f"{'PASS' if ok else 'FAIL'}  {name}: commission {c/100:.2f}, VAT {v/100:.2f}, family {net/100:.2f}")
c, v, net = split(10000); ok = net == 8275; fail += not ok
print(f"{'PASS' if ok else 'FAIL'}  100 SAR sale, registered: family {net/100:.2f}")
raise SystemExit(1 if fail else 0)
