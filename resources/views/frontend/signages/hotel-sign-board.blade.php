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
.hsp .est{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.3fr);gap:40px;align-items:start}
.hsp .ein{background:var(--card);border:1px solid var(--line);border-radius:20px;padding:26px}
.hsp .ein h3{font-size:22px;font-weight:600;color:var(--p);margin-bottom:6px}
.hsp .ein .r2{display:grid;grid-template-columns:1fr 110px;align-items:center;gap:12px;padding:12px 0;border-bottom:1px dashed #d9d9e0}
.hsp .ein label{font-size:16.5px;font-weight:500}
.hsp .ein input[type=number]{width:100%;min-height:46px;font-size:17px;font-family:var(--b);padding:8px 12px;border:1.5px solid var(--line);border-radius:8px;text-align:center}
.hsp .ein .ck{display:flex;flex-wrap:wrap;gap:10px;margin-top:16px}
.hsp .ein .ck label{display:flex;align-items:center;gap:8px;background:#fff;border:1.5px solid var(--line);border-radius:99px;padding:8px 14px;font-size:15.5px;cursor:pointer;min-height:44px}
.hsp .ein .ck input{width:18px;height:18px;accent-color:var(--p)}
.hsp .eout{background:#fff;border:1px solid var(--line);border-radius:20px;padding:26px}
.hsp .etot{display:flex;align-items:baseline;gap:12px;flex-wrap:wrap;margin-bottom:14px}
.hsp .etot b{font-family:var(--h);font-size:52px;line-height:1;color:var(--p)}
.hsp .etot span{font-size:17px;color:var(--txt)}
.hsp .erow{display:grid;grid-template-columns:minmax(0,1.3fr) minmax(0,1fr) 44px;gap:12px;align-items:center;padding:8px 0;font-size:15.5px}
.hsp .erow .bar{height:10px}
.hsp .erow em{font-style:normal;font-weight:700;text-align:right}
.hsp .enote{font-size:14px;color:var(--mute);margin:14px 0 0}
@media(max-width:991.98px){.hsp .est{grid-template-columns:1fr}
}
@media(max-width:480px){.hsp .erow{grid-template-columns:minmax(0,1fr) 44px}
.hsp .erow .bar{grid-column:1/-1;order:3}
.hsp .etot b{font-size:42px}
}
.hsp .rs{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:48px;align-items:center}
.hsp .rs h3{font-size:30px;font-weight:600;line-height:1.22;margin-bottom:16px;color:#121214}
.hsp .rs p{font-size:18px;color:var(--txt)}
.hsp .rs ul{padding-left:20px;font-size:17px;color:var(--txt);margin:0}
.hsp .rs li{margin:6px 0}
@media(max-width:991.98px){.hsp .rs{grid-template-columns:1fr;gap:30px}
.hsp .rs h3{font-size:26px}
}
</style>
<div class="hsp">
<!-- HERO -->
<section class="hero">
 <div class="bg"><img src="https://brandsignages.com/frontend/Images/hotel-restaurant-signs.webp" alt="Hotel sign board and hotel facade signage by Brand Signages" width="1600" height="900" fetchpriority="high"></div>
 <div class="ov"></div>
 <div class="ctn">
  <div class="tb">
   <div class="crumb"><a href="https://brandsignages.com/">Home</a> / Hotel Sign Board</div>
   <h1>Hotel Sign Boards &amp; Hotel Signage, from Facade to Suite Door</h1>
   <p>We design, fabricate and install complete hotel signage systems: the illuminated name board guests see from the road, the reception wall, the floor directories and the room number at every door. Every sign is matched to your interiors, ready for star classification and fire safety checks, and installed without disturbing guests.</p>
   <div class="hb">
    <a class="hbtn" href="https://brandsignages.com/contact-us">Get a Proposal <span class="ar">→</span></a>
    <a class="hbtn w" href="tel:+918006606080">Call +91 80066 06080</a>
   </div>
   <ul class="pills"><li>Luxury finishes</li><li>Star classification-ready</li><li>Silent installation</li><li>PAN-India delivery</li></ul>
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
<section class="logos"><div class="ctn"><h2>Trusted by Hospitality, Corporate and Real Estate Brands Across India</h2><div class="lg" id="lg"><div class="lgt"><img src="https://brandsignages.com/frontend/Images/client-logo/client3.webp" alt="Sobha logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client7.webp" alt="Puravankara logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client17.webp" alt="Adarsh Developers logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client12.webp" alt="Puravankara logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client1.webp" alt="White Gold logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client2.webp" alt="Manthan logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client4.webp" alt="Societe Generale logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client5.webp" alt="HashedIn logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client6.webp" alt="Innoviti logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client8.webp" alt="Flipkart logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client9.webp" alt="VYMO logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client10.webp" alt="Indusface logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client11.webp" alt="Chargebee logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client13.webp" alt="Natural logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client14.webp" alt="Vakil Search logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client15.webp" alt="Bhive Workspace logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client16.webp" alt="Apollo Hospitals logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client18.webp" alt="New Horizon logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client3.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client7.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client17.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client12.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client1.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client2.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client4.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client5.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client6.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client8.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client9.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client10.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client11.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client13.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client14.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client15.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client16.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client18.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"></div></div></div></section>

<!-- INTRO -->
<section class="sec">
 <div class="ctn intro">
  <div class="tx">
   <h2>What is Hotel Signage and Why Does It Matter So Much?</h2>
   <div class="def"><p><strong>Hotel signage</strong> is the complete system of signs in a hotel or resort. It includes the facade name board, arrival and parking signs, the reception logo wall, lift lobby floor directories, room number signs, restaurant, bar, spa and pool signs, and the fire safety and accessibility signs required for licensing and star classification.</p></div>
   <p>Guests judge a hotel in the first few minutes: the name board as they arrive, the lobby as they check in and the corridor as they look for their room. Clear, beautifully made signs make that journey effortless. Confusing or tired ones send guests back to the front desk and into their reviews.</p>
   <p>Hotel signs also carry rules. Fire exit signs, pool safety boards, FSSAI displays and accessibility signs are checked by fire officers, food safety inspectors and the Ministry of Tourism's classification committee. The best hotel signage looks like part of the interior design while meeting every one of those requirements.</p>
  </div>
  <div class="imgw"><img src="https://brandsignages.com/frontend/Images/reception-indoor-sign.webp" alt="Hotel reception logo wall and lobby signage" loading="lazy" width="760" height="570"></div>
 </div>
</section>

<!-- BENEFITS -->
<section class="sec g">
 <div class="ctn">
  <h2 class="tt">Benefits of a Well-Designed Hotel Signage System</h2>
  <p class="sub">The right hotel sign boards improve guest experience, reduce front-desk load and keep your property ready for every inspection.</p>
  <div class="why" id="why"><div class="wc"><svg viewBox="0 0 24 24"><path d="M12 3l2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1L3.2 9.5l6.1-.9z"></path></svg><h3>A five-star first impression</h3><p>A beautifully lit name board and a crafted reception wall tell guests what kind of stay to expect before check-in.</p></div><div class="wc"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path d="M15.5 8.5l-2 5-5 2 2-5z"></path></svg><h3>Effortless wayfinding</h3><p>Floor directories and room-range signs send guests straight to their room, restaurant or meeting without asking.</p></div><div class="wc"><svg viewBox="0 0 24 24"><path d="M3 11h18v4H3zM5 15v6M19 15v6"></path><circle cx="12" cy="6" r="2.5"></circle></svg><h3>Lighter front-desk load</h3><p>When signs answer "where is…?", staff spend their time on service instead of giving directions.</p></div><div class="wc"><svg viewBox="0 0 24 24"><path d="M12 3l7 3v6c0 4.5-3 7.7-7 9-4-1.3-7-4.5-7-9V6z"></path><path d="M9 12l2 2 4-4"></path></svg><h3>Inspection-ready</h3><p>Fire exit, pool, FSSAI and accessibility signs in place for fire NOC, food safety and star classification visits.</p></div><div class="wc"><svg viewBox="0 0 24 24"><path d="M12 3s6 7 6 11a6 6 0 01-12 0c0-4 6-11 6-11z"></path></svg><h3>Built for housekeeping</h3><p>Non-porous, fingerprint-resistant finishes that survive daily cleaning and still look new years later.</p></div><div class="wc"><svg viewBox="0 0 24 24"><path d="M20 14A8 8 0 0110 4a8 8 0 1010 10z"></path></svg><h3>Quiet installation</h3><p>Floor-by-floor, off-peak installation that never disturbs guests, F&amp;B service or spa appointments.</p></div></div>
 </div>
</section>

<!-- TYPES -->
<section class="sec" id="types">
 <div class="ctn">
  <h2 class="tt">Types of Hotel Signage We Make</h2>
  <p class="sub">Six signage families cover a hotel from the porte-cochère to the penthouse. We design them as one family, in finishes that match your interiors.</p>
  <div class="cards" id="tcards"><article class="fc"><div class="im"><img src="https://brandsignages.com/frontend/Images/hotel-restaurant-signs.webp" alt="Facade &amp; Lobby Signage for hotels" loading="lazy" width="600" height="340"></div><div class="bd"><h3>Facade &amp; Lobby Signage</h3><p>Illuminated name boards and lobby signs that make the hotel easy to find and memorable.</p><ul><li>3D LED facade and rooftop letters</li><li>Entrance monoliths and gate signs</li><li>Lobby feature signage</li></ul><a class="lk" href="https://brandsignages.com/contact-us">Contact Us <span>→</span></a></div></article><article class="fc"><div class="im"><img src="https://brandsignages.com/frontend/Images/reception-indoor-sign.webp" alt="Reception &amp; Directory Boards for hotels" loading="lazy" width="600" height="340"></div><div class="bd"><h3>Reception &amp; Directory Boards</h3><p>The reception wall and directories that welcome guests and orient them in the lobby.</p><ul><li>Metal, acrylic or wood logo walls</li><li>Facility directories</li><li>Lift lobby floor guides</li></ul><a class="lk" href="https://brandsignages.com/contact-us">Contact Us <span>→</span></a></div></article><article class="fc"><div class="im"><img src="https://brandsignages.com/frontend/Images/industry-hospitality.webp" alt="Suite &amp; Room Identifiers for hotels" loading="lazy" width="600" height="340"></div><div class="bd"><h3>Suite &amp; Room Identifiers</h3><p>Room number signs that match your interiors and help guests find their door at a glance.</p><ul><li>Brass, PVD and steel room signs</li><li>Modular inserts and Braille</li><li>Suite name plaques</li></ul><a class="lk" href="https://brandsignages.com/contact-us">Contact Us <span>→</span></a></div></article><article class="fc"><div class="im"><img src="https://brandsignages.com/frontend/Images/restaurant-signage2.webp" alt="Restaurant &amp; Bar Signage for hotels" loading="lazy" width="600" height="340"></div><div class="bd"><h3>Restaurant &amp; Bar Signage</h3><p>Outlet signs with their own personality that still fit the hotel family.</p><ul><li>Restaurant and bar name signs</li><li>Menu boards and digital menus</li><li>FSSAI display boards</li></ul><a class="lk" href="https://brandsignages.com/contact-us">Contact Us <span>→</span></a></div></article><article class="fc"><div class="im"><img src="https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=800&amp;q=75" alt="Amenity Wayfinding for hotels" loading="lazy" width="600" height="340"></div><div class="bd"><h3>Amenity Wayfinding</h3><p>Directional signs that lead guests to the pool, spa, gym, banquets and parking.</p><ul><li>Directional blades and totems</li><li>Spa, gym and pool signs</li><li>Banquet and meeting room plates</li></ul><a class="lk" href="https://brandsignages.com/contact-us">Contact Us <span>→</span></a></div></article><article class="fc"><div class="im"><img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&amp;q=75" alt="Accessibility &amp; Braille Signage for hotels" loading="lazy" width="600" height="340"></div><div class="bd"><h3>Accessibility &amp; Braille Signage</h3><p>Signs that let every guest move through the hotel independently.</p><ul><li>Braille and tactile room signs</li><li>Accessible room and restroom signs</li><li>Accessible parking signs</li></ul><a class="lk" href="https://brandsignages.com/contact-us">Contact Us <span>→</span></a></div></article></div>
 </div>
</section>

<!-- GUEST JOURNEY -->
<section class="sec d" id="journey">
 <div class="ctn">
  <h2 class="tt">Where Hotel Signs Are Needed: The Guest Journey</h2>
  <p class="sub">A guest passes eight signage touchpoints between the road and their room, and back out to the pool and restaurant. The highlighted ones carry classification, FSSAI or fire safety requirements.</p>
  <ol class="jr" id="jr"><li class=""><div class="dt"><svg viewBox="0 0 24 24"><path d="M5 21L9 3M19 21L15 3M12 5v2M12 11v2M12 17v2"></path></svg></div><div><h3>Road and entrance</h3><p>Facade name board, entrance monolith, gate sign</p></div></li><li class="hot"><div class="dt"><svg viewBox="0 0 24 24"><path d="M3 13l2-6h14l2 6v5H3z"></path><circle cx="7.5" cy="18" r="1.5"></circle><circle cx="16.5" cy="18" r="1.5"></circle></svg></div><div><h3>Arrival and parking</h3><p>Porte-cochère, valet, accessible parking signs</p></div></li><li class="hot"><div class="dt"><svg viewBox="0 0 24 24"><path d="M4 18h16M6 18a6 6 0 0112 0M12 9V7M10 7h4"></path></svg></div><div><h3>Reception</h3><p>Logo wall, classification status, tariff display</p></div></li><li class=""><div class="dt"><svg viewBox="0 0 24 24"><rect x="5" y="3" width="14" height="18" rx="1"></rect><path d="M9 9l3-3 3 3M9 15l3 3 3-3"></path></svg></div><div><h3>Lift lobby</h3><p>Floor directory, room-range signs, "do not use lift in fire"</p></div></li><li class="hot"><div class="dt"><svg viewBox="0 0 24 24"><path d="M6 21V3h12v18M4 21h16"></path><circle cx="15" cy="12" r="1"></circle></svg></div><div><h3>Guest corridor</h3><p>Room numbers, fire exit signs, evacuation plan</p></div></li><li class="hot"><div class="dt"><svg viewBox="0 0 24 24"><path d="M7 3v8M5 3v4a2 2 0 004 0V3M7 11v10M17 3c-2 0-3 2-3 5s1 4 3 4v9"></path></svg></div><div><h3>Restaurant and bar</h3><p>Outlet signs, menus, FSSAI licence and display board</p></div></li><li class="hot"><div class="dt"><svg viewBox="0 0 24 24"><path d="M3 17c2 0 2-1.5 4.5-1.5S10 17 12 17s2-1.5 4.5-1.5S19 17 21 17M3 21c2 0 2-1.5 4.5-1.5S10 21 12 21s2-1.5 4.5-1.5S19 21 21 21M8 14V5a2 2 0 014 0M16 14V5a2 2 0 00-4 0M8 9h8"></path></svg></div><div><h3>Pool, spa and gym</h3><p>Pool rules, no diving, depth markings, spa signs</p></div></li><li class=""><div class="dt"><svg viewBox="0 0 24 24"><path d="M10 3H5v18h5M15 8l4 4-4 4M19 12H9"></path></svg></div><div><h3>Back of house</h3><p>Staff-only signs, pledge display, safety signs</p></div></li></ol>
  <p class="jnote"><i></i><b>Highlighted touchpoints</b> include signs required by regulation or star classification.</p>
 </div>
</section>

<!-- MOCKUPS -->
<section class="sec g" id="designs">
 <div class="ctn">
  <h2 class="tt">Hotel Sign Board Designs</h2>
  <p class="sub">Eight hotel signage formats, drawn to show how each one is laid out. We adapt every design to your brand standards and interior palette.</p>
  <div class="mk" id="mk"><figure class="mki"><svg viewBox="0 0 320 200" role="img" aria-hidden="true"><rect width="320" height="200" fill="#1d2530"></rect><rect x="40" y="40" width="240" height="160" fill="#3a4654"></rect><rect x="56" y="96" width="26" height="16" fill="#56606c" opacity=".85"></rect><rect x="94" y="96" width="26" height="16" fill="#ffd98a" opacity=".85"></rect><rect x="132" y="96" width="26" height="16" fill="#ffd98a" opacity=".85"></rect><rect x="170" y="96" width="26" height="16" fill="#56606c" opacity=".85"></rect><rect x="208" y="96" width="26" height="16" fill="#ffd98a" opacity=".85"></rect><rect x="246" y="96" width="26" height="16" fill="#ffd98a" opacity=".85"></rect><rect x="56" y="122" width="26" height="16" fill="#ffd98a" opacity=".85"></rect><rect x="94" y="122" width="26" height="16" fill="#ffd98a" opacity=".85"></rect><rect x="132" y="122" width="26" height="16" fill="#56606c" opacity=".85"></rect><rect x="170" y="122" width="26" height="16" fill="#ffd98a" opacity=".85"></rect><rect x="208" y="122" width="26" height="16" fill="#ffd98a" opacity=".85"></rect><rect x="246" y="122" width="26" height="16" fill="#56606c" opacity=".85"></rect><rect x="56" y="148" width="26" height="16" fill="#ffd98a" opacity=".85"></rect><rect x="94" y="148" width="26" height="16" fill="#56606c" opacity=".85"></rect><rect x="132" y="148" width="26" height="16" fill="#ffd98a" opacity=".85"></rect><rect x="170" y="148" width="26" height="16" fill="#ffd98a" opacity=".85"></rect><rect x="208" y="148" width="26" height="16" fill="#56606c" opacity=".85"></rect><rect x="246" y="148" width="26" height="16" fill="#ffd98a" opacity=".85"></rect><rect x="56" y="174" width="26" height="16" fill="#56606c" opacity=".85"></rect><rect x="94" y="174" width="26" height="16" fill="#ffd98a" opacity=".85"></rect><rect x="132" y="174" width="26" height="16" fill="#ffd98a" opacity=".85"></rect><rect x="170" y="174" width="26" height="16" fill="#56606c" opacity=".85"></rect><rect x="208" y="174" width="26" height="16" fill="#ffd98a" opacity=".85"></rect><rect x="246" y="174" width="26" height="16" fill="#ffd98a" opacity=".85"></rect><text x="160" y="76" text-anchor="middle" fill="#c9a45c" font-family="Lora,Georgia" font-weight="700" font-size="26" letter-spacing="5">THE GRAND</text><rect x="70" y="82" width="180" height="2" fill="#c9a45c" opacity=".6"></rect></svg><figcaption><h3>Facade name board</h3><p>Illuminated 3D letters on the hotel facade</p></figcaption></figure><figure class="mki"><svg viewBox="0 0 320 200" role="img" aria-hidden="true"><rect width="320" height="200" fill="#e8e4dc"></rect><rect x="0" y="170" width="320" height="30" fill="#b9b2a5"></rect><rect x="118" y="22" width="84" height="150" fill="#2a2320"></rect><rect x="118" y="22" width="84" height="6" fill="#c9a45c"></rect><text x="160" y="80" text-anchor="middle" fill="#c9a45c" font-family="Lora,Georgia" font-weight="700" font-size="14" letter-spacing="2">THE</text><text x="160" y="100" text-anchor="middle" fill="#c9a45c" font-family="Lora,Georgia" font-weight="700" font-size="16" letter-spacing="2">GRAND</text><text x="160" y="140" text-anchor="middle" fill="#e8dcc6" font-family="Roboto,Arial" font-size="7" letter-spacing="2">HOTEL · SPA</text><rect x="100" y="168" width="120" height="6" fill="#8d8579"></rect></svg><figcaption><h3>Entrance monolith</h3><p>Freestanding sign at the gate</p></figcaption></figure><figure class="mki"><svg viewBox="0 0 320 200" role="img" aria-hidden="true"><rect width="320" height="200" fill="#efe9df"></rect><rect x="30" y="20" width="260" height="120" fill="#d9cfc0"></rect><path d="M30 20v120" stroke="#cbbfad" stroke-width="1"></path><path d="M95 20v120" stroke="#cbbfad" stroke-width="1"></path><path d="M160 20v120" stroke="#cbbfad" stroke-width="1"></path><path d="M225 20v120" stroke="#cbbfad" stroke-width="1"></path><path d="M290 20v120" stroke="#cbbfad" stroke-width="1"></path><text x="160" y="86" text-anchor="middle" fill="#a8823d" font-family="Lora,Georgia" font-weight="700" font-size="28" letter-spacing="5">THE GRAND</text><rect x="70" y="140" width="180" height="46" fill="#2a2320"></rect><rect x="66" y="136" width="188" height="8" fill="#a8823d"></rect></svg><figcaption><h3>Reception logo wall</h3><p>Brass letters on a stone or wood wall</p></figcaption></figure><figure class="mki"><svg viewBox="0 0 320 200" role="img" aria-hidden="true"><rect width="320" height="200" fill="#ece8e2"></rect><rect x="40" y="30" width="56" height="150" fill="#b8b1a6"></rect><rect x="224" y="30" width="56" height="150" fill="#b8b1a6"></rect><rect x="110" y="30" width="100" height="130" rx="4" fill="#2a2320"></rect><text x="160" y="56" text-anchor="middle" fill="#c9a45c" font-family="Lora,Georgia" font-weight="700" font-size="22">5</text><text x="122" y="86" fill="#efe3cc" font-family="Roboto,Arial" font-size="10">501 – 512</text><text x="196" y="86" text-anchor="end" fill="#c9a45c" font-family="Roboto,Arial" font-weight="700" font-size="11">←</text><text x="122" y="108" fill="#efe3cc" font-family="Roboto,Arial" font-size="10">513 – 524</text><text x="196" y="108" text-anchor="end" fill="#c9a45c" font-family="Roboto,Arial" font-weight="700" font-size="11">→</text><text x="122" y="130" fill="#efe3cc" font-family="Roboto,Arial" font-size="10">Pool &amp; gym</text><text x="196" y="130" text-anchor="end" fill="#c9a45c" font-family="Roboto,Arial" font-weight="700" font-size="11">↑</text></svg><figcaption><h3>Lift lobby floor directory</h3><p>Room ranges and facilities by floor</p></figcaption></figure><figure class="mki"><svg viewBox="0 0 320 200" role="img" aria-hidden="true"><rect width="320" height="200" fill="#e7e1d7"></rect><rect x="60" y="10" width="140" height="190" fill="#8c6a4a"></rect><rect x="68" y="18" width="124" height="182" fill="#9b7856"></rect><circle cx="180" cy="120" r="5" fill="#c9a45c"></circle><rect x="214" y="70" width="72" height="72" rx="6" fill="#2a2320" stroke="#c9a45c" stroke-width="2"></rect><text x="250" y="112" text-anchor="middle" fill="#c9a45c" font-family="Lora,Georgia" font-weight="700" font-size="24">512</text><circle cx="236" cy="128" r="1.6" fill="#c9a45c"></circle><circle cx="243" cy="128" r="1.6" fill="#c9a45c"></circle><circle cx="250" cy="128" r="1.6" fill="#c9a45c"></circle><circle cx="257" cy="128" r="1.6" fill="#c9a45c"></circle><circle cx="264" cy="128" r="1.6" fill="#c9a45c"></circle></svg><figcaption><h3>Room number sign</h3><p>Metal plate with Braille option</p></figcaption></figure><figure class="mki"><svg viewBox="0 0 320 200" role="img" aria-hidden="true"><rect width="320" height="200" fill="#231b18"></rect><rect x="40" y="40" width="240" height="80" rx="40" fill="none" stroke="#c9a45c" stroke-width="3"></rect><text x="160" y="90" text-anchor="middle" fill="#f3d79b" font-family="Lora,Georgia" font-style="italic" font-weight="700" font-size="30">Saffron</text><text x="160" y="146" text-anchor="middle" fill="#bfa98a" font-family="Roboto,Arial" font-size="9" letter-spacing="4">ALL-DAY DINING · LEVEL 1</text><rect x="112" y="162" width="96" height="22" rx="3" fill="#fff"></rect><text x="160" y="177" text-anchor="middle" fill="#1b1b1b" font-family="Roboto,Arial" font-weight="700" font-size="7.5">FSSAI LIC. NO. 000000</text></svg><figcaption><h3>Restaurant and bar sign</h3><p>Outlet name with its own identity</p></figcaption></figure><figure class="mki"><svg viewBox="0 0 320 200" role="img" aria-hidden="true"><rect width="320" height="200" fill="#e6f2f5"></rect><rect x="0" y="130" width="320" height="70" fill="#5fb7cf"></rect><path d="M0 142c20 0 20-6 40-6s20 6 40 6 20-6 40-6 20 6 40 6 20-6 40-6 20 6 40 6 20-6 40-6" stroke="#9fd6e4" stroke-width="3" fill="none"></path><rect x="30" y="20" width="130" height="96" rx="4" fill="#fff" stroke="#1d4e63" stroke-width="3"></rect><rect x="30" y="20" width="130" height="20" rx="4" fill="#1d4e63"></rect><text x="95" y="34" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="9">POOL RULES</text><rect x="40" y="50" width="90" height="6" rx="2" fill="#cfe1e8"></rect><rect x="40" y="65" width="80" height="6" rx="2" fill="#cfe1e8"></rect><rect x="40" y="80" width="70" height="6" rx="2" fill="#cfe1e8"></rect><rect x="40" y="95" width="60" height="6" rx="2" fill="#cfe1e8"></rect><circle cx="215" cy="66" r="32" fill="#fff" stroke="#d7262e" stroke-width="6"></circle><path d="M196 85l38-38" stroke="#d7262e" stroke-width="6"></path><text x="215" y="114" text-anchor="middle" fill="#1d4e63" font-family="Roboto,Arial" font-weight="700" font-size="10">NO DIVING</text><rect x="262" y="104" width="44" height="22" rx="3" fill="#1d4e63"></rect><text x="284" y="119" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="10">1.2 m</text></svg><figcaption><h3>Pool rules and depth signs</h3><p>Do's and Don'ts, No Diving, pool depth</p></figcaption></figure><figure class="mki"><svg viewBox="0 0 320 200" role="img" aria-hidden="true"><rect width="320" height="200" fill="#eef0ef"></rect><rect x="40" y="16" width="240" height="168" rx="4" fill="#fff" stroke="#1a9e4b" stroke-width="4"></rect><rect x="40" y="16" width="240" height="24" rx="4" fill="#1a9e4b"></rect><text x="160" y="32" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="10">FIRE EVACUATION PLAN · FLOOR 5</text><rect x="60" y="56" width="200" height="104" fill="none" stroke="#6b7a75" stroke-width="2"></rect><path d="M60 108h200" stroke="#6b7a75" stroke-width="2"></path><path d="M100 56v40M100 120v40" stroke="#c7cfcc" stroke-width="1.5"></path><path d="M140 56v40M140 120v40" stroke="#c7cfcc" stroke-width="1.5"></path><path d="M180 56v40M180 120v40" stroke="#c7cfcc" stroke-width="1.5"></path><path d="M220 56v40M220 120v40" stroke="#c7cfcc" stroke-width="1.5"></path><path d="M260 56v40M260 120v40" stroke="#c7cfcc" stroke-width="1.5"></path><path d="M160 108h86" stroke="#1a9e4b" stroke-width="4" stroke-dasharray="6 4"></path><path d="M246 100l10 8-10 8" fill="#1a9e4b"></path><circle cx="150" cy="108" r="7" fill="#E43D12"></circle><text x="150" y="128" text-anchor="middle" fill="#E43D12" font-family="Roboto,Arial" font-weight="700" font-size="7">YOU ARE HERE</text><rect x="246" y="62" width="14" height="40" fill="#1a9e4b"></rect></svg><figcaption><h3>Floor evacuation plan</h3><p>Fire exits and "you are here" per floor</p></figcaption></figure></div>
  <p class="note">Illustrations show typical layouts with placeholder branding.</p>
 </div>
</section>

<!-- COMPLIANCE -->
<section class="sec" id="compliance">
 <div class="ctn">
  <h2 class="tt">Hotel Signage Requirements: Star Classification, FSSAI &amp; Fire Safety</h2>
  <p class="sub">These are the signs and displays the Ministry of Tourism's classification guidelines and FSSAI regulations require, and the sign we supply for each. The classification items apply to every star category unless noted.</p>
  <div class="nb">
   <aside class="ring">
    <svg viewBox="0 0 200 200" role="img" aria-label="10 signage requirements for hotels in 5 groups">
     <circle cx="100" cy="100" r="80" fill="none" stroke="rgba(255,255,255,.1)" stroke-width="22"></circle>
     <g id="arcs"><circle cx="100" cy="100" r="80" fill="none" stroke="#E43D12" stroke-width="22" stroke-dasharray="47.26548245743669 502.6548245743669" transform="rotate(-90 100 100)"></circle><circle cx="100" cy="100" r="80" fill="none" stroke="#f7a184" stroke-width="22" stroke-dasharray="147.79644737231007 502.6548245743669" transform="rotate(-54 100 100)"></circle><circle cx="100" cy="100" r="80" fill="none" stroke="#ffd2c3" stroke-width="22" stroke-dasharray="97.53096491487338 502.6548245743669" transform="rotate(54 100 100)"></circle><circle cx="100" cy="100" r="80" fill="none" stroke="#ffffff" stroke-width="22" stroke-dasharray="97.53096491487338 502.6548245743669" transform="rotate(126 100 100)"></circle><circle cx="100" cy="100" r="80" fill="none" stroke="#8c8c99" stroke-width="22" stroke-dasharray="97.53096491487338 502.6548245743669" transform="rotate(198 100 100)"></circle></g>
     <text x="100" y="100" text-anchor="middle" fill="#fff" font-size="50" font-weight="700" font-family="Lora,Georgia,serif">10</text>
     <text x="100" y="126" text-anchor="middle" fill="rgba(255,255,255,.7)" font-size="13" font-family="Roboto,sans-serif">requirements</text>
    </svg>
    <p><strong style="color:#fff">10 signage requirements in 5 groups</strong> come up in classification inspections, fire NOC checks and FSSAI visits. Missing signs can hold up a classification or a licence renewal.</p>
    <ul id="legend"><li style="display:flex;gap:9px;align-items:center"><i style="width:12px;height:12px;border-radius:3px;background:#E43D12;flex:none"></i>Fire safety (1)</li><li style="display:flex;gap:9px;align-items:center"><i style="width:12px;height:12px;border-radius:3px;background:#f7a184;flex:none"></i>Classification and guest information (3)</li><li style="display:flex;gap:9px;align-items:center"><i style="width:12px;height:12px;border-radius:3px;background:#ffd2c3;flex:none"></i>Pool safety (2)</li><li style="display:flex;gap:9px;align-items:center"><i style="width:12px;height:12px;border-radius:3px;background:#ffffff;flex:none"></i>Accessibility (2)</li><li style="display:flex;gap:9px;align-items:center"><i style="width:12px;height:12px;border-radius:3px;background:#8c8c99;flex:none"></i>Food safety (FSSAI) (2)</li></ul>
   </aside>
   <div>
    <table class="nt stack"><thead><tr><th>Source</th><th>Requirement</th><th>Sign we supply</th></tr></thead><tbody id="nbody"><tr><td data-l="Source"><span class="code">MoT guidelines</span></td><td data-l="Requirement">Fire exit signs on guest floors with emergency or backup power</td><td data-l="Sign we supply">Illuminated and photoluminescent exit signs</td></tr><tr><td data-l="Source"><span class="code">MoT guidelines</span></td><td data-l="Requirement">Classification status displayed at the reception (and on the website)</td><td data-l="Sign we supply">Framed classification order or plaque</td></tr><tr><td data-l="Source"><span class="code">MoT guidelines</span></td><td data-l="Requirement">Room, F&amp;B and other tariffs available to guests</td><td data-l="Sign we supply">Tariff display and folder stands</td></tr><tr><td data-l="Source"><span class="code">MoT guidelines</span></td><td data-l="Requirement">Safe &amp; Honourable Tourism pledge displayed in staff areas and HODs' offices</td><td data-l="Sign we supply">Framed pledge boards for back-of-house</td></tr><tr><td data-l="Source"><span class="code">MoT guidelines</span></td><td data-l="Requirement">Pool: board with Do's and Don'ts, No Diving sign and pool depth, at a strategic spot</td><td data-l="Sign we supply">Pool rules board, no-diving and depth signs</td></tr><tr><td data-l="Source"><span class="code">MoT guidelines (4★–5★D)</span></td><td data-l="Requirement">Luminous LED wall clock with numerals of 3 inches or more near the pool</td><td data-l="Sign we supply">LED pool clock in a matching housing</td></tr><tr><td data-l="Source"><span class="code">MoT guidelines</span></td><td data-l="Requirement">Earmarked accessible parking nearest the entrance</td><td data-l="Sign we supply">Accessible parking signs and floor markings</td></tr><tr><td data-l="Source"><span class="code">MoT guidelines</span></td><td data-l="Requirement">Ramps and a unisex accessible public restroom at lobby level</td><td data-l="Sign we supply">Accessible route and restroom signs, Braille</td></tr><tr><td data-l="Source"><span class="code">FSSAI regulations, 2011</span></td><td data-l="Requirement">True copy of the FSSAI licence at a prominent place in the premises</td><td data-l="Sign we supply">Licence display frames for each outlet</td></tr><tr><td data-l="Source"><span class="code">FSSAI amendment, 2018</span></td><td data-l="Requirement">Food Safety Display Board at a prominent place in restaurants</td><td data-l="Sign we supply">Food Safety Display Boards in your brand style</td></tr></tbody></table>
    <p class="src">Sources: <a href="https://nidhi.tourism.gov.in/uploads/gallery/1667476361.pdf" target="_blank" rel="nofollow noopener noreferrer">Ministry of Tourism guidelines for approval of hotel projects and star classification</a> (19 January 2018), the <a href="https://www.pib.gov.in/PressReleasePage.aspx?PRID=1485027" target="_blank" rel="nofollow noopener noreferrer">PIB release on FSSAI display boards</a> and FSSAI's <a href="https://www.fssai.gov.in/upload/media/5a9e65363d866fssainewsfooddisplayfnb25022018.pdf" target="_blank" rel="nofollow noopener noreferrer">2018 licensing amendment</a>. Fire signage must also meet your local fire authority's requirements, so we check those for each property.</p>
   </div>
  </div>
 </div>
</section>

<!-- ESTIMATOR -->
<style>
.est{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.3fr);gap:40px;align-items:start}
.ein{background:var(--card);border:1px solid var(--line);border-radius:20px;padding:26px}
.ein h3{font-size:22px;font-weight:600;color:var(--p);margin-bottom:6px}
.ein .r2{display:grid;grid-template-columns:1fr 110px;align-items:center;gap:12px;padding:12px 0;border-bottom:1px dashed #d9d9e0}
.ein label{font-size:16.5px;font-weight:500}
.ein input[type=number]{width:100%;min-height:46px;font-size:17px;font-family:var(--b);padding:8px 12px;border:1.5px solid var(--line);border-radius:8px;text-align:center}
.ein .ck{display:flex;flex-wrap:wrap;gap:10px;margin-top:16px}
.ein .ck label{display:flex;align-items:center;gap:8px;background:#fff;border:1.5px solid var(--line);border-radius:99px;padding:8px 14px;font-size:15.5px;cursor:pointer;min-height:44px}
.ein .ck input{width:18px;height:18px;accent-color:var(--p)}
.eout{background:#fff;border:1px solid var(--line);border-radius:20px;padding:26px}
.etot{display:flex;align-items:baseline;gap:12px;flex-wrap:wrap;margin-bottom:14px}
.etot b{font-family:var(--h);font-size:52px;line-height:1;color:var(--p)}
.etot span{font-size:17px;color:var(--txt)}
.erow{display:grid;grid-template-columns:minmax(0,1.3fr) minmax(0,1fr) 44px;gap:12px;align-items:center;padding:8px 0;font-size:15.5px}
.erow .bar{height:10px}
.erow em{font-style:normal;font-weight:700;text-align:right}
.enote{font-size:14px;color:var(--mute);margin:14px 0 0}
@media(max-width:991.98px){.est{grid-template-columns:1fr}}
@media(max-width:480px){.erow{grid-template-columns:minmax(0,1fr) 44px}.erow .bar{grid-column:1/-1;order:3}.etot b{font-size:42px}}
</style>
<section class="sec g" id="estimator">
 <div class="ctn">
  <h2 class="tt">Hotel Signage Estimator: How Many Signs Does Your Property Need?</h2>
  <p class="sub">Enter your property's size and facilities to get a planning estimate of the signs a typical hotel of that size needs. We confirm exact numbers from your floor plans.</p>
  <div class="est">
   <div class="ein">
    <h3>Your property</h3>
    <div class="r2"><label for="fl">Guest floors</label><input type="number" id="fl" min="1" max="60" value="6"></div>
    <div class="r2"><label for="rm">Rooms per floor</label><input type="number" id="rm" min="1" max="80" value="20"></div>
    <div class="r2"><label for="fb">Restaurants and bars</label><input type="number" id="fb" min="0" max="20" value="2"></div>
    <div class="r2"><label for="bq">Banquet and meeting rooms</label><input type="number" id="bq" min="0" max="40" value="3"></div>
    <div class="ck"><label><input type="checkbox" id="pool" checked="">Swimming pool</label><label><input type="checkbox" id="spa" checked="">Spa and gym</label><label><input type="checkbox" id="lux">4 star and above</label></div>
   </div>
   <div class="eout" aria-live="polite">
    <div class="etot"><b id="etot">268</b><span>signs, approximately, for <span id="erooms">120</span> rooms</span></div>
    <div id="erows"><div class="erow"><span>Room number signs</span><div class="bar"><i style="width:100%"></i></div><em>120</em></div><div class="erow"><span>Floor directories and room-range signs</span><div class="bar"><i style="width:15%"></i></div><em>18</em></div><div class="erow"><span>Fire exit and fire equipment signs</span><div class="bar"><i style="width:36.666666666666664%"></i></div><em>44</em></div><div class="erow"><span>Floor evacuation plans</span><div class="bar"><i style="width:11.666666666666666%"></i></div><em>14</em></div><div class="erow"><span>Restaurant, bar and FSSAI signs</span><div class="bar"><i style="width:8.333333333333332%"></i></div><em>10</em></div><div class="erow"><span>Banquet and meeting room signs</span><div class="bar"><i style="width:7.5%"></i></div><em>9</em></div><div class="erow"><span>Lobby, reception and exterior signs</span><div class="bar"><i style="width:11.666666666666666%"></i></div><em>14</em></div><div class="erow"><span>Pool safety signs</span><div class="bar"><i style="width:4.166666666666666%"></i></div><em>5</em></div><div class="erow"><span>Spa and gym signs</span><div class="bar"><i style="width:8.333333333333332%"></i></div><em>10</em></div><div class="erow"><span>Back-of-house and staff signs</span><div class="bar"><i style="width:20%"></i></div><em>24</em></div></div>
    <p class="enote">Planning estimate from typical hotel layouts; your floor plans, fire plan and brand standards decide the final schedule.</p>
   </div>
  </div>
 </div>
</section>

<!-- SPECS -->
<section class="sec" id="specs">
 <div class="ctn">
  <h2 class="tt">Hotel Sign Board Specifications: Sizes, Materials &amp; Finishes</h2>
  <p class="sub">Typical builds for each kind of hotel sign. Every size and finish is customised to your brand standards and interior palette.</p>
  <table class="spec stack">
   <thead><tr><th>Sign</th><th>Common sizes</th><th>Material</th><th>Mounting</th><th>Finish / lighting</th></tr></thead>
   <tbody id="spec"><tr><td data-l="Sign">Facade name board</td><td data-l="Common sizes">6×2 ft to 40×8 ft; custom to facade</td><td data-l="Material">ACP or stone fascia with acrylic, SS or brass 3D letters</td><td data-l="Mounting">Facade frame or direct fixing</td><td data-l="Finish / lighting">Halo, front-lit or back-lit LED</td></tr><tr><td data-l="Sign">Entrance monolith</td><td data-l="Common sizes">5 to 10 ft height</td><td data-l="Material">MS core with SS, ACP, stone or wood cladding</td><td data-l="Mounting">Ground foundation</td><td data-l="Finish / lighting">Halo-lit letters, uplighting</td></tr><tr><td data-l="Sign">Reception logo wall</td><td data-l="Common sizes">Custom to wall</td><td data-l="Material">Brass, SS, PVD, acrylic or wood letters</td><td data-l="Mounting">Spacer studs on wall</td><td data-l="Finish / lighting">Halo LED or concealed lighting</td></tr><tr><td data-l="Sign">Lift lobby directory</td><td data-l="Common sizes">18×24 in to 24×36 in</td><td data-l="Material">Metal, glass or acrylic</td><td data-l="Mounting">Wall-mounted beside lifts</td><td data-l="Finish / lighting">Etched, printed or engraved</td></tr><tr><td data-l="Sign">Room number sign</td><td data-l="Common sizes">4×4 in to 8×4 in</td><td data-l="Material">Brass, SS, PVD metal, acrylic or wood</td><td data-l="Mounting">Studs or high-bond tape</td><td data-l="Finish / lighting">Engraved or 3D digits, Braille option</td></tr><tr><td data-l="Sign">Directional blade</td><td data-l="Common sizes">24×6 in to 36×8 in</td><td data-l="Material">Aluminium, acrylic or wood</td><td data-l="Mounting">Wall, ceiling or projecting</td><td data-l="Finish / lighting">Printed or 3D text</td></tr><tr><td data-l="Sign">Restaurant / bar sign</td><td data-l="Common sizes">Custom to outlet frontage</td><td data-l="Material">Acrylic, metal, wood or neon-style LED</td><td data-l="Mounting">Wall or fascia</td><td data-l="Finish / lighting">Front-lit, halo or LED neon</td></tr><tr><td data-l="Sign">Pool and spa signs</td><td data-l="Common sizes">12×18 in to 24×36 in</td><td data-l="Material">Marine-grade SS, aluminium or acrylic</td><td data-l="Mounting">Wall or post</td><td data-l="Finish / lighting">UV-stable print, non-corroding fixings</td></tr><tr><td data-l="Sign">Fire exit and evacuation plans</td><td data-l="Common sizes">Exit signs 12×6 in; plans A3 to A2</td><td data-l="Material">Photoluminescent sheet, acrylic</td><td data-l="Mounting">Wall, at specified heights</td><td data-l="Finish / lighting">Glow-in-the-dark or LED backlit</td></tr></tbody>
  </table>
  <p class="note">Sizes are typical starting points. Final sizes come from your architect's elevations, viewing distances and brand standards.</p>
 </div>
</section>

<!-- ZONES -->
<section class="sec g" id="zones">
 <div class="ctn">
  <h2 class="tt">Hotel Signage Planner: Signs Needed in Each Zone</h2>
  <p class="sub">We plan hotel signage in six zones. Choose a zone to see the sign schedule we start from; boxes marked in orange are required by classification guidelines, FSSAI or fire safety rules.</p>
  <div class="zt" role="tablist" id="zt"><button role="tab" aria-selected="true" data-i="0">Arrival and exterior</button><button role="tab" aria-selected="false" data-i="1">Lobby and reception</button><button role="tab" aria-selected="false" data-i="2">Guest floors</button><button role="tab" aria-selected="false" data-i="3">F&amp;B and banquets</button><button role="tab" aria-selected="false" data-i="4">Pool, spa and gym</button><button role="tab" aria-selected="false" data-i="5">Back of house</button></div>
  <div class="zp" role="tabpanel" id="zp" aria-live="polite"><div><h3>Arrival and exterior</h3><p class="who">What guests see from the road and at the porte-cochère.</p><p style="margin:22px 0 0;font-weight:500;font-size:15px">Signage density</p><div class="zb"><i style="width:70%"></i></div><p style="font-size:15px;color:var(--mute)">7 sign types in a typical schedule</p><p style="font-size:15px;color:var(--mute);margin-top:18px">Orange boxes are required by classification guidelines, FSSAI or fire safety rules.</p></div><ul class="zl"><li class="">Facade or rooftop name board</li><li class="">Entrance monolith</li><li class="">Porte-cochère sign</li><li class="">Valet and parking signs</li><li class="cr">Accessible parking signs</li><li class="">Restaurant fascia signs</li><li class="">Delivery and service entry signs</li></ul></div>
 </div>
</section>

<!-- MATERIALS -->
<section class="sec" id="materials">
 <div class="ctn">
  <h2 class="tt">Best Materials for Hotel Signage Compared</h2>
  <p class="sub">Hotel signs are cleaned every day and inspected closely by guests. This is how the finishes we work with compare, scored 1 to 5 from our project experience.</p>
  <div class="mt" id="mt"><div class="mr h"><div>Material and best use</div><div>Durability</div><div>Luxury look</div><div>Cost-efficiency</div><div>Easy to update</div></div><div class="mr"><div><b>Brass and bronze</b><small>Heritage and luxury lobbies, suite plaques</small></div><div><span class="ml">Durability</span><div class="bar " role="img" aria-label="Durability: 5 out of 5"><i style="width:100%"></i></div></div><div><span class="ml">Luxury look</span><div class="bar k" role="img" aria-label="Luxury look: 5 out of 5"><i style="width:100%"></i></div></div><div><span class="ml">Cost-efficiency</span><div class="bar " role="img" aria-label="Cost-efficiency: 2 out of 5"><i style="width:40%"></i></div></div><div><span class="ml">Easy to update</span><div class="bar " role="img" aria-label="Easy to update: 2 out of 5"><i style="width:40%"></i></div></div></div><div class="mr"><div><b>PVD-coated stainless steel</b><small>Modern luxury: room signs, directories</small></div><div><span class="ml">Durability</span><div class="bar " role="img" aria-label="Durability: 5 out of 5"><i style="width:100%"></i></div></div><div><span class="ml">Luxury look</span><div class="bar k" role="img" aria-label="Luxury look: 5 out of 5"><i style="width:100%"></i></div></div><div><span class="ml">Cost-efficiency</span><div class="bar " role="img" aria-label="Cost-efficiency: 2 out of 5"><i style="width:40%"></i></div></div><div><span class="ml">Easy to update</span><div class="bar " role="img" aria-label="Easy to update: 2 out of 5"><i style="width:40%"></i></div></div></div><div class="mr"><div><b>Brushed stainless steel</b><small>Business hotels, back of house</small></div><div><span class="ml">Durability</span><div class="bar " role="img" aria-label="Durability: 5 out of 5"><i style="width:100%"></i></div></div><div><span class="ml">Luxury look</span><div class="bar k" role="img" aria-label="Luxury look: 4 out of 5"><i style="width:80%"></i></div></div><div><span class="ml">Cost-efficiency</span><div class="bar " role="img" aria-label="Cost-efficiency: 3 out of 5"><i style="width:60%"></i></div></div><div><span class="ml">Easy to update</span><div class="bar " role="img" aria-label="Easy to update: 2 out of 5"><i style="width:40%"></i></div></div></div><div class="mr"><div><b>Acrylic (printed, frosted, 3D)</b><small>Boutique hotels, F&amp;B outlets</small></div><div><span class="ml">Durability</span><div class="bar " role="img" aria-label="Durability: 3 out of 5"><i style="width:60%"></i></div></div><div><span class="ml">Luxury look</span><div class="bar k" role="img" aria-label="Luxury look: 4 out of 5"><i style="width:80%"></i></div></div><div><span class="ml">Cost-efficiency</span><div class="bar " role="img" aria-label="Cost-efficiency: 4 out of 5"><i style="width:80%"></i></div></div><div><span class="ml">Easy to update</span><div class="bar " role="img" aria-label="Easy to update: 3 out of 5"><i style="width:60%"></i></div></div></div><div class="mr"><div><b>Wood and veneer</b><small>Resorts, eco and boutique properties</small></div><div><span class="ml">Durability</span><div class="bar " role="img" aria-label="Durability: 3 out of 5"><i style="width:60%"></i></div></div><div><span class="ml">Luxury look</span><div class="bar k" role="img" aria-label="Luxury look: 4 out of 5"><i style="width:80%"></i></div></div><div><span class="ml">Cost-efficiency</span><div class="bar " role="img" aria-label="Cost-efficiency: 3 out of 5"><i style="width:60%"></i></div></div><div><span class="ml">Easy to update</span><div class="bar " role="img" aria-label="Easy to update: 2 out of 5"><i style="width:40%"></i></div></div></div><div class="mr"><div><b>Modular aluminium</b><small>Corridors and properties that change often</small></div><div><span class="ml">Durability</span><div class="bar " role="img" aria-label="Durability: 5 out of 5"><i style="width:100%"></i></div></div><div><span class="ml">Luxury look</span><div class="bar k" role="img" aria-label="Luxury look: 3 out of 5"><i style="width:60%"></i></div></div><div><span class="ml">Cost-efficiency</span><div class="bar " role="img" aria-label="Cost-efficiency: 3 out of 5"><i style="width:60%"></i></div></div><div><span class="ml">Easy to update</span><div class="bar " role="img" aria-label="Easy to update: 5 out of 5"><i style="width:100%"></i></div></div></div></div>
 </div>
</section>

<!-- EXTERIOR / INTERIOR -->
<section class="sec g" id="exterior">
 <div class="ctn">
  <h2 class="tt">Exterior Hotel Sign Boards and Interior Hotel Signage</h2>
  <p class="sub">Outside, your hotel sign board has to be found from the road, day and night. Inside, every sign has to look like it belongs to the interior design.</p>
  <div class="ei">
   <article class="ec"><img src="https://brandsignages.com/frontend/Images/hotel-restaurant-signs.webp" alt="Exterior hotel name board and facade signage" loading="lazy" width="800" height="400"><div>
    <h3>Exterior hotel signage</h3>
    <p>Visible from the road, welcoming at the porte-cochère, built for sun and monsoon.</p>
    <ul><li>Facade and rooftop name boards with 3D LED letters</li><li>Entrance monoliths and gate signs</li><li>Porte-cochère and drop-off signs</li><li>Parking, valet and accessible parking signs</li><li>Restaurant and bar fascia signs facing the street</li></ul>
   </div></article>
   <article class="ec"><img src="https://brandsignages.com/frontend/Images/industry-hospitality.webp" alt="Interior hotel signage with room numbers and corridor wayfinding" loading="lazy" width="800" height="400"><div>
    <h3>Interior hotel signage</h3>
    <p>Quiet, elegant and easy to clean, from the lobby to the suite door.</p>
    <ul><li>Reception logo walls in metal, acrylic or wood</li><li>Lift lobby floor directories and room-range signs</li><li>Room number signs with Braille options</li><li>Restaurant, banquet, spa and gym signs</li><li>Fire exit signs and evacuation plans on every floor</li></ul>
   </div></article>
  </div>
 </div>
</section>

<!-- RESTAURANT -->
<style>
.rs{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:48px;align-items:center}
.rs h3{font-size:30px;font-weight:600;line-height:1.22;margin-bottom:16px;color:#121214}
.rs p{font-size:18px;color:var(--txt)}
.rs ul{padding-left:20px;font-size:17px;color:var(--txt);margin:0}.rs li{margin:6px 0}
@media(max-width:991.98px){.rs{grid-template-columns:1fr;gap:30px}.rs h3{font-size:26px}}
</style>
<section class="sec" id="restaurant">
 <div class="ctn rs">
  <div class="imgw"><img src="https://brandsignages.com/frontend/Images/restaurant-signage2.webp" alt="Hotel restaurant and bar signage" loading="lazy" width="760" height="570"></div>
  <div>
   <h3>Restaurant, Bar and Banquet Signage for Hotels</h3>
   <p>Your restaurants and bars often have brands of their own and draw guests from outside the hotel. Their signs need their own personality while still belonging to the hotel's signage family, and the food safety displays FSSAI requires have to sit comfortably alongside them.</p>
   <ul><li>Restaurant and bar name signs, inside and facing the street</li><li>Menu boards and digital menu screens</li><li>Banquet and meeting room name plates with event displays</li><li>FSSAI licence frames and Food Safety Display Boards</li><li>Buffet labels and table numbers in matching finishes</li></ul>
  </div>
 </div>
</section>

<!-- PROCESS -->
<section class="sec g" id="process">
 <div class="ctn">
  <h2 class="tt">How We Deliver a Hotel Signage Project</h2>
  <p class="sub">The same six stages work for a new pre-opening hotel or a refresh of an operating property.</p>
  <ol class="st" id="steps"><li><h3>Design brief and audit</h3><p>We study your brand standards, interior mood boards, floor plans and fire plan.</p><em>Week 1</em></li><li><h3>Sign schedule</h3><p>Every sign numbered, located and specified, floor by floor.</p><em>Week 1–2</em></li><li><h3>Finish samples</h3><p>Physical samples in brass, PVD, glass, wood or acrylic for your sign-off.</p><em>Week 2–3</em></li><li><h3>Fabrication</h3><p>Made in our Bangalore unit with hidden fixings and housekeeping-proof finishes.</p><em>Week 3–6</em></li><li><h3>Silent installation</h3><p>Floor by floor, off-peak, with clean-up before guests are about.</p><em>Week 5–8</em></li><li><h3>Snagging and handover</h3><p>Final walk-through, fixes and an as-built sign schedule for future changes.</p><em>Week 8+</em></li></ol>
 </div>
</section>

<!-- CASE STUDIES -->
<section class="sec" id="case-studies">
 <div class="ctn">
  <h2 class="tt">Recent Sign Board Projects</h2>
  <p class="sub">Sign board projects delivered by the same design, fabrication and installation team.</p>
  <div class="csx3" id="cs"><a class="cc" href="https://brandsignages.com/case-studies/cafe-mocha-sign-board"><div class="im"><img src="https://brandsignages.com/frontend/Images/led-sign-board/cafe-mocha-led-sign-board.webp" alt="Café Mocha sign board by Brand Signages" loading="lazy" width="600" height="340"></div><div class="tx2"><h3>Café Mocha</h3><p>Illuminated LED sign board for a café.</p><b>View case study →</b></div></a><a class="cc" href="https://brandsignages.com/case-studies/tanishq-sign-board"><div class="im"><img src="https://brandsignages.com/frontend/Images/led-sign-board/tanishq-led-sign-board.webp" alt="Tanishq Showroom sign board by Brand Signages" loading="lazy" width="600" height="340"></div><div class="tx2"><h3>Tanishq Showroom</h3><p>Premium LED sign board for a jewellery showroom.</p><b>View case study →</b></div></a><a class="cc" href="https://brandsignages.com/case-studies/fortis-hospital-sign-board"><div class="im"><img src="https://brandsignages.com/frontend/Images/case-studies/fortis-hospital-name-board.webp" alt="Fortis Hospital sign board by Brand Signages" loading="lazy" width="600" height="340"></div><div class="tx2"><h3>Fortis Hospital</h3><p>Acrylic LED name board in the exact brand green, installed at height.</p><b>View case study →</b></div></a><a class="cc" href="https://brandsignages.com/case-studies/titan-showroom-sign-board"><div class="im"><img src="https://brandsignages.com/frontend/Images/led-sign-board/led-sign-board-titan-watch.webp" alt="Titan Showroom sign board by Brand Signages" loading="lazy" width="600" height="340"></div><div class="tx2"><h3>Titan Showroom</h3><p>LED sign board for a Titan watch showroom.</p><b>View case study →</b></div></a><a class="cc" href="https://brandsignages.com/case-studies/prestidge-group-sign-board"><div class="im"><img src="https://brandsignages.com/frontend/Images/led-sign-board/prestidge-group-sign-board.webp" alt="Prestige Office sign board by Brand Signages" loading="lazy" width="600" height="340"></div><div class="tx2"><h3>Prestige Office</h3><p>Corporate sign board for a Prestige Group office.</p><b>View case study →</b></div></a><a class="cc" href="https://brandsignages.com/case-studies/medplus-pharmacy-sign-board"><div class="im"><img src="https://brandsignages.com/frontend/Images/case-studies/medplus-shop-name-board.webp" alt="MedPlus Pharmacy sign board by Brand Signages" loading="lazy" width="600" height="340"></div><div class="tx2"><h3>MedPlus Pharmacy</h3><p>Uniform illuminated name boards across a multi-store chain.</p><b>View case study →</b></div></a></div>
  <div class="csall"><a class="hbtn" href="https://brandsignages.com/case-studies">View All Case Studies <span class="ar">→</span></a></div>
 </div>
</section>

<!-- TESTIMONIALS -->
<section class="sec d">
 <div class="ctn">
  <h2 class="tt">Feedback from Our Valuable Clients</h2>
  <p class="sub">What hotel teams say after working with us.</p>
  <div class="tg" id="tq"><blockquote class="tq"><p>Brand Signages understood our design intent perfectly. The suite identifiers they produced were absolute works of art — the brushed brass finish matched our interior mood board exactly and guests consistently comment on the quality of the details.</p><footer><b>General Manager</b>Leading 5-Star Hotel Chain</footer></blockquote><blockquote class="tq"><p>Their coordination with our MEP and interior design teams during the pre-opening phase was exceptional. Every sign was installed silently, on schedule, and to exact specifications. The quality is unmatched in the market.</p><footer><b>Project Director</b>Luxury Resort Developer</footer></blockquote><blockquote class="tq"><p>We did a complete wayfinding refresh across all 18 floors without a single guest complaint. The team worked nights, cleaned up perfectly every morning, and delivered a signage system that genuinely elevated the feel of the entire property.</p><footer><b>Rooms Division Manager</b>International Boutique Hotel Group</footer></blockquote></div>
 </div>
</section>

<!-- FAQ -->
<section class="sec" id="faq">
 <div class="ctn">
  <h2 class="tt">Hotel Signage FAQs</h2>
  <p class="sub">Answers to the questions hotel owners, general managers and project teams ask us most.</p>
  <div class="fq" id="fq"><details open=""><summary>What signage does a hotel need for star classification in India?</summary><div><p>The Ministry of Tourism classification guidelines require, for all star categories, fire exit signs on guest floors with emergency or backup power, a pool board with Do's and Don'ts, a No Diving sign and pool depth markings where there is a pool, display of the hotel's classification status at the reception, availability of room and F&amp;B tariffs, accessible parking near the entrance, and the Safe &amp; Honourable Tourism pledge displayed in staff areas. 4 Star, 5 Star and 5 Star Deluxe hotels must also have a luminous LED wall clock with numerals of three inches or more near the pool. See the <a href="#compliance">requirements table</a> above.</p></div></details><details><summary>Do hotel restaurants need an FSSAI display board?</summary><div><p>Yes. A true copy of the FSSAI licence must be displayed at a prominent place in the premises, and since the 2018 amendment to the licensing regulations, restaurants must also display a Food Safety Display Board with hygiene and safety information at a prominent place.</p></div></details><details><summary>What is the price of a hotel sign board?</summary><div><p>The price depends on size, material, finish and lighting. Facade name boards are priced per square foot, while room number signs, directories and safety signs are priced per piece, with lower rates for full-property orders. We give a free itemised quote from your floor plans and design brief. Try the <a href="#estimator">signage estimator</a> for a first count.</p></div></details><details><summary>Which material is best for hotel room number signs?</summary><div><p>Brushed or polished brass, brushed stainless steel, PVD-coated metals and anodised aluminium are the most popular, often with a modular insert so room details can be changed. Acrylic and wood suit boutique and business hotels on tighter budgets.</p></div></details><details><summary>Can you install signage in an operating hotel without disturbing guests?</summary><div><p>Yes. Installation is done floor by floor during off-peak hours with quiet tools, in coordination with your rooms division, F&amp;B and spa teams.</p></div></details><details><summary>Can you match signage to our interior design?</summary><div><p>Yes. We work from your interior designer's mood boards and material schedule, and make physical samples in finishes such as brass, PVD metal, etched glass, wood or acrylic for approval before fabrication.</p></div></details><details><summary>Do you handle pre-opening signage for new hotels?</summary><div><p>Yes. We run full pre-opening programmes from sign schedule and design approval to fabrication, phased installation, snagging and handover, coordinating with your interior designers, project managers and MEP contractors.</p></div></details><details><summary>Do you supply photoluminescent fire exit signs for hotels?</summary><div><p>Yes. We supply illuminated and photoluminescent fire exit signs, evacuation plans for every guest floor and fire equipment signs, matched to the rest of your signage family.</p></div></details></div>
 </div>
</section>

<!-- CTA -->
<section class="cta">
 <div class="ctn">
  <h2>Give Your Guests a Five-Star First Impression</h2>
  <p>Send us your floor plans and design brief. We'll come back with a sign schedule, finish samples and an itemised quote.</p>
  <div class="r"><a class="hbtn" href="https://brandsignages.com/contact-us">Get a Proposal <span class="ar">→</span></a><a class="hbtn w" href="tel:+918006606080">Call +91 80066 06080</a></div>
 </div>
</section>

<!-- RELATED -->
<section class="sec g">
 <div class="ctn">
  <h2 class="tt">Our Specialized Solutions</h2>
  <p class="sub">More signage from Brand Signages for hospitality and commercial spaces.</p>
  <div class="rel" id="rel"><a href="https://brandsignages.com/led-acrylic-3d-glow-sign-board"><img src="https://brandsignages.com/frontend/Images/led-name-boards.webp" alt="LED Sign Board" loading="lazy" width="400" height="250"><div><h3>LED Sign Board</h3><p>Advanced 2nd gen LED sign boards</p></div></a><a href="https://brandsignages.com/real-estate-signage"><img src="https://brandsignages.com/frontend/Images/name-boards.webp" alt="Real Estate Signage" loading="lazy" width="400" height="250"><div><h3>Real Estate Signage</h3><p>Site hoardings and RERA-ready boards</p></div></a><a href="https://brandsignages.com/bank-sign-board"><img src="https://brandsignages.com/frontend/Images/signage-board-23.webp" alt="Bank Sign Board" loading="lazy" width="400" height="250"><div><h3>Bank Sign Board</h3><p>RBI-ready signage for bank branches</p></div></a><a href="https://brandsignages.com/hospital-signages"><img src="https://brandsignages.com/frontend/Images/hs-crsl-1.webp" alt="Hospital Signage" loading="lazy" width="400" height="250"><div><h3>Hospital Signage</h3><p>Wayfinding and NABH signs for hospitals</p></div></a></div>
 </div>
</section>
</div>
<script>
{
const $=id=>document.getElementById(id);
const Z=[['Arrival and exterior','What guests see from the road and at the porte-cochère.',70,['Facade or rooftop name board','Entrance monolith','Porte-cochère sign','Valet and parking signs','Accessible parking signs','Restaurant fascia signs','Delivery and service entry signs'],['Accessible parking signs']],
['Lobby and reception','The first room guests walk into, and the busiest.',85,['Reception logo wall','Classification status display','Tariff display','Facility directory','Lift and restroom signs','Accessible restroom sign','Concierge and travel desk signs','Fire exit signs'],['Classification status display','Tariff display','Accessible restroom sign','Fire exit signs']],
['Guest floors','Corridors and lift lobbies on every floor.',95,['Lift lobby floor number','Room-range directional signs','Room number signs','Suite name plaques','"Do not use lift in fire" signs','Fire exit signs with backup power','Floor evacuation plans','Fire equipment signs','Housekeeping and service door signs'],['Fire exit signs with backup power','Floor evacuation plans','"Do not use lift in fire" signs','Fire equipment signs']],
['F&B and banquets','Restaurants, bars, banquet halls and meeting rooms.',80,['Restaurant and bar name signs','Menu boards or digital menus','FSSAI licence display','Food Safety Display Board','Banquet hall name plates','Event and meeting displays','Pre-function wayfinding','Fire exit signs'],['FSSAI licence display','Food Safety Display Board','Fire exit signs']],
['Pool, spa and gym','Wellness areas with their own safety needs.',65,['Pool rules (Do\'s and Don\'ts)','No Diving sign','Pool depth markings','LED pool clock (4★ and above)','Spa and treatment room signs','Gym rules board','Changing room signs','Wet floor caution signs'],['Pool rules (Do\'s and Don\'ts)','No Diving sign','Pool depth markings','LED pool clock (4★ and above)']],
['Back of house','Staff areas, kitchens and service corridors.',55,['Staff-only signs','Safe & Honourable Tourism pledge','Department and office plates','Kitchen hygiene and safety signs','Store and service room signs','Fire exits and assembly point','Electrical danger signs'],['Safe & Honourable Tourism pledge','Fire exits and assembly point','Electrical danger signs']]];
const zt=$('zt'),zp=$('zp');
zt.innerHTML=Z.map((z,i)=>`<button role="tab" aria-selected="${i==0}" data-i="${i}">${z[0]}</button>`).join('');
function show(i){const z=Z[i];[...zt.children].forEach((b,j)=>b.setAttribute('aria-selected',j==i));
zp.innerHTML=`<div><h3>${z[0]}</h3><p class="who">${z[1]}</p><p style="margin:22px 0 0;font-weight:500;font-size:15px">Signage density</p><div class="zb"><i style="width:${z[2]}%"></i></div><p style="font-size:15px;color:var(--mute)">${z[3].length} sign types in a typical schedule</p><p style="font-size:15px;color:var(--mute);margin-top:18px">Orange boxes are required by classification guidelines, FSSAI or fire safety rules.</p></div><ul class="zl">${z[3].map(s=>`<li class="${z[4].includes(s)?'cr':''}">${s}</li>`).join('')}</ul>`}
zt.addEventListener('click',e=>{const b=e.target.closest('button');if(b)show(+b.dataset.i)});
show(0);

const v=id=>{const e=$(id),n=Math.round(+e.value);const mn=+e.min,mx=+e.max;return isNaN(n)?mn:Math.min(mx,Math.max(mn,n))};
function est(){const f=v('fl'),r=v('rm'),fb=v('fb'),bq=v('bq'),pool=$('pool').checked,spa=$('spa').checked,lux=$('lux').checked;
const rows=[['Room number signs',f*r],['Floor directories and room-range signs',f*3],['Fire exit and fire equipment signs',f*6+8],['Floor evacuation plans',f*2+2],['Restaurant, bar and FSSAI signs',fb*5],['Banquet and meeting room signs',bq*2+(bq?3:0)],['Lobby, reception and exterior signs',14],['Pool safety signs',pool?(lux?6:5):0],['Spa and gym signs',spa?10:0],['Back-of-house and staff signs',12+f*2]].filter(x=>x[1]>0);
const tot=rows.reduce((s,x)=>s+x[1],0),mx=Math.max(...rows.map(x=>x[1]));
$('etot').textContent=tot.toLocaleString('en-IN');$('erooms').textContent=(f*r).toLocaleString('en-IN');
$('erows').innerHTML=rows.map(x=>`<div class="erow"><span>${x[0]}</span><div class="bar"><i style="width:${Math.max(3,x[1]/mx*100)}%"></i></div><em>${x[1]}</em></div>`).join('')}
['fl','rm','fb','bq','pool','spa','lux'].forEach(id=>$(id).addEventListener('input',est));
est();
}
</script>


@endsection