from playwright.sync_api import sync_playwright
from pathlib import Path
import sys,os
root='https://fithaircare.vn'
with sync_playwright() as w:
 browser=w.chromium.launch(channel='chrome',args=['--host-resolver-rules=MAP fithaircare.vn 51.79.53.190'])
 ctx=browser.new_context(viewport={'width':1440,'height':920},reduced_motion='reduce')
 p=ctx.new_page();p.set_default_timeout(45000)
 errors=[]
 p.on('pageerror',lambda e:errors.append(str(e)[:120]))
 p.on('response',lambda r:errors.append([r.status,r.url.split('?')[0]]) if r.status>=400 and r.url.startswith(root) else None)
 p.goto(root,wait_until='domcontentloaded');print('Guest:',p.title())
 p.goto(root+'/wp-login.php',wait_until='domcontentloaded')
 p.fill('#user_login','admin')
 p.fill('#user_pass',(Path.home()/'.fit-handover/wordpress.txt').read_text().splitlines()[2])
 p.locator('#wp-submit').click()
 p.wait_for_url('**/wp-admin/**',wait_until='commit')
 print('Login OK')
 for url in ['/','/cua-hang/','/gio-hang/','/kien-thuc/','/so-sanh/','/thanh-phan/','/tra-cuu-don-hang/']:
  resp=p.goto(root+url,wait_until='domcontentloaded',timeout=90000)
  print(url,resp.status,p.title()[:76])
  if url=='/':
   p.evaluate('document.fonts.ready')
   for width in [1440,1024,768,390,320]:
    p.set_viewport_size({'width':width,'height':896});p.wait_for_timeout(400)
    print(width,p.evaluate('document.documentElement.scrollWidth'),p.locator('h1').count())
    if width in [1440,390]:
     p.screenshot(path=f'/tmp/fit-stage-{width}.jpg')
   p.set_viewport_size({'width':1440,'height':920})
  if url=='/cua-hang/':
   print('Products',p.locator('.product, .fit-product-card').count())
 print('Errors',errors[:12])
