"""Rule-based walkthrough of the Nawl design with 100 fictional home businesses.
Each business gets a category, a city and 1-3 needs. Each need is checked against what the screens support today.
Weights below are assumptions, not market data."""
import random, csv, collections, json
random.seed(20261222)

CATS = [("food","أكل وحلويات",30),("frozen","ولائم مجمّدة",6),("embroidery","تطريز",10),("abaya","عبايات",10),
        ("perfume","عطور وبخور",9),("crafts","فخار وحرف يدوية",8),("kids","ملابس أطفال",6),("dates","تمور وقهوة",7),
        ("cosmetics","صابون ومستحضرات عناية",5),("services","خدمات منزلية (حناء، تفصيل، ضيافة)",5),("digital","منتجات رقمية (باترونات، كتب وصفات)",4)]
CITIES = [("الرياض",28,True),("جدة",18,True),("الدمام والخبر",12,True),("بريدة",6,True),("مكة المكرمة",8,False),("المدينة المنورة",7,False),
          ("أبها",5,False),("تبوك",4,False),("الأحساء",6,False),("حائل",3,False),("جازان",3,False)]

# need -> (status, why, where) ; status: pass | limit | gap | blocked
NEEDS = {
 "variants":   ("pass","Product options with own price and stock","VProduct"),
 "custom":     ("pass","Custom request + offer card + normal checkout","Chat, CustomRequest, VOffer"),
 "chilled":    ("limit","Allowed only for buyers in the family's city (ADR 0015)","VProduct parcel type"),
 "liquid":     ("pass","Parcel type 'liquids' with packing rules","VProduct"),
 "fragile":    ("pass","Parcel type 'fragile', shown to buyer","VProduct"),
 "long_prep":  ("pass","Preparation list to 14 days (build note); longer through a custom offer","VProduct, VOffer"),
 "b2b_invoice":("limit","Tax invoice only if the family adds a VAT number; receipt otherwise, shown before payment","Checkout, VSettings"),
 "helper":     ("limit","Helper accounts designed but P2 (after launch)","VSettings"),
 "relative_bank":("pass","First-degree relative with proof and manual check","VReg3"),
 "vacation":   ("pass","Vacation mode with return date","VSettings"),
 "capacity":   ("pass","'Available this week' quantity","VProduct"),
 "reviews":    ("pass","Reviews with family reply","Product, VReviews"),
 "gift":       ("pass","Gift card message, hide prices","Checkout"),
 "personalise":("limit","Only through a custom request in chat; no name field on the product","Product"),
 "pickup":     ("gap","No 'pick up from my home' delivery option","Cart, Checkout, VSettings"),
 "cod":        ("gap","No cash on delivery; the guarantee relies on prepayment","Checkout"),
 "bnpl":       ("gap","No instalments (e.g. Tabby, Tamara)","Checkout"),
 "subscription":("gap","No repeat order (weekly bread, lunch boxes); buyer reorders by hand","Orders"),
 "preorder":   ("gap","No pre-order window for seasons (Ramadan, Eid) with a ship-from date","VProduct, Product"),
 "tiered":     ("gap","No quantity discount (e.g. 10+ boxes)","VProduct options"),
 "heavy":      ("gap","Shipping is a flat price per city; no weight or size tiers for heavy items","VSettings shipping"),
 "voice":      ("gap","No voice notes in chat for owners who prefer speaking to typing","Chat, VChat"),
 "notify_me":  ("gap","No 'tell me when it's back' on sold-out products","Product"),
 "english":    ("limit","English version is an open decision","All"),
 "gcc_buyers": ("limit","One install per country (ADR 0011); buyers abroad cannot order from the KSA store","Architecture"),
 "multi_city": ("gap","A store has one city; a family producing in two cities cannot ship from both","Register, VSettings"),
}
CAT_NEEDS = {
 "food":["custom","variants","capacity","gift","preorder","subscription","pickup","b2b_invoice","tiered","long_prep","personalise","notify_me","voice","cod"],
 "frozen":["chilled","pickup","subscription","capacity","cod"],
 "embroidery":["custom","long_prep","personalise","variants","gift","voice","english","helper"],
 "abaya":["variants","custom","long_prep","bnpl","english","gcc_buyers","notify_me"],
 "perfume":["liquid","variants","gift","b2b_invoice","bnpl","gcc_buyers"],
 "crafts":["fragile","heavy","custom","long_prep","english","gift"],
 "kids":["variants","personalise","gift","notify_me","bnpl"],
 "dates":["b2b_invoice","tiered","gift","variants","preorder","gcc_buyers","multi_city"],
 "cosmetics":[], "services":[], "digital":[],
}
SITUATIONS = ["relative_bank","helper","vacation","voice","cod","reviews","multi_city"]
FIRST = ["أم","بيت","مطبخ","لمسات","ركن","دار","سفرة","حرفة","خيرات","روائح"]
LAST = ["فهد","سلمى","نورة","سعد","الجوهرة","ريم","هند","منيرة","عبير","لطيفة","مها","حصة","الهنوف","أسماء","وعد","غادة"]

def wpick(items, wi):
    return random.choices(items, weights=[x[wi] for x in items])[0]

rows = []
for n in range(1, 101):
    cat = wpick(CATS, 2); city = wpick(CITIES, 1)
    name = f"{random.choice(FIRST)} {random.choice(LAST)}"
    res = []
    if not city[2]:
        res.append(("city","blocked","City outside the launch cities: joins the waiting list","Register"))
    if cat[0] in ("cosmetics",):
        res.append(("licence","blocked","Product needs a licence; not accepted at launch (restricted list)","Register, ATaxonomy"))
    elif cat[0] == "services":
        res.append(("services","gap","Nawl sells products only; no bookings, visits or time slots","Whole product"))
    elif cat[0] == "digital":
        res.append(("digital","gap","No digital downloads; every product is shipped","VProduct, Checkout"))
    else:
        needs = random.sample(CAT_NEEDS[cat[0]], k=min(len(CAT_NEEDS[cat[0]]), random.choice([1,2,2,3])))
        if random.random() < 0.35:
            s = random.choice(SITUATIONS)
            if s not in needs: needs.append(s)
        for nd in needs:
            st, why, where = NEEDS[nd]
            if nd == "chilled" and not city[2]: st = "blocked"
            res.append((nd, st, why, where))
    worst = max(res, key=lambda r: ["pass","limit","gap","blocked"].index(r[1]))[1]
    rows.append({"id": n, "name": name, "category": cat[1], "city": city[0], "launch_city": city[2],
                 "needs": ";".join(r[0] for r in res), "result": worst,
                 "details": " | ".join(f"{r[0]}: {r[1]}" for r in res)})
    rows[-1]["_res"] = res

with open("docs/simulated-test-100.csv", "w", newline="", encoding="utf-8") as f:
    w = csv.DictWriter(f, fieldnames=["id","name","category","city","launch_city","needs","result","details"])
    w.writeheader()
    for r in rows: w.writerow({k: v for k, v in r.items() if k != "_res"})

overall = collections.Counter(r["result"] for r in rows)
needc = collections.defaultdict(lambda: [0, None, None, None])
for r in rows:
    for nd, st, why, where in r["_res"]:
        needc[nd][0] += 1; needc[nd][1:] = [st, why, where]
bycat = collections.defaultdict(collections.Counter)
for r in rows: bycat[r["category"]][r["result"]] += 1
pass
print(overall); print(sum(r["launch_city"] for r in rows), "in launch cities")
for k, v in sorted(needc.items(), key=lambda x: -x[1][0]): print(k, v[0], v[1])
