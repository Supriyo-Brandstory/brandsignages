@extends('frontend.layout.appLayout')
@section('content')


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
.hsp .mbw{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.25fr);gap:40px;align-items:start}
.hsp .mbc{background:var(--card);border:1px solid var(--line);border-radius:20px;padding:26px}
.hsp .mbc h3{font-size:22px;font-weight:600;color:var(--p);margin-bottom:8px}
.hsp .mbc p{font-size:16px;color:var(--txt)}
.hsp .tg2{display:grid;gap:10px;margin-top:14px}
.hsp .tg2 label{display:flex;align-items:center;gap:12px;background:#fff;border:1.5px solid var(--line);border-radius:12px;padding:12px 14px;font-size:16px;cursor:pointer;min-height:48px}
.hsp .tg2 input{width:20px;height:20px;accent-color:var(--p);flex:none}
.hsp .tg2 small{display:block;color:var(--mute);font-size:13.5px}
.hsp .mbx{background:#15110f;border-radius:16px;padding:18px;box-shadow:0 18px 40px rgba(0,0,0,.18);color:#f4ead9}
.hsp .mbx .top{display:flex;justify-content:space-between;align-items:flex-end;border-bottom:1px solid rgba(255,255,255,.15);padding-bottom:10px;margin-bottom:8px;gap:10px;flex-wrap:wrap}
.hsp .mbx .kn{font-family:'Noto Sans Kannada',sans-serif;font-size:22px;color:#f3c26b;line-height:1.3}
.hsp .mbx .en{font-family:var(--h);font-size:22px;font-weight:700;color:#fff}
.hsp .mbx .en small{display:block;font-family:var(--b);font-size:12px;color:#bba98f;font-weight:400;letter-spacing:2px}
.hsp .mi{display:grid;grid-template-columns:22px minmax(0,1fr) auto;gap:10px;align-items:center;padding:9px 0;border-bottom:1px dashed rgba(255,255,255,.12)}
.hsp .mi:last-of-type{border:0}
.hsp .vg{width:18px;height:18px;border:2px solid;display:grid;place-items:center;border-radius:3px}
.hsp .vg.v{border-color:#2e9e4f}
.hsp .vg.v i{width:9px;height:9px;border-radius:50%;background:#2e9e4f}
.hsp .vg.n{border-color:#8b4a1e}
.hsp .vg.n i{width:0;height:0;border-left:5px solid transparent;border-right:5px solid transparent;border-bottom:9px solid #8b4a1e}
.hsp .mi b{font-size:16px;color:#fff;font-weight:500}
.hsp .mi small{display:block;font-size:12.5px;color:#bba98f}
.hsp .mi .al{display:inline-flex;gap:4px;margin-left:6px;vertical-align:middle}
.hsp .mi .al span{font-size:10.5px;font-weight:700;background:#3a2f28;color:#f3c26b;border-radius:4px;padding:1px 5px}
.hsp .mi em{font-style:normal;font-weight:700;color:#f3c26b;font-size:16px}
.hsp .kc{font-size:12px;color:#9fd2a8;margin-left:6px}
.hsp .mbf{margin-top:10px;font-size:12px;color:#bba98f;line-height:1.5}
.hsp .mbl{display:flex;flex-wrap:wrap;gap:10px;margin-top:10px;font-size:12px;color:#bba98f}
.hsp .mbl span{display:inline-flex;align-items:center;gap:5px}
@media(max-width:991.98px){.hsp .mbw{grid-template-columns:1fr}
}
.hsp .vs{display:grid;grid-template-columns:minmax(0,1.3fr) repeat(2,minmax(0,1fr));border:1px solid var(--line);border-radius:20px;overflow:hidden;background:#fff}
.hsp .vs div{padding:16px 20px;border-bottom:1px solid var(--line);font-size:16.5px;color:var(--txt)}
.hsp .vs .h{background:var(--dark2);color:#fff;font-family:var(--h);font-weight:600;font-size:19px}
.hsp .vs .h.o{background:var(--p)}
.hsp .vs .k{font-weight:700;color:var(--ink)}
@media(max-width:700px){.hsp .vs{grid-template-columns:1fr 1fr}
.hsp .vs .k{grid-column:1/-1;background:var(--light);padding:10px 16px}
.hsp .vs .h0{display:none}
}
</style>
<div class="hsp">
<!-- HERO -->
<section class="hero">
 <div class="bg"><img src="https://brandsignages.com/frontend/Images/restaurant-signage1.webp" alt="Restaurant signage and digital menu boards by Brand Signages" width="1600" height="900" fetchpriority="high"></div>
 <div class="ov"></div>
 <div class="ctn">
  <div class="tb">
   <div class="crumb"><a href="https://brandsignages.com/">Home</a> / Restaurant Signages</div>
   <h1>Restaurant Sign Boards, Neon Signs &amp; Digital Menu Boards</h1>
   <p>From the LED name board that pulls diners off the street to the digital menu board that sells your best dishes at the counter, we design, make and install restaurant signage for cafés, QSRs, fine dining and food chains. Menus are built FSSAI-ready, and boards are made Kannada-first for Karnataka outlets.</p>
   <div class="hb">
    <a class="hbtn" href="https://brandsignages.com/contact-us">Get a Quote <span class="ar">→</span></a>
    <a class="hbtn w" href="tel:+918006606080">Call +91 80066 06080</a>
   </div>
   <ul class="pills"><li>LED &amp; neon sign boards</li><li>Digital menu boards</li><li>FSSAI-ready menus</li><li>Installed in 5–10 days</li></ul>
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
<section class="logos"><div class="ctn"><h2>Trusted by Leading Brands Across India</h2><div class="lg" id="lg"><div class="lgt"><img src="https://brandsignages.com/frontend/Images/client-logo/client1.webp" alt="White Gold logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client2.webp" alt="Manthan logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client3.webp" alt="Sobha logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client4.webp" alt="Societe Generale logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client5.webp" alt="HashedIn logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client6.webp" alt="Innoviti logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client7.webp" alt="Puravankara logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client8.webp" alt="Flipkart logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client9.webp" alt="VYMO logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client10.webp" alt="Indusface logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client11.webp" alt="Chargebee logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client12.webp" alt="Puravankara logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client13.webp" alt="Natural logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client14.webp" alt="Vakil Search logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client15.webp" alt="Bhive Workspace logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client16.webp" alt="Apollo Hospitals logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client17.webp" alt="Adarsh Developers logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client18.webp" alt="New Horizon logo" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client1.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client2.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client3.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client4.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client5.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client6.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client7.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client8.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client9.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client10.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client11.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client12.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client13.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client14.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client15.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client16.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client17.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"><img src="https://brandsignages.com/frontend/Images/client-logo/client18.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="180" height="90"></div></div></div></section>

<!-- INTRO -->
<section class="sec">
 <div class="ctn intro">
  <div class="tx">
   <h2>What is Restaurant Signage and How Does It Bring in Customers?</h2>
   <div class="def"><p><strong>Restaurant signage</strong> is every sign a food business uses to attract, guide and sell to diners. It includes the name board on the front, neon and logo signs inside, menu boards and digital screens at the counter, table and QR menu stands, and the FSSAI licence and Food Safety Display Board that every restaurant must show.</p></div>
   <p>Most diners choose where to eat in a few seconds, often from across the road or while scrolling past an outlet in a food court. A bright, well-designed sign board is what turns that glance into a walk-in. Inside, menu boards shape what people order: clear photos, highlighted combos and well-placed specials raise the average bill.</p>
   <p>Restaurant signs also carry legal content. FSSAI requires the licence and a Food Safety Display Board, menus must show veg/non-veg logos and allergens, larger chains must show calories, and in Karnataka name boards are expected to lead in Kannada. We build all of it into a design that still looks like your brand.</p>
  </div>
  <div class="imgw"><img src="https://brandsignages.com/frontend/Images/restaurant-signage8.webp" alt="Restaurant digital menu board above a service counter" loading="lazy" width="760" height="570"></div>
 </div>
</section>

<!-- BENEFITS -->
<section class="sec g">
 <div class="ctn">
  <h2 class="tt">Benefits of Professional Restaurant Signage</h2>
  <p class="sub">Good restaurant signs pay for themselves in footfall, bill size and saved printing costs.</p>
  <div class="why" id="why"><div class="wc"><svg viewBox="0 0 24 24"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"></path><circle cx="12" cy="12" r="3"></circle></svg><h3>More walk-ins</h3><p>A bright, readable name board turns passers-by and food-court browsers into diners.</p></div><div class="wc"><svg viewBox="0 0 24 24"><path d="M4 18l6-6 4 4 6-8M14 8h6v6"></path></svg><h3>Bigger bills</h3><p>Menu boards that spotlight combos, add-ons and high-margin dishes lift the average order.</p></div><div class="wc"><svg viewBox="0 0 24 24"><path d="M13 2L4 14h7l-1 8 9-12h-7z"></path></svg><h3>Faster ordering</h3><p>Clear menus with photos and prices cut decision time and shorten queues at the counter.</p></div><div class="wc"><svg viewBox="0 0 24 24"><path d="M12 3l7 3v6c0 4.5-3 7.7-7 9-4-1.3-7-4.5-7-9V6z"></path><path d="M9 12l2 2 4-4"></path></svg><h3>Inspection-ready</h3><p>FSSAI licence, display board, veg/non-veg logos, allergens and calories done right the first time.</p></div><div class="wc"><svg viewBox="0 0 24 24"><rect x="8" y="8" width="12" height="12" rx="2"></rect><path d="M16 8V5a1 1 0 00-1-1H5a1 1 0 00-1 1v10a1 1 0 001 1h3"></path></svg><h3>Same look in every outlet</h3><p>Chains get identical boards and centrally controlled digital menus across all locations.</p></div><div class="wc"><svg viewBox="0 0 24 24"><path d="M20 14A8 8 0 0110 4a8 8 0 1010 10z"></path></svg><h3>Open late, seen late</h3><p>LED and neon signs keep your outlet visible and inviting through the dinner rush.</p></div></div>
 </div>
</section>

<!-- TYPES -->
<section class="sec" id="types">
 <div class="ctn">
  <h2 class="tt">Types of Restaurant Signage We Make</h2>
  <p class="sub">Six kinds of signage cover a restaurant from the street to the table. We design them together so your brand looks the same on the facade, the menu and the screen.</p>
  <div class="cards" id="tcards"><article class="fc"><div class="im"><img src="https://brandsignages.com/frontend/Images/restaurant-signage11.webp" alt="Brand &amp; Entrance Signage for restaurants" loading="lazy" width="600" height="340"></div><div class="bd"><h3>Brand &amp; Entrance Signage</h3><p>LED and neon name boards that make your outlet impossible to miss.</p><ul><li>3D LED channel letters</li><li>Neon-style LED signs</li><li>Kannada-first bilingual boards</li></ul><a class="lk" href="https://brandsignages.com/contact-us">Contact Us <span>→</span></a></div></article><article class="fc"><div class="im"><img src="https://brandsignages.com/frontend/Images/restaurant-signage2.webp" alt="Digital Menu Boards for restaurants" loading="lazy" width="600" height="340"></div><div class="bd"><h3>Digital Menu Boards</h3><p>Screens above the counter that show your menu, prices and photos, updated in minutes.</p><ul><li>Single and multi-screen menus</li><li>Meal-time scheduling</li><li>Central control for chains</li></ul><a class="lk" href="https://brandsignages.com/contact-us">Contact Us <span>→</span></a></div></article><article class="fc"><div class="im"><img src="https://brandsignages.com/frontend/Images/restaurant-signage3.webp" alt="Food Display Screens for restaurants" loading="lazy" width="600" height="340"></div><div class="bd"><h3>Food Display Screens</h3><p>Mouth-watering food videos and photos that build appetite before ordering.</p><ul><li>Counter and window screens</li><li>Video and animated content</li><li>Portrait and landscape layouts</li></ul><a class="lk" href="https://brandsignages.com/contact-us">Contact Us <span>→</span></a></div></article><article class="fc"><div class="im"><img src="https://brandsignages.com/frontend/Images/restaurant-signage6.webp" alt="Promotion &amp; Offers Displays for restaurants" loading="lazy" width="600" height="340"></div><div class="bd"><h3>Promotion &amp; Offers Displays</h3><p>Screens and boards that push combos, happy hours and limited-time offers.</p><ul><li>Combo and upsell displays</li><li>Festival and seasonal offers</li><li>QR codes to order or pay</li></ul><a class="lk" href="https://brandsignages.com/contact-us">Contact Us <span>→</span></a></div></article><article class="fc"><div class="im"><img src="https://brandsignages.com/frontend/Images/restaurant-signage5.webp" alt="Visual Content Boards for restaurants" loading="lazy" width="600" height="340"></div><div class="bd"><h3>Visual Content Boards</h3><p>Wall graphics and backlit visuals that set the mood of your dining room.</p><ul><li>Backlit lightboxes</li><li>Feature walls and murals</li><li>Selfie walls and neon quotes</li></ul><a class="lk" href="https://brandsignages.com/contact-us">Contact Us <span>→</span></a></div></article><article class="fc"><div class="im"><img src="https://brandsignages.com/frontend/Images/restaurant-signage4.webp" alt="Customer Feedback Boards for restaurants" loading="lazy" width="600" height="340"></div><div class="bd"><h3>Customer Feedback Boards</h3><p>Touch screens and QR stands that collect reviews while the meal is fresh.</p><ul><li>Touch feedback kiosks</li><li>QR review stands</li><li>Ratings display screens</li></ul><a class="lk" href="https://brandsignages.com/contact-us">Contact Us <span>→</span></a></div></article></div>
 </div>
</section>

<!-- DINER JOURNEY -->
<section class="sec d" id="journey">
 <div class="ctn">
  <h2 class="tt">Restaurant Signage Along the Diner Journey</h2>
  <p class="sub">From the street to the bill, a diner passes eight signage touchpoints. Each one is a chance to sell, and the highlighted ones carry FSSAI or language rules.</p>
  <ol class="jr" id="jr"><li class="hot"><div class="dt"><svg viewBox="0 0 24 24"><path d="M3 21h18M5 21V8h14v13M3 8l2-4h14l2 4"></path><path d="M9 21v-6h6v6"></path></svg></div><div><h3>Street front</h3><p>LED name board, Kannada-first in Karnataka, projecting sign</p></div></li><li class=""><div class="dt"><svg viewBox="0 0 24 24"><path d="M6 21V3h12v18M4 21h16"></path><circle cx="15" cy="12" r="1"></circle></svg></div><div><h3>Entrance</h3><p>Door graphics, timings, outdoor menu standee</p></div></li><li class=""><div class="dt"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg></div><div><h3>Waiting area</h3><p>Queue screens, food display, selfie or neon wall</p></div></li><li class="hot"><div class="dt"><svg viewBox="0 0 24 24"><path d="M3 12h18v8H3zM6 12V8h12v4"></path></svg></div><div><h3>Order counter</h3><p>Digital menu board with veg/non-veg, allergens, calories</p></div></li><li class="hot"><div class="dt"><svg viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="2"></rect><path d="M8 8h8M8 12h8M8 16h5"></path></svg></div><div><h3>Licence and safety</h3><p>FSSAI licence frame, Food Safety Display Board</p></div></li><li class="hot"><div class="dt"><svg viewBox="0 0 24 24"><path d="M3 10h18M6 10v10M18 10v10M8 6h8"></path></svg></div><div><h3>Dining area</h3><p>Table numbers, QR menus, feature walls</p></div></li><li class=""><div class="dt"><svg viewBox="0 0 24 24"><path d="M12 3s6 7 6 11a6 6 0 01-12 0c0-4 6-11 6-11z"></path></svg></div><div><h3>Washrooms and exits</h3><p>Washroom, hand-wash and fire exit signs</p></div></li><li class=""><div class="dt"><svg viewBox="0 0 24 24"><path d="M6 3h12v18l-3-2-3 2-3-2-3 2z"></path><path d="M9 8h6M9 12h6"></path></svg></div><div><h3>Billing and exit</h3><p>Feedback board, offers, "see you again" graphics</p></div></li></ol>
  <p class="jnote"><i></i><b>Highlighted touchpoints</b> include signs or menu details required by FSSAI or state language rules.</p>
 </div>
</section>

<!-- GALLERY -->
<section class="sec g" id="designs">
 <div class="ctn">
  <h2 class="tt">Restaurant Sign Board Designs</h2>
  <p class="sub">Eight restaurant signage formats, drawn to show how each one is laid out. We adapt every design to your brand, cuisine and outlet.</p>
  <div class="mk" id="mk"><figure class="mki"><svg viewBox="0 0 320 200" role="img" aria-hidden="true"><rect width="320" height="200" fill="#20252c"></rect><rect x="20" y="30" width="280" height="80" fill="#2d333b"></rect><text x="160" y="62" text-anchor="middle" fill="#f3c26b" font-family="'Noto Sans Kannada',sans-serif" font-size="22">ಕನ್ನಡ ಹೆಸರು</text><text x="160" y="96" text-anchor="middle" fill="#fff" font-family="Lora,Georgia" font-weight="700" font-size="22" letter-spacing="4">SAFFRON</text><rect x="20" y="110" width="280" height="90" fill="#3a2f28"></rect><rect x="40" y="124" width="110" height="76" fill="#ffcf85" opacity=".35"></rect><rect x="170" y="124" width="110" height="76" fill="#ffcf85" opacity=".35"></rect></svg><figcaption><h3>LED name board on the facade</h3><p>3D channel letters, Kannada on top</p></figcaption></figure><figure class="mki"><svg viewBox="0 0 320 200" role="img" aria-hidden="true"><rect width="320" height="200" fill="#151318"></rect><rect x="40" y="30" width="240" height="140" rx="8" fill="#1f1b24"></rect><text x="160" y="104" text-anchor="middle" fill="none" stroke="#ff5fa2" stroke-width="2.5" font-family="Lora,Georgia" font-style="italic" font-weight="700" font-size="40">good food</text><text x="160" y="104" text-anchor="middle" fill="#ff9fc8" opacity=".35" font-family="Lora,Georgia" font-style="italic" font-weight="700" font-size="40">good food</text><text x="160" y="140" text-anchor="middle" fill="#7fe3ff" font-family="Roboto,Arial" font-size="13" letter-spacing="4">GOOD MOOD</text></svg><figcaption><h3>Neon-style LED sign</h3><p>For cafés, bars and selfie walls</p></figcaption></figure><figure class="mki"><svg viewBox="0 0 320 200" role="img" aria-hidden="true"><rect width="320" height="200" fill="#e9e4dc"></rect><rect x="14" y="24" width="92" height="120" rx="3" fill="#111"></rect><rect x="18" y="28" width="84" height="18" fill="#E43D12"></rect><text x="60" y="41" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="8">BURGERS</text><rect x="22" y="54" width="8" height="8" fill="#fff" stroke="#2e9e4f" stroke-width="1.5"></rect><circle cx="26" cy="58" r="2" fill="#2e9e4f"></circle><rect x="34" y="55" width="40" height="5" rx="1" fill="#d6cfc4"></rect><rect x="34" y="63" width="26" height="3" rx="1" fill="#6d6a66"></rect><text x="98" y="61" text-anchor="end" fill="#f3c26b" font-family="Roboto,Arial" font-weight="700" font-size="7">₹199</text><rect x="22" y="82" width="8" height="8" fill="#fff" stroke="#8b4a1e" stroke-width="1.5"></rect><path d="M26 83.76L28.08 87.92H23.92z" fill="#8b4a1e"></path><rect x="34" y="83" width="40" height="5" rx="1" fill="#d6cfc4"></rect><rect x="34" y="91" width="26" height="3" rx="1" fill="#6d6a66"></rect><text x="98" y="89" text-anchor="end" fill="#f3c26b" font-family="Roboto,Arial" font-weight="700" font-size="7">₹199</text><rect x="22" y="110" width="8" height="8" fill="#fff" stroke="#2e9e4f" stroke-width="1.5"></rect><circle cx="26" cy="114" r="2" fill="#2e9e4f"></circle><rect x="34" y="111" width="40" height="5" rx="1" fill="#d6cfc4"></rect><rect x="34" y="119" width="26" height="3" rx="1" fill="#6d6a66"></rect><text x="98" y="117" text-anchor="end" fill="#f3c26b" font-family="Roboto,Arial" font-weight="700" font-size="7">₹199</text><rect x="114" y="24" width="92" height="120" rx="3" fill="#111"></rect><rect x="118" y="28" width="84" height="18" fill="#E43D12"></rect><text x="160" y="41" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="8">COMBOS</text><rect x="122" y="54" width="8" height="8" fill="#fff" stroke="#8b4a1e" stroke-width="1.5"></rect><path d="M126 55.76L128.08 59.92H123.92z" fill="#8b4a1e"></path><rect x="134" y="55" width="40" height="5" rx="1" fill="#d6cfc4"></rect><rect x="134" y="63" width="26" height="3" rx="1" fill="#6d6a66"></rect><text x="198" y="61" text-anchor="end" fill="#f3c26b" font-family="Roboto,Arial" font-weight="700" font-size="7">₹199</text><rect x="122" y="82" width="8" height="8" fill="#fff" stroke="#2e9e4f" stroke-width="1.5"></rect><circle cx="126" cy="86" r="2" fill="#2e9e4f"></circle><rect x="134" y="83" width="40" height="5" rx="1" fill="#d6cfc4"></rect><rect x="134" y="91" width="26" height="3" rx="1" fill="#6d6a66"></rect><text x="198" y="89" text-anchor="end" fill="#f3c26b" font-family="Roboto,Arial" font-weight="700" font-size="7">₹199</text><rect x="122" y="110" width="8" height="8" fill="#fff" stroke="#8b4a1e" stroke-width="1.5"></rect><path d="M126 111.76L128.08 115.92H123.92z" fill="#8b4a1e"></path><rect x="134" y="111" width="40" height="5" rx="1" fill="#d6cfc4"></rect><rect x="134" y="119" width="26" height="3" rx="1" fill="#6d6a66"></rect><text x="198" y="117" text-anchor="end" fill="#f3c26b" font-family="Roboto,Arial" font-weight="700" font-size="7">₹199</text><rect x="214" y="24" width="92" height="120" rx="3" fill="#111"></rect><rect x="218" y="28" width="84" height="18" fill="#E43D12"></rect><text x="260" y="41" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="8">DRINKS</text><rect x="222" y="54" width="8" height="8" fill="#fff" stroke="#2e9e4f" stroke-width="1.5"></rect><circle cx="226" cy="58" r="2" fill="#2e9e4f"></circle><rect x="234" y="55" width="40" height="5" rx="1" fill="#d6cfc4"></rect><rect x="234" y="63" width="26" height="3" rx="1" fill="#6d6a66"></rect><text x="298" y="61" text-anchor="end" fill="#f3c26b" font-family="Roboto,Arial" font-weight="700" font-size="7">₹199</text><rect x="222" y="82" width="8" height="8" fill="#fff" stroke="#8b4a1e" stroke-width="1.5"></rect><path d="M226 83.76L228.08 87.92H223.92z" fill="#8b4a1e"></path><rect x="234" y="83" width="40" height="5" rx="1" fill="#d6cfc4"></rect><rect x="234" y="91" width="26" height="3" rx="1" fill="#6d6a66"></rect><text x="298" y="89" text-anchor="end" fill="#f3c26b" font-family="Roboto,Arial" font-weight="700" font-size="7">₹199</text><rect x="222" y="110" width="8" height="8" fill="#fff" stroke="#2e9e4f" stroke-width="1.5"></rect><circle cx="226" cy="114" r="2" fill="#2e9e4f"></circle><rect x="234" y="111" width="40" height="5" rx="1" fill="#d6cfc4"></rect><rect x="234" y="119" width="26" height="3" rx="1" fill="#6d6a66"></rect><text x="298" y="117" text-anchor="end" fill="#f3c26b" font-family="Roboto,Arial" font-weight="700" font-size="7">₹199</text><rect x="0" y="150" width="320" height="50" fill="#bdb3a4"></rect><rect x="0" y="146" width="320" height="6" fill="#8d8273"></rect></svg><figcaption><h3>Digital menu board</h3><p>Three-screen QSR menu</p></figcaption></figure><figure class="mki"><svg viewBox="0 0 320 200" role="img" aria-hidden="true"><rect width="320" height="200" fill="#e6e9e4"></rect><rect x="30" y="22" width="150" height="160" rx="4" fill="#fff" stroke="#1f6f3f" stroke-width="4"></rect><rect x="30" y="22" width="150" height="26" rx="4" fill="#1f6f3f"></rect><text x="105" y="40" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="9">FOOD SAFETY DISPLAY BOARD</text><circle cx="44" cy="64" r="4" fill="#1f6f3f"></circle><rect x="54" y="61" width="110" height="6" rx="2" fill="#d5dfd6"></rect><circle cx="44" cy="82" r="4" fill="#1f6f3f"></circle><rect x="54" y="79" width="102" height="6" rx="2" fill="#d5dfd6"></rect><circle cx="44" cy="100" r="4" fill="#1f6f3f"></circle><rect x="54" y="97" width="94" height="6" rx="2" fill="#d5dfd6"></rect><circle cx="44" cy="118" r="4" fill="#1f6f3f"></circle><rect x="54" y="115" width="86" height="6" rx="2" fill="#d5dfd6"></rect><circle cx="44" cy="136" r="4" fill="#1f6f3f"></circle><rect x="54" y="133" width="78" height="6" rx="2" fill="#d5dfd6"></rect><circle cx="44" cy="154" r="4" fill="#1f6f3f"></circle><rect x="54" y="151" width="70" height="6" rx="2" fill="#d5dfd6"></rect><rect x="200" y="60" width="96" height="72" rx="3" fill="#fff" stroke="#9a8a62" stroke-width="5"></rect><text x="248" y="84" text-anchor="middle" fill="#333" font-family="Roboto,Arial" font-weight="700" font-size="8">FSSAI LICENCE</text><rect x="214" y="92" width="68" height="5" rx="2" fill="#ddd"></rect><rect x="214" y="102" width="52" height="5" rx="2" fill="#ddd"></rect><text x="248" y="122" text-anchor="middle" fill="#333" font-family="Roboto,Arial" font-size="7">Lic. No. 0000000000000</text></svg><figcaption><h3>FSSAI licence and display board</h3><p>Mandatory, in your brand style</p></figcaption></figure><figure class="mki"><svg viewBox="0 0 320 200" role="img" aria-hidden="true"><rect width="320" height="200" fill="#2a2421"></rect><rect x="0" y="0" width="38" height="200" fill="#332b27"></rect><rect x="40" y="0" width="38" height="200" fill="#332b27"></rect><rect x="80" y="0" width="38" height="200" fill="#332b27"></rect><rect x="120" y="0" width="38" height="200" fill="#332b27"></rect><rect x="160" y="0" width="38" height="200" fill="#332b27"></rect><rect x="200" y="0" width="38" height="200" fill="#332b27"></rect><rect x="240" y="0" width="38" height="200" fill="#332b27"></rect><rect x="280" y="0" width="38" height="200" fill="#332b27"></rect><circle cx="160" cy="82" r="40" fill="none" stroke="#f3c26b" stroke-width="4"></circle><text x="160" y="92" text-anchor="middle" fill="#f3c26b" font-family="Lora,Georgia" font-weight="700" font-size="28">S</text><text x="160" y="150" text-anchor="middle" fill="#f4ead9" font-family="Lora,Georgia" font-weight="700" font-size="20" letter-spacing="6">SAFFRON</text></svg><figcaption><h3>Acrylic logo wall</h3><p>Backlit or halo-lit logo inside</p></figcaption></figure><figure class="mki"><svg viewBox="0 0 320 200" role="img" aria-hidden="true"><rect width="320" height="200" fill="#e9e5dc"></rect><rect x="0" y="176" width="320" height="24" fill="#c4baa9"></rect><path d="M110 176l20-150h60l20 150" fill="#2a2421"></path><rect x="134" y="40" width="52" height="16" fill="#E43D12"></rect><text x="160" y="51" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="7">TODAY'S SPECIAL</text><rect x="132" y="70" width="50" height="5" rx="2" fill="#d9cdbb"></rect><rect x="132" y="79" width="30" height="3" rx="1" fill="#8d8273"></rect><rect x="130.5" y="92" width="53" height="5" rx="2" fill="#d9cdbb"></rect><rect x="130.5" y="101" width="32" height="3" rx="1" fill="#8d8273"></rect><rect x="129" y="114" width="56" height="5" rx="2" fill="#d9cdbb"></rect><rect x="129" y="123" width="34" height="3" rx="1" fill="#8d8273"></rect><rect x="127.5" y="136" width="59" height="5" rx="2" fill="#d9cdbb"></rect><rect x="127.5" y="145" width="36" height="3" rx="1" fill="#8d8273"></rect></svg><figcaption><h3>Outdoor menu standee</h3><p>A-frame or totem at the entrance</p></figcaption></figure><figure class="mki"><svg viewBox="0 0 320 200" role="img" aria-hidden="true"><rect width="320" height="200" fill="#efe9df"></rect><rect x="40" y="150" width="240" height="50" fill="#a98763"></rect><rect x="40" y="144" width="240" height="10" fill="#8a6a4a"></rect><rect x="120" y="40" width="80" height="106" rx="6" fill="#fff" stroke="#d8cdbd" stroke-width="2"></rect><text x="160" y="66" text-anchor="middle" fill="#1c1614" font-family="Lora,Georgia" font-weight="700" font-size="22">12</text><rect x="138" y="76" width="44" height="44" fill="#111"></rect><rect x="142" y="80" width="12" height="12" fill="#fff"></rect><rect x="166" y="80" width="12" height="12" fill="#fff"></rect><rect x="142" y="104" width="12" height="12" fill="#fff"></rect><rect x="160" y="100" width="6" height="6" fill="#fff"></rect><rect x="170" y="108" width="6" height="6" fill="#fff"></rect><text x="160" y="136" text-anchor="middle" fill="#7a6a58" font-family="Roboto,Arial" font-size="7">Scan to order</text><rect x="130" y="146" width="60" height="6" fill="#d8cdbd"></rect></svg><figcaption><h3>Table number and QR menu stand</h3><p>Acrylic or wood, with QR to order</p></figcaption></figure><figure class="mki"><svg viewBox="0 0 320 200" role="img" aria-hidden="true"><rect width="320" height="200" fill="#d9dde0"></rect><rect x="70" y="10" width="180" height="190" fill="#bfd3dc" opacity=".8"></rect><rect x="70" y="10" width="180" height="190" fill="none" stroke="#6d7a80" stroke-width="6"></rect><path d="M160 10v190" stroke="#6d7a80" stroke-width="4"></path><circle cx="115" cy="60" r="20" fill="none" stroke="#fff" stroke-width="3"></circle><text x="115" y="67" text-anchor="middle" fill="#fff" font-family="Lora,Georgia" font-weight="700" font-size="18">S</text><text x="205" y="52" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="8">OPEN DAILY</text><text x="205" y="66" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-size="8">11 am – 11 pm</text><rect x="70" y="118" width="180" height="10" fill="#fff" opacity=".85"></rect><text x="115" y="160" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="9">PUSH</text><text x="205" y="160" text-anchor="middle" fill="#fff" font-family="Roboto,Arial" font-weight="700" font-size="9">PULL</text></svg><figcaption><h3>Glass door graphics</h3><p>Timings, logo and safety strip on glass</p></figcaption></figure></div>
  <p class="note">Illustrations show typical layouts with placeholder branding.</p>
 </div>
</section>

<!-- COMPLIANCE -->
<section class="sec" id="fssai">
 <div class="ctn">
  <h2 class="tt">FSSAI and Signboard Rules for Restaurants</h2>
  <p class="sub">These are the display rules that apply to restaurant signs and menu boards in India, and how we build each one into your signage.</p>
  <div class="nb">
   <aside class="ring">
    <svg viewBox="0 0 200 200" role="img" aria-label="9 display rules for restaurants in 3 groups">
     <circle cx="100" cy="100" r="80" fill="none" stroke="rgba(255,255,255,.1)" stroke-width="22"></circle>
     <g id="arcs"><circle cx="100" cy="100" r="80" fill="none" stroke="#E43D12" stroke-width="22" stroke-dasharray="164.5516081914556 502.6548245743669" transform="rotate(-90 100 100)"></circle><circle cx="100" cy="100" r="80" fill="none" stroke="#f7a184" stroke-width="22" stroke-dasharray="276.25268031909275 502.6548245743669" transform="rotate(30 100 100)"></circle><circle cx="100" cy="100" r="80" fill="none" stroke="#ffffff" stroke-width="22" stroke-dasharray="52.85053606381854 502.6548245743669" transform="rotate(230 100 100)"></circle></g>
     <text x="100" y="100" text-anchor="middle" fill="#fff" font-size="50" font-weight="700" font-family="Lora,Georgia,serif">9</text>
     <text x="100" y="126" text-anchor="middle" fill="rgba(255,255,255,.7)" font-size="13" font-family="Roboto,sans-serif">display rules</text>
    </svg>
    <p><strong style="color:#fff">9 display rules in 3 groups</strong> decide what goes on a restaurant's boards and menus. Food safety officers check them during inspections, and menus that miss them have to be reprinted.</p>
    <ul id="legend"><li style="display:flex;gap:9px;align-items:center"><i style="width:12px;height:12px;border-radius:3px;background:#E43D12;flex:none"></i>FSSAI licence and display board (3)</li><li style="display:flex;gap:9px;align-items:center"><i style="width:12px;height:12px;border-radius:3px;background:#f7a184;flex:none"></i>Menu cards and boards (5)</li><li style="display:flex;gap:9px;align-items:center"><i style="width:12px;height:12px;border-radius:3px;background:#ffffff;flex:none"></i>Signboard language (Karnataka) (1)</li></ul>
   </aside>
   <div>
    <table class="nt stack"><thead><tr><th>Source</th><th>Rule</th><th>How we build it in</th></tr></thead><tbody id="nbody"><tr><td data-l="Source"><span class="code">FSS Licensing Regs, 2011</span></td><td data-l="Rule">True copy of the FSSAI licence displayed at a prominent place in the premises</td><td data-l="How we build it in">Licence display frame near the entrance or counter</td></tr><tr><td data-l="Source"><span class="code">FSSAI amendment, 2018</span></td><td data-l="Rule">Food Safety Display Board at a prominent place in restaurants</td><td data-l="How we build it in">Food Safety Display Board in your brand style</td></tr><tr><td data-l="Source"><span class="code">FSSAI display board format</span></td><td data-l="Rule">Licence number, hygiene and safety tips, food safety declaration and consumer feedback options</td><td data-l="How we build it in">All four parts included in the board layout</td></tr><tr><td data-l="Source"><span class="code">L&amp;D Regs 2020, Reg 9(2)(b)</span></td><td data-l="Rule">Veg or non-veg logo against food items on menu cards and boards</td><td data-l="How we build it in">Correct green circle and brown triangle logos on every item</td></tr><tr><td data-l="Source"><span class="code">L&amp;D Regs 2020, Reg 9(2)(a)</span></td><td data-l="Rule">Allergen information against food items; easy-to-understand symbols allowed</td><td data-l="How we build it in">Allergen symbol set and key on the menu</td></tr><tr><td data-l="Source"><span class="code">L&amp;D Regs 2020, Reg 9(1)</span></td><td data-l="Rule">Central licence or 10+ outlets: calories (kcal per serving) and serving size against items</td><td data-l="How we build it in">Calorie and serving columns in menu templates</td></tr><tr><td data-l="Source"><span class="code">L&amp;D Regs 2020, Reg 9</span></td><td data-l="Rule">Chains above must also state that an average active adult requires 2,000 kcal energy per day</td><td data-l="How we build it in">Printed footer line on every menu board</td></tr><tr><td data-l="Source"><span class="code">L&amp;D Regs 2020, Reg 9(3)</span></td><td data-l="Rule">Exemptions: event caterers, premises open under 60 days a year, free self-serve condiments, special orders</td><td data-l="How we build it in">We check whether you are covered before adding calories</td></tr><tr><td data-l="Source"><span class="code">Karnataka Act 7 of 2024</span></td><td data-l="Rule">Name boards 60% in Kannada, with Kannada in the upper half; under challenge, with the High Court restraining precipitative action (March 2024)</td><td data-l="How we build it in">Kannada-first board layouts for Karnataka outlets</td></tr></tbody></table>
    <p class="src">Sources: <a href="https://www.pib.gov.in/PressReleasePage.aspx?PRID=1485027" target="_blank" rel="nofollow noopener noreferrer">PIB release on FSSAI display boards</a>, FSSAI's <a href="https://www.fssai.gov.in/upload/media/5a9e65363d866fssainewsfooddisplayfnb25022018.pdf" target="_blank" rel="nofollow noopener noreferrer">2018 licensing amendment</a>, the <a href="https://fssai.gov.in/upload/uploadfiles/files/Comp_Labelling%20Display_Version%20VIII_09_09_2025.pdf" target="_blank" rel="nofollow noopener noreferrer">FSS (Labelling and Display) Regulations, 2020</a>, <a href="https://dpal.karnataka.gov.in/storage/pdf-files/07of2024Kannadalanguage(E).pdf" target="_blank" rel="nofollow noopener noreferrer">Karnataka Act No. 07 of 2024</a> and <a href="https://thesouthfirst.com/karnataka/kannada-signage-rule-karnataka-high-court-directs-karnataka-not-to-take-precipitative-action-against-shops/" target="_blank" rel="nofollow noopener noreferrer">reporting on the High Court's interim order</a>. Rules change, so we check the current position before printing.</p>
   </div>
  </div>
 </div>
</section>

<!-- MENU BOARD BUILDER -->
<style>
.mbw{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.25fr);gap:40px;align-items:start}
.mbc{background:var(--card);border:1px solid var(--line);border-radius:20px;padding:26px}
.mbc h3{font-size:22px;font-weight:600;color:var(--p);margin-bottom:8px}
.mbc p{font-size:16px;color:var(--txt)}
.tg2{display:grid;gap:10px;margin-top:14px}
.tg2 label{display:flex;align-items:center;gap:12px;background:#fff;border:1.5px solid var(--line);border-radius:12px;padding:12px 14px;font-size:16px;cursor:pointer;min-height:48px}
.tg2 input{width:20px;height:20px;accent-color:var(--p);flex:none}
.tg2 small{display:block;color:var(--mute);font-size:13.5px}
.mbx{background:#15110f;border-radius:16px;padding:18px;box-shadow:0 18px 40px rgba(0,0,0,.18);color:#f4ead9}
.mbx .top{display:flex;justify-content:space-between;align-items:flex-end;border-bottom:1px solid rgba(255,255,255,.15);padding-bottom:10px;margin-bottom:8px;gap:10px;flex-wrap:wrap}
.mbx .kn{font-family:'Noto Sans Kannada',sans-serif;font-size:22px;color:#f3c26b;line-height:1.3}
.mbx .en{font-family:var(--h);font-size:22px;font-weight:700;color:#fff}
.mbx .en small{display:block;font-family:var(--b);font-size:12px;color:#bba98f;font-weight:400;letter-spacing:2px}
.mi{display:grid;grid-template-columns:22px minmax(0,1fr) auto;gap:10px;align-items:center;padding:9px 0;border-bottom:1px dashed rgba(255,255,255,.12)}
.mi:last-of-type{border:0}
.vg{width:18px;height:18px;border:2px solid;display:grid;place-items:center;border-radius:3px}
.vg.v{border-color:#2e9e4f}.vg.v i{width:9px;height:9px;border-radius:50%;background:#2e9e4f}
.vg.n{border-color:#8b4a1e}.vg.n i{width:0;height:0;border-left:5px solid transparent;border-right:5px solid transparent;border-bottom:9px solid #8b4a1e}
.mi b{font-size:16px;color:#fff;font-weight:500}
.mi small{display:block;font-size:12.5px;color:#bba98f}
.mi .al{display:inline-flex;gap:4px;margin-left:6px;vertical-align:middle}
.mi .al span{font-size:10.5px;font-weight:700;background:#3a2f28;color:#f3c26b;border-radius:4px;padding:1px 5px}
.mi em{font-style:normal;font-weight:700;color:#f3c26b;font-size:16px}
.kc{font-size:12px;color:#9fd2a8;margin-left:6px}
.mbf{margin-top:10px;font-size:12px;color:#bba98f;line-height:1.5}
.mbl{display:flex;flex-wrap:wrap;gap:10px;margin-top:10px;font-size:12px;color:#bba98f}
.mbl span{display:inline-flex;align-items:center;gap:5px}
@media(max-width:991.98px){.mbw{grid-template-columns:1fr}}
</style>
<section class="sec g" id="menu-board">
 <div class="ctn">
  <h2 class="tt">FSSAI-Ready Menu Board Builder</h2>
  <p class="sub">See what your menu board must show. Tell us about your restaurant and the preview adds what the rules require: veg/non-veg logos and allergens for everyone, calories for chains, and Kannada-first names in Karnataka.</p>
  <div class="mbw">
   <div class="mbc">
    <h3>Your restaurant</h3>
    <p>Tick what applies to see the board change.</p>
    <div class="tg2">
     <label><input type="checkbox" id="o10"><span>10 or more outlets, or a central FSSAI licence<small>Calories per serving, serving size and the 2,000 kcal statement become mandatory.</small></span></label>
     <label><input type="checkbox" id="ka" checked=""><span>Outlet in Karnataka<small>Name board in Kannada first, in the upper half (Act 7 of 2024).</small></span></label>
     <label><input type="checkbox" id="al" checked=""><span>Show allergens as symbols<small>Allergen information is required; symbols are allowed.</small></span></label>
    </div>
   </div>
   <div class="mbx" id="mbx" role="img" aria-label="Preview of a menu board with the required FSSAI information"><div class="top"><div><div class="kn">ಕನ್ನಡ ಹೆಸರು</div><div class="en">SAFFRON<small>ALL-DAY DINING</small></div></div><div style="font-size:12px;color:#bba98f">Mains</div></div><div class="mi"><span class="vg v" title="Vegetarian"><i></i></span><div><b>Paneer Tikka</b><span class="al"><span>M</span></span><small></small></div><em>₹290</em></div><div class="mi"><span class="vg n" title="Non-vegetarian"><i></i></span><div><b>Chicken Biryani</b><span class="al"><span>G</span></span><small></small></div><em>₹340</em></div><div class="mi"><span class="vg v" title="Vegetarian"><i></i></span><div><b>Masala Dosa</b><span class="al"><span>G</span><span>N</span></span><small></small></div><em>₹160</em></div><div class="mi"><span class="vg n" title="Non-vegetarian"><i></i></span><div><b>Fish Curry</b><span class="al"><span>F</span></span><small></small></div><em>₹320</em></div><div class="mbl"><span><b style="background:#3a2f28;color:#f3c26b;border-radius:4px;padding:0 5px">M</b>Milk</span><span><b style="background:#3a2f28;color:#f3c26b;border-radius:4px;padding:0 5px">G</b>Gluten</span><span><b style="background:#3a2f28;color:#f3c26b;border-radius:4px;padding:0 5px">N</b>Nuts</span><span><b style="background:#3a2f28;color:#f3c26b;border-radius:4px;padding:0 5px">F</b>Fish</span><span><span class="vg v" title="Vegetarian"><i></i></span> Veg</span><span><span class="vg n" title="Non-vegetarian"><i></i></span> Non-veg</span></div></div>
  </div>
 </div>
</section>

<!-- SPECS -->
<section class="sec" id="specs">
 <div class="ctn">
  <h2 class="tt">Restaurant Sign Board Specifications: Sizes, Materials &amp; Lighting</h2>
  <p class="sub">Typical builds for each kind of restaurant sign. Every size and finish is customised to your outlet frontage and brand.</p>
  <table class="spec stack">
   <thead><tr><th>Sign</th><th>Common sizes</th><th>Material</th><th>Mounting</th><th>Finish / lighting</th></tr></thead>
   <tbody id="spec"><tr><td data-l="Sign">LED name board</td><td data-l="Common sizes">6×2 ft to 30×4 ft; custom to frontage</td><td data-l="Material">ACP fascia with acrylic 3D letters</td><td data-l="Mounting">MS frame on facade</td><td data-l="Finish / lighting">Front-lit, back-lit or halo LED</td></tr><tr><td data-l="Sign">Neon-style LED sign</td><td data-l="Common sizes">2×1 ft to 8×4 ft</td><td data-l="Material">Silicone LED neon on clear acrylic</td><td data-l="Mounting">Wall studs or hanging</td><td data-l="Finish / lighting">Single or multi-colour, dimmable</td></tr><tr><td data-l="Sign">Digital menu board</td><td data-l="Common sizes">32 to 65 in screens, 1 to 4 screens</td><td data-l="Material">Commercial LCD panels</td><td data-l="Mounting">Wall, ceiling or floor stand</td><td data-l="Finish / lighting">CMS-controlled, 16–24 hr rated</td></tr><tr><td data-l="Sign">Printed menu board</td><td data-l="Common sizes">24×36 in to 72×36 in</td><td data-l="Material">Backlit film, acrylic or ACP</td><td data-l="Mounting">Wall or hanging</td><td data-l="Finish / lighting">LED lightbox or front-lit</td></tr><tr><td data-l="Sign">FSSAI licence and display board</td><td data-l="Common sizes">A4 to 24×36 in</td><td data-l="Material">Acrylic, sunboard or framed print</td><td data-l="Mounting">Wall, at eye level</td><td data-l="Finish / lighting">UV print in brand colours</td></tr><tr><td data-l="Sign">Outdoor menu standee</td><td data-l="Common sizes">2×3 ft to 2×5 ft</td><td data-l="Material">ACP, wood or MS frame</td><td data-l="Mounting">Freestanding A-frame or totem</td><td data-l="Finish / lighting">UV print or chalkboard panel</td></tr><tr><td data-l="Sign">Logo wall</td><td data-l="Common sizes">2 to 8 ft wide</td><td data-l="Material">Acrylic, MS, SS or wood</td><td data-l="Mounting">Wall studs or spacers</td><td data-l="Finish / lighting">Halo or front LED</td></tr><tr><td data-l="Sign">Table number / QR stand</td><td data-l="Common sizes">4×6 in to 5×7 in</td><td data-l="Material">Acrylic, wood or metal</td><td data-l="Mounting">Table-top</td><td data-l="Finish / lighting">UV print with QR</td></tr></tbody>
  </table>
  <p class="note">Sizes are typical starting points. Outdoor signs may need local permission; we check this for each outlet.</p>
 </div>
</section>

<!-- ZONES -->
<section class="sec g" id="zones">
 <div class="ctn">
  <h2 class="tt">Restaurant Signage Planner: Signs Needed in Each Zone</h2>
  <p class="sub">We plan restaurant signage in six zones. Choose a zone to see the sign schedule we start from; boxes marked in orange are required by FSSAI or state rules.</p>
  <div class="zt" role="tablist" id="zt"><button role="tab" aria-selected="true" data-i="0">Street front</button><button role="tab" aria-selected="false" data-i="1">Entrance and waiting</button><button role="tab" aria-selected="false" data-i="2">Order counter</button><button role="tab" aria-selected="false" data-i="3">Dining area</button><button role="tab" aria-selected="false" data-i="4">Compliance and safety</button><button role="tab" aria-selected="false" data-i="5">Kitchen and back of house</button></div>
  <div class="zp" role="tabpanel" id="zp" aria-live="polite"><div><h3>Street front</h3><p class="who">What passers-by see, often from a vehicle or across the road.</p><p style="margin:22px 0 0;font-weight:500;font-size:15px">Signage density</p><div class="zb"><i style="width:75%"></i></div><p style="font-size:15px;color:var(--mute)">6 sign types in a typical schedule</p><p style="font-size:15px;color:var(--mute);margin-top:18px">Orange boxes are required by FSSAI, fire safety or state rules.</p></div><ul class="zl"><li class="">LED name board</li><li class="cr">Kannada-first lettering (Karnataka)</li><li class="">Projecting or blade sign</li><li class="">Outdoor menu standee</li><li class="">Timings and delivery app stickers</li><li class="">Parking and valet signs</li></ul></div>
 </div>
</section>

<!-- STATIC VS DIGITAL -->
<style>
.vs{display:grid;grid-template-columns:minmax(0,1.3fr) repeat(2,minmax(0,1fr));border:1px solid var(--line);border-radius:20px;overflow:hidden;background:#fff}
.vs div{padding:16px 20px;border-bottom:1px solid var(--line);font-size:16.5px;color:var(--txt)}
.vs .h{background:var(--dark2);color:#fff;font-family:var(--h);font-weight:600;font-size:19px}
.vs .h.o{background:var(--p)}
.vs .k{font-weight:700;color:var(--ink)}
@media(max-width:700px){.vs{grid-template-columns:1fr 1fr}.vs .k{grid-column:1/-1;background:var(--light);padding:10px 16px}.vs .h0{display:none}}
</style>
<section class="sec" id="digital-vs-static">
 <div class="ctn">
  <h2 class="tt">Digital Menu Boards vs Printed Menu Boards</h2>
  <p class="sub">Both have a place. This is how they compare for a typical restaurant, so you can choose, or combine them.</p>
  <div class="vs" id="vs"><div class="h h0"></div><div class="h o">Digital menu board</div><div class="h">Printed menu board</div><div class="k">Changing prices and specials</div><div>Minutes, from a phone</div><div>Reprint every time</div><div class="k">Upfront cost</div><div>Higher (screens and software)</div><div>Lower</div><div class="k">Running cost</div><div>Electricity and software licence</div><div>Reprinting and replacing</div><div class="k">Meal-time menus</div><div>Switch automatically</div><div>Separate boards needed</div><div class="k">Food photos and video</div><div>Video, animation, live offers</div><div>Still photos only</div><div class="k">Multi-outlet control</div><div>One dashboard for all outlets</div><div>Ship prints to each outlet</div><div class="k">Best for</div><div>QSRs, cafés, chains, food courts</div><div>Fixed menus, fine dining, small outlets</div></div>
 </div>
</section>

<!-- MATERIALS -->
<section class="sec g" id="materials">
 <div class="ctn">
  <h2 class="tt">Best Materials for Restaurant Sign Boards Compared</h2>
  <p class="sub">Restaurant signs face kitchen heat, grease, street dust and long hours of lighting. This is how the options compare, scored 1 to 5 from our project experience.</p>
  <div class="mt" id="mt"><div class="mr h"><div>Material and best use</div><div>Durability</div><div>Visual impact</div><div>Cost-efficiency</div><div>Easy to update</div></div><div class="mr"><div><b>Acrylic 3D letters with LED</b><small>Most restaurant name boards</small></div><div><span class="ml">Durability</span><div class="bar " role="img" aria-label="Durability: 4 out of 5"><i style="width:80%"></i></div></div><div><span class="ml">Visual impact</span><div class="bar k" role="img" aria-label="Visual impact: 4 out of 5"><i style="width:80%"></i></div></div><div><span class="ml">Cost-efficiency</span><div class="bar " role="img" aria-label="Cost-efficiency: 4 out of 5"><i style="width:80%"></i></div></div><div><span class="ml">Easy to update</span><div class="bar " role="img" aria-label="Easy to update: 3 out of 5"><i style="width:60%"></i></div></div></div><div class="mr"><div><b>LED neon on acrylic</b><small>Cafés, bars and selfie walls</small></div><div><span class="ml">Durability</span><div class="bar " role="img" aria-label="Durability: 3 out of 5"><i style="width:60%"></i></div></div><div><span class="ml">Visual impact</span><div class="bar k" role="img" aria-label="Visual impact: 5 out of 5"><i style="width:100%"></i></div></div><div><span class="ml">Cost-efficiency</span><div class="bar " role="img" aria-label="Cost-efficiency: 4 out of 5"><i style="width:80%"></i></div></div><div><span class="ml">Easy to update</span><div class="bar " role="img" aria-label="Easy to update: 2 out of 5"><i style="width:40%"></i></div></div></div><div class="mr"><div><b>Stainless steel or brass letters</b><small>Fine dining and premium outlets</small></div><div><span class="ml">Durability</span><div class="bar " role="img" aria-label="Durability: 5 out of 5"><i style="width:100%"></i></div></div><div><span class="ml">Visual impact</span><div class="bar k" role="img" aria-label="Visual impact: 5 out of 5"><i style="width:100%"></i></div></div><div><span class="ml">Cost-efficiency</span><div class="bar " role="img" aria-label="Cost-efficiency: 2 out of 5"><i style="width:40%"></i></div></div><div><span class="ml">Easy to update</span><div class="bar " role="img" aria-label="Easy to update: 1 out of 5"><i style="width:20%"></i></div></div></div><div class="mr"><div><b>ACP with vinyl print</b><small>Budget fascia boards</small></div><div><span class="ml">Durability</span><div class="bar " role="img" aria-label="Durability: 3 out of 5"><i style="width:60%"></i></div></div><div><span class="ml">Visual impact</span><div class="bar k" role="img" aria-label="Visual impact: 2 out of 5"><i style="width:40%"></i></div></div><div><span class="ml">Cost-efficiency</span><div class="bar " role="img" aria-label="Cost-efficiency: 5 out of 5"><i style="width:100%"></i></div></div><div><span class="ml">Easy to update</span><div class="bar " role="img" aria-label="Easy to update: 4 out of 5"><i style="width:80%"></i></div></div></div><div class="mr"><div><b>Backlit film lightbox</b><small>Printed menu boards</small></div><div><span class="ml">Durability</span><div class="bar " role="img" aria-label="Durability: 3 out of 5"><i style="width:60%"></i></div></div><div><span class="ml">Visual impact</span><div class="bar k" role="img" aria-label="Visual impact: 3 out of 5"><i style="width:60%"></i></div></div><div><span class="ml">Cost-efficiency</span><div class="bar " role="img" aria-label="Cost-efficiency: 4 out of 5"><i style="width:80%"></i></div></div><div><span class="ml">Easy to update</span><div class="bar " role="img" aria-label="Easy to update: 4 out of 5"><i style="width:80%"></i></div></div></div><div class="mr"><div><b>Digital LCD / LED screens</b><small>Menu boards and promotions</small></div><div><span class="ml">Durability</span><div class="bar " role="img" aria-label="Durability: 4 out of 5"><i style="width:80%"></i></div></div><div><span class="ml">Visual impact</span><div class="bar k" role="img" aria-label="Visual impact: 4 out of 5"><i style="width:80%"></i></div></div><div><span class="ml">Cost-efficiency</span><div class="bar " role="img" aria-label="Cost-efficiency: 2 out of 5"><i style="width:40%"></i></div></div><div><span class="ml">Easy to update</span><div class="bar " role="img" aria-label="Easy to update: 5 out of 5"><i style="width:100%"></i></div></div></div></div>
 </div>
</section>

<!-- DIGITAL -->
<section class="sec d" id="digital">
 <div class="ctn">
  <h2 class="tt">Digital Signage for Restaurants, Cafés and QSRs</h2>
  <p class="sub">Change prices, specials and meal-time menus in minutes, with no reprinting. We supply the screens, set up the content system and design the first menus for you.</p>
  <div class="dg" id="dg"><article class="dc"><img src="https://brandsignages.com/frontend/Images/restaurant-signage2.webp" alt="Digital Menu Boards for restaurants" loading="lazy" width="500" height="313"><div><h3>Digital Menu Boards</h3><p>Single or multi-screen menus with photos, prices and veg/non-veg logos.</p></div></article><article class="dc"><img src="https://brandsignages.com/frontend/Images/restaurant-signage3.webp" alt="Food Display Screens for restaurants" loading="lazy" width="500" height="313"><div><h3>Food Display Screens</h3><p>Video loops of your signature dishes to build appetite in the queue.</p></div></article><article class="dc"><img src="https://brandsignages.com/frontend/Images/restaurant-signage6.webp" alt="Promotion &amp; Offers for restaurants" loading="lazy" width="500" height="313"><div><h3>Promotion &amp; Offers</h3><p>Combos, happy hours and festival offers scheduled by time and day.</p></div></article><article class="dc"><img src="https://brandsignages.com/frontend/Images/restaurant-signage4.webp" alt="Customer Feedback for restaurants" loading="lazy" width="500" height="313"><div><h3>Customer Feedback</h3><p>Touch and QR feedback that turns happy diners into online reviews.</p></div></article></div>
 </div>
</section>

<!-- PROCESS -->
<section class="sec" id="process">
 <div class="ctn">
  <h2 class="tt">How We Deliver Restaurant Signage</h2>
  <p class="sub">Six stages from your first message to opening day. Standard sign boards are usually installed within 5 to 10 days of design approval.</p>
  <ol class="st" id="steps"><li><h3>Brief and site photos</h3><p>Share your logo, menu and outlet photos; we check frontage size and local rules.</p><em>Day 1</em></li><li><h3>Design and menu layout</h3><p>Sign board design plus a menu board layout with FSSAI details placed.</p><em>Day 2–4</em></li><li><h3>Approval and samples</h3><p>You approve the artwork, colours and lighting; samples for premium finishes.</p><em>Day 4–5</em></li><li><h3>Fabrication</h3><p>LED letters, neon, boards and screens prepared in our Bangalore unit.</p><em>Day 5–8</em></li><li><h3>Installation</h3><p>Fitted outside service hours, with screens set up and content loaded.</p><em>Day 8–10</em></li><li><h3>Content and support</h3><p>Menu updates, offer designs and screen support after opening.</p><em>Ongoing</em></li></ol>
 </div>
</section>

<!-- CASE STUDIES -->
<section class="sec g" id="case-studies">
 <div class="ctn">
  <h2 class="tt">Recent Sign Board Projects</h2>
  <p class="sub">Sign board projects delivered by the same design, fabrication and installation team.</p>
  <div class="csx3" id="cs"><a class="cc" href="https://brandsignages.com/case-studies/cafe-mocha-sign-board"><div class="im"><img src="https://brandsignages.com/frontend/Images/led-sign-board/cafe-mocha-led-sign-board.webp" alt="Café Mocha sign board by Brand Signages" loading="lazy" width="600" height="340"></div><div class="tx2"><h3>Café Mocha</h3><p>Illuminated LED sign board for a café.</p><b>View case study →</b></div></a><a class="cc" href="https://brandsignages.com/case-studies/medplus-pharmacy-sign-board"><div class="im"><img src="https://brandsignages.com/frontend/Images/case-studies/medplus-shop-name-board.webp" alt="MedPlus Pharmacy sign board by Brand Signages" loading="lazy" width="600" height="340"></div><div class="tx2"><h3>MedPlus Pharmacy</h3><p>Uniform illuminated name boards across a multi-store chain.</p><b>View case study →</b></div></a><a class="cc" href="https://brandsignages.com/case-studies/tanishq-sign-board"><div class="im"><img src="https://brandsignages.com/frontend/Images/led-sign-board/tanishq-led-sign-board.webp" alt="Tanishq Showroom sign board by Brand Signages" loading="lazy" width="600" height="340"></div><div class="tx2"><h3>Tanishq Showroom</h3><p>Premium LED sign board for a jewellery showroom.</p><b>View case study →</b></div></a><a class="cc" href="https://brandsignages.com/case-studies/titan-showroom-sign-board"><div class="im"><img src="https://brandsignages.com/frontend/Images/led-sign-board/led-sign-board-titan-watch.webp" alt="Titan Showroom sign board by Brand Signages" loading="lazy" width="600" height="340"></div><div class="tx2"><h3>Titan Showroom</h3><p>LED sign board for a Titan watch showroom.</p><b>View case study →</b></div></a><a class="cc" href="https://brandsignages.com/case-studies/fortis-hospital-sign-board"><div class="im"><img src="https://brandsignages.com/frontend/Images/case-studies/fortis-hospital-name-board.webp" alt="Fortis Hospital sign board by Brand Signages" loading="lazy" width="600" height="340"></div><div class="tx2"><h3>Fortis Hospital</h3><p>Acrylic LED name board in the exact brand green, installed at height.</p><b>View case study →</b></div></a><a class="cc" href="https://brandsignages.com/case-studies/prestidge-group-sign-board"><div class="im"><img src="https://brandsignages.com/frontend/Images/led-sign-board/prestidge-group-sign-board.webp" alt="Prestige Office sign board by Brand Signages" loading="lazy" width="600" height="340"></div><div class="tx2"><h3>Prestige Office</h3><p>Corporate sign board for a Prestige Group office.</p><b>View case study →</b></div></a></div>
  <div class="csall"><a class="hbtn" href="https://brandsignages.com/case-studies">View All Case Studies <span class="ar">→</span></a></div>
 </div>
</section>

<!-- TESTIMONIALS -->
<section class="sec d">
 <div class="ctn">
  <h2 class="tt">Feedback from Our Valuable Clients</h2>
  <p class="sub">What restaurant and café owners say after working with us.</p>
  <div class="tg" id="tq"><blockquote class="tq"><p>The digital menu boards transformed the way we present our dishes. Customers love the vibrant visuals, and updating menus has never been easier — we now change our daily specials in minutes from our phone.</p><footer><b>Sarah</b>Café Owner</footer></blockquote><blockquote class="tq"><p>We've seen a noticeable increase in sales since installing the digital signage. Highlighting our combo offers and seasonal dishes with vibrant visuals has significantly boosted our average ticket value per customer.</p><footer><b>Pooja Singh</b>Fusion Cuisine Restaurant Owner</footer></blockquote><blockquote class="tq"><p>Our branding really comes alive with the digital displays. The neon entrance board and interior screen combination has helped us stand out in a very crowded market and become a recognisable destination in the area.</p><footer><b>Ishika</b>Bistro Owner</footer></blockquote><blockquote class="tq"><p>The ability to make real-time updates across all our franchise locations from a single dashboard has saved us enormous time and printing costs. Highly recommend Brand Signages for any multi-outlet F&amp;B operation.</p><footer><b>Namrata</b>Fast-Food Chain Manager</footer></blockquote></div>
 </div>
</section>

<!-- FAQ -->
<section class="sec" id="faq">
 <div class="ctn">
  <h2 class="tt">Restaurant Signage FAQs</h2>
  <p class="sub">Answers to the questions restaurant owners and chain operators ask us most.</p>
  <div class="fq" id="fq"><details open=""><summary>What must a restaurant display under FSSAI rules?</summary><div><p>A restaurant must display a true copy of its FSSAI licence at a prominent place and a Food Safety Display Board. Under the Labelling and Display Regulations, 2020, menu cards and menu boards must show the veg or non-veg logo and allergen information against each item. Restaurants with a central licence or 10 or more outlets must also show calories per serving and the serving size. See the <a href="#fssai">rules table</a> above.</p></div></details><details><summary>Do restaurant menu boards need to show calories?</summary><div><p>Only for food service establishments with a central FSSAI licence or outlets at 10 or more locations. They must mention the calorific value in kcal per serving and the serving size against items on menu cards, boards or booklets, and display that an average active adult requires 2,000 kcal energy per day. Try the <a href="#menu-board">menu board builder</a> to see the difference.</p></div></details><details><summary>Is a Kannada name board mandatory for restaurants in Bengaluru?</summary><div><p>The Kannada Language Comprehensive Development (Amendment) Act, 2024 requires name boards of commercial establishments and hotels to be 60% in Kannada, with Kannada in the upper half. The rule has been challenged, and in March 2024 the Karnataka High Court told the state not to take precipitative action while it hears the case. Most businesses in Karnataka now design Kannada-first boards to be safe.</p></div></details><details><summary>What is the price of a restaurant sign board?</summary><div><p>The price depends on size, material and lighting. LED name boards are usually priced per square foot, neon signs by size and complexity, and digital menu boards by screen size and number of screens. We give a free itemised quote from your outlet photos and brand guidelines.</p></div></details><details><summary>Can digital menu boards change by time of day?</summary><div><p>Yes. Content can be scheduled to switch automatically between breakfast, lunch and dinner menus, and specials, prices and sold-out items can be updated from a phone or computer.</p></div></details><details><summary>Can you manage menu boards across multiple outlets?</summary><div><p>Yes. A central content management system lets franchise and chain operators update menus, prices and promotions across all outlets from one dashboard.</p></div></details><details><summary>How long does restaurant signage take to install?</summary><div><p>Standard restaurant sign boards are usually produced and installed within 5 to 10 days of design approval. Digital menu board systems, including hardware, content setup and installation, usually take 7 to 14 days.</p></div></details><details><summary>Which sign board is best for a restaurant front?</summary><div><p>For most restaurants, 3D LED channel letters or an acrylic LED board on an ACP fascia give the best mix of night visibility, durability and cost. Neon-style LED signs work well for cafés and bars, and stainless steel or brass letters suit fine dining.</p></div></details></div>
 </div>
</section>

<!-- CTA -->
<section class="cta">
 <div class="ctn">
  <h2>Get a Restaurant Sign Board That Fills Tables</h2>
  <p>Send us a photo of your frontage and your menu. We'll come back with a design, an FSSAI-ready menu board layout and an itemised quote.</p>
  <div class="r"><a class="hbtn" href="https://brandsignages.com/contact-us">Get a Quote <span class="ar">→</span></a><a class="hbtn w" href="tel:+918006606080">Call +91 80066 06080</a></div>
 </div>
</section>

<!-- RELATED -->
<section class="sec g">
 <div class="ctn">
  <h2 class="tt">Our Specialized Solutions</h2>
  <p class="sub">More signage from Brand Signages for food, retail and hospitality.</p>
  <div class="rel" id="rel"><a href="https://brandsignages.com/led-acrylic-3d-glow-sign-board"><img src="https://brandsignages.com/frontend/Images/led-name-boards.webp" alt="LED Sign Board" loading="lazy" width="400" height="250"><div><h3>LED Sign Board</h3><p>Advanced 2nd gen LED sign boards</p></div></a><a href="https://brandsignages.com/name-board-designs-for-shops-bangalore"><img src="https://brandsignages.com/frontend/Images/shop-name-boards.webp" alt="Shop Name Board" loading="lazy" width="400" height="250"><div><h3>Shop Name Board</h3><p>Modern shop name boards</p></div></a><a href="https://brandsignages.com/hotel-sign-board"><img src="https://brandsignages.com/frontend/Images/hotel-restaurant-signs.webp" alt="Hotel Sign Board" loading="lazy" width="400" height="250"><div><h3>Hotel Sign Board</h3><p>Hotel signage from facade to suite</p></div></a><a href="https://brandsignages.com/led-name-board-for-shop"><img src="https://brandsignages.com/frontend/Images/led-shop-name-board.webp" alt="LED Shop Name Board" loading="lazy" width="400" height="250"><div><h3>LED Shop Name Board</h3><p>Premium LED boards for shops</p></div></a></div>
 </div>
</section>
</div>
<script>
{
const $=id=>document.getElementById(id);
const Z=[['Street front','What passers-by see, often from a vehicle or across the road.',75,['LED name board','Kannada-first lettering (Karnataka)','Projecting or blade sign','Outdoor menu standee','Timings and delivery app stickers','Parking and valet signs'],['Kannada-first lettering (Karnataka)']],
['Entrance and waiting','Where diners decide to stay and wait.',60,['Door graphics and push/pull','Opening hours','Queue and waiting screens','Neon or selfie wall','Reservation desk sign'],[]],
['Order counter','The busiest spot in a QSR or café.',95,['Digital or printed menu board','Veg/non-veg logos on every item','Allergen symbols and key','Calories and serving size (10+ outlets)','2,000 kcal statement (10+ outlets)','Combo and offer displays','Order and pick-up signs'],['Veg/non-veg logos on every item','Allergen symbols and key','Calories and serving size (10+ outlets)','2,000 kcal statement (10+ outlets)']],
['Dining area','Where the brand experience is built.',70,['Logo wall','Table numbers','QR menu stands','Feature walls and murals','Feedback boards','Wi-Fi and payment signs'],[]],
['Compliance and safety','Displays checked during inspections.',85,['FSSAI licence frame','Food Safety Display Board','Hand-wash signs','Fire exit signs','Fire extinguisher signs','No smoking signs'],['FSSAI licence frame','Food Safety Display Board','Fire exit signs']],
['Kitchen and back of house','Staff-only areas with hygiene needs.',55,['Staff-only signs','Hygiene and hand-wash instructions','Veg and non-veg prep area labels','Cold store and dry store labels','Gas and electrical danger signs'],['Gas and electrical danger signs']]];
const zt=$('zt'),zp=$('zp');
zt.innerHTML=Z.map((z,i)=>`<button role="tab" aria-selected="${i==0}" data-i="${i}">${z[0]}</button>`).join('');
function show(i){const z=Z[i];[...zt.children].forEach((b,j)=>b.setAttribute('aria-selected',j==i));
zp.innerHTML=`<div><h3>${z[0]}</h3><p class="who">${z[1]}</p><p style="margin:22px 0 0;font-weight:500;font-size:15px">Signage density</p><div class="zb"><i style="width:${z[2]}%"></i></div><p style="font-size:15px;color:var(--mute)">${z[3].length} sign types in a typical schedule</p><p style="font-size:15px;color:var(--mute);margin-top:18px">Orange boxes are required by FSSAI, fire safety or state rules.</p></div><ul class="zl">${z[3].map(s=>`<li class="${z[4].includes(s)?'cr':''}">${s}</li>`).join('')}</ul>`}
zt.addEventListener('click',e=>{const b=e.target.closest('button');if(b)show(+b.dataset.i)});
show(0);

const IT=[['Paneer Tikka','250 g',1,['M'],320,'₹290'],['Chicken Biryani','400 g',0,['G'],690,'₹340'],['Masala Dosa','1 piece',1,['G','N'],410,'₹160'],['Fish Curry','300 g',0,['F'],380,'₹320']];
const AL={M:'Milk',G:'Gluten',N:'Nuts',F:'Fish'};
const vg=v=>`<span class="vg ${v?'v':'n'}" title="${v?'Vegetarian':'Non-vegetarian'}"><i></i></span>`;
function mb(){const o10=$('o10').checked,ka=$('ka').checked,al=$('al').checked;
$('mbx').innerHTML=`<div class="top"><div>${ka?'<div class="kn">ಕನ್ನಡ ಹೆಸರು</div>':''}<div class="en">SAFFRON<small>ALL-DAY DINING</small></div></div><div style="font-size:12px;color:#bba98f">Mains</div></div>`+
IT.map(i=>`<div class="mi">${vg(i[2])}<div><b>${i[0]}</b>${al?`<span class="al">${i[3].map(x=>`<span>${x}</span>`).join('')}</span>`:''}<small>${o10?`${i[1]} · <span class="kc">${i[4]} kcal</span>`:''}${!al?`Contains: ${i[3].map(x=>AL[x]).join(', ')}`:''}</small></div><em>${i[5]}</em></div>`).join('')+
`<div class="mbl">${al?Object.keys(AL).map(k=>`<span><b style="background:#3a2f28;color:#f3c26b;border-radius:4px;padding:0 5px">${k}</b>${AL[k]}</span>`).join(''):''}<span>${vg(1)} Veg</span><span>${vg(0)} Non-veg</span></div>`+
(o10?'<div class="mbf">An average active adult requires 2,000 kcal energy per day; however, calorie needs may vary.</div>':'')}
['o10','ka','al'].forEach(id=>$(id).addEventListener('change',mb));mb();
}
</script>


@endsection