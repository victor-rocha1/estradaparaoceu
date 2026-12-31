"""Junta src/ em dois arquivos: prototipo.html (site) e painel.html (painel do dono). Uso: python construir.py"""
import base64, json, pathlib
R = pathlib.Path(__file__).parent; S = R / "src"
ler = lambda n: (S / n).read_text(encoding="utf8")
uri = lambda p: "data:image/webp;base64," + base64.b64encode(p.read_bytes()).decode()
fotos = {p.stem: uri(p) for p in sorted((S / "img").glob("*.webp")) if p.stem != "pergaminho"}
css = ler("estilo.css") + f":root{{--textura:url({uri(S / 'img/pergaminho.webp')})}}"
base = json.dumps(json.loads(ler("conteudo-base.json")), ensure_ascii=False)
dados = f"const BASE={base};const IMG={json.dumps(fotos)};\n" + ler("conteudo.js") + "\n"
def montar(saida, modelo, estilo, script):
    html = ler(modelo).replace("/*ESTILO*/", estilo).replace("<!--ICONES-->", ler("icones.svg")).replace("/*SCRIPT*/", (dados + ler(script)).replace("</script", "<\\/script"))
    (R / saida).write_text(html, encoding="utf8")
    print(saida, round(len(html.encode()) / 1024), "KB")
montar("prototipo.html", "modelo.html", css, "app.js")
montar("painel.html", "painel.html", css + ler("painel.css"), "painel.js")
