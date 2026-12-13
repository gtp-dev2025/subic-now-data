"""Subic Now logo in the GoTo Philippines style: blue + red brush lettering,
orange sun arc with brush rays, red paint flecks."""
import math
from fontTools.ttLib import TTFont
from fontTools.pens.svgPathPen import SVGPathPen
from fontTools.pens.transformPen import TransformPen
from fontTools.pens.boundsPen import BoundsPen

BLUE, RED, ORANGE = "#034196", "#c80000", "#fe9800"
FONT = TTFont("/tmp/fonts/Chewy-Regular.ttf")
GS, CMAP, HMTX = FONT.getGlyphSet(), FONT.getBestCmap(), FONT["hmtx"]
UPM = FONT["head"].unitsPerEm
CAP = FONT["OS/2"].sCapHeight or 700


def text_path(s, x, y, size, track=0.0):
    sc = size / UPM
    pen = SVGPathPen(GS)
    cx = 0.0
    for ch in s:
        g = CMAP[ord(ch)]
        GS[g].draw(TransformPen(pen, (sc, 0, 0, -sc, x + cx, y)))
        cx += HMTX[g][0] * sc + track * size
    return pen.getCommands(), cx - track * size


def glyph_box(ch, x, y, size):
    sc = size / UPM
    bp = BoundsPen(GS)
    GS[CMAP[ord(ch)]].draw(bp)
    x0, y0, x1, y1 = bp.bounds
    return x + x0 * sc, y - y1 * sc, x + x1 * sc, y - y0 * sc


def crescent(cx, cy, R, a0=198, a1=40, t0=0.42, t1=0.13, n=80):
    """Thick-to-thin arc swept clockwise (SVG y-down) from a0 round to a1+360."""
    a1 = a1 + 360 if a1 < a0 else a1
    outer, inner = [], []
    for i in range(n + 1):
        f = i / n
        a = math.radians(a0 + (a1 - a0) * f)
        t = R * (t0 + (t1 - t0) * f ** 1.5)
        outer.append((cx + math.cos(a) * (R + t / 2), cy + math.sin(a) * (R + t / 2)))
        inner.append((cx + math.cos(a) * (R - t / 2), cy + math.sin(a) * (R - t / 2)))
    pts = outer + inner[::-1]
    d = "M" + " L".join(f"{x:.1f} {y:.1f}" for x, y in pts) + " Z"
    # round cap on the thick end
    a = math.radians(a0)
    cap = f'<circle cx="{cx + math.cos(a) * R:.1f}" cy="{cy + math.sin(a) * R:.1f}" r="{R * t0 / 2:.1f}"/>'
    return f'<path d="{d}"/>' + cap


def ray(cx, cy, R, ang, r1=1.3, r2=1.72, w1=0.1, w2=0.22):
    a = math.radians(ang)
    ux, uy = math.cos(a), math.sin(a)
    px, py = -uy, ux
    p1 = (cx + ux * R * r1, cy + uy * R * r1)
    p2 = (cx + ux * R * r2, cy + uy * R * r2)
    pts = [(p1[0] + px * R * w1 / 2, p1[1] + py * R * w1 / 2), (p2[0] + px * R * w2 / 2, p2[1] + py * R * w2 / 2),
           (p2[0] - px * R * w2 / 2, p2[1] - py * R * w2 / 2), (p1[0] - px * R * w1 / 2, p1[1] - py * R * w1 / 2)]
    d = "M" + " L".join(f"{x:.1f} {y:.1f}" for x, y in pts) + " Z"
    return f'<path d="{d}" stroke="{ORANGE}" stroke-width="{R * 0.05:.1f}" stroke-linejoin="round"/>'


def sun(cx, cy, R, rays=(222, 262, 302, 342, 18)):
    return (f'<g fill="{ORANGE}">' + crescent(cx, cy, R) + "".join(ray(cx, cy, R, a) for a in rays) + "</g>")


def flecks(x, y, s):
    dots = [(0, 0, 1.0), (-0.9, 0.55, 0.55), (-0.45, 1.25, 0.6), (0.55, 1.1, 1.15), (-1.3, 1.9, 0.35), (0.1, 2.3, 0.3)]
    return "".join(f'<ellipse cx="{x + dx * s:.1f}" cy="{y + dy * s:.1f}" rx="{r * s * 0.34:.1f}" ry="{r * s * 0.28:.1f}" fill="{RED}" transform="rotate(-20 {x + dx * s:.1f} {y + dy * s:.1f})"/>' for dx, dy, r in dots)


ROUGH = ('<defs><filter id="brush" x="-5%" y="-5%" width="110%" height="110%">'
         '<feTurbulence type="fractalNoise" baseFrequency="0.035" numOctaves="2" seed="7"/>'
         '<feDisplacementMap in="SourceGraphic" scale="{sc}" xChannelSelector="R" yChannelSelector="G"/></filter></defs>')


def lockup(size=200, sun_k=1.15, pad=14, rough=True):
    """Return (svg body, width, height). Sun wraps the end of 'Now' like GoTo's final 'o'."""
    track = 0.0
    _, w_subic = text_path("Subic", 0, 0, size, track)
    gap = size * 0.12
    _, w_now = text_path("Now", 0, 0, size, track)
    cap = CAP * size / UPM
    R = cap * sun_k
    # layout in local coords, baseline at y=0
    x_now = w_subic + gap
    wx0, wy0, wx1, wy1 = glyph_box("w", x_now + w_now - (HMTX[CMAP[ord('w')]][0] * size / UPM), 0, size)
    cx = wx1 - R * 0.42
    cy = -cap * 0.5 - R * 0.12
    top = cy - R * 1.8
    right = max(cx + R * 1.8, x_now + w_now)
    left = 0
    bottom = max(size * 0.08, cy + R * 1.85 * math.sin(math.radians(18)) + R * 0.14)
    ox, oy = pad - left, pad - top
    W, H = right - left + 2 * pad, bottom - top + 2 * pad
    d_s, _ = text_path("Subic", ox, oy, size, track)
    d_n, _ = text_path("Now", ox + x_now, oy, size, track)
    halo = f'stroke="#fff" stroke-width="{size * 0.07:.1f}" stroke-linejoin="round" paint-order="stroke"'
    fl = flecks(ox + x_now - size * 0.02, oy - cap * 1.45, size * 0.2)
    body = ((ROUGH.format(sc=f"{size * 0.025:.1f}") if rough else "")
            + f'<g{" filter=\"url(#brush)\"" if rough else ""}>'
            + sun(ox + cx, oy + cy, R) + fl
            + f'<path d="{d_s}" fill="{BLUE}" {halo}/>'
            + f'<path d="{d_n}" fill="{RED}" {halo}/></g>')
    return body, W, H


def svg(w, h, body, title="Subic Now"):
    return (f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {w:.0f} {h:.0f}" width="{w:.0f}" height="{h:.0f}" '
            f'role="img" aria-label="{title}"><title>{title}</title>{body}</svg>\n')


b, W, H = lockup(200, 1.15)
open("/tmp/logo/subic-now-logo.svg", "w").write(svg(W, H, b))
b, W2, H2 = lockup(200, 0.78)
open("/tmp/logo/subic-now-logo-horizontal.svg", "w").write(svg(W2, H2, b))

# Square icon: 'SN' with the sun
size = 300
_, ws = text_path("S", 0, 0, size)
_, wn = text_path("N", 0, 0, size)
cap = CAP * size / UPM
S = 512
x0 = (S - (ws + wn + size * 0.04)) / 2 - 44
base = S * 0.82
d_s, _ = text_path("S", x0, base, size)
d_n, _ = text_path("N", x0 + ws + size * 0.04, base, size)
R = cap * 0.5
halo = f'stroke="#fff" stroke-width="{size * 0.06:.1f}" stroke-linejoin="round" paint-order="stroke"'
icon = (f'<rect width="{S}" height="{S}" rx="96" fill="#fff"/>' + ROUGH.format(sc="6") + '<g filter="url(#brush)">'
        + sun(x0 + ws + wn + size * 0.04 - R * 0.5, base - cap * 0.68, R)
        + f'<path d="{d_s}" fill="{BLUE}" {halo}/><path d="{d_n}" fill="{RED}" {halo}/></g>')
open("/tmp/logo/subic-now-icon.svg", "w").write(svg(S, S, icon))
print(round(W), round(H), round(W2), round(H2))
