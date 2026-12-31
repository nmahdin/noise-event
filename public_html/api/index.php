<?php
declare(strict_types=1);
ini_set('display_errors','0');
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
function respond(array $data=[], int $status=200): void {
    http_response_code($status);
    echo json_encode($data,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
    exit;
}
if ($_SERVER['REQUEST_METHOD']!=='POST'||explode(';',$_SERVER['CONTENT_TYPE']??'')[0]!=='application/json') respond([],403);
if (isset($_SERVER['HTTP_ORIGIN']) && !in_array($_SERVER['HTTP_ORIGIN'],['https://'.$_SERVER['HTTP_HOST'],'http://'.$_SERVER['HTTP_HOST']],true)) respond(['error'=>'origin'],403);
$action=$_GET['action']??'';
if(!in_array($action,['manage','rsvp','check','cards','host','status','form','survey'],true))respond([],404);
$d=json_decode(file_get_contents('php://input',false,null,0,8192),true);
if(!is_array($d))respond([],400);
// api در public_html/api/index.php است؛ دو پله بالا یعنی ریشهٔ پروژه که noise-private کنارش است.
$dir=dirname(__DIR__,2).'/noise-private';
function run(string $query,array $args=[]):PDOStatement {
    global $db;
    $stmt=$db->prepare($query);
    $stmt->execute($args);
    return $stmt;
}
/* بررسی وجود ستون پیش از مهاجرت؛ PRAGMA روی جدولِ نبوده فهرست خالی می‌دهد. */
function hasColumn(string $table,string $column):bool {
    global $db;
    return in_array($column,array_column($db->query('PRAGMA table_info('.$table.')')->fetchAll(),'name'),true);
}
function setting(string $key):string {
    $value=run('SELECT value FROM settings WHERE key=?',[$key])->fetchColumn();
    return $value===false?'':(string)$value;
}
function rsvpMode():string {
    if(setting('ended')==='1')return 'ended';
    if(setting('full')==='1')return 'full';
    return 'open';
}
/* کدهای خطای SQLite به پیام قابل‌فهم تبدیل می‌شوند تا پیام «دیتابیس» مبهم نماند. */
function dbReason(Throwable $e): string {
    if(!$e instanceof PDOException||!isset($e->errorInfo[1]))return 'internal';
    // ۱۹ یعنی تعارض یکتایی (همین شماره یا کد هم‌زمان ثبت شده)، ۱ یعنی خطای کوئری یا جدول ناقص.
    $map=[1=>'schema',5=>'busy',6=>'busy',8=>'readonly',10=>'io',11=>'corrupt',13=>'diskfull',14=>'cantopen',19=>'conflict',26=>'corrupt'];
    return $map[(int)$e->errorInfo[1]]??'database';
}
/* پیام واقعی خطا فقط در پوشهٔ خصوصی نوشته می‌شود، نه در پاسخ عمومی. */
function dbLog(Throwable $e,string $code): void {
    global $dir;
    $line=date('c').' '.$code.' '.preg_replace('/\R+/',' ',$e->getMessage()).' @ '.($_GET['action']??'').PHP_EOL;
    if(!is_string($dir??null)||!is_dir($dir)||!is_writable($dir)){error_log(trim($line));return;}
    $file=$dir.'/db-error.log';
    if(@filesize($file)>262144)@rename($file,$file.'.1');
    @file_put_contents($file,$line,FILE_APPEND|LOCK_EX);
}
function digits(string $n):string {
    return strtr($n,array_combine(preg_split('//u','۰۱۲۳۴۵۶۷۸۹٠١٢٣٤٥٦٧٨٩',-1,PREG_SPLIT_NO_EMPTY),str_split('01234567890123456789')));
}
try {
    if(PHP_VERSION_ID<80100) respond(['error'=>'version'],503);
    if(!extension_loaded('pdo_sqlite'))respond(['error'=>'sqlite'],503);
    if(!is_readable($dir.'/config.php')) respond(['error'=>'config'],503);
    try { $config=require $dir.'/config.php'; } catch(Throwable $e){respond(['error'=>'syntax'],503);}
    if(!is_array($config))respond(['error'=>'syntax'],503);
    if(!is_writable($dir)||(file_exists($dir.'/noise.sqlite')&&!is_writable($dir.'/noise.sqlite')))respond(['error'=>'write'],503);
    if($action==='manage'||$action==='check'){
        $pw=$config['password']??'';
        if(!is_string($pw)||preg_match_all('/./us',$pw)<6)respond(['error'=>'password'],503);
    }
    umask(0077);
    $db=new PDO('sqlite:'.$dir.'/noise.sqlite',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_STRINGIFY_FETCHES=>false]);
    $db->exec('PRAGMA busy_timeout=5000');
    // WAL یعنی خواندن و نوشتن هم‌زمان، بدون قفل‌شدن صفحه‌ها هنگام ازدحام پذیرش.
    // اگر هاست WAL را نپذیرد (دیسک شبکه‌ای یا فایل فقط‌خواندنی) سایت از کار نمی‌افتد و با journal پیش‌فرض کار می‌کند.
    try {
        $db->exec('PRAGMA journal_mode=WAL');
        $db->exec('PRAGMA synchronous=NORMAL');
    } catch (Throwable $e) { dbLog($e,'wal'); }
    $db->exec('PRAGMA temp_store=MEMORY');
    $db->exec('CREATE TABLE IF NOT EXISTS invites(id INTEGER PRIMARY KEY, phone TEXT NOT NULL UNIQUE,first_name TEXT NOT NULL,last_name TEXT NOT NULL,created INTEGER NOT NULL,code TEXT NOT NULL UNIQUE,receipt TEXT NOT NULL,contacted INTEGER NOT NULL DEFAULT 0,entered INTEGER,inviter TEXT)');
    /* همهٔ جدول‌ها پیش از هر مهاجرت ساخته می‌شوند؛ اگر ALTER روی جدولِ ساخته‌نشده اجرا شود،
       درخواست با «no such table» شکست می‌خورد و ساختن بقیهٔ جدول‌ها هم نیمه‌کاره می‌ماند. */
    $db->exec('CREATE TABLE IF NOT EXISTS limits(bucket TEXT PRIMARY KEY,hits INTEGER,expires INTEGER)');
    $db->exec("CREATE TABLE IF NOT EXISTS parties(owner INTEGER PRIMARY KEY,kind TEXT,ref TEXT,pin TEXT);
    CREATE TABLE IF NOT EXISTS people(code TEXT PRIMARY KEY,owner INTEGER,name TEXT,child INTEGER,entered INTEGER,departed INTEGER);
    CREATE TABLE IF NOT EXISTS moves(id INTEGER PRIMARY KEY,code TEXT,stamp INTEGER,direction TEXT);
    CREATE TABLE IF NOT EXISTS hosts(ref TEXT PRIMARY KEY,label TEXT);
    CREATE TABLE IF NOT EXISTS settings(key TEXT PRIMARY KEY,value TEXT);
    CREATE TABLE IF NOT EXISTS survey_questions(id INTEGER PRIMARY KEY,kind TEXT NOT NULL,prompt TEXT NOT NULL,options TEXT NOT NULL DEFAULT '',required INTEGER NOT NULL DEFAULT 0,position INTEGER NOT NULL DEFAULT 0);
    CREATE TABLE IF NOT EXISTS survey_answers(id INTEGER PRIMARY KEY,created INTEGER NOT NULL,code TEXT,ref TEXT,token TEXT);
    CREATE TABLE IF NOT EXISTS survey_values(answer INTEGER NOT NULL,question INTEGER NOT NULL,value TEXT NOT NULL,PRIMARY KEY(answer,question));
    CREATE UNIQUE INDEX IF NOT EXISTS survey_code ON survey_answers(code) WHERE code IS NOT NULL;
    CREATE UNIQUE INDEX IF NOT EXISTS survey_token ON survey_answers(token) WHERE token IS NOT NULL");
    /* مهاجرت ستون‌ها: هر ستون فقط یک‌بار اضافه می‌شود و خطای مهاجرت سایت را از کار نمی‌اندازد. */
    foreach([['invites','inviter','TEXT'],['people','booth','INTEGER'],['invites','gender','TEXT'],['people','gender','TEXT']] as [$migrateTable,$migrateColumn,$migrateType]){
        try{
            if(hasColumn($migrateTable,$migrateColumn))continue;
            $db->exec('ALTER TABLE '.$migrateTable.' ADD COLUMN '.$migrateColumn.' '.$migrateType);
        }catch(Throwable $e){dbLog($e,'migrate');}
    }
    if(setting('kids_booth')===''){
        try{
            // دادهٔ قدیمی: ورود کودک همان ورود به غرفه بود.
            $db->exec('UPDATE people SET booth=entered WHERE child=1 AND entered IS NOT NULL AND booth IS NULL');
            run("INSERT INTO settings VALUES('kids_booth','1') ON CONFLICT(key) DO UPDATE SET value=excluded.value");
        }catch(Throwable $e){dbLog($e,'migrate');}
    }
    /* همراه‌های قدیمی که نامشان فقط «همراه ۱» بود، نام سرپرست را می‌گیرند؛ فقط یک‌بار. */
    if(setting('companion_names')===''){
        $adultsRows=run('SELECT p.code,p.name,i.first_name,i.last_name FROM people p JOIN invites i ON i.id=p.owner WHERE p.child=0')->fetchAll();
        foreach($adultsRows as $row){
            $name=trim((string)$row['name']);
            if(!preg_match('/^همراه\s+[۰-۹0-9]+$/uD',$name))continue;
            $full=trim($row['first_name'].' '.$row['last_name']);
            if($full==='')continue;
            run('UPDATE people SET name=? WHERE code=?',[$name.' '.$full,$row['code']]);
        }
        run("INSERT INTO settings VALUES('companion_names','1') ON CONFLICT(key) DO UPDATE SET value=excluded.value");
    }
    // ایندکس‌های لازم برای جست‌وجوهای پرتکرار پنل؛ ساختشان یک‌بار است.
    $db->exec("CREATE INDEX IF NOT EXISTS people_owner ON people(owner);
    CREATE INDEX IF NOT EXISTS people_child ON people(child);
    CREATE INDEX IF NOT EXISTS moves_code ON moves(code);
    CREATE INDEX IF NOT EXISTS invites_created ON invites(created);
    CREATE INDEX IF NOT EXISTS survey_values_question ON survey_values(question)");
    if($action==='check')respond(['ok'=>true,'journal'=>(string)run('PRAGMA journal_mode')->fetchColumn()]);
    // سؤال‌های پیش‌فرض فقط یک‌بار ساخته می‌شوند؛ بعد از آن مدیر آزاد است هر سؤالی بسازد.
    if(setting('survey_seeded')===''){
        if((int)run('SELECT COUNT(*) FROM survey_questions')->fetchColumn()===0){
            $seed=[
                ['rating','تجربهٔ کلی از رویداد چقدر بود؟','',1],
                ['rating','غرفه کودک چقدر خوب بود؟','',0],
                ['choice','کدام بخش را بیشتر دوست داشتید؟',json_encode(['پذیرش','غرفه کودک','فضای رویداد'],JSON_UNESCAPED_UNICODE),0],
                ['text','پیشنهاد یا نظر شما چیست؟','',0]
            ];
            foreach($seed as $i=>$row)run('INSERT INTO survey_questions(kind,prompt,options,required,position) VALUES(?,?,?,?,?)',[$row[0],$row[1],$row[2],$row[3],$i+1]);
        }
        run("INSERT INTO settings VALUES('survey_seeded','1') ON CONFLICT(key) DO UPDATE SET value=excluded.value");
        run("INSERT INTO settings VALUES('survey','1') ON CONFLICT(key) DO UPDATE SET value=excluded.value");
    }
    $now=time();
    if($action==='host'){
        $refHost=strtoupper(trim((string)($d['ref']??'')));
        if(!preg_match('/^[A-Z]$/D',$refHost))respond([],400);
        $lim=hash('sha256','host'.($_SERVER['REMOTE_ADDR']??'local').intdiv($now,300));
        run('INSERT INTO limits VALUES (?,1,?) ON CONFLICT(bucket) DO UPDATE SET hits=hits+1',[$lim,$now+300]);
        if((int)run('SELECT hits FROM limits WHERE bucket=?',[$lim])->fetchColumn()>60)respond([],429);
        $label=run('SELECT label FROM hosts WHERE ref=?',[$refHost])->fetchColumn();
        respond(['ref'=>$refHost,'label'=>is_string($label)?$label:null]);
    }
    if($action==='status'){
        $lim=hash('sha256','status'.($_SERVER['REMOTE_ADDR']??'local').intdiv($now,300));
        run('INSERT INTO limits VALUES (?,1,?) ON CONFLICT(bucket) DO UPDATE SET hits=hits+1',[$lim,$now+300]);
        if((int)run('SELECT hits FROM limits WHERE bucket=?',[$lim])->fetchColumn()>120)respond([],429);
        respond(['mode'=>rsvpMode(),'open'=>rsvpMode()==='open','survey'=>setting('survey')==='1']);
    }
    if($action==='form'){
        $lim=hash('sha256','form'.($_SERVER['REMOTE_ADDR']??'local').intdiv($now,300));
        run('INSERT INTO limits VALUES (?,1,?) ON CONFLICT(bucket) DO UPDATE SET hits=hits+1',[$lim,$now+300]);
        if((int)run('SELECT hits FROM limits WHERE bucket=?',[$lim])->fetchColumn()>120)respond([],429);
        $token=is_string($d['token']??null)&&preg_match('/^[a-f0-9]{36}$/D',$d['token'])?hash('sha256',$d['token']):'';
        $answered=$token!==''&&(bool)run('SELECT id FROM survey_answers WHERE token=?',[$token])->fetch();
        $questions=[];
        foreach(run('SELECT id,kind,prompt,options,required FROM survey_questions ORDER BY position,id')->fetchAll() as $q){
            $questions[]=['id'=>(int)$q['id'],'kind'=>$q['kind'],'prompt'=>$q['prompt'],
                'options'=>json_decode($q['options']?:'[]',true)?:[],'required'=>(bool)$q['required']];
        }
        respond(['open'=>setting('survey')==='1','answered'=>$answered,'questions'=>$questions]);
    }
    $bucket=hash('sha256',$action.($_SERVER['REMOTE_ADDR']??'local').intdiv($now,300));
    run('DELETE FROM limits WHERE expires<?',[$now]);
    $hits=(int)run('SELECT hits FROM limits WHERE bucket=?',[$bucket])->fetchColumn();
    /* پنل با رمز درست محدود نمی‌شود؛ فقط رمزهای اشتباه شمرده می‌شوند تا ثبت ورود در اوج ورود مهمان‌ها قفل نشود. */
    if($action==='manage'&&isset($config['password'])&&is_string($config['password'])&&is_string($d['password']??null)&&hash_equals($config['password'],$d['password'])){
        $okBucket=hash('sha256','manage-ok'.($_SERVER['REMOTE_ADDR']??'local').intdiv($now,300));
        run('INSERT INTO limits VALUES (?,1,?) ON CONFLICT(bucket) DO UPDATE SET hits=hits+1',[$okBucket,$now+300]);
        if((int)run('SELECT hits FROM limits WHERE bucket=?',[$okBucket])->fetchColumn()>600)respond([],429);
    }elseif($hits>=($action==='rsvp'?50:($action==='survey'?40:6)))respond([],429);
    if($action==='survey'){
        if(setting('survey')!=='1')respond(['error'=>'closed'],423);
        $token=is_string($d['token']??null)&&preg_match('/^[a-f0-9]{36}$/D',$d['token'])?$d['token']:'';
        if($token==='')respond([],400);
        $token=hash('sha256',$token);
        $code=strtoupper(trim(digits((string)($d['code']??''))));
        if($code!==''){
            if(!preg_match('/^[A-Z][0-9]{3}$/D',$code))respond(['error'=>'code'],422);
            if(!run('SELECT code FROM invites WHERE code=?',[$code])->fetch())respond(['error'=>'code'],422);
            if(run('SELECT id FROM survey_answers WHERE code=?',[$code])->fetch())respond(['error'=>'done'],409);
        }
        if(run('SELECT id FROM survey_answers WHERE token=?',[$token])->fetch())respond(['error'=>'done'],409);
        $raw=is_array($d['answers']??null)?$d['answers']:[];
        $given=[];
        foreach($raw as $key=>$value)$given[(int)$key]=$value;
        $values=[];
        foreach(run('SELECT id,kind,options,required FROM survey_questions')->fetchAll() as $q){
            $id=(int)$q['id'];
            $present=array_key_exists($id,$given);
            $value=$present?$given[$id]:null;
            $clean=null;
            if($q['kind']==='rating'){
                if(is_int($value)||(is_string($value)&&preg_match('/^[1-5]$/D',$value))){$clean=(int)$value;}
            }elseif($q['kind']==='choice'){
                $options=json_decode($q['options']?:'[]',true)?:[];
                if(is_string($value)&&in_array($value,$options,true))$clean=$value;
            }else{
                if(is_string($value)){
                    $text=trim($value);
                    if($text!==''&&preg_match_all('/./us',$text)<=500)$clean=$text;
                }
            }
            if($present&&$clean===null)respond(['error'=>'answer'],400);
            if($clean===null&&(int)$q['required']===1)respond(['error'=>'answer'],400);
            if($clean!==null)$values[$id]=$clean;
        }
        if(!$values)respond(['error'=>'answer'],400);
        run('INSERT INTO limits VALUES (?,1,?) ON CONFLICT(bucket) DO UPDATE SET hits=hits+1',[$bucket,$now+300]);
        $db->exec('BEGIN IMMEDIATE');
        run('INSERT INTO survey_answers(created,code,ref,token) VALUES(?,?,NULL,?)',[$now,$code!==''?$code:null,$token]);
        $id=(int)$db->lastInsertId();
        foreach($values as $question=>$value)run('INSERT INTO survey_values(answer,question,value) VALUES(?,?,?)',[$id,$question,(string)$value]);
        $db->exec('COMMIT');
        respond(['ok'=>true,'answered'=>true]);
    }
    if($action==='manage'){
        $pw=$config['password']??'';
        if(!is_string($pw)||preg_match_all('/./us',$pw)<6)respond([],503);
        if(!is_string($d['password']??null)||!hash_equals($pw,$d['password'])){
            $failBucket=hash('sha256','manage-fail'.($_SERVER['REMOTE_ADDR']??'local').intdiv($now,300));
            run('INSERT INTO limits VALUES (?,1,?) ON CONFLICT(bucket) DO UPDATE SET hits=hits+1',[$failBucket,$now+300]);
            if((int)run('SELECT hits FROM limits WHERE bucket=?',[$failBucket])->fetchColumn()>8)respond([],429);
            respond([],403);
        }

        $changed=false;
        $notice='';
        // هر چند وقت یک‌بار ردیف‌های منقضیِ جدول محدودیت پاک می‌شوند تا جدول بی‌نهایت رشد نکند.
        if(random_int(0,49)===0)run('DELETE FROM limits WHERE expires<?',[$now]);
        if(is_array($d['settings']??null)){
            $full=($d['settings']['full']??false)===true?1:0;
            $ended=($d['settings']['ended']??false)===true?1:0;
            run("INSERT INTO settings VALUES('full',?) ON CONFLICT(key) DO UPDATE SET value=excluded.value",[(string)$full]);
            run("INSERT INTO settings VALUES('ended',?) ON CONFLICT(key) DO UPDATE SET value=excluded.value",[(string)$ended]);
            $changed=true;
            $notice=$ended?'ثبت‌نام کامل بسته شد.':($full?'ثبت‌نام به دلیل تکمیل ظرفیت بسته شد.':'ثبت‌نام باز است.');
        }
        if(array_key_exists('surveyOpen',$d)){
            $open=$d['surveyOpen']===true?1:0;
            run("INSERT INTO settings VALUES('survey',?) ON CONFLICT(key) DO UPDATE SET value=excluded.value",[(string)$open]);
            $changed=true;
            $notice=$open?'نظرسنجی باز شد.':'نظرسنجی بسته شد.';
        }
        if(is_array($d['surveyQuestion']??null)){
            $q=$d['surveyQuestion'];
            $kind=is_string($q['kind']??null)?$q['kind']:'';
            if(!in_array($kind,['rating','choice','text'],true))respond([],400);
            $prompt=trim((string)($q['prompt']??''));
            if(!preg_match('/^[\p{L}\p{N}\p{M} ‌.,،:;؟?!()\-]{3,160}$/uD',$prompt))respond([],400);
            $options=[];
            if($kind==='choice'){
                foreach((array)($q['options']??[]) as $option){
                    $option=trim((string)$option);
                    if($option!==''&&preg_match('/^[\p{L}\p{N}\p{M} ‌.,و()\-]{1,60}$/uD',$option))$options[]=$option;
                }
                $options=array_values(array_unique($options));
                if(count($options)<2||count($options)>8)respond([],400);
            }
            $required=($q['required']??false)===true?1:0;
            $id=isset($q['id'])&&is_int($q['id'])?$q['id']:0;
            if($id>0){
                $old=run('SELECT kind FROM survey_questions WHERE id=?',[$id])->fetch();
                if(!$old)respond([],404);
                if($old['kind']!==$kind&&(int)run('SELECT COUNT(*) FROM survey_values WHERE question=?',[$id])->fetchColumn()>0)respond([],409);
                run('UPDATE survey_questions SET kind=?,prompt=?,options=?,required=? WHERE id=?',[$kind,$prompt,json_encode($options,JSON_UNESCAPED_UNICODE),$required,$id]);
                $notice='سؤال ویرایش شد.';
            }else{
                if((int)run('SELECT COUNT(*) FROM survey_questions')->fetchColumn()>=20)respond([],400);
                $position=(int)run('SELECT COALESCE(MAX(position),0)+1 FROM survey_questions')->fetchColumn();
                run('INSERT INTO survey_questions(kind,prompt,options,required,position) VALUES(?,?,?,?,?)',[$kind,$prompt,json_encode($options,JSON_UNESCAPED_UNICODE),$required,$position]);
                $notice='سؤال اضافه شد.';
            }
            $changed=true;
        }
        if(is_int($d['surveyQuestionDelete']??null)){
            run('DELETE FROM survey_values WHERE question=?',[$d['surveyQuestionDelete']]);
            run('DELETE FROM survey_questions WHERE id=?',[$d['surveyQuestionDelete']]);
            $changed=true;
            $notice='سؤال حذف شد.';
        }
        if(is_array($d['surveyQuestionMove']??null)&&in_array($d['surveyQuestionMove']['dir']??'',['up','down'],true)&&is_int($d['surveyQuestionMove']['id']??null)){
            $move=$d['surveyQuestionMove'];
            $list=run('SELECT id FROM survey_questions ORDER BY position,id')->fetchAll(PDO::FETCH_COLUMN);
            $index=array_search($move['id'],array_map('intval',$list),true);
            $swap=$index===false?-1:($move['dir']==='up'?$index-1:$index+1);
            if($index!==false&&$swap>=0&&$swap<count($list)){
                $a=(int)$list[$index];$b=(int)$list[$swap];
                run('UPDATE survey_questions SET position=? WHERE id=?',[$swap+1,$a]);
                run('UPDATE survey_questions SET position=? WHERE id=?',[$index+1,$b]);
                $changed=true;
            }
            $notice='ترتیب سؤال‌ها تغییر کرد.';
        }
        if(isset($d['host'])){
            if(!preg_match('/^[A-Y]$/D',$d['host'])||!preg_match('/^[\p{L}\p{M} ‌-]{2,65}$/uD',trim($d['label']??''))) respond([],400);
            run('INSERT OR IGNORE INTO hosts VALUES(?,?)',[$d['host'],trim($d['label'])]);
            $notice='لینک این حرف آماده است.';
        }
        /* ورود هم‌زمان خانواده یا گروه: ثبت‌کننده و همهٔ همراهان یک کد با هم وارد می‌شوند. */
        if(isset($d['family'])&&is_string($d['family'])){
            $fam=strtoupper(trim(digits($d['family'])));
            if(!preg_match('/^[A-Z][0-9]{3}$/D',$fam))respond(['error'=>'code'],422);
            $ownerRow=run('SELECT id,code FROM invites WHERE code=?',[$fam])->fetch();
            if(!$ownerRow||str_starts_with((string)$ownerRow['code'],'-'))respond(['error'=>'code'],422);
            $codes=array_merge([$ownerRow['code']],run('SELECT code FROM people WHERE owner=? AND child=0',[$ownerRow['id']])->fetchAll(PDO::FETCH_COLUMN));
            $db->exec('BEGIN IMMEDIATE');
            $marked=0;
            foreach($codes as $personCode){
                $marked+=run('UPDATE invites SET entered=? WHERE code=? AND entered IS NULL',[$now,$personCode])->rowCount();
                $marked+=run('UPDATE people SET entered=? WHERE code=? AND child=0 AND entered IS NULL',[$now,$personCode])->rowCount();
            }
            $db->exec('COMMIT');
            $changed=$marked>0;
            $notice=$marked>0
                ?'ورود '.strtr((string)$marked,['0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴','5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹']).' نفر از این خانواده ثبت شد.'
                :'همهٔ اعضای این خانواده قبلاً وارد شده بودند.';
        }
        /* مهمان بدون کد: فقط نام و نام خانوادگی و اگر بود نام دعوت‌کننده. */
        if(is_array($d['guest']??null)){
            $guest=$d['guest'];
            $gFirst=trim((string)($guest['first']??''));
            $gLast=trim((string)($guest['last']??''));
            $gInviter=trim((string)($guest['inviter']??''));
            foreach([$gFirst,$gLast] as $name){
                if($name===''||preg_match_all('/./us',$name)>64)respond([],400);
            }
            /* دعوت‌کننده از فهرست می‌آید: حرف A تا Y یا «Z» برای دعوت عمومی. */
            $gRef=strtoupper(trim((string)($guest['ref']??'')));
            if($gRef!==''){
                if(!preg_match('/^[A-Z]$/D',$gRef))respond([],400);
                if($gRef!=='Z'&&!run('SELECT ref FROM hosts WHERE ref=?',[$gRef])->fetch())respond(['error'=>'host'],422);
            }
            if($gInviter!==''&&preg_match_all('/./us',$gInviter)>64)respond([],400);
            /* جنسیت مهمان همان‌جا در پذیرش ثبت می‌شود: f = خانم، m = آقا */
            $gGender=in_array($guest['gender']??'',['f','m'],true)?$guest['gender']:'';
            if($gGender==='')respond([],400);
            $token=strtoupper(bin2hex(random_bytes(4)));
            $db->exec('BEGIN IMMEDIATE');
            run('INSERT INTO invites(phone,first_name,last_name,created,code,receipt,contacted,entered,inviter,gender) VALUES(?,?,?,?,?,?,?,?,?,?)',
                ['guest-'.$token,$gFirst,$gLast,$now,'-'.$token,hash('sha256',$token),2,$now,$gInviter!==''?$gInviter:null,$gGender]);
            $guestId=(int)$db->lastInsertId();
            run('INSERT INTO parties VALUES(?,?,?,?)',[$guestId,'مهمان',$gRef,'']);
            $db->exec('COMMIT');
            $changed=true;
            $notice='مهمان بدون کد ثبت شد: '.$gFirst.' '.$gLast;
        }
        /* کودک مهمان در غرفه: نام و نام خانوادگی کودک + شمارهٔ تماس همراه. */
        if(is_array($d['guestKid']??null)){
            $kid=$d['guestKid'];
            $kFirst=trim((string)($kid['first']??''));
            $kLast=trim((string)($kid['last']??''));
            foreach([$kFirst,$kLast] as $name){
                if($name===''||preg_match_all('/./us',$name)>64)respond([],400);
            }
            $kPhone=preg_replace('/^(?:[+]98|0098)/','0',str_replace([' ','-'],'',digits((string)($kid['phone']??''))));
            if(!preg_match('/^09[0-9]{9}$/D',$kPhone))respond(['error'=>'phone'],422);
            /* جنسیت کودک مهمان: f = دختر، m = پسر */
            $kGender=in_array($kid['gender']??'',['f','m'],true)?$kid['gender']:'';
            if($kGender==='')respond([],400);
            $db->exec('BEGIN IMMEDIATE');
            // کد آزاد داخل تراکنش گرفته می‌شود تا دو غرفه هم‌زمان کد یکسان نگیرند.
            $freeKid=null;
            for($i=0;$i<900;$i++){
                $candidate=(string)random_int(100,999);
                if(!run('SELECT code FROM people WHERE code=?',[$candidate])->fetch()&&!run('SELECT code FROM invites WHERE code=?',[$candidate])->fetch()){$freeKid=$candidate;break;}
            }
            if($freeKid===null){$db->exec('ROLLBACK');respond([],507);}
            $ownerRow=run('SELECT id FROM invites WHERE phone=?',[$kPhone])->fetch();
            if($ownerRow){
                $ownerId=(int)$ownerRow['id'];
                $added='کودک به پروندهٔ همین شماره اضافه شد.';
            }else{
                $token=strtoupper(bin2hex(random_bytes(4)));
                run('INSERT INTO invites(phone,first_name,last_name,created,code,receipt,contacted) VALUES(?,?,?,?,?,?,?)',
                    [$kPhone,'همراه کودک',$kLast,$now,'-G'.$token,hash('sha256',$token),2]);
                $ownerId=(int)$db->lastInsertId();
                run('INSERT INTO parties VALUES(?,?,?,?)',[$ownerId,'مهمان کودک','','']);
                $added='همراه کودک با همین شماره ثبت شد.';
            }
            run('INSERT INTO people(code,owner,name,child,gender) VALUES(?,?,?,1,?)',[$freeKid,$ownerId,$kFirst.' '.$kLast,$kGender]);
            $db->exec('COMMIT');
            $changed=true;
            $notice='کودک مهمان ثبت شد: '.$kFirst.' '.$kLast.' — کد '.$freeKid.'؛ '.$added;
        }
        /* ورود انتخابی: سرپرست و هر همراه یا کودکی که در پذیرش «حاضر» علامت خورده است. */
        if(is_array($d['enterCodes']??null)&&$d['enterCodes']){
            if(count($d['enterCodes'])>60)respond([],400);
            $codes=[];
            foreach($d['enterCodes'] as $raw){
                if(!is_string($raw))respond([],400);
                $c=strtoupper(trim(digits($raw)));
                if(!preg_match('/^[A-Z][0-9]{3}$/D',$c)&&!preg_match('/^[0-9]{3}$/D',$c))respond([],400);
                $codes[$c]=$c;
            }
            $db->exec('BEGIN IMMEDIATE');
            $marked=0;
            foreach(array_values($codes) as $c){
                $marked+=run('UPDATE invites SET entered=? WHERE code=? AND entered IS NULL',[$now,$c])->rowCount();
                $marked+=run('UPDATE people SET entered=? WHERE code=? AND entered IS NULL',[$now,$c])->rowCount();
            }
            $db->exec('COMMIT');
            $changed=$marked>0;
            $notice=$marked>0
                ?'ورود '.strtr((string)$marked,['0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴','5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹']).' نفر ثبت شد.'
                :'این افراد قبلاً وارد شده بودند.';
        }
        if(isset($d['code'])&&preg_match('/^[A-Z][0-9]{3}$/D',$d['code'])){
            $changed=run('UPDATE invites SET entered=? WHERE code=? AND entered IS NULL',[$now,$d['code']])->rowCount()===1
                ||run('UPDATE people SET entered=? WHERE code=? AND child=0 AND entered IS NULL',[$now,$d['code']])->rowCount()===1;
        }
        if(is_int($d['id']??null)&&in_array($d['contacted']??null,[0,2,4],true))
            run('UPDATE invites SET contacted=? WHERE id=?',[$d['contacted'],$d['id']]);
        if(isset($d['move'])){
            $child=$d['child']??'';
            if(!preg_match('/^[0-9]{3}$/D',$child)||!in_array($d['move'],['in','out'],true)||($d['verified']??false)!==true)respond([],400);
            $db->exec('BEGIN IMMEDIATE');
            $k=run('SELECT p.* FROM people p WHERE p.child=1 AND p.code=?',[$child])->fetch();
            if(!$k)$notice='کودک پیدا نشد.';
            /* ورود به غرفه: ورود به برنامه را دست نمی‌زند، و اگر کودک هنوز وارد برنامه نشده بود همان لحظه ثبت می‌شود. */
            elseif($d['move']==='in'&&(empty($k['booth'])||$k['departed'])){
                run('UPDATE people SET booth=?,departed=NULL,entered=CASE WHEN entered IS NULL THEN ? ELSE entered END WHERE code=?',[$now,$now,$child]);
                $changed=true;
                $notice=empty($k['entered'])?'ورود کودک به برنامه و غرفه ثبت شد.':'ورود کودک به غرفه ثبت شد.';
            }
            /* تحویل از غرفه: کودک از غرفه بیرون می‌رود ولی ورودش به برنامه پاک نمی‌شود. */
            elseif($d['move']==='out'&&!empty($k['booth'])&&empty($k['departed'])){
                run('UPDATE people SET departed=? WHERE code=?',[$now,$child]);
                $changed=true;$notice='تحویل کودک از غرفه ثبت شد؛ ورودش به برنامه محفوظ است.';
            }else $notice='وضعیت تغییر کرده است. فهرست را بررسی کنید.';
            if($changed)run('INSERT INTO moves(code,stamp,direction) VALUES(?,?,?)',[$child,$now,$d['move']]);
            $db->exec('COMMIT');
        }
        $rows=run("SELECT i.id,phone,created,CASE WHEN contacted=3 THEN 4 WHEN contacted=1 THEN 0 ELSE contacted END contacted,first_name,last_name,code,entered,coalesce(kind,'فردی') kind,ref,inviter,gender FROM invites i LEFT JOIN parties g ON i.id=g.owner ORDER BY i.id DESC")->fetchAll();
        foreach($rows as &$row){
            // کد و شمارهٔ داخلیِ مهمان بدون کد نمایش داده نمی‌شود.
            $row['guest']=is_string($row['code'])&&str_starts_with($row['code'],'-');
            // فقط مهمان بدون کدِ بدون شماره، شماره‌اش پنهان می‌ماند؛ همراه کودک شماره دارد.
            if($row['guest']&&str_starts_with((string)$row['phone'],'guest-'))$row['phone']='';
        }
        unset($row);
        $surveyQuestions=[];
        foreach(run('SELECT id,kind,prompt,options,required,position FROM survey_questions ORDER BY position,id')->fetchAll() as $q){
            $surveyQuestions[]=['id'=>(int)$q['id'],'kind'=>$q['kind'],'prompt'=>$q['prompt'],
                'options'=>json_decode($q['options']?:'[]',true)?:[],'required'=>(bool)$q['required'],'position'=>(int)$q['position']];
        }
        $values=[];
        foreach(run('SELECT answer,question,value FROM survey_values')->fetchAll() as $v){
            $values[(int)$v['answer']][]=['question'=>(int)$v['question'],'value'=>$v['value']];
        }
        $surveyAnswers=[];
        foreach(run('SELECT id,created,code FROM survey_answers ORDER BY id DESC')->fetchAll() as $a){
            $surveyAnswers[]=['id'=>(int)$a['id'],'created'=>(int)$a['created'],'code'=>$a['code'],'values'=>$values[(int)$a['id']]??[]];
        }
        respond(['rows'=>$rows,'members'=>run('SELECT * FROM people')->fetchAll(),'hosts'=>run('SELECT * FROM hosts ORDER BY ref')->fetchAll(),'moves'=>run('SELECT * FROM moves ORDER BY id DESC LIMIT 300')->fetchAll(),'settings'=>['mode'=>rsvpMode(),'full'=>setting('full')==='1','ended'=>setting('ended')==='1'],'survey'=>['open'=>setting('survey')==='1','questions'=>$surveyQuestions,'answers'=>$surveyAnswers],'changed'=>$changed,'notice'=>$notice]);
    }
    function ticket($id,$name,$code,$existing){
        $members=run('SELECT code,name,child,gender FROM people WHERE owner=? ORDER BY rowid',[$id])->fetchAll();
        $guardian=run('SELECT gender FROM invites WHERE id=?',[$id])->fetchColumn();
        $lines=['خیابان کلاهدوز، خیابان دیباجی جنوبی','روبه‌روی پارک ارغوان، حسینیه ابن‌رضا'];
        respond(compact('name','code','members','existing','lines')+['gender'=>$guardian,'address'=>implode('، ',$lines),'map'=>'https://nshn.ir/sbvQJ1PxRcxE']);
    }
    if($action==='cards'){
        $phone=preg_replace('/^(?:[+]98|0098)/','0',str_replace([' ','-'],'',digits((string)($d['phone']??''))));
        if(!preg_match('/^09[0-9]{9}$/D',$phone))respond([],400);
        $target=hash('sha256','cards-phone'.$phone.intdiv($now,300));
        foreach([$bucket,$target] as $limit){
            run('INSERT INTO limits VALUES (?,1,?) ON CONFLICT(bucket) DO UPDATE SET hits=hits+1',[$limit,$now+300]);
            if(run('SELECT hits FROM limits WHERE bucket=?',[$limit])->fetchColumn()>6)respond([],429);
        }
        /* بازیابی کارت‌ها فقط با شمارهٔ موبایل ثبت‌نام؛ کد لازم نیست. */
        $r=run('SELECT id,first_name,last_name,code FROM invites WHERE phone=? AND code NOT LIKE \'-%\' ORDER BY id DESC',[$phone])->fetch();
        if(!$r)respond([],403);
        ticket($r['id'],$r['first_name'].' '.$r['last_name'],$r['code'],true);
    }
    foreach(['first','last','phone','token'] as $key)if(!is_string($d[$key]??null))respond([],400);
    $first=trim($d['first']);$last=trim($d['last']);
    // فقط پر بودن و طول معقول؛ سخت‌گیری روی حروف برداشته شد.
    foreach([$first,$last] as $name){
        if($name==='')respond([],400);
        if(preg_match_all('/./us',$name)>64)respond([],400);
    }
    $phone=preg_replace('/^(?:[+]98|0098)/','0',str_replace([' ','-'],'',digits($d['phone'])));
    if(!preg_match('/^09[0-9]{9}$/D',$phone)||!preg_match('/^[-a-f0-9]{36}$/D',$d['token']))respond([],400);
    run('INSERT INTO limits VALUES (?,1,?) ON CONFLICT(bucket) DO UPDATE SET hits=hits+1',[$bucket,$now+300]);
    $receipt=hash('sha256',$d['token']);

    $kind=$d['kind']??'فردی';
    /* جنسیت سرپرست: f = خانم، m = آقا */
    $gender=in_array($d['gender']??'',['f','m'],true)?$d['gender']:'';
    if($gender==='')respond([],400);
    /* همراهان جدا: {f: خانم‌ها, m: آقاها}؛ count فقط برای سازگاری با نسخهٔ قبلی است. */
    $guests=$d['guests']??null;
    $girls=$boys=0;
    if(is_array($guests)){
        $girls=$guests['f']??0;$boys=$guests['m']??0;
        if(!is_int($girls)||!is_int($boys)||$girls<0||$boys<0||$girls+$boys>49)respond([],400);
    }else{
        $count=$d['count']??0;
        if(!is_int($count)||$count<0||$count>49)respond([],400);
        $girls=$count;
    }
    $count=$girls+$boys;
    /* نام همراه‌ها با نام و نام خانوادگی سرپرست ذخیره می‌شود: «همراه ۱ سارا احمدی». */
    $adults=[];
    $order=[['f',$girls],['m',$boys]];
    $index=0;
    foreach($order as [$g,$n]){
        for($i=0;$i<$n;$i++){
            $index++;
            $adults[]=['name'=>'همراه '.strtr((string)$index,['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹']).' '.$first.' '.$last,'gender'=>$g];
        }
    }
    /* کودکان: [{name, gender}] با تفکیک دختر و پسر */
    $kidsInput=$d['kids']??[];
    if(!is_array($kidsInput))respond([],400);
    $kids=[];
    foreach($kidsInput as $k){
        if(is_string($k))$kids[]=['name'=>$k,'gender'=>$gender];
        elseif(is_array($k)){
            $n=trim((string)($k['name']??''));
            $g=in_array($k['gender']??'',['f','m'],true)?$k['gender']:'';
            if($g==='')respond([],400);
            $kids[]=['name'=>$n,'gender'=>$g];
        }else respond([],400);
    }
    if(!in_array($kind,['فردی','خانوادگی و گروهی','خانوادگی','گروهی'],true)||count($adults)>49||count($kids)>20||($kind==='فردی'&&($adults||$kids)))respond([],400);
    foreach($kids as $kid){
        if($kid['name']===''||preg_match_all('/./us',$kid['name'])>64)respond([],400);
    }
    $ref=$d['ref']??'';
    if(!is_string($ref)||!preg_match('/^[A-Z]$/D',$ref))$ref='';
    $db->exec('BEGIN IMMEDIATE');
    function nextCode(bool $kid):string { global $ref;
        $size=$kid?900:(1000);$offset=random_int(0,$size-1);
        for($i=0;$i<$size;$i++){
            $n=($offset+$i)%$size;
            $code=$kid?(string)(100+$n):($ref?:'Z').sprintf('%03d',$n%1000);
            if(!run('SELECT code FROM invites WHERE code=? UNION ALL SELECT code FROM people WHERE code=?',[$code,$code])->fetch())return $code;
        }
        throw new OverflowException();
    }
    $r=run('SELECT * FROM invites WHERE phone=?',[$phone])->fetch();
    $existing=(bool)$r;
    if(!$r){
        $mode=rsvpMode();
        if($mode!=='open'){$db->exec('ROLLBACK');respond(['error'=>$mode],423);}
        if($ref&&!run('SELECT ref FROM hosts WHERE ref=?',[$ref])->fetch()){$db->exec('ROLLBACK');respond([],422);}
        $code=nextCode(false);
        run('INSERT INTO invites(phone,first_name,last_name,code,created,receipt,gender) VALUES(?,?,?,?,?,?,?)',[$phone,$first,$last,$code,$now,$receipt,$gender]);
        $id=(int)$db->lastInsertId();
        run('INSERT INTO parties VALUES(?,?,?,?)',[$id,$kind,$ref,'']);
        foreach($adults as $person)
            run('INSERT INTO people(code,owner,name,child,gender) VALUES(?,?,?,?,?)',[nextCode(false),$id,$person['name'],0,$person['gender']]);
        foreach($kids as $kid)
            run('INSERT INTO people(code,owner,name,child,gender) VALUES(?,?,?,?,?)',[nextCode(true),$id,$kid['name'],1,$kid['gender']]);
    }else{
        if(!hash_equals($r['receipt'],$receipt)||$r['first_name']!==$first||$r['last_name']!==$last){$db->exec('ROLLBACK');respond([],409);}
        $id=$r['id'];$code=$r['code'];
    }
    $db->exec('COMMIT');
    ticket($id,$first.' '.$last,$code,$existing);
}catch(OverflowException $e){if(isset($db)&&$db->inTransaction())$db->rollBack();respond([],507);}
catch(Throwable $e){
    if(isset($db)&&$db instanceof PDO&&$db->inTransaction())$db->rollBack();
    $code=dbReason($e);
    dbLog($e,$code);
    respond(['error'=>$code],500);
}
