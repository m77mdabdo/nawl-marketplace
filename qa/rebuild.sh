cd "$(dirname "$0")" && python3 - <<'PY'
import re,os,shutil
P='../design/canvas-project/'
M={os.path.splitext(f)[0]:f for f in os.listdir('site/assets')}
for f in os.listdir(P):
    if not f.endswith('.dc.html'): continue
    h=open(P+f).read()
    for b in set(re.findall(r'/_blob/([0-9a-f]+)',h)): h=h.replace('/_blob/'+b,'assets/'+M[b])
    h=re.sub(r'<link rel="stylesheet" href="https://fonts.googleapis[^>]*>','<link rel="stylesheet" href="assets/fonts.css">',h)
    open('site/'+f,'w').write(h.replace('<script src="./support.js"></script>',''))
shutil.copy(P+'canvas.json','site/canvas.json'); print('site rebuilt')
PY
