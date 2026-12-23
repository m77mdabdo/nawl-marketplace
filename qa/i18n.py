import asyncio, json, sys
from playwright.async_api import async_playwright
B="http://127.0.0.1:8765/"
boards=json.load(open('site/canvas.json'))['boards']
JS=r"""()=>{
 const out={lang:document.documentElement.lang,dir:document.documentElement.dir,hscroll:document.documentElement.scrollWidth>innerWidth+1,
  clipped:[],small:[],mixed:false,leaks:[]};
 for(const el of document.querySelectorAll('.scr *')){
   const cs=getComputedStyle(el); if(cs.display==='none'||cs.visibility==='hidden') continue;
   if(el.children.length===0 && el.innerText && el.innerText.trim() && (cs.overflow.includes('hidden')||cs.textOverflow==='ellipsis') && el.scrollWidth>el.clientWidth+1) out.clipped.push(el.innerText.trim().slice(0,40));
 }
 for(const el of document.querySelectorAll('.scr a[href], .scr button, .scr input, .scr select, .scr [role=switch], .scr [role=checkbox]')){
   const r=el.getBoundingClientRect(); if(!r.width) continue;
   if(r.width<24||r.height<24) out.small.push(((el.innerText||el.getAttribute('aria-label')||el.tagName).trim().slice(0,25))+` ${Math.round(r.width)}x${Math.round(r.height)}`);
 }
 const t=document.querySelector('.scr').innerText;
 const ar=/[\u0660-\u0669]/.test(t), la=/(?<![A-Za-z#@.\-\/])[0-9]{2,}(?![A-Za-z])/.test(t.replace(/[A-Z]{2}[0-9]{2}[0-9 ]+/g,'').replace(/https?:\S+/g,''));
 out.mixed= ar&&la;
 for(const m of t.matchAll(/\b[a-z]+(_[a-z]+)+\b|\{\{|undefined|NaN|null\b/g)) out.leaks.push(m[0]);
 return out}"""
async def main(out):
    rows={}
    async with async_playwright() as p:
        b=await p.chromium.launch(executable_path='/usr/bin/google-chrome')
        for f,bd in boards.items():
            mobile=bd['w']<500
            pg=await b.new_page(viewport={'width':360 if mobile else bd['w'],'height':800})
            await pg.goto(B+f)
            if mobile: await pg.add_style_tag(content='.scr{width:100%!important;max-width:100%!important}')
            rows[f]=await pg.evaluate(JS); await pg.close()
        await b.close()
    json.dump(rows,open(out,'w'),ensure_ascii=False,indent=1)
    print('not ar/rtl:',[f for f,r in rows.items() if r['lang']!='ar' or r['dir']!='rtl'])
    print('horizontal scroll at 360px:',[f for f,r in rows.items() if r['hscroll']])
    print('clipped text:',{f:r['clipped'][:3] for f,r in rows.items() if r['clipped']})
    print('targets < 24px:',{f:r['small'][:4] for f,r in rows.items() if r['small']})
    print('mixed Arabic and Latin digits:',[f for f,r in rows.items() if r['mixed']])
    print('raw keys / leaks:',{f:r['leaks'] for f,r in rows.items() if r['leaks']})
asyncio.run(main(sys.argv[1] if len(sys.argv)>1 else 'out/i18n.json'))
