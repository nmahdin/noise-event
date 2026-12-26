<?php header("Cache-Control: no-store");header("Content-Type: text/html; charset=utf-8"); ?>
<!doctype html><html dir="rtl" lang="fa"><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="icon" type="image/svg+xml" href="../favicon.svg"><title>رویداد نویز | یک انتخاب متفاوت در نیمه‌شعبان</title><style>@font-face{font-family:noise;src:url(../Regular.ttf)}@font-face{font-family:light;src:url(../Light.ttf)}*{box-sizing:border-box}body{margin:auto;width:min(92%,1220px);background:#171c23;color:#faf3e6;font:1.28rem/1.65 light,sans-serif;--g:#d8fa32}nav,section,.row,form{display:flex;align-items:center;justify-content:space-between;gap:1rem}nav{padding:22px 0;border-bottom:1px solid #676b68}nav img{width:106px}nav img:last-child{width:96px}nav span{font-size:1.08rem}section{min-height:calc(100svh - 110px);padding:36px 0;gap:5%}article{width:49%}figure{width:46%;margin:0;position:relative}figure img{display:block;width:100%;box-shadow:-10px 10px var(--g)}h1,h2,b{font:normal clamp(1.7rem,3.55vw,3.35rem)/1.45 noise;margin:0}h2{font-size:2rem;color:var(--g)}strong,em{color:var(--g);font-style:normal;font-weight:400}p{margin:14px 0}button,a,input{font:1.15rem/1.55 light,sans-serif;border:0;padding:13px 18px;background:var(--g);color:#171c23;cursor:pointer;text-decoration:none}button:hover,a:hover{background:#fff8e9}input{width:100%;min-width:0;background:#faf3e6;cursor:text;direction:ltr;font:1.15rem/1.65 light}button{white-space:nowrap}button.primary{font:1.42rem noise;padding:18px 26px;margin-top:12px}button.primary:after{content:'←';margin-right:30px;font:1.4rem light}.row{border-block:1px solid #697077;padding:14px 0;margin-top:16px;flex-wrap:wrap}small,label,output{display:block;font:1rem/1.9 light,sans-serif}form{margin:10px 0;gap:8px}a.link{padding:0;background:none;color:var(--g);border-bottom:1px dashed}output{color:var(--g)}[hidden]{display:none!important}table{width:100%;font:1rem/2 light;text-align:right;border-collapse:collapse}td,th{border-bottom:1px solid #575d61;padding:10px 4px}td button{font:1rem light}main{max-width:920px;margin:36px auto;overflow:auto}footer{margin:25px 0}details{margin-top:24px}summary{cursor:pointer;color:var(--g)}@media(max-width:760px){body{width:89%;font-size:1.15rem}nav img,nav img:last-child{width:72px}nav span{font-size:.87rem}section{flex-direction:column-reverse;justify-content:center;gap:32px;padding:24px 0;min-height:auto}article{width:100%}figure{width:min(72vw,330px)}h1{font-size:6.25vw}article.start{text-align:center}.open figure{display:none}.row{gap:4px}button.primary{width:100%}button{padding:13px 11px}h2{font-size:1.7rem}nav{gap:5px}input{padding:12px 6px}td button{padding:10px 5px}table{font-size:.89rem}}#tiles{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;max-width:380px;margin:18px auto}#tiles button{background:#faf3e6;color:#171c23;font:2rem light;height:76px}#tiles .lit,#tiles button:enabled:hover{background:var(--g)}#tiles button:disabled{opacity:1}#join{display:grid;grid-template-columns:1fr 1fr;gap:12px}#join>*:nth-child(n+3){grid-column:1/-1}input[type=text],input[type=search]{direction:rtl;font-family:light}#card{display:block;width:min(100%,360px);margin:18px auto}#done{text-align:center}.open:has(#done:not([hidden])) figure{display:none}#done{width:min(100%,660px);margin:auto}#desk{overflow:auto}#desk table{min-width:665px}#desk b{font:bold 1.2rem light;color:var(--g)}#gate{max-width:470px;margin:8vh auto}output{white-space:pre-line}#skip{display:block;background:transparent;color:#faf3e6;text-decoration:underline;margin:10px auto;font-size:1rem}#game{text-align:center}.tip{font-family:light;font-size:1rem}#result{color:var(--g)}canvas{border:1px solid #636c73}
nav>span{font:clamp(1.1rem,2vw,1.75rem) noise;text-align:center}nav span span{font:inherit}
#join input,#join small,#join label,output,td,th,input,small{font:1.17rem/1.65 light}
#join input{font-size:1.35rem}#join input[type=text]{direction:rtl}
.buzz{position:absolute;inset:0;container-type:inline-size;pointer-events:none}
.open .buzz{display:none}
.buzz span{position:absolute;background:#fff7e6;color:#171c23;padding:1.4cqw 2.2cqw;font:3.55cqw/1.45 light;box-shadow:-.8cqw .9cqw #171c23;border:2px solid #171c23;transform:rotate(-4deg)}
.buzz span:nth-child(1){right:2%;top:5%;background:var(--g)}
.buzz span:nth-child(2){left:-3%;top:11%;transform:rotate(4deg)}
.buzz span:nth-child(3){right:-3%;top:23%;transform:rotate(4deg)}
.buzz span:nth-child(4){left:-4%;top:32%}
.buzz span:nth-child(5){left:1%;bottom:3%;font-size:3.25cqw;transform:rotate(3deg)}
.buzz span:nth-child(6){right:-3%;top:50%}
.buzz span:nth-child(7){right:-2%;bottom:19%}
.buzz span:nth-child(8){left:-2%;bottom:28%;transform:rotate(4deg)}
#desk{overflow:visible}main{max-width:1180px}.scroll{overflow:auto}#desk table{min-width:880px}
select{font:1.06rem light;padding:12px 12px 12px 32px;color:var(--g);border:1px solid currentColor;background:#202731;cursor:pointer;max-width:100%}
select[data-v="0"]{color:#faf3e6}select[data-v="3"]{color:#ffcb95}select[data-v="4"]{color:#ff9b9b}
#preview{width:min(100%,440px);margin:12px auto}#preview:not([hidden]){display:block}
.actions{display:flex;gap:10px;flex-wrap:wrap}.actions button{font-size:1.05rem}#desk b,#check input{font:bold 1.3rem monospace;direction:ltr;unicode-bidi:isolate;letter-spacing:.06em;text-transform:uppercase}
@media(max-width:760px){nav>span{font-size:1.08rem}nav span span{display:block;font:clamp(.82rem,3.5vw,1.1rem) light}nav em{display:none}nav img,nav img:last-child{width:16vw}figure{width:min(81vw,360px)}.buzz span{font-size:3.85cqw}#join label,#join small{font-size:1rem}#join input{padding-inline:8px}#filter{flex-wrap:wrap}#check input{width:50%}}nav>span{font-size:clamp(1rem,2vw,1.65rem)}fieldset{min-width:0;border:1px solid #6c7375;padding:12px}#join select,#join input{width:100%}#join input[type=checkbox]{width:auto}#join label{display:block;margin:6px 0}#join #kind{grid-column:1/-1}#join>label:nth-child(4){grid-column:2}#join>label:nth-child(3){grid-column:1}#options,.bar{display:flex;flex-wrap:wrap;gap:8px;margin:12px 0}#options{justify-content:center}#options button:first-child,.bar button{background:#2c343e;color:white;border:1px solid #6b7479}#options button:hover,.bar button:hover,.bar .on{background:var(--g);color:#171c23}progress{width:100%;accent-color:var(--g)}#game{margin:auto;max-width:560px}#game p{min-height:4em}#cards{margin-top:16px}select{font-family:light}#desk td,#desk th{white-space:nowrap}td a{display:inline-block;margin:4px;padding:4px 10px}summary{cursor:pointer}td details{margin:0}dialog{background:#202731;color:white;width:min(94vw,480px);border:1px solid #d8fa32}dialog::backdrop{background:#000b}dialog input[type=checkbox]{width:auto}#desk button{font-size:1rem}#links p{overflow-wrap:anywhere}#links input{max-width:240px}#desk .scroll{max-height:62vh}th{position:sticky;top:0;background:#303842}#desk main,main{max-width:1400px}#desk #counts{line-height:1.9}.bar select{padding:10px}#desk #result{white-space:pre-line} 
body input[type=checkbox],#join input[type=checkbox],#handover input[type=checkbox]{appearance:none;display:inline-grid;place-items:center;vertical-align:middle;width:24px;height:24px;padding:0;margin:6px;border:2px solid var(--g);background:#171c23;cursor:pointer}
input[type=checkbox]:checked:after{content:'';width:14px;height:14px;background:var(--g);clip-path:polygon(0 39%,35% 70%,83% 0,100% 14%,40% 100%,27% 100%,0 66%)}
input:focus-visible,button:focus-visible{outline:2px solid white;outline-offset:3px}
#returnCards,.back{display:block;color:var(--g);background:none;padding:12px 0;margin:8px 0}
#retrieve{display:grid;gap:14px;text-align:right}#retrieve input{display:block;direction:ltr;font:1.25rem monospace;margin-top:8px}
#retrieve input[name=code]{text-transform:uppercase}
#join fieldset,#join small,#join button{grid-column:1/-1}
#join fieldset{margin-block:12px;padding:18px;border:1px solid #6c7375}
#join #consent{line-height:2}#children{padding-inline:10px;border-right:3px solid var(--g)}
#counts{white-space:pre-line;columns:2;column-gap:28px}
#desk>.row,#desk>.actions,#links,#desk>.scroll{margin-block:18px}
#desk>.scroll{border-top:2px solid var(--g)}
.open:has(#invite:not([hidden])) figure,.open:has(#lookup:not([hidden])) figure{display:none}
#invite,#lookup{margin:auto;width:min(100%,620px)}
@media(max-width:760px){#returnCards{margin:auto}#counts{columns:1}}
</style><nav><img src="../n.svg" alt="نویز"><span>یک انتخاب متفاوت در نیمه‌شعبان</span><img src="../m.svg" alt="ممتد"></nav><script defer src="./exceljs.min.js"></script><script defer src="../scan.js"></script><main><h2>مدیریت دعوت‌های نویز</h2><form id="gate"><input type="password" aria-label="رمز مدیریت" autocomplete="current-password" placeholder="رمز مدیریت" required><button>ورود</button></form><output role="status"></output><div hidden id="desk"><div class="row"><span id="counts"></span><button id="exit">خروج</button></div><details id="links"><summary>لینک‌های اختصاصی دعوت</summary><small>برای هر نفر یک حرف ثابت انتخاب کن. حرف Z برای دعوت عمومی است.</small><div class="bar"><input id="host" type="text" required minlength="2" maxlength="65" placeholder="نام دعوت‌کننده"><select id="letter"></select><button id="make">ساخت لینک</button></div><div id="urls"></div></details><div class="bar"><button class="on" data-tab="all">پذیرش اصلی</button><button data-tab="kids">غرفه کودک</button></div><form id="check"><input aria-label="کد ورود" required maxlength="4" placeholder="A123 / 123" autocapitalize="characters"><button>ثبت ورود</button></form><div class="actions"><button id="scan">اسکن با دوربین</button><button onclick="document.getElementById('file').click()">خواندن عکس کارت</button><input hidden type="file" accept="image/*" id="file"></div><small>کد بزرگسال ورود را ثبت می‌کند. کد سه‌رقمی کودک فقط پرونده را باز می‌کند.</small><video id="preview" hidden muted playsinline></video><p id="result" role="status"></p><form id="filter"><input type="search" aria-label="جست‌وجو" placeholder="نام، شماره یا کد"><button id="refresh">تازه‌سازی</button><button type="button" id="csv">اکسل فهرست فعلی</button></form><div class="bar"><select id="date"></select><select id="ref"></select><select id="status"><option value="">همهٔ پیگیری‌ها</option><option>پیگیری انجام شد و می‌آید</option><option>کنسل کرده است</option><option>در انتظار پیگیری</option></select><select id="room"><option value="">همهٔ کودکان</option><option>داخل غرفه</option><option>وارد نشده</option><option>تحویل شده</option></select></div><dialog id="dialog"><h2 id="name"></h2><p id="guardian"></p><small id="history"></small><form id="handover" style="display:block"><label><input id="ok" type="checkbox" required> هویت سرپرست و ارتباط او با کودک را حضوری بررسی کردم.</label><small>در صورت مغایرت یا نبود سرپرست، کودک را تحویل ندهید.</small><button id="move"></button> <button type="button" id="close">بستن</button></form></dialog><div class="scroll"><table><thead><tr><th>نام و نام خانوادگی</th><th>شماره</th><th>کد</th><th>زمان ثبت</th><th>پیگیری</th><th>ساعت ورود</th></tr></thead><tbody></tbody></table></div></div><footer><a class="link" href="../">بازگشت به دعوت‌نامه</a></footer></main><script>const q=s=>document.querySelector(s);function reason(err){
let msg={config:'فایل config.php از پوشهٔ خصوصی خوانده نشد. مسیر یا دسترسی آن را بررسی کنید.',syntax:'ساختار فایل config.php درست نیست.',password:'در config.php یک رمز مدیریت با حداقل ۶ کاراکتر تعیین کنید.',sqlite:'افزونهٔ pdo_sqlite برای نسخهٔ PHP همین زیردامنه فعال نیست.',write:'PHP اجازهٔ نوشتن در پوشهٔ خصوصی یا فایل دیتابیس را ندارد.',database:'باز کردن یا نوشتن دیتابیس ناموفق بود. دسترسی پوشه و فضای هاست را بررسی کنید.',origin:'دامنهٔ درخواست با دامنهٔ سرور یکسان نیست.',version:'نسخهٔ PHP زیردامنه را به ۸٫۳ تغییر دهید.', '404':'فایل api.php کنار index.php اصلی پیدا نشد.', '503':'رمز مدیریت و تنظیمات هاست را بررسی کنید.', '500':'خطای داخلی PHP. گزارش خطای هاست را بررسی کنید.'}
return msg[err.message]||(/^HTTP [0-9]+$/.test(err.message)?'پاسخ نامعتبر از api.php با کد '+err.message:'ارتباط با سرور برقرار نشد. اتصال و آدرس سایت را بررسی کنید.')}
async function send(path,data){const r=await fetch("../api.php?action="+path.slice(1),{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(data)});let body;try{body=await r.json()}catch{throw Error('HTTP '+r.status)}if(!r.ok)throw Error(body.error||r.status);return body}(function admin(){
send('/check',{}).catch(err=>{q('output').textContent=reason(err)})
let password='',rows=[]
const states=['در انتظار پیگیری','پیگیری قبلی، تعیین وضعیت','پیگیری انجام شد و می‌آید','نمی‌آید','کنسل کرده است']
const clock=t=>new Date(t*1000).toLocaleTimeString('fa-IR',{timeZone:'Asia/Tehran',hour:'2-digit',minute:'2-digit',second:'2-digit',hourCycle:'h23'})
let stream,poll,decoding=false
const video=q('#preview'),scan=q('#scan'),message=q('#result'),canvas=document.createElement('canvas'),ctx=canvas.getContext('2d',{willReadFrequently:true})
function stop(){clearTimeout(poll);stream?.getTracks().forEach(t=>t.stop());stream=null;video.srcObject=null;video.hidden=true;scan.textContent='اسکن با دوربین'}
window.addEventListener('pagehide',stop)
document.addEventListener('visibilitychange',()=>{if(document.hidden)stop()})
function decode(img,w,h){
let scale=Math.min(1,1100/Math.max(w,h));canvas.width=w*scale;canvas.height=h*scale
ctx.drawImage(img,0,0,canvas.width,canvas.height)
let result=jsQR(ctx.getImageData(0,0,canvas.width,canvas.height).data,canvas.width,canvas.height,{inversionAttempts:'dontInvert'})
if(!result)return false
let code=result.data.trim().toUpperCase()
if(!/^[A-Z]?[0-9]{3}$/.test(code)){message.textContent='این کد مربوط به کارت نویز نیست.';return false}
stop();q('#check input').value=code;q('#check').requestSubmit();return true
}
function frame(){if(!stream)return;try{if(video.readyState>=2&&decode(video,video.videoWidth,video.videoHeight))return;poll=setTimeout(frame,220)}catch{stop();message.textContent='خواندن تصویر ممکن نشد. کد را وارد کن.'}}
scan.onclick=async()=>{if(stream)return stop();scan.disabled=true
try{stream=await navigator.mediaDevices.getUserMedia({video:{facingMode:{ideal:'environment'}},audio:false});video.hidden=false;video.srcObject=stream;await video.play();scan.textContent='توقف دوربین';message.textContent='کد کارت را روبه‌روی دوربین بگیر. با خواندن کد، ورود ثبت می‌شود.';frame()}catch{stop();message.textContent='دوربین در دسترس نیست. اجازهٔ دسترسی را بررسی کن یا عکس کارت را انتخاب کن.'}finally{scan.disabled=false}}
q('#file').onchange=async e=>{let f=e.target.files[0];if(!f)return;stop();let url=URL.createObjectURL(f)
try{let img=new Image();img.src=url;await img.decode();if(!decode(img,img.width,img.height))message.textContent='کد کارت خوانده نشد. عکس واضح‌تر یا کد را وارد کن.'}catch{message.textContent='تصویر قابل خواندن نیست.'}finally{URL.revokeObjectURL(url);e.target.value=''}}

q('#exit').onclick=()=>location.reload()
q('#gate').onsubmit=async e=>{e.preventDefault();if(!window.isSecureContext){q('output').textContent='برای ورود، سایت را با https باز کنید.';return}password=q('#gate input').value;await load();q('#gate input').value=''}
q('#filter').onsubmit=e=>{e.preventDefault();load()}
q('#filter input').oninput=draw
async function load(data={}){try{let result=await send('/manage',{password,...data});rows=result.rows;setup(result);q('#desk').hidden=false;q('#gate').hidden=true;q('output').textContent='';draw();return result}
catch(err){q('output').textContent=err.message==='429'?'تعداد تلاش‌ها زیاد است. چند دقیقه بعد امتحان کن.':err.message==='403'?'رمز درست نیست.':reason(err)}}
const day=t=>new Intl.DateTimeFormat('fa-IR-u-ca-persian',{year:'numeric',month:'2-digit',day:'2-digit',timeZone:'Asia/Tehran'}).format(t*1000)
const clean=s=>String(s).replace(/[۰-۹٠-٩]/g,d=>d.charCodeAt(0)%16).replace(/ي/g,'ی').replace(/ك/g,'ک').replace(/[ ‌-]/g,'').toUpperCase()
const fullname=r=>r.first_name+' '+r.last_name
const kids=r=>r.people.filter(p=>p.child)
const place=p=>p.departed?'تحویل شده':p.entered?'داخل غرفه':'وارد نشده'
const who=r=>r.ref?r.ref+' — '+(hosts.find(h=>h.ref===r.ref)?.label||''):'عمومی'
function button(label,fn){let b=document.createElement('button');b.textContent=label;b.onclick=fn;return b}
function contact(r){let box=document.createElement('details'),s=document.createElement('summary');s.textContent=r.phone;box.append(s);for(let [x,y] of [['tel:','تماس'],['sms:','پیامک']]){let a=document.createElement('a');a.textContent=y;a.href=x+r.phone;box.append(a)}return box}
let view='all',visible=[],hosts=[],moves=[],current
function tab(v){view=v;for(let b of document.querySelectorAll('[data-tab]'))b.classList.toggle('on',b.dataset.tab===v);draw()}
for(let b of document.querySelectorAll('[data-tab]'))b.onclick=()=>tab(b.dataset.tab)
for(let id of ['#date','#ref','#status','#room'])q(id).onchange=draw
function options(id,first,values){let el=q(id),v=el.value;el.replaceChildren(new Option(first,''));for(let a of values)el.add(new Option(a,a));el.value=v;if(el.selectedIndex<0)el.selectedIndex=0}
function setup(result){
hosts=result.hosts;moves=result.moves
rows.forEach(r=>r.people=result.members.filter(p=>p.owner===r.id))
options('#date','همهٔ تاریخ‌ها',[...new Set(rows.map(r=>day(r.created)))])
options('#ref','همهٔ دعوت‌کنندگان',['عمومی',...hosts.map(h=>h.ref+' — '+h.label)])
let letters=Array.from('ABCDEFGHIJKLMNOPQRSTUVWXY').filter(c=>!hosts.some(h=>h.ref===c))
q('#letter').replaceChildren(...letters.map(c=>new Option(c,c)))
q('#make').disabled=!letters.length
q('#urls').replaceChildren()
for(let h of hosts){let a=document.createElement('p'),url=new URL('../',location.href);url.searchParams.set('ref',h.ref);let list=rows.filter(r=>r.ref===h.ref);a.textContent=h.label+' — '+list.reduce((n,r)=>n+1+r.people.length,0)+' نفر ';let u=document.createElement('input');u.readOnly=true;u.value=url.href;u.onfocus=()=>u.select();a.append(u,button('کپی لینک',async()=>{try{await navigator.clipboard.writeText(u.value);q('#result').textContent='لینک کپی شد.'}catch{u.select()}}));q('#urls').append(a)}
}
q('#make').onclick=async()=>{let h=q('#host');if(!h.reportValidity())return;let res=await load({host:q('#letter').value,label:h.value.trim()});if(res){h.value='';message.textContent=res.notice}}
function identify(p,r){
current={p,r};q('#name').textContent=p.name+' — '+p.code+' — '+place(p)
q('#guardian').textContent='سرپرست '+fullname(r)+' — '+r.phone
q('#history').textContent=moves.filter(m=>m.code===p.code).map(m=>(m.direction==='in'?'ورود ':'خروج ')+day(m.stamp)+' '+clock(m.stamp)).join(' / ')
q('#move').textContent=place(p)==='داخل غرفه'?'ثبت خروج و تحویل':'ثبت ورود کودک'
q('#ok').checked=false;q('#dialog').showModal()
}
q('#close').onclick=()=>q('#dialog').close()
q('#handover').onsubmit=async e=>{e.preventDefault();let {p}=current;let b=q('#move');b.disabled=true;let res=await load({move:place(p)==='داخل غرفه'?'out':'in',child:p.code,verified:q('#ok').checked});b.disabled=false;q('#dialog').close();message.textContent=res?res.notice:'عملیات تأیید نشد.'}
q('#check').onsubmit=async e=>{e.preventDefault();let input=q('#check input'),code=clean(input.value);input.select()
if(/^\d{3}$/.test(code)){let res=await load();if(!res)return;let r=rows.find(r=>kids(r).some(p=>p.code===code));if(!r){message.textContent='کودک پیدا نشد.';return}identify(kids(r).find(p=>p.code===code),r);return}
if(!/^[A-Z]\d{3}$/.test(code)){message.textContent='کد معتبر نیست.';return}
let res=await load({code});let person=rows.flatMap(r=>[{...r,name:fullname(r)},...r.people]).find(p=>p.code===code)
message.textContent=!res?'ورود تأیید نشد':!person?'کد نامعتبر است':(res.changed?'ورود ثبت شد ✓ ':'قبلاً وارد شده است — ')+person.name+' — '+clock(person.entered)}
function draw(){
let isKid=view==='kids',txt=clean(q('#filter input').value)
q('#room').hidden=!isKid
let list=rows.filter(r=>(!q('#date').value||day(r.created)===q('#date').value)&&(!q('#ref').value||who(r)===q('#ref').value)&&(!q('#status').value||states[r.contacted]===q('#status').value)&&clean([r.phone,fullname(r),r.code,...r.people.map(p=>p.name+p.code)].join(' ')).includes(txt))
let children=list.flatMap(kids)
q('#counts').textContent=list.length+' ثبت‌نام\n'+list.reduce((a,r)=>a+1+r.people.length,0)+' نفر با کودکان\n'+children.length+' کودک\n'+children.filter(p=>p.entered&&!p.departed).length+' داخل غرفه\n'+list.reduce((a,r)=>a+Number(!!r.entered)+r.people.filter(p=>!p.child&&p.entered).length,0)+' پذیرش اصلی'
visible=list.flatMap(r=>[...(!isKid?[{name:fullname(r),code:r.code,entered:r.entered,main:true}]:[]),...r.people.filter(p=>Boolean(p.child)===isKid&&(!isKid||!q('#room').value||place(p)===q('#room').value))].map(p=>({p,r})))
let heads=isKid?['کودک','کد','وضعیت','سرپرست','موبایل','ورود','خروج','عملیات']:['نام','کد','شماره','پیگیری','تاریخ ثبت','ساعت ثبت','ساعت ورود','نوع','ثبت‌کننده','کودکان','دعوت‌کننده']
let head=q('thead tr');head.replaceChildren();heads.forEach(h=>{let th=document.createElement('th');th.textContent=h;head.append(th)})
let body=q('tbody');body.replaceChildren()
for(let {p,r} of visible){
let tr=body.insertRow(),tag=document.createElement('b');tag.textContent=p.code
let sel=document.createElement('select');for(let v of [2,4,0])sel.add(new Option(states[v],v));sel.value=r.contacted;sel.dataset.v=r.contacted;sel.onchange=async()=>{sel.disabled=true;if(!await load({id:r.id,contacted:Number(sel.value)})){sel.value=r.contacted;sel.disabled=false}}
let line=isKid?[p.name,tag,place(p),fullname(r),contact(r),p.entered?clock(p.entered):'—',p.departed?clock(p.departed):'—',button('پرونده',()=>identify(p,r))]:[p.name,tag,contact(r),p.main?sel:'تابع ثبت‌کننده',day(r.created),clock(r.created),p.entered?clock(p.entered):'—',r.kind,fullname(r),p.main?String(kids(r).length):'—',who(r)]
line.forEach(x=>tr.insertCell().append(x))
}
if(!visible.length){let c=body.insertRow().insertCell();c.colSpan=heads.length;c.textContent='موردی پیدا نشد.'}
}
q('#csv').onclick=async()=>{
let wb=new ExcelJS.Workbook(),sheet=wb.addWorksheet('نویز',{views:[{rightToLeft:true,state:'frozen',ySplit:1}]})
sheet.addRow(['نام','کد','نوع','ثبت‌کننده','موبایل','تاریخ ثبت شمسی','ساعت ثبت تهران','وضعیت پیگیری','دعوت‌کننده','تعداد کودک','ورود','خروج کودک','وضعیت کودک'])
for(let {p,r} of visible)sheet.addRow([p.name,p.code,p.child?'کودک':r.kind,fullname(r),r.phone,day(r.created),clock(r.created),states[r.contacted],who(r),p.main?kids(r).length:null,p.entered?clock(p.entered):'',p.departed?clock(p.departed):'',p.child?place(p):''])
sheet.columns.forEach(c=>c.width=24);sheet.getRow(1).font={bold:true};let a=document.createElement('a');a.href=URL.createObjectURL(new Blob([await wb.xlsx.writeBuffer()],{type:'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'}));a.download='Noise-'+view+'.xlsx';a.click();setTimeout(()=>URL.revokeObjectURL(a.href),3000)}
})()</script></html>