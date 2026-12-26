<?php header("Cache-Control: no-store");header("Content-Type: text/html; charset=utf-8"); ?>
<!doctype html><html dir="rtl" lang="fa"><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="icon" type="image/svg+xml" href="./favicon.svg"><title>رویداد نویز | یک انتخاب متفاوت در نیمه‌شعبان</title><style>@font-face{font-family:noise;src:url(./Regular.ttf)}@font-face{font-family:light;src:url(./Light.ttf)}*{box-sizing:border-box}body{margin:auto;width:min(92%,1220px);background:#171c23;color:#faf3e6;font:1.28rem/1.65 light,sans-serif;--g:#d8fa32}nav,section,.row,form{display:flex;align-items:center;justify-content:space-between;gap:1rem}nav{padding:22px 0;border-bottom:1px solid #676b68}nav img{width:106px}nav img:last-child{width:96px}nav span{font-size:1.08rem}section{min-height:calc(100svh - 110px);padding:36px 0;gap:5%}article{width:49%}figure{width:46%;margin:0;position:relative}figure img{display:block;width:100%;box-shadow:-10px 10px var(--g)}h1,h2,b{font:normal clamp(1.7rem,3.55vw,3.35rem)/1.45 noise;margin:0}h2{font-size:2rem;color:var(--g)}strong,em{color:var(--g);font-style:normal;font-weight:400}p{margin:14px 0}button,a,input{font:1.15rem/1.55 light,sans-serif;border:0;padding:13px 18px;background:var(--g);color:#171c23;cursor:pointer;text-decoration:none}button:hover,a:hover{background:#fff8e9}input{width:100%;min-width:0;background:#faf3e6;cursor:text;direction:ltr;font:1.15rem/1.65 light}button{white-space:nowrap}button.primary{font:1.42rem noise;padding:18px 26px;margin-top:12px}button.primary:after{content:'←';margin-right:30px;font:1.4rem light}.row{border-block:1px solid #697077;padding:14px 0;margin-top:16px;flex-wrap:wrap}small,label,output{display:block;font:1rem/1.9 light,sans-serif}form{margin:10px 0;gap:8px}a.link{padding:0;background:none;color:var(--g);border-bottom:1px dashed}output{color:var(--g)}[hidden]{display:none!important}table{width:100%;font:1rem/2 light;text-align:right;border-collapse:collapse}td,th{border-bottom:1px solid #575d61;padding:10px 4px}td button{font:1rem light}main{max-width:920px;margin:36px auto;overflow:auto}footer{margin:25px 0}details{margin-top:24px}summary{cursor:pointer;color:var(--g)}@media(max-width:760px){body{width:89%;font-size:1.15rem}nav img,nav img:last-child{width:72px}nav span{font-size:.87rem}section{flex-direction:column-reverse;justify-content:center;gap:32px;padding:24px 0;min-height:auto}article{width:100%}figure{width:min(72vw,330px)}h1{font-size:6.25vw}article.start{text-align:center}.open figure{display:none}.row{gap:4px}button.primary{width:100%}button{padding:13px 11px}h2{font-size:1.7rem}nav{gap:5px}input{padding:12px 6px}td button{padding:10px 5px}table{font-size:.89rem}}#tiles{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;max-width:380px;margin:18px auto}#tiles button{background:#faf3e6;color:#171c23;font:2rem light;height:76px}#tiles .lit,#tiles button:enabled:hover{background:var(--g)}#tiles button:disabled{opacity:1}#join{display:grid;grid-template-columns:1fr 1fr;gap:12px}#join>*:nth-child(n+3){grid-column:1/-1}input[type=text],input[type=search]{direction:rtl;font-family:light}#card{display:block;width:min(100%,360px);margin:18px auto}#done{text-align:center}.open:has(#done:not([hidden])) figure{display:none}#done{width:min(100%,660px);margin:auto}#desk{overflow:auto}#desk table{min-width:665px}#desk b{font:bold 1.2rem light;color:var(--g)}#gate{max-width:470px;margin:8vh auto}output{white-space:pre-line}#skip{display:block;background:transparent;color:#faf3e6;text-decoration:underline;margin:10px auto;font-size:1rem}#game{text-align:center}.tip{font-family:light;font-size:1rem}#result{color:var(--g)}canvas{border:1px solid #636c73}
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
@media(max-width:760px){nav>span{font-size:1.08rem}nav span span{display:block;font:clamp(.82rem,3.5vw,1.1rem) light}nav em{display:none}nav img,nav img:last-child{width:16vw}figure{width:min(81vw,360px)}.buzz span{font-size:3.85cqw}#join label,#join small{font-size:1rem}#join input{padding-inline:8px}#filter{flex-wrap:wrap}#check input{width:50%}}nav>span{font-size:clamp(1rem,2vw,1.65rem)}fieldset{min-width:0;border:1px solid #6c7375;padding:12px}#join select,#join input{width:100%}#join input[type=checkbox]{width:auto}#join label{display:block;margin:6px 0}#join>small{grid-column:1/-1}#join #kind{grid-column:1/-1}#join>label:nth-child(4){grid-column:2}#join>label:nth-child(3){grid-column:1}#options,.bar{display:flex;flex-wrap:wrap;gap:8px;margin:12px 0}#options{justify-content:center}#options button:first-child,.bar button{background:#2c343e;color:white;border:1px solid #6b7479}#options button:hover,.bar button:hover,.bar .on{background:var(--g);color:#171c23}progress{width:100%;accent-color:var(--g)}#game{margin:auto;max-width:560px}#game p{min-height:4em}#cards{margin-top:16px}select{font-family:light}#desk td,#desk th{white-space:nowrap}td a{display:inline-block;margin:4px;padding:4px 10px}summary{cursor:pointer}td details{margin:0}dialog{background:#202731;color:white;width:min(94vw,480px);border:1px solid #d8fa32}dialog::backdrop{background:#000b}dialog input[type=checkbox]{width:auto}#desk button{font-size:1rem}#links p{overflow-wrap:anywhere}#links input{max-width:240px}#desk .scroll{max-height:62vh}th{position:sticky;top:0;background:#303842}#desk main,main{max-width:1400px}#desk #counts{line-height:1.9}.bar select{padding:10px}#pin{direction:ltr}#desk #result{white-space:pre-line} 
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
</style><nav><img src="./n.svg" alt="نویز"><span>یک انتخاب متفاوت در نیمه‌شعبان</span><img src="./m.svg" alt="ممتد"></nav><section><article class="start"><h1>همه دنبال توجه تو اند!<br><strong>تو کدام را انتخاب می‌کنی؟</strong></h1><p>بین این همه اعلان، یک دعوت برای تو هست.</p><button class="primary">شروع حراج توجه</button><button id="returnCards">قبلاً ثبت‌نام کردم، نمایش کارت‌ها</button></article>
<article hidden id="lookup"><h2>کارت‌های ثبت‌نام</h2><form id="retrieve"><label>کد فرد یا سرپرست<input name="code" maxlength="4" placeholder="M123" required></label><label>موبایل ثبت‌نام<input name="phone" type="tel" autocomplete="tel" required></label><button>نمایش کارت‌ها</button><small id="lookupStatus" role="status"></small></form><button class="back">بازگشت به صفحه اول</button></article>
<article hidden id="game"><strong id="balance"></strong><progress id="meter" max="100"></progress><small>حراج توجه<br>سه پیشنهاد، یک بودجه. اگر برنده بشی، مبلغ پیشنهادت رو می‌پردازی.</small><h2 id="topic"></h2><p style="white-space:pre-line" aria-live="polite" id="prompt"></p><div id="options"></div><button hidden id="next"></button><button id="skip">رفتن به ثبت‌نام بدون بازی</button></article><article hidden id="invite"><button class="back">بازگشت به صفحه اول</button><h2>به نویز دعوتی!</h2><p>میان این همه صدا، چقدر حواسمان به امام زمان هست؟</p><div class="row"><strong>جمعه ۲۵ دی ۱۴۰۵</strong><span>ساعت حضور <em>۱۸:۰۰</em></span></div><p>برای دریافت نشانی و کارت ورود ثبت‌نام کن. اگر کودک همراهته، گزینهٔ خانوادگی و گروهی رو انتخاب کن.</p>
<form id="join"><select id="kind" name="kind" aria-label="نوع ثبت‌نام"><option>فردی</option><option>خانوادگی و گروهی</option></select><small>مشخصات ثبت‌کننده یا سرپرست</small><label>نام<input type="text" name="first" autocomplete="given-name" required maxlength="45"></label><label>نام خانوادگی<input type="text" name="last" autocomplete="family-name" required maxlength="65"></label><label>شماره موبایل<input type="tel" name="phone" inputmode="tel" autocomplete="tel" placeholder="09xx xxx xxxx" required maxlength="20"></label><fieldset id="group"><legend>همراهان</legend><label>تعداد همراهان بدون خودت و کودکان<input type="number" min="0" max="49" inputmode="numeric" id="na"></label><label>غرفه کودک (۴ سال به بالا)<br>تعداد کودکان<input type="number" min="0" max="20" inputmode="numeric" id="nk"></label><div id="children"></div><label id="consent"><input type="checkbox" id="agree"> سرپرست این کودکان هستم و با ثبت نامشان برای غرفه موافقم.</label><strong id="total"></strong></fieldset><small>اطلاعاتت برای هماهنگی و ورود به همین برنامه ذخیره می‌شه.</small><button>ثبت‌نام و دریافت کارت ورود</button></form><output role="status"></output></article>
<article hidden id="done"><button class="back">بازگشت به صفحه اول</button><h2>ثبت‌نامت انجام شد!</h2><p id="address"></p><a id="map" class="link" target="_blank" rel="noopener">مشاهدهٔ مکان در نشان ↗</a><p id="warning"></p><select id="cards" aria-label="انتخاب کارت"></select><canvas id="card" width="1000" height="1320" role="img"></canvas><button id="save">ذخیره ثبت‌نام</button><small id="hint">کارت رو ذخیره کن و موقع ورود، تصویر یا کدش رو نشون بده.</small></article><figure><div class="buzz"><span>خبر فوری!</span><span>۱۲ نفر پستت رو پسندیدن!</span><span>کجایی؟ چرا جواب نمی‌دی؟</span><span>جایزهٔ امروزت رو بگیر!</span><span>زوم‌پلاس ویدیوی جدیدی منتشر کرد<br>«۵ تکنولوژی که آینده رو تغییر می‌دن!»</span><span>امشب میای؟</span><span>فقط ۱۰ دقیقه تا پایان تخفیف!</span><span>این فرصت رو از دست نده!</span></div><img src="./a.webp" alt="پاکت دعوت سبز میان اعلان‌ها"></figure></section><script defer src="./qr.js"></script><script>const q=s=>document.querySelector(s);function reason(err){
let msg={config:'فایل config.php از پوشهٔ خصوصی خوانده نشد. مسیر یا دسترسی آن را بررسی کنید.',syntax:'ساختار فایل config.php درست نیست.',password:'در config.php یک رمز مدیریت با حداقل ۶ کاراکتر تعیین کنید.',sqlite:'افزونهٔ pdo_sqlite برای نسخهٔ PHP همین زیردامنه فعال نیست.',write:'PHP اجازهٔ نوشتن در پوشهٔ خصوصی یا فایل دیتابیس را ندارد.',database:'باز کردن یا نوشتن دیتابیس ناموفق بود. دسترسی پوشه و فضای هاست را بررسی کنید.',origin:'دامنهٔ درخواست با دامنهٔ سرور یکسان نیست.',version:'نسخهٔ PHP زیردامنه را به ۸٫۳ تغییر دهید.', '404':'فایل api.php کنار index.php اصلی پیدا نشد.', '503':'رمز مدیریت و تنظیمات هاست را بررسی کنید.', '500':'خطای داخلی PHP. گزارش خطای هاست را بررسی کنید.'}
return msg[err.message]||(/^HTTP [0-9]+$/.test(err.message)?'پاسخ نامعتبر از api.php با کد '+err.message:'ارتباط با سرور برقرار نشد. اتصال و آدرس سایت را بررسی کنید.')}
async function send(path,data){const r=await fetch("./api.php?action="+path.slice(1),{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(data)});let body;try{body=await r.json()}catch{throw Error('HTTP '+r.status)}if(!r.ok)throw Error(body.error||r.status);return body}(function guest(){
let token='',budget=100,round=0,spent=[],bid=0
const rounds=[
['خبر فوری!','همه درباره‌ش حرف می‌زنن…','خبر فوری این بود که تیتر، چند ثانیه از توجهت رو گرفت.'],
['جایزهٔ امروزت رو بگیر!','تا چند لحظهٔ دیگه فرصت داری.','برنده شدی! جایزه‌ات یک اعلان تازه‌ست.'],
['یک پیام از دوستت','امشب چند دقیقه وقت داری؟','دلم می‌خواد یه کم با هم حرف بزنیم.']]
function show(id){document.querySelectorAll('article').forEach(el=>el.hidden=el!==q(id));q('section').className='open';window.scrollTo(0,0)}
q('.primary').onclick=()=>{show('#game');present()}
q('#skip').onclick=()=>show('#invite')
function present(){
q('#balance').textContent=budget+' از ۱۰۰ واحد توجه'
q('#meter').value=budget
q('#options').replaceChildren()
if(round===3||!budget){
q('#topic').textContent='حواست کجا رفت؟'
q('#prompt').textContent=spent.join('\n')+' — '+budget+' واحد برای خودت موند. اگه از اول می‌دونستی پشت هر اعلان چیه، باز همین‌قدر خرج می‌کردی؟'
q('#next').textContent='باز کردن دعوت‌نامه';q('#next').hidden=false;q('#next').onclick=()=>show('#invite');q('#skip').hidden=true;return}
let [title,desc,answer]=rounds[round],price=[20,40,20][round]
q('#topic').textContent=title;q('#prompt').textContent=desc+' برای باز کردنش چند واحد پیشنهاد می‌دی؟'
q('#next').hidden=true
for(let n of [0,20,40,60].filter(n=>n<=budget)){
let b=document.createElement('button');b.textContent=n?n+' واحد':'رد می‌کنم';q('#options').append(b)
b.onclick=()=>{let cost=n>=price?n:0;budget-=cost;spent.push(title+' '+cost);q('#balance').textContent=budget+' از ۱۰۰ واحد توجه';q('#meter').value=budget
q('#prompt').textContent=!n?'این اعلان رو رد کردی. توجهت پیش خودت موند.':cost?answer+' هزینهٔ انتخابت '+cost+' واحد بود.':'حداقل پیشنهاد '+price+' واحد بود. چیزی ازت کم نشد.'
q('#options').replaceChildren();round++;q('#next').hidden=false;q('#next').textContent=round===3||!budget?'نتیجهٔ حراج':'اعلان بعدی';q('#next').onclick=present}
}}
const kind=q('#kind')
function count(field,box,label){
let n=Number(field.value);if(!Number.isInteger(n)||n<0||n>+field.max)return
while(box.children.length>n)box.lastChild.remove()
while(box.children.length<n){let l=document.createElement('label'),i=document.createElement('input');l.textContent=label+' '+(box.children.length+1);i.required=true;i.type='text';i.maxLength=65;i.minLength=2;l.append(i);box.append(l)}}
function sync(){let solo=kind.value==='فردی';q('#group').hidden=solo;q('#group').disabled=solo
count(q('#nk'),q('#children'),'نام کودک')
q('#consent').hidden=!+q('#nk').value;q('#agree').required=!!+q('#nk').value
q('#total').textContent='تعداد کل با احتساب شما  '+(1+Number(q('#na').value)+Number(q('#nk').value))+' نفر'}
for(let e of [kind,q('#na'),q('#nk')])e.oninput=e.onchange=sync
sync()
function names(id){return kind.value==='فردی'?[]:Array.from(document.querySelectorAll(id+' input'),e=>e.value.trim())}
q('#join').onsubmit=async e=>{e.preventDefault();let data=Object.fromEntries(new FormData(e.target)),o=q('#invite output'),b=q('#join button')
if(!window.isSecureContext){o.textContent='برای ثبت‌نام، سایت را با https باز کن.';return}if(!normalize(data.phone)){o.textContent='شماره را با ۰۹ و در ۱۱ رقم وارد کن.';return}
if(!token){let bytes=window.crypto.getRandomValues(new Uint8Array(18));token=Array.from(bytes,x=>x.toString(16).padStart(2,'0')).join('')}
try{token=localStorage.getItem('noise-receipt')||token;localStorage.setItem('noise-receipt',token)}catch{}
sync();if(!e.target.reportValidity())return
data.count=kind.value==='فردی'?0:Number(q('#na').value);data.kids=names('#children');data.ref=(new URLSearchParams(location.search).get('ref')||'').toUpperCase()
b.disabled=true;o.textContent='در حال ثبت…'
try{let ticket=await send('/rsvp',{...data,token});o.textContent='';await display(ticket)}
catch(err){o.textContent=({'422':'لینک دعوت معتبر نیست. با دعوت‌کننده تماس بگیر.','507':'ظرفیت کدها تکمیل شده است.','409':'این شماره قبلاً ثبت شده. برای دریافت مجدد کارت با برگزارکننده تماس بگیر.','400':'نام و نام خانوادگی را کامل و با حروف وارد کن.','429':'کمی بعد دوباره تلاش کن.'})[err.message]||reason(err)}finally{b.disabled=false}}
q('#returnCards').onclick=()=>show('#lookup')
document.querySelectorAll('.back').forEach(b=>b.onclick=()=>location.reload())
q('#retrieve').onsubmit=async e=>{
 e.preventDefault()
 let out=q('#lookupStatus'),button=q('#retrieve button')
 if(!window.isSecureContext){out.textContent='صفحه را با HTTPS باز کن.';return}
 button.disabled=true;out.textContent='در حال دریافت کارت‌ها…'
 try{let ticket=await send('/cards',Object.fromEntries(new FormData(e.target)));out.textContent='';await display(ticket)}
 catch(err){out.textContent=err.message==='429'?'پنج دقیقه بعد دوباره امتحان کن.':['400','403'].includes(err.message)?'کد و شماره موبایل ثبت‌کننده را بررسی کن.':reason(err)}
 finally{button.disabled=false}
}
async function display(ticket){
q('#done h2').textContent=ticket.existing?'کارت‌های ثبت‌نام':'ثبت‌نامت انجام شد!'
q('#address').textContent=ticket.address;q('#map').href=ticket.map;show('#done');let list=[ticket,...ticket.members];let sel=q('#cards');sel.replaceChildren();list.forEach((v,i)=>sel.add(new Option((v.child?'غرفه — ':'')+v.name+' — '+v.code,i)))
q('#warning').textContent=(ticket.existing?'ثبت قبلی شما نمایش داده شد. برای تغییر با برگزارکننده تماس بگیرید. ':'')+'کارت هر نفر را جدا انتخاب و ذخیره کن.'
sel.onchange=()=>{let v=list[sel.value];return draw({...v,guardian:v===ticket&&ticket.members.length>0,qr:ticketQR(v.code),lines:v.child?['غرفه کودک','برای تحویل، حضور سرپرست الزامی است']:ticket.lines})};await sel.onchange()}
async function draw(t){
let c=q('#card'),x=c.getContext('2d');c.setAttribute('aria-label','کارت ورود '+t.code)
if(document.fonts)await document.fonts.ready
x.fillStyle='#faf3e6';x.fillRect(0,0,1000,1320);x.fillStyle='#d8fa32';x.fillRect(0,0,1000,194);x.fillStyle='#171c23';x.textAlign='center';x.direction='rtl'
function line(s,y,font){x.font=font;x.fillText(s,500,y,910)}
line(t.child?'غرفه کودک':t.guardian?'کارت سرپرست':'کارت ورود به نویز',127,'84px noise');line(t.name,294,'60px light');line('جمعه ۲۵ دی ۱۴۰۵    |    ساعت حضور ۱۸:۰۰',386,'42px light')
x.fillStyle='white';x.fillRect(210,430,580,580);x.fillStyle='#171c23'
t.qr.forEach((row,i)=>row.forEach((v,j)=>{if(v)x.fillRect(290+j*20,510+i*20,20,20)}))
x.direction='ltr';line(t.code,1120,'bold 116px monospace');x.direction='rtl';line(t.lines[0],1210,'40px light');line(t.lines[1],1270,'40px light')
q('#save').onclick=()=>{let a=document.createElement('a');a.download='Noise-'+t.code+'.png';a.href=c.toDataURL();a.click();q('#hint').textContent='اگر دانلود شروع نشد، از کارت اسکرین‌شات بگیر.'}}
})();function normalize(x){if(typeof x!=='string')return '';let n=x.replace(/[۰-۹٠-٩]/g,d=>d.charCodeAt(0)%16).replace(/[ -]/g,'').replace(/^(?:[+]98|0098)/,'0');return /^09[0-9]{9}$/.test(n)?n:''}</script></html>