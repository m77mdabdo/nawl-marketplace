import asyncio
from playwright.async_api import async_playwright
async def main():
    async with async_playwright() as p:
        b=await p.chromium.launch(executable_path='/usr/bin/google-chrome')
        ctx=await b.new_context(viewport={'width':390,'height':844},device_scale_factor=2); pg=await ctx.new_page()
        await pg.goto('http://127.0.0.1:8766/Messages.dc.html'); await pg.wait_for_timeout(800)
        cdp=await ctx.new_cdp_session(pg); await cdp.send('Network.enable'); tot=[0]
        cdp.on('Network.loadingFinished',lambda e: tot.__setitem__(0,tot[0]+e['encodedDataLength']))
        await pg.goto('http://127.0.0.1:8766/Chat.dc.html'); await pg.wait_for_timeout(1500)
        print('Chat after Messages (fonts cached):',round(tot[0]/1024),'KB / budget 150 KB'); await b.close()
asyncio.run(main())
