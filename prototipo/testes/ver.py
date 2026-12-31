"""Fotografa rotas. Uso: python testes/ver.py pasta largura rota[,rota] [--cheia] [--escuro]"""
import sys, pathlib
from playwright.sync_api import sync_playwright
R=pathlib.Path(__file__).resolve().parent.parent
pasta,larg,rotas=sys.argv[1],int(sys.argv[2]),sys.argv[3].split(',')
with sync_playwright() as p:
    b=p.chromium.launch(); c=b.new_context(viewport={'width':larg,'height':900 if larg>700 else 812},reduced_motion='reduce',color_scheme='dark' if '--escuro' in sys.argv else 'light')
    pg=c.new_page(); erros=[]; pg.on('pageerror',lambda e:erros.append(str(e))); pg.on('console',lambda m:m.type=='error' and erros.append(m.text))
    for r in rotas:
        r='' if r=='inicio' else r
        pg.goto((R/'prototipo.html').as_uri()+'#/'+r); pg.reload(); pg.wait_for_load_state('networkidle'); pg.wait_for_timeout(350)
        pg.screenshot(path=f"{pasta}/{larg}-{(r or 'inicio').replace('/','_').replace('?','_')}.png",full_page='--cheia' in sys.argv)
    print('erros:',erros); b.close()
