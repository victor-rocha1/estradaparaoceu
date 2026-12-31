"""Compara navbar e rodapé em azul e vermelho (cores de Carlo Acutis). Uso: python testes/comparar.py saida.png"""
import sys,pathlib,base64
from playwright.sync_api import sync_playwright
R=pathlib.Path(__file__).resolve().parent.parent
OP=[('azul','vermelho'),('vermelho','azul'),('azul','azul'),('vermelho','vermelho'),('pergaminho','vermelho'),('pergaminho','azul')]
with sync_playwright() as p:
    b=p.chromium.launch();c=b.new_context(viewport={'width':1440,'height':760},reduced_motion='reduce');pg=c.new_page();h=''
    pg.goto((R/'prototipo.html').as_uri()+'#/');pg.wait_for_load_state('networkidle')
    for n,r in OP:
        pg.evaluate("([n,r])=>{const d=document.documentElement.dataset;d.nav=n;d.rodape=r}",[n,r])
        im=[]
        for y in (0,99999):
            pg.evaluate("y=>scrollTo(0,y)",y);pg.wait_for_timeout(250);im.append(base64.b64encode(pg.screenshot(type='jpeg',quality=80)).decode())
        h+=f"<figure><figcaption>Navbar {n} + rodapé {r}</figcaption>"+''.join(f"<img src='data:image/jpeg;base64,{i}'>" for i in im)+"</figure>"
    pg=b.new_page(viewport={'width':1800,'height':900});pg.set_content("<style>body{margin:24px;display:grid;grid-template-columns:repeat(3,1fr);gap:24px;font:600 20px Inter,sans-serif}figure{margin:0}img{width:100%;display:block;margin-top:6px}</style>"+h);pg.wait_for_timeout(300);pg.screenshot(path=sys.argv[1],full_page=True);b.close()
