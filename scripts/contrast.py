"""WCAG 2.2 contrast check for Nawl colour pairs. Usage: python3 scripts/contrast.py"""
def lum(h):
    h = h.lstrip('#'); c = [int(h[i:i+2], 16) / 255 for i in (0, 2, 4)]
    c = [x / 12.92 if x <= 0.03928 else ((x + 0.055) / 1.055) ** 2.4 for x in c]
    return 0.2126 * c[0] + 0.7152 * c[1] + 0.0722 * c[2]
def ratio(a, b):
    la, lb = sorted((lum(a), lum(b)), reverse=True)
    return (la + 0.05) / (lb + 0.05)
PAIRS = [
    ("ink on wool", "#2B2622", "#F6F1E7"), ("ink on surface", "#2B2622", "#FFFDF8"),
    ("muted on wool", "#6B6158", "#F6F1E7"), ("muted on surface", "#6B6158", "#FFFDF8"), ("muted on sand", "#6B6158", "#E8DECB"),
    ("white on fuwwa", "#FFFFFF", "#9E4F36"), ("white on olive", "#FFFFFF", "#5E6546"), ("white on ink", "#FFFFFF", "#2B2622"),
    ("olive on olive-tint", "#5E6546", "#EEF0E6"), ("nila link on surface", "#3A4A68", "#FFFDF8"),
    ("ok on ok-tint", "#4A6636", "#E3EBDB"), ("warn on warn-tint", "#8A5E0F", "#F3E6CC"), ("bad on bad-tint", "#A3322A", "#F4DEDB"),
    ("bad on surface", "#A3322A", "#FFFDF8"), ("white on photo overlay (ink 75%)", "#FFFFFF", "#4A4440"),
    ("focus ring nila vs wool (non-text, 3:1)", "#3A4A68", "#F6F1E7"), ("field border bstrong vs surface (non-text, 3:1)", "#857561", "#FFFDF8"),
]
if __name__ == "__main__":
    bad = 0
    for name, fg, bg in PAIRS:
        r = ratio(fg, bg); need = 3.0 if "non-text" in name else 4.5
        ok = r >= need; bad += not ok
        print(f"{'PASS' if ok else 'FAIL'}  {r:5.2f}:1  (need {need})  {name}")
    raise SystemExit(1 if bad else 0)
