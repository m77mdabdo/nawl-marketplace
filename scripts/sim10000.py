"""Rule-based walkthrough of the Nawl design with 1,000 fictional home businesses, run after ADR 0015 and 0016 and the round-1 fixes (coupons, bulk upload, dispute video, courier refusal, e-invoice retry).
Each business gets a category, a city, 1-3 product needs, 0-2 account situations and 1-3 integration events
(an external service failing or behaving differently). Every item is checked against what the screens and
docs support. Weights are assumptions, not market data. Usage: python3 scripts/sim1000.py"""
import random, csv, collections, json, sys
ROUND = int(sys.argv[1]) if len(sys.argv) > 1 else 2
random.seed(20261223)

CATS = [("food","أكل وحلويات",30),("frozen","ولائم مجمّدة",6),("embroidery","تطريز",10),("abaya","عبايات",10),
        ("perfume","عطور وبخور",9),("crafts","فخار وحرف يدوية",8),("kids","ملابس أطفال",6),("dates","تمور وقهوة",7),
        ("cosmetics","صابون ومستحضرات عناية",5),("services","خدمات منزلية",5),("digital","منتجات رقمية",4)]
CITIES = [("الرياض",28,True),("جدة",18,True),("الدمام والخبر",12,True),("بريدة",6,True),("مكة المكرمة",8,False),("المدينة المنورة",7,False),
          ("أبها",5,False),("تبوك",4,False),("الأحساء",6,False),("حائل",3,False),("جازان",3,False)]
P, L, G, B = "pass", "limit", "gap", "blocked"
NEEDS = {
 "variants":(P,"Product options","VProduct"), "custom":(P,"Custom request and offer","Chat, VOffer"),
 "chilled":(L,"Same city only (ADR 0015)","VProduct"), "liquid":(P,"Liquids parcel type","VProduct"),
 "fragile":(P,"Fragile parcel type","VProduct"), "long_prep":(P,"Up to 14 days, longer by offer","VProduct, VOffer"),
 "b2b_invoice":(L,"Tax invoice only from VAT-registered families","Checkout"), "gift":(P,"Gift message, hidden prices","Checkout"),
 "personalise":(L,"Through a custom request only","Chat"), "capacity":(P,"Weekly quantity","VProduct"),
 "notify_me":(P,"Sold out + notify me (ADR 0016)","ProductSoldOut"), "preorder":(P,"Pre-order window (ADR 0016)","ProductPreorder"),
 "subscription":(L,"Weekly reminder, no automatic charge (ADR 0016)","RepeatOrder"), "tiered":(P,"Quantity price tiers","VProduct"),
 "pickup":(P,"Pickup point, exact place after payment","Checkout, VSettings"), "heavy":(P,"Shipping by size","VSettings"),
 "bnpl":(P,"Instalments through one BNPL provider","Checkout, APayments"), "cod":(L,"No cash on delivery by decision","Checkout"),
 "voice":(P,"Voice notes with auto text","Chat, VChat"), "english":(L,"Arabic only at launch (ADR 0016)","All"),
 "gcc_buyers":(L,"One install per country (ADR 0011)","Architecture"), "multi_city":(L,"One city per store at launch","VSettings"),
 "coupon":(P,"Family discount codes; cart code field","VCoupons, Cart"), "bulk_upload":(P,"Excel template upload with row errors","VBulk"),
 "dispute_video":(P,"Photo or 30-second video","ReportProblem"), "accessibility":(P,"AA contrast, labels, focus (test with a screen reader)","States"),
 "food_documents":(P,"Health certificate and productive-family registration (ADR 0018)","Register, AApplications"),
 "food_label":(P,"Printed label with ingredients, allergens, dates, licence number","VPrint"),
 "commission_invoice":(P,"Monthly commission tax invoice and statement","VInvoices"),
 "store_story":(P,"Store profile and story","VStoreProfile"),
 "tamara_or_tabby":(P,"Both Tabby and Tamara (ADR 0019)","Checkout"),
 "seasonal_preorder_dates":((G,"Eid pre-order example showed dates after Eid","ProductPreorder") if ROUND == 1 else (P,"Dates checked against the Umm al-Qura calendar, Hijri shown","ProductPreorder")),
 "deposit":((G,"No way to take a deposit for large custom orders","VOffer") if ROUND == 1 else (L,"No split deposit; full prepayment or Tabby/Tamara instalments (ADR 0020)","VOffer")),
 "wholesale":((G,"No path for shops buying in bulk on credit","—") if ROUND == 1 else (L,"Out of scope at launch; bulk handled by quantity tiers and custom offers (ADR 0020)","—")),
 "link_in_bio":(P,"Store link /s/handle to share on Instagram and Snapchat","VStoreProfile"),
 "hijri_dates":((G,"Dates shown in Gregorian only","ProductPreorder") if ROUND == 1 else (P,"Seasonal dates show the Hijri date too (ADR 0020)","ProductPreorder")),
 "large_text":(P,"Layouts tested at 200% text size (build check)","States"),
}
CAT_NEEDS = {
 "food":["custom","variants","capacity","gift","preorder","subscription","pickup","b2b_invoice","tiered","long_prep","personalise","notify_me","coupon","bnpl","food_documents","food_label","seasonal_preorder_dates","deposit","hijri_dates","link_in_bio"],
 "frozen":["chilled","pickup","subscription","capacity","cod","notify_me","food_documents","food_label"],
 "embroidery":["custom","long_prep","personalise","variants","gift","english","bulk_upload","coupon","store_story","deposit","link_in_bio"],
 "abaya":["variants","custom","long_prep","bnpl","english","gcc_buyers","notify_me","bulk_upload","coupon","tamara_or_tabby","link_in_bio","wholesale"],
 "perfume":["liquid","variants","gift","b2b_invoice","bnpl","gcc_buyers","coupon","tamara_or_tabby","wholesale"],
 "crafts":["fragile","heavy","custom","long_prep","english","gift","dispute_video","deposit","store_story"],
 "kids":["variants","personalise","gift","notify_me","bnpl","bulk_upload","tamara_or_tabby"],
 "dates":["b2b_invoice","tiered","gift","variants","preorder","gcc_buyers","multi_city","coupon","food_documents","food_label","seasonal_preorder_dates","wholesale","hijri_dates"],
}
SITUATIONS = {
 "relative_bank":(P,"First-degree relative with proof","VReg3"), "helper":(L,"Helper accounts are P2","VSettings"),
 "vacation":(P,"Vacation mode","VSettings"), "commission_invoice_need":(P,"Invoices and statement","VInvoices"), "large_text_owner":(P,"Large text tested","States"), "voice_owner":(P,"Voice notes","VChat"), "accessibility_buyer":(P,"AA design; needs a screen-reader test","States"),
}
EVENTS = {
 "otp_delay":(P,"Resend by WhatsApp or voice call","IntegrationStates"), "gateway_partial":(P,"Hide failed method, keep others","IntegrationStates"),
 "webhook_delay":(P,"Payment pending screen, no double charge","PaymentPending"), "double_charge":(P,"Automatic refund of the duplicate (ADR 0005)","PaymentPending"),
 "bnpl_declined":(P,"Other methods offered, cart kept","IntegrationStates"), "bnpl_refund":(L,"Refund goes through the BNPL provider; timing is theirs","Policy"),
 "whatsapp_fail":(P,"SMS fallback for important messages","IntegrationStates"), "address_api_down":(P,"Manual address, checked later","IntegrationStates"),
 "tracking_stale":(P,"Auto-ask the family, Nawl steps in after 24 h","IntegrationStates"), "courier_rejects":(P,"Repack and resend, deliver yourself, or cancel with full refund","IntegrationStates"),
 "zatca_invoice_fail":(P,"Retry queue; payout not blocked","IntegrationStates"), "email_bounce":(P,"WhatsApp and in-app carry the message","NotifSettings"),
 "peak_traffic":(P,"Performance budget and caching (Ramadan peak)","performance-budget.md"),
}
FIRST = ["أم","بيت","مطبخ","لمسات","ركن","دار","سفرة","حرفة","خيرات","روائح","أنامل","نكهة"]
LAST = ["فهد","سلمى","نورة","سعد","الجوهرة","ريم","هند","منيرة","عبير","لطيفة","مها","حصة","الهنوف","أسماء","وعد","غادة","شهد","جود","ليان","العنود"]
ORDER = [P, L, G, B]

rows = []
for n in range(1, 10001):
    cat = random.choices(CATS, [c[2] for c in CATS])[0]; city = random.choices(CITIES, [c[1] for c in CITIES])[0]
    res = []
    if not city[2]: res.append(("city", B, "Outside launch cities: waiting list", "Register"))
    if cat[0] == "cosmetics": res.append(("licence", B, "Licensed product, not accepted at launch", "Register"))
    elif cat[0] in ("services", "digital"): res.append((cat[0], B, "Out of scope at launch (ADR 0016)", "—"))
    else:
        for nd in random.sample(CAT_NEEDS[cat[0]], k=random.choice([1, 2, 2, 3])):
            st, why, where = NEEDS[nd]
            if nd == "chilled" and not city[2]: st = B
            res.append((nd, st, why, where))
        for s in random.sample(list(SITUATIONS), k=random.choice([0, 0, 1, 1, 2])):
            res.append((s,) + SITUATIONS[s])
        for e in random.sample(list(EVENTS), k=random.choice([1, 2, 3])):
            if e.startswith("bnpl") and not any(r[0] == "bnpl" for r in res): continue
            res.append((e,) + EVENTS[e])
    worst = max(res, key=lambda r: ORDER.index(r[1]))[1]
    rows.append({"id": n, "name": f"{random.choice(FIRST)} {random.choice(LAST)}", "category": cat[1], "city": city[0],
                 "launch_city": city[2], "result": worst, "items": res})

out = sys.argv[2] if len(sys.argv) > 2 else "docs/simulated-test-10000.csv"
with open(out, "w", newline="", encoding="utf-8") as f:
    w = csv.writer(f); w.writerow(["id","name","category","city","launch_city","result","details"])
    for r in rows: w.writerow([r["id"], r["name"], r["category"], r["city"], r["launch_city"], r["result"], " | ".join(f"{i[0]}: {i[1]}" for i in r["items"])])

can = [r for r in rows if not any(i[1] == B for i in r["items"])]
nogap = [r for r in can if not any(i[1] == G for i in r["items"])]
items = collections.defaultdict(lambda: [0, None, None, None])
for r in rows:
    for k, st, why, where in r["items"]:
        items[k][0] += 1; items[k][1:] = [st, why, where]
summary = {"total": len(rows), "launch_city": sum(r["launch_city"] for r in rows), "can_sell": len(can), "can_sell_no_gap": len(nogap),
           "results": collections.Counter(r["result"] for r in rows), "items": dict(items)}
print(json.dumps(summary, ensure_ascii=False, indent=1))
