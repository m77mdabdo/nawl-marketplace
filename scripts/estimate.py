"""Effort and cost estimate for the Nawl build backlog. Hours are one experienced WordPress developer,
including tests for each task. Rates are assumptions taken from public Saudi market figures (see docs/estimate.md).
Usage: python3 scripts/estimate.py"""
H = {1:16,2:24,3:12,4:40,5:32,6:24,7:48,8:24,9:40,10:40,11:40,12:32,13:32,14:20,15:32,16:16,17:24,18:48,19:16,20:40,
     21:48,22:32,23:16,24:32,25:24,26:16,27:12,28:16,29:24,30:16,31:8,32:40,33:24,34:12,35:40,36:40,37:48,38:16,39:48,
     40:40,41:64,42:24,43:56,44:32,45:24,46:16}
LAUNCH = [1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,24,25,27,28,29,30,31,32,33,34,35,42]
# Release 1 = pilot in Riyadh with invited families: the launch version without reviews (14), SEO (17), PWA (25) and custom orders (35)
PILOT_DEFER = [14,17,25,35]
PRIO = {**{k:"P0" for k in [1,2,3,4,5,6,7,8,9,10,11,18,20,22,27,29,30]}, **{k:"P2" for k in [23,26,41,44]}}
NEW_THIS_ROUND = [35,36,37,38,39,40,41,42,43,44,45,46]
CONTINGENCY = 0.20
RATES = {"Employee cost (Riyadh average, ~75 SAR/h)": 75, "Saudi agency median (~$37/h, ~140 SAR/h)": 140, "Senior freelancer (~$50/h, ~190 SAR/h)": 190}
HOURS_PER_WEEK = 30  # focused build hours per developer per week
def summary():
    base = sum(H.values()); total = round(base * (1 + CONTINGENCY))
    by = {}
    for k, h in H.items(): by[PRIO.get(k, "P1")] = by.get(PRIO.get(k, "P1"), 0) + h
    new = sum(H[k] for k in NEW_THIS_ROUND)
    return base, total, by, new
if __name__ == "__main__":
    base, total, by, new = summary()
    print(f"tasks {len(H)}, base hours {base}, with {int(CONTINGENCY*100)}% contingency {total}")
    print("by priority", by, "| from the review and simulations (tasks 35-46):", new, "h")
    for name, r in RATES.items(): print(f"{name}: {total*r:,.0f} SAR")
    for devs in (1, 2): print(f"{devs} developer(s): {total/(HOURS_PER_WEEK*devs):.1f} weeks")
    assert all(1 <= k <= 46 for k in H) and len(H) == 46
