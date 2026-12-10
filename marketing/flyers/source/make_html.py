import segno, re, pathlib
root = pathlib.Path(__file__).resolve().parent
fonts = (root.parent / "fonts").as_uri()

url = "https://utstudentrentals.com/?utm_source=flyer&utm_medium=print&utm_campaign=campus-boards#contact"
qr = segno.make(url, error='m')
n = qr.symbol_size(border=0)[0]
raw = qr.svg_inline(dark='#0f1d33', light=None, border=0, scale=1)
raw = re.sub(r'<svg [^>]*>', f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {n} {n}" shape-rendering="crispEdges" class="qr">', raw, count=1)
QR = raw

ICON_GROUP = '''<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
<circle cx="12" cy="7.5" r="3"/><circle cx="5" cy="9.5" r="2.3"/><circle cx="19" cy="9.5" r="2.3"/>
<path d="M6.8 20c0-3.2 2.3-5.4 5.2-5.4s5.2 2.2 5.2 5.4"/>
<path d="M1.6 18.6c0-2.4 1.5-4 3.6-4 .7 0 1.3.2 1.8.5"/>
<path d="M22.4 18.6c0-2.4-1.5-4-3.6-4-.7 0-1.3.2-1.8.5"/></svg>'''
ICON_PRICE = '''<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
<path d="M3 3h8.2l9.8 9.8-8.2 8.2L3 11.2z"/><circle cx="7.6" cy="7.6" r="1.5"/>
<path d="M13.6 10.4c-.9-.6-2.6-.5-2.6.9 0 1.5 3.4 1 3.4 2.9 0 1.4-1.9 1.6-3 .8M13 9.2v1M12.5 15.1v1"/></svg>'''
ICON_CAL = '''<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
<rect x="3" y="4.5" width="18" height="16.5" rx="2"/><path d="M3 9.5h18M8 2.5v4M16 2.5v4"/>
<path d="M8 15.2l2.5 2.5 5.5-5.5"/></svg>'''
# simple illustrated property silhouette (line art, three gabled properties)
SILHOUETTE = '''<svg viewBox="0 0 220 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
<path d="M4 62h212"/>
<path d="M12 62V32l24-20 24 20v30"/><path d="M28 62V46h16v16"/><path d="M20 38h8v8h-8zM44 38h8v8h-8z"/>
<path d="M68 62V26l22-18 22 18v36"/><path d="M82 62V48h16v14"/><path d="M76 34h8v8h-8zM100 34h8v8h-8z"/><path d="M96 14v-6h5v10"/>
<path d="M120 62V30l26-22 26 22v32"/><path d="M138 62V46h16v16"/><path d="M128 38h8v8h-8zM156 38h8v8h-8z"/>
<path d="M180 62V40l14-12 14 12v22"/><path d="M190 62V50h8v12"/>
</svg>'''

CSS = f'''
@font-face{{font-family:"Fraunces";font-weight:600;font-style:normal;src:url("{fonts}/fraunces/files/fraunces-latin-600-normal.woff2") format("woff2")}}
@font-face{{font-family:"Fraunces";font-weight:600;font-style:italic;src:url("{fonts}/fraunces/files/fraunces-latin-600-italic.woff2") format("woff2")}}
@font-face{{font-family:"Fraunces";font-weight:700;font-style:normal;src:url("{fonts}/fraunces/files/fraunces-latin-700-normal.woff2") format("woff2")}}
@font-face{{font-family:"DM Sans";font-weight:400;src:url("{fonts}/dm-sans/files/dm-sans-latin-400-normal.woff2") format("woff2")}}
@font-face{{font-family:"DM Sans";font-weight:500;src:url("{fonts}/dm-sans/files/dm-sans-latin-500-normal.woff2") format("woff2")}}
@font-face{{font-family:"DM Sans";font-weight:600;src:url("{fonts}/dm-sans/files/dm-sans-latin-600-normal.woff2") format("woff2")}}
@font-face{{font-family:"DM Sans";font-weight:700;src:url("{fonts}/dm-sans/files/dm-sans-latin-700-normal.woff2") format("woff2")}}

@page{{size:8.5in 11in;margin:0}}
*{{box-sizing:border-box;margin:0;padding:0}}
html,body{{width:8.5in;height:11in;-webkit-print-color-adjust:exact;print-color-adjust:exact}}
body{{position:relative;font-family:"DM Sans",sans-serif;color:var(--ink);background:var(--page);
  --navy:#0f1d33;--gold:#e2b13c;--cream:#faf8f4;}}

/* ---- light theme ---- */
body[data-theme=light]{{--page:#faf8f4;--sheet:#faf8f4;--ink:#0f1d33;--ink-soft:rgba(15,29,51,.72);--rule:#e2b13c;
  --accent:#0f1d33;--chip-bg:#e2b13c;--chip-ink:#0f1d33;--cta-bg:#0f1d33;--cta-ink:#faf8f4;--cta-accent:#e2b13c;
  --cut:rgba(15,29,51,.55);--tab-ink:#0f1d33;--fine:rgba(15,29,51,.62)}}
/* ---- dark theme ---- */
body[data-theme=dark]{{--page:#faf8f4;--sheet:#0f1d33;--ink:#faf8f4;--ink-soft:rgba(250,248,244,.78);--rule:#e2b13c;
  --accent:#e2b13c;--chip-bg:#e2b13c;--chip-ink:#0f1d33;--cta-bg:#e2b13c;--cta-ink:#0f1d33;--cta-accent:#0f1d33;
  --cut:rgba(250,248,244,.6);--tab-ink:#faf8f4;--fine:rgba(250,248,244,.7)}}

.sheet{{position:absolute;inset:0.25in;background:var(--sheet);display:flex;flex-direction:column;overflow:hidden;
  padding:var(--pad);--pad:0.16in}}
body[data-theme=light] .sheet{{--pad:0.1in}}

/* header */
.hdr{{display:flex;align-items:flex-end;justify-content:space-between;padding-bottom:0.13in;border-bottom:1.5pt solid var(--rule)}}
.brand{{font-weight:700;font-size:12.5pt;letter-spacing:.16em;text-transform:uppercase}}
.brand small{{display:block;font-weight:500;font-size:8.5pt;letter-spacing:.12em;color:var(--ink-soft);margin-top:3pt}}
.silhouette{{width:2.1in;color:var(--accent);opacity:.95}}

/* headline */
.hero{{padding-top:0.14in}}
h1{{font-family:"Fraunces",serif;font-weight:600;font-size:54pt;line-height:.98;letter-spacing:-.012em;color:var(--ink)}}
h1 em{{font-style:italic;color:var(--accent)}}
body[data-theme=light] h1 em{{color:var(--ink)}}
.sub{{font-size:16pt;font-weight:500;line-height:1.3;color:var(--ink-soft);margin-top:0.14in;max-width:7.6in}}

/* points */
.points{{display:grid;grid-template-columns:repeat(3,1fr);gap:0.26in;margin-top:0.26in}}
.pt{{display:flex;flex-direction:column;gap:0.11in}}
.chip{{width:0.52in;height:0.52in;border-radius:50%;background:var(--chip-bg);color:var(--chip-ink);display:grid;place-items:center}}
.chip svg{{width:0.3in;height:0.3in}}
.pt p{{font-size:12pt;line-height:1.3;color:var(--ink)}}
.pt b{{font-weight:700}}

/* CTA */
.cta{{margin-top:0.22in;background:var(--cta-bg);color:var(--cta-ink);border-radius:10pt;padding:0.22in 0.32in;display:flex;align-items:center;gap:0.3in}}
.cta-text{{flex:1}}
.cta h2{{font-family:"Fraunces",serif;font-weight:600;font-size:40pt;line-height:1;letter-spacing:-.015em;white-space:nowrap}}
.phone{{font-size:23pt;font-weight:700;margin-top:0.2in;letter-spacing:-.005em;color:var(--cta-accent)}}
.phone span{{font-weight:500;font-size:15pt;color:var(--cta-ink);opacity:.9;letter-spacing:0}}
.site{{font-size:16pt;font-weight:600;margin-top:4pt}}
.qrcard{{background:#fff;color:#0f1d33;border-radius:7pt;padding:0.12in 0.12in 0.1in;width:2.0in;text-align:center;flex:none}}
.qrcard svg.qr{{width:1.75in;height:1.75in;display:block;margin:0 auto}}
.qrcard p{{font-size:8.4pt;font-weight:600;line-height:1.25;margin-top:0.08in}}

/* fine print + tear-offs */
.fine{{font-size:7.4pt;color:var(--fine);text-align:center;margin-top:auto;padding-top:0.1in;letter-spacing:.01em}}
.tear{{margin-top:0.08in;border-top:1pt dashed var(--cut);position:relative;display:flex;height:1.72in;flex:none}}
.tear .scissors{{position:absolute;top:-6.5pt;left:0.12in;width:12pt;height:12pt;color:var(--cut);background:var(--sheet)}}
.tab{{flex:1;border-right:1pt dashed var(--cut);display:flex;align-items:center;justify-content:center}}
.tab:last-child{{border-right:none}}
.tab div{{writing-mode:vertical-rl;transform:rotate(180deg);color:var(--tab-ink);line-height:1.35;text-align:center;white-space:nowrap}}
.tab .l1{{font-size:8.2pt;font-weight:600;letter-spacing:.02em}}
.tab .l2{{font-size:9.6pt;font-weight:700}}
.tab .l3{{font-size:8.4pt;font-weight:500}}
'''

SCISSORS = '''<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><path d="M20 4L8.6 15.4M14.5 14.5L20 20M8.6 8.6l3.6 3.6"/></svg>'''

tab = '<div class="tab"><div><span class="l1">UT Student Rentals</span><br><span class="l2">Text (419) 210-5005</span><br><span class="l3">utstudentrentals.com</span></div></div>'

def page(theme):
    return f'''<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><title>UT Student Rentals flyer</title><style>{CSS}</style></head>
<body data-theme="{theme}"><div class="sheet">
<header class="hdr">
  <div class="brand">UT Student Rentals LLC<small>Off-campus student housing &middot; Toledo, OH</small></div>
  <div class="silhouette">{SILHOUETTE}</div>
</header>
<section class="hero">
  <h1>Your group.<br>Your own place.<br><em>Next to campus.</em></h1>
  <p class="sub">4 to 7 bedroom properties a short walk from UT main campus.</p>
</section>
<section class="points">
  <div class="pt"><div class="chip">{ICON_GROUP}</div><p><b>Bring your group</b> &mdash; rent the whole property together</p></div>
  <div class="pt"><div class="chip">{ICON_PRICE}</div><p><b>From about $340</b> per student / month (plus utilities)</p></div>
  <div class="pt"><div class="chip">{ICON_CAL}</div><p><b>Now leasing</b> for Spring 2027 and the 2027&ndash;28 school year &mdash; semester leases available</p></div>
</section>
<section class="cta">
  <div class="cta-text">
    <h2>Book a group tour</h2>
    <div class="phone"><span>Call or text</span> (419) 210-5005</div>
    <div class="site">utstudentrentals.com</div>
  </div>
  <div class="qrcard">{QR}<p>Scan to see properties &amp; book a tour</p></div>
</section>
<p class="fine">Independent, privately owned. Not affiliated with the University of Toledo. Equal Housing Opportunity.</p>
<footer class="tear"><span class="scissors">{SCISSORS}</span>{tab*9}</footer>
</div></body></html>'''

for t in ("light","dark"):
    (root / f"flyer-{t}.html").write_text(page(t))
print("ok")
