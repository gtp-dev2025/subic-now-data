"""Build the Subic Now logo set (SVG) in the subic.com style:
palm tree, sun, birds, red hand-lettered wordmark, red/blue swooshes."""
from fontTools.ttLib import TTFont
from fontTools.pens.svgPathPen import SVGPathPen
from fontTools.pens.transformPen import TransformPen
import sys

GREEN, GREEN_D, YELLOW, RED, BLUE, BROWN, INK = "#2a8a3a", "#1f6b2c", "#f8c818", "#e43a2a", "#284898", "#6b3a1a", "#1b2b34"
FONT = TTFont("/tmp/fonts/Bangers-Regular.ttf")
GS, CMAP, HMTX = FONT.getGlyphSet(), FONT.getBestCmap(), FONT["hmtx"]
UPM = FONT["head"].unitsPerEm

def text_path(s, x, y, size, track=0.0):
    """Return (svg path d, width) for s with baseline at (x, y)."""
    sc = size / UPM
    pen = SVGPathPen(GS)
    cx = 0.0
    for ch in s:
        g = CMAP.get(ord(ch))
        if not g:
            continue
        tp = TransformPen(pen, (sc, 0, 0, -sc, x + cx, y))
        GS[g].draw(tp)
        cx += HMTX[g][0] * sc + track * size
    return pen.getCommands(), cx - track * size

def text_width(s, size, track=0.0):
    return text_path(s, 0, 0, size, track)[1]

def palm(tx, ty, s=1.0):
    """Palm tree group; trunk base at (tx, ty)."""
    segs = []
    # trunk: curved, leaning right, drawn as a tapered filled shape
    trunk = (f"M{-9} 0 C{-6} -40 {-2} -80 {14} -118 L{24} -114 "
             f"C{10} -78 {7} -40 {9} 0 Z")
    rings = "".join(f'<path d="M{-7+i*0.9:.1f} {-12-i*13} q8 -3 16 1" stroke="#4a2810" stroke-width="2.2" fill="none" stroke-linecap="round"/>' for i in range(8))
    fronds = [
        # (path d) leaf blades fanning from the crown at about (19,-118)
        "M19 -118 C-5 -140 -38 -134 -58 -108 C-34 -122 -10 -122 19 -112 Z",
        "M19 -118 C-2 -158 -32 -168 -52 -160 C-26 -152 -4 -138 16 -112 Z",
        "M19 -118 C20 -160 40 -176 62 -174 C42 -160 30 -140 23 -112 Z",
        "M19 -118 C46 -146 82 -144 98 -120 C74 -132 48 -128 24 -110 Z",
        "M19 -116 C46 -116 70 -100 76 -74 C60 -96 42 -104 22 -108 Z",
        "M18 -116 C0 -104 -14 -82 -12 -58 C-4 -82 6 -98 22 -108 Z",
    ]
    leaves = "".join(f'<path d="{d}" fill="{GREEN if i % 2 == 0 else GREEN_D}"/>' for i, d in enumerate(fronds))
    nuts = f'<circle cx="16" cy="-110" r="5" fill="{BROWN}"/><circle cx="25" cy="-108" r="4.5" fill="#55300f"/>'
    return (f'<g transform="translate({tx} {ty}) scale({s})">'
            f'<path d="{trunk}" fill="{BROWN}"/>{rings}{leaves}{nuts}</g>')

def sun(cx, cy, r, rays=True, start=-80, end=200):
    import math
    out = [f'<circle cx="{cx}" cy="{cy}" r="{r}" fill="none" stroke="{YELLOW}" stroke-width="{r*0.2:.1f}"/>']
    if rays:
        for a in range(start, end + 1, 25):
            t = math.radians(a)
            x1, y1 = cx + math.cos(t) * r * 1.28, cy + math.sin(t) * r * 1.28
            x2, y2 = cx + math.cos(t) * r * 1.55, cy + math.sin(t) * r * 1.55
            out.append(f'<line x1="{x1:.1f}" y1="{y1:.1f}" x2="{x2:.1f}" y2="{y2:.1f}" stroke="{YELLOW}" stroke-width="{r*0.14:.1f}" stroke-linecap="round"/>')
    return "".join(out)

def birds(x, y, s=1.0):
    b = lambda dx, dy, k: f'<path d="M{dx} {dy} q{5*k} {-5*k} {10*k} 0 q{5*k} {-5*k} {10*k} 0" stroke="{INK}" stroke-width="{2.2*k:.1f}" fill="none" stroke-linecap="round"/>'
    return f'<g transform="translate({x} {y}) scale({s})">{b(0,0,1)}{b(30,-10,0.8)}{b(58,2,0.65)}</g>'

def swooshes(x, y, w, s=1.0):
    """Three tapered strokes, red over two blues, like a wave/flag."""
    def band(dy, color, thick):
        return (f'<path d="M{x} {y+dy} C{x+w*0.3} {y+dy-thick*2.4} {x+w*0.7} {y+dy-thick*2.2} {x+w} {y+dy-thick*3.6} '
                f'C{x+w*0.72} {y+dy-thick*0.9} {x+w*0.32} {y+dy-thick*0.6} {x} {y+dy+thick} Z" fill="{color}"/>')
    return band(0, RED, 6.5*s) + band(17*s, BLUE, 5.5*s) + band(31*s, BLUE, 4.5*s)

def wordmark(s, x, y, size, rot=-5, cx=None, cy=None, fill=RED):
    d, w = text_path(s, x, y, size, track=0.02)
    cx = cx if cx is not None else x + w / 2
    cy = cy if cy is not None else y - size * 0.35
    return (f'<g transform="rotate({rot} {cx:.1f} {cy:.1f})">'
            f'<path d="{d}" fill="none" stroke="#fff" stroke-width="{size*0.16:.1f}" stroke-linejoin="round"/>'
            f'<path d="{d}" fill="{fill}" stroke="{INK}" stroke-width="{size*0.025:.1f}" stroke-linejoin="round"/></g>'), w

def svg(vb_w, vb_h, body, title="Subic Now"):
    return (f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {vb_w} {vb_h}" role="img" aria-label="{title}">'
            f'<title>{title}</title>{body}</svg>\n')

# 1) Stacked logo (like subic.com's 200x140 badge)
W, H = 400, 280
wm, ww = wordmark("SUBIC NOW", 0, 0, 70)
wx = (W - ww) / 2 + 18
wm, _ = wordmark("SUBIC NOW", wx, 168, 70)
stacked = (sun(282, 128, 70) + palm(70, 262, 1.25) + birds(110, 40, 1.1)
           + swooshes(92, 214, 270, 1.0) + wm)
open("/tmp/logo/subic-now-logo.svg", "w").write(svg(W, H, stacked))

# 2) Horizontal header lockup: icon left, wordmark right
iw = 150
icon = sun(100, 74, 32) + palm(52, 150, 0.8) + swooshes(16, 128, 128, 0.62)
size = 64
d, w = text_path("SUBIC NOW", 0, 0, size, track=0.02)
wm2, w2 = wordmark("SUBIC NOW", iw + 14, 108, size, rot=-4)
HW = int(iw + 14 + w2 + 16)
horiz = icon + wm2
open("/tmp/logo/subic-now-logo-horizontal.svg", "w").write(svg(HW, 160, horiz))

# 3) Icon / favicon (square)
fav = (f'<rect width="160" height="160" rx="30" fill="#fff"/>'
       + sun(104, 64, 29) + palm(50, 146, 0.68) + swooshes(18, 118, 124, 0.6))
open("/tmp/logo/subic-now-icon.svg", "w").write(svg(160, 160, fav))
print("built", HW)
