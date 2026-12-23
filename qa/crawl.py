import asyncio, json
from playwright.async_api import async_playwright
B="http://127.0.0.1:8765/"
async def main():
    c=json.load(open('site/canvas.json'))['boards']
    g={}
    async with async_playwright() as p:
        b=await p.chromium.launch(executable_path='/usr/bin/google-chrome')
        pg=await b.new_page()
        for f,bd in c.items():
            await pg.goto(B+f)
            links=await pg.evaluate("""()=>[...document.querySelectorAll('a[href]')].map(a=>({href:a.getAttribute('href'),text:(a.innerText||a.getAttribute('aria-label')||'').trim().slice(0,60)}))""")
            g[f]={"page":bd['page'],"title":bd.get('title',''),"links":[l for l in links if l['href'].endswith('.html')]}
        await b.close()
    json.dump(g,open('out/graph.json','w'),ensure_ascii=False,indent=1)
    inb={f:0 for f in g}
    for f,v in g.items():
        for l in v['links']:
            if l['href'] in inb and l['href']!=f: inb[l['href']]+=1
    print("pages",len(g),"links",sum(len(v['links']) for v in g.values()))
    print("unreachable (no inbound):",[f for f,n in inb.items() if n==0 and g[f]['page'] in('buyer','vendor','admin')])
    print("dead ends (no outbound):",[f for f,v in g.items() if not v['links'] and v['page'] in('buyer','vendor','admin')])
asyncio.run(main())
