"""Fotografa o painel. Uso: python testes/ver_painel.py pasta largura rota[,rota] [--cheia] [--escuro]"""
import sys, pathlib
from playwright.sync_api import sync_playwright
R=pathlib.Path(__file__).resolve().parent.parent
pasta,larg,rotas=sys.argv[1],int(sys.argv[2]),sys.argv[3].split(',')
with sync_playwright() as p:
    b=p.chromium.launch(); c=b.new_context(viewport={'width':larg,'height':900 if larg>700 else 812},reduced_motion='reduce',color_scheme='dark' if '--escuro' in sys.argv else 'light')
    pg=c.new_page(); erros=[]; pg.on('pageerror',lambda e:erros.append(str(e))); U=(R/'painel.html').as_uri(); pg.goto(U)
    for r in rotas:
        pg.evaluate("e=>{sessionStorage.setItem('painel',e?'1':'0')}",r!='entrar'); pg.goto('about:blank'); pg.goto(U+'#/'+('' if r in('geral','entrar') else r)); pg.wait_for_load_state('networkidle'); pg.wait_for_timeout(250)
        pg.screenshot(path=f"{pasta}/p{larg}-{r.replace('/','_')}.png",full_page='--cheia' in sys.argv)
    print('erros:',erros); b.close()
