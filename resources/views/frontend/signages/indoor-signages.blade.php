@extends('frontend.layout.appLayout')
@section('content')


<style>
.isg{--pri:#E43D12;--pri-d:#c2320d;--pri-l:#fdece7;--blue:#0D6EFD;--blue-l:#e8f1ff;--ink:#212529;--ink2:#495057;--mute:#6c757d;--line:#dee2e6;--soft:#f8f9fa;--dark:#14171c;--r:12px;
  color:var(--ink);font-family:'Roboto',sans-serif;font-size:16px;line-height:1.65;position:relative;width:100%;max-width:100%;overflow-x:hidden;-webkit-text-size-adjust:100%;text-size-adjust:100%}
.isg *,.isg *::before,.isg *::after{box-sizing:border-box}
.isg img{max-width:100%;height:auto;display:block}
.isg a{color:inherit}
.isg h1,.isg h2,.isg h3,.isg h4{font-family:'Lora',serif;line-height:1.25;margin:0 0 .6em;font-weight:700;color:var(--ink)}
.isg h1{font-size:clamp(30px,4vw,46px)}
.isg h2{font-size:clamp(26px,3vw,38px)}
.isg h3{font-size:clamp(18px,1.8vw,21px)}
.isg p{margin:0 0 1em}
.isg p a,.isg li a{color:var(--pri);text-decoration:none}
.isg p a:hover,.isg li a:hover{text-decoration:underline}
.d-wrap{max-width:96%;margin:0 auto;padding:0 20px}
.d-sec{padding:76px 0}
.d-soft{background:var(--soft)}
.d-blue{background:linear-gradient(180deg,#f4f8ff,#fff)}
.d-dark{background:var(--dark);color:#dee2e6}
.d-dark h2,.d-dark h3{color:#fff}
.d-eye{display:inline-block;font-size:13px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:var(--pri);margin-bottom:10px}
.d-dark .d-eye{color:#ff7a5a}
.d-lead{font-size:18px;color:var(--ink2);max-width:780px}
.d-dark .d-lead{color:#ced4da}
.d-head{text-align:center;margin:0 auto 44px;max-width:820px}
.d-head .d-lead{margin:0 auto}
.d-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:13px 24px;border-radius:8px;font-weight:500;font-size:16px;text-decoration:none;border:2px solid transparent;transition:background .15s,color .15s,transform .15s;cursor:pointer}
.d-btn:hover{transform:translateY(-2px)}
.d-btn.pri{background:var(--pri);color:#fff}.d-btn.pri:hover{background:var(--pri-d)}
.d-btn.sec{border-color:var(--pri);color:var(--pri);background:transparent}.d-btn.sec:hover{background:var(--pri);color:#fff}
.d-dark .d-btn.sec,.d-cta .d-btn.sec{border-color:#fff;color:#fff}.d-dark .d-btn.sec:hover,.d-cta .d-btn.sec:hover{background:#fff;color:var(--ink)}
.d-btns{display:flex;flex-wrap:wrap;gap:12px}
.d-grid{display:grid;gap:24px}
.d-grid>*,.d-split>*{min-width:0}
.g2{grid-template-columns:repeat(2,1fr)}.g3{grid-template-columns:repeat(3,1fr)}.g4{grid-template-columns:repeat(4,1fr)}.g6{grid-template-columns:repeat(6,1fr)}
@media(max-width:960px){.g3,.g4{grid-template-columns:repeat(2,1fr)}.g6{grid-template-columns:repeat(3,1fr)}}
@media(max-width:600px){.g2,.g3,.g4{grid-template-columns:1fr}.g6{grid-template-columns:repeat(2,1fr)}}
.d-split{display:grid;grid-template-columns:1fr 1fr;gap:52px;align-items:center}
@media(max-width:900px){.d-split{grid-template-columns:1fr;gap:28px}}
.ico{width:52px;height:52px;border-radius:12px;display:grid;place-items:center;background:var(--pri-l);color:var(--pri);flex:none}
.ico.b{background:var(--blue-l);color:var(--blue)}
.d-dark .ico{background:rgba(228,61,18,.16);color:#ff7a5a}
.ico svg{width:26px;height:26px}

/* hero */
.d-hero{padding:56px 0 0;background:radial-gradient(1200px 500px at 85% 0%,#fff1ec 0%,#fff 60%)}
.d-bc{font-size:13px;color:var(--mute);margin-bottom:16px}.d-bc a{text-decoration:none}.d-bc a:hover{color:var(--pri)}
.d-hero-g{display:grid;grid-template-columns:1.05fr .95fr;gap:48px;align-items:center}
.d-hero-g>*{min-width:0}
.d-hero h1 span{color:var(--pri)}
.d-checks{list-style:none;padding:0;margin:18px 0 26px;display:grid;grid-template-columns:1fr 1fr;gap:10px 18px}
.d-checks li{display:flex;gap:10px;align-items:flex-start;font-size:15px}
.d-checks li::before{content:"";flex:none;width:20px;height:20px;margin-top:2px;border-radius:50%;background:var(--pri) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='3'%3E%3Cpath d='M6 12l4 4 8-8'/%3E%3C/svg%3E") center/14px no-repeat}
.d-hero-img{position:relative}
.d-hero-img img{border-radius:18px;box-shadow:0 30px 60px -20px rgba(0,0,0,.25);width:100%}
.d-float{position:absolute;left:-18px;bottom:24px;background:#fff;border-radius:12px;padding:12px 16px;box-shadow:0 12px 30px rgba(0,0,0,.12);display:flex;gap:12px;align-items:center;font-size:14px}
.d-float b{display:block;font-family:'Lora',serif;font-size:18px}
.d-pills{display:flex;flex-wrap:wrap;gap:10px;justify-content:center;padding:34px 0 0}
.d-pills a{border:1px solid var(--line);background:#fff;border-radius:999px;padding:8px 16px;font-size:14px;font-weight:500;text-decoration:none;transition:border-color .15s,color .15s}
.d-pills a:hover{border-color:var(--pri);color:var(--pri)}
.d-stats{display:grid;grid-template-columns:repeat(4,1fr);margin-top:44px;border-top:1px solid var(--line);border-bottom:1px solid var(--line)}
.d-stat{text-align:center;padding:22px 10px;border-right:1px solid var(--line)}.d-stat:last-child{border-right:0}
.d-stat b{display:block;font-family:'Lora',serif;font-size:28px;color:var(--pri)}
.d-stat span{font-size:13.5px;color:var(--mute)}
@media(max-width:900px){.d-hero-g{grid-template-columns:1fr}.d-float{left:12px}}
@media(max-width:720px){.d-stats{grid-template-columns:repeat(2,1fr)}.d-stat:nth-child(2){border-right:0}.d-stat:nth-child(-n+2){border-bottom:1px solid var(--line)}}

/* how it works */
.d-answer{border-left:4px solid var(--pri);background:#fff;padding:20px 22px;border-radius:0 var(--r) var(--r) 0;margin:0 auto 40px;max-width:900px;box-shadow:0 2px 14px rgba(0,0,0,.04)}
.d-answer p{margin:0}
.d-flow{background:#fff;border:1px solid var(--line);border-radius:18px;padding:18px}
.d-flow svg{width:100%;height:auto;display:block}
.d-flow .t{font-family:'Lora',serif;font-weight:700;font-size:17px;fill:#212529}
.d-flow .s{font-family:'Roboto',sans-serif;font-size:13px;fill:#6c757d}
.d-flow .n{font-family:'Roboto',sans-serif;font-weight:700;font-size:13px;fill:#fff}
.d-flow .d-flow-m{display:none}
.d-parts{margin-top:28px}
.d-part{display:flex;gap:14px;align-items:flex-start;background:#fff;border:1px solid var(--line);border-radius:var(--r);padding:18px}
.d-part h3{font-size:17px;margin-bottom:4px}
.d-part p{font-size:14.5px;color:var(--ink2);margin:0}
@media(max-width:760px){.d-flow .d-flow-d{display:none}.d-flow .d-flow-m{display:block}}

/* products */
.d-prod{background:#fff;border:1px solid var(--line);border-radius:16px;overflow:hidden;display:flex;flex-direction:column;transition:box-shadow .2s,transform .2s;text-decoration:none}
.d-prod:hover{box-shadow:0 18px 40px rgba(0,0,0,.08);transform:translateY(-3px)}
.d-prod .ph{aspect-ratio:16/11;background:#f1f3f5;overflow:hidden}
.d-prod .ph img{width:100%;height:100%;object-fit:cover}
.d-prod .bd{padding:20px;display:flex;flex-direction:column;flex:1}
.d-prod p{font-size:14.5px;color:var(--ink2)}
.d-chips{display:flex;flex-wrap:wrap;gap:6px;margin:0 0 14px}
.d-chips span{font-size:12.5px;background:var(--blue-l);color:#0b5ed7;padding:4px 10px;border-radius:999px}
.d-more{margin-top:auto;font-weight:700;font-size:14.5px;color:var(--pri)}

/* tables */
.d-tbl-wrap{border:1px solid var(--line);border-radius:var(--r);overflow:hidden;background:#fff;max-width:100%}
.d-tbl{width:100%;border-collapse:collapse;font-size:15px}
.d-tbl th,.d-tbl td{padding:14px 16px;text-align:left;border-bottom:1px solid var(--line);vertical-align:top}
.d-tbl thead th{background:var(--ink);color:#fff;font-weight:600;font-size:14px}
.d-tbl tbody tr:last-child td{border-bottom:0}
.d-tbl tbody tr:nth-child(even){background:#fafbfc}
.d-tbl .y{color:#198754;font-weight:600}.d-tbl .n{color:#b02a37;font-weight:600}
@media(max-width:768px){
  .d-tbl-wrap{border:0;background:transparent;overflow:visible}
  .d-tbl,.d-tbl tbody,.d-tbl tr,.d-tbl td{display:block;width:100%}
  .d-tbl thead{display:none}
  .d-tbl tr{background:#fff!important;border:1px solid var(--line);border-radius:10px;margin-bottom:10px;overflow:hidden}
  .d-tbl td{display:flex;justify-content:space-between;gap:12px;padding:9px 14px;text-align:right;font-size:14.5px}
  .d-tbl td::before{content:attr(data-label);font-weight:600;color:var(--mute);text-align:left;flex:none;max-width:46%}
  .d-tbl td:first-child{background:var(--pri-l);text-align:left}.d-tbl td:first-child::before{display:none}
}

/* industry tabs */
.d-tabs{display:flex;flex-wrap:wrap;gap:8px;justify-content:center;margin-bottom:28px}
.d-tab{border:1px solid var(--line);background:#fff;border-radius:999px;padding:10px 18px;font-size:14.5px;font-weight:500;cursor:pointer;color:var(--ink2);font-family:inherit}
.d-tab[aria-selected="true"]{background:var(--pri);border-color:var(--pri);color:#fff}
.d-panel{display:grid;grid-template-columns:1fr 1fr;gap:44px;align-items:center;background:#fff;border:1px solid var(--line);border-radius:18px;padding:28px}
.d-panel[hidden]{display:none}
.d-panel>*{min-width:0}
.d-panel img{border-radius:14px;width:100%;aspect-ratio:4/3;object-fit:cover}
.d-panel ul{list-style:none;padding:0;margin:0 0 22px;display:grid;grid-template-columns:1fr 1fr;gap:10px}
.d-panel li{background:var(--soft);border-radius:8px;padding:10px 12px;font-size:14.5px;font-weight:500}
.d-panel li::before{content:"▸ ";color:var(--pri)}
@media(max-width:900px){.d-panel{grid-template-columns:1fr;gap:22px;padding:18px}.d-panel ul{grid-template-columns:1fr}}

/* software */
.d-cms{display:grid;grid-template-columns:1.1fr .9fr;gap:48px;align-items:center}
.d-cms>*{min-width:0}
.d-cms-img{display:grid;grid-template-columns:1fr;gap:16px}
.d-cms-img img{border-radius:14px;width:100%;border:1px solid rgba(255,255,255,.1)}
.d-feat{display:flex;gap:14px;align-items:flex-start}
.d-feat h3{font-size:17px;margin-bottom:4px}
.d-feat p{font-size:14.5px;color:#adb5bd;margin:0}
@media(max-width:900px){.d-cms{grid-template-columns:1fr}}

/* timeline */
.d-time{display:grid;grid-template-columns:repeat(6,1fr);gap:14px;counter-reset:t;position:relative}
.d-time>div{position:relative;background:#fff;border:1px solid var(--line);border-radius:var(--r);padding:52px 16px 18px;min-width:0}
.d-time>div::before{counter-increment:t;content:counter(t);position:absolute;top:14px;left:16px;width:28px;height:28px;border-radius:50%;background:var(--pri);color:#fff;font-weight:700;font-size:14px;display:grid;place-items:center}
.d-time h3{font-size:16px;margin-bottom:6px}
.d-time p{font-size:13.5px;color:var(--ink2);margin:0}
@media(min-width:1061px){.d-time::before{content:"";position:absolute;left:4%;right:4%;top:28px;border-top:2px dashed #f7c3b4}}
@media(max-width:1060px){.d-time{grid-template-columns:repeat(3,1fr)}}
@media(max-width:600px){.d-time{grid-template-columns:1fr}}

/* why */
.d-why{display:grid;grid-template-columns:1fr 1.1fr 1fr;gap:28px;align-items:center}
.d-why>*{min-width:0}
.d-why .col{display:grid;gap:22px}
.d-why .it h3{font-size:18px;margin:12px 0 6px}
.d-why .it p{font-size:14.5px;color:var(--ink2);margin:0}
@media(max-width:960px){.d-why{grid-template-columns:1fr}}

/* projects */
.d-proj a{display:block;position:relative;border-radius:14px;overflow:hidden;aspect-ratio:4/3;text-decoration:none}
.d-proj img{width:100%;height:100%;object-fit:cover;transition:transform .4s}
.d-proj a:hover img{transform:scale(1.05)}
.d-proj span{position:absolute;inset:auto 0 0 0;padding:36px 16px 14px;background:linear-gradient(transparent,rgba(0,0,0,.82));color:#fff;font-family:'Lora',serif;font-weight:700;font-size:17px}

/* quotes */
.d-q{background:#fff;border:1px solid var(--line);border-radius:16px;padding:24px;position:relative}
.d-q::before{content:"\201C";position:absolute;right:18px;top:4px;font-family:'Lora',serif;font-size:70px;color:#f7c3b4;line-height:1}
.d-q p{color:var(--ink2);font-size:15px}
.d-q b{display:block;font-family:'Lora',serif}
.d-q small{color:var(--mute)}

/* logos */
.d-logos{display:grid;grid-template-columns:repeat(6,1fr);gap:14px}
.d-logos img{width:100%;height:64px;object-fit:contain;background:#fff;border:1px solid var(--line);border-radius:10px;padding:8px 12px}
@media(max-width:900px){.d-logos{grid-template-columns:repeat(3,1fr)}}

/* city & blog cards */
.d-city a{display:block;position:relative;border-radius:14px;overflow:hidden;aspect-ratio:16/10;text-decoration:none}
.d-city img{width:100%;height:100%;object-fit:cover}
.d-city span{position:absolute;inset:auto 0 0 0;padding:30px 16px 14px;background:linear-gradient(transparent,rgba(0,0,0,.8));color:#fff;font-weight:700;font-size:17px}
.d-blog{background:#fff;border:1px solid var(--line);border-radius:14px;overflow:hidden;text-decoration:none;display:flex;flex-direction:column;transition:box-shadow .2s}
.d-blog:hover{box-shadow:0 14px 34px rgba(0,0,0,.08)}
.d-blog .ph{aspect-ratio:16/10;overflow:hidden;background:#eee}.d-blog .ph img{width:100%;height:100%;object-fit:cover}
.d-blog .bd{padding:16px 18px 18px}.d-blog h3{font-size:17px;margin-bottom:8px}

/* faq */
.d-faq{max-width:900px;margin:0 auto}
.d-faq details{background:#fff;border:1px solid var(--line);border-radius:12px;margin-bottom:12px}
.d-faq summary{cursor:pointer;list-style:none;padding:18px 54px 18px 20px;font-weight:700;position:relative}
.d-faq summary::-webkit-details-marker{display:none}
.d-faq summary::after{content:"+";position:absolute;right:20px;top:50%;transform:translateY(-50%);font-size:24px;font-weight:400;color:var(--pri)}
.d-faq details[open] summary::after{content:"–"}
.d-faq .a{padding:0 20px 18px;color:var(--ink2)}.d-faq .a p{margin:0}

/* cta */
.d-cta{display:grid;grid-template-columns:1.2fr .8fr;gap:36px;align-items:center;background:var(--dark);color:#fff;border-radius:22px;padding:48px;position:relative;overflow:hidden}
.d-cta>*{min-width:0;position:relative}
.d-cta h2{color:#fff}.d-cta p{color:#ced4da}
.d-cta .d-eye{color:#ff7a5a}
.d-cta ul{list-style:none;padding:0;margin:0;display:grid;gap:12px}
.d-cta li{background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);border-radius:10px;padding:12px 16px;font-size:15px}
.d-cta li b{color:#ff7a5a}

@media(max-width:768px){
  .isg{font-size:15.5px}.d-wrap{padding:0 16px}.d-sec{padding:50px 0}
  .isg h1{font-size:29px}.isg h2{font-size:24px}
  .d-lead{font-size:16px}.d-head{text-align:left;margin-bottom:28px}
  .d-hero{padding-top:28px}
  .d-checks{grid-template-columns:1fr}
  .d-btns{flex-direction:column;align-items:stretch}
  .d-pills{justify-content:flex-start}.d-pills a{font-size:13px;padding:7px 12px}
  .d-tabs{justify-content:flex-start}.d-tab{padding:8px 13px;font-size:13.5px}
  .d-cta{grid-template-columns:1fr;padding:28px 20px;border-radius:16px}
  .d-float{display:none}
}
/* added content sections */
.d-jump{position:relative;background:rgba(255,255,255,.96);border-bottom:1px solid var(--line);backdrop-filter:blur(6px)}
.d-jump .d-wrap{display:flex;flex-wrap:wrap;gap:6px 18px;align-items:center;padding-top:12px;padding-bottom:12px;font-size:14px}
.d-jump b{color:var(--mute);font-weight:600}
.d-jump a{text-decoration:none;color:var(--ink2);font-weight:500}.d-jump a:hover{color:var(--pri)}
.isg section[id]{scroll-margin-top:70px}
.d-ticks{list-style:none;padding:0;margin:0 0 22px}
.d-ticks li{position:relative;padding:9px 0 9px 28px;border-bottom:1px dashed var(--line)}
.d-ticks li::before{content:"";position:absolute;left:2px;top:16px;width:10px;height:10px;border-radius:50%;background:var(--pri);box-shadow:0 0 0 4px rgba(228,61,18,.15)}
.d-checklist>div{background:#fff;border:1px solid var(--line);border-radius:var(--r);padding:20px}
.d-checklist .ico{width:40px;height:40px;border-radius:50%;margin-bottom:12px}.d-checklist .ico svg{width:20px;height:20px}
.d-checklist h3{font-size:17px;margin-bottom:6px}.d-checklist p{font-size:14.5px;color:var(--ink2);margin:0}
.d-bright{position:relative;display:grid;grid-template-columns:repeat(3,1fr);gap:18px;align-items:end;height:320px;background:linear-gradient(180deg,#1b1f26,#2b3035);border-radius:18px;padding:28px 24px 64px}
.d-bright>div{display:flex;flex-direction:column;align-items:center;justify-content:flex-end;height:100%;text-align:center;color:#fff;min-width:0}
.d-bright span{display:block;width:62%;border-radius:10px 10px 4px 4px;background:linear-gradient(180deg,#ffd166,#E43D12);box-shadow:0 0 30px rgba(255,170,60,.35);margin-bottom:10px}
.d-bright b{font-size:14.5px}.d-bright small{font-size:12px;color:#adb5bd}
.d-bright p{position:absolute;left:0;right:0;bottom:14px;text-align:center;color:#ced4da;font-size:13px;margin:0}
.d-note{font-size:13.5px;color:var(--mute);margin-top:12px;text-align:center}
.d-ideas>div{background:#fff;border:1px solid var(--line);border-radius:var(--r);padding:22px}
.d-ideas h3{font-size:18px}
.d-ideas ul{margin:0;padding-left:18px;color:var(--ink2);font-size:14.5px}.d-ideas li{margin:5px 0}
.d-ideas li::marker{color:var(--pri)}
.d-gloss{display:grid;grid-template-columns:repeat(2,1fr);gap:14px;margin:0}
.d-gloss>div{background:var(--soft);border-radius:var(--r);padding:16px 18px;min-width:0}
.d-gloss dt{font-family:'Lora',serif;font-weight:700;margin-bottom:4px}
.d-gloss dd{margin:0;color:var(--ink2);font-size:14.5px}
@media(max-width:768px){
  .d-jump{position:static}.d-jump .d-wrap{font-size:13px;gap:6px 12px}
  .d-gloss{grid-template-columns:1fr}
  .d-bright{height:260px;padding:20px 12px 56px;gap:10px}
}
</style>
<style>
/* outdoor page extras */
.o-map{background:#fff;border:1px solid var(--line);border-radius:18px;padding:16px;display:grid;grid-template-columns:1.35fr .65fr;gap:20px;align-items:center}
.o-map>*{min-width:0}
.o-map svg{width:100%;height:auto;display:block}
.o-map .lb{font-family:'Roboto',sans-serif;font-size:13px;font-weight:700;fill:#fff}
.o-legend{list-style:none;margin:0;padding:0;display:grid;gap:6px}
.o-legend a{display:flex;gap:10px;align-items:center;text-decoration:none;padding:7px 8px;border-radius:8px;font-size:14.5px;font-weight:500}
.o-legend a:hover{background:var(--pri-l);color:var(--pri)}
.o-legend i{flex:none;width:24px;height:24px;border-radius:50%;background:var(--pri);color:#fff;font-style:normal;font-size:12px;font-weight:700;display:grid;place-items:center}
@media(max-width:900px){.o-map{grid-template-columns:1fr}.o-legend{grid-template-columns:1fr 1fr}}
@media(max-width:480px){.o-legend{grid-template-columns:1fr}}
.o-calc{display:grid;grid-template-columns:1fr 1fr;gap:0;border-radius:18px;overflow:hidden;border:1px solid var(--line);background:#fff}
.o-calc>*{min-width:0;padding:28px}
.o-calc .in{background:#fff}
.o-calc .out{background:var(--dark);color:#fff;display:flex;flex-direction:column;justify-content:center}
.o-calc label{display:block;font-weight:600;margin-bottom:8px}
.o-row{display:flex;gap:10px}
.o-row input,.o-row select{font:inherit;padding:12px 14px;border:1px solid var(--line);border-radius:8px;background:#fff;color:var(--ink);min-width:0}
.o-row input{flex:1}
.o-calc input[type=range]{width:100%;accent-color:var(--pri);margin:16px 0 6px}
.o-big{font-family:'Lora',serif;font-size:clamp(40px,6vw,60px);font-weight:700;color:#ff7a5a;line-height:1}
.o-calc .out p{color:#ced4da;margin:10px 0 0}
.o-calc .out small{color:#adb5bd}
.o-letter{display:flex;align-items:flex-end;gap:14px;margin-top:18px;height:80px}
.o-letter span{display:block;background:#fff;color:var(--dark);font-family:'Lora',serif;font-weight:700;line-height:1;padding:0 6px;border-radius:4px;transition:font-size .2s}
@media(max-width:768px){.o-calc{grid-template-columns:1fr}.o-calc>*{padding:20px}}
.o-wx>div{background:#fff;border:1px solid var(--line);border-radius:var(--r);padding:20px;display:flex;gap:14px;align-items:flex-start}
.o-wx h3{font-size:17px;margin-bottom:4px}.o-wx p{font-size:14.5px;color:var(--ink2);margin:0}
.o-more{display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin-top:30px}
.o-more a{border:1px solid var(--line);background:#fff;border-radius:999px;padding:8px 16px;font-size:14px;font-weight:500;text-decoration:none}
.o-more a:hover{border-color:var(--pri);color:var(--pri)}
.o-q{background:#fff;border:1px solid var(--line);border-radius:16px;padding:22px;display:flex;flex-direction:column;gap:12px}
.o-q p{color:var(--ink2);font-size:15px;margin:0;flex:1}
.o-q .who{display:flex;gap:12px;align-items:center}
.o-q img{width:48px;height:48px;border-radius:50%;object-fit:cover}
.o-q b{display:block;font-family:'Lora',serif}.o-q small{color:var(--mute)}
.o-q .st{color:#f5a623;letter-spacing:2px}
.o-note{background:#fff8e6;border:1px solid #ffe2a3;border-radius:12px;padding:16px 18px;font-size:15px;margin-top:22px}

.o-gal{display:grid;grid-template-columns:repeat(4,1fr);gap:14px}
.o-gal figure{margin:0;position:relative;border-radius:12px;overflow:hidden;aspect-ratio:1/1;background:#e9ecef}
.o-gal figure[hidden]{display:none}
.o-gal img{width:100%;height:100%;object-fit:cover;transition:transform .4s}
.o-gal figure:hover img{transform:scale(1.06)}
.o-gal figcaption{position:absolute;left:0;right:0;bottom:0;padding:26px 10px 9px;font-size:13px;font-weight:600;color:#fff;background:linear-gradient(transparent,rgba(0,0,0,.78))}
.d-tab[aria-pressed="true"]{background:var(--pri);border-color:var(--pri);color:#fff}
.o-price{display:inline-block;font-weight:700;color:var(--ink);background:#fff3cd;border-radius:6px;padding:3px 9px;font-size:13.5px;margin-bottom:10px}
@media(max-width:960px){.o-gal{grid-template-columns:repeat(3,1fr)}}
@media(max-width:600px){.o-gal{grid-template-columns:repeat(2,1fr);gap:10px}.o-gal figcaption{font-size:12px}}
</style>
<style>
.i-types{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.i-type{display:flex;gap:14px;align-items:flex-start;background:#fff;border:1px solid var(--line);border-radius:var(--r);padding:18px;text-decoration:none;transition:box-shadow .2s,border-color .2s;min-width:0}
.i-type:hover{border-color:var(--pri);box-shadow:0 12px 28px rgba(0,0,0,.06)}
.i-type h3{font-size:17px;margin-bottom:4px}.i-type p{font-size:14px;color:var(--ink2);margin:0 0 8px}
.i-spaces{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.i-spaces>div{background:#fff;border:1px solid var(--line);border-radius:var(--r);padding:22px;min-width:0}
.i-spaces h3{font-size:18px}.i-spaces ul{margin:0 0 12px;padding-left:18px;color:var(--ink2);font-size:14.5px}.i-spaces li{margin:5px 0}.i-spaces li::marker{color:var(--pri)}
.i-spaces a{text-decoration:none}
.i-height{background:#fff;border:1px solid var(--line);border-radius:18px;padding:16px}
.i-height svg{width:100%;height:auto;display:block}
.i-height .t{font-family:'Roboto',sans-serif;font-size:13px;fill:#212529;font-weight:600}
.i-height .s{font-family:'Roboto',sans-serif;font-size:12px;fill:#6c757d}
@media(max-width:960px){.i-types,.i-spaces{grid-template-columns:repeat(2,1fr)}}
@media(max-width:600px){.i-types,.i-spaces{grid-template-columns:1fr}}
</style>

<div class="isg" id="indoor-signage">

<!-- ================= HERO ================= -->
<section class="d-hero" aria-labelledby="i-h1">
  <div class="d-wrap">
    <nav class="d-bc" aria-label="Breadcrumb"><a href="https://brandsignages.com/">Home</a> › <a href="https://brandsignages.com/sign-board-design-bangalore">Sign Boards</a> › <span aria-current="page">Indoor Signage</span></nav>
    <div class="d-hero-g">
      <div>
        <span class="d-eye">Indoor signage company · 12+ years</span>
        <h1 id="i-h1"><span>Indoor Signage</span> Ideas &amp; Custom Indoor Signs for Offices, Stores and Hospitals</h1>
        <p class="d-lead">From reception logo walls and office name plates to room numbers, wayfinding and restroom signs: browse 32 real indoor sign ideas, then get every sign in your building designed, made and installed by one team.</p>
        <ul class="d-checks">
          <li>Reception, cabin, corridor &amp; washroom signs</li>
          <li>Acrylic, steel, glass, LED &amp; neon</li>
          <li>Matched to your brand guidelines</li>
          <li>Design, fabrication &amp; installation</li>
        </ul>
        <div class="d-btns">
          <a class="d-btn pri" href="#ideas">See 32 Indoor Sign Ideas ↓</a>
          <a class="d-btn sec" href="https://brandsignages.com/contact-us">Get a Free Quote</a>
        </div>
      </div>
      <div class="d-hero-img">
        <img src="https://brandsignages.com/frontend/Images/new-indoor-business-sign.webp" alt="Indoor business sign at an office reception" fetchpriority="high" decoding="async" width="720" height="560">
        <div class="d-float"><span class="ico"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M8 15l3-6 2 4 1.5-2L17 15z"/></svg></span><div><b>One partner</b>Every sign in your building</div></div>
      </div>
    </div>
    <div class="d-stats">
      <div class="d-stat"><b>12+ yrs</b><span>Signage experience</span></div>
      <div class="d-stat"><b>12</b><span>Indoor sign types</span></div>
      <div class="d-stat"><b>32+</b><span>Ideas to choose from</span></div>
      <div class="d-stat"><b>Pan-India</b><span>Delivery &amp; installation</span></div>
    </div>
  </div>
</section>

<nav class="d-jump" aria-label="On this page">
  <div class="d-wrap">
    <b>On this page:</b>
    <a href="#ideas">Ideas</a><a href="#types">Types</a><a href="#by-space">By space</a><a href="#materials">Materials</a><a href="#placement">Placement</a><a href="#pricing">Cost</a><a href="#process">Process</a><a href="#faq">FAQs</a>
  </div>
</nav>

<!-- ================= IDEAS GALLERY ================= -->
<section class="d-sec" id="ideas" aria-labelledby="i-gal-h">
  <div class="d-wrap">
    <div class="d-head">
      <span class="d-eye">Indoor signage ideas</span>
      <h2 id="i-gal-h">32 Indoor Signage Ideas From Our Projects</h2>
      <p class="d-lead">Real indoor signs we've made for offices, receptions, cafés and stores. Filter by type, pick what you like, and we'll design one for your space.</p>
    </div>
    <div class="d-tabs" role="group" aria-label="Filter ideas">
      <button class="d-tab o-f" type="button" data-f="all" aria-pressed="true">All ideas</button>
      <button class="d-tab o-f" type="button" data-f="recep" aria-pressed="false">Reception &amp; logo</button>
      <button class="d-tab o-f" type="button" data-f="office" aria-pressed="false">Office &amp; cabins</button>
      <button class="d-tab o-f" type="button" data-f="led" aria-pressed="false">LED &amp; neon</button>
      <button class="d-tab o-f" type="button" data-f="digital" aria-pressed="false">Digital displays</button>
      <button class="d-tab o-f" type="button" data-f="way" aria-pressed="false">Wayfinding</button>
    </div>
    <div class="o-gal" id="oGal">
      <figure data-c="recep"><img src="https://brandsignages.com/frontend/Images/new-indoor-business-sign.webp" alt="Indoor business sign for office" loading="lazy" decoding="async" width="400" height="400"><figcaption>Indoor business sign for office</figcaption></figure>
      <figure data-c="recep"><img src="https://brandsignages.com/frontend/Images/office-sign-1.webp" alt="Acrylic logo sign for reception" loading="lazy" decoding="async" width="400" height="400"><figcaption>Acrylic logo sign for reception</figcaption></figure>
      <figure data-c="office"><img src="https://brandsignages.com/frontend/Images/office-sign-2.webp" alt="Indoor metal sign design" loading="lazy" decoding="async" width="400" height="400"><figcaption>Indoor metal sign design</figcaption></figure>
      <figure data-c="led"><img src="https://brandsignages.com/frontend/Images/office-sign-4.webp" alt="LED indoor signage design" loading="lazy" decoding="async" width="400" height="400"><figcaption>LED indoor signage design</figcaption></figure>
      <figure data-c="office"><img src="https://brandsignages.com/frontend/Images/office-sign-3.webp" alt="Acrylic indoor sign design" loading="lazy" decoding="async" width="400" height="400"><figcaption>Acrylic indoor sign design</figcaption></figure>
      <figure data-c="recep"><img src="https://brandsignages.com/frontend/Images/office-sign-6.webp" alt="Indoor logo sign design" loading="lazy" decoding="async" width="400" height="400"><figcaption>Indoor logo sign design</figcaption></figure>
      <figure data-c="office"><img src="https://brandsignages.com/frontend/Images/office-sign-7.webp" alt="Stainless steel indoor sign" loading="lazy" decoding="async" width="400" height="400"><figcaption>Stainless steel indoor sign</figcaption></figure>
      <figure data-c="led"><img src="https://brandsignages.com/frontend/Images/office-sign-8.webp" alt="Neon indoor sign board" loading="lazy" decoding="async" width="400" height="400"><figcaption>Neon indoor sign board</figcaption></figure>
      <figure data-c="led"><img src="https://brandsignages.com/frontend/Images/office-sign-5.webp" alt="LED sign board for interiors" loading="lazy" decoding="async" width="400" height="400"><figcaption>LED sign board for interiors</figcaption></figure>
      <figure data-c="recep"><img src="https://brandsignages.com/frontend/Images/led/led-8.webp" alt="LED office name board" loading="lazy" decoding="async" width="400" height="400"><figcaption>LED office name board</figcaption></figure>
      <figure data-c="recep"><img src="https://brandsignages.com/frontend/Images/led/led-9.webp" alt="Backlit office name board" loading="lazy" decoding="async" width="400" height="400"><figcaption>Backlit office name board</figcaption></figure>
      <figure data-c="way"><img src="https://brandsignages.com/frontend/Images/indoor-signage7.webp" alt="Indoor signs for every space" loading="lazy" decoding="async" width="400" height="400"><figcaption>Indoor signs for every space</figcaption></figure>
      <figure data-c="office"><img src="https://brandsignages.com/frontend/Images/acrylic-sign/acrylic-sign-2.webp" alt="Acrylic name board for office" loading="lazy" decoding="async" width="400" height="400"><figcaption>Acrylic name board for office</figcaption></figure>
      <figure data-c="recep"><img src="https://brandsignages.com/frontend/Images/led/led-10.webp" alt="LED business name board indoors" loading="lazy" decoding="async" width="400" height="400"><figcaption>LED business name board indoors</figcaption></figure>
      <figure data-c="digital"><img src="https://brandsignages.com/frontend/Images/digital-display-corporate-office.webp" alt="Digital signage in corporate office" loading="lazy" decoding="async" width="400" height="400"><figcaption>Digital signage in corporate office</figcaption></figure>
      <figure data-c="led"><img src="https://brandsignages.com/frontend/Images/neon-1.webp" alt="Indoor neon sign for cafe" loading="lazy" decoding="async" width="400" height="400"><figcaption>Indoor neon sign for cafe</figcaption></figure>
      <figure data-c="recep"><img src="https://brandsignages.com/frontend/Images/acrylic-sign/acrylic-sign-4.webp" alt="3D acrylic letters on office wall" loading="lazy" decoding="async" width="400" height="400"><figcaption>3D acrylic letters on office wall</figcaption></figure>
      <figure data-c="office"><img src="https://brandsignages.com/frontend/Images/indoor-signage5.webp" alt="Professional indoor signage" loading="lazy" decoding="async" width="400" height="400"><figcaption>Professional indoor signage</figcaption></figure>
      <figure data-c="digital"><img src="https://brandsignages.com/frontend/Images/ds-7.webp" alt="Indoor video wall display" loading="lazy" decoding="async" width="400" height="400"><figcaption>Indoor video wall display</figcaption></figure>
      <figure data-c="recep"><img src="https://brandsignages.com/frontend/Images/led/led-11.webp" alt="Corporate reception LED sign" loading="lazy" decoding="async" width="400" height="400"><figcaption>Corporate reception LED sign</figcaption></figure>
      <figure data-c="recep"><img src="https://brandsignages.com/frontend/Images/acrylic-sign/3d-acrylic-1.webp" alt="3D acrylic letters indoor sign" loading="lazy" decoding="async" width="400" height="400"><figcaption>3D acrylic letters indoor sign</figcaption></figure>
      <figure data-c="office"><img src="https://brandsignages.com/frontend/Images/indoor-signage6.webp" alt="Custom indoor sign design" loading="lazy" decoding="async" width="400" height="400"><figcaption>Custom indoor sign design</figcaption></figure>
      <figure data-c="led"><img src="https://brandsignages.com/frontend/Images/neon-3.webp" alt="Indoor neon name board" loading="lazy" decoding="async" width="400" height="400"><figcaption>Indoor neon name board</figcaption></figure>
      <figure data-c="digital"><img src="https://brandsignages.com/frontend/Images/digital-signage-benefits.webp" alt="Indoor digital signage display" loading="lazy" decoding="async" width="400" height="400"><figcaption>Indoor digital signage display</figcaption></figure>
      <figure data-c="recep"><img src="https://brandsignages.com/frontend/Images/acrylic-sign/acrylic-sign-5.webp" alt="Acrylic logo sign for reception wall" loading="lazy" decoding="async" width="400" height="400"><figcaption>Acrylic logo sign for reception wall</figcaption></figure>
      <figure data-c="led"><img src="https://brandsignages.com/frontend/Images/led-sign-board/crystal-led-name-board.webp" alt="Crystal LED name board indoors" loading="lazy" decoding="async" width="400" height="400"><figcaption>Crystal LED name board indoors</figcaption></figure>
      <figure data-c="way"><img src="https://brandsignages.com/frontend/Images/indoor-signage4.webp" alt="Durable indoor sign board" loading="lazy" decoding="async" width="400" height="400"><figcaption>Durable indoor sign board</figcaption></figure>
      <figure data-c="office"><img src="https://brandsignages.com/frontend/Images/office-name-boards.webp" alt="Office name board designs" loading="lazy" decoding="async" width="400" height="400"><figcaption>Office name board designs</figcaption></figure>
      <figure data-c="digital"><img src="https://brandsignages.com/frontend/Images/ds-4.webp" alt="Indoor commercial display" loading="lazy" decoding="async" width="400" height="400"><figcaption>Indoor commercial display</figcaption></figure>
      <figure data-c="led"><img src="https://brandsignages.com/frontend/Images/neon-6.webp" alt="Indoor neon sign for store" loading="lazy" decoding="async" width="400" height="400"><figcaption>Indoor neon sign for store</figcaption></figure>
      <figure data-c="recep"><img src="https://brandsignages.com/frontend/Images/led-name-boards.webp" alt="LED name board for office interiors" loading="lazy" decoding="async" width="400" height="400"><figcaption>LED name board for office interiors</figcaption></figure>
      <figure data-c="office"><img src="https://brandsignages.com/frontend/Images/name-boards.webp" alt="Name boards for offices and cabins" loading="lazy" decoding="async" width="400" height="400"><figcaption>Name boards for offices and cabins</figcaption></figure>
    </div>
    <div class="d-btns" style="justify-content:center;margin-top:26px">
      <button class="d-btn sec" type="button" id="oMore">View All 32 Ideas</button>
      <a class="d-btn pri" href="https://wa.me/918006606080?text=Hi%2C%20I%20liked%20an%20indoor%20signage%20idea%20on%20your%20website" target="_blank" rel="noopener">Get a Design Like This</a>
    </div>
  </div>
</section>

<!-- ================= TYPES HUB ================= -->
<section class="d-sec d-soft" id="types" aria-labelledby="i-types-h">
  <div class="d-wrap">
    <div class="d-head">
      <span class="d-eye">Types of indoor signs</span>
      <h2 id="i-types-h">12 Types of Indoor Signs for Your Building</h2>
      <p class="d-lead">Choose a type to see designs, materials and prices on its dedicated page.</p>
    </div>
    <div class="i-types">
      <a class="i-type" href="https://brandsignages.com/office-signages"><span class="ico"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M8 15l3-6 2 4 1.5-2L17 15z"/></svg></span><div><h3>Reception &amp; logo signs</h3><p>Acrylic, metal and LED logo walls that make a strong first impression.</p><span class="d-more">Office signage →</span></div></a>
      <a class="i-type" href="https://brandsignages.com/name-plate-signages-in-bangalore"><span class="ico"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="7" width="18" height="10" rx="2"/><path d="M7 11h10M7 14h6"/></svg></span><div><h3>Office name plates</h3><p>Cabin, door and workstation name plates in acrylic, steel, brass and glass.</p><span class="d-more">Name plates →</span></div></a>
      <a class="i-type" href="https://brandsignages.com/name-board-design-for-office-bangalore"><span class="ico"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="5" width="20" height="12" rx="2"/><path d="M6 9h8M6 12h12"/><path d="M8 21h8M12 17v4"/></svg></span><div><h3>Office sign boards</h3><p>Company name boards for reception, lobbies and office entrances.</p><span class="d-more">Office name boards →</span></div></a>
      <a class="i-type" href="https://brandsignages.com/door-signages"><span class="ico"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 21V3h11v18"/><path d="M16 3l3 1v17"/><circle cx="13" cy="12" r=".8"/></svg></span><div><h3>Door signs</h3><p>Door signs for cabins, conference rooms and departments.</p><span class="d-more">Door signs →</span></div></a>
      <a class="i-type" href="https://brandsignages.com/modern-room-number-signs"><span class="ico"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="3"/><path d="M9 9h2v6M9 15h4M14 9h2v6"/></svg></span><div><h3>Room number signs</h3><p>Modern room and floor number signs for offices, hotels and hospitals.</p><span class="d-more">Room number signs →</span></div></a>
      <a class="i-type" href="https://brandsignages.com/restroom-signages"><span class="ico"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="7" cy="5" r="2"/><path d="M5 9h4l1 6H8v6H6v-6H4z"/><circle cx="17" cy="5" r="2"/><path d="M15 9h4v6h-1v6h-2v-6h-1z"/></svg></span><div><h3>Restroom signs</h3><p>Clear, stylish washroom signs: gents, ladies, accessible and unisex.</p><span class="d-more">Restroom signs →</span></div></a>
      <a class="i-type" href="https://brandsignages.com/directional-signages"><span class="ico"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h14M13 6l6 6-6 6"/><path d="M4 5v14"/></svg></span><div><h3>Wayfinding &amp; directional signs</h3><p>Floor directories, arrows and overhead signs that guide visitors.</p><span class="d-more">Wayfinding signage →</span></div></a>
      <a class="i-type" href="https://brandsignages.com/safety-signages"><span class="ico"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.4 8.3-8 9-4.6-.7-8-4.5-8-9V6l8-3z"/><path d="M12 8v5M12 16h.01"/></svg></span><div><h3>Safety &amp; fire signs</h3><p>Fire exit, safety and prohibitory signs that meet workplace needs.</p><span class="d-more">Safety signs →</span></div></a>
      <a class="i-type" href="https://brandsignages.com/office-desk-signs-in-bangalore"><span class="ico"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="10" rx="2"/><path d="M7 14v6M17 14v6M3 20h18"/></svg></span><div><h3>Office desk signs</h3><p>Desk and counter signs for reception, help desks and cabins.</p><span class="d-more">Desk signs →</span></div></a>
      <a class="i-type" href="https://brandsignages.com/neon-signages"><span class="ico"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18h6M10 21h4"/><path d="M12 3a6 6 0 0 0-3.6 10.8c.6.5 1 1.2 1 2V16h5.2v-.2c0-.8.4-1.5 1-2A6 6 0 0 0 12 3z"/></svg></span><div><h3>Indoor LED &amp; neon signs</h3><p>Glowing logos, quotes and feature walls for cafés, studios and offices.</p><span class="d-more">Neon signs →</span></div></a>
      <a class="i-type" href="https://brandsignages.com/arcylic-signages"><span class="ico"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l9 5-9 5-9-5 9-5z"/><path d="M3 13l9 5 9-5"/></svg></span><div><h3>Acrylic indoor signs</h3><p>3D acrylic letters and panels with gloss, frosted or mirror finishes.</p><span class="d-more">Acrylic signage →</span></div></a>
      <a class="i-type" href="https://brandsignages.com/digital-signages"><span class="ico"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/></svg></span><div><h3>Indoor digital displays</h3><p>Screens, video walls and kiosks for menus, notices and branding.</p><span class="d-more">Digital signage →</span></div></a>
    </div>
  </div>
</section>

<!-- ================= WHAT IS ================= -->
<section class="d-sec d-blue" aria-labelledby="i-what-h">
  <div class="d-wrap d-split">
    <div>
      <span class="d-eye">What is indoor signage?</span>
      <h2 id="i-what-h">Why Indoor Signage Matters</h2>
      <div class="d-answer" style="margin:0 0 20px">
        <p><strong>Indoor signage</strong> is any sign used inside a building to brand the space, inform visitors or guide them. It includes reception logo signs, office name plates, door and room signs, wayfinding and directional signs, restroom and safety signs, point-of-purchase displays and indoor digital screens.</p>
      </div>
      <ul class="d-ticks">
        <li><strong>Branding:</strong> reception and logo signs reinforce who you are the moment visitors walk in.</li>
        <li><strong>Navigation:</strong> wayfinding, room and floor signs reduce confusion in offices, hospitals and malls.</li>
        <li><strong>Information &amp; safety:</strong> restroom, fire exit and safety signs keep people informed and safe.</li>
        <li><strong>Sales:</strong> point-of-purchase signs highlight offers and products where buying decisions happen.</li>
      </ul>
    </div>
    <img src="https://brandsignages.com/frontend/Images/indoor-signage7.webp" alt="Indoor signs for offices, retail and hospitals" loading="lazy" decoding="async" style="width:100%;height:auto;border-radius:16px">
  </div>
</section>

<!-- ================= IDEAS BY SPACE ================= -->
<section class="d-sec" id="by-space" aria-labelledby="i-space-h">
  <div class="d-wrap">
    <div class="d-head">
      <span class="d-eye">Ideas by space</span>
      <h2 id="i-space-h">Indoor Signage Ideas for Every Part of Your Office or Store</h2>
    </div>
    <div class="i-spaces">
      <div><h3>Reception &amp; lobby</h3><ul><li>3D acrylic or metal logo wall</li><li>Halo-lit LED company name</li><li>Welcome screen or video wall</li><li>Floor directory near the lift</li></ul><a class="d-more" href="https://brandsignages.com/office-signages">Explore →</a></div>
      <div><h3>Workspaces &amp; cabins</h3><ul><li>Glass-door cabin name plates</li><li>Workstation name plates</li><li>Department and team signs</li><li>Motivational wall graphics</li></ul><a class="d-more" href="https://brandsignages.com/name-plate-signages-in-bangalore">Explore →</a></div>
      <div><h3>Meeting &amp; conference rooms</h3><ul><li>Room name signs with themes</li><li>Meeting room booking displays</li><li>Frosted glass branding film</li><li>Projecting door signs</li></ul><a class="d-more" href="https://brandsignages.com/door-signages">Explore →</a></div>
      <div><h3>Corridors &amp; floors</h3><ul><li>Wayfinding arrows and overhead signs</li><li>Room and floor number signs</li><li>Fire exit and evacuation maps</li><li>Hanging corridor signs</li></ul><a class="d-more" href="https://brandsignages.com/directional-signages">Explore →</a></div>
      <div><h3>Washrooms &amp; pantry</h3><ul><li>Gents / ladies / accessible signs</li><li>Hygiene and hand-wash notices</li><li>Pantry and cafeteria signs</li><li>No-smoking and safety signs</li></ul><a class="d-more" href="https://brandsignages.com/restroom-signages">Explore →</a></div>
      <div><h3>Retail floor &amp; checkout</h3><ul><li>Point-of-purchase (POP) displays</li><li>Aisle and category signs</li><li>Offer and price boards</li><li>Neon feature signs for selfies</li></ul><a class="d-more" href="https://brandsignages.com/neon-signages">Explore →</a></div>
    </div>
  </div>
</section>

<!-- ================= MATERIALS ================= -->
<section class="d-sec d-soft" id="materials" aria-labelledby="i-mat-h">
  <div class="d-wrap">
    <div class="d-head">
      <span class="d-eye">Materials guide</span>
      <h2 id="i-mat-h">Best Materials for Indoor Signs</h2>
    </div>
    <div class="d-tbl-wrap">
      <table class="d-tbl">
        <thead><tr><th>Material</th><th>Look</th><th>Best for</th><th>Lit option</th><th>Relative cost</th></tr></thead>
        <tbody>
          <tr><td data-label="Material"><b>Acrylic</b></td><td data-label="Look">Glossy, frosted or mirror</td><td data-label="Best for">Logo walls, name plates, room signs</td><td class="y" data-label="Lit option">Yes (edge or backlit)</td><td data-label="Relative cost">₹–₹₹</td></tr>
          <tr><td data-label="Material"><b>Stainless steel / brass</b></td><td data-label="Look">Premium metallic</td><td data-label="Best for">Corporate receptions, hotels</td><td data-label="Lit option">Halo-lit</td><td data-label="Relative cost">₹₹₹</td></tr>
          <tr><td data-label="Material"><b>Glass &amp; frosted vinyl</b></td><td data-label="Look">Modern, minimal</td><td data-label="Best for">Cabin doors, meeting rooms, partitions</td><td data-label="Lit option">Edge-lit glass</td><td data-label="Relative cost">₹₹</td></tr>
          <tr><td data-label="Material"><b>Aluminium</b></td><td data-label="Look">Sleek, lightweight</td><td data-label="Best for">Wayfinding systems, directories</td><td data-label="Lit option">Optional</td><td data-label="Relative cost">₹₹</td></tr>
          <tr><td data-label="Material"><b>Wood</b></td><td data-label="Look">Warm, natural</td><td data-label="Best for">Cafés, studios, boutique offices</td><td data-label="Lit option">Optional</td><td data-label="Relative cost">₹₹</td></tr>
          <tr><td data-label="Material"><b>PVC / foam board</b></td><td data-label="Look">Simple, printed</td><td data-label="Best for">Notices, temporary signs</td><td class="n" data-label="Lit option">No</td><td data-label="Relative cost">₹</td></tr>
          <tr><td data-label="Material"><b>LED neon flex</b></td><td data-label="Look">Vivid glow</td><td data-label="Best for">Feature walls, breakout areas, retail</td><td class="y" data-label="Lit option">Built-in</td><td data-label="Relative cost">₹₹</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- ================= PLACEMENT ================= -->
<section class="d-sec" id="placement" aria-labelledby="i-pl-h">
  <div class="d-wrap d-split">
    <div>
      <span class="d-eye">Placement guide</span>
      <h2 id="i-pl-h">Where to Mount Indoor Signs</h2>
      <p>Even a great sign fails if people can't see it. These placement practices are common in offices, hospitals and malls:</p>
      <ul class="d-ticks">
        <li><strong>Door &amp; room signs:</strong> about eye level (≈1.5 m to the sign's centre), on the latch side of the door so they stay visible when it opens.</li>
        <li><strong>Overhead wayfinding:</strong> hung with enough headroom to walk under comfortably (typically 2.1 m or more).</li>
        <li><strong>Reception logos:</strong> centred behind the desk, just above the head height of seated staff.</li>
        <li><strong>Directional signs:</strong> at every decision point, such as lifts, corridor junctions and stair landings.</li>
      </ul>
      <p style="font-size:14px;color:var(--mute)">General guidance only. We confirm exact positions during the site visit, based on your layout and any building rules.</p>
    </div>
    <div class="i-height">
      <svg viewBox="0 0 480 360" role="img" aria-labelledby="hT hD">
        <title id="hT">Indoor sign mounting heights</title>
        <desc id="hD">A wall with a door showing a room sign at about 1.5 metres beside the door and an overhead wayfinding sign with at least 2.1 metres clearance.</desc>
        <rect x="0" y="0" width="480" height="360" fill="#f8f9fa"/>
        <rect x="0" y="320" width="480" height="40" fill="#dee2e6"/>
        <rect x="70" y="120" width="90" height="200" fill="#adb5bd"/><circle cx="148" cy="225" r="4" fill="#495057"/>
        <rect x="172" y="196" width="56" height="34" rx="4" fill="#E43D12"/><text x="200" y="218" text-anchor="middle" font-family="Roboto" font-weight="700" font-size="13" fill="#fff">204</text>
        <path d="M250 213v107" stroke="#E43D12" stroke-width="2" stroke-dasharray="5 4"/><path d="M243 213h14M243 320h14" stroke="#E43D12" stroke-width="2"/>
        <text class="t" x="262" y="262">≈ 1.5 m</text><text class="s" x="262" y="278">room / door sign</text>
        <path d="M300 20h160" stroke="#495057" stroke-width="3"/><path d="M340 20v20M420 20v20" stroke="#495057" stroke-width="2"/>
        <rect x="320" y="40" width="120" height="36" rx="4" fill="#0D6EFD"/><text x="380" y="63" text-anchor="middle" font-family="Roboto" font-weight="700" font-size="13" fill="#fff">Meeting Rooms →</text>
        <path d="M380 76v244" stroke="#0D6EFD" stroke-width="2" stroke-dasharray="5 4"/><path d="M373 76h14M373 320h14" stroke="#0D6EFD" stroke-width="2"/>
        <text class="t" x="388" y="160">≥ 2.1 m</text><text class="s" x="388" y="176">clearance</text>
        <circle cx="452" cy="232" r="10" fill="#6c757d"/><path d="M452 243v40M452 256l-12 16M452 256l12 16M452 283l-9 37M452 283l9 37" stroke="#6c757d" stroke-width="5" stroke-linecap="round"/>
      </svg>
    </div>
  </div>
</section>

<!-- ================= PRICING ================= -->
<section class="d-sec d-soft" id="pricing" aria-labelledby="i-cost-h">
  <div class="d-wrap d-split">
    <div>
      <span class="d-eye">Indoor signage price</span>
      <h2 id="i-cost-h">How Much Do Indoor Signs Cost?</h2>
      <p>Prices depend on sign type, size, material, finish and lighting. As a guide, small acrylic boards start from about <strong>₹2,000</strong> and LED name boards from about <strong>₹1,000</strong>. Name plates, wayfinding systems and full-office packages are quoted after a quick look at your floor plan.</p>
      <ul class="d-ticks">
        <li><strong>Single signs:</strong> a reception logo, a neon wall or a cabin name plate</li>
        <li><strong>Sign sets:</strong> door, room number and restroom signs in a matching style</li>
        <li><strong>Full-office packages:</strong> reception, name plates, wayfinding and safety, at better per-sign pricing</li>
      </ul>
      <div class="d-btns"><a class="d-btn pri" href="https://brandsignages.com/contact-us">Get a Quote for My Office</a></div>
    </div>
    <img src="https://brandsignages.com/frontend/Images/indoor-signage6.webp" alt="Custom indoor sign designs and pricing" loading="lazy" decoding="async" style="width:100%;height:auto;border-radius:16px">
  </div>
</section>

<!-- ================= WHY ================= -->
<section class="d-sec" aria-labelledby="i-why-h">
  <div class="d-wrap">
    <div class="d-head">
      <span class="d-eye">Why Brand Signages</span>
      <h2 id="i-why-h">Why Choose Brand Signages for Indoor Signs</h2>
    </div>
    <div class="d-grid g3">
      <div class="d-prod"><div class="ph"><img src="https://brandsignages.com/frontend/Images/indoor-signage4.webp" alt="Durable indoor sign materials" loading="lazy" decoding="async" width="600" height="410"></div><div class="bd"><h3>Durable materials</h3><p>Premium acrylic, metal and glass, built to look sharp for years in busy offices and stores.</p></div></div>
      <div class="d-prod"><div class="ph"><img src="https://brandsignages.com/frontend/Images/indoor-signage5.webp" alt="Professional indoor signage finish" loading="lazy" decoding="async" width="600" height="410"></div><div class="bd"><h3>Professional finish</h3><p>Every detail is crafted to match your brand and create a polished impression on clients and staff.</p></div></div>
      <div class="d-prod"><div class="ph"><img src="https://brandsignages.com/frontend/Images/office-sign-3.webp" alt="Customised indoor sign design" loading="lazy" decoding="async" width="600" height="410"></div><div class="bd"><h3>Custom designs &amp; bulk orders</h3><p>Ready templates or fully custom designs, with bulk pricing for multi-floor and multi-branch projects.</p></div></div>
    </div>
  </div>
</section>

<!-- ================= PROCESS ================= -->
<section class="d-sec d-soft" id="process" aria-labelledby="i-proc-h">
  <div class="d-wrap">
    <div class="d-head">
      <span class="d-eye">How we work</span>
      <h2 id="i-proc-h">From Floor Plan to Finished Signage in 6 Steps</h2>
    </div>
    <div class="d-time">
      <div><h3>Consultation</h3><p>Share your floor plan, brand guidelines and goals.</p></div>
      <div><h3>Sign schedule</h3><p>We list every sign needed, room by room.</p></div>
      <div><h3>Design mockups</h3><p>See how the signs will look in your space before production.</p></div>
      <div><h3>Fabrication</h3><p>Made in-house with strict quality checks.</p></div>
      <div><h3>Installation</h3><p>Neat, level mounting by our own team.</p></div>
      <div><h3>Support</h3><p>Add-ons and updates as your team grows.</p></div>
    </div>
  </div>
</section>

<!-- ================= TESTIMONIALS + LOGOS ================= -->
<section class="d-sec" aria-labelledby="i-rev-h">
  <div class="d-wrap">
    <div class="d-head">
      <span class="d-eye">Customer reviews</span>
      <h2 id="i-rev-h">What Our Customers Say</h2>
    </div>
    <div class="d-grid g3">
      <div class="o-q"><span class="st">★★★★★</span><p>I got the best quality branding interior signage, which turned out amazing! I love the sleek design that perfectly blends the company's values, and it has received countless compliments from visitors.</p><div class="who"><img src="https://brandsignages.com/frontend/Images/anil-kumar.webp" alt="Anil Kumar" loading="lazy" width="48" height="48"><div><b>Anil Kumar</b><small>Home decor brand founder</small></div></div></div>
      <div class="o-q"><span class="st">★★★★★</span><p>Our interior signs helped us highlight promotions effectively. Sales have noticeably increased, and customers find it easier to navigate our store.</p><div class="who"><img src="https://brandsignages.com/frontend/Images/nitish-r.webp" alt="Nitish R" loading="lazy" width="48" height="48"><div><b>Nitish R</b><small>Business owner</small></div></div></div>
      <div class="o-q"><span class="st">★★★★★</span><p>From consultation to installation, the team was professional and efficient. Their suggestions gave us durable, beautifully crafted custom indoor signs. We'll return for future projects!</p><div class="who"><img src="https://brandsignages.com/frontend/Images/sudip-gupta.webp" alt="Sudip Gupta" loading="lazy" width="48" height="48"><div><b>Sudip Gupta</b><small>Business owner</small></div></div></div>
      <div class="o-q"><span class="st">★★★★★</span><p>Our new sign board and wall graphics have transformed our workspace. They're eye-catching and trendy, making a strong impression on everyone who walks in.</p><div class="who"><img src="https://brandsignages.com/frontend/Images/baibhab-s.webp" alt="Baibhab S" loading="lazy" width="48" height="48"><div><b>Baibhab S</b><small>Agency founder</small></div></div></div>
      <div class="o-q"><span class="st">★★★★★</span><p>The indoor signage was worth the money. It attracts customers and adds a premium look to our brand. I highly recommend it!</p><div class="who"><img src="https://brandsignages.com/frontend/Images/dhruva.webp" alt="Dhruva" loading="lazy" width="48" height="48"><div><b>Dhruva</b><small>Store owner</small></div></div></div>
      <div class="o-q" style="justify-content:center;text-align:center;background:var(--dark);border-color:var(--dark)"><p style="color:#ced4da;flex:0">Rated <b style="display:inline;color:#fff">4.8★</b> from 400+ Google reviews</p><div class="d-btns" style="justify-content:center"><a class="d-btn pri" href="https://g.page/r/CfwSx40PFmfKEAI/review" target="_blank" rel="noopener">Read &amp; Write Reviews</a></div></div>
    </div>
    <h3 style="text-align:center;margin:56px 0 22px">Trusted by Offices, Hospitals and Brands</h3>
    <div class="d-logos">
      <img src="https://brandsignages.com/frontend/Images/client-logo/client1.webp" alt="White Gold" loading="lazy" width="160" height="64">
      <img src="https://brandsignages.com/frontend/Images/client-logo/client2.webp" alt="Manthan" loading="lazy" width="160" height="64">
      <img src="https://brandsignages.com/frontend/Images/client-logo/client3.webp" alt="Sobha" loading="lazy" width="160" height="64">
      <img src="https://brandsignages.com/frontend/Images/client-logo/client4.webp" alt="Societe Generale" loading="lazy" width="160" height="64">
      <img src="https://brandsignages.com/frontend/Images/client-logo/client5.webp" alt="HashedIn" loading="lazy" width="160" height="64">
      <img src="https://brandsignages.com/frontend/Images/client-logo/client6.webp" alt="Innoviti" loading="lazy" width="160" height="64">
      <img src="https://brandsignages.com/frontend/Images/client-logo/client7.webp" alt="Puravankara" loading="lazy" width="160" height="64">
      <img src="https://brandsignages.com/frontend/Images/client-logo/client8.webp" alt="Flipkart" loading="lazy" width="160" height="64">
      <img src="https://brandsignages.com/frontend/Images/client-logo/client9.webp" alt="VYMO" loading="lazy" width="160" height="64">
      <img src="https://brandsignages.com/frontend/Images/client-logo/client10.webp" alt="Indusface" loading="lazy" width="160" height="64">
      <img src="https://brandsignages.com/frontend/Images/client-logo/client11.webp" alt="Chargebee" loading="lazy" width="160" height="64">
      <img src="https://brandsignages.com/frontend/Images/client-logo/client12.webp" alt="Brand Signages client" loading="lazy" width="160" height="64">
      <img src="https://brandsignages.com/frontend/Images/client-logo/client13.webp" alt="Natural" loading="lazy" width="160" height="64">
      <img src="https://brandsignages.com/frontend/Images/client-logo/client14.webp" alt="Vakil Search" loading="lazy" width="160" height="64">
      <img src="https://brandsignages.com/frontend/Images/client-logo/client15.webp" alt="Bhive Workspace" loading="lazy" width="160" height="64">
      <img src="https://brandsignages.com/frontend/Images/client-logo/client16.webp" alt="Apollo Hospitals" loading="lazy" width="160" height="64">
      <img src="https://brandsignages.com/frontend/Images/client-logo/client17.webp" alt="Adarsh Developers" loading="lazy" width="160" height="64">
      <img src="https://brandsignages.com/frontend/Images/client-logo/client18.webp" alt="New Horizon Educational Institution" loading="lazy" width="160" height="64">
    </div>
  </div>
</section>

<!-- ================= CITIES ================= -->
<section class="d-sec d-soft" aria-labelledby="i-loc-h">
  <div class="d-wrap">
    <div class="d-head">
      <span class="d-eye">Near you</span>
      <h2 id="i-loc-h">Indoor &amp; Office Signage in Bangalore, Mumbai and Chennai</h2>
    </div>
    <div class="d-grid g3 d-city">
      <a href="https://brandsignages.com/office-desk-signs-in-bangalore"><img src="https://brandsignages.com/frontend/Images/new/Bangalore.webp" alt="Indoor office signage in Bangalore" loading="lazy" decoding="async" width="600" height="375"><span>Office Signage in Bangalore →</span></a>
      <a href="https://brandsignages.com/office-signages-in-mumbai"><img src="https://brandsignages.com/frontend/Images/new/Mumbai.webp" alt="Indoor office signage in Mumbai" loading="lazy" decoding="async" width="600" height="375"><span>Office Signage in Mumbai →</span></a>
      <a href="https://brandsignages.com/signage-in-chennai"><img src="https://brandsignages.com/frontend/Images/new/Chennai.webp" alt="Indoor signage in Chennai" loading="lazy" decoding="async" width="600" height="375"><span>Signage in Chennai →</span></a>
    </div>
  </div>
</section>

<!-- ================= BLOGS ================= -->
<section class="d-sec" aria-labelledby="i-blog-h">
  <div class="d-wrap">
    <div class="d-head">
      <span class="d-eye">Learn more</span>
      <h2 id="i-blog-h">Indoor &amp; Office Signage Guides</h2>
    </div>
    <div class="d-grid g3">
      <a class="d-blog" href="https://brandsignages.com/blogs/reception-sign-board-design-make-a-strong-first-impression-inside-your-office"><div class="ph"><img src="https://brandsignages.com/storage/blogs/8fH5jQvDuqDGPMfTLX8CDJdHh6LSy5M5fZMgfGMX.webp" alt="Reception sign board design" loading="lazy" decoding="async" width="600" height="375"></div><div class="bd"><h3>Reception Sign Board Design for a Strong First Impression</h3><span class="d-more">Read guide →</span></div></a>
      <a class="d-blog" href="https://brandsignages.com/blogs/acrylic-office-name-plates-modern-clean-and-professional"><div class="ph"><img src="https://brandsignages.com/storage/blogs/tCop6ESb2tOM4NN9fmGFKccCUViqrxrIjE0AT264.webp" alt="Acrylic office name plates" loading="lazy" decoding="async" width="600" height="375"></div><div class="bd"><h3>Acrylic Office Name Plates: Modern &amp; Professional Designs</h3><span class="d-more">Read guide →</span></div></a>
      <a class="d-blog" href="https://brandsignages.com/blogs/workstation-name-plates-types-design-ideas-sizes-price-and-buying-guide-for-offices-in-india"><div class="ph"><img src="https://brandsignages.com/storage/blogs/MBOymeqCf06S5R6Fi3ngzi54qfmE43VVWOrsMMRs.webp" alt="Workstation name plates designs sizes and prices" loading="lazy" decoding="async" width="600" height="375"></div><div class="bd"><h3>Workstation Name Plates: Designs, Sizes &amp; Prices</h3><span class="d-more">Read guide →</span></div></a>
      <a class="d-blog" href="https://brandsignages.com/blogs/3d-letter-office-name-board-design-guide-modern-styles-concepts-branding-ideas"><div class="ph"><img src="https://brandsignages.com/storage/blogs/4etlFyloqd9oxIkmjTOpr1hY5vqqTTV67wlqbKcK.webp" alt="3D letter office name board design" loading="lazy" decoding="async" width="600" height="375"></div><div class="bd"><h3>3D Letter Office Name Board Design Guide</h3><span class="d-more">Read guide →</span></div></a>
      <a class="d-blog" href="https://brandsignages.com/blogs/company-name-plate-how-to-build-a-strong-brand-identity-at-your-entrance"><div class="ph"><img src="https://brandsignages.com/storage/blogs/tvpTRO8ObHUi95Zwy0vRuWR3IOKrL18kTzkbt2UK.webp" alt="Company name plate design" loading="lazy" decoding="async" width="600" height="375"></div><div class="bd"><h3>Company Name Plate: Build a Strong Brand Identity</h3><span class="d-more">Read guide →</span></div></a>
      <a class="d-blog" href="https://brandsignages.com/blogs/hanging-name-plates-for-office-smart-signage-that-saves-space-and-guides-people"><div class="ph"><img src="https://brandsignages.com/storage/blogs/ZaPOzJTP7C2cO27qjdrfun3kDuS9EalxnFOSvX4w.webp" alt="Hanging name plates for office" loading="lazy" decoding="async" width="600" height="375"></div><div class="bd"><h3>Hanging Name Plates for Office: Space-Saving Signage</h3><span class="d-more">Read guide →</span></div></a>
    </div>
  </div>
</section>

<!-- ================= FAQ ================= -->
<section class="d-sec d-soft" id="faq" aria-labelledby="i-faq-h">
  <div class="d-wrap">
    <div class="d-head">
      <span class="d-eye">FAQs</span>
      <h2 id="i-faq-h">Indoor Signage FAQs</h2>
    </div>
    <div class="d-faq">
      <details open><summary>What is indoor signage?</summary><div class="a"><p>Indoor signage is any sign used inside a building to brand the space, inform visitors or guide them. It includes reception logo signs, office name plates, door and room number signs, wayfinding and directional signs, restroom and safety signs, point-of-purchase displays and indoor digital screens.</p></div></details>
      <details><summary>What are the main types of indoor signs?</summary><div class="a"><p>The main types are reception and logo signs, office name boards and name plates, door and room identification signs, wayfinding and directional signs, restroom signs, safety and fire signs, point-of-purchase (POP) signs, indoor LED and neon signs, and digital displays.</p></div></details>
      <details><summary>What are some good indoor signage ideas for offices?</summary><div class="a"><p>Popular ideas include a 3D acrylic or halo-lit metal logo wall at reception, glass-door cabin name plates, themed meeting-room signs, frosted glass branding, wayfinding arrows on each floor, modern room number signs and a neon feature sign in the breakout area.</p></div></details>
      <details><summary>Which material is best for indoor signs?</summary><div class="a"><p>Acrylic is the most popular for its clean, glossy finish and easy customisation. Stainless steel and brass give a premium corporate look, glass and frosted vinyl suit modern offices, and PVC or foam board is a budget option for temporary signs.</p></div></details>
      <details><summary>At what height should indoor signs be mounted?</summary><div class="a"><p>As common practice, door and room signs are mounted at about eye level (around 1.5 m to the centre of the sign) on the latch side of the door, while overhead directional signs need enough clearance for people to walk underneath (typically 2.1 m or more). Reception logos are usually placed just above eye level behind the desk.</p></div></details>
      <details><summary>Do you make office name plates and door signs?</summary><div class="a"><p>Yes. We make office name plates for cabins, doors and workstations, plus door signs, room number signs and desk signs in acrylic, stainless steel, brass, glass and wood.</p></div></details>
      <details><summary>What is wayfinding signage?</summary><div class="a"><p>Wayfinding signage is the system of directional signs, floor directories, maps and room identification signs that helps people find their way inside a building such as an office, hospital, mall or campus.</p></div></details>
      <details><summary>Can indoor signs be illuminated?</summary><div class="a"><p>Yes. Indoor signs can use LED backlighting, halo lighting behind metal letters, LED neon flex or edge-lit acrylic. Lighting adds a premium feel to reception and feature walls.</p></div></details>
      <details><summary>Can indoor signage match my brand guidelines?</summary><div class="a"><p>Yes. We match your brand colours, fonts, logo and finishes across every sign, so the reception, cabins, corridors and washrooms all feel consistent.</p></div></details>
      <details><summary>How much do indoor signs cost?</summary><div class="a"><p>Cost depends on the sign type, size, material, finish and lighting. Small acrylic boards start from about ₹2,000 and LED name boards from about ₹1,000. Name plates, wayfinding systems and full office signage packages are quoted after we understand your requirements.</p></div></details>
      <details><summary>Do you provide complete office signage packages?</summary><div class="a"><p>Yes. We design and install complete indoor signage packages covering reception branding, name plates, room and door signs, wayfinding, restroom and safety signs, so one partner handles everything.</p></div></details>
      <details><summary>Do indoor signs need maintenance?</summary><div class="a"><p>Very little. Wipe them with a soft, dry or slightly damp cloth and avoid harsh chemicals. Illuminated signs only need an occasional check of the power connection.</p></div></details>
    </div>
  </div>
</section>

<!-- ================= CTA ================= -->
<section class="d-sec">
  <div class="d-wrap">
    <div class="d-cta">
      <div>
        <span class="d-eye">Free mockup · No obligation</span>
        <h2>Sign Your Whole Office, One Partner</h2>
        <p>Send us your floor plan or a few photos of your space. We'll suggest the signs you need, share mockups and give you one clear quote.</p>
        <div class="d-btns">
          <a class="d-btn pri" href="https://brandsignages.com/contact-us">Get My Free Mockup</a>
          <a class="d-btn sec" href="https://wa.me/918006606080?text=Hi%2C%20I%20need%20indoor%20signage%20for%20my%20office" target="_blank" rel="noopener">WhatsApp Your Floor Plan</a>
        </div>
      </div>
      <ul>
        <li><b>✓</b> Reception to restroom: every sign</li>
        <li><b>✓</b> Matched to your brand</li>
        <li><b>✓</b> Installed by our team</li>
        <li><b>✓</b> sales@brandsignages.com</li>
      </ul>
    </div>
  </div>
</section>

</div>

<script>
(function(){
  var btns=[].slice.call(document.querySelectorAll('.o-f')),figs=[].slice.call(document.querySelectorAll('#oGal figure')),more=document.getElementById('oMore'),all=false,cur='all';
  function render(){var n=0;figs.forEach(function(f){var ok=cur==='all'||f.getAttribute('data-c')===cur;if(ok)n++;f.hidden=!ok||(!all&&cur==='all'&&n>16);});more.hidden=all||cur!=='all';}
  btns.forEach(function(b){b.addEventListener('click',function(){cur=b.getAttribute('data-f');btns.forEach(function(x){x.setAttribute('aria-pressed',x===b)});render();});});
  more.addEventListener('click',function(){all=true;render();});
  render();
})();
</script>

  @endsection