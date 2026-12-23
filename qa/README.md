# QA suite for the Nawl prototype

Runs the design prototype (the 110 screens in `design/canvas-project`) in a real browser, the way a QA team tests a site. Results and the defect log are in [docs/qa](../docs/qa/).

| Script | What it checks |
|---|---|
| `runner.py` + `scenarios.py` | 25 user journeys clicked through by visible button text (flow tests) |
| `a11y.py` | axe-core, WCAG 2.0 to 2.2 A and AA, on every screen |
| `i18n.py` | `lang="ar"`, `dir="rtl"`, horizontal scroll at 360 px, clipped text, digits, leaked keys |
| `viewports.py` | phones at 320 and 414 px, desktop at 1024 and 1920 px |
| `crawl.py` | link graph: screens nobody can reach, screens with no way out |
| `perf.py` | page weight against the performance budget, LCP and CLS on a throttled 4G phone, broken links and assets |

## Run

```bash
npm install axe-core web-vitals
pip install playwright
# put the photos, logo SVGs, fonts and shared CSS used by the screens in qa/site/assets/ (they are uploaded assets, not in this repo)
bash rebuild.sh                                   # builds qa/site from design/canvas-project
(cd site && python3 -m http.server 8765 &)
python3 runner.py && python3 a11y.py && python3 i18n.py && python3 viewports.py && python3 crawl.py && python3 perf.py
```

The scripts launch Chrome from `/usr/bin/google-chrome`; change `executable_path` if yours is elsewhere.
