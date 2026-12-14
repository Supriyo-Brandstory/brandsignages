@extends('frontend.layout.appLayout')

@push('styles')
<link rel="stylesheet" href="{{ asset('frontend/customstyle/digital-signages-2.css') }}">

@endpush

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
</style>
<div class="hsp">
<!-- HERO -->
<style>
.hero{position:relative;min-height:68vh;background:var(--dark);overflow:hidden;display:flex;align-items:center}
.hero picture,.hero .bg{position:absolute;inset:0}
.hero .bg img{width:100%;height:100%;object-fit:cover;object-position:center right}
.hero .ov{position:absolute;inset:0;background:linear-gradient(90deg,#050508 0%,rgba(5,5,8,.95) 32%,rgba(5,5,8,.75) 58%,rgba(5,5,8,.25) 85%,rgba(5,5,8,.1) 100%)}
.hero .ctn{position:relative;z-index:2;padding-top:90px;padding-bottom:120px;width:100%}
.hero .tb{max-width:57%}
.crumb{font-size:15px;color:rgba(255,255,255,.7);margin-bottom:22px}.crumb a{color:#fff;text-decoration:none}
.hero h1{font-size:47px;font-weight:700;line-height:1.18;color:#fff;margin-bottom:22px;letter-spacing:-.5px}
.hero p{font-size:20px;color:#fff;margin-bottom:36px}
.hero .hb{display:flex;flex-wrap:wrap;gap:14px}
.pills{display:flex;flex-wrap:wrap;gap:10px;margin-top:40px;padding:0;list-style:none}
.pills li{background:rgba(35,16,12,.85);border:1px solid rgba(255,255,255,.16);color:#fff;font-size:15px;padding:8px 16px;border-radius:99px}
@media(max-width:991.98px){.hero h1{font-size:38px}.hero p{font-size:18px}.hero .tb{max-width:100%}.hero .ov{background:linear-gradient(180deg,rgba(5,5,8,.7),rgba(5,5,8,.92))}}
@media(max-width:575.98px){.hero h1{font-size:31px}.hero{min-height:0}.hero .ctn{padding-top:56px;padding-bottom:64px}}
</style>
<section class="hero">
 <div class="bg"><img src="https://brandsignages.com/frontend/Images/hs-01.webp.webp" alt="Hospital signage and hospital sign boards by Brand Signages" width="1600" height="900" fetchpriority="high"></div>
 <div class="ov"></div>
 <div class="ctn">
  <div class="tb">
   <div class="crumb"><a href="https://brandsignages.com/">Home</a> / Hospital Signages</div>
   <h1>Hospital Signage &amp; Sign Boards for Hospitals and Clinics</h1>
   <p>From the illuminated name board on the road to the room plate outside the ICU, we design, manufacture and install complete hospital signage systems that guide patients, support NABH audits and carry your hospital's brand. In-house manufacturing in Bangalore and PAN-India installation.</p>
   <div class="hb">
    <a class="hbtn" href="https://brandsignages.com/contact-us">Get a Free Signage Audit <span class="ar">→</span></a>
    <a class="hbtn w" href="tel:+918006606080">Call +91 80066 06080</a>
   </div>
   <ul class="pills"><li>12+ years of experience</li><li>In-house manufacturing</li><li>NABH · NBC · AERB aligned</li><li>PAN-India installation</li></ul>
  </div>
 </div>
</section>

<!-- INTRO -->
<style>
.intro{display:grid;grid-template-columns:minmax(0,1.25fr) minmax(0,1fr);gap:56px;align-items:center}
.intro .tx p{font-size:20px;line-height:1.68;color:var(--txt)}
.intro h2{font-size:38px;font-weight:600;line-height:1.22;color:#121214;margin-bottom:24px;letter-spacing:-.4px}
.imgw{width:100%;border-radius:28px;overflow:hidden;box-shadow:0 15px 35px rgba(0,0,0,.08);aspect-ratio:4/3}
.imgw img{width:100%;height:100%;object-fit:cover}
.def{background:var(--tint);border-left:4px solid var(--p);border-radius:12px;padding:22px 26px;margin:6px 0 24px}
.def p{margin:0;font-size:18px!important}
@media(max-width:991.98px){.intro{grid-template-columns:1fr;gap:36px}.intro h2{font-size:32px}.intro .tx p{font-size:18px}.imgw{aspect-ratio:16/10;border-radius:20px}}
@media(max-width:575.98px){.intro h2{font-size:28px}}
</style>
<section class="sec">
 <div class="ctn intro">
  <div class="tx">
   <h2>What is Hospital Signage and Why Does Every Hospital Need It?</h2>
   <div class="def"><p><strong>Hospital signage</strong> is the planned system of sign boards inside and outside a healthcare facility. It identifies the hospital, guides patients and visitors to departments, labels rooms and equipment, and displays the safety and statutory information required by NABH, the National Building Code and AERB.</p></div>
   <p>A hospital is one of the hardest buildings to find your way around. Patients arrive unwell, families arrive anxious, and both have to choose between OPD, diagnostics, wards, pharmacy and billing, often across several floors and blocks. When the sign boards are unclear, they stop and ask. Your front desk, nurses and security staff end up giving directions all day.</p>
   <p>Well-planned hospital signage solves this. It cuts the time patients spend lost, reduces missed appointments, keeps people safe in an emergency and makes your hospital feel calm and professional from the first glance. It is also one of the first things an NABH assessor checks.</p>
  </div>
  <div class="imgw"><img src="https://brandsignages.com/frontend/Images/hs-02.webp" alt="Healthcare and hospital signages inside a hospital corridor" loading="lazy" width="760" height="620"></div>
 </div>
</section>

<!-- WHY / BENEFITS -->
<style>
.why{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:24px}
.wc{background:#fff;border:1px solid #f0f0f5;border-radius:20px;padding:32px 34px;transition:var(--tr)}
.wc:hover{border-color:rgba(228,61,18,.3);transform:translateY(-4px);box-shadow:0 12px 30px rgba(0,0,0,.06)}
.wc svg{width:46px;height:46px;stroke:var(--p);fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;margin-bottom:16px}
.wc h3{font-size:22px;font-weight:600;color:var(--p);margin-bottom:10px;line-height:1.3}
.wc p{font-size:18px;color:var(--txt);margin:0}
@media(max-width:991.98px){.why{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:640px){.why{grid-template-columns:1fr;gap:16px}.wc{padding:22px 22px 24px;display:grid;grid-template-columns:40px 1fr;column-gap:14px}.wc svg{width:36px;height:36px;margin:0;grid-row:span 2}.wc h3{font-size:20px;margin-bottom:6px}.wc p{font-size:16.5px}}
</style>
<section class="sec g">
 <div class="ctn">
  <h2 class="tt">Benefits of Hospital Signage for Patients, Staff and Management</h2>
  <p class="sub">Good signage pays for itself in staff time, patient satisfaction and audit readiness. These are the six outcomes hospitals see once a planned sign system is in place.</p>
  <div class="why" id="why"><div class="wc"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-7-10a4 4 0 017-2.6A4 4 0 0119 10c0 5.6-7 10-7 10z"></path></svg><h3>Lower patient anxiety</h3><p>Clear directions remove the fear of getting lost, so patients reach their appointments calmer and on time.</p></div><div class="wc"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg><h3>Hours of staff time saved</h3><p>When signs answer the "where is…?" questions, nurses and front-desk staff can spend that time on patient care.</p></div><div class="wc"><svg viewBox="0 0 24 24"><path d="M12 3l7 3v6c0 4.5-3 7.7-7 9-4-1.3-7-4.5-7-9V6z"></path><path d="M9 12l2 2 4-4"></path></svg><h3>Safety in emergencies</h3><p>Illuminated exit routes, fire equipment signs and assembly points guide everyone out quickly when it matters most.</p></div><div class="wc"><svg viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="2"></circle><path d="M12 7v7M8 10h8M12 14l-3 7M12 14l3 7"></path></svg><h3>Access for every patient</h3><p>High-contrast text, pictograms, Braille and signs in regional languages work for elderly, disabled and non-English-speaking patients.</p></div><div class="wc"><svg viewBox="0 0 24 24"><path d="M12 3l2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1L3.2 9.5l6.1-.9z"></path></svg><h3>A trusted, premium brand</h3><p>Consistent, well-made signs tell patients that the hospital pays attention to detail, before they meet a single doctor.</p></div><div class="wc"><svg viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="2"></rect><path d="M8 12l3 3 5-6"></path></svg><h3>NABH audit readiness</h3><p>Statutory displays and sign postings mapped to NABH, NBC and AERB requirements mean fewer findings at assessment.</p></div></div>
 </div>
</section>

<!-- TYPES -->
<style>
.cards{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:26px}
.fc{background:var(--card);border:1px solid #e1e1e166;border-radius:15px;overflow:hidden;display:flex;flex-direction:column;transition:var(--tr)}
.fc:hover{transform:translateY(-6px);box-shadow:0 18px 40px rgba(0,0,0,.08);border-color:rgba(228,61,18,.3)}
.fc .im{aspect-ratio:16/9;overflow:hidden}.fc .im img{width:100%;height:100%;object-fit:cover;transition:transform .6s}
.fc:hover .im img{transform:scale(1.04)}
.fc .bd{padding:24px 24px 0;flex:1;display:flex;flex-direction:column}
.fc h3{font-size:24px;font-weight:600;color:var(--p);margin-bottom:14px;line-height:1.25}
.fc p{font-size:18px;color:var(--txt);margin-bottom:12px}
.fc ul{margin:0 0 18px;padding-left:20px;font-size:16.5px;color:var(--txt)}
.fc li{margin:4px 0}
.fc .lk{margin-top:auto;margin-bottom:24px;color:var(--p);text-decoration:none;font-size:17px;font-weight:700;display:inline-flex;gap:8px}
.fc .lk:hover{color:var(--pd)}
@media(max-width:991.98px){.cards{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:640px){.cards{grid-template-columns:1fr}}
</style>
<section class="sec" id="types">
 <div class="ctn">
  <h2 class="tt">Types of Hospital Signage</h2>
  <p class="sub">Hospital quality teams group signs into four families: information, direction, statutory and identification. Branding and digital signage complete the system. Your hospital needs all six, designed in one style so that fonts, colours and symbols stay the same from the gate to the ward.</p>
  <div class="cards" id="tcards"><article class="fc"><div class="im"><img src="https://brandsignages.com/frontend/Images/hs-crsl-1.webp" alt="Directional and Wayfinding Signages for hospitals" loading="lazy" width="600" height="450"></div><div class="bd"><h3>Directional and Wayfinding Signages</h3><p>Guide patients and visitors through complex buildings at every junction, reducing confusion and the need to ask for help.</p><ul><li>Overhead and projecting corridor signs</li><li>Colour-coded block and floor directories</li><li>Vinyl floor wayfinding lines</li></ul><a class="lk" href="https://brandsignages.com/contact-us">Contact Us <span>→</span></a></div></article><article class="fc"><div class="im"><img src="https://brandsignages.com/frontend/Images/hs-crsl-2.webp" alt="Informational and Educational Signage for hospitals" loading="lazy" width="600" height="450"></div><div class="bd"><h3>Informational and Educational Signage</h3><p>Explain services, timings, policies, patient rights and health topics clearly so patients know what to expect.</p><ul><li>Scope of services and list of doctors</li><li>Visiting hours and visitor policy</li><li>Hand hygiene and health awareness boards</li></ul><a class="lk" href="https://brandsignages.com/contact-us">Contact Us <span>→</span></a></div></article><article class="fc"><div class="im"><img src="https://brandsignages.com/frontend/Images/hs-crsl-3.webp" alt="Safety and Compliance Signages for hospitals" loading="lazy" width="600" height="450"></div><div class="bd"><h3>Safety and Compliance Signages</h3><p>Communicate emergency exits, safety protocols and regulatory information. These are required by law and checked in every audit.</p><ul><li>NBC fire exit and assembly point signs</li><li>AERB radiation caution and PC-PNDT notices</li><li>Biomedical waste and electrical danger signs</li></ul><a class="lk" href="https://brandsignages.com/contact-us">Contact Us <span>→</span></a></div></article><article class="fc"><div class="im"><img src="https://brandsignages.com/frontend/Images/hs-crsl-4.webp" alt="Identification Signages for hospitals" loading="lazy" width="600" height="450"></div><div class="bd"><h3>Identification Signages</h3><p>Name every department, ward, room, desk and utility so patients can confirm they have reached the right place.</p><ul><li>Department and ward name boards</li><li>Room plates with slide-in doctor names</li><li>Toilets, drinking water and nurse stations</li></ul><a class="lk" href="https://brandsignages.com/contact-us">Contact Us <span>→</span></a></div></article><article class="fc"><div class="im"><img src="https://brandsignages.com/frontend/Images/hs-crsl-5.webp" alt="Digital Signages for hospitals" loading="lazy" width="600" height="450"></div><div class="bd"><h3>Digital Signages</h3><p>Real-time screens for queues, OPD schedules, hospital news and health content that you can update remotely.</p><ul><li>Token and queue management displays</li><li>Doctor availability boards</li><li>Health tips and announcements</li></ul><a class="lk" href="https://brandsignages.com/contact-us">Contact Us <span>→</span></a></div></article><article class="fc"><div class="im"><img src="https://brandsignages.com/frontend/Images/hs-crsl-6.webp" alt="Branding Signages for hospitals" loading="lazy" width="600" height="450"></div><div class="bd"><h3>Branding Signages</h3><p>Carry your hospital logo and colours through the building with department names and room labels in one brand style.</p><ul><li>Reception backdrop and 3D logo walls</li><li>Lobby feature and donor walls</li><li>Branded department signs</li></ul><a class="lk" href="https://brandsignages.com/contact-us">Contact Us <span>→</span></a></div></article></div>
 </div>
</section>

<!-- JOURNEY -->
<style>
.jr{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(8,minmax(0,1fr));position:relative}
.jr::before{content:"";position:absolute;top:31px;left:6%;right:6%;height:2px;background:repeating-linear-gradient(90deg,rgba(255,255,255,.45) 0 10px,transparent 10px 18px)}
.jr li{text-align:center;padding:0 8px;position:relative}
.jr .dt{width:64px;height:64px;margin:0 auto 16px;border-radius:50%;background:var(--dark2);border:2px solid rgba(255,255,255,.35);display:grid;place-items:center;position:relative;z-index:1}
.jr .dt svg{width:28px;height:28px;stroke:#fff;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
.jr li.hot .dt{background:var(--p);border-color:var(--p)}
.jr h3{font-size:18px;font-weight:600;color:#fff;margin-bottom:6px}
.jr p{font-size:15px;color:rgba(255,255,255,.7);line-height:1.45;margin:0}
.jnote{text-align:center;margin-top:40px;font-size:16px;color:rgba(255,255,255,.7)}
.jnote b{color:#fff}.jnote i{display:inline-block;width:12px;height:12px;border-radius:50%;background:var(--p);margin-right:6px;vertical-align:middle}
@media(max-width:1100px){.jr{grid-template-columns:1fr;gap:18px;max-width:640px;margin:0 auto}.jr::before{top:0;bottom:0;left:31px;right:auto;width:2px;height:auto;background:repeating-linear-gradient(180deg,rgba(255,255,255,.45) 0 10px,transparent 10px 18px)}.jr li{display:grid;grid-template-columns:64px 1fr;gap:18px;text-align:left;align-items:center;padding:0}.jr .dt{margin:0}}
</style>
<section class="sec d" id="journey">
 <div class="ctn">
  <h2 class="tt">Where to Use Sign Boards in a Hospital: The Patient Journey</h2>
  <p class="sub">Wayfinding breaks down at decision points, the places where a patient has to choose a direction. Here are the eight decision points in a typical multi-speciality hospital in India and the sign board each one needs.</p>
  <ol class="jr" id="jr"><li class=""><div class="dt"><svg viewBox="0 0 24 24"><path d="M3 13l2-6h14l2 6v5H3z"></path><circle cx="7.5" cy="18" r="1.5"></circle><circle cx="16.5" cy="18" r="1.5"></circle></svg></div><div><h3>Road and parking</h3><p>Facade name board, pylon sign, parking and ambulance bays</p></div></li><li class=""><div class="dt"><svg viewBox="0 0 24 24"><path d="M3 21V8l9-5 9 5v13"></path><path d="M9 21v-7h6v7"></path></svg></div><div><h3>Main entrance</h3><p>Illuminated name board, 24×7 Emergency, entry and exit</p></div></li><li class=""><div class="dt"><svg viewBox="0 0 24 24"><path d="M3 11h18v4H3zM5 15v6M19 15v6"></path><circle cx="12" cy="6" r="2.5"></circle></svg></div><div><h3>Lobby and reception</h3><p>Directory, registration, insurance and billing desks</p></div></li><li class="hot"><div class="dt"><svg viewBox="0 0 24 24"><path d="M4 12h14M13 6l6 6-6 6"></path></svg></div><div><h3>First junction</h3><p>Colour-coded directional signs and floor lines</p></div></li><li class=""><div class="dt"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="12" rx="2"></rect><path d="M8 20h8M12 16v4"></path></svg></div><div><h3>OPD and diagnostics</h3><p>Room plates, AERB X-ray caution, PC-PNDT notice</p></div></li><li class="hot"><div class="dt"><svg viewBox="0 0 24 24"><rect x="5" y="3" width="14" height="18" rx="1"></rect><path d="M9 9l3-3 3 3M9 15l3 3 3-3"></path></svg></div><div><h3>Lifts and stairs</h3><p>Floor directories, "Do not use lift in fire", Braille</p></div></li><li class=""><div class="dt"><svg viewBox="0 0 24 24"><path d="M3 18V7M3 14h18v4M21 14v-3a3 3 0 00-3-3h-7v6"></path><circle cx="7" cy="11" r="2"></circle></svg></div><div><h3>Wards, ICU and OT</h3><p>Restricted entry, nurse station, isolation, bed numbers</p></div></li><li class=""><div class="dt"><svg viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="2"></rect><path d="M8 8h8M8 12h8M8 16h5"></path></svg></div><div><h3>Pharmacy and exit</h3><p>Pharmacy, billing, feedback board, fire exit</p></div></li></ol>
  <p class="jnote"><i></i><b>Highlighted points</b> are where patients most often get lost, so they need the clearest signs.</p>
 </div>
</section>

<!-- DESIGNS GALLERY -->
<style>
.gal{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:18px}
.gi{border-radius:15px;overflow:hidden;background:var(--card);border:1px solid #e1e1e166;transition:var(--tr)}
.gi:hover{transform:translateY(-4px);box-shadow:0 14px 32px rgba(0,0,0,.08)}
.gi img{aspect-ratio:4/3;object-fit:cover;width:100%}
.gi div{padding:12px 14px 16px}
.gi h3{font-size:17px;font-weight:600;color:var(--ink);margin-bottom:4px}
.gi p{font-size:14.5px;color:var(--mute);margin:0;line-height:1.5}
.gal .wide{grid-column:auto}.gal .wide img{aspect-ratio:4/3}
@media(max-width:991.98px){.gal{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(max-width:640px){.gal{grid-template-columns:1fr;gap:16px}.gi img{aspect-ratio:16/9}.gi div{padding:16px 18px 18px}.gi h3{font-size:20px}.gi p{font-size:16px}}

</style>
<section class="sec g" id="designs">
 <div class="ctn">
  <h2 class="tt">Hospital Sign Board Designs We Make</h2>
  <p class="sub">Every sign board for hospitals that we make is custom-built to your brand, building and compliance needs. A few of the formats hospitals and clinics order most often:</p>
  <div class="gal" id="gal"><figure class="gi wide" style="margin:0"><img src="https://brandsignages.com/frontend/Images/hs-03.webp" alt="Hospital name board for hospitals" loading="lazy" width="600" height="600"><div><h3>Hospital name board</h3><p>LED 3D letters on ACP facade</p></div></figure><figure class="gi " style="margin:0"><img src="https://brandsignages.com/frontend/Images/hs-4.webp" alt="Clinic and dental sign board for hospitals" loading="lazy" width="600" height="600"><div><h3>Clinic and dental sign board</h3><p>Bold, illuminated clinic signboards</p></div></figure><figure class="gi " style="margin:0"><img src="https://brandsignages.com/frontend/Images/hs-crsl-4.webp" alt="Room and ward plates for hospitals" loading="lazy" width="600" height="600"><div><h3>Room and ward plates</h3><p>Modular, with slide-in names</p></div></figure><figure class="gi " style="margin:0"><img src="https://brandsignages.com/frontend/Images/hs-crsl-1.webp" alt="Directional sign boards for hospitals" loading="lazy" width="600" height="600"><div><h3>Directional sign boards</h3><p>Overhead, projecting and wall-mounted</p></div></figure><figure class="gi " style="margin:0"><img src="https://brandsignages.com/frontend/Images/hs-crsl-3.webp" alt="Fire and safety signs for hospitals" loading="lazy" width="600" height="600"><div><h3>Fire and safety signs</h3><p>NBC-compliant, glow-in-the-dark</p></div></figure><figure class="gi " style="margin:0"><img src="https://brandsignages.com/frontend/Images/hs-3.webp" alt="Hospital LED screens for hospitals" loading="lazy" width="600" height="600"><div><h3>Hospital LED screens</h3><p>Queue, schedule and info displays</p></div></figure><figure class="gi " style="margin:0"><img src="https://brandsignages.com/frontend/Images/hs-5.webp" alt="Touchscreen kiosks for hospitals" loading="lazy" width="600" height="600"><div><h3>Touchscreen kiosks</h3><p>Interactive wayfinding and check-in</p></div></figure><figure class="gi wide" style="margin:0"><img src="https://brandsignages.com/frontend/Images/hs-6.webp" alt="Lobby video walls for hospitals" loading="lazy" width="600" height="600"><div><h3>Lobby video walls</h3><p>Large-format lobby displays</p></div></figure><figure class="gi " style="margin:0"><img src="https://brandsignages.com/frontend/Images/hs-crsl-6.webp" alt="Reception logo walls for hospitals" loading="lazy" width="600" height="600"><div><h3>Reception logo walls</h3><p>3D acrylic and steel branding</p></div></figure><figure class="gi " style="margin:0"><img src="https://brandsignages.com/frontend/Images/hs-crsl-2.webp" alt="Information boards for hospitals" loading="lazy" width="600" height="600"><div><h3>Information boards</h3><p>Services, doctors, visiting hours</p></div></figure></div>
  <p style="text-align:center;margin:44px 0 0"><a class="hbtn" href="https://brandsignages.com/contact-us">Request Designs &amp; Quote <span class="ar">→</span></a></p>
 </div>
</section>

<!-- SPECS -->
<style>
.spec{width:100%;border-collapse:separate;border-spacing:0;font-size:17px;border:1px solid var(--line);border-radius:15px;overflow:hidden}
.spec th{background:var(--dark2);color:#fff;text-align:left;padding:16px 18px;font-family:var(--h);font-weight:600;font-size:18px}
.spec td{padding:16px 18px;border-top:1px solid var(--line);vertical-align:top;color:var(--txt)}
.spec tr:nth-child(even) td{background:var(--card)}
.spec td:first-child{font-weight:700;color:var(--ink);white-space:nowrap}
.note{font-size:15px;color:var(--mute);text-align:center;margin-top:18px}
@media(max-width:991.98px){.spec{font-size:15.5px}.stack thead{display:none}.stack tr{display:grid;padding:12px 16px;border-top:1px solid var(--line)}.stack tr:first-child{border-top:0}.stack td{display:flow-root;border:0;padding:3px 0;padding-inline-start:8.5em;background:none!important;white-space:normal!important}.stack td::before{content:attr(data-l);float:inline-start;width:8em;margin-inline-start:-8.5em;font-weight:700;color:var(--mute);font-size:14px}}
</style>
<section class="sec" id="specs">
 <div class="ctn">
  <h2 class="tt">Hospital Sign Board Specifications: Sizes, Materials &amp; Mounting</h2>
  <p class="sub">Common sizes and builds for each kind of hospital sign board. Every size, colour and finish can be customised to your building.</p>
  <table class="spec stack">
   <thead><tr><th>Sign board</th><th>Common sizes</th><th>Material</th><th>Mounting</th><th>Finish / lighting</th></tr></thead>
   <tbody id="spec"><tr><td data-l="Sign board">Hospital name board</td><td data-l="Common sizes">6×2 ft to 40×6 ft; custom to facade</td><td data-l="Material">ACP base with acrylic or SS 304 3D letters</td><td data-l="Mounting">Facade frame, rooftop structure</td><td data-l="Finish / lighting">LED backlit or front-lit, 3D glow letters</td></tr><tr><td data-l="Sign board">Pylon / totem sign</td><td data-l="Common sizes">5 to 12 ft height</td><td data-l="Material">MS frame with ACP cladding</td><td data-l="Mounting">Ground foundation</td><td data-l="Finish / lighting">LED-lit panels, double-sided</td></tr><tr><td data-l="Sign board">Directional sign</td><td data-l="Common sizes">24×6 in to 48×12 in</td><td data-l="Material">Acrylic, aluminium modular</td><td data-l="Mounting">Wall, overhead suspended, projecting (flag)</td><td data-l="Finish / lighting">UV print, vinyl, optional edge-lit</td></tr><tr><td data-l="Sign board">Department board</td><td data-l="Common sizes">18×6 in to 36×9 in</td><td data-l="Material">Acrylic 5–8 mm, aluminium</td><td data-l="Mounting">Wall studs, overhead chain</td><td data-l="Finish / lighting">UV print, 3D lettering</td></tr><tr><td data-l="Sign board">Room / door plate</td><td data-l="Common sizes">8×3 in to 12×4 in</td><td data-l="Material">Acrylic 3–5 mm, modular aluminium</td><td data-l="Mounting">Studs, double-sided tape</td><td data-l="Finish / lighting">Slide-in insert, Braille option</td></tr><tr><td data-l="Sign board">Statutory / NABH sign</td><td data-l="Common sizes">12×8 in to 24×18 in</td><td data-l="Material">Acrylic, sunboard, photoluminescent film</td><td data-l="Mounting">Studs, double-sided tape</td><td data-l="Finish / lighting">Bilingual print, glow-in-the-dark exits</td></tr><tr><td data-l="Sign board">Floor graphics</td><td data-l="Common sizes">Custom runs</td><td data-l="Material">Anti-skid laminated vinyl</td><td data-l="Mounting">Direct to floor</td><td data-l="Finish / lighting">Matte, cleanable</td></tr><tr><td data-l="Sign board">Digital display</td><td data-l="Common sizes">32 to 98 in screens; video walls</td><td data-l="Material">Commercial LCD / LED panels</td><td data-l="Mounting">Wall, floor stand, ceiling</td><td data-l="Finish / lighting">24×7 rated, CMS controlled</td></tr></tbody>
  </table>
  <p class="note">Sizes are typical starting points, not limits. Final sizes are set from viewing distance (see the size guide below) and the wall or ceiling space on site.</p>
 </div>
</section>

<!-- NABH -->
<style>
.nb{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,2fr);gap:40px;align-items:start}
.ring{position:sticky;top:100px;background:var(--dark2);color:#fff;border-radius:20px;padding:32px}
.ring svg{width:100%;max-width:230px;display:block;margin:0 auto 20px}
.ring p{color:rgba(255,255,255,.75);font-size:16px;margin:0}
.ring ul{list-style:none;padding:0;margin:18px 0 0;display:grid;gap:7px;font-size:15px;color:rgba(255,255,255,.85)}
.nt{width:100%;border-collapse:separate;border-spacing:0;font-size:16.5px;border:1px solid var(--line);border-radius:15px;overflow:hidden}
.nt th{background:var(--p);color:#fff;text-align:left;padding:14px 16px;font-family:var(--h);font-weight:600}
.nt td{padding:14px 16px;border-top:1px solid var(--line);vertical-align:top;color:var(--txt)}
.nt tr:nth-child(even) td{background:var(--card)}
.code{display:inline-block;background:var(--tint);color:var(--pd);font-weight:700;padding:2px 9px;border-radius:6px;white-space:nowrap}
.src{font-size:14.5px;color:var(--mute);margin-top:16px}
@media(max-width:991.98px){.nb{grid-template-columns:1fr}.ring{position:static}}
@media(max-width:767.98px){.nt{font-size:15.5px}}
</style>
<section class="sec g" id="nabh">
 <div class="ctn">
  <h2 class="tt">NABH Signage Checklist for Hospitals</h2>
  <p class="sub">Signage comes up again and again in an NABH assessment. These are the objective elements that need a sign or display, what the assessor looks for, and the sign board we supply for each. Use it as your pre-audit walk-round list.</p>
  <div class="nb">
   <aside class="ring">
    <svg viewBox="0 0 200 200" role="img" aria-label="13 NABH objective elements across 6 chapters need signage">
     <circle cx="100" cy="100" r="80" fill="none" stroke="rgba(255,255,255,.1)" stroke-width="22"></circle>
     <g id="arcs"><circle cx="100" cy="100" r="80" fill="none" stroke="#E43D12" stroke-width="22" stroke-dasharray="112.99726720946929 502.6548245743669" transform="rotate(-90 100 100)"></circle><circle cx="100" cy="100" r="80" fill="none" stroke="#f7a184" stroke-width="22" stroke-dasharray="74.33151147297953 502.6548245743669" transform="rotate(-6.92307692307692 100 100)"></circle><circle cx="100" cy="100" r="80" fill="none" stroke="#ffd2c3" stroke-width="22" stroke-dasharray="35.665755736489764 502.6548245743669" transform="rotate(48.46153846153847 100 100)"></circle><circle cx="100" cy="100" r="80" fill="none" stroke="#ffffff" stroke-width="22" stroke-dasharray="74.33151147297953 502.6548245743669" transform="rotate(76.15384615384616 100 100)"></circle><circle cx="100" cy="100" r="80" fill="none" stroke="#8c8c99" stroke-width="22" stroke-dasharray="35.665755736489764 502.6548245743669" transform="rotate(131.53846153846155 100 100)"></circle><circle cx="100" cy="100" r="80" fill="none" stroke="#f54a1e" stroke-width="22" stroke-dasharray="151.66302294595906 502.6548245743669" transform="rotate(159.23076923076923 100 100)"></circle></g>
     <text x="100" y="100" text-anchor="middle" fill="#fff" font-size="50" font-weight="700" font-family="Lora,Georgia,serif">13</text>
     <text x="100" y="126" text-anchor="middle" fill="rgba(255,255,255,.7)" font-size="13" font-family="Roboto,sans-serif">NABH elements</text>
    </svg>
    <p><strong style="color:#fff">13 objective elements across 6 NABH chapters</strong> need a sign or display. Fire-exit signs must also follow the National Building Code and radiation signs must follow AERB norms, so one missing board can lead to findings under more than one standard.</p>
    <ul id="legend"><li style="display:flex;gap:9px;align-items:center"><i style="width:12px;height:12px;border-radius:3px;background:#E43D12;flex:none"></i>AAC: Access, assessment and continuity of care (3)</li><li style="display:flex;gap:9px;align-items:center"><i style="width:12px;height:12px;border-radius:3px;background:#f7a184;flex:none"></i>COP: Care of patients (2)</li><li style="display:flex;gap:9px;align-items:center"><i style="width:12px;height:12px;border-radius:3px;background:#ffd2c3;flex:none"></i>PRE: Patient rights and education (1)</li><li style="display:flex;gap:9px;align-items:center"><i style="width:12px;height:12px;border-radius:3px;background:#ffffff;flex:none"></i>HIC: Hospital infection control (2)</li><li style="display:flex;gap:9px;align-items:center"><i style="width:12px;height:12px;border-radius:3px;background:#8c8c99;flex:none"></i>ROM: Responsibilities of management (1)</li><li style="display:flex;gap:9px;align-items:center"><i style="width:12px;height:12px;border-radius:3px;background:#f54a1e;flex:none"></i>FMS: Facility management and safety (4)</li></ul>
   </aside>
   <div>
    <table class="nt stack"><thead><tr><th>Standard</th><th>What must be displayed</th><th>Sign board we supply</th></tr></thead><tbody id="nbody"><tr><td data-l="Standard"><span class="code">AAC.1c</span></td><td data-l="What must be displayed">Defined healthcare services prominently displayed</td><td data-l="Sign board we supply">Scope of services board at entrance and lobby</td></tr><tr><td data-l="Standard"><span class="code">AAC.11h</span></td><td data-l="What must be displayed">Imaging signage displayed in all appropriate locations</td><td data-l="Sign board we supply">Radiation caution signs, AERB licence frame, pregnancy warning</td></tr><tr><td data-l="Standard"><span class="code">AAC.9a</span></td><td data-l="What must be displayed">Imaging services comply with legal requirements</td><td data-l="Sign board we supply">PC-PNDT notice and licence display</td></tr><tr><td data-l="Standard"><span class="code">COP.11b</span></td><td data-l="What must be displayed">Whether high-risk obstetric cases are handled</td><td data-l="Sign board we supply">Obstetrics scope board</td></tr><tr><td data-l="Standard"><span class="code">COP.12b</span></td><td data-l="What must be displayed">Scope of paediatric services displayed</td><td data-l="Sign board we supply">Paediatric services board</td></tr><tr><td data-l="Standard"><span class="code">PRE.1a</span></td><td data-l="What must be displayed">Patient and family rights and responsibilities displayed</td><td data-l="Sign board we supply">Bilingual patient rights boards in OPD and wards</td></tr><tr><td data-l="Standard"><span class="code">HIC.2c</span></td><td data-l="What must be displayed">Hand-hygiene guidelines followed</td><td data-l="Sign board we supply">Hand-wash technique sign at every wash area</td></tr><tr><td data-l="Standard"><span class="code">HIC.5c</span></td><td data-l="What must be displayed">Isolation and barrier nursing facilities available</td><td data-l="Sign board we supply">Isolation room and restricted-entry signs</td></tr><tr><td data-l="Standard"><span class="code">ROM.4a</span></td><td data-l="What must be displayed">Vision, mission and values made public</td><td data-l="Sign board we supply">Vision and mission display in the lobby</td></tr><tr><td data-l="Standard"><span class="code">FMS.2c</span></td><td data-l="What must be displayed">Internal and external sign postings in a language patients understand</td><td data-l="Sign board we supply">Complete bilingual wayfinding and fire safety system</td></tr><tr><td data-l="Standard"><span class="code">FMS.5a</span></td><td data-l="What must be displayed">Safe handling of medical gases</td><td data-l="Sign board we supply">Full, empty and in-use cylinder signs, manifold signs</td></tr><tr><td data-l="Standard"><span class="code">FMS.6a</span></td><td data-l="What must be displayed">Fire and non-fire emergency detection and containment</td><td data-l="Sign board we supply">Fire equipment signs, "Do not use lift in fire"</td></tr><tr><td data-l="Standard"><span class="code">FMS.6b</span></td><td data-l="What must be displayed">Safe-exit plan; fire exit signs as per NBC</td><td data-l="Sign board we supply">Illuminated or glow-in-the-dark exit signs, evacuation maps</td></tr></tbody></table>
    <p class="src">Standards as summarised in the CAHO (Consortium of Accredited Healthcare Organizations) guide <a href="https://www.caho.in/files/SIGNAGE%20AND%20DISPLAY%20IN%20HOSPITALS%20.pdf" target="_blank" rel="nofollow noopener noreferrer">Signage and Display in Hospitals</a>. Clause numbers change between NABH editions, so always check against the edition your hospital is being assessed on.</p>
   </div>
  </div>
 </div>
</section>

<!-- ZONES -->
<style>
.zt{display:flex;flex-wrap:wrap;justify-content:center;gap:12px;margin-bottom:28px}
.zt button{min-height:48px;padding:10px 26px;border-radius:8px;border:1.5px solid var(--line);background:#fff;color:var(--ink);font-family:var(--b);font-size:17px;cursor:pointer;transition:var(--tr)}
.zt button[aria-selected=true]{background:var(--p);border-color:var(--p);color:#fff;box-shadow:0 8px 24px rgba(228,61,18,.3)}
.zp{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.7fr);gap:36px;background:var(--card);border:1px solid var(--line);border-radius:28px;padding:clamp(24px,3vw,42px)}
.zp h3{font-size:28px;font-weight:600;color:var(--p);margin-bottom:10px}
.zp .who{font-size:18px;color:var(--txt)}
.zb{height:12px;background:var(--tint);border-radius:9px;overflow:hidden;margin:8px 0 6px}.zb i{display:block;height:100%;background:var(--p);border-radius:9px}
.zl{list-style:none;padding:0;margin:0;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:4px 22px}
.zl li{padding:9px 0 9px 32px;border-bottom:1px dashed #d9d9e0;position:relative;font-size:16.5px}
.zl li::before{content:"";position:absolute;left:0;top:12px;width:19px;height:19px;border-radius:5px;border:2px solid #b9b9c4;background:#fff}
.zl li.cr::before{border-color:var(--p);background:var(--tint)}
@media(max-width:860px){.zp{grid-template-columns:1fr}.zl{grid-template-columns:1fr}}
</style>
<section class="sec" id="zones">
 <div class="ctn">
  <h2 class="tt">Hospital Signage Planner: Signs Needed in Each Zone</h2>
  <p class="sub">Hospital planners divide a facility into four zones, each with different users and different signs. Choose a zone to see the sign schedule we start from. We then adjust it to your floor plans.</p>
  <div class="zt" role="tablist" id="zt"><button role="tab" aria-selected="true" data-i="0">Public zone</button><button role="tab" aria-selected="false" data-i="1">Patient zone</button><button role="tab" aria-selected="false" data-i="2">Staff zone</button><button role="tab" aria-selected="false" data-i="3">Utility zone</button></div>
  <div class="zp" role="tabpanel" id="zp" aria-live="polite"><div><h3>Public zone</h3><p class="who">Patients, families and visitors, often anxious and visiting for the first time.</p><p style="margin:22px 0 0;font-weight:500;font-size:15px">Signage density</p><div class="zb"><i style="width:90%"></i></div><p style="font-size:15px;color:var(--mute)">14 sign types in a typical schedule</p><p style="font-size:15px;color:var(--mute);margin-top:18px">Orange boxes are statutory or safety-critical signs.</p></div><ul class="zl"><li class="">Hospital name board</li><li class="cr">Scope of services</li><li class="">Emergency services board</li><li class="">Visiting hours</li><li class="">List of doctors</li><li class="">Insurance empanelment list</li><li class="">Vision, mission and values</li><li class="">Patient feedback and complaints</li><li class="">Lobby directory and floor layout</li><li class="">Way to departments</li><li class="">Registration, billing and pharmacy</li><li class="">Toilets and drinking water</li><li class="">Canteen and café</li><li class="cr">Fire exit and assembly point</li></ul></div>
 </div>
</section>

<!-- SIZE -->
<style>
.calc{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.15fr);gap:44px;align-items:center}
.calc label{font-family:var(--h);font-size:22px;font-weight:600;display:block;margin-bottom:6px;color:#fff}
.calc input[type=range]{width:100%;accent-color:var(--p);height:44px}
.pre{display:flex;flex-wrap:wrap;gap:8px;margin:10px 0 22px}
.pre button{min-height:42px;border:1px solid rgba(255,255,255,.22);background:rgba(255,255,255,.06);color:#fff;border-radius:99px;padding:6px 16px;font-family:var(--b);font-size:15px;cursor:pointer}
.pre button:hover{background:var(--p);border-color:var(--p)}
.out{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
.out div{background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:15px;padding:18px 20px}
.out b{display:block;font-family:var(--h);font-size:40px;line-height:1.1;color:#fff}
.out div:first-child b{color:var(--ph)}
.out span{font-size:15px;color:rgba(255,255,255,.7)}
.stage{background:linear-gradient(#26262e,#1b1b21);border:1px solid rgba(255,255,255,.1);border-radius:28px;min-height:330px;padding:28px;display:flex;flex-direction:column;justify-content:flex-end;overflow:hidden}
.board{align-self:center;background:#fff;color:var(--ink);border-left:10px solid var(--p);border-radius:6px;padding:.35em .7em;font-family:var(--b);font-weight:700;white-space:nowrap;transition:font-size .25s}
.gr{margin-top:22px;border-top:2px solid rgba(255,255,255,.5);position:relative;height:40px;font-size:14px;color:rgba(255,255,255,.65)}
.gr svg{position:absolute;left:0;top:-40px;width:24px;height:40px}
.gr em{position:absolute;right:0;top:8px;font-style:normal}
.tip{font-size:15.5px;color:rgba(255,255,255,.7);margin-top:18px}
@media(max-width:900px){.calc{grid-template-columns:1fr}}
@media(max-width:480px){.out b{font-size:30px}.out div{padding:14px}.out span{font-size:14px}.stage{min-height:220px;padding:18px;border-radius:20px}.calc label{font-size:19px}.calc{gap:28px}}
</style>
<section class="sec d" id="size">
 <div class="ctn">
  <h2 class="tt">Hospital Sign Board Size Guide: How Big Should the Letters Be?</h2>
  <p class="sub">Text that is too small is the most common hospital signage mistake. We use the rule of 1 inch of letter height per 10 feet of viewing distance for comfortable reading, and treat 1 inch per 40 feet as the outer limit. Move the slider to the distance your sign will be read from.</p>
  <div class="calc">
   <div>
    <label for="dist">Viewing distance: <span id="dval">30 ft (9.1 m)</span></label>
    <input type="range" id="dist" min="5" max="300" step="5" value="30">
    <div class="pre" id="pre"><button data-v="5">Room door · 5 ft</button><button data-v="30">Corridor · 30 ft</button><button data-v="60">Lobby · 60 ft</button><button data-v="120">Gate pylon · 120 ft</button><button data-v="200">Road-facing board · 200 ft</button></div>
    <div class="out">
     <div><b id="rec">3.0″</b><span>Recommended letter height (<span id="recmm">76 mm</span>), readable at a glance</span></div>
     <div><b id="min">0.8″</b><span>Bare minimum (<span id="minmm">19 mm</span>), readable only when standing still</span></div>
    </div>
    <p class="tip">Add 15 to 25% for elderly patients, low light or signs read from a moving vehicle. For anything longer than two words, sentence case reads faster than ALL CAPS.</p>
   </div>
   <div class="stage" aria-hidden="true">
    <div class="board" id="board" style="font-size: 51.188px;">OPD · Block A →</div>
    <div class="gr"><svg viewBox="0 0 24 40"><circle cx="12" cy="5" r="4.5" fill="#fff"></circle><path d="M12 10v16M12 26l-6 13M12 26l6 13M4 17h16" stroke="#fff" stroke-width="3" stroke-linecap="round"></path></svg><em id="glab">viewer → sign: 30 ft</em></div>
   </div>
  </div>
 </div>
</section>

<!-- COLOUR -->
<style>
.cg{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:26px}
.cb{background:#fff;border:1px solid var(--line);border-radius:20px;padding:30px 32px}
.cb h3{font-size:24px;font-weight:600;color:var(--p);margin-bottom:12px}
.sw{display:grid;grid-template-columns:58px 1fr;gap:16px;align-items:center;padding:12px 0;border-bottom:1px solid var(--line)}
.sw:last-child{border:0}
.sw i{width:58px;height:58px;border-radius:12px;display:grid;place-items:center;color:#fff;font-style:normal;font-weight:700;font-size:13px}
.sw b{display:block;font-size:17px}.sw span{font-size:15.5px;color:var(--mute)}
@media(max-width:860px){.cg{grid-template-columns:1fr}.cb{padding:24px}}
</style>
<section class="sec g" id="colour">
 <div class="ctn">
  <h2 class="tt">Colour Coding in Hospital Signs: Fixed vs Flexible Colours</h2>
  <p class="sub">Some colours in a hospital are set by regulation and must never be reused for decoration. The rest of the palette is yours for branding and wayfinding. We design department colour codes around the fixed safety colours so they never clash.</p>
  <div class="cg">
   <div class="cb"><h3>Fixed: safety and statutory colours</h3><div id="safe"><div class="sw"><i style="background:#1a9e4b;">EXIT</i><div><b>Green: exit and safe condition</b><span>Fire exits, escape routes, first aid and assembly points (NBC, ISO 7010)</span></div></div><div class="sw"><i style="background:#d7262e;">FIRE</i><div><b>Red: fire equipment and prohibition</b><span>Extinguishers, hydrants, alarm points, no entry, no smoking</span></div></div><div class="sw"><i style="background:#f2c200;color:#1a1a1e">!</i><div><b>Yellow: warning and caution</b><span>Radiation, biohazard, high voltage, wet floor</span></div></div><div class="sw"><i style="background:#1b5fb8;">i</i><div><b>Blue: mandatory action</b><span>Wear PPE, wash hands, wear lead apron</span></div></div><div class="sw"><i style="background:linear-gradient(90deg,#f2c200 25%,#d7262e 25% 50%,#e3e6e6 50% 75%,#1b5fb8 75%);">BMW</i><div><b>Biomedical waste bins</b><span>Yellow, red, white (translucent) and blue under the BMW Rules, 2016</span></div></div></div></div>
   <div class="cb"><h3>Flexible: wayfinding colour coding</h3><div id="way"><div class="sw"><i style="background:#E43D12">A</i><div><b>Block A: OPD and consultation</b><span>Your primary brand colour on the busiest route</span></div></div><div class="sw"><i style="background:#6c4bb6">B</i><div><b>Block B: diagnostics and labs</b><span>Radiology, pathology, cardiology</span></div></div><div class="sw"><i style="background:#0f8a83">C</i><div><b>Block C: women and children</b><span>Obstetrics, paediatrics, NICU</span></div></div><div class="sw"><i style="background:#2b6cb0">D</i><div><b>Block D: inpatient wards</b><span>Wards, ICU (restricted), nurse stations</span></div></div></div><p style="font-size:14.5px;color:var(--mute);margin:14px 0 0">This is an example scheme. We build yours around your brand colours and block layout, with strong contrast between text and background.</p></div>
  </div>
 </div>
</section>

<!-- MATERIALS -->
<style>
.mt{display:grid}
.mr{display:grid;grid-template-columns:minmax(0,1.2fr) repeat(4,minmax(0,1fr));gap:20px;align-items:center;padding:18px 0;border-bottom:1px solid var(--line)}
.mr.h{font-family:var(--h);font-weight:600;font-size:17px;border-bottom:2px solid var(--ink);padding-top:0}
.mr b{display:block;font-size:18px}.mr small{display:block;color:var(--mute);font-size:15px;line-height:1.4}
.bar{height:10px;background:var(--tint);border-radius:9px;overflow:hidden}.bar i{display:block;height:100%;background:var(--p);border-radius:9px}
.bar.k i{background:var(--dark2)}
.ml{display:none;font-size:13px;color:var(--mute);margin-bottom:3px}
@media(max-width:820px){.mr{grid-template-columns:repeat(2,minmax(0,1fr))}.mr>div:first-child{grid-column:1/-1}.mr.h{display:none}.ml{display:block}}
</style>
<section class="sec" id="materials">
 <div class="ctn">
  <h2 class="tt">Best Materials for Hospital Sign Boards Compared</h2>
  <p class="sub">Hospital signs are wiped with disinfectant every day, knocked by trolleys and expected to last for years. This is how the materials we work with compare on what matters in a hospital, on a relative scale of 1 to 5 from our project experience.</p>
  <div class="mt" id="mt"><div class="mr h"><div>Material and best use</div><div>Durability</div><div>Easy to disinfect</div><div>Cost-efficiency</div><div>Easy to update</div></div><div class="mr"><div><b>Acrylic (cast, cut or printed)</b><small>Room plates, directories, information boards</small></div><div><span class="ml">Durability</span><div class="bar " role="img" aria-label="Durability: 4 out of 5"><i style="width:80%"></i></div></div><div><span class="ml">Easy to disinfect</span><div class="bar k" role="img" aria-label="Easy to disinfect: 5 out of 5"><i style="width:100%"></i></div></div><div><span class="ml">Cost-efficiency</span><div class="bar " role="img" aria-label="Cost-efficiency: 4 out of 5"><i style="width:80%"></i></div></div><div><span class="ml">Easy to update</span><div class="bar " role="img" aria-label="Easy to update: 3 out of 5"><i style="width:60%"></i></div></div></div><div class="mr"><div><b>Modular aluminium system</b><small>Corridor, ward and department signs with inserts</small></div><div><span class="ml">Durability</span><div class="bar " role="img" aria-label="Durability: 5 out of 5"><i style="width:100%"></i></div></div><div><span class="ml">Easy to disinfect</span><div class="bar k" role="img" aria-label="Easy to disinfect: 4 out of 5"><i style="width:80%"></i></div></div><div><span class="ml">Cost-efficiency</span><div class="bar " role="img" aria-label="Cost-efficiency: 3 out of 5"><i style="width:60%"></i></div></div><div><span class="ml">Easy to update</span><div class="bar " role="img" aria-label="Easy to update: 5 out of 5"><i style="width:100%"></i></div></div></div><div class="mr"><div><b>ACP with 3D LED acrylic letters</b><small>Exterior hospital name boards and facades</small></div><div><span class="ml">Durability</span><div class="bar " role="img" aria-label="Durability: 4 out of 5"><i style="width:80%"></i></div></div><div><span class="ml">Easy to disinfect</span><div class="bar k" role="img" aria-label="Easy to disinfect: 3 out of 5"><i style="width:60%"></i></div></div><div><span class="ml">Cost-efficiency</span><div class="bar " role="img" aria-label="Cost-efficiency: 3 out of 5"><i style="width:60%"></i></div></div><div><span class="ml">Easy to update</span><div class="bar " role="img" aria-label="Easy to update: 2 out of 5"><i style="width:40%"></i></div></div></div><div class="mr"><div><b>Stainless steel or brass</b><small>Premium lobby signs, donor walls, plaques</small></div><div><span class="ml">Durability</span><div class="bar " role="img" aria-label="Durability: 5 out of 5"><i style="width:100%"></i></div></div><div><span class="ml">Easy to disinfect</span><div class="bar k" role="img" aria-label="Easy to disinfect: 5 out of 5"><i style="width:100%"></i></div></div><div><span class="ml">Cost-efficiency</span><div class="bar " role="img" aria-label="Cost-efficiency: 2 out of 5"><i style="width:40%"></i></div></div><div><span class="ml">Easy to update</span><div class="bar " role="img" aria-label="Easy to update: 1 out of 5"><i style="width:20%"></i></div></div></div><div class="mr"><div><b>Photoluminescent (glow) film</b><small>Exit and stair signs that work in a power cut</small></div><div><span class="ml">Durability</span><div class="bar " role="img" aria-label="Durability: 3 out of 5"><i style="width:60%"></i></div></div><div><span class="ml">Easy to disinfect</span><div class="bar k" role="img" aria-label="Easy to disinfect: 4 out of 5"><i style="width:80%"></i></div></div><div><span class="ml">Cost-efficiency</span><div class="bar " role="img" aria-label="Cost-efficiency: 5 out of 5"><i style="width:100%"></i></div></div><div><span class="ml">Easy to update</span><div class="bar " role="img" aria-label="Easy to update: 2 out of 5"><i style="width:40%"></i></div></div></div><div class="mr"><div><b>Printed vinyl and floor graphics</b><small>Wayfinding lines, wall graphics, temporary notices</small></div><div><span class="ml">Durability</span><div class="bar " role="img" aria-label="Durability: 2 out of 5"><i style="width:40%"></i></div></div><div><span class="ml">Easy to disinfect</span><div class="bar k" role="img" aria-label="Easy to disinfect: 3 out of 5"><i style="width:60%"></i></div></div><div><span class="ml">Cost-efficiency</span><div class="bar " role="img" aria-label="Cost-efficiency: 5 out of 5"><i style="width:100%"></i></div></div><div><span class="ml">Easy to update</span><div class="bar " role="img" aria-label="Easy to update: 4 out of 5"><i style="width:80%"></i></div></div></div><div class="mr"><div><b>Digital LED and LCD displays</b><small>Queues, schedules, announcements</small></div><div><span class="ml">Durability</span><div class="bar " role="img" aria-label="Durability: 4 out of 5"><i style="width:80%"></i></div></div><div><span class="ml">Easy to disinfect</span><div class="bar k" role="img" aria-label="Easy to disinfect: 4 out of 5"><i style="width:80%"></i></div></div><div><span class="ml">Cost-efficiency</span><div class="bar " role="img" aria-label="Cost-efficiency: 1 out of 5"><i style="width:20%"></i></div></div><div><span class="ml">Easy to update</span><div class="bar " role="img" aria-label="Easy to update: 5 out of 5"><i style="width:100%"></i></div></div></div></div>
 </div>
</section>

<!-- EXTERIOR INTERIOR -->
<style>
.ei{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:28px}
.ec{background:var(--light);border:1px solid var(--line);border-radius:28px;overflow:hidden;transition:var(--tr)}
.ec:hover{transform:translateY(-8px);border-color:rgba(228,61,18,.35);box-shadow:0 20px 45px rgba(0,0,0,.08)}
.ec img{width:100%;aspect-ratio:2/1;object-fit:cover}
.ec div{padding:32px 34px 30px}
.ec h3{font-size:26px;font-weight:600;color:var(--p);margin-bottom:12px}
.ec p{font-size:18px;color:var(--txt)}
.ec ul{padding-left:20px;margin:0;font-size:17px;color:var(--txt)}.ec li{margin:6px 0}
@media(max-width:860px){.ei{grid-template-columns:1fr}.ec div{padding:24px}}
</style>
<section class="sec g" id="exterior">
 <div class="ctn">
  <h2 class="tt">Interior &amp; Exterior Hospital Signages</h2>
  <p class="sub">Your exterior board is how ambulances, cab drivers and first-time patients find you. Your interior signs are how they then reach the right doctor without asking three people on the way.</p>
  <div class="ei">
   <article class="ec"><img src="https://brandsignages.com/frontend/Images/hs-03.webp" alt="Exterior hospital name board and outdoor hospital signage" loading="lazy" width="800" height="500"><div>
    <h3>Exterior hospital signage</h3>
    <p>The first impression and the first point of navigation, built to handle monsoon rain, sun and dust.</p>
    <ul><li>Hospital name boards in LED-lit 3D acrylic or stainless steel letters</li><li>Facade and rooftop signs readable from the main road</li><li>Pylon and totem signs at the gate with Emergency and OPD directions</li><li>Illuminated 24×7 Emergency and ambulance entry signs</li><li>Parking, drop-off, entry, exit and fire assembly point signs</li></ul>
   </div></article>
   <article class="ec"><img src="https://brandsignages.com/frontend/Images/hs-crsl-1.webp" alt="Interior hospital wayfinding and department signs" loading="lazy" width="800" height="500"><div>
    <h3>Interior hospital signage</h3>
    <p>Calm, consistent and easy to clean, and modular, so it can change when doctors and departments move.</p>
    <ul><li>Lobby directories and floor guides at lifts and stairs</li><li>Overhead and projecting corridor signs visible above crowds</li><li>Department, ward and room plates with slide-in doctor name inserts</li><li>Braille and tactile signs at lifts, toilets and key rooms</li><li>Vinyl floor wayfinding lines for OPD, radiology and lab</li></ul>
   </div></article>
  </div>
 </div>
</section>

<!-- DIGITAL -->
<style>
.dg{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:22px}
.dc{background:#111116;border:1px solid rgba(255,255,255,.08);border-radius:15px;overflow:hidden;transition:var(--tr)}
.dc:hover{background:#181822;transform:translateY(-6px)}
.dc img{width:100%;aspect-ratio:16/10;object-fit:cover}
.dc div{padding:22px 22px 26px}
.dc h3{font-size:22px;font-weight:600;color:#fff;margin-bottom:8px}
.dc p{font-size:16.5px;color:rgba(255,255,255,.72);margin:0}
@media(max-width:1100px){.dg{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:560px){.dg{grid-template-columns:1fr}}
</style>
<section class="sec d" id="digital">
 <div class="ctn">
  <h2 class="tt">Digital Signage for Hospitals and Clinics</h2>
  <p class="sub">Static signs tell people where to go. Digital signs tell them what is happening now: token numbers, doctor availability, wait times and health messages. As a digital signage manufacturer, we build the displays ourselves and set up the content system they run on.</p>
  <div class="dg" id="dg"><article class="dc"><img src="https://brandsignages.com/frontend/Images/hs-3.webp" alt="Hospital Digital LED Screens for hospitals and clinics" loading="lazy" width="500" height="375"><div><h3>Hospital Digital LED Screens</h3><p>Screens in the lobby and OPD for wait times, doctor schedules, health tips and hospital news, so waiting feels shorter.</p></div></article><article class="dc"><img src="https://brandsignages.com/frontend/Images/hs-5.webp" alt="Touchscreen Kiosks for hospitals and clinics" loading="lazy" width="500" height="375"><div><h3>Touchscreen Kiosks</h3><p>Interactive wayfinding, doctor search and self check-in at lobbies and lift landings.</p></div></article><article class="dc"><img src="https://brandsignages.com/frontend/Images/hs-6.webp" alt="Video Walls for hospitals and clinics" loading="lazy" width="500" height="375"><div><h3>Video Walls</h3><p>Large-format displays for main lobbies and waiting halls that can show several feeds at once.</p></div></article><article class="dc"><img src="https://brandsignages.com/frontend/Images/hs-4.webp" alt="Dental Clinic Signboard for hospitals and clinics" loading="lazy" width="500" height="375"><div><h3>Dental Clinic Signboard</h3><p>Bold, illuminated signboards for clinics and dental practices, with rotating digital messages and offers.</p></div></article></div>
 </div>
</section>

<!-- HOSPITAL BRANDING -->
<style>
.hb2{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:56px;align-items:center;margin-bottom:64px}
.hb2 h3{font-size:30px;font-weight:600;color:#121214;line-height:1.22;margin-bottom:18px}
.hb2 p{font-size:19px;color:var(--txt)}
.tp{position:relative;aspect-ratio:1/1;max-width:480px;margin:0 auto;width:100%}
.tp .hub{position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);width:38%;aspect-ratio:1/1;border-radius:50%;background:var(--p);color:#fff;display:grid;place-items:center;text-align:center;font-family:var(--h);font-weight:600;font-size:clamp(15px,2vw,20px);line-height:1.2;padding:10px;box-shadow:0 14px 34px rgba(228,61,18,.35)}
.tp svg{position:absolute;inset:0;width:100%;height:100%}
.tp .nd{position:absolute;transform:translate(-50%,-50%);max-width:36%;text-align:center;line-height:1.25;background:#fff;border:1.5px solid rgba(228,61,18,.35);border-radius:99px;padding:8px 14px;font-size:clamp(12.5px,1.5vw,15px);box-shadow:0 6px 18px rgba(0,0,0,.06)}
.psy{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:22px;margin-bottom:64px}
.psy div{background:var(--light);border-radius:20px;padding:26px}
.psy b{display:block;font-family:var(--h);font-size:21px;font-weight:600;color:var(--p);margin-bottom:8px}
.psy p{font-size:16.5px;color:var(--txt);margin:0}
.tr2{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:0;border:1px solid var(--line);border-radius:20px;overflow:hidden}
.tr2 div{padding:24px 22px;border-right:1px solid var(--line)}.tr2 div:last-child{border:0}
.tr2 i{font-style:normal;font-size:13px;font-weight:500;color:var(--p);background:var(--tint);padding:3px 10px;border-radius:99px}
.tr2 h4{font-family:var(--h);font-size:19px;font-weight:600;margin:12px 0 6px}
.tr2 p{font-size:15.5px;color:var(--mute);margin:0}
.h3c{font-size:28px;font-weight:600;text-align:center;margin-bottom:26px;color:var(--ink)}
@media(max-width:991.98px){.hb2{grid-template-columns:1fr;gap:36px}.psy{grid-template-columns:repeat(2,minmax(0,1fr))}.tr2{grid-template-columns:repeat(2,minmax(0,1fr))}.tr2 div{border-bottom:1px solid var(--line)}}
@media(max-width:560px){.psy,.tr2{grid-template-columns:1fr}.tr2 div{border-right:0}.hb2 h3{font-size:25px}.tp{aspect-ratio:auto;display:flex;flex-wrap:wrap;justify-content:center;gap:10px;max-width:none}.tp svg{display:none}.tp .hub{position:static;transform:none;width:100%;aspect-ratio:auto;border-radius:14px;padding:16px;margin-bottom:6px;font-size:20px}.tp .nd{position:static;transform:none;max-width:none;padding:8px 14px;font-size:15px}.psy{margin-bottom:44px}}
</style>
<section class="sec" id="hospital-branding">
 <div class="ctn">
  <h2 class="tt">Hospital Branding and Signage: Designing a Better Patient Experience</h2>
  <p class="sub">In healthcare today, how a patient feels in your building matters nearly as much as the treatment itself. Hospital branding and hospital signage work together to make a facility feel organised, trustworthy and calm, from the first glance at the facade to the last sign at the pharmacy.</p>
  <div class="hb2">
   <div>
    <h3>What hospital branding means, and where signage fits in</h3>
    <p>Hospital branding is the visual identity that reflects your values, your standard of care and your professionalism. Patients rarely judge a hospital's medical skill on the first visit. They judge what they can see: whether the building feels clean, organised and easy to understand.</p>
    <p>That is why signage is the most visible part of a hospital brand. It is the one touchpoint every patient, visitor and staff member uses every day. When the logo, colours, typefaces and tone of your signs match your reception, uniforms, screens and printed material, the whole hospital reads as one trusted institution.</p>
   </div>
   <div class="tp" id="tp" role="img" aria-label="Seven hospital brand touchpoints around a central brand identity">
    <svg viewBox="0 0 100 100" aria-hidden="true"><circle cx="50" cy="50" r="38" fill="none" stroke="#f3c8bb" stroke-width=".5" stroke-dasharray="1.5 1.5"></circle></svg>
    <div class="hub">Your hospital brand</div>
   <span class="nd" style="left:50%;top:12%">Logo and name board</span><span class="nd" style="left:79.70959633378513%;top:26.30738752936813%">Colour theme</span><span class="nd" style="left:87.0472606629093%;top:58.455795490339945%">Reception design</span><span class="nd" style="left:66.48758208646721%;top:84.23681698029193%">Staff uniforms</span><span class="nd" style="left:33.51241791353279%;top:84.23681698029193%">Digital displays</span><span class="nd" style="left:12.952739337090705%;top:58.45579549033995%">Patient materials</span><span class="nd" style="left:20.290403666214864%;top:26.307387529368132%">Interior and exterior signage</span></div>
  </div>
  <h3 class="h3c">How design shapes the way patients feel</h3>
  <div class="psy">
   <div><b>Calming colours</b><p>Soft, consistent colour schemes lower the visual noise of a busy hospital and help anxious patients settle.</p></div>
   <div><b>Clear typography</b><p>Large, simple typefaces with high contrast can be read at a glance, even by elderly or unwell patients.</p></div>
   <div><b>Good lighting</b><p>Evenly lit and illuminated signs stay readable in dim corridors and at night, and make spaces feel safer.</p></div>
   <div><b>Less clutter</b><p>Fewer, better-placed signs with only the information needed at that spot prevent confusion and decision fatigue.</p></div>
  </div>
  <h3 class="h3c">Future trends in hospital branding and signage</h3>
  <div class="tr2">
   <div><i>Wayfinding</i><h4>Interactive touch directories</h4><p>Searchable kiosks that show the route to any doctor or department.</p></div>
   <div><i>Smart</i><h4>Digital and AI-assisted navigation</h4><p>Screens and apps that guide patients step by step and update in real time.</p></div>
   <div><i>Sustainable</i><h4>Eco-friendly materials</h4><p>Long-life LEDs, recyclable aluminium and modular signs that are updated, not replaced.</p></div>
   <div><i>Personal</i><h4>Personalised communication</h4><p>Token, appointment and department messages aimed at the patient in front of the screen.</p></div>
   <div><i>Connected</i><h4>QR-linked signs</h4><p>Signs that open maps, doctor profiles or forms in the patient's own language.</p></div>
  </div>
 </div>
</section>

<!-- ACCESS -->
<section class="sec">
 <div class="ctn">
  <h2 class="tt">Accessible, Multilingual and Infection-Control Ready Hospital Signs</h2>
  <p class="sub">A sign only works if every patient can read it and if it survives the cleaning routine. These three requirements shape every hospital sign board we make.</p>
  <div class="why" id="acc"><div class="wc" style="background:var(--light)"><svg viewBox="0 0 24 24"><path d="M12 3l7 3v6c0 4.5-3 7.7-7 9-4-1.3-7-4.5-7-9V6z"></path><path d="M9 12l2 2 4-4"></path></svg><h3>Wipe-clean and disinfectant-safe</h3><p>Sealed edges, no exposed foam or paper, and surfaces that withstand daily cleaning with hospital disinfectants without fading. Antimicrobial laminates are available for ICU, OT and isolation areas.</p></div><div class="wc" style="background:var(--light)"><svg viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="2"></circle><path d="M12 7v7M8 10h8M12 14l-3 7M12 14l3 7"></path></svg><h3>Accessible by design</h3><p>Braille and raised tactile lettering mounted at a consistent height beside doors, high-contrast text, non-glare finishes and universal healthcare pictograms for patients who cannot read the text.</p></div><div class="wc" style="background:var(--light)"><svg viewBox="0 0 24 24"><path d="M4 5h9M8.5 3v2M6 5c0 4 3 7 6 8M11 5c0 3-3 7-7 8"></path><path d="M13 21l4-9 4 9M14.5 18h5"></path></svg><h3>Bilingual and trilingual signs</h3><p>NABH expects signs in a language that patients understand. We set English with Kannada, Hindi, Tamil, Telugu or any regional script in one consistent typographic system.</p></div></div>
 </div>
</section>

<!-- PROCESS -->
<style>
.st{list-style:none;padding:0;margin:0;display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:24px;counter-reset:s}
.st li{background:#fff;border:1px solid #f0f0f5;border-radius:20px;padding:30px 30px 28px;counter-increment:s;position:relative}
.st li::before{content:counter(s,decimal-leading-zero);font-family:var(--h);font-size:44px;font-weight:700;color:var(--tint);-webkit-text-stroke:1.5px var(--p);line-height:1;display:block;margin-bottom:12px}
.st h3{font-size:22px;font-weight:600;color:var(--ink);margin-bottom:8px}
.st p{font-size:17px;color:var(--txt);margin:0 0 10px}
.st em{font-style:normal;font-size:14.5px;font-weight:500;color:var(--p);background:var(--tint);padding:4px 12px;border-radius:99px}
@media(max-width:991.98px){.st{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:620px){.st{grid-template-columns:1fr}}
</style>
<section class="sec g" id="process">
 <div class="ctn">
  <h2 class="tt">Our Hospital Signage Process: Site Survey to Installation</h2>
  <p class="sub">Six stages, one team, from the first site visit to the handover file. A clinic usually takes one to two weeks, and a multi-floor hospital three to six weeks.</p>
  <ol class="st" id="steps"><li><h3>Site survey</h3><p>We walk the patient routes, photograph every decision point and mark up your floor plans.</p><em>Day 1–3</em></li><li><h3>Wayfinding plan</h3><p>Zoning, naming, colour coding and a numbered sign schedule for every location.</p><em>Week 1</em></li><li><h3>Design and mock-ups</h3><p>Sign family, pictograms and bilingual layouts, with full-size samples for your approval.</p><em>Week 1–2</em></li><li><h3>Compliance review</h3><p>Every sign is checked against NABH, NBC fire norms, AERB and accessibility requirements.</p><em>Week 2</em></li><li><h3>In-house manufacturing</h3><p>Made in our Bangalore unit with CNC routing, laser cutting, UV printing and LED assembly.</p><em>Week 2–4</em></li><li><h3>Installation and handover</h3><p>Installation outside clinic hours to keep wards quiet, plus an as-built sign schedule for future changes.</p><em>Week 3–6</em></li></ol>
 </div>
</section>

<!-- CASE STUDIES -->
<style>
.csx{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:26px}
.cc{font-weight:400;background:#fff;border:1px solid var(--line);border-radius:20px;overflow:hidden;display:flex;flex-direction:column;text-decoration:none;color:var(--ink);transition:var(--tr)}
.cc:hover{transform:translateY(-6px);border-color:rgba(228,61,18,.35);box-shadow:0 18px 40px rgba(0,0,0,.08)}
.cc .im{position:relative;aspect-ratio:16/9;overflow:hidden}
.cc .im img{width:100%;height:100%;object-fit:cover;transition:transform .6s}
.cc:hover .im img{transform:scale(1.04)}
.cc .im span{position:absolute;left:16px;top:16px;background:var(--p);color:#fff;font-size:13.5px;font-weight:500;padding:5px 12px;border-radius:99px}
.cc .tx2{padding:22px 24px 24px;display:flex;flex-direction:column;flex:1}
.cc h3{font-size:24px;font-weight:600;margin-bottom:8px;line-height:1.25}
.cc p{font-size:17px;color:var(--txt);margin-bottom:16px}
.cc b{margin-top:auto;color:var(--p);font-size:17px;font-weight:700}
.mrow{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:18px;margin-top:26px}
.mrow a{font-weight:400;display:block;text-decoration:none;color:var(--ink);background:#fff;border:1px solid var(--line);border-radius:15px;overflow:hidden;transition:var(--tr)}
.mrow a:hover{transform:translateY(-4px);box-shadow:0 12px 28px rgba(0,0,0,.07)}
.mrow img{aspect-ratio:16/10;object-fit:cover;width:100%}
.mrow span{display:block;padding:12px 16px;font-size:16px;font-weight:700}
.csall{text-align:center;margin-top:36px}
@media(max-width:991.98px){.mrow{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:640px){.csx,.mrow{grid-template-columns:1fr}.cc h3{font-size:22px}}
</style>
<section class="sec g" id="case-studies">
 <div class="ctn">
  <h2 class="tt">Hospital &amp; Healthcare Signage Case Studies</h2>
  <p class="sub">Sign board projects we have delivered for leading healthcare brands.</p>
  <div class="csx">
   <a class="cc" href="https://brandsignages.com/case-studies/fortis-hospital-sign-board">
    <div class="im"><img src="https://brandsignages.com/frontend/Images/case-studies/fortis-hospital-name-board.webp" alt="Fortis Hospital LED sign board by Brand Signages" loading="lazy" width="800" height="450"><span>Hospital</span></div>
    <div class="tx2"><h3>Fortis Hospital</h3><p>An acrylic LED name board in the exact Fortis green, installed at height during off-peak hours without disturbing hospital operations.</p><b>View case study →</b></div>
   </a>
   <a class="cc" href="https://brandsignages.com/case-studies/medplus-pharmacy-sign-board">
    <div class="im"><img src="https://brandsignages.com/frontend/Images/case-studies/medplus-shop-name-board.webp" alt="MedPlus Pharmacy store name board by Brand Signages" loading="lazy" width="800" height="450"><span>Pharmacy chain</span></div>
    <div class="tx2"><h3>MedPlus Pharmacy</h3><p>Illuminated store name boards in MedPlus red and white, custom-sized to each frontage with the same look in every store.</p><b>View case study →</b></div>
   </a>
  </div>
  <div class="mrow">
   <a href="https://brandsignages.com/case-studies/titan-showroom-sign-board"><img src="https://brandsignages.com/frontend/Images/led-sign-board/led-sign-board-titan-watch.webp" alt="Titan showroom LED sign board" loading="lazy" width="320" height="200"><span>Titan Showroom</span></a>
   <a href="https://brandsignages.com/case-studies/tanishq-sign-board"><img src="https://brandsignages.com/frontend/Images/led-sign-board/tanishq-led-sign-board.webp" alt="Tanishq showroom LED sign board" loading="lazy" width="320" height="200"><span>Tanishq Showroom</span></a>
   <a href="https://brandsignages.com/case-studies/prestidge-group-sign-board"><img src="https://brandsignages.com/frontend/Images/led-sign-board/prestidge-group-sign-board.webp" alt="Prestige office sign board" loading="lazy" width="320" height="200"><span>Prestige Office</span></a>
   <a href="https://brandsignages.com/case-studies/cafe-mocha-sign-board"><img src="https://brandsignages.com/frontend/Images/led-sign-board/cafe-mocha-led-sign-board.webp" alt="Café Mocha LED sign board" loading="lazy" width="320" height="200"><span>Café Mocha</span></a>
  </div>
  <div class="csall"><a class="hbtn" href="https://brandsignages.com/case-studies">View All Case Studies <span class="ar">→</span></a></div>
 </div>
</section>

<!-- TESTIMONIALS -->
<style>
.tg{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:24px}
.tq{margin:0;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.1);border-radius:20px;padding:32px 34px;position:relative}
.tq::before{content:"“";font-family:var(--h);font-size:80px;line-height:1;color:var(--p);position:absolute;top:14px;right:26px;opacity:.6}
.tq p{font-size:18px;color:rgba(255,255,255,.88)}
.tq footer{font-size:15.5px;color:rgba(255,255,255,.6)}
.tq footer b{display:block;font-family:var(--h);font-size:20px;color:var(--ph);font-weight:600}
@media(max-width:860px){.tg{grid-template-columns:1fr}.tq{padding:26px}}
</style>
<section class="sec d">
 <div class="ctn">
  <h2 class="tt">Feedback from Our Valuable Clients</h2>
  <p class="sub">What hospital and clinic teams say after working with us.</p>
  <div class="tg" id="tq"><blockquote class="tq"><p>The new wayfinding signage has completely transformed the patient experience at Apollo. Visitors can now easily locate different departments, and our patient families consistently comment on how easy the facility is to navigate.</p><footer><b>Dr. Rajesh Kumar</b>Director of Operations – Apollo Hospitals</footer></blockquote><blockquote class="tq"><p>We needed stunning, durable, and regulation-compliant signage for our hospital, and Brand Signages delivered exactly what we asked for. Their attention to detail is excellent, which helped us enhance the patient experience.</p><footer><b>Seema Nayak</b>Operations Manager – Fortis Hospital</footer></blockquote><blockquote class="tq"><p>From site assessment to silent night installation, the entire process was managed professionally. The Braille and ADA-compliant signs met every audit requirement and the modular room ID system has made clinician name updates effortless for our team.</p><footer><b>Vinay Gupta</b>Facility Head – Max Healthcare</footer></blockquote><blockquote class="tq"><p>Exceptional turnaround time on our multi-floor hospital signage project. Their colour-coding logic for departments was intuitive and our NABH audit team specifically praised the clarity and compliance of the signage layout.</p><footer><b>Dr. S. Mukherjee</b>Founder – City Clinics Group</footer></blockquote></div>
 </div>
</section>

<!-- FAQ -->
<style>
.fq{max-width:960px;margin:0 auto}
.fq details{background:var(--light);border:1px solid var(--line);border-radius:15px;margin-bottom:14px;transition:var(--tr)}
.fq details[open]{background:#fff;border-color:rgba(228,61,18,.35);box-shadow:0 10px 30px rgba(0,0,0,.05)}
.fq summary{cursor:pointer;list-style:none;padding:20px 60px 20px 26px;font-family:var(--h);font-weight:600;font-size:20px;position:relative;color:var(--ink)}
.fq summary::-webkit-details-marker{display:none}
.fq summary::after{content:"+";position:absolute;right:24px;top:14px;font-size:30px;color:var(--p);font-family:var(--b);font-weight:300}
.fq details[open] summary::after{content:"−"}
.fq details>div{padding:0 26px 20px;font-size:18px;color:var(--txt)}
.fq details>div p{margin:0}
@media(max-width:575.98px){.fq summary{font-size:18px;padding:18px 52px 18px 20px}.fq details>div{padding:0 20px 18px;font-size:16.5px}}
</style>
<section class="sec" id="faq">
 <div class="ctn">
  <h2 class="tt">FAQs on Hospital Signage</h2>
  <p class="sub">Answers to the questions hospital administrators, facility heads and quality teams ask us most.</p>
  <div class="fq" id="fq"><details open=""><summary>What signage is mandatory in a hospital in India?</summary><div><p>A hospital must display its name and scope of services, patient rights and responsibilities, fire exit and evacuation signs as per the National Building Code, radiation warning signs and the AERB licence outside X-ray rooms, the PC-PNDT notice where ultrasound is done, electrical danger signs, biomedical waste segregation charts and statutory licences. NABH-accredited hospitals must display these in a language that patients understand.</p></div></details><details><summary>What is NABH signage?</summary><div><p>NABH signage is the set of signs and displays expected by the NABH accreditation standards, including the scope of services, imaging and radiation signs, patient rights, hand-hygiene instructions, the vision and mission, and internal and external sign postings, including fire safety signs, in a language understood by patients. See the <a href="#nabh">NABH signage checklist</a> above.</p></div></details><details><summary>What is the price of a hospital sign board?</summary><div><p>The price of a hospital sign board depends on its size, material, lighting and quantity. Small acrylic room plates are priced per piece, while hospital name boards and LED sign boards are priced per square foot. We give a free itemised quote after a site survey or from your floor plans.</p></div></details><details><summary>How big should the letters on a hospital sign board be?</summary><div><p>A common rule used by sign designers is 1 inch (25 mm) of letter height for every 10 feet (3 m) of viewing distance. A corridor sign read from 30 feet needs letters of about 3 inches, and a hospital name board read from 200 feet needs letters of about 20 inches. Try the <a href="#size">size guide</a> above.</p></div></details><details><summary>Which material is best for hospital sign boards?</summary><div><p>Acrylic and modular aluminium are best for indoor hospital signs because they are wipeable, withstand disinfectants and allow inserts to be changed. Exterior hospital name boards are usually ACP with LED-lit acrylic or stainless steel letters. Exit signs should be illuminated or photoluminescent.</p></div></details><details><summary>How long does a hospital signage project take?</summary><div><p>A clinic usually takes one to two weeks. A multi-floor hospital usually takes three to six weeks, covering site survey, wayfinding plan, design approval, manufacturing and installation.</p></div></details><details><summary>Do you supply hospital sign boards outside Bangalore?</summary><div><p>Yes. All hospital sign boards are made at our in-house facility in Bangalore and delivered and installed across India.</p></div></details><details><summary>Can hospital signs be updated when doctors or departments change?</summary><div><p>Yes. Modular signs use slide-in inserts, so a doctor's name or department can be changed without replacing the sign. Digital signs can be updated remotely from a content management system.</p></div></details></div>
 </div>
</section>

<!-- CTA -->
<style>
.cta{background:var(--p);color:#fff;text-align:center;padding:90px 0;position:relative;overflow:hidden}
.cta::after{content:"SIGNAGES";position:absolute;left:50%;bottom:-40px;transform:translateX(-50%);font-family:var(--h);font-size:160px;font-weight:700;color:rgba(255,255,255,.07);white-space:nowrap;pointer-events:none}
.cta h2{font-size:38px;font-weight:600;line-height:1.25;max-width:820px;margin:0 auto 14px}
.cta p{font-size:20px;max-width:700px;margin:0 auto 30px;color:rgba(255,255,255,.9)}
.cta .r{display:flex;flex-wrap:wrap;gap:14px;justify-content:center;position:relative;z-index:1}
.cta .hbtn{background:#fff;color:var(--p);box-shadow:0 10px 26px rgba(0,0,0,.18)}
.cta .hbtn.w{background:transparent;color:#fff;border-color:rgba(255,255,255,.7)}
@media(max-width:991.98px){.cta h2{font-size:32px}.cta p{font-size:18px}.cta::after{font-size:80px;bottom:-20px}}
@media(max-width:575.98px){.cta h2{font-size:27px}.cta{padding:64px 0}}
</style>
<section class="cta">
 <div class="ctn">
  <h2>Get a Free Signage Audit for Your Hospital or Clinic</h2>
  <p>Send us your floor plans or book a site visit. You'll get a complete sign schedule, an NABH signage gap list and an itemised quote.</p>
  <div class="r"><a class="hbtn" href="https://brandsignages.com/contact-us">Book a Site Visit <span class="ar">→</span></a><a class="hbtn w" href="tel:+918006606080">Call +91 80066 06080</a></div>
 </div>
</section>

<!-- RELATED -->
<style>
.rel{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:22px}
.rel a{font-weight:400;text-decoration:none;color:var(--ink);background:var(--card);border:1px solid #e1e1e166;border-radius:15px;overflow:hidden;transition:var(--tr)}
.rel a:hover{transform:translateY(-4px);box-shadow:0 14px 32px rgba(0,0,0,.08)}
.rel img{aspect-ratio:16/10;object-fit:cover;width:100%}
.rel div{padding:16px 20px 20px}
.rel h3{font-size:20px;font-weight:600;color:var(--p);margin-bottom:4px}
.rel p{font-size:15.5px;color:var(--mute);margin:0}
@media(max-width:991.98px){.rel{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:640px){.rel{grid-template-columns:1fr}}
</style>
<section class="sec g">
 <div class="ctn">
  <h2 class="tt">Our Specialized Solutions</h2>
  <p class="sub">More signage from Brand Signages for healthcare and commercial spaces.</p>
  <div class="rel" id="rel"><a href="https://brandsignages.com/led-acrylic-3d-glow-sign-board"><img src="https://brandsignages.com/frontend/Images/led-name-boards.webp" alt="LED Sign Board" loading="lazy" width="400" height="300"><div><h3>LED Sign Board</h3><p>Advanced 2nd gen LED sign boards</p></div></a><a href="https://brandsignages.com/sign-board-design-bangalore"><img src="https://brandsignages.com/frontend/Images/signage-board-23.webp" alt="Sign Board Design" loading="lazy" width="400" height="300"><div><h3>Sign Board Design</h3><p>Professional designs for all industries</p></div></a><a href="https://brandsignages.com/name-board-design-for-office-bangalore"><img src="https://brandsignages.com/frontend/Images/office-name-boards.webp" alt="Office Name Board" loading="lazy" width="400" height="300"><div><h3>Office Name Board</h3><p>Premium office name boards</p></div></a><a href="https://brandsignages.com/name-board-designs-for-shops-bangalore"><img src="https://brandsignages.com/frontend/Images/shop-name-boards.webp" alt="Shop Name Board" loading="lazy" width="400" height="300"><div><h3>Shop Name Board</h3><p>Modern shop name boards</p></div></a></div>
 </div>
</section>
</div>
<script>
{
const Z=[['Public zone','Patients, families and visitors, often anxious and visiting for the first time.',90,['Hospital name board','Scope of services','Emergency services board','Visiting hours','List of doctors','Insurance empanelment list','Vision, mission and values','Patient feedback and complaints','Lobby directory and floor layout','Way to departments','Registration, billing and pharmacy','Toilets and drinking water','Canteen and café','Fire exit and assembly point'],['Fire exit and assembly point','Scope of services']],
['Patient zone','Inpatients, attendants and clinical staff in wards, ICU, OT and diagnostics.',75,['Ward and department name boards','Bed numbers','Nurse station sign','Visitor policy','Hand-wash technique','Biomedical waste colour chart','Radiation caution (AERB)','Medical gas cylinder signs','Child abduction emergency numbers','Needle-stick injury protocol','Isolation and restricted entry','Emergency contact numbers','High-voltage alert','Fire safety signage'],['Hand-wash technique','Biomedical waste colour chart','Radiation caution (AERB)','Medical gas cylinder signs','Fire safety signage','High-voltage alert']],
['Staff zone','Doctors, nurses and administration, who need fast, functional labels.',45,['Admin office plates','Physician rooms','Locker and changing rooms','Conference and training rooms','Duty rosters and notice boards','Medical records department','Research areas','Statistics boards','Staff-only access signs','Fire evacuation maps'],['Fire evacuation maps']],
['Utility zone','Housekeeping, engineering and support teams.',35,['CSSD','Laundry and linen','Electrical rooms (danger signs)','Janitor rooms','Storage areas','BMW storage','Generator and HT room','Oxygen manifold','Caution: wet floor','Caution: spillage'],['Electrical rooms (danger signs)','BMW storage','Oxygen manifold','Generator and HT room']]];
const zt=document.getElementById('zt'),zp=document.getElementById('zp');
zt.innerHTML=Z.map((z,i)=>`<button role="tab" aria-selected="${i==0}" data-i="${i}">${z[0]}</button>`).join('');
function show(i){const z=Z[i];[...zt.children].forEach((b,j)=>b.setAttribute('aria-selected',j==i));
zp.innerHTML=`<div><h3>${z[0]}</h3><p class="who">${z[1]}</p><p style="margin:22px 0 0;font-weight:500;font-size:15px">Signage density</p><div class="zb"><i style="width:${z[2]}%"></i></div><p style="font-size:15px;color:var(--mute)">${z[3].length} sign types in a typical schedule</p><p style="font-size:15px;color:var(--mute);margin-top:18px">Orange boxes are statutory or safety-critical signs.</p></div><ul class="zl">${z[3].map(s=>`<li class="${z[4].includes(s)?'cr':''}">${s}</li>`).join('')}</ul>`}
zt.addEventListener('click',e=>{const b=e.target.closest('button');if(b)show(+b.dataset.i)});
show(0);
const d=document.getElementById('dist'),bd=document.getElementById('board'),$=id=>document.getElementById(id);
const P=[['Room door',5],['Corridor',30],['Lobby',60],['Gate pylon',120],['Road-facing board',200]];
$('pre').innerHTML=P.map(p=>`<button data-v="${p[1]}">${p[0]} · ${p[1]} ft</button>`).join('');
$('pre').addEventListener('click',e=>{const b=e.target.closest('button');if(b){d.value=b.dataset.v;u()}});
function u(){const f=+d.value,r=f/10,n=f/40;
$('dval').textContent=`${f} ft (${(f*.3048).toFixed(1)} m)`;$('rec').textContent=r.toFixed(1)+'″';$('recmm').textContent=Math.round(r*25.4)+' mm';$('min').textContent=n.toFixed(1)+'″';$('minmm').textContent=Math.round(n*25.4)+' mm';$('glab').textContent='viewer → sign: '+f+' ft';
const st=bd.parentElement.clientWidth||600,mx=Math.min(62,(st-40)/11);bd.style.fontSize=Math.max(11,mx-(f-5)*(mx-11)/295)+'px'}
new ResizeObserver(()=>u()).observe(bd.parentElement);
d.addEventListener('input',u);u();
}
</script>

@endsection
