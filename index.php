<?php
declare(strict_types=1);

// RichApps PHP edition — keeps the existing page behavior and assets.
// Server headers are sent before the original HTML is rendered.
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#10264a">
<link rel="icon" type="image/png" href="Logooficialweb.png">
<meta name="description" content="Rich Rey Studios Independiente crea aplicaciones Android, soluciones digitales y juegos móviles.">
<meta name="referrer" content="strict-origin-when-cross-origin">
<meta http-equiv="Content-Security-Policy" content="default-src 'self'; img-src 'self' data:; style-src 'self' 'unsafe-inline'; script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://counterapi.com; connect-src 'self' https://api.github.com https://api.counterapi.dev https://counterapi.com https://abacus.jasoncameron.dev; img-src 'self' data: https://counterapi.com; object-src 'none'; base-uri 'self'; form-action 'self';">
<title>Rich Rey Studios Independiente — Ideas digitales para la vida diaria</title>
<style>
:root{color-scheme:light;--navy:#10264a;--blue:#2563eb;--cyan:#53c7e8;--ink:#182b45;--muted:#66758b;--bg:#f3f7fc;--line:#e2eaf4}
*{box-sizing:border-box}body{margin:0;font-family:Inter,system-ui,-apple-system,Segoe UI,sans-serif;background:var(--bg);color:var(--ink);line-height:1.6}
.logo-concept,#logo-organizacion{display:none!important}
header{background:var(--bg);color:var(--ink);padding:0 22px 24px}.cover{max-width:1100px;height:clamp(190px,28vw,300px);margin:0 auto;position:relative;overflow:visible;border-radius:0 0 22px 22px;background:radial-gradient(circle at 78% 22%,#56c9e8 0,transparent 23%),radial-gradient(circle at 18% 100%,#2563eb 0,transparent 38%),linear-gradient(120deg,#0b1d39,#123e70 58%,#176b91);box-shadow:0 14px 34px #10264a22}.cover:before,.cover:after{content:"";position:absolute;border:1px solid #ffffff20;border-radius:50%;pointer-events:none}.cover:before{width:330px;height:330px;right:8%;top:-190px}.cover:after{width:210px;height:210px;right:22%;bottom:-150px}.cover-copy{position:absolute;left:clamp(175px,20vw,245px);right:28px;bottom:30px;max-width:680px;color:#fff;z-index:1}.cover-kicker{font-size:.75rem;letter-spacing:2.5px;text-transform:uppercase;color:#9ee9fa;font-weight:800}.cover-copy strong{display:block;font-size:clamp(1.4rem,4vw,2.6rem);line-height:1.12;margin-top:8px}.cover-copy span{display:block;color:#d9e9fa;margin-top:7px;font-size:.95rem}.cover nav{position:absolute;right:24px;top:22px;z-index:5}.brand{display:none}.menu-wrap{position:relative}.menu-toggle{width:48px;height:44px;border:1px solid #ffffff70;border-radius:12px;background:#ffffff18;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:5px;cursor:pointer;backdrop-filter:blur(8px)}.menu-toggle span{display:block;width:21px;height:2px;background:#fff;border-radius:3px}.menu-toggle:hover,.menu-toggle:focus-visible{background:#ffffff30;outline:2px solid #9ee9fa;outline-offset:2px}.menu-panel{display:none;position:absolute;right:0;top:54px;z-index:20;width:225px;padding:9px;background:#fff;border:1px solid #d7e3f1;border-radius:14px;box-shadow:0 16px 40px #061a3580}.menu-panel.open{display:block}.menu-panel a{display:block;color:#17345a;text-decoration:none;padding:11px 13px;border-radius:9px;font-size:.95rem;font-weight:600}.menu-panel a:hover,.menu-panel a:focus-visible{background:#eaf2fc;outline:none}.profile-head{max-width:1100px;margin:0 auto;background:#fff;border:1px solid var(--line);border-radius:0 0 20px 20px;padding:0 30px 22px;display:flex;align-items:flex-end;gap:22px;box-shadow:0 8px 24px #15365b0b}.profile-logo{width:132px;height:132px;flex:0 0 132px;margin-top:-58px;position:relative;z-index:2;border-radius:50%;background:#fff;border:6px solid #fff;box-shadow:0 3px 18px #10264a25;display:grid;place-items:center;overflow:hidden}.profile-logo img{width:100%;height:100%;object-fit:contain;border-radius:50%}.profile-details{flex:1;min-width:0;padding:14px 0 0}.profile-details h1{font-size:clamp(1.25rem,3vw,1.8rem);line-height:1.2;color:var(--navy);margin:0 0 5px}.profile-details p{margin:0;color:var(--muted);font-size:.95rem}.profile-tag{display:inline-block;margin-top:10px;border-radius:20px;background:#eaf4ff;color:#235b9c;padding:5px 11px;font-size:.76rem;font-weight:800}.identity{margin-top:28px}.identity-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:15px}.identity-card{background:#e5edf8;border:1px solid #bdcde1;border-radius:16px;padding:22px}.identity-card h3{color:var(--navy);margin:0 0 8px}.identity-card p{color:#4c607a;margin:0}
.hero{max-width:1100px;margin:24px auto 0;padding:0 4px}.eyebrow{text-transform:uppercase;letter-spacing:2px;color:#2563eb;font-size:.78rem;font-weight:700}.hero h1{font-size:clamp(1.7rem,4vw,2.6rem);line-height:1.1;max-width:760px;margin:8px 0;color:var(--navy)}.hero p{font-size:1.02rem;color:var(--muted);max-width:700px;margin:0}
main{max-width:1100px;margin:-35px auto 0;padding:0 22px 70px}.panel{background:white;border:1px solid var(--line);border-radius:22px;padding:34px;box-shadow:0 18px 55px #15365b12}.section-title{font-size:1.8rem;color:var(--navy);margin:0 0 8px}.intro{color:var(--muted);margin:0 0 25px}.projects{display:grid;grid-template-columns:1fr;gap:16px}.project{border:1px solid #b4c7df;border-radius:16px;padding:26px 30px;background:linear-gradient(120deg,#d4e1f2,#e2ebf7);box-shadow:0 6px 18px #15365b16}.project .symbol{width:42px;height:42px;border-radius:13px;background:#e8f2ff;color:var(--blue);display:grid;place-items:center;font-weight:800;font-size:1.15rem}.project-logo{overflow:hidden;background:#fff!important;padding:8px}.project-logo img{display:block;width:100%;height:100%;object-fit:contain}.project .medical-logo{width:64px;height:64px;padding:0;background:transparent;border-radius:15px;overflow:hidden}.project .medical-logo img{display:block;width:100%;height:100%;object-fit:contain}.project.medical-project,.project.project-row{display:flex;align-items:center;gap:26px;padding:26px 30px}.project.medical-project{grid-column:1/-1}.project.project-row .symbol{flex:0 0 124px;width:124px;height:124px;border-radius:20px;font-size:1.8rem}.project.project-row .project-info{flex:1;min-width:0}.project.project-row h3{margin:0 0 7px;font-size:1.35rem}.project.project-row p{margin:0 0 13px;font-size:1rem}.project.medical-project .medical-logo{display:flex;flex:0 0 124px;width:124px;height:124px;align-items:center;justify-content:center;border-radius:20px;overflow:hidden}.project.medical-project .medical-logo img{display:block;width:100%;height:100%;object-fit:contain}.project.medical-project .project-info{flex:1;min-width:0}.project.medical-project h3{margin:0 0 7px;font-size:1.35rem}.project.medical-project p{font-size:1rem;margin:0 0 13px}.mjc-actions{display:flex;flex-wrap:wrap;align-items:center;gap:10px;margin:14px 0 7px}.mjc-actions a,.mjc-play{min-height:44px;display:inline-flex;align-items:center;justify-content:center;gap:9px;padding:10px 16px;border-radius:11px;font-size:.9rem;font-weight:800;text-decoration:none}.mjc-download{background:#1458c8;color:#fff;border:1px solid #1458c8;box-shadow:0 5px 14px #1458c833}.mjc-download:hover,.mjc-download:focus-visible{background:#0e459f;outline:2px solid #8bb8ff;outline-offset:2px}.mjc-play{background:#f2f5f9;color:#526176;border:1px solid #cbd5e1;cursor:default}.mjc-play svg{width:19px;height:19px;flex:0 0 19px}.mjc-note{display:block;color:#63748b;font-size:.78rem;margin-top:7px}.mjc-download-count{display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-top:10px;padding:9px 12px;background:#eef4fc;border:1px solid #d5e1f0;border-radius:10px;color:#52657d;font-size:.82rem;font-weight:700}.mjc-download-count .counterapi{display:inline-flex!important;align-items:center;min-height:0!important;min-width:34px;color:#123e70;font-weight:800}.mjc-loading{display:inline-flex;align-items:center;gap:8px;color:#52657d;font-weight:700}.mjc-spinner{width:16px;height:16px;border:2px solid #c7d8ee;border-top-color:#1763c6;border-right-color:#1763c6;border-radius:50%;display:inline-block;animation:mjc-spin .75s linear infinite;flex:0 0 16px}@keyframes mjc-spin{to{transform:rotate(360deg)}}@media(prefers-reduced-motion:reduce){.mjc-spinner{animation-duration:2.5s}}@media(max-width:650px){.mjc-actions{align-items:stretch}.mjc-actions a,.mjc-play{width:100%;font-size:.84rem;padding:10px 12px}}.project h3{margin:15px 0 6px;color:var(--navy)}.project p{color:var(--muted);font-size:.94rem;margin:0 0 14px}.status{font-size:.76rem;font-weight:700;color:#2862a9;background:#edf5ff;border-radius:20px;padding:5px 10px;display:inline-block}.about{margin-top:22px;display:grid;grid-template-columns:1.2fr .8fr;gap:18px}.about>div{background:#f6f9fd;border:1px solid var(--line);border-radius:16px;padding:24px}.about h2{color:var(--navy);margin-top:0}.about p{color:var(--muted);margin-bottom:0}footer{background:#0e2140;color:#c7d5e8;padding:30px 22px;text-align:center}footer a{color:#9fe6f6}footer p{margin:5px}.visit-counter-wrap{margin:0 auto 18px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:7px;color:#dce9f8;font-size:.9rem;font-weight:600}.visit-counter-wrap .counterapi{display:block;min-height:44px;min-width:150px;color:#fff;text-align:center}
@media(max-width:650px){.cover{height:205px;border-radius:0 0 16px 16px}.cover nav{right:16px;top:14px}.cover-copy{left:116px;right:14px;bottom:20px;max-width:calc(100% - 130px)}.cover-kicker{font-size:.62rem;letter-spacing:1.4px}.cover-copy strong{font-size:1.28rem;line-height:1.12}.cover-copy span{font-size:.82rem}.profile-head{padding:0 17px 18px;gap:14px;align-items:flex-start;border-radius:0 0 16px 16px}.profile-logo{width:94px;height:94px;flex-basis:94px;margin-top:-38px;border-width:4px}.profile-details{padding-top:10px}.profile-details h1{font-size:1.15rem}.profile-details p{font-size:.82rem;line-height:1.4}.profile-tag{font-size:.68rem;margin-top:7px}.hero{margin-top:20px}.about,.identity-grid{grid-template-columns:1fr}.panel{padding:22px}.project.medical-project{gap:16px;padding:18px}.project.medical-project,.project.project-row{gap:16px;padding:18px}.project.medical-project .medical-logo,.project.project-row .symbol{flex-basis:92px;width:92px;height:92px;border-radius:16px}.project.project-row .symbol{font-size:1.35rem}.project.project-row h3{font-size:1.15rem}.project.project-row p{font-size:.9rem}.project.medical-project h3{font-size:1.15rem}.project.medical-project p{font-size:.9rem}}

/* RichApps visual refresh — CSS only. Existing HTML, counters, links and scripts remain unchanged. */
:root{--navy:#102b55;--blue:#1769e0;--cyan:#48c5e8;--ink:#18304f;--muted:#64758d;--bg:#f2f6fc;--line:#dce7f5}
body{background:radial-gradient(circle at 8% 8%,#e4f0ff 0,transparent 30%),linear-gradient(180deg,#f7faff,#edf3fb);color:var(--ink)}
header{padding:0 18px 30px;background:transparent}
.cover{max-width:1180px;height:clamp(220px,29vw,330px);border-radius:0 0 30px 30px;background:radial-gradient(circle at 82% 18%,#62dcf3 0,transparent 22%),radial-gradient(circle at 20% 100%,#347ff1 0,transparent 38%),linear-gradient(120deg,#091b3b,#124c91 60%,#087eaa);box-shadow:0 22px 55px #123c702b}
.cover:before{width:420px;height:420px;right:7%;top:-240px;border-color:#ffffff25}
.cover:after{width:280px;height:280px;right:24%;bottom:-200px;border-color:#ffffff20}
.cover-copy{left:clamp(190px,23vw,285px);bottom:38px;max-width:690px}
.cover-kicker{color:#a9efff;letter-spacing:3px}
.cover-copy strong{font-size:clamp(1.8rem,4.5vw,3.2rem);letter-spacing:-1.2px}
.cover-copy span{font-size:1rem;color:#e1efff}
.menu-toggle{width:50px;height:48px;border-radius:15px;background:#ffffff20;border-color:#ffffff55;box-shadow:0 8px 22px #061b3c30}
.menu-panel{border:1px solid #dce8f6;border-radius:16px;box-shadow:0 18px 45px #09254a30}
.menu-panel a{padding:12px 14px}
.profile-head{max-width:1180px;border-radius:0 0 26px 26px;padding:0 34px 25px;box-shadow:0 14px 35px #173d6c12;border-color:#e4edf8}
.profile-logo{width:142px;height:142px;flex-basis:142px;border-radius:28px;margin-top:-64px;border:6px solid #fff;box-shadow:0 12px 30px #0d2d5625}
.profile-logo img{border-radius:20px}
.profile-details h1{font-size:clamp(1.4rem,3vw,2rem);letter-spacing:-.5px}
.profile-tag{background:#e8f2ff;color:#1457b4;border:1px solid #d2e5ff}
.hero{max-width:1180px;margin:34px auto 0;padding:0 8px}
.hero .eyebrow{color:#1769e0;letter-spacing:2.2px}
.hero h1{font-size:clamp(1.9rem,4vw,2.8rem);letter-spacing:-1px}
.hero p{font-size:1.05rem}
main{max-width:1180px;margin:0 auto;padding:0 18px 76px}
.panel{padding:36px;border-radius:28px;border:1px solid #e1eaf6;box-shadow:0 22px 60px #12365f12}
.section-title{font-size:clamp(1.55rem,3vw,2rem);letter-spacing:-.6px}
.intro{font-size:1rem}
.projects{grid-template-columns:repeat(2,minmax(0,1fr));gap:20px}
.project,.project.project-row,.project.medical-project{display:flex;flex-direction:column;align-items:stretch;gap:16px;min-width:0;padding:23px;border:1px solid #dce8f7;border-radius:22px;background:linear-gradient(145deg,#fff,#f4f8ff);box-shadow:0 10px 28px #173d6c0d;transition:transform .2s ease,box-shadow .2s ease,border-color .2s ease}
.project:hover{transform:translateY(-4px);box-shadow:0 18px 36px #173d6c18;border-color:#b9d4f8}
.project.medical-project{grid-column:auto}
.project .medical-logo,.project.medical-project .medical-logo,.project.project-row .symbol{width:100%;height:150px;flex:0 0 150px;max-width:none;border-radius:18px;background:linear-gradient(145deg,#eaf3ff,#dceaff);padding:14px;display:grid;place-items:center;overflow:hidden}
.project .medical-logo img,.project.medical-project .medical-logo img,.project.project-row .symbol img{width:100%;height:100%;object-fit:contain}
.project.project-row .symbol{font-size:1.5rem}
.project-info{width:100%;min-width:0}
.project h3,.project.project-row h3,.project.medical-project h3{font-size:1.25rem;line-height:1.25;margin:0 0 8px;color:#102b55}
.project p,.project.project-row p,.project.medical-project p{font-size:.94rem;line-height:1.55;color:#62748c;margin:0 0 14px}
.status{background:#eaf3ff;color:#1559b7;border:1px solid #d6e7ff;padding:6px 11px}
.mjc-actions{display:grid;grid-template-columns:1fr;gap:9px}
.mjc-actions a,.mjc-play{width:100%;min-height:46px;border-radius:13px}
.mjc-download{background:linear-gradient(135deg,#1769e0,#1251b8);box-shadow:0 8px 18px #1769e033}
.mjc-play{background:#f0f4fa}
.mjc-download-count{border-radius:12px;background:#edf5ff;border-color:#d9e8fa}
.identity{margin-top:34px}
.identity-grid{gap:16px}
.identity-card{border-radius:18px;padding:22px;background:linear-gradient(145deg,#f2f7ff,#e8f1fc);border-color:#dce8f7}
.identity-card h3{font-size:1.1rem}
.about{gap:16px}
.about>div{border-radius:18px;background:#f7faff;border-color:#e0eaf6}
footer{background:linear-gradient(120deg,#081a38,#103c72);padding:34px 18px;color:#dceaff}
footer a{color:#8ee8ff}
.visit-counter-wrap{font-size:.85rem;letter-spacing:.5px}
.visit-counter-wrap .counterapi{font-size:1.5rem;font-weight:800}
@media(max-width:760px){
 header{padding:0 10px 22px}
 .cover{height:218px;border-radius:0 0 22px 22px}
 .cover-copy{left:118px;right:16px;bottom:22px;max-width:none}
 .cover-copy strong{font-size:1.45rem;letter-spacing:-.4px}
 .cover-copy span{font-size:.82rem}
 .profile-head{padding:0 16px 18px;gap:13px;border-radius:0 0 20px 20px}
 .profile-logo{width:88px;height:88px;flex-basis:88px;margin-top:-34px;border-radius:20px;padding:3px}
 .profile-logo img{border-radius:14px}
 .profile-details{padding-top:8px}
 .profile-details h1{font-size:1.05rem}
 .profile-details p{font-size:.78rem}
 .profile-tag{font-size:.64rem;padding:4px 8px}
 .hero{margin-top:24px;padding:0 5px}
 .hero h1{font-size:1.75rem}
 .hero p{font-size:.92rem}
 main{padding:0 10px 54px}
 .panel{padding:19px;border-radius:21px}
 .projects{grid-template-columns:repeat(2,minmax(0,1fr));gap:11px}
 .project,.project.project-row,.project.medical-project{padding:12px;gap:11px;border-radius:17px}
 .project .medical-logo,.project.medical-project .medical-logo,.project.project-row .symbol{height:105px;flex-basis:105px;border-radius:13px;padding:8px}
 .project h3,.project.project-row h3,.project.medical-project h3{font-size:1rem}
 .project p,.project.project-row p,.project.medical-project p{font-size:.79rem;line-height:1.45}
 .status{font-size:.67rem;padding:4px 8px}
 .mjc-actions{gap:7px}
 .mjc-actions a,.mjc-play{min-height:42px;font-size:.76rem;padding:8px 9px}
 .mjc-note{font-size:.68rem;line-height:1.4}
 .mjc-download-count{font-size:.7rem;padding:8px;gap:5px}
 .identity{margin-top:24px}
 .identity-grid{grid-template-columns:1fr;gap:10px}
 .identity-card{padding:17px}
 .about{grid-template-columns:1fr}
}
@media(max-width:390px){
 .projects{gap:8px}
 .project,.project.project-row,.project.medical-project{padding:10px}
 .project .medical-logo,.project.medical-project .medical-logo,.project.project-row .symbol{height:88px;flex-basis:88px}
 .project h3,.project.project-row h3,.project.medical-project h3{font-size:.92rem}
 .project p,.project.project-row p,.project.medical-project p{font-size:.74rem}
}
@media(prefers-reduced-motion:reduce){.project{transition:none}.project:hover{transform:none}}


/* RichApps square mirror-glass refresh — visual layer only; PHP, HTML and scripts stay intact. */
:root{
  --glass-line:rgba(255,255,255,.72);
  --glass-edge:rgba(112,157,211,.42);
  --glass-shadow:0 12px 30px rgba(22,57,101,.13),inset 0 1px 0 rgba(255,255,255,.88);
}
*,*::before,*::after{border-radius:0!important}
body{
  background:
    linear-gradient(135deg,rgba(255,255,255,.72),rgba(225,237,252,.78)),
    radial-gradient(circle at 12% 12%,#d8edff,transparent 36%),
    #eaf1fa;
}
.cover{
  border:1px solid rgba(255,255,255,.35);
  box-shadow:0 18px 42px rgba(8,35,76,.24),inset 0 1px 0 rgba(255,255,255,.25);
}
.cover:before,.cover:after{border-radius:0!important;transform:rotate(28deg)}
.menu-toggle{
  border:1px solid rgba(255,255,255,.7);
  background:rgba(235,247,255,.16);
  box-shadow:0 7px 18px rgba(4,23,53,.2),inset 0 1px 0 rgba(255,255,255,.35);
}
.menu-panel,.profile-head,.panel,.project,.identity-card,.about>div{
  background:linear-gradient(135deg,rgba(255,255,255,.78),rgba(231,241,253,.58));
  border:1px solid var(--glass-line);
  outline:1px solid rgba(115,157,207,.16);
  box-shadow:var(--glass-shadow);
  -webkit-backdrop-filter:blur(14px) saturate(135%);
  backdrop-filter:blur(14px) saturate(135%);
}
.profile-logo{
  background:rgba(255,255,255,.72);
  border:1px solid rgba(255,255,255,.9);
  box-shadow:0 9px 22px rgba(20,55,96,.18),inset 0 1px 0 #fff;
}
.profile-logo img,.project-logo img,.medical-logo img{object-fit:contain}
.profile-tag,.status{
  border:1px solid rgba(255,255,255,.88);
  background:rgba(220,237,255,.62);
  box-shadow:0 4px 12px rgba(30,76,132,.08),inset 0 1px 0 rgba(255,255,255,.9);
}
.project,.project.project-row,.project.medical-project{
  background:linear-gradient(145deg,rgba(255,255,255,.84),rgba(224,238,255,.62));
  border:1px solid rgba(255,255,255,.9);
  outline:1px solid rgba(103,151,207,.2);
  box-shadow:0 9px 24px rgba(23,61,108,.12),inset 0 1px 0 rgba(255,255,255,.95);
  transition:transform .18s ease,box-shadow .18s ease;
}
.project:hover{
  transform:translateY(-2px);
  box-shadow:0 14px 28px rgba(23,61,108,.16),inset 0 1px 0 #fff;
}
.project .medical-logo,.project.medical-project .medical-logo,.project.project-row .symbol{
  background:linear-gradient(145deg,rgba(239,247,255,.88),rgba(208,227,250,.7));
  border:1px solid rgba(255,255,255,.9);
  box-shadow:inset 0 1px 0 #fff,0 5px 14px rgba(35,77,129,.1);
}
.mjc-actions a,.mjc-play{
  border:1px solid rgba(255,255,255,.8);
  box-shadow:0 5px 13px rgba(24,65,119,.13),inset 0 1px 0 rgba(255,255,255,.35);
}
.mjc-download{
  background:linear-gradient(135deg,#2679ec,#104eae);
  border-color:rgba(255,255,255,.55);
}
.mjc-download-count{
  background:rgba(229,241,255,.72);
  border:1px solid rgba(255,255,255,.92);
  box-shadow:inset 0 1px 0 #fff,0 5px 13px rgba(28,70,122,.08);
}
.identity-card,.about>div{
  background:linear-gradient(135deg,rgba(255,255,255,.7),rgba(221,235,252,.64));
}
footer{box-shadow:0 -10px 28px rgba(7,29,62,.12)}
.mjc-spinner{border-radius:0!important}
@media(max-width:760px){
  .project:hover{transform:none}
  .panel{padding:18px}
  .project,.project.project-row,.project.medical-project{padding:13px}
}
@media(prefers-reduced-motion:reduce){.project{transition:none}}


/* Regla final: ninguna esquina redondeada en ningún elemento, también en móvil. */
*,*::before,*::after{
  border-radius:0 !important;
}

/* Logo suspendido: caída, rebote y balanceo al cargar. Solo presentación visual. */
.hanging-logo{
  position:absolute;z-index:6;top:0;left:clamp(20px,4vw,52px);
  width:142px;height:190px;display:block;transform-origin:50% 0;
  animation:richapps-logo-drop 1.95s cubic-bezier(.2,.78,.24,1) both;
  filter:drop-shadow(0 12px 13px rgba(4,22,48,.24));
  pointer-events:none;
}
.hanging-logo .wire{
  position:absolute;top:0;width:2px;height:55px;
  background:linear-gradient(90deg,#71849b,#f8fdff 48%,#61758e);
  box-shadow:0 0 2px rgba(255,255,255,.8);
}
.hanging-logo .wire:before{
  content:"";position:absolute;top:-2px;left:-3px;width:8px;height:8px;
  background:linear-gradient(135deg,#f9fdff,#8195ad);
  border:1px solid #526983;
}
.hanging-logo .wire-left{left:30px}
.hanging-logo .wire-right{right:30px}
.hanging-logo .hanging-plaque{
  position:absolute;top:54px;left:0;width:142px;height:124px;
  display:grid;place-items:center;padding:9px;
  background:linear-gradient(145deg,rgba(255,255,255,.96),rgba(208,228,250,.88));
  border:1px solid rgba(255,255,255,.98);
  outline:1px solid rgba(76,112,153,.65);
  box-shadow:inset 0 1px 0 #fff,inset 0 -5px 14px rgba(74,113,158,.13),0 8px 18px rgba(5,25,54,.22);
  -webkit-backdrop-filter:blur(12px) saturate(140%);
  backdrop-filter:blur(12px) saturate(140%);
}
.hanging-logo .hanging-plaque img{
  display:block;width:100%;height:100%;object-fit:contain;
}
@keyframes richapps-logo-drop{
  0%{transform:translateY(-230px) rotate(0deg)}
  48%{transform:translateY(0) rotate(5deg)}
  61%{transform:translateY(-13px) rotate(-4deg)}
  73%{transform:translateY(0) rotate(2.8deg)}
  84%{transform:translateY(-5px) rotate(-1.7deg)}
  93%{transform:translateY(0) rotate(.8deg)}
  100%{transform:translateY(0) rotate(0deg)}
}
@media(max-width:760px){
  .hanging-logo{left:13px;width:92px;height:112px}
  .hanging-logo .wire{height:31px;width:1.5px}
  .hanging-logo .wire-left{left:19px}
  .hanging-logo .wire-right{right:19px}
  .hanging-logo .hanging-plaque{top:30px;width:92px;height:80px;padding:6px}
}
@media(prefers-reduced-motion:reduce){
  .hanging-logo{animation:none;transform:none}
}


/* Carrusel horizontal de aplicaciones: conserva todas las tarjetas y sus funciones. */
.projects{
  display:flex!important;flex-wrap:nowrap!important;gap:18px!important;
  overflow-x:auto;overflow-y:hidden;scroll-snap-type:x mandatory;
  scroll-behavior:smooth;overscroll-behavior-x:contain;
  scrollbar-width:thin;scrollbar-color:#7ea6d8 rgba(215,230,248,.55);
  padding:5px 3px 17px;
  -webkit-overflow-scrolling:touch;
}
.projects>.project,
.projects>.project.medical-project,
.projects>.project.project-row{
  flex:0 0 calc(50% - 9px)!important;
  width:calc(50% - 9px)!important;min-width:0;
  scroll-snap-align:start;scroll-snap-stop:always;
  grid-column:auto!important;
}
.project-carousel-controls{
  display:flex;align-items:center;justify-content:center;gap:14px;
  margin:8px auto 3px;
}
.project-carousel-controls button{
  width:44px;height:44px;border:1px solid rgba(255,255,255,.9);
  background:linear-gradient(145deg,rgba(255,255,255,.9),rgba(218,234,253,.75));
  color:#174f96;font-size:1.35rem;font-weight:800;cursor:pointer;
  box-shadow:0 6px 15px rgba(24,65,119,.13),inset 0 1px 0 #fff;
}
.project-carousel-controls button:focus-visible{outline:2px solid #1769e0;outline-offset:3px}
.project-carousel-controls button:disabled{opacity:.35;cursor:not-allowed}
.project-carousel-hint{font-size:.8rem;color:#63758e;font-weight:700;letter-spacing:.2px}
@media(max-width:760px){
  .projects{gap:12px!important;padding-bottom:14px}
  .projects>.project,.projects>.project.medical-project,.projects>.project.project-row{
    flex-basis:82%!important;width:82%!important;
  }
  .project-carousel-controls{gap:12px}
  .project-carousel-controls button{width:40px;height:40px}
}
@media(prefers-reduced-motion:reduce){.projects{scroll-behavior:auto}}

</style>
</head>
<body>
<header><div class="cover"><div class="hanging-logo" id="hangingLogo" aria-label="Logotipo de RichApps suspendido por dos guayas">
<span class="wire wire-left" aria-hidden="true"></span><span class="wire wire-right" aria-hidden="true"></span>
<div class="hanging-plaque"><img src="Logooficialweb.png" alt="RichApps"></div>
</div><nav><div class="menu-wrap"><button class="menu-toggle" id="menuToggle" type="button" aria-label="Abrir menú" aria-expanded="false" aria-controls="mainMenu"><span></span><span></span><span></span></button><div class="menu-panel" id="mainMenu"><a href="#objetivos">Objetivos</a><a href="#mision">Misión</a><a href="#vision">Visión</a><a href="#proyectos">Proyectos</a><a href="#nosotros">Nosotros</a><a href="privacy.html">Privacidad</a></div></div></nav><div class="cover-copy"><div class="cover-kicker">Estudio independiente de tecnología</div><strong>Ideas que conectan<br>con la vida diaria.</strong><span>Aplicaciones · Tecnología · Innovación</span></div></div><section class="profile-head"><div class="profile-logo"><img src="Logooficialweb.png" alt="Logotipo oficial de Rich Rey Studios Independiente"></div><div class="profile-details"><h1>Rich Rey Studios Independiente</h1><p>Desarrollo de aplicaciones, soluciones digitales y experiencias móviles útiles, accesibles y originales.</p><span class="profile-tag">Estudio independiente de tecnología</span></div></section><section class="hero"><div class="eyebrow">Bienvenido a nuestro espacio digital</div><h1>Creando soluciones para el día a día.</h1><p>Conoce nuestros proyectos y descubre las ideas que estamos convirtiendo en productos digitales.</p></section></header>
<main><section class="panel" id="proyectos"><h2 class="section-title">Nuestros proyectos</h2><p class="intro">Conoce las soluciones que estamos construyendo en Rich Rey Studios Independiente.</p>
<div class="projects">
<div class="project medical-project"><div class="medical-logo"><img src="medical_hora_icon_512.png" alt="Logo de Medical Hora"></div><div class="project-info"><h3>Medical Hora</h3><p>Una herramienta para organizar horarios de medicamentos, tratamientos y recordatorios de cuidado personal.</p><span class="status">En desarrollo</span></div></div>
<div class="project project-row mjc-project"><div class="symbol project-logo"><img src="Mi%20jolnal%20control.png" alt="Logo de Mi Jornal Control"></div><div class="project-info"><h3>Mi Jornal Control</h3><p>Organiza tus jornadas de trabajo, horarios, horas, pagos y movimientos en un solo lugar. Lleva el control de tu trabajo desde tu teléfono Android.</p><div class="mjc-actions"><a id="mjc-download-button" class="mjc-download" href="https://github.com/richybrasil24-collab/mi-jornal-control/releases/latest/download/Mi-Jornal-Control.apk" target="_blank" rel="noopener">⬇ Descargar APK</a><span class="mjc-play" aria-label="Muy pronto en Google Play"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#34A853" d="M3.2 2.4 14.1 12 3.2 21.6c-.3-.3-.5-.8-.5-1.4V3.8c0-.6.2-1.1.5-1.4Z"/><path fill="#4285F4" d="m3.2 2.4 13.1 7.3-2.2 2.3L3.2 2.4Z"/><path fill="#FBBC04" d="m3.2 21.6 13.1-7.3-2.2-2.3-10.9 9.6Z"/><path fill="#EA4335" d="m14.1 12 2.2-2.3 4.1 2.3c.8.5.8 1.5 0 2l-4.1 2.3-2.2-2.3Z"/></svg> Muy pronto en Google Play</span></div><small class="mjc-note">Versión 1.28 · Descarga directa desde nuestra página oficial. Google Play estará disponible próximamente.</small><div class="mjc-download-count" aria-live="polite">Descargas iniciadas desde esta página: <span id="mjc-download-total" class="mjc-loading" role="status" aria-live="polite"><span class="mjc-spinner" aria-hidden="true"></span><span>Consultando descargas oficiales...</span></span></div></div></div>
<div class="project project-row"><div class="symbol project-logo"><img src="Richmusic%20reproductor.jpg" alt="Logo de RichMusic"></div><div class="project-info"><h3>RichMusic</h3><p>Un reproductor multimedia enfocado en ofrecer una experiencia práctica para disfrutar contenido local.</p><span class="status">En desarrollo</span></div></div>
<div class="project project-row"><div class="symbol project-logo"><img src="Richfree%20aventura.jpg" alt="Logo de Rich Free Aventura"></div><div class="project-info"><h3>Rich Free Aventura</h3><p>Una experiencia de aventura móvil que estamos creando con identidad y estilo propios.</p><span class="status">En desarrollo</span></div></div>
</div>
<div class="project-carousel-controls" aria-label="Controles para explorar aplicaciones">
<button type="button" id="projectCarouselPrev" aria-label="Ver aplicaciones anteriores">‹</button>
<span class="project-carousel-hint">Desliza para descubrir más aplicaciones</span>
<button type="button" id="projectCarouselNext" aria-label="Ver más aplicaciones">›</button>
</div>
<section class="identity" aria-label="Identidad de la organización"><h2 class="section-title">Quiénes somos y hacia dónde vamos</h2><p class="intro">La base que guía cada producto de Rich Rey Studios Independiente.</p><div class="identity-grid"><div class="identity-card" id="objetivos"><h3>Objetivos</h3><p>Crear aplicaciones, herramientas y experiencias digitales útiles, accesibles y confiables; convertir ideas en productos que resuelvan necesidades reales y mejorarlos continuamente.</p></div><div class="identity-card" id="mision"><h3>Misión</h3><p>Desarrollar tecnología práctica y cercana a las personas, con diseños claros, funcionamiento cuidado y soluciones que faciliten tareas de la vida diaria.</p></div><div class="identity-card" id="vision"><h3>Visión</h3><p>Consolidarnos como un estudio independiente reconocido por crear productos digitales originales, útiles y disponibles para personas de distintos lugares e idiomas.</p></div></div></section><div class="about" id="nosotros"><div><h2>Sobre Rich Rey Studios Independiente</h2><p>Somos un estudio independiente enfocado en crear productos digitales útiles y experiencias móviles. Cada proyecto se desarrolla con atención a la facilidad de uso, la claridad y la mejora continua.</p></div></div>
</section></main><footer><div class="visit-counter-wrap"><span>VISITAS TOTALES DEL SITIO</span><div class="counterapi" style="min-height:44px"><span id="total-visits" aria-live="polite">Cargando...</span></div></div>
<script src="https://cdn.jsdelivr.net/npm/counterapi/dist/counter.browser.min.js" defer></script>

<script>
document.addEventListener('DOMContentLoaded', async function(){
  const downloadCount = document.getElementById('mjc-download-total');
  const downloadButton = document.getElementById('mjc-download-button');
  const counterBase = 'https://abacus.jasoncameron.dev';
  const counterPath = '/get/richybrasil24-collab/mi-jornal-control-page-downloads';
  const showDownloadCount = value => {
    const total = Number(value);
    if (!Number.isFinite(total) || total < 0) throw new Error('Respuesta de contador no válida');
    downloadCount.textContent = total.toLocaleString('es') + ' descargas';
    downloadCount.classList.remove('mjc-loading');
  };

  // Leer el total sin incrementarlo al visitar o recargar la página.
  if (downloadCount) {
    try {
      const response = await fetch(counterBase + counterPath, {
        method: 'GET', mode: 'cors', credentials: 'omit', cache: 'no-store'
      });
      // Abacus devuelve 404 cuando la clave aún no se ha creado.
      // Eso significa cero, no un fallo: el primer clic real la creará con /hit.
      if (response.status === 404) {
        showDownloadCount(0);
      } else {
        if (!response.ok) throw new Error('Contador HTTP ' + response.status);
        const data = await response.json();
        showDownloadCount(data.value);
      }
    } catch (error) {
      console.error('No se pudo leer el contador de descargas desde la página:', error);
      downloadCount.textContent = 'No disponible';
      downloadCount.classList.remove('mjc-loading');
    }
  }

  // Sumar solo cuando alguien pulsa el botón de descarga de esta página.
  // keepalive permite que la solicitud continúe aunque se abra el APK en otra pestaña.
  if (downloadButton) {
    downloadButton.addEventListener('click', () => {
      fetch(counterBase + '/hit/richybrasil24-collab/mi-jornal-control-page-downloads', {
        method: 'GET', mode: 'cors', credentials: 'omit', cache: 'no-store', keepalive: true
      }).then(response => {
        if (!response.ok) throw new Error('No se pudo registrar el clic: HTTP ' + response.status);
        return response.json();
      }).then(data => showDownloadCount(data.value))
        .catch(error => console.error('No se pudo registrar el inicio de descarga:', error));
    });
  }
  const output = document.getElementById('total-visits');
  try {
    // Cada carga de la página suma una visita. Esta clave es independiente
    // del contador de descargas de Mi Jornal Control.
    const response = await fetch(counterBase + '/hit/richybrasil24-collab/rich-rey-studios-site-visits', {
      method: 'GET', mode: 'cors', credentials: 'omit', cache: 'no-store', keepalive: true
    });
    if (!response.ok) throw new Error('Contador de visitas HTTP ' + response.status);
    const data = await response.json();
    const total = Number(data.value);
    if (!Number.isFinite(total) || total < 1) throw new Error('Respuesta de contador de visitas no válida');
    output.textContent = total.toLocaleString('es');
  } catch (error) {
    console.error('Error del contador de visitas:', error);
    output.textContent = 'No disponible';
  }
});
</script><p>© 2026 Rich Rey Studios Independiente</p><p><a href="privacy.html">Política de privacidad del sitio</a></p></footer>
<script>
const menuToggle=document.getElementById('menuToggle');
const mainMenu=document.getElementById('mainMenu');
menuToggle.addEventListener('click',()=>{const open=mainMenu.classList.toggle('open');menuToggle.setAttribute('aria-expanded',String(open));menuToggle.setAttribute('aria-label',open?'Cerrar menú':'Abrir menú')});
mainMenu.querySelectorAll('a').forEach(link=>link.addEventListener('click',()=>{mainMenu.classList.remove('open');menuToggle.setAttribute('aria-expanded','false');menuToggle.setAttribute('aria-label','Abrir menú')}));
document.addEventListener('click',event=>{if(!event.target.closest('.menu-wrap')){mainMenu.classList.remove('open');menuToggle.setAttribute('aria-expanded','false');menuToggle.setAttribute('aria-label','Abrir menú')}});
document.addEventListener('keydown',event=>{if(event.key==='Escape'){mainMenu.classList.remove('open');menuToggle.setAttribute('aria-expanded','false');menuToggle.setAttribute('aria-label','Abrir menú')}});
</script>

<script>
(function(){
  const rail=document.querySelector('.projects');
  const prev=document.getElementById('projectCarouselPrev');
  const next=document.getElementById('projectCarouselNext');
  if(!rail||!prev||!next)return;
  function update(){
    const end=rail.scrollWidth-rail.clientWidth;
    prev.disabled=rail.scrollLeft<=3;
    next.disabled=rail.scrollLeft>=end-3;
  }
  function move(direction){
    const card=rail.querySelector('.project');
    if(!card)return;
    const gap=parseFloat(getComputedStyle(rail).gap)||0;
    rail.scrollBy({left:direction*(card.getBoundingClientRect().width+gap),behavior:'smooth'});
  }
  prev.addEventListener('click',()=>move(-1));
  next.addEventListener('click',()=>move(1));
  rail.addEventListener('scroll',update,{passive:true});
  window.addEventListener('resize',update);
  if('ResizeObserver' in window)new ResizeObserver(update).observe(rail);
  update();
})();
</script>
</body></html>