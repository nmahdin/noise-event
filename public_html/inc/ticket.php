<?php
if (!isset($title)) {
    http_response_code(404);
    exit;
}
$root = $root ?? './';
?>
<section class="block narrow" id="ticket" hidden>
  <div class="panel center">
    <h2 id="ticketTitle">ثبت‌نام انجام شد!</h2>
    <p id="address"></p>
    <p><a id="map" href="#" target="_blank" rel="noopener">مشاهدهٔ مکان در نشان ↗</a></p>
    <small id="warning"></small>
    <div class="cards-pick">
      <label for="cards">کارت چه کسی را می‌خواهی؟</label>
      <select id="cards"></select>
    </div>
    <canvas id="card" width="1000" height="1320" role="img" aria-label="کارت ورود"></canvas>
    <button id="save" type="button">ذخیرهٔ تصویر کارت</button>
    <small id="hint">کارت را ذخیره کن و موقع ورود، تصویر یا کدش را نشان بده.</small>
    <p><a href="<?= $root ?>lookup/">بعداً با کد و شمارهٔ موبایل کارت‌ها را بگیر</a></p>
  </div>
</section>
