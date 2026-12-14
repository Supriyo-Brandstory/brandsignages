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
.hsp .csx3{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:22px}
@media(max-width:991.98px){.hsp .csx3{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media(max-width:640px){.hsp .csx3{grid-template-columns:1fr}
}
.hsp .hdw{display:grid;grid-template-columns:minmax(0,1.25fr) minmax(0,1fr);gap:44px;align-items:center}
.hsp .hd3{position:relative}
.hsp .hd3 svg{width:100%;height:auto;display:block;border-radius:14px;box-shadow:0 18px 40px rgba(0,0,0,.12)}
.hsp .cl{list-style:none;padding:0;margin:0;display:grid;gap:14px;counter-reset:c}
.hsp .cl li{display:grid;grid-template-columns:34px 1fr;gap:12px;align-items:start;counter-increment:c}
.hsp .cl li::before{content:counter(c);width:30px;height:30px;border-radius:50%;background:var(--p);color:#fff;display:grid;place-items:center;font-weight:700;font-size:15px}
.hsp .cl b{display:block;font-size:17px;color:var(--ink)}
.hsp .cl span{font-size:15.5px;color:var(--mute);line-height:1.5}
@media(max-width:991.98px){.hsp .hdw{grid-template-columns:1fr}
}
.hsp .out.o3{grid-template-columns:repeat(3,minmax(0,1fr))}
.hsp .qrw{display:flex;align-items:flex-end;justify-content:center;gap:18px;align-self:center}
.hsp .qrb{background:#fff;border-radius:6px;padding:6px;display:grid;place-items:center;transition:width .25s,height .25s}
.hsp .qrb svg{width:100%;height:100%}
@media(max-width:480px){.hsp .out.o3{grid-template-columns:1fr 1fr}
.hsp .out.o3 div:last-child{grid-column:1/-1}
}
.hsp .ecw{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:28px}
</style>
<div class="hsp">
<!-- HERO -->
<section class="hero">
 <div class="bg"><img src="https://brandsignages.com/frontend/Images/generated/real_estate_hero.png" alt="Real estate signage and site hoarding for a residential project by Brand Signages" width="1600" height="900" fetchpriority="high"></div>
 <div class="ov"></div>
 <div class="ctn">
  <div class="tb">
   <div class="crumb"><a href="https://brandsignages.com/">Home</a> / Real Estate Signage</div>
   <h1>Real Estate Signage &amp; Site Hoardings for Developers</h1>
   <p>From the site hoarding that launches your project to the tower signs residents see after handover, we design, fabricate and install real estate signage that sells the vision, keeps every advertisement RERA-ready and survives the monsoon. Made in Bangalore, installed across India.</p>
   <div class="hb">
    <a class="hbtn" href="https://brandsignages.com/contact-us">Start Your Project <span class="ar">→</span></a>
    <a class="hbtn w" href="tel:+918006606080">Call +91 80066 06080</a>
   </div>
   <ul class="pills"><li>RERA-ready layouts</li><li>UV-protected site hoardings</li><li>Experience centre branding</li><li>PAN-India installation</li></ul>
  </div>
 </div>
</section>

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
<style>
.csx3{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:22px}
@media(max-width:991.98px){.csx3{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:640px){.csx3{grid-template-columns:1fr}}
</style>

<!-- LOGOS -->
<section class="logos"><div class="ctn"><h2>Trusted by Leading Developers and Brands Across India</h2><div class="lg" id="lg"><div class="lgt"><img src="https://brandsignages.com/frontend/Images/client-logo/client3.webp" alt="Sobha logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client7.webp" alt="Puravankara logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client17.webp" alt="Adarsh Developers logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client12.webp" alt="Puravankara logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client1.webp" alt="White Gold logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client2.webp" alt="Manthan logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client4.webp" alt="Societe Generale logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client5.webp" alt="HashedIn logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client6.webp" alt="Innoviti logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client8.webp" alt="Flipkart logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client9.webp" alt="VYMO logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client10.webp" alt="Indusface logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client11.webp" alt="Chargebee logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client13.webp" alt="Natural logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client14.webp" alt="Vakil Search logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client15.webp" alt="Bhive Workspace logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client16.webp" alt="Apollo Hospitals logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client18.webp" alt="New Horizon logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client3.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client7.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client17.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client12.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client1.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client2.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client4.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client5.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client6.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client8.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client9.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client10.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client11.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client13.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client14.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client15.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client16.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client18.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"></div></div></div></section>

<!-- INTRO -->
<section class="sec">
 <div class="ctn intro">
  <div class="tx">
   <h2>What is Real Estate Signage and Why Does It Sell Projects?</h2>
   <div class="def"><p><strong>Real estate signage</strong> is the complete set of signs a developer uses across the life of a project. It includes site hoardings, pylons and RERA displays during pre-launch and construction, experience centre and sample flat branding during sales, and tower, amenity and parking signs after handover. It markets the project, meets RERA advertising rules and guides buyers and residents on site.</p></div>
   <p>In real estate, buyers judge the project before they meet your sales team. The hoarding on the approach road, the gate arch and the experience centre are their first proof of quality, and a premium, well-kept site signals a developer who will deliver.</p>
   <p>Site signage also carries legal weight. Under RERA, a hoarding is an advertisement, so it must show the project's registration number and the authority's website, and in many states a QR code. Signs that look good, survive the weather and stay compliant from launch to possession win more walk-ins and avoid penalties.</p>
  </div>
  <div class="imgw"><img src="https://brandsignages.com/frontend/Images/generated/real_estate_internal.png" alt="Real estate experience centre branding and sales gallery signage" loading="lazy" width="760" height="570"></div>
 </div>
</section>

<!-- BENEFITS -->
<section class="sec g">
 <div class="ctn">
  <h2 class="tt">Benefits of Professional Real Estate Signage</h2>
  <p class="sub">Developers who invest in a planned signage system get more site visits, faster sales and fewer compliance headaches.</p>
  <div class="why" id="why"><div class="wc"><svg viewBox="0 0 24 24"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"></path><circle cx="12" cy="12" r="3"></circle></svg><h3>More site visits</h3><p>Bold hoardings and road-facing pylons turn passing traffic into enquiries and walk-ins.</p></div><div class="wc"><svg viewBox="0 0 24 24"><path d="M12 3l2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1L3.2 9.5l6.1-.9z"></path></svg><h3>Premium positioning</h3><p>A well-finished site and experience centre justify your pricing before the sales pitch begins.</p></div><div class="wc"><svg viewBox="0 0 24 24"><path d="M12 3l7 3v6c0 4.5-3 7.7-7 9-4-1.3-7-4.5-7-9V6z"></path><path d="M9 12l2 2 4-4"></path></svg><h3>RERA-ready advertising</h3><p>Registration numbers, authority websites and QR codes built into every layout, sized and placed to your state's rules.</p></div><div class="wc"><svg viewBox="0 0 24 24"><path d="M7 15a4 4 0 010-8 5 5 0 019.6-1A4 4 0 0117 15"></path><path d="M8 18l-1 2M12 18l-1 2M16 18l-1 2"></path></svg><h3>Built for site conditions</h3><p>UV-stable prints and engineered frames that survive two or more monsoons without fading or tearing.</p></div><div class="wc"><svg viewBox="0 0 24 24"><path d="M4 8h14l-3-3M20 16H6l3 3"></path></svg><h3>Easy phase updates</h3><p>Modular frames let you re-skin graphics for new phases, offers and milestones without new structures.</p></div><div class="wc"><svg viewBox="0 0 24 24"><circle cx="6" cy="18" r="2"></circle><circle cx="18" cy="6" r="2"></circle><path d="M8 18h6a3 3 0 000-6H10a3 3 0 010-6h6"></path></svg><h3>Brand that outlives the sale</h3><p>Tower, amenity and parking signs carry your brand into the finished community and future referrals.</p></div></div>
 </div>
</section>

<!-- TYPES -->
<section class="sec" id="types">
 <div class="ctn">
  <h2 class="tt">Types of Real Estate Signage We Make</h2>
  <p class="sub">Six signage families cover a project from the first hoarding to the last flat handed over. We design them as one system so that your project brand stays the same at every touchpoint.</p>
  <div class="cards" id="tcards"><article class="fc"><div class="im"><img src="https://brandsignages.com/frontend/Images/generated/real_estate_hero.png" alt="Site Hoardings for real estate projects" loading="lazy" width="600" height="340"></div><div class="bd"><h3>Site Hoardings</h3><p>Perimeter hoardings that turn the construction boundary into your largest advertisement.</p><ul><li>UV-stable vinyl with matte lamination</li><li>MS or GI structural frames</li><li>RERA number and QR code panels</li></ul><a class="lk" href="https://brandsignages.com/contact-us">Contact Us <span>→</span></a></div></article><article class="fc"><div class="im"><img src="https://brandsignages.com/frontend/Images/generated/real_estate_internal.png" alt="Experience Centre Branding for real estate projects" loading="lazy" width="600" height="340"></div><div class="bd"><h3>Experience Centre Branding</h3><p>Interior branding that makes the sales gallery feel like the finished home.</p><ul><li>3D reception logo walls</li><li>Backlit master and floor plans</li><li>Material and specification boards</li></ul><a class="lk" href="https://brandsignages.com/contact-us">Contact Us <span>→</span></a></div></article><article class="fc"><div class="im"><img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=800&amp;q=75" alt="Project Wayfinding for real estate projects" loading="lazy" width="600" height="340"></div><div class="bd"><h3>Project Wayfinding</h3><p>Signs that guide buyers on site and residents after handover.</p><ul><li>Tower and block identifiers</li><li>Amenity and directional signs</li><li>Parking and visitor signs</li></ul><a class="lk" href="https://brandsignages.com/contact-us">Contact Us <span>→</span></a></div></article><article class="fc"><div class="im"><img src="https://images.unsplash.com/photo-1582407947304-fd86f028f716?w=800&amp;q=75" alt="Sales Gallery Signage for real estate projects" loading="lazy" width="600" height="340"></div><div class="bd"><h3>Sales Gallery Signage</h3><p>Signs and displays that guide buyers through the sales journey.</p><ul><li>Welcome and reception signs</li><li>Sample flat route signs</li><li>Offer and launch standees</li></ul><a class="lk" href="https://brandsignages.com/contact-us">Contact Us <span>→</span></a></div></article><article class="fc"><div class="im"><img src="https://images.unsplash.com/photo-1486325212027-8081e485255e?w=800&amp;q=75" alt="RERA Disclosure Boards for real estate projects" loading="lazy" width="600" height="340"></div><div class="bd"><h3>RERA Disclosure Boards</h3><p>Boards that put registration details where buyers and inspectors expect them.</p><ul><li>Registration number and website</li><li>Project QR code</li><li>Approvals and project details</li></ul><a class="lk" href="https://brandsignages.com/contact-us">Contact Us <span>→</span></a></div></article><article class="fc"><div class="im"><img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?w=800&amp;q=75" alt="Amenity &amp; Site Safety Signs for real estate projects" loading="lazy" width="600" height="340"></div><div class="bd"><h3>Amenity &amp; Site Safety Signs</h3><p>Safety signs for active sites and amenity signs for finished campuses.</p><ul><li>PPE and hazard signs on site</li><li>Clubhouse, pool and gym signs</li><li>Fire exit and assembly signs</li></ul><a class="lk" href="https://brandsignages.com/contact-us">Contact Us <span>→</span></a></div></article></div>
 </div>
</section>

<!-- LIFECYCLE -->
<section class="sec d" id="lifecycle">
 <div class="ctn">
  <h2 class="tt">Real Estate Signage Through the Project Lifecycle</h2>
  <p class="sub">A project needs different signs at each stage, from the first hoarding to the day residents move in. The stages where RERA advertising rules apply are highlighted.</p>
  <ol class="jr" id="jr"><li class=""><div class="dt"><svg viewBox="0 0 24 24"><path d="M3 20h18M5 20l5-9 4 6 3-4 4 7"></path><circle cx="17" cy="6" r="2"></circle></svg></div><div><h3>Land and approvals</h3><p>Boundary boards, "site of" boards, safety fencing</p></div></li><li class="hot"><div class="dt"><svg viewBox="0 0 24 24"><path d="M4 20V6h16v14"></path><path d="M4 10h16M9 14h6"></path></svg></div><div><h3>Pre-launch and launch</h3><p>Site hoardings, teaser boards, road pylons</p></div></li><li class="hot"><div class="dt"><svg viewBox="0 0 24 24"><path d="M3 21V10l9-6 9 6v11"></path><path d="M9 21v-6h6v6"></path></svg></div><div><h3>Experience centre</h3><p>Logo walls, backlit plans, sales standees</p></div></li><li class=""><div class="dt"><svg viewBox="0 0 24 24"><path d="M6 21V4h2v17M8 6h12l-3 3M14 6v6M4 21h8"></path><rect x="12" y="12" width="4" height="3"></rect></svg></div><div><h3>Construction</h3><p>Safety signs, progress boards, gate signs</p></div></li><li class="hot"><div class="dt"><svg viewBox="0 0 24 24"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"></path><circle cx="12" cy="12" r="3"></circle></svg></div><div><h3>Peak sales</h3><p>Re-skinned hoardings, offers, directional boards</p></div></li><li class=""><div class="dt"><svg viewBox="0 0 24 24"><circle cx="8" cy="15" r="4"></circle><path d="M11 12l9-9M17 6l3 3M15 8l2 2"></path></svg></div><div><h3>Possession</h3><p>Tower names, flat numbers, lobby directories</p></div></li><li class=""><div class="dt"><svg viewBox="0 0 24 24"><path d="M4 21V9h7V3h9v18M4 21h16"></path><path d="M14 7h2M14 11h2M14 15h2M7 13h1M7 17h1"></path></svg></div><div><h3>Community</h3><p>Amenity, parking, visitor and safety signs</p></div></li></ol>
  <p class="jnote"><i></i><b>Highlighted stages</b> carry advertisements that must show the RERA registration number.</p>
 </div>
</section>

<!-- MOCKUPS -->
<section class="sec g" id="designs">
 <div class="ctn">
  <h2 class="tt">Real Estate Sign Board Designs</h2>
  <p class="sub">Eight real estate signage formats, drawn to show how each one is laid out. We adapt every design to your project brand.</p>
  <div class="mk" id="mk"><figure class="mki"><svg viewBox="0 0 320 200" role="img" aria-hidden="true"><rect width="320" height="200" fill="#dfe8ee"></rect><rect x="0" y="150" width="320" height="50" fill="#b9c4c9"></rect><rect x="10" y="40" width="300" height="110" fill="#183a37"></rect><rect x="10" y="40" width="160" height="110" fill="#2f6b62"></rect><path d="M30 150l40-60 30 40 25-30 40 50z" fill="#4f8f84"></path><text x="186" y="98" fill="#fff" font-family="Lora,Georgia" font-weight="700" font-size="15">SKYLINE</text><text x="186" y="110" fill="#d4a24c" font-family="Roboto,Arial" font-size="9" letter-spacing="2">RESIDENCES</text><rect x="246" y="46" width="58" height="30" rx="2" fill="#fff"></rect><text x="250" y="57" fill="#111" font-family="Roboto,Arial" font-size="5.5" font-weight="700">RERA: PRM/XX/0000</text><text x="250" y="66" fill="#111" font-family="Roboto,Arial" font-size="5">rera.state.gov.in</text><rect x="286" y="50" width="16" height="16" fill="#fff"></rect><rect x="286" y="50" width="5.333333333333333" height="5.333333333333333" fill="#111"></rect><rect x="287.06666666666666" y="51.06666666666667" width="3.1999999999999997" height="3.1999999999999997" fill="#fff"></rect><rect x="287.77777777777777" y="51.77777777777778" width="1.7777777777777777" height="1.7777777777777777" fill="#111"></rect><rect x="296.6666666666667" y="50" width="5.333333333333333" height="5.333333333333333" fill="#111"></rect><rect x="297.73333333333335" y="51.06666666666667" width="3.1999999999999997" height="3.1999999999999997" fill="#fff"></rect><rect x="298.44444444444446" y="51.77777777777778" width="1.7777777777777777" height="1.7777777777777777" fill="#111"></rect><rect x="286" y="60.666666666666664" width="5.333333333333333" height="5.333333333333333" fill="#111"></rect><rect x="287.06666666666666" y="61.733333333333334" width="3.1999999999999997" height="3.1999999999999997" fill="#fff"></rect><rect x="287.77777777777777" y="62.44444444444444" width="1.7777777777777777" height="1.7777777777777777" fill="#111"></rect><rect x="293.1111111111111" y="51.77777777777778" width="1.7777777777777777" height="1.7777777777777777" fill="#111"></rect><rect x="293.1111111111111" y="55.333333333333336" width="1.7777777777777777" height="1.7777777777777777" fill="#111"></rect><rect x="294.8888888888889" y="57.111111111111114" width="1.7777777777777777" height="1.7777777777777777" fill="#111"></rect><rect x="291.3333333333333" y="57.111111111111114" width="1.7777777777777777" height="1.7777777777777777" fill="#111"></rect><rect x="293.1111111111111" y="58.888888888888886" width="1.7777777777777777" height="1.7777777777777777" fill="#111"></rect><rect x="296.6666666666667" y="57.111111111111114" width="1.7777777777777777" height="1.7777777777777777" fill="#111"></rect><rect x="298.44444444444446" y="58.888888888888886" width="1.7777777777777777" height="1.7777777777777777" fill="#111"></rect><rect x="294.8888888888889" y="60.666666666666664" width="1.7777777777777777" height="1.7777777777777777" fill="#111"></rect><rect x="293.1111111111111" y="62.44444444444444" width="1.7777777777777777" height="1.7777777777777777" fill="#111"></rect><rect x="296.6666666666667" y="62.44444444444444" width="1.7777777777777777" height="1.7777777777777777" fill="#111"></rect><rect x="298.44444444444446" y="62.44444444444444" width="1.7777777777777777" height="1.7777777777777777" fill="#111"></rect><rect x="287.77777777777777" y="57.111111111111114" width="1.7777777777777777" height="1.7777777777777777" fill="#111"></rect><rect x="289.55555555555554" y="58.888888888888886" width="1.7777777777777777" height="1.7777777777777777" fill="#111"></rect><text x="186" y="126" fill="#fff" font-family="Roboto,Arial" font-size="8">2 &amp; 3 BHK homes</text><text x="186" y="142" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="10">☎ 90000 00000</text><rect x="30" y="150" width="4" height="30" fill="#6d7a80"></rect><rect x="90" y="150" width="4" height="30" fill="#6d7a80"></rect><rect x="150" y="150" width="4" height="30" fill="#6d7a80"></rect><rect x="210" y="150" width="4" height="30" fill="#6d7a80"></rect><rect x="270" y="150" width="4" height="30" fill="#6d7a80"></rect></svg><figcaption><h3>Site perimeter hoarding</h3><p>Running-feet hoarding with RERA panel</p></figcaption></figure><figure class="mki"><svg viewBox="0 0 320 200" role="img" aria-hidden="true"><rect width="320" height="200" fill="#e7ecef"></rect><rect x="0" y="170" width="320" height="30" fill="#c2cbd0"></rect><rect x="40" y="60" width="30" height="110" fill="#8b7d6b"></rect><rect x="250" y="60" width="30" height="110" fill="#8b7d6b"></rect><rect x="30" y="40" width="260" height="36" fill="#183a37"></rect><text x="160" y="64" text-anchor="middle" fill="#d4a24c" font-family="Lora,Georgia" font-weight="700" font-size="16" letter-spacing="3">SKYLINE RESIDENCES</text><rect x="30" y="76" width="260" height="3" fill="#ffd98a" opacity=".8"></rect><rect x="80" y="110" width="160" height="60" fill="none" stroke="#9aa5ab" stroke-width="2" stroke-dasharray="4 4"></rect></svg><figcaption><h3>Gate arch and entrance wall</h3><p>3D project name on a lit entrance</p></figcaption></figure><figure class="mki"><svg viewBox="0 0 320 200" role="img" aria-hidden="true"><rect width="320" height="200" fill="#e3e9ee"></rect><rect x="0" y="172" width="320" height="28" fill="#b9c2cc"></rect><rect x="126" y="12" width="68" height="162" rx="6" fill="#183a37"></rect><text x="160" y="48" text-anchor="middle" fill="#d4a24c" font-family="Lora,Georgia" font-weight="700" font-size="11">SKYLINE</text><text x="160" y="60" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-size="6" letter-spacing="1">RESIDENCES</text><rect x="136" y="72" width="48" height="26" rx="3" fill="#E43D12"></rect><text x="160" y="83" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="7">SITE VISIT</text><text x="160" y="93" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="9">500 m →</text><rect x="144" y="108" width="32" height="32" fill="#fff"></rect><rect x="144" y="108" width="10.666666666666666" height="10.666666666666666" fill="#111"></rect><rect x="146.13333333333333" y="110.13333333333334" width="6.3999999999999995" height="6.3999999999999995" fill="#fff"></rect><rect x="147.55555555555554" y="111.55555555555556" width="3.5555555555555554" height="3.5555555555555554" fill="#111"></rect><rect x="165.33333333333334" y="108" width="10.666666666666666" height="10.666666666666666" fill="#111"></rect><rect x="167.46666666666667" y="110.13333333333334" width="6.3999999999999995" height="6.3999999999999995" fill="#fff"></rect><rect x="168.88888888888889" y="111.55555555555556" width="3.5555555555555554" height="3.5555555555555554" fill="#111"></rect><rect x="144" y="129.33333333333334" width="10.666666666666666" height="10.666666666666666" fill="#111"></rect><rect x="146.13333333333333" y="131.46666666666667" width="6.3999999999999995" height="6.3999999999999995" fill="#fff"></rect><rect x="147.55555555555554" y="132.88888888888889" width="3.5555555555555554" height="3.5555555555555554" fill="#111"></rect><rect x="158.22222222222223" y="111.55555555555556" width="3.5555555555555554" height="3.5555555555555554" fill="#111"></rect><rect x="158.22222222222223" y="118.66666666666667" width="3.5555555555555554" height="3.5555555555555554" fill="#111"></rect><rect x="161.77777777777777" y="122.22222222222223" width="3.5555555555555554" height="3.5555555555555554" fill="#111"></rect><rect x="154.66666666666666" y="122.22222222222223" width="3.5555555555555554" height="3.5555555555555554" fill="#111"></rect><rect x="158.22222222222223" y="125.77777777777777" width="3.5555555555555554" height="3.5555555555555554" fill="#111"></rect><rect x="165.33333333333334" y="122.22222222222223" width="3.5555555555555554" height="3.5555555555555554" fill="#111"></rect><rect x="168.88888888888889" y="125.77777777777777" width="3.5555555555555554" height="3.5555555555555554" fill="#111"></rect><rect x="161.77777777777777" y="129.33333333333334" width="3.5555555555555554" height="3.5555555555555554" fill="#111"></rect><rect x="158.22222222222223" y="132.88888888888889" width="3.5555555555555554" height="3.5555555555555554" fill="#111"></rect><rect x="165.33333333333334" y="132.88888888888889" width="3.5555555555555554" height="3.5555555555555554" fill="#111"></rect><rect x="168.88888888888889" y="132.88888888888889" width="3.5555555555555554" height="3.5555555555555554" fill="#111"></rect><rect x="147.55555555555554" y="122.22222222222223" width="3.5555555555555554" height="3.5555555555555554" fill="#111"></rect><rect x="151.11111111111111" y="125.77777777777777" width="3.5555555555555554" height="3.5555555555555554" fill="#111"></rect><text x="160" y="154" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-size="5.5">RERA: PRM/XX/0000</text></svg><figcaption><h3>Road-facing pylon</h3><p>Double-sided, lit for night visibility</p></figcaption></figure><figure class="mki"><svg viewBox="0 0 320 200" role="img" aria-hidden="true"><rect width="320" height="200" fill="#dbe3e8"></rect><rect x="70" y="20" width="180" height="150" rx="6" fill="#fff" stroke="#183a37" stroke-width="4"></rect><rect x="70" y="20" width="180" height="30" rx="6" fill="#183a37"></rect><text x="160" y="40" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="11">PROJECT REGISTRATION</text><text x="82" y="68" fill="#183a37" font-family="Roboto,Arial" font-size="9" font-weight="700">Project</text><rect x="128" y="60" width="66" height="9" rx="2" fill="#dbe3e8"></rect><text x="82" y="90" fill="#183a37" font-family="Roboto,Arial" font-size="9" font-weight="700">Promoter</text><rect x="128" y="82" width="66" height="9" rx="2" fill="#dbe3e8"></rect><text x="82" y="112" fill="#183a37" font-family="Roboto,Arial" font-size="9" font-weight="700">RERA no.</text><rect x="128" y="104" width="60" height="9" rx="2" fill="#dbe3e8"></rect><text x="82" y="134" fill="#183a37" font-family="Roboto,Arial" font-size="9" font-weight="700">Website</text><rect x="128" y="126" width="66" height="9" rx="2" fill="#dbe3e8"></rect><rect x="200" y="108" width="40" height="40" fill="#fff"></rect><rect x="200" y="108" width="13.333333333333334" height="13.333333333333334" fill="#111"></rect><rect x="202.66666666666666" y="110.66666666666667" width="8" height="8" fill="#fff"></rect><rect x="204.44444444444446" y="112.44444444444444" width="4.444444444444445" height="4.444444444444445" fill="#111"></rect><rect x="226.66666666666666" y="108" width="13.333333333333334" height="13.333333333333334" fill="#111"></rect><rect x="229.33333333333331" y="110.66666666666667" width="8" height="8" fill="#fff"></rect><rect x="231.11111111111111" y="112.44444444444444" width="4.444444444444445" height="4.444444444444445" fill="#111"></rect><rect x="200" y="134.66666666666666" width="13.333333333333334" height="13.333333333333334" fill="#111"></rect><rect x="202.66666666666666" y="137.33333333333331" width="8" height="8" fill="#fff"></rect><rect x="204.44444444444446" y="139.11111111111111" width="4.444444444444445" height="4.444444444444445" fill="#111"></rect><rect x="217.77777777777777" y="112.44444444444444" width="4.444444444444445" height="4.444444444444445" fill="#111"></rect><rect x="217.77777777777777" y="121.33333333333333" width="4.444444444444445" height="4.444444444444445" fill="#111"></rect><rect x="222.22222222222223" y="125.77777777777777" width="4.444444444444445" height="4.444444444444445" fill="#111"></rect><rect x="213.33333333333334" y="125.77777777777777" width="4.444444444444445" height="4.444444444444445" fill="#111"></rect><rect x="217.77777777777777" y="130.22222222222223" width="4.444444444444445" height="4.444444444444445" fill="#111"></rect><rect x="226.66666666666666" y="125.77777777777777" width="4.444444444444445" height="4.444444444444445" fill="#111"></rect><rect x="231.11111111111111" y="130.22222222222223" width="4.444444444444445" height="4.444444444444445" fill="#111"></rect><rect x="222.22222222222223" y="134.66666666666666" width="4.444444444444445" height="4.444444444444445" fill="#111"></rect><rect x="217.77777777777777" y="139.11111111111111" width="4.444444444444445" height="4.444444444444445" fill="#111"></rect><rect x="226.66666666666666" y="139.11111111111111" width="4.444444444444445" height="4.444444444444445" fill="#111"></rect><rect x="231.11111111111111" y="139.11111111111111" width="4.444444444444445" height="4.444444444444445" fill="#111"></rect><rect x="204.44444444444446" y="125.77777777777777" width="4.444444444444445" height="4.444444444444445" fill="#111"></rect><rect x="208.88888888888889" y="130.22222222222223" width="4.444444444444445" height="4.444444444444445" fill="#111"></rect><rect x="150" y="170" width="20" height="22" fill="#8a96a3"></rect></svg><figcaption><h3>RERA disclosure board</h3><p>Registration, website and QR code</p></figcaption></figure><figure class="mki"><svg viewBox="0 0 320 200" role="img" aria-hidden="true"><rect width="320" height="200" fill="#efe9e1"></rect><rect x="40" y="22" width="240" height="150" rx="6" fill="#fff" stroke="#d9cbb8" stroke-width="6"></rect><rect x="58" y="40" width="204" height="114" fill="#e9f3ea"></rect><path d="M58 98h204M160 40v114" stroke="#cfd8cf" stroke-width="6"></path><rect x="70" y="50" width="28" height="36" rx="2" fill="#183a37"></rect><rect x="110" y="50" width="28" height="36" rx="2" fill="#183a37"></rect><rect x="180" y="50" width="28" height="36" rx="2" fill="#183a37"></rect><rect x="220" y="50" width="28" height="36" rx="2" fill="#183a37"></rect><rect x="70" y="108" width="28" height="36" rx="2" fill="#183a37"></rect><rect x="110" y="108" width="28" height="36" rx="2" fill="#183a37"></rect><rect x="180" y="108" width="28" height="36" rx="2" fill="#183a37"></rect><circle cx="234" cy="126" r="14" fill="#7cc6e8"></circle><text x="160" y="186" text-anchor="middle" fill="#6b5e4c" font-family="Roboto,Arial" font-size="9" font-weight="700">MASTER PLAN</text></svg><figcaption><h3>Backlit master plan display</h3><p>Edge-lit plan for the sales gallery</p></figcaption></figure><figure class="mki"><svg viewBox="0 0 320 200" role="img" aria-hidden="true"><rect width="320" height="200" fill="#e9e4dc"></rect><rect x="40" y="30" width="240" height="120" fill="#5b4a3a"></rect><rect x="40" y="30" width="2" height="120" fill="#4a3c2f"></rect><rect x="70" y="30" width="2" height="120" fill="#4a3c2f"></rect><rect x="100" y="30" width="2" height="120" fill="#4a3c2f"></rect><rect x="130" y="30" width="2" height="120" fill="#4a3c2f"></rect><rect x="160" y="30" width="2" height="120" fill="#4a3c2f"></rect><rect x="190" y="30" width="2" height="120" fill="#4a3c2f"></rect><rect x="220" y="30" width="2" height="120" fill="#4a3c2f"></rect><rect x="250" y="30" width="2" height="120" fill="#4a3c2f"></rect><text x="160" y="96" text-anchor="middle" fill="#d4a24c" font-family="Lora,Georgia" font-weight="700" font-size="24" letter-spacing="4">SKYLINE</text><text x="160" y="114" text-anchor="middle" fill="#f3e6cf" font-family="Roboto,Arial" font-size="8" letter-spacing="4">EXPERIENCE CENTRE</text><rect x="90" y="150" width="140" height="40" fill="#cdbfa9"></rect><rect x="90" y="146" width="140" height="6" fill="#a8977d"></rect></svg><figcaption><h3>Experience centre logo wall</h3><p>3D letters on a feature wall</p></figcaption></figure><figure class="mki"><svg viewBox="0 0 320 200" role="img" aria-hidden="true"><rect width="320" height="200" fill="#e2e9ef"></rect><rect x="90" y="10" width="140" height="190" fill="#c9d3db"></rect><rect x="105" y="70" width="26" height="12" fill="#9fb2c2"></rect><rect x="147" y="70" width="26" height="12" fill="#9fb2c2"></rect><rect x="189" y="70" width="26" height="12" fill="#9fb2c2"></rect><rect x="105" y="90" width="26" height="12" fill="#9fb2c2"></rect><rect x="147" y="90" width="26" height="12" fill="#9fb2c2"></rect><rect x="189" y="90" width="26" height="12" fill="#9fb2c2"></rect><rect x="105" y="110" width="26" height="12" fill="#9fb2c2"></rect><rect x="147" y="110" width="26" height="12" fill="#9fb2c2"></rect><rect x="189" y="110" width="26" height="12" fill="#9fb2c2"></rect><rect x="105" y="130" width="26" height="12" fill="#9fb2c2"></rect><rect x="147" y="130" width="26" height="12" fill="#9fb2c2"></rect><rect x="189" y="130" width="26" height="12" fill="#9fb2c2"></rect><rect x="105" y="150" width="26" height="12" fill="#9fb2c2"></rect><rect x="147" y="150" width="26" height="12" fill="#9fb2c2"></rect><rect x="189" y="150" width="26" height="12" fill="#9fb2c2"></rect><rect x="105" y="170" width="26" height="12" fill="#9fb2c2"></rect><rect x="147" y="170" width="26" height="12" fill="#9fb2c2"></rect><rect x="189" y="170" width="26" height="12" fill="#9fb2c2"></rect><rect x="110" y="20" width="100" height="40" rx="4" fill="#183a37"></rect><text x="132" y="49" fill="#d4a24c" font-family="Lora,Georgia" font-weight="700" font-size="24">A</text><text x="152" y="37" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="9">TOWER</text><text x="152" y="50" fill="#fff" font-family="Roboto,Arial" font-size="8">Floors 1–18</text></svg><figcaption><h3>Tower and block identifier</h3><p>Large tower name and number</p></figcaption></figure><figure class="mki"><svg viewBox="0 0 320 200" role="img" aria-hidden="true"><rect width="320" height="200" fill="#e8efe8"></rect><rect x="0" y="176" width="320" height="24" fill="#b9c8b9"></rect><rect x="156" y="40" width="8" height="140" fill="#6d7a80"></rect><rect x="164" y="44" width="78" height="22" rx="3" fill="#E43D12"></rect><text x="203" y="59" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="8.5">Clubhouse →</text><rect x="78" y="74" width="78" height="22" rx="3" fill="#183a37"></rect><text x="117" y="89" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="8.5">← Tower A–C</text><rect x="164" y="104" width="78" height="22" rx="3" fill="#183a37"></rect><text x="203" y="119" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="8.5">Pool &amp; gym →</text><rect x="78" y="134" width="78" height="22" rx="3" fill="#183a37"></rect><text x="117" y="149" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="8.5">← Visitor parking</text></svg><figcaption><h3>Amenity and directional sign</h3><p>Post-mounted campus wayfinding</p></figcaption></figure></div>
  <p class="note">Illustrations show typical layouts with placeholder branding and registration numbers.</p>
 </div>
</section>

<!-- RERA CHECKLIST -->
<section class="sec" id="rera">
 <div class="ctn">
  <h2 class="tt">RERA Rules for Real Estate Hoardings and Site Signage</h2>
  <p class="sub">Under RERA, every hoarding, standee and site board that promotes a project is an advertisement. These are the rules that decide what must be printed on it, and how.</p>
  <div class="nb">
   <aside class="ring">
    <svg viewBox="0 0 200 200" role="img" aria-label="10 RERA advertising rules from 3 sources">
     <circle cx="100" cy="100" r="80" fill="none" stroke="rgba(255,255,255,.1)" stroke-width="22"></circle>
     <g id="arcs"><circle cx="100" cy="100" r="80" fill="none" stroke="#E43D12" stroke-width="22" stroke-dasharray="97.53096491487338 502.6548245743669" transform="rotate(-90 100 100)"></circle><circle cx="100" cy="100" r="80" fill="none" stroke="#f7a184" stroke-width="22" stroke-dasharray="348.85837720205683 502.6548245743669" transform="rotate(-18 100 100)"></circle><circle cx="100" cy="100" r="80" fill="none" stroke="#ffffff" stroke-width="22" stroke-dasharray="47.26548245743669 502.6548245743669" transform="rotate(233.99999999999997 100 100)"></circle></g>
     <text x="100" y="100" text-anchor="middle" fill="#fff" font-size="50" font-weight="700" font-family="Lora,Georgia,serif">10</text>
     <text x="100" y="126" text-anchor="middle" fill="rgba(255,255,255,.7)" font-size="13" font-family="Roboto,sans-serif">RERA rules</text>
    </svg>
    <p><strong style="color:#fff">10 rules from the RERA Act and state orders</strong> shape what goes on a site hoarding. In Maharashtra, each violation can cost ₹10,000 to ₹50,000, and it must be fixed within 10 days.</p>
    <ul id="legend"><li style="display:flex;gap:9px;align-items:center"><i style="width:12px;height:12px;border-radius:3px;background:#E43D12;flex:none"></i>RERA Act, 2016 (2)</li><li style="display:flex;gap:9px;align-items:center"><i style="width:12px;height:12px;border-radius:3px;background:#f7a184;flex:none"></i>MahaRERA orders and rules (7)</li><li style="display:flex;gap:9px;align-items:center"><i style="width:12px;height:12px;border-radius:3px;background:#ffffff;flex:none"></i>Kerala RERA (1)</li></ul>
   </aside>
   <div>
    <table class="nt stack"><thead><tr><th>Source</th><th>Rule</th><th>What we build in</th></tr></thead><tbody id="nbody"><tr><td data-l="Source"><span class="code">RERA Act s.3(1)</span></td><td data-l="Rule">A project must be registered with RERA before it is advertised or marketed</td><td data-l="What we build in">We print site creatives only once the registration number is issued</td></tr><tr><td data-l="Source"><span class="code">RERA Act s.11(2)</span></td><td data-l="Rule">Every advertisement must prominently show the RERA registration number and the authority's website</td><td data-l="What we build in">A registration and website strip on every hoarding, standee and board</td></tr><tr><td data-l="Source"><span class="code">MahaRERA 46/2023</span></td><td data-l="Rule">A project QR code on every advertisement (from 2023)</td><td data-l="What we build in">Scannable QR code panel</td></tr><tr><td data-l="Source"><span class="code">MahaRERA 46C/2025 (a)</span></td><td data-l="Rule">Registration number and website font at least as large as the largest contact-details font</td><td data-l="What we build in">Type sizes checked against your contact block</td></tr><tr><td data-l="Source"><span class="code">MahaRERA 46C/2025 (b)</span></td><td data-l="Rule">Registration number and website in the top-right quadrant, in a high-visibility colour</td><td data-l="What we build in">Layout grid with a reserved top-right panel</td></tr><tr><td data-l="Source"><span class="code">MahaRERA 46C/2025 (c)</span></td><td data-l="Rule">QR code legible, scannable, correct aspect ratio, in the top-right quadrant</td><td data-l="What we build in">QR printed square and tested before install</td></tr><tr><td data-l="Source"><span class="code">MahaRERA 46C/2025 scope</span></td><td data-l="Rule">Applies to standees at project sites and sales offices, and all other advertisements</td><td data-l="What we build in">Same rules applied to standees and sales office signs</td></tr><tr><td data-l="Source"><span class="code">MahaRERA 46C/2025 penalty</span></td><td data-l="Rule">₹10,000 to ₹50,000 per violation; continuing violation if not fixed in 10 days</td><td data-l="What we build in">Fast reprint and re-skin service</td></tr><tr><td data-l="Source"><span class="code">Maharashtra Rule 14(2)</span></td><td data-l="Rule">Registered agents must quote their agent and project registration numbers in ads</td><td data-l="What we build in">Agent number field in channel-partner signage</td></tr><tr><td data-l="Source"><span class="code">Kerala RERA order, Aug 2023</span></td><td data-l="Rule">QR code with the registration number and website on ads, including at project sites and sales offices, from 1 Sept 2023</td><td data-l="What we build in">QR and registration panel on all Kerala site signs</td></tr></tbody></table>
    <p class="src">Sources: <a href="https://www.maharera.maharashtra.gov.in/sites/default/files/notice_board_files/Order46Cof2025_DisplayofQRCodeForntSize.pdf" target="_blank" rel="nofollow noopener noreferrer">MahaRERA Order No. 46C/2025</a> (8 April 2025), which also quotes Section 11(2) of the RERA Act, and <a href="https://www.thehindu.com/news/national/kerala/qr-codes-mandatory-in-real-estate-advertisements-from-september-1-kerala-real-estate-regulatory-authority/article67230744.ece" target="_blank" rel="nofollow noopener noreferrer">Kerala RERA's QR code order</a>, reported by The Hindu. Every state RERA issues its own orders, so we check the current rules for your project's state before printing.</p>
   </div>
  </div>
 </div>
</section>

<!-- HOARDING ANATOMY -->
<style>
.hdw{display:grid;grid-template-columns:minmax(0,1.25fr) minmax(0,1fr);gap:44px;align-items:center}
.hd3{position:relative}
.hd3 svg{width:100%;height:auto;display:block;border-radius:14px;box-shadow:0 18px 40px rgba(0,0,0,.12)}
.cl{list-style:none;padding:0;margin:0;display:grid;gap:14px;counter-reset:c}
.cl li{display:grid;grid-template-columns:34px 1fr;gap:12px;align-items:start;counter-increment:c}
.cl li::before{content:counter(c);width:30px;height:30px;border-radius:50%;background:var(--p);color:#fff;display:grid;place-items:center;font-weight:700;font-size:15px}
.cl b{display:block;font-size:17px;color:var(--ink)}
.cl span{font-size:15.5px;color:var(--mute);line-height:1.5}
@media(max-width:991.98px){.hdw{grid-template-columns:1fr}}
</style>
<section class="sec g" id="hoarding-layout">
 <div class="ctn">
  <h2 class="tt">Anatomy of a RERA-Ready Site Hoarding</h2>
  <p class="sub">A hoarding has to sell the project and pass a RERA check at the same time. This is the layout we start from; the numbered parts match the list.</p>
  <div class="hdw">
   <div class="hd3" id="hd3" role="img" aria-label="Site hoarding layout with RERA number, website and QR code in the top-right quadrant"><svg viewBox="0 0 640 300"><rect width="640" height="300" fill="#183a37"></rect><rect width="300" height="300" fill="#2f6b62"></rect><path d="M0 300l90-140 70 90 60-70 80 120z" fill="#4f8f84"></path><circle cx="230" cy="80" r="26" fill="#f1c27d" opacity=".8"></circle><path d="M320 0v300M0 150h640" stroke="#fff" stroke-opacity=".25" stroke-dasharray="6 6"></path><text x="334" y="20" fill="#fff" fill-opacity=".7" font-family="Roboto,Arial" font-size="11">Top-right quadrant</text><rect x="322" y="2" width="316" height="146" fill="#fff" fill-opacity=".06" stroke="#E43D12" stroke-width="2"></rect><text x="354" y="196" fill="#fff" font-family="Lora,Georgia" font-weight="700" font-size="34">SKYLINE</text><text x="356" y="218" fill="#d4a24c" font-family="Roboto,Arial" font-size="13" letter-spacing="4">RESIDENCES</text><rect x="452" y="30" width="172" height="50" rx="4" fill="#fff"></rect><text x="462" y="50" fill="#111" font-family="Roboto,Arial" font-weight="700" font-size="12">RERA: PRM/XX/000000</text><text x="462" y="68" fill="#111" font-family="Roboto,Arial" font-size="11">rera.state.gov.in</text><rect x="568" y="86" width="56" height="56" fill="#fff"></rect><rect x="568" y="86" width="18.666666666666668" height="18.666666666666668" fill="#111"></rect><rect x="571.7333333333333" y="89.73333333333333" width="11.200000000000001" height="11.200000000000001" fill="#fff"></rect><rect x="574.2222222222222" y="92.22222222222223" width="6.222222222222222" height="6.222222222222222" fill="#111"></rect><rect x="605.3333333333334" y="86" width="18.666666666666668" height="18.666666666666668" fill="#111"></rect><rect x="609.0666666666667" y="89.73333333333333" width="11.200000000000001" height="11.200000000000001" fill="#fff"></rect><rect x="611.5555555555555" y="92.22222222222223" width="6.222222222222222" height="6.222222222222222" fill="#111"></rect><rect x="568" y="123.33333333333334" width="18.666666666666668" height="18.666666666666668" fill="#111"></rect><rect x="571.7333333333333" y="127.06666666666668" width="11.200000000000001" height="11.200000000000001" fill="#fff"></rect><rect x="574.2222222222222" y="129.55555555555557" width="6.222222222222222" height="6.222222222222222" fill="#111"></rect><rect x="592.8888888888889" y="92.22222222222223" width="6.222222222222222" height="6.222222222222222" fill="#111"></rect><rect x="592.8888888888889" y="104.66666666666667" width="6.222222222222222" height="6.222222222222222" fill="#111"></rect><rect x="599.1111111111111" y="110.88888888888889" width="6.222222222222222" height="6.222222222222222" fill="#111"></rect><rect x="586.6666666666666" y="110.88888888888889" width="6.222222222222222" height="6.222222222222222" fill="#111"></rect><rect x="592.8888888888889" y="117.11111111111111" width="6.222222222222222" height="6.222222222222222" fill="#111"></rect><rect x="605.3333333333334" y="110.88888888888889" width="6.222222222222222" height="6.222222222222222" fill="#111"></rect><rect x="611.5555555555555" y="117.11111111111111" width="6.222222222222222" height="6.222222222222222" fill="#111"></rect><rect x="599.1111111111111" y="123.33333333333334" width="6.222222222222222" height="6.222222222222222" fill="#111"></rect><rect x="592.8888888888889" y="129.55555555555554" width="6.222222222222222" height="6.222222222222222" fill="#111"></rect><rect x="605.3333333333334" y="129.55555555555554" width="6.222222222222222" height="6.222222222222222" fill="#111"></rect><rect x="611.5555555555555" y="129.55555555555554" width="6.222222222222222" height="6.222222222222222" fill="#111"></rect><rect x="574.2222222222222" y="110.88888888888889" width="6.222222222222222" height="6.222222222222222" fill="#111"></rect><rect x="580.4444444444445" y="117.11111111111111" width="6.222222222222222" height="6.222222222222222" fill="#111"></rect><text x="356" y="248" fill="#fff" font-family="Roboto,Arial" font-size="13">2 &amp; 3 BHK · 5 min to metro</text><text x="356" y="278" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="16">☎ 90000 00000 · Site address</text><circle cx="336" cy="184" r="11" fill="#E43D12" stroke="#fff" stroke-width="2"></circle><text x="336" y="188" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="12">1</text><circle cx="28" cy="28" r="11" fill="#E43D12" stroke="#fff" stroke-width="2"></circle><text x="28" y="32" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="12">2</text><circle cx="450" cy="30" r="11" fill="#E43D12" stroke="#fff" stroke-width="2"></circle><text x="450" y="34" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="12">3</text><circle cx="562" cy="88" r="11" fill="#E43D12" stroke="#fff" stroke-width="2"></circle><text x="562" y="92" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="12">4</text><circle cx="336" cy="244" r="11" fill="#E43D12" stroke="#fff" stroke-width="2"></circle><text x="336" y="248" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="12">5</text><circle cx="336" cy="273" r="11" fill="#E43D12" stroke="#fff" stroke-width="2"></circle><text x="336" y="277" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="12">6</text></svg></div>
   <ol class="cl">
    <li><div><b>Project name and logo</b><span>Largest element, readable from the road at a glance.</span></div></li>
    <li><div><b>Lifestyle visual</b><span>One strong render or photo that sells the promise; fewer, larger images work best at distance.</span></div></li>
    <li><div><b>RERA registration number and authority website</b><span>Top-right quadrant, high-visibility colour, never smaller than the contact details (MahaRERA rule).</span></div></li>
    <li><div><b>Project QR code</b><span>Square, sharp and scannable, beside the registration number.</span></div></li>
    <li><div><b>Configurations and key USPs</b><span>Three or four short lines at most, such as unit types and location benefits.</span></div></li>
    <li><div><b>Contact details and site address</b><span>Phone number in a size readable from the footpath.</span></div></li>
   </ol>
  </div>
 </div>
</section>

<!-- SPECS -->
<section class="sec" id="specs">
 <div class="ctn">
  <h2 class="tt">Real Estate Signage Specifications: Sizes, Materials &amp; Mounting</h2>
  <p class="sub">Typical builds for each kind of real estate sign. Every size and finish is customised to your site and project brand.</p>
  <table class="spec stack">
   <thead><tr><th>Sign</th><th>Common sizes</th><th>Material</th><th>Structure / mounting</th><th>Finish / lighting</th></tr></thead>
   <tbody id="spec"><tr><td data-l="Sign">Site perimeter hoarding</td><td data-l="Common sizes">8 to 20 ft high; priced per running foot</td><td data-l="Material">Flex, vinyl or ACP panels</td><td data-l="Structure / mounting">MS or GI frame with footings</td><td data-l="Finish / lighting">UV print, matte lamination</td></tr><tr><td data-l="Sign">Gate arch / entrance wall</td><td data-l="Common sizes">Custom to entrance width</td><td data-l="Material">MS structure with ACP, stone or wood cladding</td><td data-l="Structure / mounting">Civil foundation</td><td data-l="Finish / lighting">3D letters, halo or front LED</td></tr><tr><td data-l="Sign">Pylon / totem</td><td data-l="Common sizes">8 to 25 ft height</td><td data-l="Material">MS frame with ACP cladding</td><td data-l="Structure / mounting">Ground foundation</td><td data-l="Finish / lighting">Internally lit, double-sided</td></tr><tr><td data-l="Sign">RERA disclosure board</td><td data-l="Common sizes">3×2 ft to 6×4 ft</td><td data-l="Material">ACP or acrylic</td><td data-l="Structure / mounting">MS posts or hoarding panel</td><td data-l="Finish / lighting">UV print with QR code</td></tr><tr><td data-l="Sign">Experience centre logo wall</td><td data-l="Common sizes">Custom to wall</td><td data-l="Material">Acrylic, SS, brass or wood 3D letters</td><td data-l="Structure / mounting">Wall studs or spacer fixing</td><td data-l="Finish / lighting">Halo or front LED</td></tr><tr><td data-l="Sign">Backlit master / floor plan</td><td data-l="Common sizes">3×2 ft to 8×5 ft</td><td data-l="Material">Backlit film in aluminium frame</td><td data-l="Structure / mounting">Wall or freestanding</td><td data-l="Finish / lighting">Edge-lit LED</td></tr><tr><td data-l="Sign">Tower / block identifier</td><td data-l="Common sizes">4×3 ft to 10×6 ft</td><td data-l="Material">ACP with 3D acrylic or SS letters</td><td data-l="Structure / mounting">Facade fixing at height</td><td data-l="Finish / lighting">Front-lit or halo LED</td></tr><tr><td data-l="Sign">Amenity / directional</td><td data-l="Common sizes">24×8 in to 48×12 in blades</td><td data-l="Material">Aluminium or ACP</td><td data-l="Structure / mounting">Post-mounted or wall</td><td data-l="Finish / lighting">Reflective or UV print</td></tr><tr><td data-l="Sign">Construction safety signs</td><td data-l="Common sizes">12×18 in to 24×36 in</td><td data-l="Material">Sunboard, ACP or reflective sheet</td><td data-l="Structure / mounting">Fence, wall or post</td><td data-l="Finish / lighting">Reflective, bilingual</td></tr></tbody>
  </table>
  <p class="note">Sizes are typical starting points. Large hoardings and pylons may need local permission and structural design for wind load; we check both before fabrication.</p>
 </div>
</section>

<!-- ZONES -->
<section class="sec g" id="zones">
 <div class="ctn">
  <h2 class="tt">Real Estate Signage Planner: Signs Needed in Each Zone</h2>
  <p class="sub">We plan project signage in five zones. Choose a zone to see the sign schedule we start from; boxes marked in orange carry RERA or safety requirements.</p>
  <div class="zt" role="tablist" id="zt"><button role="tab" aria-selected="true" data-i="0">Site perimeter</button><button role="tab" aria-selected="false" data-i="1">Approach roads</button><button role="tab" aria-selected="false" data-i="2">Experience centre</button><button role="tab" aria-selected="false" data-i="3">Active construction zone</button><button role="tab" aria-selected="false" data-i="4">Completed campus</button></div>
  <div class="zp" role="tabpanel" id="zp" aria-live="polite"><div><h3>Site perimeter</h3><p class="who">The boundary that faces the road: your biggest advertisement.</p><p style="margin:22px 0 0;font-weight:500;font-size:15px">Signage density</p><div class="zb"><i style="width:90%"></i></div><p style="font-size:15px;color:var(--mute)">7 sign types in a typical schedule</p><p style="font-size:15px;color:var(--mute);margin-top:18px">Orange boxes carry RERA, permission or safety requirements.</p></div><ul class="zl"><li class="">Perimeter hoardings</li><li class="cr">RERA registration and QR panel</li><li class="">Gate arch or entrance wall</li><li class="">Site address and contact board</li><li class="">Construction "site of" board</li><li class="">Night lighting for hoardings</li><li class="">Security and entry signs</li></ul></div>
 </div>
</section>

<!-- SIZE + QR -->
<style>
.out.o3{grid-template-columns:repeat(3,minmax(0,1fr))}
.qrw{display:flex;align-items:flex-end;justify-content:center;gap:18px;align-self:center}
.qrb{background:#fff;border-radius:6px;padding:6px;display:grid;place-items:center;transition:width .25s,height .25s}
.qrb svg{width:100%;height:100%}
@media(max-width:480px){.out.o3{grid-template-columns:1fr 1fr}.out.o3 div:last-child{grid-column:1/-1}}
</style>
<section class="sec d" id="size">
 <div class="ctn">
  <h2 class="tt">Hoarding Size Guide: Letter Height and QR Code Size</h2>
  <p class="sub">Hoardings are read from moving vehicles and QR codes are scanned from the footpath. Move the slider to the viewing distance to get the letter height (1 inch per 10 feet) and the QR code size (a common rule is 1 unit of QR width per 10 units of scanning distance).</p>
  <div class="calc">
   <div>
    <label for="dist">Viewing distance: <span id="dval">30 ft (9.1 m)</span></label>
    <input type="range" id="dist" min="5" max="300" step="5" value="30">
    <div class="pre" id="pre"><button data-v="5">Standee · 5 ft</button><button data-v="15">Footpath · 15 ft</button><button data-v="60">Across the road · 60 ft</button><button data-v="120">Approach road · 120 ft</button><button data-v="200">Highway hoarding · 200 ft</button></div>
    <div class="out o3">
     <div><b id="rec">3.0″</b><span>Recommended letter height (<span id="recmm">76 mm</span>)</span></div>
     <div><b id="min">0.8″</b><span>Bare minimum (<span id="minmm">19 mm</span>)</span></div>
     <div><b id="qr">91 cm</b><span>Minimum QR code width to scan from this distance</span></div>
    </div>
    <p class="tip">Large QR codes can be impractical on road-facing hoardings, so we also print a smaller, closely scannable QR at footpath level, near the gate and on site standees.</p>
   </div>
   <div class="stage" aria-hidden="true">
    <div class="qrw"><div class="board" id="board" style="font-size: 33.7119px;">SKYLINE RESIDENCES</div><div class="qrb" id="qrb" style="height: 80.9085px; width: 80.9085px;"><svg viewBox="0 0 9 9" shape-rendering="crispEdges"><rect width="9" height="9" fill="#fff"></rect><rect x="0" y="0" width="3" height="3" fill="#111"></rect><rect x="0.6" y="0.6" width="1.8" height="1.8" fill="#fff"></rect><rect x="1" y="1" width="1" height="1" fill="#111"></rect><rect x="6" y="0" width="3" height="3" fill="#111"></rect><rect x="6.6" y="0.6" width="1.8" height="1.8" fill="#fff"></rect><rect x="7" y="1" width="1" height="1" fill="#111"></rect><rect x="0" y="6" width="3" height="3" fill="#111"></rect><rect x="0.6" y="6.6" width="1.8" height="1.8" fill="#fff"></rect><rect x="1" y="7" width="1" height="1" fill="#111"></rect><rect x="4" y="1" width="1" height="1" fill="#111"></rect><rect x="4" y="3" width="1" height="1" fill="#111"></rect><rect x="5" y="4" width="1" height="1" fill="#111"></rect><rect x="3" y="4" width="1" height="1" fill="#111"></rect><rect x="4" y="5" width="1" height="1" fill="#111"></rect><rect x="6" y="4" width="1" height="1" fill="#111"></rect><rect x="7" y="5" width="1" height="1" fill="#111"></rect><rect x="5" y="6" width="1" height="1" fill="#111"></rect><rect x="4" y="7" width="1" height="1" fill="#111"></rect><rect x="6" y="7" width="1" height="1" fill="#111"></rect><rect x="7" y="7" width="1" height="1" fill="#111"></rect><rect x="1" y="4" width="1" height="1" fill="#111"></rect><rect x="2" y="5" width="1" height="1" fill="#111"></rect></svg></div></div>
    <div class="gr"><svg viewBox="0 0 24 40"><circle cx="12" cy="5" r="4.5" fill="#fff"></circle><path d="M12 10v16M12 26l-6 13M12 26l6 13M4 17h16" stroke="#fff" stroke-width="3" stroke-linecap="round"></path></svg><em id="glab">viewer → sign: 30 ft</em></div>
   </div>
  </div>
 </div>
</section>

<!-- MATERIALS -->
<section class="sec" id="materials">
 <div class="ctn">
  <h2 class="tt">Best Materials for Real Estate Signage Compared</h2>
  <p class="sub">Site signs face sun, rain, dust and wind for years, while experience centres need a luxury finish. This is how the materials we use compare, scored 1 to 5 from our project experience.</p>
  <div class="mt" id="mt"><div class="mr h"><div>Material and best use</div><div>Durability</div><div>Premium look</div><div>Cost-efficiency</div><div>Easy to update</div></div><div class="mr"><div><b>Printed flex on MS frame</b><small>Short-term launch and construction hoardings</small></div><div><span class="ml">Durability</span><div class="bar " role="img" aria-label="Durability: 2 out of 5"><i style="width:40%"></i></div></div><div><span class="ml">Premium look</span><div class="bar k" role="img" aria-label="Premium look: 2 out of 5"><i style="width:40%"></i></div></div><div><span class="ml">Cost-efficiency</span><div class="bar " role="img" aria-label="Cost-efficiency: 5 out of 5"><i style="width:100%"></i></div></div><div><span class="ml">Easy to update</span><div class="bar " role="img" aria-label="Easy to update: 5 out of 5"><i style="width:100%"></i></div></div></div><div class="mr"><div><b>UV-print vinyl on ACP panels</b><small>Long-running perimeter hoardings</small></div><div><span class="ml">Durability</span><div class="bar " role="img" aria-label="Durability: 4 out of 5"><i style="width:80%"></i></div></div><div><span class="ml">Premium look</span><div class="bar k" role="img" aria-label="Premium look: 4 out of 5"><i style="width:80%"></i></div></div><div><span class="ml">Cost-efficiency</span><div class="bar " role="img" aria-label="Cost-efficiency: 3 out of 5"><i style="width:60%"></i></div></div><div><span class="ml">Easy to update</span><div class="bar " role="img" aria-label="Easy to update: 4 out of 5"><i style="width:80%"></i></div></div></div><div class="mr"><div><b>ACP with 3D LED letters</b><small>Pylons, gate arches and tower names</small></div><div><span class="ml">Durability</span><div class="bar " role="img" aria-label="Durability: 4 out of 5"><i style="width:80%"></i></div></div><div><span class="ml">Premium look</span><div class="bar k" role="img" aria-label="Premium look: 4 out of 5"><i style="width:80%"></i></div></div><div><span class="ml">Cost-efficiency</span><div class="bar " role="img" aria-label="Cost-efficiency: 3 out of 5"><i style="width:60%"></i></div></div><div><span class="ml">Easy to update</span><div class="bar " role="img" aria-label="Easy to update: 2 out of 5"><i style="width:40%"></i></div></div></div><div class="mr"><div><b>Stainless steel or brass letters</b><small>Premium entrances and logo walls</small></div><div><span class="ml">Durability</span><div class="bar " role="img" aria-label="Durability: 5 out of 5"><i style="width:100%"></i></div></div><div><span class="ml">Premium look</span><div class="bar k" role="img" aria-label="Premium look: 5 out of 5"><i style="width:100%"></i></div></div><div><span class="ml">Cost-efficiency</span><div class="bar " role="img" aria-label="Cost-efficiency: 2 out of 5"><i style="width:40%"></i></div></div><div><span class="ml">Easy to update</span><div class="bar " role="img" aria-label="Easy to update: 1 out of 5"><i style="width:20%"></i></div></div></div><div class="mr"><div><b>Acrylic and backlit film</b><small>Experience centre displays and plans</small></div><div><span class="ml">Durability</span><div class="bar " role="img" aria-label="Durability: 3 out of 5"><i style="width:60%"></i></div></div><div><span class="ml">Premium look</span><div class="bar k" role="img" aria-label="Premium look: 5 out of 5"><i style="width:100%"></i></div></div><div><span class="ml">Cost-efficiency</span><div class="bar " role="img" aria-label="Cost-efficiency: 3 out of 5"><i style="width:60%"></i></div></div><div><span class="ml">Easy to update</span><div class="bar " role="img" aria-label="Easy to update: 3 out of 5"><i style="width:60%"></i></div></div></div><div class="mr"><div><b>Aluminium modular blades</b><small>Campus wayfinding after handover</small></div><div><span class="ml">Durability</span><div class="bar " role="img" aria-label="Durability: 5 out of 5"><i style="width:100%"></i></div></div><div><span class="ml">Premium look</span><div class="bar k" role="img" aria-label="Premium look: 4 out of 5"><i style="width:80%"></i></div></div><div><span class="ml">Cost-efficiency</span><div class="bar " role="img" aria-label="Cost-efficiency: 3 out of 5"><i style="width:60%"></i></div></div><div><span class="ml">Easy to update</span><div class="bar " role="img" aria-label="Easy to update: 5 out of 5"><i style="width:100%"></i></div></div></div></div>
 </div>
</section>

<!-- EXPERIENCE CENTRE -->
<style>
.ecw{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:28px}
</style>
<section class="sec g" id="experience-centre">
 <div class="ctn">
  <h2 class="tt">Site Signage and Experience Centre Branding</h2>
  <p class="sub">Outside, your signs have to be seen from the road. Inside the experience centre, they have to make buyers feel the quality of the home they are about to buy.</p>
  <div class="ei">
   <article class="ec"><img src="https://brandsignages.com/frontend/Images/generated/real_estate_hero.png" alt="Real estate site hoarding and project entrance signage" loading="lazy" width="800" height="400"><div>
    <h3>Site and outdoor signage</h3>
    <p>Built for the site: wind loads, monsoon rain and years of sun.</p>
    <ul><li>Perimeter hoardings on MS or GI frames with UV-stable prints</li><li>Gate arches and entrance walls with 3D project names</li><li>Lit pylons and road-facing boards on approach roads</li><li>RERA registration and QR code panels</li><li>Construction safety and visitor route signs</li></ul>
   </div></article>
   <article class="ec"><img src="https://brandsignages.com/frontend/Images/generated/real_estate_internal.png" alt="Real estate experience centre and sales gallery branding" loading="lazy" width="800" height="400"><div>
    <h3>Experience centre and sample flat</h3>
    <p>Luxury finishes that turn a site visit into a booking.</p>
    <ul><li>Reception logo walls in 3D acrylic, metal or wood</li><li>Backlit master plan and floor plan displays</li><li>Specification and material display boards</li><li>Feature walls and lifestyle graphics</li><li>Sample flat and sales gallery wayfinding</li></ul>
   </div></article>
  </div>
 </div>
</section>

<!-- PROCESS -->
<section class="sec" id="process">
 <div class="ctn">
  <h2 class="tt">How We Deliver a Real Estate Signage Project</h2>
  <p class="sub">Six stages from the site survey to handover. Perimeter hoardings for a launch can usually be installed within days of design approval.</p>
  <ol class="st" id="steps"><li><h3>Site survey</h3><p>We study approach roads, traffic flow and site boundaries to find the best visibility points.</p><em>Day 1–3</em></li><li><h3>Creative and RERA layout</h3><p>Hoarding and signage designs with the registration panel placed and sized to your state's rules.</p><em>Week 1</em></li><li><h3>Structural design</h3><p>Frames and foundations designed for height and wind load, with permissions checked.</p><em>Week 1–2</em></li><li><h3>Fabrication</h3><p>UV printing, ACP routing, 3D letters and LED work in our Bangalore unit.</p><em>Week 2–3</em></li><li><h3>Installation</h3><p>Modular hoarding panels go up fast; perimeter hoardings are usually ready within days.</p><em>Days, per site</em></li><li><h3>Re-skin and handover</h3><p>Graphic updates for each phase, then wayfinding and tower signs for possession.</p><em>Ongoing</em></li></ol>
 </div>
</section>

<!-- CASE STUDIES -->
<section class="sec g" id="case-studies">
 <div class="ctn">
  <h2 class="tt">Recent Sign Board Projects</h2>
  <p class="sub">Sign board projects delivered by the same design, fabrication and installation team.</p>
  <div class="csx3" id="cs"><a class="cc" href="https://brandsignages.com/case-studies/prestidge-group-sign-board"><div class="im"><img src="https://brandsignages.com/frontend/Images/led-sign-board/prestidge-group-sign-board.webp" alt="Prestige Office sign board by Brand Signages" loading="lazy" width="600" height="340"></div><div class="tx2"><h3>Prestige Office</h3><p>Corporate sign board for a Prestige Group office.</p><b>View case study →</b></div></a><a class="cc" href="https://brandsignages.com/case-studies/fortis-hospital-sign-board"><div class="im"><img src="https://brandsignages.com/frontend/Images/case-studies/fortis-hospital-name-board.webp" alt="Fortis Hospital sign board by Brand Signages" loading="lazy" width="600" height="340"></div><div class="tx2"><h3>Fortis Hospital</h3><p>Acrylic LED name board in the exact brand green, installed at height.</p><b>View case study →</b></div></a><a class="cc" href="https://brandsignages.com/case-studies/tanishq-sign-board"><div class="im"><img src="https://brandsignages.com/frontend/Images/led-sign-board/tanishq-led-sign-board.webp" alt="Tanishq Showroom sign board by Brand Signages" loading="lazy" width="600" height="340"></div><div class="tx2"><h3>Tanishq Showroom</h3><p>Premium LED sign board for a jewellery showroom.</p><b>View case study →</b></div></a><a class="cc" href="https://brandsignages.com/case-studies/medplus-pharmacy-sign-board"><div class="im"><img src="https://brandsignages.com/frontend/Images/case-studies/medplus-shop-name-board.webp" alt="MedPlus Pharmacy sign board by Brand Signages" loading="lazy" width="600" height="340"></div><div class="tx2"><h3>MedPlus Pharmacy</h3><p>Uniform illuminated name boards across a multi-store chain.</p><b>View case study →</b></div></a><a class="cc" href="https://brandsignages.com/case-studies/titan-showroom-sign-board"><div class="im"><img src="https://brandsignages.com/frontend/Images/led-sign-board/led-sign-board-titan-watch.webp" alt="Titan Showroom sign board by Brand Signages" loading="lazy" width="600" height="340"></div><div class="tx2"><h3>Titan Showroom</h3><p>LED sign board for a Titan watch showroom.</p><b>View case study →</b></div></a><a class="cc" href="https://brandsignages.com/case-studies/cafe-mocha-sign-board"><div class="im"><img src="https://brandsignages.com/frontend/Images/led-sign-board/cafe-mocha-led-sign-board.webp" alt="Café Mocha sign board by Brand Signages" loading="lazy" width="600" height="340"></div><div class="tx2"><h3>Café Mocha</h3><p>Illuminated LED sign board for a café.</p><b>View case study →</b></div></a></div>
  <div class="csall"><a class="hbtn" href="https://brandsignages.com/case-studies">View All Case Studies <span class="ar">→</span></a></div>
 </div>
</section>

<!-- TESTIMONIALS -->
<section class="sec d">
 <div class="ctn">
  <h2 class="tt">Feedback from Our Valuable Clients</h2>
  <p class="sub">What developers say after working with us.</p>
  <div class="tg" id="tq"><blockquote class="tq"><p>The site hoarding rollout for our township project was incredibly fast. The quality of graphics really helped set a premium tone for the development and significantly boosted walk-in enquiries from the very first week.</p><footer><b>VP Marketing</b>Tier-1 National Developer</footer></blockquote><blockquote class="tq"><p>Professional installation and strong structural engineering — their signage withstood the entire monsoon season without fading or shifting. The RERA disclosure boards were also delivered exactly to specification on day one.</p><footer><b>Head of Construction</b>Luxury Residential Builder</footer></blockquote><blockquote class="tq"><p>The experience centre branding they created for our flagship project elevated the entire sales process. Buyers walked in and immediately felt the premium quality of the development — the signage alone contributed to closing multiple units early.</p><footer><b>Sales Director</b>Integrated Township Developer</footer></blockquote></div>
 </div>
</section>

<!-- FAQ -->
<section class="sec" id="faq">
 <div class="ctn">
  <h2 class="tt">Real Estate Signage FAQs</h2>
  <p class="sub">Answers to the questions developers' marketing, sales and project teams ask us most.</p>
  <div class="fq" id="fq"><details open=""><summary>Is the RERA registration number mandatory on a site hoarding?</summary><div><p>Yes. Section 11(2) of the Real Estate (Regulation and Development) Act, 2016 requires every advertisement or prospectus issued by a promoter to prominently show the RERA registration number and the website address of the state authority. Site hoardings and standees are advertisements, so they must carry both.</p></div></details><details><summary>Is a QR code mandatory on real estate hoardings?</summary><div><p>In several states, yes. MahaRERA has required a project QR code on every advertisement since 2023, and its Order 46C/2025 says the QR code, registration number and website must sit in the top-right quadrant. Kerala RERA has required the QR code on advertisements, including those at project sites and sales offices, since 1 September 2023. Check the current order of the RERA authority in your state; see the <a href="#rera">RERA rules</a> above.</p></div></details><details><summary>How big should the RERA number be on an advertisement?</summary><div><p>Under MahaRERA Order 46C/2025, the registration number and website address must be in a font equal to or larger than the largest font used for the project's contact details and address, in a high-visibility colour.</p></div></details><details><summary>How long do site hoardings last?</summary><div><p>With UV-stable inks, matte-laminated weather-resistant vinyl and a properly engineered MS or GI frame, site hoardings are built for two years or more of outdoor exposure, including the monsoon.</p></div></details><details><summary>Can hoardings be updated as the project progresses?</summary><div><p>Yes. Modular hoarding frames let you re-skin graphics for a new phase, a construction milestone or a new offer without replacing the structure.</p></div></details><details><summary>Do you brand experience centres and sample flats?</summary><div><p>Yes. We make reception logo walls, backlit floor plan and master plan displays, specification and material boards, feature wall graphics and sales gallery wayfinding.</p></div></details><details><summary>Do you make wayfinding for completed residential projects?</summary><div><p>Yes. We make tower and block identifiers, amenity and directional signs, parking and visitor signs, lobby directories, floor and flat number plates, and safety signs for handed-over campuses.</p></div></details><details><summary>What is the price of a real estate site hoarding?</summary><div><p>Site hoardings are priced per running foot or per square foot, depending on height, frame type, print material and lighting. Signs such as pylons, RERA boards and wayfinding are priced per piece. We give a free itemised quote after a site survey.</p></div></details></div>
 </div>
</section>

<!-- CTA -->
<section class="cta">
 <div class="ctn">
  <h2>Launch Your Project with Signage That Sells</h2>
  <p>Share your site plan and launch date. We'll come back with a hoarding layout, a RERA checklist for your state and an itemised quote.</p>
  <div class="r"><a class="hbtn" href="https://brandsignages.com/contact-us">Start Your Project <span class="ar">→</span></a><a class="hbtn w" href="tel:+918006606080">Call +91 80066 06080</a></div>
 </div>
</section>

<!-- RELATED -->
<section class="sec g">
 <div class="ctn">
  <h2 class="tt">Our Specialized Solutions</h2>
  <p class="sub">More signage from Brand Signages for developers, offices and commercial spaces.</p>
  <div class="rel" id="rel"><a href="https://brandsignages.com/led-acrylic-3d-glow-sign-board"><img src="https://brandsignages.com/frontend/Images/led-name-boards.webp" alt="LED Sign Board" loading="lazy" width="400" height="250"><div><h3>LED Sign Board</h3><p>Advanced 2nd gen LED sign boards</p></div></a><a href="https://brandsignages.com/name-board-design-for-office-bangalore"><img src="https://brandsignages.com/frontend/Images/office-name-boards.webp" alt="Office Name Board" loading="lazy" width="400" height="250"><div><h3>Office Name Board</h3><p>Premium office name boards</p></div></a><a href="https://brandsignages.com/bank-sign-board"><img src="https://brandsignages.com/frontend/Images/signage-board-23.webp" alt="Bank Sign Board" loading="lazy" width="400" height="250"><div><h3>Bank Sign Board</h3><p>RBI-ready signage for bank branches</p></div></a><a href="https://brandsignages.com/hospital-signages"><img src="https://brandsignages.com/frontend/Images/hs-crsl-1.webp" alt="Hospital Signage" loading="lazy" width="400" height="250"><div><h3>Hospital Signage</h3><p>Wayfinding and NABH signs for hospitals</p></div></a></div>
 </div>
</section>
</div>
<script>
{
const $=id=>document.getElementById(id);
const Z=[['Site perimeter','The boundary that faces the road: your biggest advertisement.',90,['Perimeter hoardings','RERA registration and QR panel','Gate arch or entrance wall','Site address and contact board','Construction "site of" board','Night lighting for hoardings','Security and entry signs'],['RERA registration and QR panel']],
['Approach roads','Where buyers first notice the project, often from a vehicle.',55,['Road-facing pylons','Directional boards to the site','Distance markers ("500 m →")','Bus shelter and median branding (with permission)'],['Road-facing pylons']],
['Experience centre','Where site visits turn into bookings.',95,['3D reception logo wall','Backlit master plan','Floor plan displays','Specification and material boards','RERA details and QR standee','Offer and launch standees','Sample flat route signs','Feature walls and lifestyle graphics','Restroom and exit signs'],['RERA details and QR standee','Offer and launch standees']],
['Active construction zone','Where workers, visitors and vehicles share an active site.',70,['PPE required signs','Hard-hat and safety-shoe zones','Danger and hazard signs','Vehicle movement and speed signs','Fire extinguisher and exit signs','Assembly point sign','Visitor route signs','Site safety rules board'],['PPE required signs','Danger and hazard signs','Fire extinguisher and exit signs','Assembly point sign']],
['Completed campus','What residents use every day after possession.',75,['Tower and block identifiers','Lobby directories','Floor and flat number plates','Clubhouse, pool and gym signs','Parking and visitor signs','Children\'s play area signs','Fire exit and evacuation maps','Rules and community notice boards'],['Fire exit and evacuation maps']]];
const zt=$('zt'),zp=$('zp');
zt.innerHTML=Z.map((z,i)=>`<button role="tab" aria-selected="${i==0}" data-i="${i}">${z[0]}</button>`).join('');
function show(i){const z=Z[i];[...zt.children].forEach((b,j)=>b.setAttribute('aria-selected',j==i));
zp.innerHTML=`<div><h3>${z[0]}</h3><p class="who">${z[1]}</p><p style="margin:22px 0 0;font-weight:500;font-size:15px">Signage density</p><div class="zb"><i style="width:${z[2]}%"></i></div><p style="font-size:15px;color:var(--mute)">${z[3].length} sign types in a typical schedule</p><p style="font-size:15px;color:var(--mute);margin-top:18px">Orange boxes carry RERA, permission or safety requirements.</p></div><ul class="zl">${z[3].map(s=>`<li class="${z[4].includes(s)?'cr':''}">${s}</li>`).join('')}</ul>`}
zt.addEventListener('click',e=>{const b=e.target.closest('button');if(b)show(+b.dataset.i)});
show(0);

const QS='<svg viewBox="0 0 9 9" shape-rendering="crispEdges"><rect width="9" height="9" fill="#fff"/>'+[[0,0],[6,0],[0,6]].map(p=>`<rect x="${p[0]}" y="${p[1]}" width="3" height="3" fill="#111"/><rect x="${p[0]+.6}" y="${p[1]+.6}" width="1.8" height="1.8" fill="#fff"/><rect x="${p[0]+1}" y="${p[1]+1}" width="1" height="1" fill="#111"/>`).join('')+[[4,1],[4,3],[5,4],[3,4],[4,5],[6,4],[7,5],[5,6],[4,7],[6,7],[7,7],[1,4],[2,5]].map(p=>`<rect x="${p[0]}" y="${p[1]}" width="1" height="1" fill="#111"/>`).join('')+'</svg>';
$('qrb').innerHTML=QS;
const d=$('dist'),bd=$('board'),qb=$('qrb');
const P=[['Standee',5],['Footpath',15],['Across the road',60],['Approach road',120],['Highway hoarding',200]];
$('pre').innerHTML=P.map(p=>`<button data-v="${p[1]}">${p[0]} · ${p[1]} ft</button>`).join('');
$('pre').addEventListener('click',e=>{const b=e.target.closest('button');if(b){d.value=b.dataset.v;u()}});
function u(){const f=+d.value,r=f/10,n=f/40,q=f*.3048/10;
$('dval').textContent=`${f} ft (${(f*.3048).toFixed(1)} m)`;$('rec').textContent=r.toFixed(1)+'″';$('recmm').textContent=Math.round(r*25.4)+' mm';$('min').textContent=n.toFixed(1)+'″';$('minmm').textContent=Math.round(n*25.4)+' mm';
$('qr').textContent=q<1?Math.round(q*100)+' cm':q.toFixed(1)+' m';$('glab').textContent='viewer → sign: '+f+' ft';
const st=bd.parentElement.parentElement.clientWidth||600,mx=Math.min(46,(st-140)/14),fs=Math.max(9,mx-(f-5)*(mx-9)/295);bd.style.fontSize=fs+'px';const qs=Math.max(22,Math.min(110,fs*2.4));qb.style.width=qb.style.height=qs+'px'}
d.addEventListener('input',u);u();
new ResizeObserver(()=>u()).observe(bd.parentElement.parentElement);
}
</script>


@endsection