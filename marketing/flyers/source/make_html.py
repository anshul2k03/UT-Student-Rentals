import segno, re, pathlib, base64, mimetypes, sys
root = pathlib.Path(__file__).resolve().parent
fonts = (root.parent / "fonts").as_uri()
photo_dir = pathlib.Path(sys.argv[1]) if len(sys.argv) > 1 else root.parent / "photos"

url = "https://utstudentrentals.com/?utm_source=flyer&utm_medium=print&utm_campaign=campus-boards#contact"
qr = segno.make(url, error='m'); n = qr.symbol_size(border=0)[0]
QR = re.sub(r'<svg [^>]*>', f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {n} {n}" shape-rendering="crispEdges" class="qr">',
            qr.svg_inline(dark='#0f1d33', light=None, border=0, scale=1), count=1)

ICON_GROUP = '''<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="7.5" r="3"/><circle cx="5" cy="9.5" r="2.3"/><circle cx="19" cy="9.5" r="2.3"/><path d="M6.8 20c0-3.2 2.3-5.4 5.2-5.4s5.2 2.2 5.2 5.4"/><path d="M1.6 18.6c0-2.4 1.5-4 3.6-4 .7 0 1.3.2 1.8.5"/><path d="M22.4 18.6c0-2.4-1.5-4-3.6-4-.7 0-1.3.2-1.8.5"/></svg>'''
ICON_PRICE = '''<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3h8.2l9.8 9.8-8.2 8.2L3 11.2z"/><circle cx="7.6" cy="7.6" r="1.5"/><path d="M13.6 10.4c-.9-.6-2.6-.5-2.6.9 0 1.5 3.4 1 3.4 2.9 0 1.4-1.9 1.6-3 .8M13 9.2v1M12.5 15.1v1"/></svg>'''
ICON_CAL = '''<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4.5" width="18" height="16.5" rx="2"/><path d="M3 9.5h18M8 2.5v4M16 2.5v4"/><path d="M8 15.2l2.5 2.5 5.5-5.5"/></svg>'''
PLACE = '''<svg viewBox="0 0 220 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 62h212"/><path d="M12 62V32l24-20 24 20v30"/><path d="M28 62V46h16v16"/><path d="M20 38h8v8h-8zM44 38h8v8h-8z"/><path d="M68 62V26l22-18 22 18v36"/><path d="M82 62V48h16v14"/><path d="M76 34h8v8h-8zM100 34h8v8h-8z"/><path d="M96 14v-6h5v10"/><path d="M120 62V30l26-22 26 22v32"/><path d="M138 62V46h16v16"/><path d="M128 38h8v8h-8zM156 38h8v8h-8z"/><path d="M180 62V40l14-12 14 12v22"/><path d="M190 62V50h8v12"/></svg>'''

def data_uri(p):
    mt = mimetypes.guess_type(p.name)[0] or "image/jpeg"
    return f"data:{mt};base64," + base64.b64encode(p.read_bytes()).decode()

photos = sorted([p for p in photo_dir.glob("*") if p.suffix.lower() in (".jpg",".jpeg",".png",".webp")])[:3]
def slot(i, cls):
    if i < len(photos):
        return f'<div class="ph {cls}" style="background-image:url({data_uri(photos[i])})"></div>'
    return f'<div class="ph {cls} empty"><div>{PLACE}<span>Property photo</span></div></div>'

CSS = f'''
@font-face{{font-family:"Fraunces";font-weight:600;font-style:normal;src:url("{fonts}/fraunces/files/fraunces-latin-600-normal.woff2") format("woff2")}}
@font-face{{font-family:"Fraunces";font-weight:600;font-style:italic;src:url("{fonts}/fraunces/files/fraunces-latin-600-italic.woff2") format("woff2")}}
@font-face{{font-family:"DM Sans";font-weight:400;src:url("{fonts}/dm-sans/files/dm-sans-latin-400-normal.woff2") format("woff2")}}
@font-face{{font-family:"DM Sans";font-weight:500;src:url("{fonts}/dm-sans/files/dm-sans-latin-500-normal.woff2") format("woff2")}}
@font-face{{font-family:"DM Sans";font-weight:600;src:url("{fonts}/dm-sans/files/dm-sans-latin-600-normal.woff2") format("woff2")}}
@font-face{{font-family:"DM Sans";font-weight:700;src:url("{fonts}/dm-sans/files/dm-sans-latin-700-normal.woff2") format("woff2")}}
@page{{size:8.5in 11in;margin:0}}
*{{box-sizing:border-box;margin:0;padding:0}}
html,body{{width:8.5in;height:11in;-webkit-print-color-adjust:exact;print-color-adjust:exact}}
body{{position:relative;font-family:"DM Sans",sans-serif;color:var(--ink);background:var(--page)}}
body[data-theme=light]{{--page:#faf8f4;--sheet:#faf8f4;--ink:#0f1d33;--ink-soft:rgba(15,29,51,.7);--rule:#e2b13c;--accent:#0f1d33;
  --badge-bg:#e2b13c;--badge-ink:#0f1d33;--chip-bg:#e2b13c;--chip-ink:#0f1d33;--cta-bg:#0f1d33;--cta-ink:#faf8f4;--cta-accent:#e2b13c;
  --fine:rgba(15,29,51,.6);--ph-bg:#efeae0;--ph-ink:rgba(15,29,51,.45);--pad:0.1in}}
body[data-theme=dark]{{--page:#faf8f4;--sheet:#0f1d33;--ink:#faf8f4;--ink-soft:rgba(250,248,244,.78);--rule:#e2b13c;--accent:#e2b13c;
  --badge-bg:#e2b13c;--badge-ink:#0f1d33;--chip-bg:#e2b13c;--chip-ink:#0f1d33;--cta-bg:#e2b13c;--cta-ink:#0f1d33;--cta-accent:#0f1d33;
  --fine:rgba(250,248,244,.7);--ph-bg:#1b2b46;--ph-ink:rgba(250,248,244,.5);--pad:0.18in}}
.sheet{{position:absolute;inset:0.25in;background:var(--sheet);display:flex;flex-direction:column;overflow:hidden;padding:var(--pad)}}
.hdr{{display:flex;align-items:center;justify-content:space-between;padding-bottom:0.1in;border-bottom:1.5pt solid var(--rule)}}
.brand{{font-weight:700;font-size:12pt;letter-spacing:.16em;text-transform:uppercase}}
.brand small{{display:block;font-weight:500;font-size:8.2pt;letter-spacing:.12em;color:var(--ink-soft);margin-top:2pt}}
.badge{{background:var(--badge-bg);color:var(--badge-ink);font-weight:700;font-size:9.6pt;letter-spacing:.1em;text-transform:uppercase;padding:6pt 11pt;border-radius:999pt;white-space:nowrap}}
.hero{{padding-top:0.2in;display:flex;align-items:flex-end;justify-content:space-between;gap:0.3in}}
h1{{font-family:"Fraunces",serif;font-weight:600;font-size:56pt;line-height:.97;letter-spacing:-.014em}}
h1 em{{font-style:italic;color:var(--accent)}}
.sub{{font-size:15.5pt;font-weight:500;line-height:1.3;color:var(--ink-soft);margin-top:0.14in;max-width:7.6in}}
.gallery{{margin-top:0.24in;display:grid;grid-template-columns:1.55fr 1fr;grid-template-rows:1fr 1fr;gap:0.12in;height:2.5in}}
.ph{{border-radius:8pt;background-size:cover;background-position:center;background-color:var(--ph-bg)}}
.ph.big{{grid-row:1/3}}
.ph.empty{{display:grid;place-items:center;color:var(--ph-ink);border:1pt dashed var(--ph-ink)}}
.ph.empty div{{text-align:center}}.ph.empty svg{{width:1.3in;display:block;margin:0 auto 6pt}}.ph.empty span{{font-size:8pt;letter-spacing:.12em;text-transform:uppercase;font-weight:600}}
.points{{display:grid;grid-template-columns:repeat(3,1fr);gap:0.26in;margin-top:0.24in}}
.pt{{display:flex;gap:0.12in;align-items:flex-start}}
.chip{{flex:none;width:0.46in;height:0.46in;border-radius:50%;background:var(--chip-bg);color:var(--chip-ink);display:grid;place-items:center}}
.chip svg{{width:0.27in;height:0.27in}}
.pt p{{font-size:11.6pt;line-height:1.28}}
.pt b{{font-weight:700;display:block;font-size:12.6pt;margin-bottom:1pt;line-height:1.15}}
.cta{{margin-top:0.22in;background:var(--cta-bg);color:var(--cta-ink);border-radius:10pt;padding:0.22in 0.32in;display:flex;align-items:center;gap:0.3in}}
.cta-text{{flex:1}}
.cta h2{{font-family:"Fraunces",serif;font-weight:600;font-size:40pt;line-height:1;letter-spacing:-.015em;white-space:nowrap}}
.phone{{font-size:23pt;font-weight:700;margin-top:0.18in;color:var(--cta-accent)}}
.phone span{{font-weight:500;font-size:15pt;color:var(--cta-ink);opacity:.9}}
.site{{font-size:16pt;font-weight:600;margin-top:3pt}}
.qrcard{{background:#fff;color:#0f1d33;border-radius:7pt;padding:0.12in 0.12in 0.1in;width:2.0in;text-align:center;flex:none}}
.qrcard svg.qr{{width:1.75in;height:1.75in;display:block;margin:0 auto}}
.qrcard p{{font-size:8.4pt;font-weight:600;line-height:1.25;margin-top:0.08in}}
.fine{{font-size:7.4pt;color:var(--fine);text-align:center;margin-top:auto;padding-top:0.1in}}
'''

def page(theme):
    return f'''<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><title>UT Student Rentals flyer</title><style>{CSS}</style></head>
<body data-theme="{theme}"><div class="sheet">
<header class="hdr"><div class="brand">UT Student Rentals LLC<small>Off-campus student housing &middot; Toledo, OH</small></div>
<div class="badge">Now leasing &middot; Spring 2027 &amp; 2027&ndash;28</div></header>
<section class="hero"><div><h1>Your group.<br>Your own place.<br><em>Next to campus.</em></h1>
<p class="sub">4 to 7 bedroom properties a short walk from UT main campus.</p></div></section>
<section class="gallery">{slot(0,"big")}{slot(1,"")}{slot(2,"")}</section>
<section class="points">
  <div class="pt"><div class="chip">{ICON_GROUP}</div><p><b>Bring your group</b>Rent the whole property together</p></div>
  <div class="pt"><div class="chip">{ICON_PRICE}</div><p><b>From about $340</b>per student / month (plus utilities)</p></div>
  <div class="pt"><div class="chip">{ICON_CAL}</div><p><b>Semester leases available</b>Spring 2027 and the 2027&ndash;28 school year</p></div>
</section>
<section class="cta"><div class="cta-text"><h2>Book a group tour</h2>
<div class="phone"><span>Call or text</span> (419) 210-5005</div><div class="site">utstudentrentals.com</div></div>
<div class="qrcard">{QR}<p>Scan to see properties &amp; book a tour</p></div></section>
<p class="fine">Independent, privately owned. Not affiliated with the University of Toledo. Equal Housing Opportunity.</p>
</div></body></html>'''

for t in ("light","dark"):
    (root / f"flyer-{t}.html").write_text(page(t))
print("photos used:", [p.name for p in photos])
