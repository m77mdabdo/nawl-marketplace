import asyncio, json, collections, sys
from playwright.async_api import async_playwright
B="http://127.0.0.1:8765/"
boards=json.load(open('site/canvas.json'))['boards']
AXE=open('node_modules/axe-core/axe.min.js').read()
async def main(out):
    allv=[]
    async with async_playwright() as p:
        b=await p.chromium.launch(executable_path='/usr/bin/google-chrome')
        for f,bd in boards.items():
            pg=await b.new_page(viewport={'width':bd['w'],'height':900})
            await pg.goto(B+f); await pg.add_script_tag(content=AXE)
            r=await pg.evaluate("async()=>{const r=await axe.run(document,{runOnly:{type:'tag',values:['wcag2a','wcag2aa','wcag21a','wcag21aa','wcag22aa']}});return r.violations.map(v=>({id:v.id,impact:v.impact,help:v.help,tags:v.tags.filter(t=>t.startsWith('wcag')&&/\\d/.test(t)),nodes:v.nodes.length,sample:v.nodes.slice(0,2).map(n=>n.target.join(' ')+' :: '+(n.failureSummary||'').split('\\n')[1])}))}")
            for v in r: v['page']=f; allv.append(v)
            await pg.close()
        await b.close()
    json.dump(allv,open(out,'w'),ensure_ascii=False,indent=1)
    agg=collections.defaultdict(lambda:[0,0,set(),''])
    for v in allv: a=agg[(v['id'],v['impact'])]; a[0]+=1; a[1]+=v['nodes']; a[2].add(v['page']); a[3]=v['help']
    for (i,imp),(n,nodes,pages,h) in sorted(agg.items(),key=lambda x:['critical','serious','moderate','minor'].index(x[0][1])):
        print(f"{imp:9} {i:28} pages={len(pages):3} nodes={nodes:4} {h}")
    print('total violations',len(allv))
asyncio.run(main(sys.argv[1] if len(sys.argv)>1 else 'out/axe.json'))
