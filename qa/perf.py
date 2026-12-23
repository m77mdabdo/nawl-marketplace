import asyncio, json, os, re
from playwright.async_api import async_playwright
B="http://127.0.0.1:8765/"
boards=json.load(open('site/canvas.json'))['boards']
WV=open('node_modules/web-vitals/dist/web-vitals.iife.js').read()
BUDGET={'Main':450,'Category':350,'Product':300,'Cart':250,'Checkout':250,'Chat':150,'DHome':450,'DProduct':300,'DCity':450,'Welcome':450,'VHome':300}
async def main():
    # link audit: every href and src across all pages must resolve on the server
    import urllib.request
    bad=set()
    for f in boards:
        h=open('site/'+f).read()
        for u in set(re.findall(r'(?:href|src)="([^"#:]+)"',h)+re.findall(r'url\(([^)]+)\)',h)):
            u=u.strip('\'"')
            if u.startswith(('http','data:','mailto','tel','javascript')) or not u: continue
            if not os.path.exists('site/'+u.split('?')[0]): bad.add((f,u))
    print('broken internal links or assets:',sorted(bad))
    res={}
    async with async_playwright() as p:
        b=await p.chromium.launch(executable_path='/usr/bin/google-chrome')
        for name,kb in BUDGET.items():
            bd=boards[name+'.dc.html']; mobile=bd['w']<500
            ctx=await b.new_context(viewport={'width':390 if mobile else 1440,'height':844 if mobile else 900},device_scale_factor=2 if mobile else 1)
            pg=await ctx.new_page(); cdp=await ctx.new_cdp_session(pg)
            await cdp.send('Network.enable'); await cdp.send('Network.emulateNetworkConditions',{'offline':False,'latency':150,'downloadThroughput':1.6e6/8,'uploadThroughput':750e3/8})
            await cdp.send('Emulation.setCPUThrottlingRate',{'rate':4})
            total=[0]; cdp.on('Network.loadingFinished',lambda e: total.__setitem__(0,total[0]+e['encodedDataLength']))
            await pg.add_init_script(WV+";window.__v={};['onLCP','onCLS','onFCP'].forEach(k=>webVitals[k](m=>window.__v[m.name]=m.value,{reportAllChanges:true}))")
            await pg.goto(B+name+'.dc.html',wait_until='load'); await pg.wait_for_timeout(1500)
            await pg.mouse.click(5,5); await pg.wait_for_timeout(300)
            v=await pg.evaluate('window.__v'); res[name]=dict(kb=round(total[0]/1024),budget=kb,**{k:round(x,3) for k,x in v.items()})
            await ctx.close()
        await b.close()
    json.dump(res,open('out/perf.json','w'),indent=1)
    for k,r in res.items():
        flag=[]
        if r['kb']>r['budget']: flag.append('OVER WEIGHT')
        if r.get('LCP',0)>2500: flag.append('LCP>2.5s')
        if r.get('CLS',0)>0.1: flag.append('CLS>0.1')
        print(f"{k:9} {r['kb']:5} KB / {r['budget']} KB   LCP {r.get('LCP',0):7.0f} ms   CLS {r.get('CLS',0):.3f}   FCP {r.get('FCP',0):6.0f}  {' '.join(flag)}")
asyncio.run(main())
