import asyncio, json
from playwright.async_api import async_playwright
B="http://127.0.0.1:8765/"
boards=json.load(open('site/canvas.json'))['boards']
JS="""()=>{const o={h:document.documentElement.scrollWidth>innerWidth+1,clip:[],overlap:0};
for(const el of document.querySelectorAll('.scr *')){const cs=getComputedStyle(el);
 if(el.children.length===0&&el.innerText&&el.innerText.trim()&&(cs.overflow.includes('hidden')||cs.textOverflow==='ellipsis')&&el.scrollWidth>el.clientWidth+1)o.clip.push(el.innerText.trim().slice(0,35));}
return o}"""
async def main():
    res={}
    async with async_playwright() as p:
        b=await p.chromium.launch(executable_path='/usr/bin/google-chrome')
        for f,bd in boards.items():
            mobile=bd['w']<500
            for w in ([320,414] if mobile else [1024,1920]):
                pg=await b.new_page(viewport={'width':w,'height':800})
                await pg.goto(B+f)
                await pg.add_style_tag(content='.scr{width:100%!important;max-width:100%!important}')
                r=await pg.evaluate(JS); await pg.close()
                if r['h'] or r['clip']: res[f'{f}@{w}']=r
        await b.close()
    json.dump(res,open('out/viewports.json','w'),ensure_ascii=False,indent=1)
    for k,v in res.items(): print(k,'hscroll' if v['h'] else '',v['clip'][:3])
    print(len(res),'problem page-sizes')
asyncio.run(main())
