from docx import Document
from docx.shared import Pt, RGBColor, Cm
from docx.oxml.ns import qn
from docx.oxml import OxmlElement
d=Document(); s=d.sections[0]; s.page_width=Cm(21); s.page_height=Cm(29.7); s.left_margin=s.right_margin=Cm(2); s.top_margin=s.bottom_margin=Cm(1.4)
n=d.styles['Normal']; n.font.name='Calibri'; n.font.size=Pt(10.5)
def h(t,l):
    p=d.add_heading(t,l)
    for r in p.runs: r.font.name='Georgia'; r._element.rPr.rFonts.set(qn('w:ascii'),'Georgia'); r._element.rPr.rFonts.set(qn('w:hAnsi'),'Georgia'); r.font.color.rgb=RGBColor(0xA1,0x0D,0x15) if l else RGBColor(0x1F,0x1D,0x1D)
def table(rows,w):
    t=d.add_table(len(rows),len(w)); t.style='Table Grid'; t.autofit=False
    for j,x in enumerate(w): t.columns[j].width=Cm(x)
    for i,r in enumerate(rows):
        for j,c in enumerate(r):
            x=t.cell(i,j); x.width=Cm(w[j]); x.text=c
            for p in x.paragraphs:
                p.paragraph_format.space_after=Pt(3); p.paragraph_format.space_before=Pt(3)
                for k in p.runs: k.bold=(i==0)
            if i==0:
                sh=OxmlElement('w:shd'); sh.set(qn('w:val'),'clear'); sh.set(qn('w:fill'),'EBE4DD'); x._tc.get_or_add_tcPr().append(sh)
    d.add_paragraph().paragraph_format.space_after=Pt(0)
h('Website quotation',0)
d.add_paragraph('For: Shan Clicks Photography, No. 27 Sivapuri, Trincomalee, Sri Lanka\nFrom: ______________________________\nDate: ____________     Valid until: ____________')
h('One-time work',1)
table([('Item','What is included','Price (LKR)'),
('Website design and development','Custom WordPress design, 5 pages and a privacy policy, 10 photo galleries, packages and price lists, booking form, WhatsApp buttons, search descriptions, security settings',''),
('Launch','Installing on your hosting, domain and SSL connection, email delivery test, backup set-up, link and form checks',''),
('Training and handover','One session on photos, prices and contact details, plus the written owner guide',''),
('Total one-time','','')],(4.6,9.2,3.2))
h('Paid each year by the owner, directly to the provider',1)
table([('Item','First year (LKR)','Renewal each year (LKR)','Notes'),
('Domain shanclicks.lk','','','Price and availability from domains.lk. Check whether 18% VAT is added.'),
('Hosting with SSL and email','','','Plans we saw listed online in December 2026 ran from about 4,000 to 14,000 a year. Confirm the current price with the provider.'),
('Total each year','','','')],(4,3.1,3.6,6.3))
h('Optional',1)
table([('Item','Price (LKR)'),('Yearly care: updates, backup checks and small changes',''),('Extra page or feature, per item','')],(12.5,4.5))
h('Terms',1)
for t in ('The owner buys and owns the domain and hosting accounts and receives the administrator login.','The owner supplies photographs that clients have agreed to show.','Payment: ____% to start, ____% at launch.','Changes outside this list are priced and agreed before work begins.'): d.add_paragraph(t,style='List Bullet')
d.add_paragraph('Accepted by (name and signature): ______________________________     Date: ____________')
d.save('Quotation-template.docx')
