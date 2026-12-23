import asyncio, json, sys, csv, datetime
from playwright.async_api import async_playwright
from scenarios import FLOWS
B="http://127.0.0.1:8765/"
boards=json.load(open('site/canvas.json'))['boards']
async def run(only=None, out='out/run-report.json'):
    res=[]
    async with async_playwright() as p:
        b=await p.chromium.launch(executable_path='/usr/bin/google-chrome')
        for sid,f in FLOWS.items():
            if only and sid not in only: continue
            w=boards[f['start']+'.dc.html']['w']
            pg=await b.new_page(viewport={'width':w if w<500 else 1440,'height':900})
            errs=[]; pg.on('console',lambda m: errs.append(m.text) if m.type=='error' else None)
            await pg.goto(B+f['start']+'.dc.html'); cur=f['start']; steps=[]; status='PASS'
            for txt,exp in f['steps']:
                if txt.startswith('type:'):
                    box=pg.locator('input[aria-label="ابحث"]').first
                    await box.fill(txt[5:]); await box.press('Enter'); await pg.wait_for_load_state()
                    ok=exp+'.dc.html' in pg.url; steps.append(f'{cur} --[type {txt[5:]} + Enter]--> '+('ok' if ok else 'landed '+pg.url))
                    if not ok: status='FAIL'; break
                    cur=exp; continue
                cands=await pg.evaluate("""(t)=>[...document.querySelectorAll('a[href],button')].filter(a=>((a.innerText||'')+' '+(a.getAttribute('aria-label')||'')).includes(t)).map(a=>({href:a.getAttribute('href'),tag:a.tagName,vis:!!(a.offsetWidth||a.offsetHeight)}))""",txt)
                hit=[c for c in cands if c['href']==exp+'.dc.html' and c['vis']]
                if hit:
                    loc=pg.locator(f'a[href="{exp}.dc.html"]').filter(has_text=txt)
                    if await loc.count()==0: loc=pg.locator(f'a[href="{exp}.dc.html"][aria-label*="{txt}"]')
                    await loc.first.click(); await pg.wait_for_load_state()
                    ok=(exp+'.dc.html') in pg.url; steps.append(f'{cur} --[{txt}]--> {exp}: '+('ok' if ok else 'landed '+pg.url))
                    if not ok: status='FAIL'; break
                    cur=exp
                else:
                    status='FAIL'
                    where=[c['href'] or c['tag'] for c in cands]
                    steps.append(f'{cur} --[{txt}]--> expected {exp}: '+(f'control goes to {where}' if cands else 'no control with this text'))
                    await pg.screenshot(path=f'out/{sid}-fail.png'); break
            res.append(dict(id=sid,scenario=f['scenario'],priority=f['priority'],status=status,steps=steps,console_errors=errs))
            await pg.close()
        await b.close()
    json.dump(dict(run_at=datetime.datetime.now().isoformat(timespec='seconds'),results=res),open(out,'w'),ensure_ascii=False,indent=1)
    for r in res: print(r['status'],r['id'],r['priority'],r['scenario'],'|',r['steps'][-1] if r['status']!='PASS' else '')
    print(sum(r['status']=='PASS' for r in res),'/',len(res),'passed')
asyncio.run(run(set(sys.argv[1:]) or None))
