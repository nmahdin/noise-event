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
if(!in_array($action,['manage','rsvp','check','cards','host','status'],true))respond([],404);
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
function setting(string $key):string {
    $value=run('SELECT value FROM settings WHERE key=?',[$key])->fetchColumn();
    return $value===false?'':(string)$value;
}
function rsvpMode():string {
    if(setting('ended')==='1')return 'ended';
    if(setting('full')==='1')return 'full';
    return 'open';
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
    $db->exec('CREATE TABLE IF NOT EXISTS invites(id INTEGER PRIMARY KEY, phone TEXT NOT NULL UNIQUE,first_name TEXT NOT NULL,last_name TEXT NOT NULL,created INTEGER NOT NULL,code TEXT NOT NULL UNIQUE,receipt TEXT NOT NULL,contacted INTEGER NOT NULL DEFAULT 0,entered INTEGER)');
    $db->exec('CREATE TABLE IF NOT EXISTS limits(bucket TEXT PRIMARY KEY,hits INTEGER,expires INTEGER)');
    $db->exec("CREATE TABLE IF NOT EXISTS parties(owner INTEGER PRIMARY KEY,kind TEXT,ref TEXT,pin TEXT);
    CREATE TABLE IF NOT EXISTS people(code TEXT PRIMARY KEY,owner INTEGER,name TEXT,child INTEGER,entered INTEGER,departed INTEGER);
    CREATE TABLE IF NOT EXISTS moves(id INTEGER PRIMARY KEY,code TEXT,stamp INTEGER,direction TEXT);
    CREATE TABLE IF NOT EXISTS hosts(ref TEXT PRIMARY KEY,label TEXT);
    CREATE TABLE IF NOT EXISTS settings(key TEXT PRIMARY KEY,value TEXT)");
    if($action==='check')respond(['ok'=>true]);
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
        respond(['mode'=>rsvpMode(),'open'=>rsvpMode()==='open']);
    }
    $bucket=hash('sha256',$action.($_SERVER['REMOTE_ADDR']??'local').intdiv($now,300));
    run('DELETE FROM limits WHERE expires<?',[$now]);
    $hits=(int)run('SELECT hits FROM limits WHERE bucket=?',[$bucket])->fetchColumn();
    if($hits>=($action==='rsvp'?50:6))respond([],429);
    if($action==='manage'){
        $pw=$config['password']??'';
        if(!is_string($pw)||preg_match_all('/./us',$pw)<6)respond([],503);
        if(!is_string($d['password']??null)||!hash_equals($pw,$d['password'])){
            run('INSERT INTO limits VALUES (?,1,?) ON CONFLICT(bucket) DO UPDATE SET hits=hits+1',[$bucket,$now+300]);
            respond([],403);
        }

        $changed=false;
        $notice='';
        if(is_array($d['settings']??null)){
            $full=($d['settings']['full']??false)===true?1:0;
            $ended=($d['settings']['ended']??false)===true?1:0;
            run("INSERT INTO settings VALUES('full',?) ON CONFLICT(key) DO UPDATE SET value=excluded.value",[(string)$full]);
            run("INSERT INTO settings VALUES('ended',?) ON CONFLICT(key) DO UPDATE SET value=excluded.value",[(string)$ended]);
            $changed=true;
            $notice=$ended?'ثبت‌نام کامل بسته شد.':($full?'ثبت‌نام به دلیل تکمیل ظرفیت بسته شد.':'ثبت‌نام باز است.');
        }
        if(isset($d['host'])){
            if(!preg_match('/^[A-Y]$/D',$d['host'])||!preg_match('/^[\p{L}\p{M} ‌-]{2,65}$/uD',trim($d['label']??''))) respond([],400);
            run('INSERT OR IGNORE INTO hosts VALUES(?,?)',[$d['host'],trim($d['label'])]);
            $notice='لینک این حرف آماده است.';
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

            elseif($d['move']==='in'&&!$k['entered']||$d['move']==='in'&&$k['departed']){
                run('UPDATE people SET entered=?,departed=NULL WHERE code=?',[$now,$child]);
                $changed=true;$notice='ورود کودک ثبت شد.';
            }elseif($d['move']==='out'&&$k['entered']&&!$k['departed']){
                run('UPDATE people SET departed=? WHERE code=?',[$now,$child]);
                $changed=true;$notice='خروج کودک ثبت شد.';
            }else $notice='وضعیت تغییر کرده است. فهرست را بررسی کنید.';
            if($changed)run('INSERT INTO moves(code,stamp,direction) VALUES(?,?,?)',[$child,$now,$d['move']]);
            $db->exec('COMMIT');
        }
        $rows=run("SELECT i.id,phone,created,CASE WHEN contacted=3 THEN 4 WHEN contacted=1 THEN 0 ELSE contacted END contacted,first_name,last_name,code,entered,coalesce(kind,'فردی') kind,ref FROM invites i LEFT JOIN parties g ON i.id=g.owner ORDER BY i.id DESC")->fetchAll();
        respond(['rows'=>$rows,'members'=>run('SELECT * FROM people')->fetchAll(),'hosts'=>run('SELECT * FROM hosts ORDER BY ref')->fetchAll(),'moves'=>run('SELECT * FROM moves ORDER BY id DESC')->fetchAll(),'settings'=>['mode'=>rsvpMode(),'full'=>setting('full')==='1','ended'=>setting('ended')==='1'],'changed'=>$changed,'notice'=>$notice]);
    }
    function ticket($id,$name,$code,$existing){
        $members=run('SELECT code,name,child FROM people WHERE owner=? ORDER BY rowid',[$id])->fetchAll();
        $lines=['خیابان کلاهدوز، خیابان دیباجی جنوبی','روبه‌روی پارک ارغوان، حسینیه ابن‌رضا'];
        respond(compact('name','code','members','existing','lines')+['address'=>implode('، ',$lines),'map'=>'https://nshn.ir/sbvQJ1PxRcxE']);
    }
    if($action==='cards'){
        $phone=preg_replace('/^(?:[+]98|0098)/','0',str_replace([' ','-'],'',digits((string)($d['phone']??''))));
        $code=strtoupper(trim(digits((string)($d['code']??''))));
        if(!preg_match('/^09[0-9]{9}$/D',$phone)||!preg_match('/^[A-Z][0-9]{3}$/D',$code))respond([],400);
        $target=hash('sha256','cards-phone'.$phone.intdiv($now,300));
        foreach([$bucket,$target] as $limit){
            run('INSERT INTO limits VALUES (?,1,?) ON CONFLICT(bucket) DO UPDATE SET hits=hits+1',[$limit,$now+300]);
            if(run('SELECT hits FROM limits WHERE bucket=?',[$limit])->fetchColumn()>6)respond([],429);
        }
        $r=run('SELECT id,first_name,last_name FROM invites WHERE phone=? AND code=?',[$phone,$code])->fetch();
        if(!$r)respond([],403);
        ticket($r['id'],$r['first_name'].' '.$r['last_name'],$code,true);
    }
    foreach(['first','last','phone','token'] as $key)if(!is_string($d[$key]??null))respond([],400);
    $first=trim($d['first']);$last=trim($d['last']);
    foreach([$first,$last] as $name)if(!preg_match("/^\\p{L}[\\p{L}\\p{M} ‌'-]{1,64}$/uD",$name))respond([],400);
    $phone=preg_replace('/^(?:[+]98|0098)/','0',str_replace([' ','-'],'',digits($d['phone'])));
    if(!preg_match('/^09[0-9]{9}$/D',$phone)||!preg_match('/^[-a-f0-9]{36}$/D',$d['token']))respond([],400);
    run('INSERT INTO limits VALUES (?,1,?) ON CONFLICT(bucket) DO UPDATE SET hits=hits+1',[$bucket,$now+300]);
    $receipt=hash('sha256',$d['token']);

    $kind=$d['kind']??'فردی';
    $count=$d["count"]??(is_array($d["guests"]??[])?count($d["guests"]??[]):0);
    if(!is_int($count)||$count<0||$count>49)respond([],400);
    $adults=[];
    for($i=1;$i<=$count;$i++)$adults[]='همراه '.strtr((string)$i,['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹']);
    $kids=$d['kids']??[];
    if(!is_array($adults)||!is_array($kids)||!in_array($kind,['فردی','خانوادگی و گروهی','خانوادگی','گروهی'],true)||count($adults)>49||count($kids)>20||($kind==='فردی'&&($adults||$kids)))respond([],400);
    foreach($kids as $n)if(!is_string($n)||!preg_match('/^\p{L}[\p{L}\p{M} ‌-]{1,64}$/uD',$n))respond([],400);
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
        run('INSERT INTO invites(phone,first_name,last_name,code,created,receipt) VALUES(?,?,?,?,?,?)',[$phone,$first,$last,$code,$now,$receipt]);
        $id=(int)$db->lastInsertId();
        run('INSERT INTO parties VALUES(?,?,?,?)',[$id,$kind,$ref,'']);
        foreach([$adults,$kids] as $idx=>$names)foreach($names as $n)
            run('INSERT INTO people(code,owner,name,child) VALUES(?,?,?,?)',[nextCode((bool)$idx),$id,$n,$idx]);
    }else{
        if(!hash_equals($r['receipt'],$receipt)||$r['first_name']!==$first||$r['last_name']!==$last){$db->exec('ROLLBACK');respond([],409);}
        $id=$r['id'];$code=$r['code'];
    }
    $db->exec('COMMIT');
    ticket($id,$first.' '.$last,$code,$existing);
}catch(OverflowException $e){$db->exec('ROLLBACK');respond([],507);}
catch(Throwable $e){respond(['error'=>'database'],500);}
