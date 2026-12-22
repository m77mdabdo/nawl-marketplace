# Food-safety documents for home food sellers, by country

What Nawl asks a family for before it can publish **food** products, country by country. Rules change and differ by city; each row says who issues the document so it can be checked with that authority before the country launches. This is research for product design, **not legal advice**. Last checked: 2026-12-22.

## What Nawl requires (all countries)

1. The country's home-business or productive-family registration with a food activity.
2. A valid **health certificate** for every person who prepares the food (the certificate's expiry date is stored; food products are hidden on that day).
3. Any **food permit** the country requires for home kitchens (only where it exists; some need a kitchen inspection).
4. A **label** on every food product: ingredients, allergens, production date, shelf life and the family's licence number. Nawl prints this label from the product form.

## By country

| Country | Home registration | Health and food documents | Food authority | Notes for Nawl | Wave |
|---|---|---|---|---|---|
| Saudi Arabia | Productive family certificate (HRSD / Social Development Bank) or freelance document with a food activity; a municipal home-business licence through Balady where the city requires it | Health certificate for everyone who prepares food; labels with ingredients, production and expiry dates | Municipality (Balady) for the licence and health certificate; SFDA technical rules for food | Required at launch. Check the city's Balady rules; some home licences involve a site inspection | 1 |
| UAE | Emirate-level: Dubai home licence through DET (Intelaq, reported for nationals only); Abu Dhabi Tajer licence through TAMM | Dubai Municipality food permit (home kitchen inspected); in Abu Dhabi, ADAFSA approval and inspection; food hygiene training | Dubai Municipality; ADAFSA (Abu Dhabi); Sharjah Municipality | No single federal licence; configure per emirate. Expat eligibility differs | 2 |
| Kuwait | Commercial or home licence from the Ministry of Commerce | Health licence for a food establishment from PAFN (temporary licences exist for seasonal stalls); municipality approval number needed | Public Authority for Food and Nutrition (PAFN) | Confirm whether a home kitchen can hold a PAFN health licence before wave 2 | 2 |
| Qatar | Home business licence from the Ministry of Commerce and Industry (fee reported as QAR 1,020 a year) | For food activities: the licensee's health certificate and civil defence requirements; Ministry of Public Health may inspect | Ministry of Public Health | Home licence includes cooking among allowed activities | 2 |
| Bahrain | Productive home registration (Ministry of Social Development) or Sijili (nationals only) | Ministry of Health health requirements; food handler health card and kitchen inspection | Ministry of Health, Public Health Directorate | Productive-home activities follow Resolution 19 of 2011 and Ministry of Health rules | 2 |
| Oman | Home-based registration through Invest Easy (House Trade Business, Omani citizens only) | Health certificate and food-safety training; municipal health requirements | Municipality (for example Muscat Municipality) and Ministry of Health | Food activities must meet public-health requirements before approval | 2 |
| Egypt | Micro-enterprise registration (Law 152 of 2020 covers micro projects) | National Food Safety Authority (NFSA) licensing applies to food establishments; personal health certificate from a local health office | National Food Safety Authority (NFSA) | No home-kitchen route found yet; treat as wave 3 and get legal advice | 3 |

## How it is built

- `Country` configuration gets `food_documents`: a list of document types, each with `label`, `issuer`, `has_expiry`, `per_person` and `required_for` (categories).
- Registration shows the list for the family's country and category; the admin applications screen checks each item; expiry dates drive reminders (30 days before) and automatic hiding of food products on expiry.
- The product form prints a label with the licence number and dates.

## Sources

Re-check each with the authority before launch in that country.

- Saudi Arabia: [Balady restaurant requirements (SFDA rules referenced)](https://balady.gov.sa/sites/default/files/2026-07/ashtratat%20almta%60m%20(English%20Version)_0.pdf), [Al-Watan: health certificate for food productive families](https://www.alwatan.com.sa/article/299711), [Al-Madina: municipal rules](https://www.al-madina.com/article/712704), [productive-family certificate guide](https://rukn-services.com/%D8%AA%D8%B1%D8%AE%D9%8A%D8%B5-%D9%85%D8%B4%D8%B1%D9%88%D8%B9-%D8%A7%D9%84%D8%B7%D8%A8%D8%AE-%D8%A7%D9%84%D9%85%D9%86%D8%B2%D9%84%D9%8A/), [home cooking checklist](https://store.halaqmap.com/need/how-to-start-home-cooking), [home business overview](https://aboutfinancials.com/how-to-start-a-home-business-in-saudi-arabia.html)
- UAE: [DIAC: homemade food licence by emirate](https://www.diac.ae/blog/homemade-food-license-uae/), [MakeMyRestaurant](https://makemyrestaurant.com/home-based-food-business-uae/), [Kayrouz & Associates](https://www.kayrouzandassociates.com/insights/uae-food-business-compliance-and-licensing-requirements)
- Kuwait: [PAFN temporary health licence](https://www.pafn.gov.kw/ar/IssueLicense/TemporarylIssueLicense), [PAFN procedures](https://www.pafn.gov.kw/ar/ProceduresManual)
- Qatar: [Marhaba](https://marhaba.qa/lower-fees-easier-procedures-and-more-categories-for-home-businesses/), [Qatar Living](https://www.qatarliving.com/en/article/want-start-business-home-qatar-living-will-tell-you-how), [Wikiprocedure](https://www.wikiprocedure.com/index.php/Qatar_-_Apply_for_a_Home_License)
- Bahrain: [Ministry of Social Development, Productive Home office](https://www.social.gov.bh/childhood/productive_home?lang=en), [MOIC Sijili](https://www.moic.gov.bh/sites/default/files/2024-01/Virtual%20Commercial%20Registration%20(Sijili).pdf)
- Oman: [House Trade Business](https://omanregister.com/company-types/house-trade-business/), [Sanad: restaurant rules](https://sanadservice.com/en/guides/open-restaurant-cafe-oman/)
- Egypt: [Al-Watan: home-made food and Law 152 of 2020](https://www.elwatannews.com/news/details/5048315), [NFSA overview](https://ossmideast.com/nfsa/)
