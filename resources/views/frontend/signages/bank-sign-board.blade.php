@extends('frontend.layout.appLayout')
@section('content')
<!-- ============================================================
 PAGE: BODY CONTENT
 Paste between your existing site header and footer.
 All styles are scoped to .hsp, so they will not affect your header, footer or other pages.
============================================================ -->
<style>
.hsp{--p:#E43D12;--ph:#f54a1e;--pd:#c02d09;--tint:#FCECE7;--dark:#050508;--dark2:#141418;--light:#f8f9fa;--card:#F9FAFB;--ink:#1a1a1e;--txt:#212121;--mute:#5b5b66;--line:#e5e7eb;--h:'Lora',Georgia,serif;--b:'Roboto',system-ui,-apple-system,sans-serif;--tr:all .4s cubic-bezier(.16,1,.3,1)}
.hsp *{box-sizing:border-box;min-width:0}
.hsp{margin:0;background:#fff;color:var(--ink);font-family:var(--b);font-size:18px;line-height:1.65;overflow-x:hidden}
.hsp img{max-width:100%;height:auto;display:block}
.hsp h1,.hsp h2,.hsp h3,.hsp h4{font-family:var(--h);margin:0}
.hsp p{margin:0 0 1em}
.hsp a{color:var(--p);font-weight:700}
.hsp .ctn{max-width:1320px;margin:0 auto;padding:0 24px}
.hsp .sec{padding:110px 0}
.hsp .sec.g{background:var(--light)}
.hsp .sec.d{background:var(--dark2);color:#fff}
.hsp .tt{font-size:38px;font-weight:600;line-height:1.28;letter-spacing:-.3px;text-align:center;max-width:900px;margin:0 auto 18px;color:var(--ink)}
.hsp .d .tt{color:#fff}
.hsp .sub{font-size:20px;line-height:1.65;color:var(--txt);text-align:center;max-width:900px;margin:0 auto 60px}
.hsp .d .sub{color:rgba(255,255,255,.78)}
.hsp .hbtn{background:var(--p);color:#fff;font-size:18px;padding:14px 34px;border-radius:8px;display:inline-flex;align-items:center;gap:12px;text-decoration:none;border:0;box-shadow:0 8px 24px rgba(228,61,18,.35);transition:var(--tr);cursor:pointer;font-family:var(--b);font-weight:700}
.hsp .hbtn:hover{background:var(--ph);transform:translateY(-2px);box-shadow:0 14px 30px rgba(228,61,18,.5)}
.hsp .hbtn.w{background:transparent;border:1.5px solid rgba(255,255,255,.5);box-shadow:none}
.hsp .hbtn.w:hover{background:var(--p);border-color:var(--p)}
.hsp :focus-visible{outline:3px solid var(--p);outline-offset:2px}
.hsp .ar{display:inline-block;transition:var(--tr)}
@media(max-width:991.98px){.hsp .sec{padding:80px 0}
.hsp .tt{font-size:32px}
.hsp .sub{font-size:18px;margin-bottom:44px}
}
@media(max-width:575.98px){.hsp .sec{padding:60px 0}
.hsp .tt{font-size:28px}
.hsp .ctn{padding:0 18px}
.hsp{font-size:17px}
}
@media (prefers-reduced-motion:reduce){.hsp *,.hsp *::before,.hsp *::after{animation:none!important;transition:none!important;scroll-behavior:auto!important}
}
.hsp .hero{position:relative;min-height:68vh;background:var(--dark);overflow:hidden;display:flex;align-items:center}
.hsp .hero picture,.hsp .hero .bg{position:absolute;inset:0}
.hsp .hero .bg img{width:100%;height:100%;object-fit:cover;object-position:center right}
.hsp .hero .ov{position:absolute;inset:0;background:linear-gradient(90deg,#050508 0%,rgba(5,5,8,.95) 32%,rgba(5,5,8,.75) 58%,rgba(5,5,8,.25) 85%,rgba(5,5,8,.1) 100%)}
.hsp .hero .ctn{position:relative;z-index:2;padding-top:90px;padding-bottom:120px;width:100%}
.hsp .hero .tb{max-width:57%}
.hsp .crumb{font-size:15px;color:rgba(255,255,255,.7);margin-bottom:22px}
.hsp .crumb a{color:#fff;text-decoration:none}
.hsp .hero h1{font-size:47px;font-weight:700;line-height:1.18;color:#fff;margin-bottom:22px;letter-spacing:-.5px}
.hsp .hero p{font-size:20px;color:#fff;margin-bottom:36px}
.hsp .hero .hb{display:flex;flex-wrap:wrap;gap:14px}
.hsp .pills{display:flex;flex-wrap:wrap;gap:10px;margin-top:40px;padding:0;list-style:none}
.hsp .pills li{background:rgba(35,16,12,.85);border:1px solid rgba(255,255,255,.16);color:#fff;font-size:15px;padding:8px 16px;border-radius:99px}
@media(max-width:991.98px){.hsp .hero h1{font-size:38px}
.hsp .hero p{font-size:18px}
.hsp .hero .tb{max-width:100%}
.hsp .hero .ov{background:linear-gradient(180deg,rgba(5,5,8,.7),rgba(5,5,8,.92))}
}
@media(max-width:575.98px){.hsp .hero h1{font-size:31px}
.hsp .hero{min-height:0}
.hsp .hero .ctn{padding-top:56px;padding-bottom:64px}
}
.hsp .intro{display:grid;grid-template-columns:minmax(0,1.25fr) minmax(0,1fr);gap:56px;align-items:center}
.hsp .intro .tx p{font-size:20px;line-height:1.68;color:var(--txt)}
.hsp .intro h2{font-size:38px;font-weight:600;line-height:1.22;color:#121214;margin-bottom:24px;letter-spacing:-.4px}
.hsp .imgw{width:100%;border-radius:28px;overflow:hidden;box-shadow:0 15px 35px rgba(0,0,0,.08);aspect-ratio:4/3}
.hsp .imgw img{width:100%;height:100%;object-fit:cover}
.hsp .def{background:var(--tint);border-left:4px solid var(--p);border-radius:12px;padding:22px 26px;margin:6px 0 24px}
.hsp .def p{margin:0;font-size:18px!important}
@media(max-width:991.98px){.hsp .intro{grid-template-columns:1fr;gap:36px}
.hsp .intro h2{font-size:32px}
.hsp .intro .tx p{font-size:18px}
.hsp .imgw{aspect-ratio:16/10;border-radius:20px}
}
@media(max-width:575.98px){.hsp .intro h2{font-size:28px}
}
.hsp .why{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:24px}
.hsp .wc{background:#fff;border:1px solid #f0f0f5;border-radius:20px;padding:32px 34px;transition:var(--tr)}
.hsp .wc:hover{border-color:rgba(228,61,18,.3);transform:translateY(-4px);box-shadow:0 12px 30px rgba(0,0,0,.06)}
.hsp .wc svg{width:46px;height:46px;stroke:var(--p);fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;margin-bottom:16px}
.hsp .wc h3{font-size:22px;font-weight:600;color:var(--p);margin-bottom:10px;line-height:1.3}
.hsp .wc p{font-size:18px;color:var(--txt);margin:0}
@media(max-width:991.98px){.hsp .why{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media(max-width:640px){.hsp .why{grid-template-columns:1fr;gap:16px}
.hsp .wc{padding:22px 22px 24px;display:grid;grid-template-columns:40px 1fr;column-gap:14px}
.hsp .wc svg{width:36px;height:36px;margin:0;grid-row:span 2}
.hsp .wc h3{font-size:20px;margin-bottom:6px}
.hsp .wc p{font-size:16.5px}
}
.hsp .cards{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:26px}
.hsp .fc{background:var(--card);border:1px solid #e1e1e166;border-radius:15px;overflow:hidden;display:flex;flex-direction:column;transition:var(--tr)}
.hsp .fc:hover{transform:translateY(-6px);box-shadow:0 18px 40px rgba(0,0,0,.08);border-color:rgba(228,61,18,.3)}
.hsp .fc .im{aspect-ratio:16/9;overflow:hidden}
.hsp .fc .im img{width:100%;height:100%;object-fit:cover;transition:transform .6s}
.hsp .fc:hover .im img{transform:scale(1.04)}
.hsp .fc .bd{padding:24px 24px 0;flex:1;display:flex;flex-direction:column}
.hsp .fc h3{font-size:24px;font-weight:600;color:var(--p);margin-bottom:14px;line-height:1.25}
.hsp .fc p{font-size:18px;color:var(--txt);margin-bottom:12px}
.hsp .fc ul{margin:0 0 18px;padding-left:20px;font-size:16.5px;color:var(--txt)}
.hsp .fc li{margin:4px 0}
.hsp .fc .lk{margin-top:auto;margin-bottom:24px;color:var(--p);text-decoration:none;font-size:17px;font-weight:700;display:inline-flex;gap:8px}
.hsp .fc .lk:hover{color:var(--pd)}
@media(max-width:991.98px){.hsp .cards{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media(max-width:640px){.hsp .cards{grid-template-columns:1fr}
}
.hsp .jr{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(8,minmax(0,1fr));position:relative}
.hsp .jr::before{content:"";position:absolute;top:31px;left:6%;right:6%;height:2px;background:repeating-linear-gradient(90deg,rgba(255,255,255,.45) 0 10px,transparent 10px 18px)}
.hsp .jr li{text-align:center;padding:0 8px;position:relative}
.hsp .jr .dt{width:64px;height:64px;margin:0 auto 16px;border-radius:50%;background:var(--dark2);border:2px solid rgba(255,255,255,.35);display:grid;place-items:center;position:relative;z-index:1}
.hsp .jr .dt svg{width:28px;height:28px;stroke:#fff;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
.hsp .jr li.hot .dt{background:var(--p);border-color:var(--p)}
.hsp .jr h3{font-size:18px;font-weight:600;color:#fff;margin-bottom:6px}
.hsp .jr p{font-size:15px;color:rgba(255,255,255,.7);line-height:1.45;margin:0}
.hsp .jnote{text-align:center;margin-top:40px;font-size:16px;color:rgba(255,255,255,.7)}
.hsp .jnote b{color:#fff}
.hsp .jnote i{display:inline-block;width:12px;height:12px;border-radius:50%;background:var(--p);margin-right:6px;vertical-align:middle}
@media(max-width:1100px){.hsp .jr{grid-template-columns:1fr;gap:18px;max-width:640px;margin:0 auto}
.hsp .jr::before{top:0;bottom:0;left:31px;right:auto;width:2px;height:auto;background:repeating-linear-gradient(180deg,rgba(255,255,255,.45) 0 10px,transparent 10px 18px)}
.hsp .jr li{display:grid;grid-template-columns:64px 1fr;gap:18px;text-align:left;align-items:center;padding:0}
.hsp .jr .dt{margin:0}
}
.hsp .gal{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:18px}
.hsp .gi{border-radius:15px;overflow:hidden;background:var(--card);border:1px solid #e1e1e166;transition:var(--tr)}
.hsp .gi:hover{transform:translateY(-4px);box-shadow:0 14px 32px rgba(0,0,0,.08)}
.hsp .gi img{aspect-ratio:4/3;object-fit:cover;width:100%}
.hsp .gi div{padding:12px 14px 16px}
.hsp .gi h3{font-size:17px;font-weight:600;color:var(--ink);margin-bottom:4px}
.hsp .gi p{font-size:14.5px;color:var(--mute);margin:0;line-height:1.5}
.hsp .gal .wide{grid-column:auto}
.hsp .gal .wide img{aspect-ratio:4/3}
@media(max-width:991.98px){.hsp .gal{grid-template-columns:repeat(3,minmax(0,1fr))}
}
@media(max-width:640px){.hsp .gal{grid-template-columns:1fr;gap:16px}
.hsp .gi img{aspect-ratio:16/9}
.hsp .gi div{padding:16px 18px 18px}
.hsp .gi h3{font-size:20px}
.hsp .gi p{font-size:16px}
}
.hsp .spec{width:100%;border-collapse:separate;border-spacing:0;font-size:17px;border:1px solid var(--line);border-radius:15px;overflow:hidden}
.hsp .spec th{background:var(--dark2);color:#fff;text-align:left;padding:16px 18px;font-family:var(--h);font-weight:600;font-size:18px}
.hsp .spec td{padding:16px 18px;border-top:1px solid var(--line);vertical-align:top;color:var(--txt)}
.hsp .spec tr:nth-child(even) td{background:var(--card)}
.hsp .spec td:first-child{font-weight:700;color:var(--ink);white-space:nowrap}
.hsp .note{font-size:15px;color:var(--mute);text-align:center;margin-top:18px}
@media(max-width:991.98px){.hsp .spec{font-size:15.5px}
.hsp .stack thead{display:none}
.hsp .stack tr{display:grid;padding:12px 16px;border-top:1px solid var(--line)}
.hsp .stack tr:first-child{border-top:0}
.hsp .stack td{display:flow-root;border:0;padding:3px 0;padding-inline-start:8.5em;background:none!important;white-space:normal!important}
.hsp .stack td::before{content:attr(data-l);float:inline-start;width:8em;margin-inline-start:-8.5em;font-weight:700;color:var(--mute);font-size:14px}
}
.hsp .nb{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,2fr);gap:40px;align-items:start}
.hsp .ring{position:sticky;top:100px;background:var(--dark2);color:#fff;border-radius:20px;padding:32px}
.hsp .ring svg{width:100%;max-width:230px;display:block;margin:0 auto 20px}
.hsp .ring p{color:rgba(255,255,255,.75);font-size:16px;margin:0}
.hsp .ring ul{list-style:none;padding:0;margin:18px 0 0;display:grid;gap:7px;font-size:15px;color:rgba(255,255,255,.85)}
.hsp .nt{width:100%;border-collapse:separate;border-spacing:0;font-size:16.5px;border:1px solid var(--line);border-radius:15px;overflow:hidden}
.hsp .nt th{background:var(--p);color:#fff;text-align:left;padding:14px 16px;font-family:var(--h);font-weight:600}
.hsp .nt td{padding:14px 16px;border-top:1px solid var(--line);vertical-align:top;color:var(--txt)}
.hsp .nt tr:nth-child(even) td{background:var(--card)}
.hsp .code{display:inline-block;background:var(--tint);color:var(--pd);font-weight:700;padding:2px 9px;border-radius:6px;white-space:nowrap}
.hsp .src{font-size:14.5px;color:var(--mute);margin-top:16px}
@media(max-width:991.98px){.hsp .nb{grid-template-columns:1fr}
.hsp .ring{position:static}
}
@media(max-width:767.98px){.hsp .nt{font-size:15.5px}
}
.hsp .zt{display:flex;flex-wrap:wrap;justify-content:center;gap:12px;margin-bottom:28px}
.hsp .zt button{min-height:48px;padding:10px 26px;border-radius:8px;border:1.5px solid var(--line);background:#fff;color:var(--ink);font-family:var(--b);font-size:17px;cursor:pointer;transition:var(--tr)}
.hsp .zt button[aria-selected=true]{background:var(--p);border-color:var(--p);color:#fff;box-shadow:0 8px 24px rgba(228,61,18,.3)}
.hsp .zp{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.7fr);gap:36px;background:var(--card);border:1px solid var(--line);border-radius:28px;padding:clamp(24px,3vw,42px)}
.hsp .zp h3{font-size:28px;font-weight:600;color:var(--p);margin-bottom:10px}
.hsp .zp .who{font-size:18px;color:var(--txt)}
.hsp .zb{height:12px;background:var(--tint);border-radius:9px;overflow:hidden;margin:8px 0 6px}
.hsp .zb i{display:block;height:100%;background:var(--p);border-radius:9px}
.hsp .zl{list-style:none;padding:0;margin:0;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:4px 22px}
.hsp .zl li{padding:9px 0 9px 32px;border-bottom:1px dashed #d9d9e0;position:relative;font-size:16.5px}
.hsp .zl li::before{content:"";position:absolute;left:0;top:12px;width:19px;height:19px;border-radius:5px;border:2px solid #b9b9c4;background:#fff}
.hsp .zl li.cr::before{border-color:var(--p);background:var(--tint)}
@media(max-width:860px){.hsp .zp{grid-template-columns:1fr}
.hsp .zl{grid-template-columns:1fr}
}
.hsp .calc{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.15fr);gap:44px;align-items:center}
.hsp .calc label{font-family:var(--h);font-size:22px;font-weight:600;display:block;margin-bottom:6px;color:#fff}
.hsp .calc input[type=range]{width:100%;accent-color:var(--p);height:44px}
.hsp .pre{display:flex;flex-wrap:wrap;gap:8px;margin:10px 0 22px}
.hsp .pre button{min-height:42px;border:1px solid rgba(255,255,255,.22);background:rgba(255,255,255,.06);color:#fff;border-radius:99px;padding:6px 16px;font-family:var(--b);font-size:15px;cursor:pointer}
.hsp .pre button:hover{background:var(--p);border-color:var(--p)}
.hsp .out{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
.hsp .out div{background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:15px;padding:18px 20px}
.hsp .out b{display:block;font-family:var(--h);font-size:40px;line-height:1.1;color:#fff}
.hsp .out div:first-child b{color:var(--ph)}
.hsp .out span{font-size:15px;color:rgba(255,255,255,.7)}
.hsp .stage{background:linear-gradient(#26262e,#1b1b21);border:1px solid rgba(255,255,255,.1);border-radius:28px;min-height:330px;padding:28px;display:flex;flex-direction:column;justify-content:flex-end;overflow:hidden}
.hsp .board{align-self:center;background:#fff;color:var(--ink);border-left:10px solid var(--p);border-radius:6px;padding:.35em .7em;font-family:var(--b);font-weight:700;white-space:nowrap;transition:font-size .25s}
.hsp .gr{margin-top:22px;border-top:2px solid rgba(255,255,255,.5);position:relative;height:40px;font-size:14px;color:rgba(255,255,255,.65)}
.hsp .gr svg{position:absolute;left:0;top:-40px;width:24px;height:40px}
.hsp .gr em{position:absolute;right:0;top:8px;font-style:normal}
.hsp .tip{font-size:15.5px;color:rgba(255,255,255,.7);margin-top:18px}
@media(max-width:900px){.hsp .calc{grid-template-columns:1fr}
}
@media(max-width:480px){.hsp .out b{font-size:30px}
.hsp .out div{padding:14px}
.hsp .out span{font-size:14px}
.hsp .stage{min-height:220px;padding:18px;border-radius:20px}
.hsp .calc label{font-size:19px}
.hsp .calc{gap:28px}
}
.hsp .cg{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:26px}
.hsp .cb{background:#fff;border:1px solid var(--line);border-radius:20px;padding:30px 32px}
.hsp .cb h3{font-size:24px;font-weight:600;color:var(--p);margin-bottom:12px}
.hsp .sw{display:grid;grid-template-columns:58px 1fr;gap:16px;align-items:center;padding:12px 0;border-bottom:1px solid var(--line)}
.hsp .sw:last-child{border:0}
.hsp .sw i{width:58px;height:58px;border-radius:12px;display:grid;place-items:center;color:#fff;font-style:normal;font-weight:700;font-size:13px}
.hsp .sw b{display:block;font-size:17px}
.hsp .sw span{font-size:15.5px;color:var(--mute)}
@media(max-width:860px){.hsp .cg{grid-template-columns:1fr}
.hsp .cb{padding:24px}
}
.hsp .mt{display:grid}
.hsp .mr{display:grid;grid-template-columns:minmax(0,1.2fr) repeat(4,minmax(0,1fr));gap:20px;align-items:center;padding:18px 0;border-bottom:1px solid var(--line)}
.hsp .mr.h{font-family:var(--h);font-weight:600;font-size:17px;border-bottom:2px solid var(--ink);padding-top:0}
.hsp .mr b{display:block;font-size:18px}
.hsp .mr small{display:block;color:var(--mute);font-size:15px;line-height:1.4}
.hsp .bar{height:10px;background:var(--tint);border-radius:9px;overflow:hidden}
.hsp .bar i{display:block;height:100%;background:var(--p);border-radius:9px}
.hsp .bar.k i{background:var(--dark2)}
.hsp .ml{display:none;font-size:13px;color:var(--mute);margin-bottom:3px}
@media(max-width:820px){.hsp .mr{grid-template-columns:repeat(2,minmax(0,1fr))}
.hsp .mr>div:first-child{grid-column:1/-1}
.hsp .mr.h{display:none}
.hsp .ml{display:block}
}
.hsp .ei{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:28px}
.hsp .ec{background:var(--light);border:1px solid var(--line);border-radius:28px;overflow:hidden;transition:var(--tr)}
.hsp .ec:hover{transform:translateY(-8px);border-color:rgba(228,61,18,.35);box-shadow:0 20px 45px rgba(0,0,0,.08)}
.hsp .ec img{width:100%;aspect-ratio:2/1;object-fit:cover}
.hsp .ec div{padding:32px 34px 30px}
.hsp .ec h3{font-size:26px;font-weight:600;color:var(--p);margin-bottom:12px}
.hsp .ec p{font-size:18px;color:var(--txt)}
.hsp .ec ul{padding-left:20px;margin:0;font-size:17px;color:var(--txt)}
.hsp .ec li{margin:6px 0}
@media(max-width:860px){.hsp .ei{grid-template-columns:1fr}
.hsp .ec div{padding:24px}
}
.hsp .dg{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:22px}
.hsp .dc{background:#111116;border:1px solid rgba(255,255,255,.08);border-radius:15px;overflow:hidden;transition:var(--tr)}
.hsp .dc:hover{background:#181822;transform:translateY(-6px)}
.hsp .dc img{width:100%;aspect-ratio:16/10;object-fit:cover}
.hsp .dc div{padding:22px 22px 26px}
.hsp .dc h3{font-size:22px;font-weight:600;color:#fff;margin-bottom:8px}
.hsp .dc p{font-size:16.5px;color:rgba(255,255,255,.72);margin:0}
@media(max-width:1100px){.hsp .dg{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media(max-width:560px){.hsp .dg{grid-template-columns:1fr}
}
.hsp .hb2{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:56px;align-items:center;margin-bottom:64px}
.hsp .hb2 h3{font-size:30px;font-weight:600;color:#121214;line-height:1.22;margin-bottom:18px}
.hsp .hb2 p{font-size:19px;color:var(--txt)}
.hsp .tp{position:relative;aspect-ratio:1/1;max-width:480px;margin:0 auto;width:100%}
.hsp .tp .hub{position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);width:38%;aspect-ratio:1/1;border-radius:50%;background:var(--p);color:#fff;display:grid;place-items:center;text-align:center;font-family:var(--h);font-weight:600;font-size:clamp(15px,2vw,20px);line-height:1.2;padding:10px;box-shadow:0 14px 34px rgba(228,61,18,.35)}
.hsp .tp svg{position:absolute;inset:0;width:100%;height:100%}
.hsp .tp .nd{position:absolute;transform:translate(-50%,-50%);max-width:36%;text-align:center;line-height:1.25;background:#fff;border:1.5px solid rgba(228,61,18,.35);border-radius:99px;padding:8px 14px;font-size:clamp(12.5px,1.5vw,15px);box-shadow:0 6px 18px rgba(0,0,0,.06)}
.hsp .psy{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:22px;margin-bottom:64px}
.hsp .psy div{background:var(--light);border-radius:20px;padding:26px}
.hsp .psy b{display:block;font-family:var(--h);font-size:21px;font-weight:600;color:var(--p);margin-bottom:8px}
.hsp .psy p{font-size:16.5px;color:var(--txt);margin:0}
.hsp .tr2{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:0;border:1px solid var(--line);border-radius:20px;overflow:hidden}
.hsp .tr2 div{padding:24px 22px;border-right:1px solid var(--line)}
.hsp .tr2 div:last-child{border:0}
.hsp .tr2 i{font-style:normal;font-size:13px;font-weight:500;color:var(--p);background:var(--tint);padding:3px 10px;border-radius:99px}
.hsp .tr2 h4{font-family:var(--h);font-size:19px;font-weight:600;margin:12px 0 6px}
.hsp .tr2 p{font-size:15.5px;color:var(--mute);margin:0}
.hsp .h3c{font-size:28px;font-weight:600;text-align:center;margin-bottom:26px;color:var(--ink)}
@media(max-width:991.98px){.hsp .hb2{grid-template-columns:1fr;gap:36px}
.hsp .psy{grid-template-columns:repeat(2,minmax(0,1fr))}
.hsp .tr2{grid-template-columns:repeat(2,minmax(0,1fr))}
.hsp .tr2 div{border-bottom:1px solid var(--line)}
}
@media(max-width:560px){.hsp .psy,.hsp .tr2{grid-template-columns:1fr}
.hsp .tr2 div{border-right:0}
.hsp .hb2 h3{font-size:25px}
.hsp .tp{aspect-ratio:auto;display:flex;flex-wrap:wrap;justify-content:center;gap:10px;max-width:none}
.hsp .tp svg{display:none}
.hsp .tp .hub{position:static;transform:none;width:100%;aspect-ratio:auto;border-radius:14px;padding:16px;margin-bottom:6px;font-size:20px}
.hsp .tp .nd{position:static;transform:none;max-width:none;padding:8px 14px;font-size:15px}
.hsp .psy{margin-bottom:44px}
}
.hsp .st{list-style:none;padding:0;margin:0;display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:24px;counter-reset:s}
.hsp .st li{background:#fff;border:1px solid #f0f0f5;border-radius:20px;padding:30px 30px 28px;counter-increment:s;position:relative}
.hsp .st li::before{content:counter(s,decimal-leading-zero);font-family:var(--h);font-size:44px;font-weight:700;color:var(--tint);-webkit-text-stroke:1.5px var(--p);line-height:1;display:block;margin-bottom:12px}
.hsp .st h3{font-size:22px;font-weight:600;color:var(--ink);margin-bottom:8px}
.hsp .st p{font-size:17px;color:var(--txt);margin:0 0 10px}
.hsp .st em{font-style:normal;font-size:14.5px;font-weight:500;color:var(--p);background:var(--tint);padding:4px 12px;border-radius:99px}
@media(max-width:991.98px){.hsp .st{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media(max-width:620px){.hsp .st{grid-template-columns:1fr}
}
.hsp .csx{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:26px}
.hsp .cc{font-weight:400;background:#fff;border:1px solid var(--line);border-radius:20px;overflow:hidden;display:flex;flex-direction:column;text-decoration:none;color:var(--ink);transition:var(--tr)}
.hsp .cc:hover{transform:translateY(-6px);border-color:rgba(228,61,18,.35);box-shadow:0 18px 40px rgba(0,0,0,.08)}
.hsp .cc .im{position:relative;aspect-ratio:16/9;overflow:hidden}
.hsp .cc .im img{width:100%;height:100%;object-fit:cover;transition:transform .6s}
.hsp .cc:hover .im img{transform:scale(1.04)}
.hsp .cc .im span{position:absolute;left:16px;top:16px;background:var(--p);color:#fff;font-size:13.5px;font-weight:500;padding:5px 12px;border-radius:99px}
.hsp .cc .tx2{padding:22px 24px 24px;display:flex;flex-direction:column;flex:1}
.hsp .cc h3{font-size:24px;font-weight:600;margin-bottom:8px;line-height:1.25}
.hsp .cc p{font-size:17px;color:var(--txt);margin-bottom:16px}
.hsp .cc b{margin-top:auto;color:var(--p);font-size:17px;font-weight:700}
.hsp .mrow{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:18px;margin-top:26px}
.hsp .mrow a{font-weight:400;display:block;text-decoration:none;color:var(--ink);background:#fff;border:1px solid var(--line);border-radius:15px;overflow:hidden;transition:var(--tr)}
.hsp .mrow a:hover{transform:translateY(-4px);box-shadow:0 12px 28px rgba(0,0,0,.07)}
.hsp .mrow img{aspect-ratio:16/10;object-fit:cover;width:100%}
.hsp .mrow span{display:block;padding:12px 16px;font-size:16px;font-weight:700}
.hsp .csall{text-align:center;margin-top:36px}
@media(max-width:991.98px){.hsp .mrow{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media(max-width:640px){.hsp .csx,.hsp .mrow{grid-template-columns:1fr}
.hsp .cc h3{font-size:22px}
}
.hsp .tg{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:24px}
.hsp .tq{margin:0;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.1);border-radius:20px;padding:32px 34px;position:relative}
.hsp .tq::before{content:"“";font-family:var(--h);font-size:80px;line-height:1;color:var(--p);position:absolute;top:14px;right:26px;opacity:.6}
.hsp .tq p{font-size:18px;color:rgba(255,255,255,.88)}
.hsp .tq footer{font-size:15.5px;color:rgba(255,255,255,.6)}
.hsp .tq footer b{display:block;font-family:var(--h);font-size:20px;color:var(--ph);font-weight:600}
@media(max-width:860px){.hsp .tg{grid-template-columns:1fr}
.hsp .tq{padding:26px}
}
.hsp .fq{max-width:960px;margin:0 auto}
.hsp .fq details{background:var(--light);border:1px solid var(--line);border-radius:15px;margin-bottom:14px;transition:var(--tr)}
.hsp .fq details[open]{background:#fff;border-color:rgba(228,61,18,.35);box-shadow:0 10px 30px rgba(0,0,0,.05)}
.hsp .fq summary{cursor:pointer;list-style:none;padding:20px 60px 20px 26px;font-family:var(--h);font-weight:600;font-size:20px;position:relative;color:var(--ink)}
.hsp .fq summary::-webkit-details-marker{display:none}
.hsp .fq summary::after{content:"+";position:absolute;right:24px;top:14px;font-size:30px;color:var(--p);font-family:var(--b);font-weight:300}
.hsp .fq details[open] summary::after{content:"−"}
.hsp .fq details>div{padding:0 26px 20px;font-size:18px;color:var(--txt)}
.hsp .fq details>div p{margin:0}
@media(max-width:575.98px){.hsp .fq summary{font-size:18px;padding:18px 52px 18px 20px}
.hsp .fq details>div{padding:0 20px 18px;font-size:16.5px}
}
.hsp .cta{background:var(--p);color:#fff;text-align:center;padding:90px 0;position:relative;overflow:hidden}
.hsp .cta::after{content:"SIGNAGES";position:absolute;left:50%;bottom:-40px;transform:translateX(-50%);font-family:var(--h);font-size:160px;font-weight:700;color:rgba(255,255,255,.07);white-space:nowrap;pointer-events:none}
.hsp .cta h2{font-size:38px;font-weight:600;line-height:1.25;max-width:820px;margin:0 auto 14px}
.hsp .cta p{font-size:20px;max-width:700px;margin:0 auto 30px;color:rgba(255,255,255,.9)}
.hsp .cta .r{display:flex;flex-wrap:wrap;gap:14px;justify-content:center;position:relative;z-index:1}
.hsp .cta .hbtn{background:#fff;color:var(--p);box-shadow:0 10px 26px rgba(0,0,0,.18)}
.hsp .cta .hbtn.w{background:transparent;color:#fff;border-color:rgba(255,255,255,.7)}
@media(max-width:991.98px){.hsp .cta h2{font-size:32px}
.hsp .cta p{font-size:18px}
.hsp .cta::after{font-size:80px;bottom:-20px}
}
@media(max-width:575.98px){.hsp .cta h2{font-size:27px}
.hsp .cta{padding:64px 0}
}
.hsp .rel{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:22px}
.hsp .rel a{font-weight:400;text-decoration:none;color:var(--ink);background:var(--card);border:1px solid #e1e1e166;border-radius:15px;overflow:hidden;transition:var(--tr)}
.hsp .rel a:hover{transform:translateY(-4px);box-shadow:0 14px 32px rgba(0,0,0,.08)}
.hsp .rel img{aspect-ratio:16/10;object-fit:cover;width:100%}
.hsp .rel div{padding:16px 20px 20px}
.hsp .rel h3{font-size:20px;font-weight:600;color:var(--p);margin-bottom:4px}
.hsp .rel p{font-size:15.5px;color:var(--mute);margin:0}
@media(max-width:991.98px){.hsp .rel{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media(max-width:640px){.hsp .rel{grid-template-columns:1fr}
}
.hsp .logos{padding:64px 0 56px;border-bottom:1px solid var(--line);overflow:hidden}
.hsp .logos h2{font-family:var(--h);font-size:32px;font-weight:600;line-height:1.25;text-align:center;color:var(--ink);max-width:900px;margin:0 auto 36px}
.hsp .lg{overflow:hidden;-webkit-mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent);mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent)}
.hsp .lgt{display:flex;width:max-content;animation:lgm 50s linear infinite;will-change:transform}
.hsp .lg:hover .lgt,.hsp .lg:focus-within .lgt{animation-play-state:paused}
.hsp .lgt img{flex:none;width:180px;height:90px;margin-right:18px;object-fit:contain;background:#fff;border:1px solid var(--line);border-radius:12px;padding:10px;filter:grayscale(1);opacity:.85;transition:filter .3s,opacity .3s}
.hsp .lgt img:hover{filter:none;opacity:1}
.hsp @keyframes lgm{to{transform:translate3d(-50%,0,0)}
.hsp }
@media(max-width:991.98px){.logos h2{font-size:28px}
.hsp }
@media(max-width:575.98px){.logos{padding:44px 0 40px}
.hsp .lgt{animation-duration:35s}
.hsp .lgt img{width:140px;height:72px;margin-right:12px}
.hsp .logos h2{font-size:24px;margin-bottom:24px}
.hsp }
@media (prefers-reduced-motion:reduce){.lgt{animation:none!important}
.hsp .lg{overflow-x:auto}
.hsp }


.mk{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:20px}
.hsp .mki{background:#fff;border:1px solid var(--line);border-radius:15px;overflow:hidden;transition:var(--tr);margin:0}
.hsp .mki:hover{transform:translateY(-4px);box-shadow:0 14px 32px rgba(0,0,0,.08)}
.hsp .mki svg{display:block;width:100%;height:auto;background:#eef1f5}
.hsp .mki figcaption{padding:14px 16px 18px}
.hsp .mki h3{font-size:18px;font-weight:600;color:var(--ink);margin-bottom:4px}
.hsp .mki p{font-size:15px;color:var(--mute);margin:0;line-height:1.5}
@media(max-width:991.98px){.hsp .mk{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media(max-width:640px){.hsp .mk{grid-template-columns:1fr}
.hsp .mki h3{font-size:20px}
.hsp .mki p{font-size:16px}
}
.hsp .cnbw{display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,1fr);gap:44px;align-items:start}
.hsp .cnb{background:#fff;border:10px solid #2b2b33;border-radius:10px;padding:18px;box-shadow:0 18px 40px rgba(0,0,0,.12);position:relative;color:var(--ink)}
.hsp .cnb .hd2{display:flex;justify-content:space-between;align-items:center;border-bottom:2px solid var(--ink);padding-bottom:8px;margin-bottom:10px;gap:8px;flex-wrap:wrap}
.hsp .cnb .hd2 b{font-family:var(--h);font-size:18px}
.hsp .cnb .hd2 span{font-size:12.5px;background:var(--tint);color:var(--pd);padding:3px 9px;border-radius:6px;font-weight:700}
.hsp .cnb .sec2{display:grid;grid-template-columns:34px 1fr;gap:10px;padding:9px 0;border-bottom:1px dashed #cfd3da}
.hsp .cnb .sec2:last-of-type{border:0}
.hsp .cnb .sec2 i{font-style:normal;width:30px;height:30px;border-radius:8px;background:var(--p);color:#fff;display:grid;place-items:center;font-weight:700;font-size:15px}
.hsp .cnb .sec2 b{display:block;font-size:15px}
.hsp .cnb .sec2 small{display:block;font-size:13.5px;color:var(--mute);line-height:1.4}
.hsp .cnb .dim{position:absolute;right:-30px;top:10px;bottom:10px;width:16px;border:2px solid var(--p);border-left:0;font-size:12px;color:var(--p)}
.hsp .cnb .dim span{position:absolute;left:20px;top:50%;transform:translateY(-50%) rotate(90deg);transform-origin:left center;white-space:nowrap;font-weight:700}
.hsp .lpk h3{font-size:24px;font-weight:600;color:var(--p);margin-bottom:10px}
.hsp .lpk p{font-size:17px;color:var(--txt)}
.hsp .lpk label{display:block;font-weight:500;margin:18px 0 8px;font-size:16px}
.hsp .lpk select{width:100%;min-height:50px;font-size:17px;font-family:var(--b);padding:10px 14px;border:1.5px solid var(--line);border-radius:8px;background:#fff;color:var(--ink)}
.hsp .lres{margin-top:16px;background:var(--light);border:1px solid var(--line);border-radius:15px;padding:20px}
.hsp .lres b{font-family:var(--h);font-size:22px;color:var(--ink);display:block;margin-bottom:10px}
.hsp .chips{display:flex;flex-wrap:wrap;gap:8px}
.hsp .chips span{background:var(--p);color:#fff;border-radius:99px;padding:7px 16px;font-size:15px;font-weight:500}
.hsp .chips span.e{background:var(--dark2)}
.hsp .lres p{font-size:15px;color:var(--mute);margin:12px 0 0}
.hsp .rules{list-style:none;padding:0;margin:24px 0 0;display:grid;gap:10px}
.hsp .rules li{padding-left:30px;position:relative;font-size:16.5px;color:var(--txt)}
.hsp .rules li::before{content:"✓";position:absolute;left:0;top:0;width:22px;height:22px;border-radius:50%;background:var(--tint);color:var(--pd);font-weight:700;font-size:13px;display:grid;place-items:center}
@media(max-width:991.98px){.hsp .cnbw{grid-template-columns:1fr}
.hsp .cnb{margin-right:30px}
}
.hsp .dc .ic{height:130px;display:grid;place-items:center;background:linear-gradient(135deg,#1d1d25,#111116)}
.hsp .dc .ic svg{width:64px;height:64px;stroke:var(--ph);fill:none;stroke-width:1.5;stroke-linecap:round;stroke-linejoin:round}
.hsp .csx3{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:22px}
@media(max-width:991.98px){.hsp .csx3{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media(max-width:640px){.hsp .csx3{grid-template-columns:1fr}
}
</style>
<div class="hsp">
<!-- HERO -->
<section class="hero">
 <div class="bg"><img src="https://brandsignages.com/frontend/Images/generated/bank_hero.png" alt="Bank sign board and branch facade signage by Brand Signages" width="1600" height="900" fetchpriority="high"></div>
 <div class="ov"></div>
 <div class="ctn">
  <div class="tb">
   <div class="crumb"><a href="https://brandsignages.com/">Home</a> / Bank Sign Board</div>
   <h1>Bank Sign Boards &amp; Bank Signage for Branches, ATMs and Offices</h1>
   <p>From the LED name board on the facade to the RBI Comprehensive Notice Board in the banking hall, we design, manufacture and install complete bank signage systems. Every branch looks identical, every mandatory display is in place, and rollouts run across India from our Bangalore factory.</p>
   <div class="hb">
    <a class="hbtn" href="https://brandsignages.com/contact-us">Request a Consultation <span class="ar">→</span></a>
    <a class="hbtn w" href="tel:+918006606080">Call +91 80066 06080</a>
   </div>
   <ul class="pills"><li>RBI-ready notice boards</li><li>Multi-branch rollouts</li><li>In-house manufacturing</li><li>PAN-India installation</li></ul>
  </div>
 </div>
</section>

<!-- LOGOS -->
<style>
.logos{padding:64px 0 56px;border-bottom:1px solid var(--line);overflow:hidden}
.logos h2{font-family:var(--h);font-size:32px;font-weight:600;line-height:1.25;text-align:center;color:var(--ink);max-width:900px;margin:0 auto 36px}
.lg{overflow:hidden;-webkit-mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent);mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent)}
.lgt{display:flex;width:max-content;animation:lgm 50s linear infinite;will-change:transform}
.lg:hover .lgt,.lg:focus-within .lgt{animation-play-state:paused}
.lgt img{flex:none;width:180px;height:90px;margin-right:18px;object-fit:contain;background:#fff;border:1px solid var(--line);border-radius:12px;padding:10px;filter:grayscale(1);opacity:.85;transition:filter .3s,opacity .3s}
.lgt img:hover{filter:none;opacity:1}
@keyframes lgm{to{transform:translate3d(-50%,0,0)}}
@media(max-width:991.98px){.logos h2{font-size:28px}}
@media(max-width:575.98px){.logos{padding:44px 0 40px}.lgt{animation-duration:35s}.lgt img{width:140px;height:72px;margin-right:12px}.logos h2{font-size:24px;margin-bottom:24px}}
@media (prefers-reduced-motion:reduce){.lgt{animation:none!important}.lg{overflow-x:auto}}
</style>
<section class="logos"><div class="ctn"><h2>Trusted by Banks, Financial Institutions and Leading Brands Across India</h2><div class="lg" id="lg"><div class="lgt"><img src="https://brandsignages.com/frontend/Images/client-logo/client1.webp" alt="White Gold logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client2.webp" alt="Manthan logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client3.webp" alt="Sobha logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client4.webp" alt="Societe Generale logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client5.webp" alt="HashedIn logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client6.webp" alt="Innoviti logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client7.webp" alt="Puravankara logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client8.webp" alt="Flipkart logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client9.webp" alt="VYMO logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client10.webp" alt="Indusface logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client11.webp" alt="Chargebee logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client12.webp" alt="Puravankara logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client13.webp" alt="Natural logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client14.webp" alt="Vakil Search logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client15.webp" alt="Bhive Workspace logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client16.webp" alt="Apollo Hospitals logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client17.webp" alt="Adarsh Developers logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client18.webp" alt="New Horizon logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client1.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client2.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client3.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client4.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client5.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client6.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client7.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client8.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client9.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client10.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client11.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client12.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client13.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client14.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client15.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client16.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client17.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client18.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"></div></div></div></section>

<!-- INTRO -->
<section class="sec">
 <div class="ctn intro">
  <div class="tx">
   <h2>What is Bank Signage and Why Does Every Branch Need It?</h2>
   <div class="def"><p><strong>Bank signage</strong> is the complete system of sign boards at a bank branch, ATM or office. It includes the facade name board and ATM fascia outside, and the notice boards, rate boards, counter signs and safety signs inside. Together they identify the bank, guide customers to the right counter and display the information RBI requires every branch to show.</p></div>
   <p>For a bank, signage is a promise. Customers decide whether a branch feels safe, modern and well run before they speak to anyone, and the facade, the banking hall and the notice board are what they judge it by. A faded board or a mismatched logo in one town weakens the brand everywhere.</p>
   <p>Bank sign boards also have a regulatory job. RBI sets out what every branch must display, from working hours outside the door to the Comprehensive Notice Board in the banking hall. One partner who handles design, compliance, manufacturing and installation keeps every branch consistent, compliant and on schedule.</p>
  </div>
  <div class="imgw"><img src="https://brandsignages.com/frontend/Images/generated/bank_internal.png" alt="Bank branch interior signage and banking hall sign boards" loading="lazy" width="760" height="570"></div>
 </div>
</section>

<!-- BENEFITS -->
<section class="sec g">
 <div class="ctn">
  <h2 class="tt">Benefits of Professional Bank Signage</h2>
  <p class="sub">The right bank sign boards earn customer trust, keep branches audit-ready and make every location instantly recognisable.</p>
  <div class="why" id="why"><div class="wc"><svg viewBox="0 0 24 24"><path d="M12 3l7 3v6c0 4.5-3 7.7-7 9-4-1.3-7-4.5-7-9V6z"></path><path d="M9 12l2 2 4-4"></path></svg><h3>Trust at first glance</h3><p>A crisp, well-lit facade and an orderly banking hall tell customers the bank is stable and well run, before they speak to anyone.</p></div><div class="wc"><svg viewBox="0 0 24 24"><rect x="8" y="8" width="12" height="12" rx="2"></rect><path d="M16 8V5a1 1 0 00-1-1H5a1 1 0 00-1 1v10a1 1 0 001 1h3"></path></svg><h3>One brand, every branch</h3><p>Signs made from the same master files look identical in a metro flagship and a rural branch, so the brand never weakens.</p></div><div class="wc"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="14" rx="1"></rect><path d="M7 8h10M7 11h10M7 14h6M12 18v3"></path></svg><h3>RBI-ready displays</h3><p>Notice boards, outside timings and accessibility notices built to the RBI format keep branches inspection-ready.</p></div><div class="wc"><svg viewBox="0 0 24 24"><path d="M4 6h10M4 12h16M4 18h7"></path><circle cx="18" cy="6" r="2"></circle><circle cx="15" cy="18" r="2"></circle></svg><h3>Faster customer flow</h3><p>Clear counter numbers and service names send customers to the right desk first time, cutting queues and repeat questions.</p></div><div class="wc"><svg viewBox="0 0 24 24"><path d="M20 14A8 8 0 0110 4a8 8 0 1010 10z"></path></svg><h3>Visible 24×7</h3><p>Illuminated name boards and ATM fascias keep your brand visible after hours, when ATMs do much of their business.</p></div><div class="wc"><svg viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="2"></circle><path d="M12 7v7M8 10h8M12 14l-3 7M12 14l3 7"></path></svg><h3>Accessible to everyone</h3><p>Ramp, Braille and magnifying-glass notices and trilingual boards help every customer bank with confidence.</p></div></div>
 </div>
</section>

<!-- TYPES -->
<section class="sec" id="types">
 <div class="ctn">
  <h2 class="tt">Types of Bank Signage We Make</h2>
  <p class="sub">A bank needs a different kind of sign at every customer touchpoint. We design and build them as one family, so the facade, the ATM and the banking hall all carry the same brand.</p>
  <div class="cards" id="tcards"><article class="fc"><div class="im"><img src="https://brandsignages.com/frontend/Images/generated/bank_hero.png" alt="External Branch Facades for banks" loading="lazy" width="600" height="340"></div><div class="bd"><h3>External Branch Facades</h3><p>LED name boards that make your branch a landmark on the street, day and night.</p><ul><li>ACP fascia with 3D LED letters</li><li>Stainless steel and brass lettering</li><li>Halo, front-lit and back-lit options</li></ul><a class="lk" href="https://brandsignages.com/contact-us">Contact Us <span>→</span></a></div></article><article class="fc"><div class="im"><img src="https://brandsignages.com/frontend/Images/generated/bank_internal.png" alt="ATM Branding &amp; Enclosures for banks" loading="lazy" width="600" height="340"></div><div class="bd"><h3>ATM Branding &amp; Enclosures</h3><p>Illuminated ATM fascias and lobby graphics that are easy to spot and feel safe to use.</p><ul><li>ATM fascia and canopy signs</li><li>Lobby safety and helpline signs</li><li>Ramp and accessibility signage</li></ul><a class="lk" href="https://brandsignages.com/contact-us">Contact Us <span>→</span></a></div></article><article class="fc"><div class="im"><img src="https://images.unsplash.com/photo-1601597111158-2fceff292cdc?w=800&amp;q=75" alt="Digital Rate Boards for banks" loading="lazy" width="600" height="340"></div><div class="bd"><h3>Digital Rate Boards</h3><p>Interest and forex rate displays you can update centrally for every branch.</p><ul><li>LED and LCD rate boards</li><li>Centralised content control</li><li>Token and queue displays</li></ul><a class="lk" href="https://brandsignages.com/contact-us">Contact Us <span>→</span></a></div></article><article class="fc"><div class="im"><img src="https://images.unsplash.com/photo-1541354329998-f4d9a9f9297f?w=800&amp;q=75" alt="Interior Wayfinding for banks" loading="lazy" width="600" height="340"></div><div class="bd"><h3>Interior Wayfinding</h3><p>Signs that guide customers from the door to the right counter or cabin.</p><ul><li>Hanging and projecting signs</li><li>Department and floor directories</li><li>Branded wall graphics</li></ul><a class="lk" href="https://brandsignages.com/contact-us">Contact Us <span>→</span></a></div></article><article class="fc"><div class="im"><img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=800&amp;q=75" alt="Counter &amp; Teller Signage for banks" loading="lazy" width="600" height="340"></div><div class="bd"><h3>Counter &amp; Teller Signage</h3><p>Numbered counter signs with service names, bilingual or trilingual as required.</p><ul><li>Counter number and service signs</li><li>Cabin and door plates</li><li>May I Help You desk signs</li></ul><a class="lk" href="https://brandsignages.com/contact-us">Contact Us <span>→</span></a></div></article><article class="fc"><div class="im"><img src="https://images.unsplash.com/photo-1563013544-824ae1b704d3?w=800&amp;q=75" alt="Pylon &amp; Totem Signs for banks" loading="lazy" width="600" height="340"></div><div class="bd"><h3>Pylon &amp; Totem Signs</h3><p>Tall freestanding signs that point customers to branches and ATMs set back from the road.</p><ul><li>Double-sided LED pylons</li><li>Branch and ATM totems</li><li>Directional road signs</li></ul><a class="lk" href="https://brandsignages.com/contact-us">Contact Us <span>→</span></a></div></article></div>
 </div>
</section>

<!-- JOURNEY -->
<section class="sec d" id="journey">
 <div class="ctn">
  <h2 class="tt">Where Bank Sign Boards Are Needed: The Customer Journey</h2>
  <p class="sub">A customer passes eight touchpoints between the street and the counter. Each one needs a specific sign, and three of them are required by RBI.</p>
  <ol class="jr" id="jr"><li class=""><div class="dt"><svg viewBox="0 0 24 24"><path d="M5 21L9 3M19 21L15 3M12 5v2M12 11v2M12 17v2"></path></svg></div><div><h3>Street and parking</h3><p>Pylon or totem sign, directional road signs</p></div></li><li class=""><div class="dt"><svg viewBox="0 0 24 24"><path d="M3 21h18M4 21V9l8-5 8 5v12"></path><path d="M8 21v-6h8v6M7 9h10"></path></svg></div><div><h3>Branch facade</h3><p>LED bank name board and ATM fascia</p></div></li><li class="hot"><div class="dt"><svg viewBox="0 0 24 24"><rect x="5" y="3" width="14" height="18" rx="2"></rect><path d="M9 8h6M9 12h6M9 16h4"></path></svg></div><div><h3>Outside the door</h3><p>Branch name, working days, hours, weekly off</p></div></li><li class=""><div class="dt"><svg viewBox="0 0 24 24"><path d="M5 21V4h10v17M15 6h4v15M12 12h.01"></path></svg></div><div><h3>Entrance</h3><p>Ramp sign, accessibility notice, CCTV notice</p></div></li><li class="hot"><div class="dt"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path d="M9.5 9a2.5 2.5 0 015 .5c0 1.5-2.5 2-2.5 3.5M12 17h.01"></path></svg></div><div><h3>Enquiry desk</h3><p>"May I Help You" counter sign</p></div></li><li class="hot"><div class="dt"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="14" rx="1"></rect><path d="M7 8h10M7 11h10M7 14h6M12 18v3"></path></svg></div><div><h3>Banking hall</h3><p>Comprehensive Notice Board, rates, time norms</p></div></li><li class=""><div class="dt"><svg viewBox="0 0 24 24"><path d="M3 12h18v8H3zM6 12V8h12v4"></path><path d="M10 4h4"></path></svg></div><div><h3>Counters and cabins</h3><p>Counter numbers, service names, cabin plates</p></div></li><li class=""><div class="dt"><svg viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="2"></rect><rect x="7" y="6" width="10" height="6"></rect><path d="M8 16h8"></path></svg></div><div><h3>ATM lobby</h3><p>ATM safety signs, helpline, Braille-ready ATM signs</p></div></li></ol>
  <p class="jnote"><i></i><b>Highlighted points</b> carry displays that RBI requires.</p>
 </div>
</section>

<!-- MOCKUPS -->
<style>
.mk{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:20px}
.mki{background:#fff;border:1px solid var(--line);border-radius:15px;overflow:hidden;transition:var(--tr);margin:0}
.mki:hover{transform:translateY(-4px);box-shadow:0 14px 32px rgba(0,0,0,.08)}
.mki svg{display:block;width:100%;height:auto;background:#eef1f5}
.mki figcaption{padding:14px 16px 18px}
.mki h3{font-size:18px;font-weight:600;color:var(--ink);margin-bottom:4px}
.mki p{font-size:15px;color:var(--mute);margin:0;line-height:1.5}
@media(max-width:991.98px){.mk{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:640px){.mk{grid-template-columns:1fr}.mki h3{font-size:20px}.mki p{font-size:16px}}
</style>
<section class="sec g" id="designs">
 <div class="ctn">
  <h2 class="tt">Bank Sign Board Designs</h2>
  <p class="sub">Eight bank sign board formats, drawn to show how each one is built and where it goes. We adapt every design to your bank's brand guidelines.</p>
  <div class="mk" id="mk"><figure class="mki"><svg viewBox="0 0 320 200" role="img" aria-hidden="true"><rect width="320" height="200" fill="#dfe6ee"></rect><rect x="20" y="60" width="280" height="140" fill="#c9d2dd"></rect><rect x="20" y="40" width="280" height="44" fill="#1d3557"></rect><circle cx="58" cy="62" r="15" fill="#E43D12"></circle><path d="M50 62h16M58 54v16" stroke="#fff" stroke-width="3"></path><text x="84" y="70" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="22" letter-spacing="2">YOUR BANK</text><rect x="40" y="100" width="110" height="100" fill="#9fb3c8"></rect><rect x="170" y="100" width="110" height="100" fill="#9fb3c8"></rect><path d="M95 100v100M225 100v100" stroke="#7f94aa" stroke-width="2"></path><rect x="20" y="84" width="280" height="4" fill="#ffd27a" opacity=".7"></rect></svg><figcaption><h3>Bank facade LED name board</h3><p>ACP fascia with illuminated 3D letters</p></figcaption></figure><figure class="mki"><svg viewBox="0 0 320 200" role="img" aria-hidden="true"><rect width="320" height="200" fill="#e7ebf0"></rect><rect x="70" y="30" width="180" height="40" rx="4" fill="#E43D12"></rect><text x="160" y="58" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="22">ATM · 24×7</text><rect x="80" y="70" width="160" height="130" fill="#cfd6df"></rect><rect x="120" y="85" width="80" height="115" rx="6" fill="#1d3557"></rect><rect x="132" y="98" width="56" height="38" rx="3" fill="#8fd0ff"></rect><rect x="138" y="146" width="44" height="18" rx="2" fill="#2c4a70"></rect><rect x="146" y="172" width="28" height="4" fill="#0f2238"></rect></svg><figcaption><h3>ATM fascia and canopy</h3><p>Backlit header for 24×7 visibility</p></figcaption></figure><figure class="mki"><svg viewBox="0 0 320 200" role="img" aria-hidden="true"><rect width="320" height="200" fill="#e3e9ef"></rect><rect x="0" y="172" width="320" height="28" fill="#b9c2cc"></rect><rect x="128" y="14" width="64" height="160" rx="6" fill="#1d3557"></rect><circle cx="160" cy="44" r="16" fill="#E43D12"></circle><path d="M152 44h16M160 36v16" stroke="#fff" stroke-width="3"></path><text x="160" y="80" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="9">YOUR BANK</text><rect x="138" y="94" width="44" height="22" rx="3" fill="#fff"></rect><text x="160" y="110" text-anchor="middle" fill="#1d3557" font-family="Roboto,Arial" font-weight="700" font-size="11">ATM</text><rect x="138" y="122" width="44" height="22" rx="3" fill="#fff"></rect><text x="160" y="137" text-anchor="middle" fill="#1d3557" font-family="Roboto,Arial" font-weight="700" font-size="8">BRANCH</text><rect x="148" y="174" width="24" height="10" fill="#8a96a3"></rect></svg><figcaption><h3>Pylon and totem sign</h3><p>Double-sided, internally lit</p></figcaption></figure><figure class="mki"><svg viewBox="0 0 320 200" role="img" aria-hidden="true"><rect width="320" height="200" fill="#d8dee6"></rect><rect x="70" y="22" width="180" height="156" rx="6" fill="#fff" stroke="#1d3557" stroke-width="4"></rect><rect x="70" y="22" width="180" height="34" rx="6" fill="#1d3557"></rect><text x="160" y="45" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="13">YOUR BANK · MG ROAD</text><text x="84" y="80" fill="#1d3557" font-family="Roboto,Arial" font-size="11" font-weight="700">Working days</text><rect x="178" y="71" width="58" height="10" rx="2" fill="#dbe2ea"></rect><text x="84" y="104" fill="#1d3557" font-family="Roboto,Arial" font-size="11" font-weight="700">Working hours</text><rect x="178" y="95" width="58" height="10" rx="2" fill="#dbe2ea"></rect><text x="84" y="128" fill="#1d3557" font-family="Roboto,Arial" font-size="11" font-weight="700">Weekly holiday</text><rect x="178" y="119" width="58" height="10" rx="2" fill="#dbe2ea"></rect><text x="84" y="152" fill="#1d3557" font-family="Roboto,Arial" font-size="11" font-weight="700">Non-banking day</text><rect x="178" y="143" width="58" height="10" rx="2" fill="#dbe2ea"></rect></svg><figcaption><h3>Branch information board</h3><p>Name, working days, hours and weekly off (RBI)</p></figcaption></figure><figure class="mki"><svg viewBox="0 0 320 200" role="img" aria-hidden="true"><rect width="320" height="200" fill="#e2e7ed"></rect><rect x="85" y="10" width="150" height="180" fill="#2b2b33"></rect><rect x="93" y="18" width="134" height="164" fill="#fff"></rect><text x="160" y="34" text-anchor="middle" fill="#1d3557" font-family="Roboto,Arial" font-weight="700" font-size="8">COMPREHENSIVE NOTICE BOARD</text><rect x="120" y="38" width="80" height="8" rx="2" fill="#fde3da"></rect><rect x="101" y="54" width="14" height="14" rx="3" fill="#E43D12"></rect><text x="108" y="65" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="10">A</text><rect x="121" y="55" width="96" height="5" rx="2" fill="#c9d1db"></rect><rect x="121" y="63" width="70" height="4" rx="2" fill="#e3e8ee"></rect><rect x="101" y="79" width="14" height="14" rx="3" fill="#E43D12"></rect><text x="108" y="90" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="10">B</text><rect x="121" y="80" width="96" height="5" rx="2" fill="#c9d1db"></rect><rect x="121" y="88" width="70" height="4" rx="2" fill="#e3e8ee"></rect><rect x="101" y="104" width="14" height="14" rx="3" fill="#E43D12"></rect><text x="108" y="115" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="10">C</text><rect x="121" y="105" width="96" height="5" rx="2" fill="#c9d1db"></rect><rect x="121" y="113" width="70" height="4" rx="2" fill="#e3e8ee"></rect><rect x="101" y="129" width="14" height="14" rx="3" fill="#E43D12"></rect><text x="108" y="140" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="10">D</text><rect x="121" y="130" width="96" height="5" rx="2" fill="#c9d1db"></rect><rect x="121" y="138" width="70" height="4" rx="2" fill="#e3e8ee"></rect><rect x="101" y="154" width="14" height="14" rx="3" fill="#E43D12"></rect><text x="108" y="165" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="10">E</text><rect x="121" y="155" width="96" height="5" rx="2" fill="#c9d1db"></rect><rect x="121" y="163" width="70" height="4" rx="2" fill="#e3e8ee"></rect></svg><figcaption><h3>Comprehensive Notice Board</h3><p>RBI format, minimum 2 × 2 ft</p></figcaption></figure><figure class="mki"><svg viewBox="0 0 320 200" role="img" aria-hidden="true"><rect width="320" height="200" fill="#dde3ea"></rect><rect x="40" y="24" width="240" height="140" rx="8" fill="#0d1117"></rect><rect x="48" y="32" width="224" height="24" rx="3" fill="#E43D12"></rect><text x="160" y="49" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="12">DEPOSIT RATES</text><rect x="56" y="68" width="90" height="8" rx="2" fill="#3a4556"></rect><rect x="226" y="68" width="38" height="8" rx="2" fill="#f2b705"></rect><rect x="56" y="90" width="90" height="8" rx="2" fill="#3a4556"></rect><rect x="226" y="90" width="38" height="8" rx="2" fill="#f2b705"></rect><rect x="56" y="112" width="90" height="8" rx="2" fill="#3a4556"></rect><rect x="226" y="112" width="38" height="8" rx="2" fill="#f2b705"></rect><rect x="56" y="134" width="90" height="8" rx="2" fill="#3a4556"></rect><rect x="226" y="134" width="38" height="8" rx="2" fill="#f2b705"></rect><rect x="150" y="164" width="20" height="24" fill="#8a96a3"></rect><rect x="120" y="186" width="80" height="6" rx="2" fill="#8a96a3"></rect></svg><figcaption><h3>Digital interest rate board</h3><p>Centrally updated LED or LCD display</p></figcaption></figure><figure class="mki"><svg viewBox="0 0 320 200" role="img" aria-hidden="true"><rect width="320" height="200" fill="#eef1f4"></rect><path d="M0 18h320" stroke="#b6bfca" stroke-width="4"></path><path d="M70 18v28M110 18v28" stroke="#8a96a3" stroke-width="2"></path><rect x="52" y="46" width="76" height="56" rx="6" fill="#1d3557"></rect><circle cx="74" cy="74" r="14" fill="#E43D12"></circle><text x="74" y="80" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="16">1</text><text x="91" y="78" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="8.5">Cash</text><path d="M160 18v28M200 18v28" stroke="#8a96a3" stroke-width="2"></path><rect x="142" y="46" width="76" height="56" rx="6" fill="#1d3557"></rect><circle cx="164" cy="74" r="14" fill="#E43D12"></circle><text x="164" y="80" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="16">2</text><text x="181" y="78" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="8.5">Deposits</text><path d="M250 18v28M290 18v28" stroke="#8a96a3" stroke-width="2"></path><rect x="232" y="46" width="76" height="56" rx="6" fill="#1d3557"></rect><circle cx="254" cy="74" r="14" fill="#E43D12"></circle><text x="254" y="80" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="16">3</text><text x="271" y="78" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="8.5">Loans</text><rect x="20" y="140" width="280" height="60" fill="#c3ccd6"></rect><rect x="20" y="136" width="280" height="8" fill="#9aa7b5"></rect></svg><figcaption><h3>Counter number signs</h3><p>Hanging signs with service names</p></figcaption></figure><figure class="mki"><svg viewBox="0 0 320 200" role="img" aria-hidden="true"><rect width="320" height="200" fill="#e9edf1"></rect><rect x="100" y="20" width="120" height="180" fill="#c8a97e"></rect><rect x="108" y="28" width="104" height="172" fill="#d6b88c"></rect><circle cx="198" cy="118" r="5" fill="#8a6a3d"></circle><rect x="118" y="56" width="84" height="36" rx="4" fill="#fff" stroke="#1d3557" stroke-width="2"></rect><rect x="118" y="56" width="8" height="36" fill="#E43D12"></rect><text x="164" y="72" text-anchor="middle" fill="#1d3557" font-family="Roboto,Arial" font-weight="700" font-size="8.5">Branch Manager</text><rect x="136" y="78" width="54" height="6" rx="2" fill="#cfd6df"></rect></svg><figcaption><h3>Cabin and door plates</h3><p>Modular plates with slide-in names</p></figcaption></figure></div>
  <p class="note">Illustrations show typical layouts with placeholder branding.</p>
 </div>
</section>

<!-- RBI -->
<section class="sec" id="rbi">
 <div class="ctn">
  <h2 class="tt">RBI Signage Checklist for Bank Branches</h2>
  <p class="sub">RBI's Responsible Business Conduct Directions, 2025 set out what every commercial bank branch must display. Here is each requirement, the clause it comes from, and the sign we supply to meet it.</p>
  <div class="nb">
   <aside class="ring">
    <svg viewBox="0 0 200 200" role="img" aria-label="12 display requirements for bank branches in 5 groups">
     <circle cx="100" cy="100" r="80" fill="none" stroke="rgba(255,255,255,.1)" stroke-width="22"></circle>
     <g id="arcs"><circle cx="100" cy="100" r="80" fill="none" stroke="#E43D12" stroke-width="22" stroke-dasharray="164.5516081914556 502.6548245743669" transform="rotate(-90 100 100)"></circle><circle cx="100" cy="100" r="80" fill="none" stroke="#f7a184" stroke-width="22" stroke-dasharray="164.5516081914556 502.6548245743669" transform="rotate(30 100 100)"></circle><circle cx="100" cy="100" r="80" fill="none" stroke="#ffffff" stroke-width="22" stroke-dasharray="38.8879020478639 502.6548245743669" transform="rotate(150 100 100)"></circle><circle cx="100" cy="100" r="80" fill="none" stroke="#ffd2c3" stroke-width="22" stroke-dasharray="80.7758040957278 502.6548245743669" transform="rotate(180 100 100)"></circle><circle cx="100" cy="100" r="80" fill="none" stroke="#8c8c99" stroke-width="22" stroke-dasharray="38.8879020478639 502.6548245743669" transform="rotate(240 100 100)"></circle></g>
     <text x="100" y="100" text-anchor="middle" fill="#fff" font-size="50" font-weight="700" font-family="Lora,Georgia,serif">12</text>
     <text x="100" y="126" text-anchor="middle" fill="rgba(255,255,255,.7)" font-size="13" font-family="Roboto,sans-serif">display rules</text>
    </svg>
    <p><strong style="color:#fff">12 display requirements in 5 groups</strong> apply to every branch. Missing or outdated boards show up in RBI inspections and in customer complaints, and both cost far more than the signs themselves.</p>
    <ul id="legend"><li style="display:flex;gap:9px;align-items:center"><i style="width:12px;height:12px;border-radius:3px;background:#E43D12;flex:none"></i>Customer guidance (4)</li><li style="display:flex;gap:9px;align-items:center"><i style="width:12px;height:12px;border-radius:3px;background:#f7a184;flex:none"></i>Comprehensive Notice Board (4)</li><li style="display:flex;gap:9px;align-items:center"><i style="width:12px;height:12px;border-radius:3px;background:#ffffff;flex:none"></i>Outside the premises (1)</li><li style="display:flex;gap:9px;align-items:center"><i style="width:12px;height:12px;border-radius:3px;background:#ffd2c3;flex:none"></i>Accessibility (2)</li><li style="display:flex;gap:9px;align-items:center"><i style="width:12px;height:12px;border-radius:3px;background:#8c8c99;flex:none"></i>Deposit insurance (1)</li></ul>
   </aside>
   <div>
    <table class="nt stack"><thead><tr><th>Source</th><th>What must be displayed</th><th>Sign we supply</th></tr></thead><tbody id="nbody"><tr><td data-l="Source"><span class="code">Para 44</span></td><td data-l="What must be displayed">"Enquiry" or "May I Help You" counter near the entry of the banking hall</td><td data-l="Sign we supply">Counter sign and overhead identifier</td></tr><tr><td data-l="Source"><span class="code">Para 45</span></td><td data-l="What must be displayed">Time norms for specialised transactions, displayed in the banking hall</td><td data-l="Sign we supply">Time norms board</td></tr><tr><td data-l="Source"><span class="code">Annex I (A)</span></td><td data-l="What must be displayed">Key deposit interest rates and forex rates displayed separately</td><td data-l="Sign we supply">Rate board or digital rate display</td></tr><tr><td data-l="Source"><span class="code">Annex I (C)</span></td><td data-l="What must be displayed">Grievance contacts, regional office and Ombudsman details</td><td data-l="Sign we supply">Grievance redressal board</td></tr><tr><td data-l="Source"><span class="code">Para 47</span></td><td data-l="What must be displayed">Comprehensive Notice Board in the RBI format, minimum 2 × 2 ft</td><td data-l="Sign we supply">Framed CNB with replaceable inserts</td></tr><tr><td data-l="Source"><span class="code">Para 48(1)</span></td><td data-l="What must be displayed">Board shows the date up to which it was updated</td><td data-l="Sign we supply">"Updated up to" date strip</td></tr><tr><td data-l="Source"><span class="code">Para 48(3)</span></td><td data-l="What must be displayed">Bilingual in Hindi-speaking states, trilingual in other states</td><td data-l="Sign we supply">Multilingual board layouts</td></tr><tr><td data-l="Source"><span class="code">Para 48(4)</span></td><td data-l="What must be displayed">Recent changes clearly marked</td><td data-l="Sign we supply">Changeable "changed on" strips</td></tr><tr><td data-l="Source"><span class="code">Para 49</span></td><td data-l="What must be displayed">Bank and branch name, working days, working hours and weekly off-days outside the premises</td><td data-l="Sign we supply">Outdoor branch information board</td></tr><tr><td data-l="Source"><span class="code">Para 94–95</span></td><td data-l="What must be displayed">Ramps at ATMs and branch entrances, or reasons displayed where not feasible</td><td data-l="Sign we supply">Ramp and accessibility signs</td></tr><tr><td data-l="Source"><span class="code">Para 99</span></td><td data-l="What must be displayed">Notice about magnifying glasses and facilities for persons with disabilities</td><td data-l="Sign we supply">Accessibility facilities notice</td></tr><tr><td data-l="Source"><span class="code">DICGC</span></td><td data-l="What must be displayed">Deposit insurance information for depositors</td><td data-l="Sign we supply">Framed DICGC display</td></tr></tbody></table>
    <p class="src">Source: <a href="https://avantiscdnprodstorage.blob.core.windows.net/legalupdatedocs/49996/Reserve-Bank-of-India-Commercial-Banks-Responsible-Business-Conduct-Directions-2025-DEC012025.pdf" target="_blank" rel="nofollow noopener noreferrer">RBI (Commercial Banks – Responsible Business Conduct) Directions, 2025</a>, dated 28 November 2025, and the <a href="https://www.dicgc.org.in/guide-to-deposit-insurance" target="_blank" rel="nofollow noopener noreferrer">DICGC guide to deposit insurance</a>. Rules differ for co-operative banks, small finance banks and NBFCs, so check the directions that apply to your institution.</p>
   </div>
  </div>
 </div>
</section>

<!-- CNB ANATOMY + LANGUAGE -->
<style>
.cnbw{display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,1fr);gap:44px;align-items:start}
.cnb{background:#fff;border:10px solid #2b2b33;border-radius:10px;padding:18px;box-shadow:0 18px 40px rgba(0,0,0,.12);position:relative;color:var(--ink)}
.cnb .hd2{display:flex;justify-content:space-between;align-items:center;border-bottom:2px solid var(--ink);padding-bottom:8px;margin-bottom:10px;gap:8px;flex-wrap:wrap}
.cnb .hd2 b{font-family:var(--h);font-size:18px}
.cnb .hd2 span{font-size:12.5px;background:var(--tint);color:var(--pd);padding:3px 9px;border-radius:6px;font-weight:700}
.cnb .sec2{display:grid;grid-template-columns:34px 1fr;gap:10px;padding:9px 0;border-bottom:1px dashed #cfd3da}
.cnb .sec2:last-of-type{border:0}
.cnb .sec2 i{font-style:normal;width:30px;height:30px;border-radius:8px;background:var(--p);color:#fff;display:grid;place-items:center;font-weight:700;font-size:15px}
.cnb .sec2 b{display:block;font-size:15px}
.cnb .sec2 small{display:block;font-size:13.5px;color:var(--mute);line-height:1.4}
.cnb .dim{position:absolute;right:-30px;top:10px;bottom:10px;width:16px;border:2px solid var(--p);border-left:0;font-size:12px;color:var(--p)}
.cnb .dim span{position:absolute;left:20px;top:50%;transform:translateY(-50%) rotate(90deg);transform-origin:left center;white-space:nowrap;font-weight:700}
.lpk h3{font-size:24px;font-weight:600;color:var(--p);margin-bottom:10px}
.lpk p{font-size:17px;color:var(--txt)}
.lpk label{display:block;font-weight:500;margin:18px 0 8px;font-size:16px}
.lpk select{width:100%;min-height:50px;font-size:17px;font-family:var(--b);padding:10px 14px;border:1.5px solid var(--line);border-radius:8px;background:#fff;color:var(--ink)}
.lres{margin-top:16px;background:var(--light);border:1px solid var(--line);border-radius:15px;padding:20px}
.lres b{font-family:var(--h);font-size:22px;color:var(--ink);display:block;margin-bottom:10px}
.chips{display:flex;flex-wrap:wrap;gap:8px}
.chips span{background:var(--p);color:#fff;border-radius:99px;padding:7px 16px;font-size:15px;font-weight:500}
.chips span.e{background:var(--dark2)}
.lres p{font-size:15px;color:var(--mute);margin:12px 0 0}
.rules{list-style:none;padding:0;margin:24px 0 0;display:grid;gap:10px}
.rules li{padding-left:30px;position:relative;font-size:16.5px;color:var(--txt)}
.rules li::before{content:"✓";position:absolute;left:0;top:0;width:22px;height:22px;border-radius:50%;background:var(--tint);color:var(--pd);font-weight:700;font-size:13px;display:grid;place-items:center}
@media(max-width:991.98px){.cnbw{grid-template-columns:1fr}.cnb{margin-right:30px}}
</style>
<section class="sec g" id="notice-board">
 <div class="ctn">
  <h2 class="tt">Comprehensive Notice Board for Banks: Format, Size and Languages</h2>
  <p class="sub">The Comprehensive Notice Board (CNB) is the one display every RBI-regulated commercial bank branch must have. Here is how the RBI format is laid out and the languages it must use in your state.</p>
  <div class="cnbw">
   <div class="cnb" role="img" aria-label="Layout of the RBI Comprehensive Notice Board with sections A to E">
    <div class="hd2"><b>Comprehensive Notice Board</b><span>Updated up to __ / __ / ____</span></div>
    <div id="cnbs"><div class="sec2"><i>A</i><div><b>Customer service information</b><small>Rates displayed, nomination, soiled notes and coins exchange, cheque collection</small></div></div><div class="sec2"><i>B</i><div><b>Service charges</b><small>Minimum balance and charges for non-maintenance</small></div></div><div class="sec2"><i>C</i><div><b>Grievance redressal</b><small>Branch, regional office and Ombudsman contacts</small></div></div><div class="sec2"><i>D</i><div><b>Other services provided</b><small>Tax collection, PPF, senior citizens scheme, BSBD accounts and more</small></div></div><div class="sec2"><i>E</i><div><b>Information in booklet form</b><small>Policies, citizen's charter and full service charges at the help desk</small></div></div></div>
    <div class="dim"><span>Minimum 2 ft × 2 ft</span></div>
   </div>
   <div class="lpk">
    <h3>Which languages does your board need?</h3>
    <p>RBI requires the notice board to be bilingual in Hindi-speaking states and trilingual in all other states. Choose a state to see what your branch boards should carry.</p>
    <label for="state">Branch location</label>
    <select id="state"><option value="0">Karnataka</option><option value="1">Tamil Nadu</option><option value="2">Kerala</option><option value="3">Andhra Pradesh</option><option value="4">Telangana</option><option value="5">Maharashtra</option><option value="6">Gujarat</option><option value="7">West Bengal</option><option value="8">Odisha</option><option value="9">Punjab</option><option value="10">Assam</option><option value="11">Goa</option><option value="12">Delhi</option><option value="13">Uttar Pradesh</option><option value="14">Bihar</option><option value="15">Madhya Pradesh</option><option value="16">Rajasthan</option><option value="17">Haryana</option><option value="18">Uttarakhand</option><option value="19">Himachal Pradesh</option><option value="20">Jharkhand</option><option value="21">Chhattisgarh</option></select>
    <div class="lres" id="lres" aria-live="polite"><b>Trilingual board for Karnataka</b><div class="chips"><span>Kannada</span><span>Hindi</span><span class="e">English</span></div><p>Trilingual because Karnataka is not a Hindi-speaking state. We set every language in one consistent type system, so the board stays readable.</p></div>
    <ul class="rules">
     <li>Readable from 3 to 5 metres, which is why the minimum is 2 × 2 ft</li>
     <li>A dated "Updated up to" strip, changed on every revision</li>
     <li>Recent changes marked, such as "changed on …"</li>
     <li>Simple, readable design; the pattern and colours are the bank's choice</li>
    </ul>
   </div>
  </div>
 </div>
</section>

<!-- SPECS -->
<section class="sec" id="specs">
 <div class="ctn">
  <h2 class="tt">Bank Sign Board Specifications: Sizes, Materials &amp; Mounting</h2>
  <p class="sub">Typical builds for each kind of bank sign board. Every size and finish is customised to your brand manual and branch frontage.</p>
  <table class="spec stack">
   <thead><tr><th>Sign board</th><th>Common sizes</th><th>Material</th><th>Mounting</th><th>Finish / lighting</th></tr></thead>
   <tbody id="spec"><tr><td data-l="Sign board">Facade name board</td><td data-l="Common sizes">10×3 ft to 60×5 ft; custom to frontage</td><td data-l="Material">ACP fascia with acrylic or SS 304 3D letters</td><td data-l="Mounting">Facade frame on MS structure</td><td data-l="Finish / lighting">Front-lit, back-lit or halo LED</td></tr><tr><td data-l="Sign board">Pylon / totem</td><td data-l="Common sizes">6 to 15 ft height</td><td data-l="Material">MS frame with ACP cladding</td><td data-l="Mounting">Ground foundation</td><td data-l="Finish / lighting">Internally lit, double-sided</td></tr><tr><td data-l="Sign board">ATM fascia / canopy</td><td data-l="Common sizes">To ATM lobby width</td><td data-l="Material">ACP with acrylic face</td><td data-l="Mounting">Facade or canopy frame</td><td data-l="Finish / lighting">LED backlit, 24×7</td></tr><tr><td data-l="Sign board">Branch information board</td><td data-l="Common sizes">2×1.5 ft to 3×2 ft</td><td data-l="Material">Acrylic, SS or aluminium</td><td data-l="Mounting">Wall studs beside entrance</td><td data-l="Finish / lighting">UV print, multilingual</td></tr><tr><td data-l="Sign board">Comprehensive Notice Board</td><td data-l="Common sizes">Minimum 2×2 ft (RBI)</td><td data-l="Material">Framed acrylic with replaceable inserts</td><td data-l="Mounting">Wall, banking hall</td><td data-l="Finish / lighting">Dated insert strips, multilingual</td></tr><tr><td data-l="Sign board">Rate board</td><td data-l="Common sizes">24×36 in boards; 32 to 55 in screens</td><td data-l="Material">Acrylic with change strips, or LCD / LED</td><td data-l="Mounting">Wall or stand</td><td data-l="Finish / lighting">Manual strips or CMS-controlled</td></tr><tr><td data-l="Sign board">Counter signs</td><td data-l="Common sizes">12×4 in to 24×8 in</td><td data-l="Material">Acrylic, aluminium modular</td><td data-l="Mounting">Hanging, desk-top or wall</td><td data-l="Finish / lighting">Numbers and service names</td></tr><tr><td data-l="Sign board">Cabin / door plates</td><td data-l="Common sizes">8×3 in to 12×4 in</td><td data-l="Material">Acrylic, brushed SS</td><td data-l="Mounting">Studs or tape</td><td data-l="Finish / lighting">Slide-in name inserts</td></tr></tbody>
  </table>
  <p class="note">Sizes are typical starting points. The Comprehensive Notice Board minimum of 2 × 2 ft comes from RBI; every other size is set by viewing distance and frontage.</p>
 </div>
</section>

<!-- ZONES -->
<section class="sec g" id="zones">
 <div class="ctn">
  <h2 class="tt">Bank Branch Signage Planner: Signs Needed in Each Zone</h2>
  <p class="sub">We plan every branch in five zones. Choose a zone to see the sign schedule we start from; boxes marked in orange are required by RBI or fire safety rules.</p>
  <div class="zt" role="tablist" id="zt"><button role="tab" aria-selected="true" data-i="0">Outside the branch</button><button role="tab" aria-selected="false" data-i="1">Banking hall</button><button role="tab" aria-selected="false" data-i="2">Counters and cabins</button><button role="tab" aria-selected="false" data-i="3">ATM lobby</button><button role="tab" aria-selected="false" data-i="4">Back office and strongroom</button></div>
  <div class="zp" role="tabpanel" id="zp" aria-live="polite"><div><h3>Outside the branch</h3><p class="who">What passers-by, drivers and arriving customers see.</p><p style="margin:22px 0 0;font-weight:500;font-size:15px">Signage density</p><div class="zb"><i style="width:80%"></i></div><p style="font-size:15px;color:var(--mute)">9 sign types in a typical schedule</p><p style="font-size:15px;color:var(--mute);margin-top:18px">Orange boxes are required by RBI or fire safety rules.</p></div><ul class="zl"><li class="">Facade LED name board</li><li class="cr">Branch name, working days and hours</li><li class="cr">Weekly holiday and non-banking day</li><li class="">ATM fascia or canopy</li><li class="">Pylon or totem sign</li><li class="">Directional road signs</li><li class="">Parking signs</li><li class="cr">Ramp sign</li><li class="">CCTV surveillance notice</li></ul></div>
 </div>
</section>

<!-- SIZE -->
<section class="sec d" id="size">
 <div class="ctn">
  <h2 class="tt">Bank Name Board Size Guide: How Big Should the Letters Be?</h2>
  <p class="sub">A facade board has to be read from across the road, often from a moving vehicle. We size letters at 1 inch per 10 feet of viewing distance for comfortable reading, with 1 inch per 40 feet as the outer limit. Move the slider to your viewing distance.</p>
  <div class="calc">
   <div>
    <label for="dist">Viewing distance: <span id="dval">30 ft (9.1 m)</span></label>
    <input type="range" id="dist" min="5" max="300" step="5" value="30">
    <div class="pre" id="pre"><button data-v="5">Cabin door · 5 ft</button><button data-v="30">Banking hall · 30 ft</button><button data-v="60">Across the road · 60 ft</button><button data-v="120">Pylon on main road · 120 ft</button><button data-v="200">Highway facing · 200 ft</button></div>
    <div class="out">
     <div><b id="rec">3.0″</b><span>Recommended letter height (<span id="recmm">76 mm</span>), readable at a glance</span></div>
     <div><b id="min">0.8″</b><span>Bare minimum (<span id="minmm">19 mm</span>), readable only when standing still</span></div>
    </div>
    <p class="tip">For facades on busy roads, add 25% to the recommended height, because passers-by in vehicles get only a second or two to read your name.</p>
   </div>
   <div class="stage" aria-hidden="true">
    <div class="board" id="board" style="font-size: 43.4563px;">YOUR BANK · ATM →</div>
    <div class="gr"><svg viewBox="0 0 24 40"><circle cx="12" cy="5" r="4.5" fill="#fff"></circle><path d="M12 10v16M12 26l-6 13M12 26l6 13M4 17h16" stroke="#fff" stroke-width="3" stroke-linecap="round"></path></svg><em id="glab">viewer → sign: 30 ft</em></div>
   </div>
  </div>
 </div>
</section>

<!-- MATERIALS -->
<section class="sec" id="materials">
 <div class="ctn">
  <h2 class="tt">Best Materials for Bank Sign Boards Compared</h2>
  <p class="sub">Bank signs must look premium for years, outdoors and in. This is how the materials we use compare, scored 1 to 5 from our project experience.</p>
  <div class="mt" id="mt"><div class="mr h"><div>Material and best use</div><div>Durability</div><div>Premium look</div><div>Cost-efficiency</div><div>Easy to update</div></div><div class="mr"><div><b>ACP with 3D LED acrylic letters</b><small>Facade name boards and ATM fascias</small></div><div><span class="ml">Durability</span><div class="bar " role="img" aria-label="Durability: 4 out of 5"><i style="width:80%"></i></div></div><div><span class="ml">Premium look</span><div class="bar k" role="img" aria-label="Premium look: 4 out of 5"><i style="width:80%"></i></div></div><div><span class="ml">Cost-efficiency</span><div class="bar " role="img" aria-label="Cost-efficiency: 4 out of 5"><i style="width:80%"></i></div></div><div><span class="ml">Easy to update</span><div class="bar " role="img" aria-label="Easy to update: 2 out of 5"><i style="width:40%"></i></div></div></div><div class="mr"><div><b>Stainless steel / brass letters</b><small>Premium and heritage branch facades</small></div><div><span class="ml">Durability</span><div class="bar " role="img" aria-label="Durability: 5 out of 5"><i style="width:100%"></i></div></div><div><span class="ml">Premium look</span><div class="bar k" role="img" aria-label="Premium look: 5 out of 5"><i style="width:100%"></i></div></div><div><span class="ml">Cost-efficiency</span><div class="bar " role="img" aria-label="Cost-efficiency: 2 out of 5"><i style="width:40%"></i></div></div><div><span class="ml">Easy to update</span><div class="bar " role="img" aria-label="Easy to update: 1 out of 5"><i style="width:20%"></i></div></div></div><div class="mr"><div><b>Acrylic (cut, printed or frosted)</b><small>Notice boards, counter signs, plates</small></div><div><span class="ml">Durability</span><div class="bar " role="img" aria-label="Durability: 4 out of 5"><i style="width:80%"></i></div></div><div><span class="ml">Premium look</span><div class="bar k" role="img" aria-label="Premium look: 5 out of 5"><i style="width:100%"></i></div></div><div><span class="ml">Cost-efficiency</span><div class="bar " role="img" aria-label="Cost-efficiency: 4 out of 5"><i style="width:80%"></i></div></div><div><span class="ml">Easy to update</span><div class="bar " role="img" aria-label="Easy to update: 3 out of 5"><i style="width:60%"></i></div></div></div><div class="mr"><div><b>Modular aluminium system</b><small>Cabin plates and interior wayfinding</small></div><div><span class="ml">Durability</span><div class="bar " role="img" aria-label="Durability: 5 out of 5"><i style="width:100%"></i></div></div><div><span class="ml">Premium look</span><div class="bar k" role="img" aria-label="Premium look: 4 out of 5"><i style="width:80%"></i></div></div><div><span class="ml">Cost-efficiency</span><div class="bar " role="img" aria-label="Cost-efficiency: 3 out of 5"><i style="width:60%"></i></div></div><div><span class="ml">Easy to update</span><div class="bar " role="img" aria-label="Easy to update: 5 out of 5"><i style="width:100%"></i></div></div></div><div class="mr"><div><b>Printed vinyl and wall graphics</b><small>Brand walls, glass manifestation</small></div><div><span class="ml">Durability</span><div class="bar " role="img" aria-label="Durability: 2 out of 5"><i style="width:40%"></i></div></div><div><span class="ml">Premium look</span><div class="bar k" role="img" aria-label="Premium look: 3 out of 5"><i style="width:60%"></i></div></div><div><span class="ml">Cost-efficiency</span><div class="bar " role="img" aria-label="Cost-efficiency: 5 out of 5"><i style="width:100%"></i></div></div><div><span class="ml">Easy to update</span><div class="bar " role="img" aria-label="Easy to update: 4 out of 5"><i style="width:80%"></i></div></div></div><div class="mr"><div><b>Digital LED and LCD displays</b><small>Rate boards, queue and token screens</small></div><div><span class="ml">Durability</span><div class="bar " role="img" aria-label="Durability: 4 out of 5"><i style="width:80%"></i></div></div><div><span class="ml">Premium look</span><div class="bar k" role="img" aria-label="Premium look: 4 out of 5"><i style="width:80%"></i></div></div><div><span class="ml">Cost-efficiency</span><div class="bar " role="img" aria-label="Cost-efficiency: 1 out of 5"><i style="width:20%"></i></div></div><div><span class="ml">Easy to update</span><div class="bar " role="img" aria-label="Easy to update: 5 out of 5"><i style="width:100%"></i></div></div></div></div>
 </div>
</section>

<!-- DIGITAL -->
<style>
.dc .ic{height:130px;display:grid;place-items:center;background:linear-gradient(135deg,#1d1d25,#111116)}
.dc .ic svg{width:64px;height:64px;stroke:var(--ph);fill:none;stroke-width:1.5;stroke-linecap:round;stroke-linejoin:round}
</style>
<section class="sec d" id="digital">
 <div class="ctn">
  <h2 class="tt">Digital Signage for Banks</h2>
  <p class="sub">Interest rates, forex rates and queue numbers change constantly. Digital bank signage updates them in every branch at once from one central system, so displays stay accurate without reprinting.</p>
  <div class="dg" id="dg"><article class="dc"><div class="ic"><svg viewBox="0 0 24 24"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"></path></svg></div><div><h3>Interest and forex rate boards</h3><p>Deposit, loan and forex rates pushed to every branch from head office, so displays stay correct.</p></div></article><article class="dc"><div class="ic"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="12" rx="2"></rect><path d="M8 9v4M12 9v4M16 9h-1.5v4M10 21h4"></path></svg></div><div><h3>Token and queue displays</h3><p>Token numbers and counter calls on screen, for calmer, shorter queues in the banking hall.</p></div></article><article class="dc"><div class="ic"><svg viewBox="0 0 24 24"><rect x="2" y="4" width="9" height="7"></rect><rect x="13" y="4" width="9" height="7"></rect><rect x="2" y="13" width="9" height="7"></rect><rect x="13" y="13" width="9" height="7"></rect></svg></div><div><h3>Branch video walls</h3><p>Large lobby displays for product launches, schemes and financial awareness messages.</p></div></article><article class="dc"><div class="ic"><svg viewBox="0 0 24 24"><rect x="7" y="2" width="10" height="13" rx="1.5"></rect><path d="M10 15v5M14 15v5M7 20h10M10 11h4"></path></svg></div><div><h3>Self-service kiosks</h3><p>Touch kiosks for passbook help, product information and branch directions.</p></div></article></div>
 </div>
</section>

<!-- PROCESS -->
<section class="sec g" id="process">
 <div class="ctn">
  <h2 class="tt">How We Run a Multi-Branch Bank Signage Rollout</h2>
  <p class="sub">Whether it is one flagship branch or a national rebrand, every rollout follows the same six stages, so the result is identical across all locations.</p>
  <ol class="st" id="steps"><li><h3>Brand and compliance audit</h3><p>We review your brand manual, branch formats and RBI display obligations.</p><em>Week 1</em></li><li><h3>Signage design manual</h3><p>Standard drawings and sizes for every sign type, for small, medium and large branches.</p><em>Week 1–2</em></li><li><h3>Prototype branch</h3><p>One branch is fitted first, so you can approve colours, lighting and finish on site.</p><em>Week 2–3</em></li><li><h3>Batch manufacturing</h3><p>Every sign is made from the same master files and colour references in our Bangalore unit.</p><em>Week 3–6</em></li><li><h3>Synchronised installation</h3><p>Teams install region by region outside banking hours, with photo sign-off per branch.</p><em>Week 4–10</em></li><li><h3>Updates and maintenance</h3><p>Replacement inserts for notice and rate boards, and LED servicing, after go-live.</p><em>Ongoing</em></li></ol>
 </div>
</section>

<!-- CASE STUDIES -->
<style>
.csx3{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:22px}
@media(max-width:991.98px){.csx3{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:640px){.csx3{grid-template-columns:1fr}}
</style>
<section class="sec" id="case-studies">
 <div class="ctn">
  <h2 class="tt">Recent Sign Board Projects</h2>
  <p class="sub">The same design, fabrication and installation team behind our bank signage has delivered for these brands.</p>
  <div class="csx3" id="cs"><a class="cc" href="https://brandsignages.com/case-studies/fortis-hospital-sign-board"><div class="im"><img src="https://brandsignages.com/frontend/Images/case-studies/fortis-hospital-name-board.webp" alt="Fortis Hospital sign board by Brand Signages" loading="lazy" width="600" height="340"></div><div class="tx2"><h3>Fortis Hospital</h3><p>Acrylic LED name board in the exact brand green, installed at height.</p><b>View case study →</b></div></a><a class="cc" href="https://brandsignages.com/case-studies/medplus-pharmacy-sign-board"><div class="im"><img src="https://brandsignages.com/frontend/Images/case-studies/medplus-shop-name-board.webp" alt="MedPlus Pharmacy sign board by Brand Signages" loading="lazy" width="600" height="340"></div><div class="tx2"><h3>MedPlus Pharmacy</h3><p>Uniform illuminated name boards across a multi-store chain.</p><b>View case study →</b></div></a><a class="cc" href="https://brandsignages.com/case-studies/tanishq-sign-board"><div class="im"><img src="https://brandsignages.com/frontend/Images/led-sign-board/tanishq-led-sign-board.webp" alt="Tanishq Showroom sign board by Brand Signages" loading="lazy" width="600" height="340"></div><div class="tx2"><h3>Tanishq Showroom</h3><p>Premium LED sign board for a jewellery showroom.</p><b>View case study →</b></div></a><a class="cc" href="https://brandsignages.com/case-studies/titan-showroom-sign-board"><div class="im"><img src="https://brandsignages.com/frontend/Images/led-sign-board/led-sign-board-titan-watch.webp" alt="Titan Showroom sign board by Brand Signages" loading="lazy" width="600" height="340"></div><div class="tx2"><h3>Titan Showroom</h3><p>LED sign board for a Titan watch showroom.</p><b>View case study →</b></div></a><a class="cc" href="https://brandsignages.com/case-studies/prestidge-group-sign-board"><div class="im"><img src="https://brandsignages.com/frontend/Images/led-sign-board/prestidge-group-sign-board.webp" alt="Prestige Office sign board by Brand Signages" loading="lazy" width="600" height="340"></div><div class="tx2"><h3>Prestige Office</h3><p>Corporate sign board for a Prestige office.</p><b>View case study →</b></div></a><a class="cc" href="https://brandsignages.com/case-studies/cafe-mocha-sign-board"><div class="im"><img src="https://brandsignages.com/frontend/Images/led-sign-board/cafe-mocha-led-sign-board.webp" alt="Café Mocha sign board by Brand Signages" loading="lazy" width="600" height="340"></div><div class="tx2"><h3>Café Mocha</h3><p>Illuminated LED sign board for a café.</p><b>View case study →</b></div></a></div>
  <div class="csall"><a class="hbtn" href="https://brandsignages.com/case-studies">View All Case Studies <span class="ar">→</span></a></div>
 </div>
</section>

<!-- TESTIMONIALS -->
<section class="sec d">
 <div class="ctn">
  <h2 class="tt">Feedback from Our Valuable Clients</h2>
  <p class="sub">What banking clients say after working with us.</p>
  <div class="tg" id="tq"><blockquote class="tq"><p>Brand Signages managed our 200-branch rebranding seamlessly. The consistency across regions was impeccable — every branch looked identical to the design intent, delivered on time and within budget.</p><footer><b>Operations Head</b>Leading Private Sector Bank</footer></blockquote><blockquote class="tq"><p>Their ATM surrounds significantly improved our brand visibility in high-traffic urban areas. The quality of materials and professionalism of the installation team was truly exceptional.</p><footer><b>Marketing Director</b>Global Banking Corporation</footer></blockquote><blockquote class="tq"><p>We needed compliance-ready signage across all 85 new branches with tight timelines. Brand Signages delivered every single sign on schedule, with zero brand deviations. Highly recommended for institutional-scale projects.</p><footer><b>Branch Expansion Head</b>National Co-operative Bank</footer></blockquote></div>
 </div>
</section>

<!-- FAQ -->
<section class="sec" id="faq">
 <div class="ctn">
  <h2 class="tt">Bank Signage FAQs</h2>
  <p class="sub">Answers to the questions bank branch, administration and marketing teams ask us most.</p>
  <div class="fq" id="fq"><details open=""><summary>What must a bank branch display as per RBI?</summary><div><p>Under the RBI (Commercial Banks – Responsible Business Conduct) Directions, 2025, a branch must have a Comprehensive Notice Board in the RBI format, an Enquiry or May I Help You counter near the entrance, time norms for specialised transactions in the banking hall, and the bank and branch name, working days, working hours and weekly off-days displayed outside the premises. Branches must also display a notice about magnifying glasses and other facilities for persons with disabilities. See the <a href="#rbi">RBI signage checklist</a> above.</p></div></details><details><summary>What is the size of a bank's Comprehensive Notice Board?</summary><div><p>RBI says the minimum size may be 2 feet by 2 feet, which allows comfortable reading from 3 to 5 metres. The board must show the date up to which it was updated and mark recent changes.</p></div></details><details><summary>In which languages must bank notice boards be displayed?</summary><div><p>The Comprehensive Notice Board must be bilingual (Hindi and English) in Hindi-speaking states and trilingual (the regional language, Hindi and English) in other states. Use the <a href="#notice-board">state picker</a> above to check yours.</p></div></details><details><summary>What is the price of a bank sign board?</summary><div><p>The price depends on size, material, lighting and the number of branches. Facade LED name boards are priced per square foot, while notice boards, counter signs and cabin plates are priced per piece. Multi-branch orders get volume pricing. We give a free itemised quote from your brand guidelines and branch list.</p></div></details><details><summary>Which material is best for a bank facade name board?</summary><div><p>Most bank facades use an ACP fascia with LED-lit acrylic or stainless steel 3D letters. Stainless steel suits premium and heritage branches, while acrylic LED letters give the brightest night visibility at a lower cost.</p></div></details><details><summary>Can you handle a multi-branch bank signage rollout?</summary><div><p>Yes. Every sign is made from the same master files, colour references and material specifications in our Bangalore facility, and installation teams work across regions at the same time, so branches in metros and rural areas look identical.</p></div></details><details><summary>Will installation disrupt banking hours?</summary><div><p>No. Installation is scheduled outside banking hours in coordination with the branch manager and security staff.</p></div></details><details><summary>Do you make ATM signage and digital rate boards?</summary><div><p>Yes. We make illuminated ATM fascias and canopies, ATM lobby safety signs, and digital interest and forex rate boards that can be updated centrally for every branch.</p></div></details></div>
 </div>
</section>

<!-- CTA -->
<section class="cta">
 <div class="ctn">
  <h2>Plan Your Bank Signage Rollout with Us</h2>
  <p>Share your brand manual and branch list. We'll send you a sign schedule, an RBI display checklist for each branch and an itemised quote.</p>
  <div class="r"><a class="hbtn" href="https://brandsignages.com/contact-us">Request a Consultation <span class="ar">→</span></a><a class="hbtn w" href="tel:+918006606080">Call +91 80066 06080</a></div>
 </div>
</section>

<!-- RELATED -->
<section class="sec g">
 <div class="ctn">
  <h2 class="tt">Our Specialized Solutions</h2>
  <p class="sub">More signage from Brand Signages for banks, offices and commercial spaces.</p>
  <div class="rel" id="rel"><a href="https://brandsignages.com/led-acrylic-3d-glow-sign-board"><img src="https://brandsignages.com/frontend/Images/led-name-boards.webp" alt="LED Sign Board" loading="lazy" width="400" height="250"><div><h3>LED Sign Board</h3><p>Advanced 2nd gen LED sign boards</p></div></a><a href="https://brandsignages.com/name-board-design-for-office-bangalore"><img src="https://brandsignages.com/frontend/Images/office-name-boards.webp" alt="Office Name Board" loading="lazy" width="400" height="250"><div><h3>Office Name Board</h3><p>Premium office name boards</p></div></a><a href="https://brandsignages.com/sign-board-design-bangalore"><img src="https://brandsignages.com/frontend/Images/signage-board-23.webp" alt="Sign Board Design" loading="lazy" width="400" height="250"><div><h3>Sign Board Design</h3><p>Professional designs for all industries</p></div></a><a href="https://brandsignages.com/hospital-signages"><img src="https://brandsignages.com/frontend/Images/hs-crsl-1.webp" alt="Hospital Signage" loading="lazy" width="400" height="250"><div><h3>Hospital Signage</h3><p>Wayfinding and NABH signs for hospitals</p></div></a></div>
 </div>
</section>
</div>
<script>
{
const $=id=>document.getElementById(id);
const Z=[['Outside the branch','What passers-by, drivers and arriving customers see.',80,['Facade LED name board','Branch name, working days and hours','Weekly holiday and non-banking day','ATM fascia or canopy','Pylon or totem sign','Directional road signs','Parking signs','Ramp sign','CCTV surveillance notice'],['Branch name, working days and hours','Weekly holiday and non-banking day','Ramp sign']],
['Banking hall','Where customers wait, read and decide which counter to visit.',95,['"May I Help You" counter','Comprehensive Notice Board','Time norms board','Interest and forex rate board','Grievance and Ombudsman details','Accessibility facilities notice','DICGC deposit insurance display','Token and queue display','Brand wall and product graphics','Directional signs to counters'],['"May I Help You" counter','Comprehensive Notice Board','Time norms board','Interest and forex rate board','Grievance and Ombudsman details','Accessibility facilities notice']],
['Counters and cabins','Where transactions happen and customers meet staff.',60,['Counter number signs','Service names (cash, deposits, loans)','Bilingual or trilingual counter labels','Branch manager cabin plate','Loan and relationship desk signs','Locker room sign','Restricted area signs'],[]],
['ATM lobby','A 24×7 space that must feel safe, bright and easy to use.',55,['ATM fascia lighting','Card blocking and helpline numbers','"Never share your PIN" safety notice','CCTV surveillance notice','Ramp and accessibility signs','Lobby door branding'],['Ramp and accessibility signs']],
['Back office and strongroom','Staff-only areas with security and safety needs.',45,['Staff only signs','Strongroom and vault signs','Fire exit signs','Fire extinguisher signs','Evacuation map','Electrical danger signs','Server room sign'],['Fire exit signs','Fire extinguisher signs','Evacuation map','Electrical danger signs']]];
const zt=$('zt'),zp=$('zp');
zt.innerHTML=Z.map((z,i)=>`<button role="tab" aria-selected="${i==0}" data-i="${i}">${z[0]}</button>`).join('');
function show(i){const z=Z[i];[...zt.children].forEach((b,j)=>b.setAttribute('aria-selected',j==i));
zp.innerHTML=`<div><h3>${z[0]}</h3><p class="who">${z[1]}</p><p style="margin:22px 0 0;font-weight:500;font-size:15px">Signage density</p><div class="zb"><i style="width:${z[2]}%"></i></div><p style="font-size:15px;color:var(--mute)">${z[3].length} sign types in a typical schedule</p><p style="font-size:15px;color:var(--mute);margin-top:18px">Orange boxes are required by RBI or fire safety rules.</p></div><ul class="zl">${z[3].map(s=>`<li class="${z[4].includes(s)?'cr':''}">${s}</li>`).join('')}</ul>`}
zt.addEventListener('click',e=>{const b=e.target.closest('button');if(b)show(+b.dataset.i)});
show(0);

const ST=[['Karnataka','Kannada'],['Tamil Nadu','Tamil'],['Kerala','Malayalam'],['Andhra Pradesh','Telugu'],['Telangana','Telugu'],['Maharashtra','Marathi'],['Gujarat','Gujarati'],['West Bengal','Bengali'],['Odisha','Odia'],['Punjab','Punjabi'],['Assam','Assamese'],['Goa','Konkani'],['Delhi',''],['Uttar Pradesh',''],['Bihar',''],['Madhya Pradesh',''],['Rajasthan',''],['Haryana',''],['Uttarakhand',''],['Himachal Pradesh',''],['Jharkhand',''],['Chhattisgarh','']];
const sel=$('state');
sel.innerHTML=ST.map((s,i)=>`<option value="${i}">${s[0]}</option>`).join('');
function lang(){const s=ST[+sel.value],tri=!!s[1];
$('lres').innerHTML=`<b>${tri?'Trilingual':'Bilingual'} board for ${s[0]}</b><div class="chips">${tri?`<span>${s[1]}</span>`:''}<span>Hindi</span><span class="e">English</span></div><p>${tri?'Trilingual because '+s[0]+' is not a Hindi-speaking state. ':'Bilingual because '+s[0]+' is a Hindi-speaking state. '}We set every language in one consistent type system, so the board stays readable.</p>`}
sel.addEventListener('change',lang);lang();

const d=$('dist'),bd=$('board');
const P=[['Cabin door',5],['Banking hall',30],['Across the road',60],['Pylon on main road',120],['Highway facing',200]];
$('pre').innerHTML=P.map(p=>`<button data-v="${p[1]}">${p[0]} · ${p[1]} ft</button>`).join('');
$('pre').addEventListener('click',e=>{const b=e.target.closest('button');if(b){d.value=b.dataset.v;u()}});
function u(){const f=+d.value,r=f/10,n=f/40;
$('dval').textContent=`${f} ft (${(f*.3048).toFixed(1)} m)`;$('rec').textContent=r.toFixed(1)+'″';$('recmm').textContent=Math.round(r*25.4)+' mm';$('min').textContent=n.toFixed(1)+'″';$('minmm').textContent=Math.round(n*25.4)+' mm';$('glab').textContent='viewer → sign: '+f+' ft';
const st=bd.parentElement.clientWidth||600,mx=Math.min(62,(st-40)/13);bd.style.fontSize=Math.max(11,mx-(f-5)*(mx-11)/295)+'px'}
d.addEventListener('input',u);u();
new ResizeObserver(()=>u()).observe(bd.parentElement);
}
</script>


@endsection