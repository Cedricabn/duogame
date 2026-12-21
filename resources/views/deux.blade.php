<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta name="theme-color" content="#FBF2F1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>DuoGame : jeux à deux voix</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,450;0,9..144,600;1,9..144,450&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
  :root{
    --indigo:#5C73EA;
    --violet:#8A55F5;
    --corail:#FF8968;
    --bg:#FBF2F1;
    --surface:#FFFFFF;
    --ink:#201E31;
    --ink-soft:#4E506B;
    --cream:#201E31;
    --cream-dim:#67677D;
    --rose:#FF8968;
    --rose-dim:#D85D45;
    --gold:#5C73EA;
    --gold-dim:#4A58CB;
    --thread:#8A55F5;
    --line:rgba(32,30,49,0.12);
    --radius:22px;
  }
  *{box-sizing:border-box; margin:0; padding:0;}
  html{ -webkit-text-size-adjust:100%; }
  body{
    background:
      radial-gradient(ellipse 70% 50% at 10% -8%, rgba(139,92,246,0.14) 0%, transparent 55%),
      radial-gradient(ellipse 60% 45% at 108% 10%, rgba(255,137,102,0.14) 0%, transparent 50%),
      var(--bg);
    background-color:var(--bg);
    color:var(--ink);
    font-family:'Inter', sans-serif;
    min-height:100vh;
    min-height:100svh;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:32px 18px;
    padding-top:max(32px, env(safe-area-inset-top));
    padding-bottom:max(32px, env(safe-area-inset-bottom));
    padding-left:max(18px, env(safe-area-inset-left));
    padding-right:max(18px, env(safe-area-inset-right));
    line-height:1.5;
  }
  body.app-started{ align-items:flex-start; }
  .display{ font-family:'Fraunces', serif; }

  .app{ width:100%; max-width:640px; }

  .setup{ text-align:center; animation:rise .7s ease both; }
  .setup .eyebrow{
    letter-spacing:.22em; text-transform:uppercase; font-size:11px;
    color:var(--rose-dim); margin-bottom:18px; display:block;
  }
  .setup h1{ font-size:clamp(30px,8vw,52px); font-weight:450; font-style:italic; margin-bottom:14px; }
  .setup p.sub{ color:var(--cream-dim); max-width:420px; margin:0 auto 34px; font-size:15px; }

  .mode-switch{
    display:flex; gap:8px; justify-content:center; margin-bottom:30px;
    background:rgba(26,27,46,0.05); border:1px solid var(--line);
    border-radius:100px; padding:4px; max-width:320px; margin-left:auto; margin-right:auto;
  }
  .mode-btn{
    flex:1; background:none; border:none; color:var(--cream-dim);
    font-family:'Inter',sans-serif; font-size:13px; padding:10px 14px;
    border-radius:100px; cursor:pointer; transition:.18s;
  }
  .mode-btn.active{ background:linear-gradient(135deg, var(--rose), var(--gold)); color:var(--ink); font-weight:600; }
  .mode-btn:disabled{ opacity:.45; cursor:not-allowed; }

  .panel{ display:none; }
  .panel.active{ display:block; }

  .name-row{ display:flex; gap:14px; margin-bottom:16px; }
  .pin-row{ display:flex; gap:14px; margin-bottom:16px; }
  .pin-row .field-solo{ flex:1; min-width:0; margin-bottom:0; }
  .name-field{ flex:1; text-align:left; min-width:0; }
  .name-field label{
    font-size:11px; letter-spacing:.14em; text-transform:uppercase;
    display:block; margin-bottom:8px;
  }
  .name-field:nth-child(1) label{ color:var(--rose-dim); }
  .name-field:nth-child(2) label{ color:var(--gold-dim); }

  input[type=text],input[type=password]{
    width:100%; background:rgba(26,27,46,0.06); border:1px solid var(--line);
    border-radius:14px; padding:14px 16px; color:var(--cream);
    font-family:'Inter', sans-serif; font-size:16px; outline:none;
    transition:border-color .2s, background .2s;
  }
  input[type=text]:focus,input[type=password]:focus{ border-color:var(--rose-dim); background:rgba(26,27,46,0.1); }
  .name-field:nth-child(2) input:focus{ border-color:var(--gold-dim); }
  input[type=text].code-input{ text-align:center; letter-spacing:.3em; text-transform:uppercase; font-weight:600; }

  .field-solo{ text-align:left; margin-bottom:16px; }
  .pin-hint{ display:block; margin-top:6px; color:var(--cream-dim); font-size:12px; }
  .field-solo label{
    font-size:11px; letter-spacing:.14em; text-transform:uppercase; color:var(--rose-dim);
    display:block; margin-bottom:8px;
  }

  .start-btn{
    margin-top:6px; background:linear-gradient(135deg, var(--rose), var(--gold));
    border:none; color:var(--ink); font-family:'Inter', sans-serif; font-weight:600;
    font-size:15px; padding:15px 34px; border-radius:100px; cursor:pointer; letter-spacing:.02em;
    transition:transform .18s ease, box-shadow .18s ease;
    box-shadow:0 10px 30px -10px rgba(255,137,102,0.45);
    width:100%; max-width:320px;
  }
  .start-btn:hover{ transform:translateY(-2px); box-shadow:0 14px 34px -8px rgba(255,137,102,0.55); }
  .start-btn:active{ transform:translateY(0); }
  .start-btn:disabled{ opacity:.35; cursor:not-allowed; transform:none; box-shadow:none; }

  .share-box{
    margin-top:22px; border:1px dashed var(--line); border-radius:16px; padding:18px;
    background:rgba(26,27,46,0.04); text-align:left; display:none;
  }
  .share-box.show{ display:block; animation:fadeIn .4s ease both; }
  .share-box .lbl{ font-size:11px; letter-spacing:.1em; text-transform:uppercase; color:var(--cream-dim); margin-bottom:8px; }
  .share-code{
    font-family:'Fraunces',serif; font-size:clamp(24px,7vw,30px); letter-spacing:.15em; font-weight:600;
    color:var(--gold-dim); margin-bottom:8px; word-break:break-all;
  }
  .share-box p{ font-size:12.5px; color:var(--cream-dim); }
  .copy-btn{
    margin-top:12px; background:none; border:1px solid var(--line); color:var(--cream);
    font-size:12px; padding:8px 16px; border-radius:100px; cursor:pointer; font-family:'Inter',sans-serif;
  }
  .copy-btn:hover{ background:rgba(26,27,46,0.08); }

  .err-msg{ color:var(--rose-dim); font-size:12.5px; margin-top:10px; min-height:16px; }

  .main{ display:none; }
  .main.active{ display:block; animation:rise .6s ease both; }

  .topbar{
    position:sticky; top:env(safe-area-inset-top, 0px); z-index:30;
    display:flex; align-items:center; justify-content:space-between;
    margin-bottom:8px; gap:10px; flex-wrap:wrap; background:var(--bg);
  }
  .brand{ font-family:'Fraunces', serif; font-style:italic; font-size:20px; }
  .reset-link{
    font-size:12px; color:var(--cream-dim); text-decoration:none; border-bottom:1px solid transparent;
    cursor:pointer; background:none; border:none; font-family:'Inter',sans-serif;
  }
  .reset-link:hover{ border-bottom-color:var(--cream-dim); }

  .sync-row{
    display:flex; align-items:center; gap:8px; font-size:11px; color:var(--cream-dim);
    margin-bottom:20px; flex-wrap:wrap;
  }
  .sync-dot{ width:6px; height:6px; border-radius:50%; background:var(--gold); animation:pulse 1.8s infinite; flex:0 0 auto; }
  @keyframes pulse{ 0%,100%{opacity:.4;} 50%{opacity:1;} }

  .app-mode-switch{
    display:flex; gap:8px; margin-bottom:22px;
    background:rgba(26,27,46,0.05); border:1px solid var(--line);
    border-radius:100px; padding:4px; flex-wrap:wrap;
  }
  .app-mode-switch .mode-btn{ font-size:13px; min-width:0; }

  .thread-wrap{ margin-bottom:28px; }
  .thread-labels{
    display:flex; justify-content:space-between; font-size:11px; letter-spacing:.08em;
    text-transform:uppercase; color:var(--cream-dim); margin-bottom:8px; gap:6px;
  }
  .thread-labels span{ overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
  svg#thread{ width:100%; height:34px; display:block; }

  .theme-nav{
    display:flex; gap:8px; overflow-x:auto; margin-bottom:18px; padding-bottom:6px;
    -webkit-overflow-scrolling:touch;
  }
  .theme-nav::-webkit-scrollbar{ height:4px; }
  .theme-pill{
    flex:0 0 auto; font-size:11px; letter-spacing:.06em; padding:7px 14px; border-radius:100px;
    border:1px solid var(--line); color:var(--cream-dim); background:none; cursor:pointer;
    white-space:nowrap; font-family:'Inter',sans-serif; transition:.18s;
  }
  .theme-pill.active{ background:rgba(26,27,46,0.12); color:var(--cream); border-color:rgba(26,27,46,0.3); }

  .category-tag{
    display:inline-flex; align-items:center; gap:6px; font-size:11px; letter-spacing:.12em;
    text-transform:uppercase; padding:6px 14px; border-radius:100px; margin-bottom:18px;
    border:1px solid var(--line);
  }

  .question-card{
    background:var(--surface);
    border:1px solid var(--line); border-radius:var(--radius); padding:34px 30px; margin-bottom:22px;
    box-shadow:0 18px 40px -24px rgba(26,27,46,0.18);
  }
  .q-number{ font-size:11px; color:var(--cream-dim); letter-spacing:.1em; margin-bottom:10px; }
  .question-card h2{
    font-family:'Fraunces', serif; font-weight:450; font-size:clamp(20px,5vw,27px); line-height:1.3;
  }

  .answers{ display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:22px; }
  @media (max-width:540px){ .answers{ grid-template-columns:1fr; } }

  .answer-box{
    border-radius:18px; padding:20px; position:relative; min-height:190px;
    display:flex; flex-direction:column; border:1px solid var(--line);
  }
  .answer-box.a{ background:rgba(255,137,102,0.10); }
  .answer-box.b{ background:rgba(91,111,232,0.12); }

  .answer-name{ font-size:12px; font-weight:600; letter-spacing:.04em; margin-bottom:12px; padding-right:70px; }
  .answer-box.a .answer-name{ color:var(--rose-dim); }
  .answer-box.b .answer-name{ color:var(--gold-dim); }

  .answer-box textarea{
    flex:1; background:transparent; border:none; color:var(--cream);
    font-family:'Inter', sans-serif; font-size:16px; resize:none; outline:none; line-height:1.55;
  }
  .answer-box textarea::placeholder{ color:var(--ink-soft); opacity:0.75; }

  .answer-locked{
    flex:1 1 auto;
    min-width:0;
    min-height:240px;
    padding:15px 16px;
    border:1px solid rgba(95,87,130,.09);
    border-radius:15px;
    background:rgba(255,255,255,.84);
    color:var(--ink);
    font-family:'Inter',sans-serif;
    font-size:14px;
    font-style:normal;
    line-height:1.65;
    white-space:pre-wrap;
    overflow-wrap:anywhere;
    box-shadow:0 4px 14px -12px rgba(53,45,87,.3);
  }
  .answer-box[data-state="saved"] .answer-locked{ animation:answerReveal .28s ease both; }
  @keyframes answerReveal{ from{opacity:0;transform:translateY(4px)} to{opacity:1;transform:translateY(0)} }
  .answer-box[data-state="saved-waiting"] .answer-locked{ border-style:dashed; }
  .answer-box[data-state="waiting"] .veil{
    padding:14px;
    border:1px dashed rgba(95,87,130,.16);
    border-radius:14px;
    background:rgba(255,255,255,.48);
  }
  .answer-box[data-state="editing"] textarea{ min-height:250px; }
  .answer-box[data-state="saved"] .edit-btn{ margin-top:12px; }
  .answer-status{
    position:absolute; top:16px; right:18px; font-size:10px; letter-spacing:.1em;
    text-transform:uppercase; color:var(--ink-soft);
  }
  .answer-status.done{ color:var(--cream); }

  .save-btn{
    align-self:flex-start; margin-top:10px; background:none; border:1px solid var(--line);
    color:var(--cream); font-family:'Inter', sans-serif; font-size:12px; padding:10px 16px;
    border-radius:100px; cursor:pointer; transition:.18s;
  }
  .save-btn:hover{ background:rgba(26,27,46,0.1); }
  .save-btn:disabled{ opacity:.5; cursor:wait; }

  .edit-btn{
    margin-top:10px; align-self:flex-start; background:none; border:1px dashed var(--line);
    color:var(--cream-dim); font-family:'Inter', sans-serif; font-size:11.5px; padding:7px 14px;
    border-radius:100px; cursor:pointer; transition:.18s;
  }
  .edit-btn:hover{ background:rgba(26,27,46,0.08); color:var(--cream); }

  .veil{ font-size:12.5px; color:var(--ink-soft); font-style:italic; margin-top:auto; }

  .nav-row{ display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; }
  .nav-btn{
    background:none; border:1px solid var(--line); color:var(--cream);
    font-family:'Inter', sans-serif; font-size:13px; padding:11px 22px;
    border-radius:100px; cursor:pointer; transition:.18s;
  }
  .nav-btn:hover:not(:disabled){ background:rgba(26,27,46,0.08); border-color:var(--rose-dim); }
  .nav-btn:disabled{ opacity:.3; cursor:not-allowed; }
  .nav-btn.primary{ background:linear-gradient(135deg, var(--rose), var(--gold)); color:var(--ink); font-weight:600; border:none; }

  .game-view{ text-align:center; }
  .dice-row{ display:flex; align-items:center; justify-content:center; gap:22px; margin-bottom:22px; flex-wrap:wrap; }
  .dice-player{ text-align:center; }
  .dice-name{ font-size:12px; letter-spacing:.08em; text-transform:uppercase; color:var(--cream-dim); margin-bottom:10px; }
  .dice-face{
    width:76px; height:76px; border-radius:20px; border:1px solid var(--line);
    background:var(--surface);
    box-shadow:0 10px 22px -14px rgba(26,27,46,0.22);
    display:flex; align-items:center; justify-content:center; font-size:34px;
    transition:transform .15s ease;
  }
  .dice-face.rolling{ animation:shake .12s infinite; }
  @keyframes shake{ 0%,100%{transform:rotate(-4deg);} 50%{transform:rotate(4deg);} }
  .dice-vs{ font-family:'Fraunces',serif; font-style:italic; color:var(--cream-dim); font-size:15px; }

  .dice-roll-btn{
    background:none; border:1px solid var(--line); color:var(--cream);
    font-family:'Inter', sans-serif; font-size:12px; padding:9px 16px;
    border-radius:100px; cursor:pointer; margin-top:10px; transition:.18s;
  }
  .dice-roll-btn:hover:not(:disabled){ background:rgba(26,27,46,0.1); border-color:var(--rose-dim); }
  .dice-roll-btn:disabled{ opacity:.35; cursor:not-allowed; }
  .dice-waiting{ font-size:11px; color:var(--ink-soft); font-style:italic; margin-top:10px; min-height:14px; }

  .dice-result{
    font-family:'Fraunces', serif; font-style:italic; font-size:clamp(16px,4vw,19px);
    min-height:28px; margin-bottom:18px; color:var(--gold-dim);
  }

  .choice-row{ display:flex; gap:14px; justify-content:center; margin-bottom:10px; flex-wrap:wrap; }
  .choice-row .nav-btn{ min-width:130px; }

  .prompt-card{
    background:linear-gradient(160deg, rgba(255,137,102,0.12), rgba(91,111,232,0.08));
    border:1px solid var(--line); border-radius:var(--radius); padding:32px 26px; margin:22px 0;
    text-align:left;
  }
  .prompt-card h2{
    font-family:'Fraunces', serif; font-weight:450; font-size:clamp(19px,4.6vw,25px); line-height:1.35; margin-top:6px;
  }

  .truth-answers-wrap{ margin:18px 0; }
  .truth-answers-wrap .answers{ margin-bottom:14px; }
  .truth-answers-wrap .answer-box{ min-height:120px; }

  .ttt-view{ text-align:center; }
  .ttt-turn{
    font-family:'Fraunces', serif; font-style:italic; font-size:clamp(16px,4vw,19px);
    min-height:26px; margin-bottom:18px; color:var(--gold-dim);
  }
  .ttt-board{
    display:grid; gap:8px;
    max-width:300px; margin:0 auto 22px; aspect-ratio:1/1;
  }
  .ttt-cell{
    background:var(--surface); border:1px solid var(--line); border-radius:14px;
    display:flex; align-items:center; justify-content:center;
    font-family:'Fraunces', serif; cursor:pointer;
    transition:.15s; color:var(--ink);
  }
  .ttt-cell:hover:not(.filled):not(.disabled){ background:rgba(26,27,46,0.06); }
  .ttt-cell.disabled{ cursor:not-allowed; }
  .ttt-cell.x{ color:var(--rose-dim); }
  .ttt-cell.o{ color:var(--gold-dim); }
  .ttt-cell.win{ background:rgba(139,92,246,0.18); border-color:var(--thread); }
  .ttt-score{ font-size:12px; color:var(--cream-dim); margin-bottom:16px; }
  .ttt-score strong{ color:var(--cream); }

  .ttt-series{ font-size:12px; color:var(--cream-dim); margin-bottom:10px; }
  .ttt-series strong{ color:var(--cream); }
  .ttt-steal-row{ display:flex; justify-content:center; gap:16px; margin-bottom:14px; flex-wrap:wrap; }
  .ttt-steal-chip{
    font-size:11.5px; padding:7px 14px; border-radius:100px; border:1px solid var(--line);
    color:var(--cream-dim); display:flex; align-items:center; gap:8px;
  }
  .ttt-steal-chip.mine{ border-color:var(--thread); color:var(--cream); }
  .ttt-steal-btn{
    background:linear-gradient(135deg, var(--thread), var(--gold)); border:none; color:#fff;
    font-family:'Inter',sans-serif; font-size:11px; padding:6px 12px; border-radius:100px; cursor:pointer;
  }
  .ttt-steal-btn:disabled{ opacity:.4; cursor:not-allowed; }
  .ttt-timer{ font-size:11px; color:var(--rose-dim); margin-bottom:8px; min-height:14px; }
  .ttt-toast{
    font-size:12px; color:var(--thread); font-style:italic; margin-bottom:10px; min-height:16px;
  }
  .ttt-winner-choice{
    border:1px dashed var(--line); border-radius:16px; padding:18px; margin:16px 0; text-align:left;
    background:rgba(139,92,246,0.06);
  }
  .ttt-winner-choice .lbl{ font-size:11px; letter-spacing:.1em; text-transform:uppercase; color:var(--cream-dim); margin-bottom:10px; }
  .ttt-winner-choice .choice-row{ justify-content:flex-start; }

  @keyframes rise{ from{ opacity:0; transform:translateY(14px);} to{ opacity:1; transform:translateY(0);} }
  @keyframes fadeIn{ from{ opacity:0; transform:translateY(6px);} to{ opacity:1; transform:translateY(0);} }
  .fade{ animation:fadeIn .45s ease both; }

  html, body{ overflow-x:hidden; }
  button, .theme-pill, .mode-btn, .nav-btn, .start-btn, .dice-roll-btn, .copy-btn, .save-btn, .edit-btn, .ttt-cell{
    touch-action:manipulation; -webkit-tap-highlight-color:transparent;
  }
  input[type=text], textarea{ -webkit-tap-highlight-color:transparent; }

  @media (max-width:600px){
    body{ padding:20px 14px; align-items:center; }
    .app{ max-width:100%; }
    .app-mode-switch{ gap:6px; padding:3px; }
    .app-mode-switch .mode-btn{ padding-block:8px; min-height:38px; }
    .setup h1{ font-size:clamp(28px,9vw,44px); }
    .question-card{ padding:22px 18px; }
    .prompt-card{ padding:20px 16px; }
    .answer-box{ padding:16px; min-height:140px; }
    .answers{ gap:12px; }
    .answer-box textarea{ font-size:16px; }
    .nav-row{ justify-content:center; }
    .nav-row .nav-btn{ flex:1 1 auto; text-align:center; min-height:46px; }
    #progressLabel{ order:3; width:100%; text-align:center; }
    .thread-labels span{ max-width:46%; }
    .share-code{ letter-spacing:.1em; }
    .mode-switch{ max-width:100%; }
  }
  @media (max-width:420px){
    .name-row{ flex-direction:column; gap:12px; }
    .setup .eyebrow{ font-size:10px; }
    .mode-btn{ font-size:12px; padding:10px 8px; min-height:40px; }
    .start-btn{ width:100%; padding:15px 20px; }
    .theme-pill{ font-size:10.5px; padding:7px 12px; }
    .dice-face{ width:60px; height:60px; font-size:26px; border-radius:16px; }
    .dice-row{ gap:14px; }
    .choice-row{ gap:10px; }
    .choice-row .nav-btn{ flex:1 1 auto; min-width:0; padding:12px 10px; }
    .topbar{ gap:6px; }
    .brand{ font-size:18px; }
    .question-card{ padding:20px 16px; }
    .question-card h2{ font-size:clamp(18px,5.6vw,23px); }
    .answer-box{ min-height:130px; padding:14px; }
    .prompt-card{ padding:18px 14px; }
    input[type=text]{ padding:13px 14px; }
    .ttt-board{ max-width:240px; }
  }
  @media (max-width:340px){
    .dice-row{ gap:10px; }
    .dice-face{ width:52px; height:52px; font-size:22px; }
  }

  @media (prefers-reduced-motion: reduce){ *{ animation:none !important; transition:none !important; } }

  .topbar-actions{ display:flex; align-items:center; gap:10px; }
  .msg-fab{
    position:relative; width:42px; height:42px; border-radius:50%;
    border:1px solid var(--line); background:var(--surface);
    cursor:pointer; display:flex; align-items:center; justify-content:center;
    font-size:18px; transition:.18s; flex:0 0 auto;
    box-shadow:0 8px 20px -12px rgba(26,27,46,0.25);
  }
  .msg-fab:hover{ border-color:var(--rose-dim); transform:translateY(-1px); }
  .msg-badge{
    position:absolute; top:-2px; right:-2px; min-width:16px; height:16px; padding:0 4px;
    border-radius:100px; background:var(--rose); color:#fff; font-size:9px; font-weight:700;
    display:none; align-items:center; justify-content:center; line-height:16px;
  }
  .msg-badge.show{ display:flex; }

  .chat-overlay{
    position:fixed; inset:0; z-index:200; background:rgba(39,34,58,.34);
    -webkit-backdrop-filter:blur(8px); backdrop-filter:blur(8px);
    display:none; align-items:center; justify-content:center;
    padding:max(18px,env(safe-area-inset-top)) max(18px,env(safe-area-inset-right)) max(18px,env(safe-area-inset-bottom)) max(18px,env(safe-area-inset-left));
  }
  .chat-overlay.open{ display:flex; animation:fadeIn .25s ease both; }
  .chat-panel{
    width:100%; max-width:560px; height:min(78vh,720px); max-height:calc(100vh - 36px); max-height:calc(100dvh - 36px);
    min-height:400px; background:#fff; border:1px solid rgba(89,77,125,.14); border-radius:28px;
    display:flex; flex-direction:column; overflow:hidden;
    box-shadow:0 28px 80px -30px rgba(39,34,58,.42);
    animation:chatRise .28s cubic-bezier(.2,.8,.2,1) both;
  }
  .chat-head{
    display:flex; align-items:center; justify-content:space-between; gap:12px;
    padding:18px 20px 15px; border-bottom:1px solid rgba(89,77,125,.1);
    background:linear-gradient(115deg,#fff 0%,#fbf8ff 72%,#fff8f4 100%);
  }
  .chat-identity{ display:flex; align-items:center; gap:12px; min-width:0; }
  .chat-avatar{
    width:44px; height:44px; flex:0 0 auto; display:grid; place-items:center;
    border:1px solid rgba(138,85,245,.16); border-radius:16px;
    background:linear-gradient(145deg,#f0eaff,#fff0e9); color:#7254b4;
    font:600 19px 'Fraunces',serif;
  }
  .chat-head-copy{ min-width:0; }
  .chat-head h3{ font-family:'Fraunces',serif; font-size:18px; font-weight:600; line-height:1.2; }
  .chat-close{
    width:40px; height:40px; flex:0 0 auto; display:grid; place-items:center;
    background:#f6f3fa; border:1px solid rgba(89,77,125,.1); border-radius:14px;
    font:400 23px/1 'Inter',sans-serif; cursor:pointer; color:var(--cream-dim);
    transition:background .18s ease,transform .18s ease;
  }
  .chat-close:hover{ background:#eee8f8; transform:rotate(5deg); }
  .chat-sub{ margin-top:3px; font-size:11px; color:var(--cream-dim); }
  .chat-suggestions{
    display:flex; align-items:center; gap:7px; flex-wrap:wrap;
    padding:12px 18px; border-bottom:1px solid rgba(89,77,125,.08);
    background:#fff;
  }
  .chat-suggestions[hidden]{ display:none; }
  .chat-suggestions-label{ width:100%; color:var(--cream-dim); font-size:11px; }
  .chat-suggestion{
    border:1px solid #e8e1f4; border-radius:100px; padding:7px 11px;
    background:#f8f5fd; color:#65548d; font:500 11px 'Inter',sans-serif; cursor:pointer;
    transition:background .18s ease,border-color .18s ease,transform .18s ease;
  }
  .chat-suggestion:hover{ background:#f0eaff; border-color:#d8ccef; transform:translateY(-1px); }
  .chat-messages{
    flex:1 1 auto; min-height:0; overflow-y:auto; padding:18px 20px 16px; display:flex; flex-direction:column; gap:8px;
    -webkit-overflow-scrolling:touch;
  }
  .chat-day-separator{
    align-self:center; margin:9px 0 5px; padding:5px 10px; border-radius:100px;
    background:#f5f2f8; color:#817b91; font-size:10px; letter-spacing:.04em;
  }
  .chat-bubble{
    max-width:min(82%,440px); padding:10px 13px; border-radius:18px; font-size:14px; line-height:1.5;
    overflow-wrap:anywhere; white-space:pre-wrap; color:#302d40;
  }
  .chat-bubble.mine{ align-self:flex-end; border:1px solid #e6def6; border-bottom-right-radius:6px; background:#f3effb; }
  .chat-bubble.theirs{ align-self:flex-start; border:1px solid #f1e2dc; border-bottom-left-radius:6px; background:#fff4ef; }
  .chat-bubble.grouped{ margin-top:-4px; padding-top:8px; }
  .chat-meta{ font-size:10px; color:#817b91; margin-bottom:4px; letter-spacing:.025em; }
  .chat-bubble.grouped .chat-meta{ margin-bottom:0; text-align:right; font-size:9px; }
  .chat-message-text{ overflow-wrap:anywhere; }
  .chat-compose{
    display:flex; align-items:flex-end; gap:10px; padding:12px 16px max(14px,env(safe-area-inset-bottom));
    border-top:1px solid rgba(89,77,125,.1); background:#fff;
  }
  .chat-compose textarea{
    flex:1; min-width:0; min-height:48px; max-height:132px; resize:none; overflow-y:hidden;
    border:1px solid #e5dfed; border-radius:17px; padding:13px 15px;
    background:#faf8fc; color:var(--ink); font:400 16px/1.45 'Inter',sans-serif;
    outline:none; transition:border-color .18s ease,box-shadow .18s ease;
  }
  .chat-compose textarea:focus{ border-color:#b9a6e2; box-shadow:0 0 0 3px rgba(138,85,245,.08); }
  .chat-compose textarea::placeholder{ color:#9290a3; }
  .chat-send{
    flex:0 0 auto; display:flex; align-items:center; justify-content:center; gap:7px;
    border:none; border-radius:16px; padding:0 15px; min-width:50px; min-height:48px;
    background:linear-gradient(145deg,#8b68d3,#7658bd); color:#fff; font-weight:600;
    font-family:'Inter',sans-serif; cursor:pointer; box-shadow:0 7px 16px -10px rgba(89,64,151,.65);
    transition:transform .18s ease,filter .18s ease;
  }
  .chat-send:hover:not(:disabled){ transform:translateY(-1px); filter:brightness(1.05); }
  .chat-send-icon{ display:none; font-size:19px; line-height:1; }
  .chat-send:disabled{ opacity:.45; cursor:not-allowed; }
  .chat-empty{
    align-self:center; max-width:280px; margin:auto; padding:18px 20px; border:1px solid #ede7f2;
    border-radius:18px; background:linear-gradient(145deg,#fff,#fbf7ff);
    color:var(--cream-dim); font-size:13px; line-height:1.55; text-align:center;
  }
  @keyframes chatRise{ from{opacity:0;transform:translateY(12px) scale(.99)} to{opacity:1;transform:translateY(0) scale(1)} }
  @media(max-width:540px){
    .chat-overlay{
      align-items:flex-end; padding:0 max(0px,env(safe-area-inset-right)) 0 max(0px,env(safe-area-inset-left));
    }
    .chat-panel{
      width:100%; max-width:none; height:min(88vh,780px); height:min(88dvh,780px);
      max-height:calc(100vh - 8px); max-height:calc(100dvh - 8px); min-height:320px;
      border-radius:26px 26px 0 0; border-bottom:0;
    }
    .chat-head{ padding:16px 16px 13px; }
    .chat-suggestions{ padding:10px 14px; }
    .chat-messages{ padding:15px 14px; }
    .chat-compose{ padding-right:12px; padding-left:12px; }
    .chat-send{ width:50px; min-width:50px; padding:0; border-radius:16px; }
    .chat-send-label{ display:none; }
    .chat-send-icon{ display:block; }
  }
  body{
    background:
      radial-gradient(ellipse 80% 58% at 50% 110%, rgba(190,151,240,.15) 0%, transparent 70%),
      radial-gradient(ellipse 65% 48% at 5% 0%, rgba(255,137,104,.09) 0%, transparent 58%),
      linear-gradient(160deg,#FCF3F0 0%,#F8F0F6 58%,#F1E8FA 100%);
  }
  .setup .eyebrow{ color:var(--violet); letter-spacing:.3em; }
  .setup .eyebrow h2{ font-size:11px; font-weight:700; }
  .setup h1{ font-family:'Fraunces',serif; font-weight:600; font-style:normal; letter-spacing:-.04em; }
  .brand{ font-family:'Inter',sans-serif; font-style:normal; font-weight:800; letter-spacing:-.06em; }
  .mode-btn.active,.start-btn,.nav-btn.primary,.chat-send{
    background:linear-gradient(135deg,var(--violet),#7650EF);
    color:#fff;
  }
  .mode-btn.active{ box-shadow:0 8px 18px -11px rgba(112,70,226,.85); }
  .start-btn{
    box-shadow:0 12px 26px -14px rgba(112,70,226,.6);
    font-weight:750;
  }
  .start-btn:hover{ box-shadow:0 16px 30px -14px rgba(112,70,226,.72); }
  .question-card{
    position:relative;
    overflow:hidden;
    min-height:250px;
    padding:30px;
    background:linear-gradient(145deg,#fff 0%,#fbf9ff 72%,#fff8f5 100%);
    border:1px solid rgba(117,105,166,.2);
    border-radius:28px;
    box-shadow:0 18px 38px -28px rgba(74,62,116,.32);
    transition:transform .28s ease, box-shadow .28s ease;
  }
  .question-card::before{
    content:"";
    position:absolute;
    top:0;
    left:30px;
    width:64px;
    height:4px;
    border-radius:0 0 6px 6px;
    background:linear-gradient(90deg,#a898e4,#e8b4a9);
  }
  .question-card::after{
    content:"";
    position:absolute;
    width:170px;
    height:170px;
    right:-56px;
    bottom:-76px;
    border:22px solid rgba(138,85,245,.045);
    border-radius:50%;
    pointer-events:none;
  }
  .question-card h2{
    position:relative;
    z-index:1;
    max-width:540px;
    font-family:'Fraunces',serif;
    font-size:clamp(23px,5.4vw,34px);
    font-weight:600;
    letter-spacing:-.025em;
    line-height:1.2;
  }
  .q-number{
    position:relative;
    z-index:1;
    display:inline-flex;
    align-items:center;
    width:max-content;
    margin-bottom:22px;
    padding:6px 11px;
    color:#7059a9;
    background:#f1edfa;
    border:1px solid #e8e1f4;
    border-radius:100px;
    font-size:10px;
    font-weight:700;
    letter-spacing:.08em;
    text-transform:uppercase;
  }
  .category-tag{
    margin-bottom:12px;
    background:rgba(255,255,255,.62);
    color:var(--ink)!important;
    font-weight:700;
  }
  .theme-pill.active{   background:var(--violet); color:#fff; border-color:var(--ink); }
  .answers .answer-box,.truth-answers-wrap .answer-box{
    min-height:360px;
    border-color:rgba(95,87,130,.13);
    box-shadow:0 12px 28px -24px rgba(53,45,87,.3);
    transition:background .22s ease,border-color .22s ease,box-shadow .22s ease;
  }
  .answer-box.a{ background:#fff8f5; }
  .answer-box.b{ background:#f7f6fc; }
  .answer-box.a[data-state="saved"]{ background:#fff5f1; border-color:rgba(255,137,104,.24); }
  .answer-box.b[data-state="saved"]{ background:#f3f2fb; border-color:rgba(92,115,234,.22); }
  .answer-box[data-state="saved"] .answer-name{ margin-bottom:15px; }
  .answer-box[data-state="saved"] .answer-status.done{
    padding:4px 8px;
    border:1px solid rgba(89,77,125,.1);
    border-radius:100px;
    background:rgba(255,255,255,.72);
    font-size:9px;
    letter-spacing:.04em;
  }
  .answer-box > div[id^="slot"],.answer-box > div[id^="truthSlot"]{
    display:flex;
    flex:1 1 auto;
    flex-direction:column;
    min-height:0;
    width:100%;
  }
  .answer-box textarea{
    display:block;
    flex:1 1 auto;
    width:100%;
    min-height:250px;
    max-height:420px;
    padding:14px;
    border:1px solid rgba(93,83,133,.14);
    border-radius:14px;
    background:rgba(255,255,255,.88);
    box-shadow:inset 0 1px 3px rgba(43,36,73,.04);
    color:var(--ink);
    line-height:1.6;
    resize:vertical;
    overflow-y:hidden;
    transition:border-color .18s ease,box-shadow .18s ease;
  }
  .answer-box textarea:focus{
    border-color:rgba(138,85,245,.45);
    box-shadow:0 0 0 3px rgba(138,85,245,.08);
  }
  .answer-box textarea::placeholder{ color:#9290a3; opacity:1; }
  .answer-box .save-btn{ flex:0 0 auto; }
  .nav-btn.primary{ font-weight:750; }
  .nav-btn.primary:hover:not(:disabled),.start-btn:hover:not(:disabled){ filter:brightness(1.035); }
  .dice-face{
    width:92px;
    height:92px;
    margin:0 auto;
    display:grid;
    place-items:center;
    perspective:500px;
    background:transparent;
    border:0;
    box-shadow:none;
    overflow:visible;
  }
  .dice-cube{
    --die-size:62px;
    position:relative;
    width:var(--die-size);
    height:var(--die-size);
    transform-style:preserve-3d;
    transform:rotateX(0deg) rotateY(0deg);
    transition:transform .65s cubic-bezier(.18,.75,.22,1.15);
  }
  .dice-cube.rolling{ animation:rollCube .72s cubic-bezier(.3,.05,.25,1) infinite; }
  .die-face{
    position:absolute;
    inset:0;
    display:grid;
    grid-template:repeat(3,1fr)/repeat(3,1fr);
    padding:9px;
    border:1px solid rgba(255,255,255,.82);
    border-radius:13px;
    background:linear-gradient(145deg,#fff 0%,#f0eeff 100%);
    box-shadow:inset -4px -5px 10px rgba(56,45,125,.09), inset 3px 3px 8px #fff, 0 8px 15px rgba(48,39,107,.2);
    backface-visibility:hidden;
  }
  .die-face.front{ transform:translateZ(31px); }
  .die-face.back{ transform:rotateY(180deg) translateZ(31px); }
  .die-face.right{ transform:rotateY(90deg) translateZ(31px); }
  .die-face.left{ transform:rotateY(-90deg) translateZ(31px); }
  .die-face.top{ transform:rotateX(90deg) translateZ(31px); }
  .die-face.bottom{ transform:rotateX(-90deg) translateZ(31px); }
  .pip{
    align-self:center;
    justify-self:center;
    width:8px;
    height:8px;
    border-radius:50%;
    background:radial-gradient(circle at 35% 30%,#bb91ff 0%,#7550df 65%,#5135b3 100%);
    box-shadow:0 1px 2px rgba(43,31,104,.35);
  }
  .pip.p1{ grid-area:1/1; }
  .pip.p2{ grid-area:1/2; }
  .pip.p3{ grid-area:1/3; }
  .pip.p4{ grid-area:2/1; }
  .pip.p5{ grid-area:2/2; }
  .pip.p6{ grid-area:2/3; }
  .pip.p7{ grid-area:3/1; }
  .pip.p8{ grid-area:3/2; }
  .pip.p9{ grid-area:3/3; }
  .die-face[data-value="1"] .pip:not(.p5),
  .die-face[data-value="2"] .pip:not(.p1):not(.p9),
  .die-face[data-value="3"] .pip:not(.p1):not(.p5):not(.p9),
  .die-face[data-value="4"] .pip:not(.p1):not(.p3):not(.p7):not(.p9),
  .die-face[data-value="5"] .pip:not(.p1):not(.p3):not(.p5):not(.p7):not(.p9),
  .die-face[data-value="6"] .pip:not(.p1):not(.p3):not(.p4):not(.p6):not(.p7):not(.p9){ visibility:hidden; }
  @keyframes rollCube{
    0%{ transform:rotateX(0) rotateY(0) rotateZ(0) scale(1); }
    40%{ transform:rotateX(260deg) rotateY(220deg) rotateZ(30deg) scale(1.1); }
    75%{ transform:rotateX(560deg) rotateY(400deg) rotateZ(-20deg) scale(1.05); }
    100%{ transform:rotateX(720deg) rotateY(720deg) rotateZ(0) scale(1); }
  }
  .prompt-card{ background:linear-gradient(140deg,#fff 0%,#f2edff 100%); border:1px solid rgba(138,85,245,.2); }
  .prompt-card h2{ font-family:'Inter',sans-serif; font-weight:750; letter-spacing:-.025em; }
  button:focus-visible,input:focus-visible,textarea:focus-visible{
    outline:3px solid rgba(92,115,234,.5);
    outline-offset:3px;
  }
  .question-card.fade{ animation:questionEnter .42s cubic-bezier(.2,.8,.2,1) both; }
  @keyframes questionEnter{
    from{ opacity:0; transform:translateY(12px) scale(.985); }
    to{ opacity:1; transform:translateY(0) scale(1); }
  }
  @media (max-width:600px){
    .question-card{ min-height:220px; padding:26px 20px; border-radius:24px; }
    .question-card::before{ left:20px; }
    .q-number{ margin-bottom:18px; }
    .answers .answer-box,.truth-answers-wrap .answer-box{ min-height:340px; }
    .dice-face{ width:76px; height:76px; }
    .dice-cube{ --die-size:54px; }
    .die-face.front{ transform:translateZ(27px); }
    .die-face.back{ transform:rotateY(180deg) translateZ(27px); }
    .die-face.right{ transform:rotateY(90deg) translateZ(27px); }
    .die-face.left{ transform:rotateY(-90deg) translateZ(27px); }
    .die-face.top{ transform:rotateX(90deg) translateZ(27px); }
    .die-face.bottom{ transform:rotateX(-90deg) translateZ(27px); }
  }
  .question-count-picker{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    margin:0 auto 18px;
    padding:14px 16px;
    max-width:440px;
    border:1px solid var(--line);
    border-radius:18px;
    background:rgba(255,255,255,.66);
    text-align:left;
  }
  .question-count-copy strong{ display:block; font-size:13px; }
  .question-count-copy span{ display:block; color:var(--cream-dim); font-size:11px; }
  .question-count-options{ display:flex; gap:5px; flex-wrap:wrap; justify-content:flex-end; }
  .question-count-btn{
    min-width:42px;
    padding:8px 9px;
    border:1px solid var(--line);
    border-radius:11px;
    background:#fff;
    color:var(--ink-soft);
    font:700 12px 'Inter',sans-serif;
    cursor:pointer;
    transition:transform .18s ease,background .18s ease,color .18s ease;
  }
  .question-count-btn:hover{ transform:translateY(-2px); }
  .question-count-btn.active{ background:var(--indigo); color:#fff; border-color:var(--indigo); }
  @media(max-width:440px){
    .question-count-picker{ align-items:flex-start; flex-direction:column; }
    .question-count-options{ width:100%; justify-content:space-between; }
    .question-count-btn{ flex:1; }
  }
</style>
<style>
    @supports (-webkit-overflow-scrolling: touch) {
  select:focus,
  textarea:focus,
  input:focus {
  font-size: 16px;
  }
  }
</style>  
</head>
<body>

<div class="app">

  <!-- SETUP -->
  <section class="setup" id="setup">
    <span class="eyebrow"> <h2>Un espace pour deux</h2></span>
    <h1>Deux voix, une histoire</h1>
    <p class="sub">Chacun répond de son côté, où qu'il soit. Les réponses se révèlent seulement quand vous avez tous les deux écrit vos réponses, pas de triche, juste de la vérité.</p>

    <div class="mode-switch">
      <button class="mode-btn active" id="modeCreate">Créer un espace</button>
      <button class="mode-btn" id="modeJoin">Rejoindre avec un code</button>
    </div>

    <div class="panel active" id="panelCreate">
      <div class="name-row">
        <div class="name-field">
          <label>Ton pseudo</label>
          <input type="text" id="nameA" placeholder="ex. LuneBleue" maxlength="18">
        </div>
        <div class="name-field">
          <label>Le pseudo de l'autre</label>
          <input type="text" id="nameB" placeholder="ex. RenardCurieux" maxlength="18">
        </div>
      </div>
      <div class="pin-row">
        <div class="field-solo">
          <label for="pinA">PIN perso (6 chiffres)</label>
          <input type="password" id="pinA" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="new-password" placeholder="Choisis ton PIN">
        </div>
        <div class="field-solo">
          <label for="pinAConfirmation">Confirme ton PIN</label>
          <input type="password" id="pinAConfirmation" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="new-password" placeholder="Répète ton PIN">
        </div>
      </div>
      <small class="pin-hint">Garde ce PIN : il te permettra de retrouver ton rôle si tu reviens plus tard.</small>
      <div class="err-msg" id="createErr" aria-live="polite"></div>
      <div class="question-count-picker" role="group" aria-label="Nombre de questions de la partie">
        <div class="question-count-copy">
          <strong>Longueur de la partie</strong>
          <span id="questionCountHint">30 questions · environ 15 min</span>
        </div>
        <div class="question-count-options">
          <button type="button" class="question-count-btn active" data-question-count="30" aria-pressed="true">30</button>
          <button type="button" class="question-count-btn" data-question-count="45" aria-pressed="false">45</button>
          <button type="button" class="question-count-btn" data-question-count="60" aria-pressed="false">60</button>
          <button type="button" class="question-count-btn" data-question-count="90" aria-pressed="false">90</button>
        </div>
      </div>
      <button class="start-btn" id="createBtn" disabled>Créer notre espace</button>

      <div class="share-box" id="shareBox">
        <div class="lbl">Votre code</div>
        <div class="share-code" id="shareCode"></div>
        <p>Envoie ce code à <span id="shareTarget"></span> par message. Il·elle l'entre dans « Rejoindre avec un code » sur son téléphone, vous n'avez pas besoin d'être ensemble.</p>
        <button class="copy-btn" id="copyBtn">Copier le code</button>
        <button class="start-btn" id="enterBtn" style="margin-top:16px; display:block; width:100%;">Entrer dans notre espace →</button>
      </div>
    </div>

    <div class="panel" id="panelJoin">
      <div class="field-solo">
        <label>Code partagé par l'autre</label>
        <input type="text" id="joinCode" class="code-input" placeholder="XXXXXX" maxlength="6">
      </div>
      <div class="field-solo">
        <label for="joinName">Ton pseudo choisi à la création</label>
        <input type="text" id="joinName" placeholder="ex. RenardCurieux" maxlength="18" autocomplete="username">
      </div>
      <div class="field-solo">
        <label for="joinPin">Ton PIN personnel (6 chiffres)</label>
        <input type="password" id="joinPin" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="current-password" placeholder="Ton PIN">
      </div>
      <div class="field-solo">
        <label for="joinPinConfirmation">Confirme-le si c’est ta première connexion</label>
        <input type="password" id="joinPinConfirmation" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="new-password" placeholder="Confirmation du PIN">
        <small class="pin-hint">Garde ce PIN pour retrouver ton rôle. La confirmation n’est nécessaire qu’à la première connexion.</small>
      </div>
      <button class="start-btn" id="joinBtn" disabled>Rejoindre</button>
      <div class="err-msg" id="joinErr"></div>
    </div>
  </section>

  <!-- MAIN -->
  <section class="main" id="main">
    <div class="topbar">
      <div class="brand">DuoGame</div>
      <div class="topbar-actions">
        <button type="button" class="msg-fab" id="openChatBtn" title="Messages à deux" aria-label="Ouvrir la discussion">
          💬
          <span class="msg-badge" id="chatBadge"></span>
        </button>
        <button class="reset-link" id="resetBtn">quitter cet espace</button>
      </div>
    </div>
    <div class="sync-row"><span class="sync-dot"></span><span id="syncLabel">connecté à l'espace <strong id="codeLabel"></strong></span></div>

    <div class="app-mode-switch">
      <button class="mode-btn active" id="modeQuestionsBtn">Questions</button>
      <button class="mode-btn" id="modeGameBtn">Action ou Vérité 🎲</button>
      <button class="mode-btn" id="modeTttBtn">Morpion ❌⭕</button>
    </div>

    <!-- VUE QUESTIONS -->
    <div id="questionsView">
      <div class="thread-wrap">
        <div class="thread-labels">
          <span id="labelA"></span>
          <span id="labelB"></span>
        </div>
        <svg id="thread" viewBox="0 0 400 34" preserveAspectRatio="none">
          <line x1="6" y1="17" x2="394" y2="17" stroke="rgba(26,27,46,0.12)" stroke-width="2"/>
          <line id="threadFill" x1="6" y1="17" x2="6" y2="17" stroke="#FF8966" stroke-width="2"/>
          <circle cx="6" cy="17" r="6" fill="var(--rose)"/>
          <circle id="threadDot" cx="6" cy="17" r="5" fill="var(--gold)"/>
        </svg>
      </div>

      <div class="theme-nav" id="themeNav"></div>

      <span class="category-tag" id="catTag"></span>

      <div class="question-card fade" id="qCard">
        <div class="q-number" id="qNumber"></div>
        <h2 id="qText"></h2>
      </div>

      <div class="answers">
        <div class="answer-box a">
          <span class="answer-status" id="statusA"></span>
          <div class="answer-name" id="nameLabelA"></div>
          <div id="slotA"></div>
        </div>
        <div class="answer-box b">
          <span class="answer-status" id="statusB"></span>
          <div class="answer-name" id="nameLabelB"></div>
          <div id="slotB"></div>
        </div>
      </div>

      <div class="nav-row">
        <button class="nav-btn" id="prevBtn">← précédente</button>
        <span style="font-size:12px;color:var(--cream-dim)" id="progressLabel"></span>
        <button class="nav-btn primary" id="nextBtn">suivante →</button>
      </div>
    </div>

    <!-- VUE JEU ACTION OU VÉRITÉ -->
    <div id="gameView" class="game-view" style="display:none;">
      <p class="sub" style="color:var(--cream-dim); font-size:13.5px; max-width:420px; margin:0 auto 20px;">
        Chacun lance son dé depuis son écran. Le score le plus bas doit se soumettre : action ou vérité, à vous de choisir, puis c'est le hasard qui décide laquelle.
      </p>

      <div class="mode-switch" id="difficultySwitch" style="margin-bottom:26px;">
        <button class="mode-btn active" id="modeSoftBtn">Soft</button>
        <button class="mode-btn" id="modeHardBtn">Hard 🔥</button>
      </div>

      <div class="dice-row">
        <div class="dice-player">
          <div class="dice-name" id="diceNameA"></div>
            <div class="dice-face" id="diceFaceA" role="img" aria-label="Dé du joueur"></div>
          <button class="dice-roll-btn" id="rollBtnA">Lancer mon dé</button>
          <div class="dice-waiting" id="diceWaitA"></div>
        </div>
        <div class="dice-vs">contre</div>
        <div class="dice-player">
          <div class="dice-name" id="diceNameB"></div>
          <div class="dice-face" id="diceFaceB" role="img" aria-label="Dé du joueur"></div>
          <button class="dice-roll-btn" id="rollBtnB">Lancer mon dé</button>
          <div class="dice-waiting" id="diceWaitB"></div>
        </div>
      </div>

      <div class="dice-result" id="diceResult"></div>

      <div class="choice-row" id="choiceRow" style="display:none;">
        <button class="nav-btn primary" id="chooseTruth">Vérité</button>
        <button class="nav-btn primary" id="chooseAction">Action</button>
      </div>
      <div class="nav-row" id="tieRerollRow" style="display:none; justify-content:center;">
        <button class="nav-btn primary" id="tieRerollBtn">Relancer le duel 🎲</button>
      </div>

      <div class="prompt-card fade" id="promptCard" style="display:none;">
        <div class="q-number" id="promptLabel"></div>
        <h2 id="promptText"></h2>

        <div class="truth-answers-wrap" id="truthAnswersWrap" style="display:none;">
          <div class="answers">
            <div class="answer-box a">
              <span class="answer-status" id="truthStatusA"></span>
              <div class="answer-name" id="truthNameLabelA"></div>
              <div id="truthSlotA"></div>
            </div>
            <div class="answer-box b">
              <span class="answer-status" id="truthStatusB"></span>
              <div class="answer-name" id="truthNameLabelB"></div>
              <div id="truthSlotB"></div>
            </div>
          </div>
        </div>
      </div>

      <div class="nav-row" id="preConfirmRow" style="display:none; justify-content:center; gap:12px;">
        <button class="nav-btn" id="rerollPrompt">une autre →</button>
        <button class="nav-btn primary" id="confirmDoneBtn">J'ai terminé ✓</button>
      </div>

      <div class="dice-waiting" id="confirmWaitLabel" style="min-height:auto; margin-bottom:10px;"></div>

      <div class="nav-row" id="promptNavRow" style="display:none; justify-content:center; gap:12px;">
        <button class="nav-btn primary" id="newRoundBtn">nouveau tour 🎲</button>
      </div>
    </div>

    <!-- VUE MORPION -->
    <div id="tttView" class="ttt-view" style="display:none;">
      <p class="sub" style="color:var(--cream-dim); font-size:13.5px; max-width:420px; margin:0 auto 16px;">
        <span id="tttSymbolNote"></span>
      </p>

      <div class="mode-switch" id="tttSizeSwitch" style="margin-bottom:14px;">
        <button class="mode-btn active" id="tttSize3Btn">3×3</button>
        <button class="mode-btn" id="tttSize4Btn">4×4</button>
        <button class="mode-btn" id="tttSize5Btn">5×5</button>
      </div>

      <div class="mode-switch" id="tttBestOfSwitch" style="margin-bottom:10px; max-width:260px;">
        <button class="mode-btn active" id="tttBo3Btn">Best of 3</button>
        <button class="mode-btn" id="tttBo5Btn">Best of 5</button>
      </div>

      <div class="mode-switch" id="tttSuddenSwitch" style="margin-bottom:18px; max-width:260px;">
        <button class="mode-btn active" id="tttNormalBtn">Normal</button>
        <button class="mode-btn" id="tttSuddenBtn">Mort subite ⚡</button>
      </div>

      <div class="ttt-series" id="tttSeries"></div>
      <div class="ttt-score" id="tttScore"></div>

      <div class="ttt-steal-row" id="tttStealRow"></div>
      <div class="ttt-toast" id="tttToast"></div>
      <div class="ttt-timer" id="tttTimer"></div>

      <div class="ttt-turn" id="tttTurn"></div>
      <div class="ttt-board" id="tttBoard"></div>

      <div class="ttt-winner-choice" id="tttWinnerChoice" style="display:none;">
        <div class="lbl" id="tttWinnerChoiceLabel"></div>
        <div class="choice-row">
          <button class="nav-btn primary" id="tttPickThemeBtn">Choisir le prochain thème</button>
          <button class="nav-btn primary" id="tttPickHardBtn">Passer Action/Vérité en Hard 🔥</button>
          <button class="nav-btn primary" id="tttPickSoftBtn">Passer Action/Vérité en Soft</button>
        </div>
      </div>

      <div class="nav-row" style="justify-content:center;">
        <button class="nav-btn primary" id="tttResetBtn">nouvelle partie ↺</button>
      </div>
    </div>

  </section>

  <div class="chat-overlay" id="chatOverlay" aria-hidden="true">
    <div class="chat-panel" role="dialog" aria-modal="true" aria-labelledby="chatTitle">
      <div class="chat-head">
        <div class="chat-identity">
          <div class="chat-avatar" id="chatAvatar" aria-hidden="true">?</div>
          <div class="chat-head-copy">
            <h3 id="chatTitle">Discussion à deux</h3>
            <p class="chat-sub" id="chatSub"></p>
          </div>
        </div>
        <button type="button" class="chat-close" id="closeChatBtn" aria-label="Fermer la discussion">×</button>
      </div>
      <div class="chat-suggestions" id="chatSuggestions" hidden>
        <span class="chat-suggestions-label">Pour lancer la conversation…</span>
        <button type="button" class="chat-suggestion" data-chat-suggestion="Quel souvenir de nous te fait sourire aujourd'hui ?">Un souvenir ✨</button>
        <button type="button" class="chat-suggestion" data-chat-suggestion="Qu'est-ce qui te ferait plaisir qu'on partage bientôt ?">Une envie 💭</button>
        <button type="button" class="chat-suggestion" data-chat-suggestion="Qu'aimerais-tu que je te demande plus souvent ?">Une question 💌</button>
      </div>
      <div class="chat-messages" id="chatMessages"></div>
      <div class="chat-compose">
        <textarea id="chatInput" rows="1" placeholder="Écris un message…" maxlength="2000" autocomplete="off" aria-label="Écrire un message"></textarea>
        <button type="button" class="chat-send" id="chatSendBtn" aria-label="Envoyer le message">
          <span class="chat-send-label">Envoyer</span>
          <span class="chat-send-icon" aria-hidden="true">↑</span>
        </button>
      </div>
    </div>
  </div>

</div>

<script>

(function(){
  const THEMES = [
    {
      key:"origine", label:"Notre origine", tagClass:"cat-leger", color:"var(--gold-dim)",
      questions:[
        "Pourquoi as-tu accepté de mener une vie de couple avec moi, au fond, qu'est-ce qui t'a décidé(e) ?",
        "Quel a été le moment exact où tu as su que tu voulais vraiment que ça devienne quelque chose entre nous ?",
        "Qu'est-ce qui t'a séduit(e) chez moi avant même qu'on se parle vraiment, une chose que tu n'as jamais dite ?",
        "Qu'est-ce que tu t'es dit la première nuit passée avec moi, dans ta tête la plus honnête ?",
        "Si tu devais expliquer pourquoi tu m'as choisi(e), toi parmi tous, quelle serait ta vraie réponse, pas la jolie version ?",
        "Est-ce qu'il y a eu un moment où tu as failli ne pas choisir cette relation, qu'est-ce qui t'a retenu(e) ?",
        "Qu'est-ce que tu avais peur de perdre en disant oui à nous, et est-ce que tu l'as regretté ?",
        "À quel moment as-tu arrêté de te demander si c'était une bonne idée de tomber amoureux(se) de moi ?",
        "Qu'est-ce que notre rencontre a changé dans ta façon de voir l'amour, une croyance que tu as dû abandonner ?",
        "Quelle version de toi est apparue grâce à moi, une part que tu n'aurais pas découverte sans nous ?",
        "Qu'est-ce que tu as fait ou dit au tout début pour me plaire, quelque chose que tu n'aurais pas fait avec quelqu'un d'autre ?",
        "Quel défaut chez moi as-tu remarqué très tôt et décidé d'aimer quand même, consciemment ou non ?",
        "Quelle image de moi as-tu gardée du tout début qui ne correspond plus tout à fait à qui je suis maintenant ?",
        "Qu'est-ce que tu as failli ne jamais oser me dire et qui aurait peut-être tout changé si tu ne l'avais pas dit ?"
      ]
    },
    {
      key:"profond", label:"Profondeurs", tagClass:"cat-profond", color:"var(--rose-dim)",
      questions:[
        "Quelle est la chose que tu ressens pour moi et que tu n'as jamais réussi à mettre en mots, essaie maintenant.",
        "Qu'est-ce que tu penses vraiment de nous deux, quand tu es seul(e) avec toi-même, sans te censurer ?",
        "Quel besoin en toi est-ce que je comble sans que tu me l'aies jamais dit clairement ?",
        "À quel moment précis as-tu senti que tu m'aimais d'une façon qui te faisait un peu peur ?",
        "Qu'est-ce que ma présence change dans ta vie quotidienne, quelque chose de concret que tu remarques quand je ne suis pas là ?",
        "Quelle part de toi caches-tu encore pour rester « facile à aimer », et qu'est-ce que ça te coûte ?",
        "Si tu pleurais devant moi sans filtre, sans honte, qu'est-ce qui sortirait en premier ?",
        "Qu'est-ce que je fais ou dis qui te touche au plus profond, et que tu n'as jamais commenté parce que tu ne sais pas comment ?",
        "Y a-t-il quelque chose que tu m'as pardonné sans avoir vraiment digéré, qu'est-ce qu'il te faudrait encore pour tourner la page ?",
        "Qu'est-ce que tu ne m'as jamais dit parce que tu avais peur que ça change quelque chose entre nous ?",
        "Quand tu imagines le pire pour nous, qu'est-ce que tu vois, et est-ce que tu y penses souvent ?",
        "Quelle version de toi est-ce que tu réserves pour moi seul(e), une part que les autres ne voient jamais ?",
        "Qu'est-ce que tu ressens quand on est dans le silence tous les deux, est-ce que c'est confortable ou est-ce qu'il y a quelque chose qui flotte ?",
        "Quel mot ou geste de ma part peut changer ton humeur de toute une journée, dans un sens ou dans l'autre ?",
        "Qu'est-ce que notre couple t'a appris sur toi que tu n'aurais pas voulu savoir ?",
        "Quelle peur aimerais-tu que j'accueille sans chercher tout de suite à la résoudre ?",
        "Dans quels moments te sens-tu obligé(e) de faire semblant d'aller bien avec moi ?",
        "Qu'est-ce que tu aimerais pouvoir me demander sans craindre de paraître trop exigeant(e) ?",
        "Quelle part de ton histoire aimerais-tu que je comprenne avec plus de douceur ?",
        "Quand te sens-tu le plus seul(e), même quand je suis près de toi ?",
        "Qu'est-ce qui t'aide à te sentir vraiment compris(e), au-delà du simple fait qu'on t'écoute ?"
      ]
    },
    {
      key:"ombres", label:"Ce qu'on ne dit pas", tagClass:"cat-profond", color:"#A07BE8",
      questions:[
        "Quelle pensée sombre sur nous as-tu eue et que tu t'es reproché(e) d'avoir ?",
        "Est-ce qu'il t'arrive de te demander si tu m'aimes vraiment, ou si c'est autre chose, la peur, l'habitude, le confort ?",
        "Qu'est-ce que tu fais semblant de ne pas remarquer chez moi pour éviter un conflit ?",
        "Y a-t-il une partie de moi que tu n'arrives pas à accepter entièrement, que tu tolères mais ne choisis pas vraiment ?",
        "Quelle vérité sur toi-même as-tu évité de me dire parce que tu ne voulais pas changer à mes yeux ?",
        "Est-ce qu'il y a des moments où tu te demandes ce que serait ta vie sans moi, qu'est-ce que tu y vois ?",
        "Qu'est-ce que tu retiens quand tu veux me dire quelque chose de blessant mais de vrai, est-ce que tu as raison de le retenir ?",
        "Quelle chose chez moi t'énerve en silence depuis longtemps et que tu n'oses pas nommer ?",
        "As-tu déjà eu envie de quelqu'un d'autre depuis qu'on est ensemble, et qu'est-ce que ça t'a fait ?",
        "Quelle peur de l'abandon ou du rejet gouverne encore ta façon de te comporter avec moi, même inconsciemment ?",
        "Qu'est-ce que tu gardes pour toi pour te protéger, une réserve, une sortie de secours, et est-ce que tu en as honte ?",
        "Quel mensonge par omission m'as-tu fait, que tu n'as jamais réparé ?",
        "Qu'est-ce qui te retient parfois de te donner entièrement à nous ?",
        "Quelle vérité difficile sur tes besoins as-tu mis du temps à accepter ?",
        "Y a-t-il une limite que tu as parfois du mal à défendre, même avec moi ?",
        "Quel sujet crains-tu d'aborder parce que tu redoutes ma réaction ?",
        "Qu'est-ce qui t'aide à reconnaître que tu t'es trompé(e) sans te sentir attaqué(e) ?",
        "Quelle habitude entre nous pourrait nous éloigner si on n'en parlait pas ?"
      ]
    },
    {
      key:"engagement", label:"Nous, pour de vrai", tagClass:"cat-profond", color:"#7C8AE8",
      questions:[
        "Qu'est-ce que ça signifie pour toi d'être vraiment avec quelqu'un, et est-ce que tu penses qu'on l'est ?",
        "Quelle trahison serait irréparable pour toi, pas la réponse évidente, la vraie limite que tu n'as jamais formulée ?",
        "Y a-t-il quelque chose que tu attends de moi depuis longtemps et que tu n'as jamais demandé, par peur que je dise non ?",
        "Qu'est-ce que « choisir l'autre chaque jour » veut dire pour toi, comment tu le vis concrètement ?",
        "Si tu devais me demander une seule chose pour que tu te sentes vraiment en sécurité dans ce couple, ce serait quoi ?",
        "Peux-tu me dire une chose que tu n'as pas encore totalement « choisie » en restant avec moi ?",
        "Quelle version de notre relation tu portes dans ta tête, est-ce qu'elle ressemble à ce qu'on vit vraiment ?",
        "Qu'est-ce qui te fait rester, toi, au-delà de l'amour, au-delà des projets, le truc concret qui t'ancre ici ?",
        "Es-tu pleinement et exclusivement avec moi aujourd'hui, émotionnellement, et y a-t-il une zone grise dont je devrais savoir ?",
        "Quelle règle non dite gouverne notre couple et que tu voudrais qu'on mette à plat une bonne fois ?",
        "Qu'est-ce que tu attends encore de moi que tu n'as jamais osé demander par peur de trop exiger ?",
        "Comment sais-tu que tu m'aimes encore, quel signal intérieur te le dit ?",
        "Si dans dix ans on regarde en arrière, qu'est-ce que tu veux qu'on se soit dit aujourd'hui ?",
        "Quelle conversation on n'a pas encore eu et qu'on devrait avoir bientôt, laquelle, et pourquoi maintenant ?"
      ]
    },
    {
      key:"desir", label:"Corps & désir", tagClass:"cat-intime", color:"#9B6BFA",
      questions:[
        "Sur une échelle de 1 à 10, ton désir pour moi cette semaine, et qu'est-ce qui l'a monté ou baissé exactement ?",
        "Qu'est-ce qui te met instantanément dans l'ambiance chez moi (odeur, voix, tenue, geste), le vrai déclencheur ?",
        "Quand as-tu senti pour la dernière fois que je te désirais vraiment, pas par habitude, raconte précisément.",
        "Qu'est-ce qui te bloque encore pour te montrer à moi sans retenue, lumière, position, image de toi, autre ?",
        "Quelle forme de rejet sexuel de ma part te blesse le plus, et comment voudrais-tu que je le formule ?",
        "Y a-t-il une pratique ou une énergie que tu avais avant nous et que tu regrettes d'avoir mise de côté ?",
        "Quel compliment sur ton corps ou ton énergie veux-tu entendre plus souvent de ma bouche ?",
        "Si on avait une nuit sans limite, sans fatigue, sans jugement, par quoi commencerais-tu, étape par étape ?",
        "Qu'est-ce que je fais déjà qui te touche profondément au lit, et que tu voudrais que je ne change jamais ?",
        "Qu'est-ce que tu voudrais me montrer de toi physiquement mais que tu retiens encore, et pourquoi ?",
        "À quel moment de la journée ton désir pour moi est-il le plus fort, et qu'est-ce qui l'allume à ce moment-là ?",
        "Est-ce que notre vie sexuelle te comble vraiment, ou il y a quelque chose qui manque que tu n'as jamais osé nommer ?",
        "Qu'est-ce que tu aimes dans mon corps que tu ne m'as jamais dit clairement, un détail précis ?",
        "Quelle ambiance, quel contexte, quel décor rendrait notre intimité complètement différente, qu'est-ce dont tu rêves en secret ?",
        "Quel jeu de séduction un peu audacieux aimerais-tu essayer, en décidant ensemble de nos limites ?",
        "Quelle phrase un peu coquine aimerais-tu m'entendre murmurer quand nous sommes seuls ?",
        "Quel détail de ma tenue pourrait te faire perdre le fil de la conversation ?",
        "Quelle ambiance te donnerait envie de faire durer les préliminaires et de prendre ton temps ?",
        "Quel genre de teasing préfères-tu, regards, messages, mots ou gestes, et qu'aimerais-tu éviter ?",
        "Quel baiser inattendu te ferait sourire et te donnerait envie de te rapprocher ?"
      ]
    },
    {
      key:"intime", label:"Intimité sans filtre", tagClass:"cat-intime", color:"#B49BFA",
      questions:[
        "Quel est ton fantasme avec moi que tu n'as jamais osé formuler, celui que tu gardes pour toi au fond du lit ?",
        "Décris ce que tu veux que je te fasse la prochaine fois, précisément, sans détour, comme si tu me le soufflais à l'oreille.",
        "Quelle partie de ton corps veux-tu que je prenne plus de temps à explorer, et comment (lent, intense, yeux dans les yeux) ?",
        "Quel mot, surnom ou phrase au lit veux-tu m'entendre dire, celui qui te fait perdre pied ?",
        "Raconte la dernière fois où tu as pensé à moi dans un moment intime pour toi seul(e), qu'est-ce qui se passait dans ta tête ?",
        "Quelle limite que tu t'imposes serais-tu prêt(e) à franchir avec moi si on y allait doucement, laquelle ?",
        "Qu'est-ce qui te ferait jouir plus fort que d'habitude, une chose précise que tu n'as jamais demandée ?",
        "Quelle pensée intime non dite te traverse quand tu me regardes en silence, dans ces moments calmes entre nous ?",
        "Qu'est-ce que tu voudrais qu'on essaie ensemble, quelque chose que tu n'as jamais demandé par peur de ma réaction ?",
        "Si tu pouvais me dire une seule chose sur ce que tu aimes dans notre intimité, sans pudeur, sans filtre, ce serait quoi ?",
        "Qu'est-ce que je pourrais faire avant même qu'on soit au lit pour que tu aies déjà envie de moi, ce petit geste ou mot qui change tout ?",
        "Y a-t-il une scène, une image, une sensation que tu aimes imaginer avec moi mais que tu n'as jamais mise en mots ?",
        "Qu'est-ce que tu voudrais que je fasse différemment, une chose que tu te retiens de me dire pour ne pas me blesser ?",
        "Quelle est la chose la plus intime que tu m'aies laissé faire et que tu ne laisserais faire qu'à moi ?",
        "Y a-t-il un fantasme que tu voudrais raconter sans que cela crée l'obligation de le réaliser ?",
        "Quel scénario de jeu de rôle te tenterait, avec un mot ou un signal pour faire une pause ?",
        "Quelle chose aimerais-tu que je te demande avant de la faire, plutôt que de la deviner ?",
        "Quelle attention ou quelle caresse te fait te sentir désiré(e) et en confiance ?",
        "Quel message suggestif aimerais-tu recevoir en journée, si le moment s'y prête ?",
        "Quelle limite est importante pour toi, même quand l'ambiance devient très intense ?",
        "Y a-t-il une expérience intime que tu serais curieux/curieuse d'explorer à ton rythme, sans pression ?",
        "Quel jeu de rôle un peu audacieux te tenterait si l'on définissait ensemble nos limites avant de commencer ?",
        "Aimerais-tu parfois prendre les commandes ou me laisser te guider, et comment savoir que tu es à l'aise ?",
        "Quel jeu sensoriel, les yeux fermés, une musique ou une texture, éveillerait ta curiosité, avec la liberté d'arrêter ?",
        "Quelle envie très coquine as-tu déjà imaginée avec moi sans jamais oser la dire à voix haute ?"
      ]
    },
    {
      key:"avenir", label:"Notre avenir", tagClass:"cat-leger", color:"var(--gold-dim)",
      questions:[
        "Quelle peur t'empêche parfois de te projeter vraiment avec moi dans l'avenir ?",
        "Quelle chose veux-tu absolument qu'on ait vécue ensemble avant d'avoir des regrets, une expérience, un endroit, un projet ?",
        "Comment veux-tu qu'on vieillisse ensemble, qu'est-ce qui est non négociable dans ce tableau ?",
        "Quelle évolution veux-tu pour toi dans les deux prochaines années, et comment est-ce que je peux te soutenir vraiment ?",
        "Si tu pouvais changer une seule chose dans notre façon de vivre le quotidien ensemble, ce serait quoi, sans ménagement ?",
        "Quel rêve personnel tu n'as pas encore partagé avec moi, celui que tu gardes pour toi par peur que je ne comprenne pas ?",
        "Qu'est-ce que tu veux qu'on construise ensemble que tu n'as jamais su construire seul(e) ?",
        "Comment imagines-tu notre couple dans les moments de crise, qui tient qui, et comment ?",
        "Qu'est-ce que tu aurais besoin que je sois différent(e) pour que notre avenir te ressemble vraiment ?",
        "Si on devait écrire les deux ou trois règles de base de notre couple, celles qui nous ressemblent vraiment, tu mettrais quoi ?",
        "Y a-t-il quelque chose qu'on a évité de décider ensemble et qu'on ne peut plus continuer à éviter, lequel ?",
        "Qu'est-ce qui te donnerait le sentiment qu'on forme une vraie équipe, pas juste deux individus qui s'aiment ?"
      ]
    }
  ];

  const QUESTIONS = [];
  THEMES.forEach(t => t.questions.forEach(q => QUESTIONS.push({theme:t.key, label:t.label, tagClass:t.tagClass, text:q})));

  const DYNAMIC_QUESTION_TOPICS = {
    origine:["nos premiers messages","notre première vraie conversation","le jour de notre rencontre","notre premier fou rire","la première impression que l'on s'est faite","les débuts de notre histoire","notre premier rendez-vous","le moment où on s'est rapprochés","nos petits rituels du début","la première fois qu'on s'est manqué","ce qui nous a donné envie de nous revoir","notre première photo ensemble","une surprise de nos débuts","les choses qui nous ont fait rire","la musique de cette période","les lieux qui comptent dans notre histoire","la façon dont notre lien a grandi","les premières fois qu'on a osé se confier","les détails qu'on avait remarqués l'un chez l'autre","les souvenirs qui nous ressemblent"],
    profond:["la façon dont tu te sens aimé(e)","ce qui te rassure quand tu doutes","tes besoins quand tu traverses une période difficile","les moments où tu te sens vraiment compris(e)","ce qui t'aide à te sentir en sécurité","les émotions que tu exprimes difficilement","ta façon de demander du soutien","les petites choses qui te touchent profondément","ce que tu aimerais pouvoir dire sans filtre","les qualités que tu veux faire grandir","ce qui te rend fier/fière de toi","la manière dont tu imagines une relation équilibrée","tes limites et la façon de les respecter","les moments de silence à deux","ta façon de recevoir de l'affection","ce qui te donne confiance en nous","les choses que tu aimerais mieux comprendre chez toi","les gestes qui t'aident à te sentir écouté(e)","les changements que tu aimerais vivre","ce qui te fait te sentir pleinement toi-même"],
    ombres:["les sujets qu'on évite parfois","les malentendus qui reviennent","les choses difficiles à exprimer avec douceur","les moments où tu as besoin de prendre du recul","les petites frustrations du quotidien","les façons de réparer après un désaccord","les différences qu'on apprend à accepter","les limites qui te semblent importantes","les attentes que tu n'oses pas toujours formuler","les habitudes qu'on pourrait faire évoluer","les peurs qui influencent tes réactions","les choses que tu aimerais clarifier","la meilleure façon de traverser un conflit","les moments où tu te sens incompris(e)","les compromis qui te semblent justes","les sujets qui demandent plus de délicatesse","les signes qui montrent que tu as besoin d'écoute","les choses que tu aimerais laisser derrière toi","la façon dont on peut se parler avec respect","ce qui t'aiderait à te sentir libre de dire non"],
    engagement:["notre vision d'une relation solide","les engagements qui comptent pour toi","la confiance au quotidien","la façon de prendre des décisions à deux","les projets que l'on aimerait construire","la place de l'indépendance dans notre couple","les traditions qu'on pourrait créer","la manière de se soutenir dans les périodes chargées","les valeurs qu'on veut partager","les objectifs qui nous motivent ensemble","la façon dont on imagine notre avenir","l'équilibre entre nos envies personnelles et communes","les gestes qui montrent qu'on forme une équipe","les limites qui protègent notre relation","les habitudes qui nourrissent la confiance","les étapes qu'on aimerait franchir ensemble","la manière de gérer les imprévus","les rêves qu'on pourrait rendre concrets","les conversations à avoir avant une grande décision","la définition du bonheur à deux"],
    desir:["les gestes tendres que tu préfères","les compliments qui te font du bien","les moments où tu te sens le plus proche de moi","la façon dont tu aimes recevoir de l'affection","les petites attentions qui créent une étincelle","les ambiances qui te mettent à l'aise","la tendresse dans les gestes du quotidien","les façons de se séduire encore","les moments où tu te sens désiré(e) et respecté(e)","les rendez-vous qui te donnent envie de te rapprocher","les détails qui rendent un moment spécial","la confiance dans l'intimité","les mots doux que tu aimerais entendre","les façons de prendre son temps à deux","les gestes qui expriment le mieux ton affection","les limites qui rendent l'intimité confortable","les souvenirs romantiques qui te font sourire","les petites surprises qui te plaisent","la manière de parler de ses envies avec bienveillance","les signes qui t'aident à te sentir en confiance"],
    intime:["les envies que tu aimerais partager sans pression","les façons de créer un moment complice","les mots qui t'aident à exprimer tes limites","les gestes qui te font te sentir écouté(e)","les idées de rendez-vous rien qu'à deux","les choses nouvelles que tu aimerais découvrir ensemble","la façon de demander ou donner son accord","les ambiances où tu te sens pleinement à l'aise","les sujets intimes dont tu aimerais parler doucement","les façons de rendre un moment plus tendre","les attentions qui te font te sentir désiré(e)","les expériences à deux qui t'intriguent","la confiance quand on partage ses envies","les gestes qui te font te sentir respecté(e)","les moments où tu préfères simplement de la tendresse","les petites choses qui renforcent votre complicité","la façon de dire oui, non ou pas maintenant","les surprises romantiques que tu aimerais recevoir","les limites qui te permettent de profiter du moment","les envies que tu aimerais explorer à ton rythme"],
    avenir:["les voyages dont tu rêves","les projets personnels que tu veux réaliser","les endroits où tu aimerais vivre une aventure","les traditions que tu voudrais créer","les choses à apprendre ensemble","les expériences que tu veux vivre avant la fin de l'année","les objectifs qui te tiennent à cœur","les rêves que tu n'as pas encore racontés","les habitudes que tu aimerais construire","les prochaines étapes de ta vie","les souvenirs que tu veux encore créer","les façons de rendre le quotidien plus joyeux","les activités que tu voudrais découvrir à deux","les changements qui te feraient du bien","les projets qui te donnent de l'énergie","les journées idéales que tu imagines","les personnes qui t'inspirent","les surprises que tu aimerais organiser","les petits défis qu'on pourrait relever ensemble","la manière dont tu souhaites évoluer"]
  };
  const QUESTION_MOMENTS = [
    "à notre prochain rendez-vous","autour d'un café","pendant une promenade","un soir où l'on a le temps",
    "en tête-à-tête","lors d'un prochain week-end","après une journée bien remplie","sans se presser",
    "en se promenant","lors d'un dîner tranquille","pendant un trajet à deux","un dimanche au calme",
    "quand on aura envie de se retrouver","lors d'une soirée sans téléphone","en partageant un bon repas",
    "à la prochaine occasion","lors d'une petite escapade","quand on se sentira tous les deux disponibles"
  ];

  function generateQuestionPool(){
    const frames = [
      (topic,moment) => `Si on prenait le temps d'aborder ${topic} ${moment}, qu'aurais-tu envie de me raconter ?`,
      (topic,moment) => `Quelle question sur ${topic} aimerais-tu qu'on explore ensemble ${moment} ?`,
      (topic,moment) => `Qu'aimerais-tu que je découvre à travers ${topic} ${moment} ?`,
      (topic) => `Qu'aimerais-tu que je comprenne mieux concernant ${topic} ?`,
      (topic,moment) => `Qu'aimerais-tu partager avec moi concernant ${topic} ${moment} ?`,
      (topic,moment) => `Quelle chose aimerais-tu qu'on essaie ensemble en lien avec ${topic} ${moment} ?`,
      (topic,moment) => `Qu'aimerais-tu que je découvre sur ${topic} ${moment} ?`,
      (topic,moment) => `Quelle expérience aimerais-tu vivre ensemble ${moment}, en lien avec ${topic} ?`,
      (topic,moment) => `Comment aimerais-tu qu'on aborde ${topic} ${moment} ?`,
      (topic) => `Quel petit pas nous aiderait à avancer sur ${topic} ?`,
      (topic) => `Qu'est-ce qui te semble le plus important à partager sur ${topic} ?`
    ];
    const generated = [];
    Object.entries(DYNAMIC_QUESTION_TOPICS).forEach(([theme, topics]) => {
      const themeInfo = THEMES.find(item => item.key === theme);
      topics.forEach(topic => QUESTION_MOMENTS.forEach(moment => {
        frames.forEach(frame => generated.push({
          theme,
          label:themeInfo.label,
          tagClass:themeInfo.tagClass,
          text:frame(topic,moment)
        }));
      }));
    });
    const unique = new Map();
    [...QUESTIONS,...generated].forEach(question => unique.set(question.text, question));
    return Array.from(unique.values());
  }

  function shuffle(list){
    const result = list.slice();
    for(let i = result.length - 1; i > 0; i--){
      const j = Math.floor(Math.random() * (i + 1));
      [result[i], result[j]] = [result[j], result[i]];
    }
    return result;
  }

  function buildQuestionDeck(count){
    const pool = generateQuestionPool();
    const byTheme = new Map(THEMES.map(theme => [theme.key, shuffle(pool.filter(q => q.theme === theme.key))]));
    const deck = [];
    while(deck.length < count){
      let added = false;
      for(const theme of shuffle(THEMES)){
        const questions = byTheme.get(theme.key);
        if(questions.length){
          deck.push(questions.pop());
          added = true;
          if(deck.length === count) break;
        }
      }
      if(!added) break;
    }
    return shuffle(deck);
  }

  function createQuestionOrder(){
    const order = QUESTIONS.map((_, index) => index);
    for(let i = order.length - 1; i > 0; i--){
      const j = Math.floor(Math.random() * (i + 1));
      [order[i], order[j]] = [order[j], order[i]];
    }
    return order;
  }

  function validQuestionOrder(order){
    return Array.isArray(order)
      && order.length === QUESTIONS.length
      && new Set(order).size === QUESTIONS.length
      && order.every(index => Number.isInteger(index) && index >= 0 && index < QUESTIONS.length);
  }

  function questionAt(index){
    if(Array.isArray(session.questions) && session.questions[index]) return session.questions[index];
    const order = session.game.questionOrder;
    return QUESTIONS[validQuestionOrder(order) ? order[index] : index];
  }

  function questionTotal(){
    return Array.isArray(session.questions) && session.questions.length ? session.questions.length : QUESTIONS.length;
  }

  const TRUTHS_SOFT_BASE = [
    "Quelle est la chose la plus étrange que tu trouves attachante chez moi ?",
    "Quel jour, cette semaine, tu as le plus pensé à moi sans raison particulière ?",
    "Quel est ton pire mensonge tout doux pour me faire plaisir (\"non non, c'est délicieux\") ?",
    "Si tu devais me choisir un deuxième prénom, ce serait lequel ?",
    "Quelle est la chose que je fais et que tu trouves plus drôle que moi je ne le crois ?",
    "Quel est ton souvenir le plus embarrassant devant moi ?",
    "Quelle est la dernière chose que tu as apprise sur moi qui t'a surpris(e) ?",
    "Si on devait fonder un mini-club juste tous les deux, ce serait autour de quoi ?",
    "Quelle chose du quotidien deviendrait insupportable sans moi à côté ?",
    "Quel est ton talent caché que je ne connais peut-être pas encore ?",
    "Quelle habitude de couple aimerais-tu qu'on ajoute à notre liste ?",
    "Quel est le compliment que tu te fais à toi-même en secret ?",
    "Quelle photo de toi tu détestes mais que j'adore ?",
    "Quel est le petit mensonge que tu m'as raconté et que tu regrettes un peu ?",
    "Si tu devais résumer notre semaine en un emoji, ce serait lequel ?"
  ];

  const ACTIONS_SOFT_BASE = [
    "Fais une déclaration d'amour en changeant ta voix (robot, star de cinéma, présentateur météo, à toi de choisir).",
    "Trouve trois points communs entre nous en moins de 20 secondes.",
    "Fais-moi un dessin express de nous deux sur un bout de papier ou dans les airs.",
    "Raconte-moi ta version de notre premier vrai fou rire ensemble.",
    "Invente un petit surnom rigolo pour moi, là, maintenant.",
    "Mime ton émotion préférée quand tu me vois arriver.",
    "Fais-moi un compliment en langage soutenu, comme si on était au 18e siècle.",
    "Propose une activité qu'on n'a jamais faite ensemble et qu'on essaie ce mois-ci.",
    "Chante ou fredonne la chanson qui te fait le plus penser à nous.",
    "Raconte un souvenir gênant de ton enfance que je ne connais pas encore.",
    "Fais-moi deviner un film ou une série juste en mimant une scène.",
    "Décris, en 15 secondes chrono, ton moment préféré de la semaine avec moi.",
    "Improvise un petit poème de deux lignes sur nous, même si c'est nul.",
    "Fais-moi la liste de trois choses que tu changerais dans notre appartement/notre routine, version fun.",
    "Propose un défi léger qu'on relève ensemble avant la fin de la semaine."
  ];

  const TRUTHS_HARD_BASE = [
    "Quelle est la pensée la plus interdite que tu aies eue à mon sujet cette semaine ?",
    "Si tu devais réécrire notre dernière nuit ensemble, qu'est-ce que tu changerais ?",
    "Quel est le message le plus osé que tu aies tapé et jamais envoyé ?",
    "Quelle partie de mon corps tu regardes le plus quand je ne m'en rends pas compte ?",
    "Sur une échelle de 1 à 10, à quel point as-tu envie de moi là, maintenant ?",
    "Quel est le scénario que tu rejoues le plus souvent dans ta tête ?",
    "Qu'est-ce qui te retient le plus de me dire tes envies les plus osées ?",
    "Quelle est la tenue (ou l'absence de tenue) qui te rend fou/folle chez moi ?",
    "Raconte le moment où tu as eu le plus de mal à te contrôler devant moi.",
    "Quel est le mot ou le son que je fais qui t'excite le plus ?",
    "Si je te donnais carte blanche pour cette nuit, tu commencerais par où ?",
    "Quelle limite n'as-tu jamais osé me proposer de repousser ?",
    "Quel est ton fantasme récurrent que tu n'as encore jamais partagé avec moi ?",
    "Quel souvenir de nous rejoues-tu quand tu es seul(e) et que tu penses à moi ?",
    "Qu'est-ce qui te ferait perdre tout contrôle si je le faisais là, maintenant ?"
  ];

  const ACTIONS_HARD_BASE = [
    "Guide ma main vers l'endroit où tu as le plus envie d'être touché(e) en ce moment.",
    "Chuchote-moi à l'oreille, sans filtre, ce que tu as envie qu'on fasse ce soir.",
    "Embrasse-moi comme si c'était la toute première fois.",
    "Enlève un vêtement de mon choix, lentement.",
    "Laisse-moi t'embrasser où je veux pendant 30 secondes, sans bouger.",
    "Décris à voix haute, en détail, ta position préférée avec moi.",
    "Trace du doigt un chemin lent depuis mon oreille jusqu'à ma clavicule.",
    "Montre-moi, sans un mot, ton geste préféré pour commencer une soirée à deux.",
    "Assieds-toi face à moi, très proche, et regarde-moi dans les yeux pendant une minute complète.",
    "Chuchote la fin de ta phrase la plus coquine, celle que tu n'as jamais terminée.",
    "Choisis un endroit de la pièce et emmène-moi là pour le reste de la soirée.",
    "Décris, geste à l'appui, comment tu aimes être déshabillé(e).",
    "Fais-moi languir : approche-toi, puis arrête-toi à un souffle de mes lèvres pendant 10 secondes.",
    "Envoie-moi maintenant, par message, la phrase la plus explicite que tu oses écrire.",
    "Propose-moi un « oui » ou un « défi » pour la suite de la nuit, et tiens ta promesse."
  ];

  function buildPromptPool(base, generated){
    return Array.from(new Set([...base,...generated]));
  }

  function generateTruthPool(themes){
    const topics = themes.flatMap(theme => DYNAMIC_QUESTION_TOPICS[theme]);
    return topics.flatMap(topic => QUESTION_MOMENTS.flatMap(moment => [
      `Qu'aurais-tu envie de me raconter sur ${topic} ${moment} ?`,
      `Quelle est ta pensée la plus sincère à propos de ${topic} ${moment} ?`,
      `Quelle question aimerais-tu me poser sur ${topic} ${moment} ?`
    ]));
  }

  const ACTION_TASKS = [
    "un compliment que tu n'as pas encore osé me faire","un souvenir drôle de nous","une chanson qui te met de bonne humeur",
    "trois choses que tu apprécies chez moi","une activité qu'on devrait tester ensemble","un mini-poème sur notre duo",
    "une imitation gentille de moi","un rendez-vous surprise à petit budget","une qualité que tu admires chez toi",
    "un souvenir d'enfance amusant","une idée pour rendre notre semaine plus fun","une histoire en trois phrases sur nous",
    "un surnom qui nous ferait rire","un film qui résume notre énergie","un rêve de voyage à deux",
    "une danse improvisée de dix secondes","une chose nouvelle que tu as apprise récemment","une déclaration façon bande-annonce",
    "un petit défi créatif à faire ensemble","une attention simple qui ferait plaisir à l'autre"
  ];
  const ACTION_STYLES = [
    "comme un présentateur météo","avec une voix de robot","en moins de vingt secondes","comme dans un vieux film",
    "sans prononcer le mot « amour »","en exagérant le suspense","avec une rime","en mime silencieux",
    "comme si tu annonçais une grande nouvelle","avec le plus grand sérieux possible","en mode comédie musicale",
    "en utilisant seulement trois mots"
  ];
  const ACTIONS_SOFT = buildPromptPool(ACTIONS_SOFT_BASE, ACTION_TASKS.flatMap(task => ACTION_STYLES.map(style =>
    `Fais-moi découvrir ${task} ${style}.`
  )));
  const ACTIONS_HARD = buildPromptPool(ACTIONS_HARD_BASE, ACTION_TASKS.flatMap(task => [
    `Choisis ${task} et partage-le avec moi avec une sincérité totale, uniquement si tu en as envie.`,
    `Fais ${task} en me regardant dans les yeux, ou passe ton tour si tu préfères.`,
    `Transforme ${task} en petit moment complice, en demandant d'abord ce qui ferait plaisir à l'autre.`
  ]));
  const TRUTHS_SOFT = buildPromptPool(TRUTHS_SOFT_BASE, generateTruthPool(Object.keys(DYNAMIC_QUESTION_TOPICS)));
  const TRUTHS_HARD = buildPromptPool(TRUTHS_HARD_BASE, generateTruthPool(['profond','intime','desir','ombres']));

  function pickRandom(list, used){
    let available = list.map((_, index) => index).filter(index => !used.includes(index));
    if(!available.length){
      const previous = used[used.length - 1];
      used = [];
      available = list.map((_, index) => index).filter(index => index !== previous);
    }
    const idx = available[Math.floor(Math.random() * available.length)];
    used.push(idx);
    return {text:list[idx], used};
  }

  const SS_KEY = 'deux_local';
  const local = {
    get(){ try{ return JSON.parse(localStorage.getItem(SS_KEY)||'{}'); }catch(e){ return {}; } },
    set(v){ localStorage.setItem(SS_KEY, JSON.stringify(v)); }
  };

  let session = null;
  let myRole = null;
  let pollTimer = null;
  let localMutationBusy = false;
  let lastGameSnapshot = null;
  let lastAnswersSnapshot = null;
  let lastTttSnapshot = null;
  let lastChatSnapshot = null;
  let chatOpen = false;
  let chatReadCount = 0;
  let chatSending = false;
  const editingQuestions = new Set();

  // ---------- Bonus solidité : suivi des sauvegardes de réponses en cours ----------
  // Empêche de changer de question / thème pendant qu'un envoi réseau est en vol,
  // et sert de garde pour ne jamais réécrire le DOM d'une question qu'on a quittée.
  let pendingAnswerSave = false;

  function genCode(){
    const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    let c = '';
    for(let i=0;i<6;i++) c += chars[Math.floor(Math.random()*chars.length)];
    return c;
  }

  function emptyGame(){
    return { round:0, mode:'soft', diceA:null, diceB:null, tieLoser:null, choice:null, promptType:null, promptText:null, confirmed:false, truthAnswers:{a:'', b:''}, questionOrder:null, usedPrompts:{} };
  }

  function emptyTtt(){
    return {
      size:3, board:Array(9).fill(null), turn:'a', winner:null, line:null,
      scoreA:0, scoreB:0, scoreTie:0,
      bestOf:3, seriesA:0, seriesB:0, seriesWinner:null, seriesRound:1,
      sudden:false,
      stealsA:0, stealsB:0,
      lastToast:null,
      winnerChoiceDone:false
    };
  }

  const API = '/session';

  async function loadSession(code){
    const res = await fetch(API + '/' + encodeURIComponent(code) + '?t=' + Date.now(), {
      cache: 'no-store',
      headers: { 'Cache-Control': 'no-cache', 'Accept': 'application/json' }
    });
    if(res.status === 404) return null;
    if(!res.ok) throw new Error('load failed');
    const s = await res.json();
    if(!s.game) s.game = emptyGame();
    else{
      if(s.game.mode == null) s.game.mode = 'soft';
      if(s.game.confirmed == null) s.game.confirmed = false;
      if(s.game.truthAnswers == null) s.game.truthAnswers = {a:'', b:''};
      if(s.game.usedPrompts == null) s.game.usedPrompts = {};
    }
    if(!s.ttt) s.ttt = emptyTtt();
    else{
      const d = emptyTtt();
      for(const k in d){ if(s.ttt[k] === undefined) s.ttt[k] = d[k]; }
      const n = s.ttt.size * s.ttt.size;
      if(!Array.isArray(s.ttt.board) || s.ttt.board.length !== n) s.ttt.board = Array(n).fill(null);
    }
    if(!s.answers) s.answers = {};
    if(!Array.isArray(s.chat)) s.chat = [];
    return s;
  }
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

  async function saveSession(s){
    const res = await fetch(API, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
      },
      body: JSON.stringify(s)
    });
    if(!res.ok) throw new Error('save failed');
    return await res.json();
  }

  /*
   * IMPORTANT, correctif "lost update" :
   * Auparavant, valider une réponse rechargeait TOUT l'objet session, le modifiait
   * localement, puis le renvoyait en entier via saveSession(). Si les deux
   * partenaires validaient une réponse à quelques centaines de ms d'intervalle,
   * celui qui terminait en second écrasait purement et simplement la réponse
   * que l'autre venait tout juste d'enregistrer (elle n'existait pas encore dans
   * sa copie locale chargée avant). C'est ce qui causait "je ne vois pas la
   * réponse de l'autre" de façon aléatoire.
   *
   * Le correctif : on utilise un endpoint de patch dédié, sur le même principe
   * que /session/{code}/game et /session/{code}/ttt, qui doit fusionner la
   * réponse UNIQUEMENT pour (questionIdx, key) côté serveur, de façon atomique,
   * sans jamais réécrire les autres réponses déjà présentes.
   *
   * ⚠️ Coté backend (Laravel), la route POST /session/{code}/answers doit
   * exister et faire l'équivalent de :
   *   $session->answers[$questionIdx][$key] = $value;
   *   $session->save();
   * dans une transaction / avec un verrou de ligne (lockForUpdate()) pour
   * éviter toute course également côté serveur.
   */
  async function patchAnswer(questionIdx, key, val){
    const res = await fetch(`${API}/${encodeURIComponent(session.code)}/answers`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
      },
      body: JSON.stringify({ idx: questionIdx, key, value: val })
    });
    if(!res.ok) throw new Error('patch answer failed');
    const s = await res.json();
    return s.answers || {};
  }

  const modeCreate = document.getElementById('modeCreate');
  const modeJoin = document.getElementById('modeJoin');
  const panelCreate = document.getElementById('panelCreate');
  const panelJoin = document.getElementById('panelJoin');

  modeCreate.addEventListener('click', () => {
    modeCreate.classList.add('active'); modeJoin.classList.remove('active');
    panelCreate.classList.add('active'); panelJoin.classList.remove('active');
  });
  modeJoin.addEventListener('click', () => {
    modeJoin.classList.add('active'); modeCreate.classList.remove('active');
    panelJoin.classList.add('active'); panelCreate.classList.remove('active');
  });

  const nameA = document.getElementById('nameA');
  const nameB = document.getElementById('nameB');
  const pinA = document.getElementById('pinA');
  const pinAConfirmation = document.getElementById('pinAConfirmation');
  const createErr = document.getElementById('createErr');
  const createBtn = document.getElementById('createBtn');
  const shareBox = document.getElementById('shareBox');
  const shareCode = document.getElementById('shareCode');
  const shareTarget = document.getElementById('shareTarget');
  const copyBtn = document.getElementById('copyBtn');
  const enterBtn = document.getElementById('enterBtn');
  const questionCountButtons = Array.from(document.querySelectorAll('[data-question-count]'));
  const questionCountHint = document.getElementById('questionCountHint');
  let selectedQuestionCount = 30;

  questionCountButtons.forEach(button => {
    button.addEventListener('click', () => {
      selectedQuestionCount = Number(button.dataset.questionCount);
      questionCountButtons.forEach(option => {
        const selected = option === button;
        option.classList.toggle('active', selected);
        option.setAttribute('aria-pressed', String(selected));
      });
      questionCountHint.textContent = `${selectedQuestionCount} questions · environ ${Math.round(selectedQuestionCount / 2)} min`;
    });
  });

  function checkCreate(){
    const firstName = nameA.value.trim();
    const secondName = nameB.value.trim();
    const namesAreDistinct = firstName.toLocaleLowerCase() !== secondName.toLocaleLowerCase();
    const pinHasSixDigits = /^\d{6}$/.test(pinA.value);
    const pinIsValid = pinHasSixDigits && pinA.value === pinAConfirmation.value;
    if(firstName && secondName && !namesAreDistinct){
      createErr.textContent = 'Choisis deux pseudos différents pour distinguer les joueurs.';
    }else if((pinA.value || pinAConfirmation.value) && !pinHasSixDigits){
      createErr.textContent = 'Le PIN doit contenir exactement 6 chiffres.';
    }else if(pinAConfirmation.value && pinA.value !== pinAConfirmation.value){
      createErr.textContent = 'La confirmation du PIN ne correspond pas.';
    }else{
      createErr.textContent = '';
    }
    createBtn.disabled = !(firstName && secondName && namesAreDistinct && pinIsValid);
  }
  nameA.addEventListener('input', checkCreate);
  nameB.addEventListener('input', checkCreate);
  pinA.addEventListener('input', checkCreate);
  pinAConfirmation.addEventListener('input', checkCreate);

  let pendingSession = null;

  createBtn.addEventListener('click', async () => {
    createBtn.disabled = true; createBtn.textContent = 'Création…';
    const code = genCode();
    const s = {
      code,
      nameA: nameA.value.trim(),
      nameB: nameB.value.trim(),
      pinA: pinA.value,
      pinA_confirmation: pinAConfirmation.value,
      answers: {},
      questions: buildQuestionDeck(selectedQuestionCount),
      idx: 0,
      game: emptyGame(),
      ttt: emptyTtt(),
      chat: []
    };
    try{
      pendingSession = await saveSession(s);
      shareCode.textContent = code;
      shareTarget.textContent = s.nameB;
      shareBox.classList.add('show');
      createBtn.style.display = 'none';
    }catch(e){
      createBtn.disabled = false; createBtn.textContent = 'Créer notre espace';
      alert("Impossible de créer l'espace pour le moment. Réessaie.");
    }
  });

  copyBtn.addEventListener('click', async () => {
    try{
      if(!navigator.clipboard) throw new Error('clipboard unavailable');
      await navigator.clipboard.writeText(shareCode.textContent);
      copyBtn.textContent = 'Copié ✓';
      setTimeout(()=> copyBtn.textContent = 'Copier le code', 1500);
    }catch(e){
      alert("Impossible de copier le code automatiquement. Sélectionne-le et copie-le manuellement.");
    }
  });

  enterBtn.addEventListener('click', () => {
    session = pendingSession;
    myRole = 'a';
    local.set({code:session.code, role:'a'});
    boot();
  });

  const joinCode = document.getElementById('joinCode');
  const joinName = document.getElementById('joinName');
  const joinPin = document.getElementById('joinPin');
  const joinPinConfirmation = document.getElementById('joinPinConfirmation');
  const joinBtn = document.getElementById('joinBtn');
  const joinErr = document.getElementById('joinErr');

  function checkJoin(){
    joinBtn.disabled = !(joinCode.value.trim() && joinName.value.trim() && /^\d{6}$/.test(joinPin.value));
  }
  joinCode.addEventListener('input', checkJoin);
  joinName.addEventListener('input', checkJoin);
  joinPin.addEventListener('input', checkJoin);
  joinCode.addEventListener('input', () => { joinCode.value = joinCode.value.toUpperCase(); });

  joinBtn.addEventListener('click', async () => {
    joinErr.textContent = '';
    joinBtn.disabled = true; joinBtn.textContent = 'Connexion…';
    const code = joinCode.value.trim().toUpperCase();
    try{
      const s = await loadSession(code);
      if(!s){
        joinErr.textContent = "Ce code ne correspond à aucun espace. Vérifie-le auprès de l'autre.";
        joinBtn.disabled = false; joinBtn.textContent = 'Rejoindre';
        return;
      }
      const enteredName = joinName.value.trim().toLocaleLowerCase();
      const matchingRoles = ['a', 'b'].filter(role => {
        const playerName = role === 'a' ? s.nameA : s.nameB;
        return String(playerName || '').trim().toLocaleLowerCase() === enteredName;
      });
      if(matchingRoles.length !== 1){
        joinErr.textContent = matchingRoles.length
          ? 'Les deux pseudos de cet espace sont identiques. Contacte l’autre joueur pour les distinguer.'
          : 'Ce pseudo ne correspond à aucun joueur de cet espace.';
        joinBtn.disabled = false; joinBtn.textContent = 'Rejoindre';
        return;
      }

      const role = matchingRoles[0];
      const pinConfirmation = joinPinConfirmation.value.trim();
      if(pinConfirmation && pinConfirmation !== joinPin.value){
        joinErr.textContent = 'La confirmation du PIN ne correspond pas.';
        joinBtn.disabled = false; joinBtn.textContent = 'Rejoindre';
        return;
      }
      if(!(role === 'a' ? s.pinConfiguredA : s.pinConfiguredB) && !pinConfirmation){
        joinErr.textContent = 'Première connexion : confirme ton PIN pour l’enregistrer.';
        joinBtn.disabled = false; joinBtn.textContent = 'Rejoindre';
        return;
      }

      const identifyResponse = await fetch(`${API}/${encodeURIComponent(code)}/identify`, {
        method:'POST',
        headers:{
          'Content-Type':'application/json',
          'Accept':'application/json',
          'X-CSRF-TOKEN':csrfToken,
        },
        body:JSON.stringify({
          role,
          pin:joinPin.value,
          pinConfirmation:pinConfirmation || null,
        })
      });
      if(!identifyResponse.ok){
        const error = await identifyResponse.json().catch(() => ({}));
        joinErr.textContent = error.message || error.errors?.pin?.[0] || 'PIN incorrect. Vérifie-le et réessaie.';
        joinBtn.disabled = false; joinBtn.textContent = 'Rejoindre';
        return;
      }

      session = s;
      myRole = role;
      local.set({code:session.code, role});
      boot();
    }catch(e){
      joinErr.textContent = "Connexion impossible pour l'instant. Réessaie dans un instant.";
      joinBtn.disabled = false; joinBtn.textContent = 'Rejoindre';
    }
  });

  document.getElementById('resetBtn').addEventListener('click', () => {
    if(confirm("Quitter cet espace sur cet appareil ? Vos réponses restent enregistrées en ligne, vous pourrez revenir avec le même code.")){
      if(pollTimer) clearInterval(pollTimer);
      localStorage.removeItem(SS_KEY);
      location.reload();
    }
  });

  const setupEl = document.getElementById('setup');
  const mainEl = document.getElementById('main');

  async function boot(){
    if(!Array.isArray(session.questions) && !validQuestionOrder(session.game && session.game.questionOrder)){
      const hasAnswers = Object.keys(session.answers || {}).length > 0;
      const order = hasAnswers ? QUESTIONS.map((_, index) => index) : createQuestionOrder();
      try{
        const res = await fetch(`${API}/${encodeURIComponent(session.code)}/game`, {
          method:'POST',
          headers:{
            'Content-Type':'application/json',
            'Accept':'application/json',
            'X-CSRF-TOKEN':csrfToken,
          },
          body:JSON.stringify({ patch:{ questionOrder:order } })
        });
        if(!res.ok) throw new Error('question order initialization failed');
        const saved = await res.json();
        session.game = saved.game || session.game || emptyGame();
        if(!validQuestionOrder(session.game.questionOrder)) throw new Error('invalid saved question order');
      }catch(e){
        session.game.questionOrder = order;
        alert("La connexion est momentanément indisponible : l’ordre aléatoire des questions n’a pas pu être partagé. Réessaie de recharger la page.");
      }
    }
    setupEl.style.display = 'none';
    document.body.classList.add('app-started');
    mainEl.classList.add('active');
    document.getElementById('codeLabel').textContent = session.code;
    document.getElementById('nameLabelA').textContent = session.nameA;
    document.getElementById('nameLabelB').textContent = session.nameB;
    document.getElementById('labelA').textContent = session.nameA;
    document.getElementById('labelB').textContent = session.nameB;
    document.getElementById('diceNameA').textContent = session.nameA;
    document.getElementById('diceNameB').textContent = session.nameB;
    document.getElementById('truthNameLabelA').textContent = session.nameA;
    document.getElementById('truthNameLabelB').textContent = session.nameB;
    document.getElementById('tttSymbolNote').textContent =
      `${session.nameA} joue ❌ · ${session.nameB} joue ⭕ · ${session.nameA} commence toujours la partie. En 4×4 et 5×5, 4 pions alignés suffisent pour gagner.`;
    session.idx = Math.min(Math.max(0, Number(session.idx) || 0), questionTotal() - 1);
    buildThemeNav();
    render();
    renderGame();
    renderTtt();
    lastGameSnapshot = JSON.stringify(session.game);
    lastAnswersSnapshot = JSON.stringify(session.answers);
    lastTttSnapshot = JSON.stringify(session.ttt);
    lastChatSnapshot = JSON.stringify(session.chat || []);
    chatReadCount = (session.chat || []).length;
    document.getElementById('chatSub').textContent =
      `${session.nameA} & ${session.nameB} · vos messages privés`;
    document.getElementById('chatAvatar').textContent =
      `${session.nameA.trim().charAt(0)}${session.nameB.trim().charAt(0)}`.toUpperCase();
    initChatUi();
    renderChat(true);
    updateChatBadge();
    pollTimer = setInterval(syncFromRemote, 3000);
  }

  function buildThemeNav(){
    const nav = document.getElementById('themeNav');
    nav.innerHTML = '';
    THEMES.forEach(t => {
      const btn = document.createElement('button');
      btn.className = 'theme-pill';
      btn.textContent = t.label;
      btn.addEventListener('click', () => {
        if(pendingAnswerSave) return; // bonus solidité : pas de changement de thème pendant un envoi
        const firstIdx = Array.from({length:questionTotal()}, (_, index) => index)
          .find(index => questionAt(index).theme === t.key);
        if(firstIdx >= 0){ session.idx = firstIdx; render(); }
      });
      nav.appendChild(btn);
    });
  }

  function currentThemeKey(){ return questionAt(session.idx).theme; }

  function refreshThemeNav(){
    const pills = document.querySelectorAll('.theme-pill');
    const cur = currentThemeKey();
    pills.forEach((p, i) => p.classList.toggle('active', THEMES[i].key === cur));
  }

  async function syncFromRemote(){
    if(localMutationBusy) return;
    try{
      const fresh = await loadSession(session.code);
      if(!fresh) return;
      if(localMutationBusy) return;

      const freshAnswersStr = JSON.stringify(fresh.answers);
      const freshGameStr = JSON.stringify(fresh.game || emptyGame());
      const freshTttStr = JSON.stringify(fresh.ttt || emptyTtt());
      const freshChatStr = JSON.stringify(fresh.chat || []);
      const answersChanged = freshAnswersStr !== lastAnswersSnapshot;
      const gameChanged = freshGameStr !== lastGameSnapshot;
      const tttChanged = freshTttStr !== lastTttSnapshot;
      const chatChanged = freshChatStr !== lastChatSnapshot;

      if(!answersChanged && !gameChanged && !tttChanged && !chatChanged) return;

      session.nameA = fresh.nameA;
      session.nameB = fresh.nameB;

      // Bonus solidité : si un envoi de réponse est en cours, on ne laisse pas
      // le polling toutes les 3s écraser le state pendant qu'on attend la
      // confirmation de patchAnswer(), sinon on pourrait re-perdre le fil.
      if(answersChanged && !pendingAnswerSave){
        session.answers = fresh.answers;
        lastAnswersSnapshot = freshAnswersStr;
        renderAnswersOnly();
      }
      if(gameChanged){
        session.game = fresh.game || emptyGame();
        lastGameSnapshot = freshGameStr;
        renderGame();
      }
      if(tttChanged){
        session.ttt = fresh.ttt || emptyTtt();
        lastTttSnapshot = freshTttStr;
        renderTtt();
      }
      if(chatChanged){
        session.chat = fresh.chat || [];
        lastChatSnapshot = freshChatStr;
        renderChat(chatOpen);
        updateChatBadge();
      }
    }catch(e){ /* silent retry next tick */ }
  }

  function formatChatTime(iso){
    if(!iso) return '';
    try{
      const d = new Date(iso);
      return d.toLocaleString('fr-FR', { day:'numeric', month:'short', hour:'2-digit', minute:'2-digit' });
    }catch(e){ return ''; }
  }

  function chatDayKey(iso){
    const date = new Date(iso);
    if(Number.isNaN(date.getTime())) return '';
    return `${date.getFullYear()}-${date.getMonth()}-${date.getDate()}`;
  }

  function formatChatDay(iso){
    const date = new Date(iso);
    if(Number.isNaN(date.getTime())) return '';
    const today = new Date();
    const yesterday = new Date(today);
    yesterday.setDate(today.getDate() - 1);
    if(chatDayKey(iso) === chatDayKey(today.toISOString())) return "Aujourd'hui";
    if(chatDayKey(iso) === chatDayKey(yesterday.toISOString())) return 'Hier';
    return date.toLocaleDateString('fr-FR',{day:'numeric',month:'long',year:'numeric'});
  }

  function renderChat(scrollBottom){
    const box = document.getElementById('chatMessages');
    if(!box) return;
    const msgs = session.chat || [];
    const suggestions = document.getElementById('chatSuggestions');
    suggestions.hidden = msgs.length > 0;
    box.innerHTML = '';
    if(!msgs.length){
      const empty = document.createElement('p');
      empty.className = 'chat-empty';
      empty.textContent = "Votre petit coin à deux. Envoyez un mot doux, partagez une idée ou choisissez une suggestion pour commencer.";
      box.appendChild(empty);
      return;
    }
    let previousDay = '';
    let previousMessage = null;
    msgs.forEach(m => {
      const mine = m.from === myRole;
      const day = chatDayKey(m.at);
      if(day && day !== previousDay){
        const separator = document.createElement('div');
        separator.className = 'chat-day-separator';
        separator.textContent = formatChatDay(m.at);
        box.appendChild(separator);
      }
      const sameAuthor = previousMessage && previousMessage.from === m.from && day === previousDay;
      const sameShortGroup = sameAuthor && m.at && previousMessage.at
        && (new Date(m.at) - new Date(previousMessage.at)) < 5 * 60 * 1000;
      const wrap = document.createElement('div');
      wrap.className = `chat-bubble ${mine ? 'mine' : 'theirs'}${sameShortGroup ? ' grouped' : ''}`;
      if(!sameShortGroup){
        const meta = document.createElement('div');
        meta.className = 'chat-meta';
        const who = m.from === 'a' ? session.nameA : session.nameB;
        meta.textContent = `${who} · ${formatChatTime(m.at)}`;
        wrap.appendChild(meta);
      }else{
        const meta = document.createElement('div');
        meta.className = 'chat-meta';
        meta.textContent = formatChatTime(m.at).split(' à ').pop();
        wrap.appendChild(meta);
      }
      const text = document.createElement('div');
      text.className = 'chat-message-text';
      text.textContent = m.text;
      wrap.appendChild(text);
      box.appendChild(wrap);
      previousDay = day;
      previousMessage = m;
    });
    if(scrollBottom || chatOpen){
      box.scrollTop = box.scrollHeight;
      if(chatOpen) chatReadCount = msgs.length;
      updateChatBadge();
    }
  }

  function updateChatBadge(){
    const badge = document.getElementById('chatBadge');
    if(!badge) return;
    const unread = Math.max(0, (session.chat || []).length - chatReadCount);
    if(unread > 0 && !chatOpen){
      badge.textContent = unread > 9 ? '9+' : String(unread);
      badge.classList.add('show');
    }else{
      badge.classList.remove('show');
    }
  }

  async function sendChatMessage(){
    const input = document.getElementById('chatInput');
    const text = (input.value || '').trim();
    if(!text || chatSending) return;
    chatSending = true;
    document.getElementById('chatSendBtn').disabled = true;
    try{
      const res = await fetch(`${API}/${encodeURIComponent(session.code)}/chat`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrfToken,
        },
        body: JSON.stringify({ from: myRole, text })
      });
      if(!res.ok) throw new Error('chat failed');
      const s = await res.json();
      session.chat = s.chat || [];
      lastChatSnapshot = JSON.stringify(session.chat);
      input.value = '';
      resizeChatInput(input);
      renderChat(true);
    }catch(e){
      alert("Message impossible à envoyer pour l'instant. Réessaie.");
    }finally{
      chatSending = false;
      document.getElementById('chatSendBtn').disabled = false;
    }
  }

  function openChat(){
    chatOpen = true;
    const ov = document.getElementById('chatOverlay');
    ov.classList.add('open');
    ov.setAttribute('aria-hidden', 'false');
    chatReadCount = (session.chat || []).length;
    updateChatBadge();
    renderChat(true);
    setTimeout(() => document.getElementById('chatInput')?.focus(), 120);
  }

  function closeChat(){
    chatOpen = false;
    const ov = document.getElementById('chatOverlay');
    ov.classList.remove('open');
    ov.setAttribute('aria-hidden', 'true');
  }

  function initChatUi(){
    document.getElementById('openChatBtn').addEventListener('click', openChat);
    document.getElementById('closeChatBtn').addEventListener('click', closeChat);
    document.getElementById('chatOverlay').addEventListener('click', e => {
      if(e.target.id === 'chatOverlay') closeChat();
    });
    document.getElementById('chatSendBtn').addEventListener('click', sendChatMessage);
    const input = document.getElementById('chatInput');
    input.addEventListener('input', () => resizeChatInput(input));
    input.addEventListener('keydown', e => {
      if(e.key === 'Enter' && !e.shiftKey){ e.preventDefault(); sendChatMessage(); }
    });
    document.querySelectorAll('[data-chat-suggestion]').forEach(button => {
      button.addEventListener('click', () => {
        input.value = button.dataset.chatSuggestion || '';
        resizeChatInput(input);
        input.focus();
      });
    });
    document.getElementById('chatOverlay').addEventListener('keydown', e => {
      if(e.key === 'Escape') closeChat();
    });
  }

  function resizeChatInput(input){
    input.style.height = 'auto';
    const maxHeight = 132;
    input.style.height = `${Math.min(input.scrollHeight,maxHeight)}px`;
    input.style.overflowY = input.scrollHeight > maxHeight ? 'auto' : 'hidden';
  }

  function answeredCount(){
    let n = 0;
    for(const k in session.answers){
      const a = session.answers[k];
      if(a && a.a && a.a.trim() && a.b && a.b.trim()) n++;
    }
    return n;
  }

  function updateThread(){
    const total = questionTotal();
    const done = answeredCount();
    const pct = done/total;
    const x = 6 + pct*388;
    document.getElementById('threadFill').setAttribute('x2', x);
    document.getElementById('threadDot').setAttribute('cx', x);
  }

  function render(){
    if(pendingAnswerSave) return; // bonus solidité : pas de changement de question pendant un envoi
    const i = session.idx;
    const q = questionAt(i);
    const card = document.getElementById('qCard');
    card.classList.remove('fade'); void card.offsetWidth; card.classList.add('fade');

    document.getElementById('qNumber').textContent = `${q.label} · Question ${i+1} sur ${questionTotal()}`;
    document.getElementById('qText').textContent = q.text;
    const tag = document.getElementById('catTag');
    tag.textContent = q.label;
    tag.style.color = THEMES.find(t=>t.key===q.theme).color;

    refreshThemeNav();
    renderAnswersOnly();

    document.getElementById('prevBtn').disabled = i === 0;
    document.getElementById('nextBtn').textContent = i === questionTotal()-1 ? 'terminer' : 'suivante →';

    updateThread();
  }

  function renderAnswersOnly(){
    const i = session.idx;
    const rec = session.answers[i] || {a:'', b:''};
    const bothDone = rec.a && rec.a.trim() && rec.b && rec.b.trim();

    setAnswerCardState('slotA','a',rec.a,bothDone);
    setAnswerCardState('slotB','b',rec.b,bothDone);
    renderSlot('A', 'a', rec, bothDone);
    renderSlot('B', 'b', rec, bothDone);

    document.getElementById('statusA').textContent = rec.a && rec.a.trim() ? (bothDone ? '✓ partagée' : '✓ enregistrée') : '';
    document.getElementById('statusA').classList.toggle('done', !!(rec.a && rec.a.trim()));
    document.getElementById('statusB').textContent = rec.b && rec.b.trim() ? (bothDone ? '✓ partagée' : '✓ enregistrée') : '';
    document.getElementById('statusB').classList.toggle('done', !!(rec.b && rec.b.trim()));

    document.getElementById('progressLabel').textContent = `${answeredCount()} / ${questionTotal()} partagées`;
    updateThread();
  }

  function setAnswerCardState(slotId,key,value,bothDone){
    const card = document.getElementById(slotId).closest('.answer-box');
    const hasAnswer = typeof value === 'string' && value.trim().length > 0;
    card.dataset.state = hasAnswer ? (bothDone ? 'saved' : 'saved-waiting') : (key === myRole ? 'editing' : 'waiting');
  }

  function renderSlot(letter, key, rec, bothDone){
    const slot = document.getElementById('slot'+letter);
    const mine = rec[key] || '';
    const isMine = key === myRole;
    const i = session.idx;
    const isEditing = editingQuestions.has(i);

    // Correctif : #slotA/#slotB sont des éléments DOM FIXES, réutilisés pour
    // toutes les questions. On marque à quelle question le <textarea> actuel
    // appartient (data-qidx), et on ne le préserve QUE si on est encore sur
    // cette même question. Sans ça, passer d'une question sans réponse (ex. Q2)
    // à une autre sans réponse (ex. Q3, Q4...) laissait l'ancien <textarea> en
    // place, avec son bouton "Valider" toujours câblé sur l'ancien index,
    // ce qui faisait enregistrer la réponse sur la mauvaise question.
    const existingTa = slot.querySelector('textarea');
    const sameQuestionAsExisting = existingTa && slot.dataset.qidx === String(i);

    if(!mine.trim() && isMine && sameQuestionAsExisting){
      return;
    }
    if(mine.trim() && isMine && isEditing && sameQuestionAsExisting){
      return;
    }

    slot.dataset.qidx = String(i);
    slot.innerHTML = '';

    if(mine.trim()){
      if(isMine && isEditing){
        buildAnswerInput(slot, mine, key, i, true);
        return;
      }
      const p = document.createElement('div');
      p.className = 'answer-locked';
      p.textContent = mine;
      slot.appendChild(p);

      if(isMine){
        if(!bothDone){
          const veil = document.createElement('div');
          veil.className = 'veil';
          veil.textContent = `En attente de ${key==='a'?session.nameB:session.nameA}…`;
          slot.appendChild(veil);
        }
        const editBtn = document.createElement('button');
        editBtn.className = 'edit-btn';
        editBtn.textContent = 'Modifier ma réponse ✎';
        editBtn.addEventListener('click', () => {
          if(pendingAnswerSave) return;
          editingQuestions.add(i);
          renderAnswersOnly();
        });
        slot.appendChild(editBtn);
      } else if(!bothDone){
        const veil = document.createElement('div');
        veil.className = 'veil';
        veil.textContent = `Réponse cachée jusqu'à ce que tu répondes aussi.`;
        slot.appendChild(veil);
      }
      return;
    }

    if(!isMine){
      const veil = document.createElement('div');
      veil.className = 'veil';
      veil.style.marginTop = '0';
      veil.textContent = `En attente de la réponse de ${key==='a'?session.nameA:session.nameB}…`;
      slot.appendChild(veil);
      return;
    }

    buildAnswerInput(slot, mine, key, i, false);
  }

  // Boutons de navigation, pour pouvoir les verrouiller pendant un envoi (bonus solidité).
  const prevBtnEl = document.getElementById('prevBtn');
  const nextBtnEl = document.getElementById('nextBtn');

  function setNavLocked(locked){
    // On respecte quand même la limite de bornes (première/dernière question)
    // une fois déverrouillé, via un simple ré-appel de render().
    prevBtnEl.disabled = locked ? true : (session.idx === 0);
    nextBtnEl.disabled = locked ? true : false;
    document.querySelectorAll('.theme-pill').forEach(p => p.style.pointerEvents = locked ? 'none' : '');
    document.querySelectorAll('.theme-pill').forEach(p => p.style.opacity = locked ? '0.5' : '');
  }

  function enableAnswerAutoGrow(textarea){
    const resize = () => {
      textarea.style.height = 'auto';
      const contentHeight = textarea.scrollHeight;
      const maxHeight = 420;
      textarea.style.height = `${Math.min(contentHeight, maxHeight)}px`;
      textarea.style.overflowY = contentHeight > maxHeight ? 'auto' : 'hidden';
    };
    textarea.addEventListener('input', resize);
    resize();
  }

  function buildAnswerInput(slot, mine, key, i, isEdit){
    const ta = document.createElement('textarea');
    ta.rows = 7;
    ta.placeholder = 'Écris ta réponse ici…';
    ta.value = mine;
    slot.appendChild(ta);
    enableAnswerAutoGrow(ta);

    const row = document.createElement('div');
    row.style.display = 'flex';
    row.style.gap = '8px';
    row.style.flexWrap = 'wrap';

    const btn = document.createElement('button');
    btn.className = 'save-btn';
    btn.textContent = isEdit ? 'Enregistrer la modification' : 'Valider ma réponse';
    btn.addEventListener('click', async () => {
      const val = ta.value.trim();
      if(!val) return;

      // On fige l'indice de la question ET la clé au moment du clic : c'est
      // essentiel, car session.idx peut changer avant la fin de l'envoi si
      // l'utilisateur navigue (d'où le bug "ça part sur la question 3").
      const savedForIdx = i;
      const savedForKey = key;

      btn.disabled = true; btn.textContent = 'Envoi…';
      pendingAnswerSave = true;
      setNavLocked(true); // bonus solidité : on bloque prev/next/thèmes pendant l'envoi

      try{
        // Patch atomique côté serveur : ne touche que (savedForIdx, savedForKey),
        // ne peut donc jamais écraser une réponse que l'autre personne vient
        // de valider entre-temps.
        const mergedAnswers = await patchAnswer(savedForIdx, savedForKey, val);

        session.answers = mergedAnswers;
        lastAnswersSnapshot = JSON.stringify(session.answers);
        editingQuestions.delete(savedForIdx);

        // On ne touche au DOM que si on est encore sur la question concernée.
        if(session.idx === savedForIdx){
          renderAnswersOnly();
        } else {
          updateThread();
        }
      }catch(e){
        if(session.idx === savedForIdx){
          btn.disabled = false; btn.textContent = isEdit ? 'Enregistrer la modification' : 'Valider ma réponse';
        }
        alert("Envoi impossible pour le moment, réessaie.");
      }finally{
        pendingAnswerSave = false;
        setNavLocked(false);
      }
    });
    row.appendChild(btn);

    if(isEdit){
      const cancelBtn = document.createElement('button');
      cancelBtn.className = 'edit-btn';
      cancelBtn.textContent = 'Annuler';
      cancelBtn.addEventListener('click', () => {
        if(pendingAnswerSave) return;
        editingQuestions.delete(i);
        renderAnswersOnly();
      });
      row.appendChild(cancelBtn);
    }

    slot.appendChild(row);
  }

  prevBtnEl.addEventListener('click', () => {
    if(pendingAnswerSave) return; // bonus solidité
    if(session.idx > 0){ session.idx--; render(); }
  });
  nextBtnEl.addEventListener('click', () => {
    if(pendingAnswerSave) return; // bonus solidité
    if(session.idx < questionTotal()-1){ session.idx++; render(); }
    else { alert("Vous avez parcouru toutes les questions. Vous pouvez revenir en arrière pour relire vos réponses."); }
  });

  const modeQuestionsBtn = document.getElementById('modeQuestionsBtn');
  const modeGameBtn = document.getElementById('modeGameBtn');
  const modeTttBtn = document.getElementById('modeTttBtn');
  const questionsView = document.getElementById('questionsView');
  const gameView = document.getElementById('gameView');
  const tttView = document.getElementById('tttView');

  function activateAppMode(which){
    modeQuestionsBtn.classList.toggle('active', which === 'questions');
    modeGameBtn.classList.toggle('active', which === 'game');
    modeTttBtn.classList.toggle('active', which === 'ttt');
    questionsView.style.display = which === 'questions' ? '' : 'none';
    gameView.style.display = which === 'game' ? '' : 'none';
    tttView.style.display = which === 'ttt' ? '' : 'none';
  }

  modeQuestionsBtn.addEventListener('click', () => { if(!pendingAnswerSave) activateAppMode('questions'); });
  modeGameBtn.addEventListener('click', () => { if(!pendingAnswerSave) activateAppMode('game'); });
  modeTttBtn.addEventListener('click', () => { if(!pendingAnswerSave) activateAppMode('ttt'); });

  const rollBtnA = document.getElementById('rollBtnA');
  const rollBtnB = document.getElementById('rollBtnB');
  const diceFaceA = document.getElementById('diceFaceA');
  const diceFaceB = document.getElementById('diceFaceB');
  const diceWaitA = document.getElementById('diceWaitA');
  const diceWaitB = document.getElementById('diceWaitB');
  const diceResult = document.getElementById('diceResult');
  const choiceRow = document.getElementById('choiceRow');
  const tieRerollRow = document.getElementById('tieRerollRow');
  const tieRerollBtn = document.getElementById('tieRerollBtn');
  const chooseTruth = document.getElementById('chooseTruth');
  const chooseAction = document.getElementById('chooseAction');
  const promptCard = document.getElementById('promptCard');
  const promptLabel = document.getElementById('promptLabel');
  const promptText = document.getElementById('promptText');
  const truthAnswersWrap = document.getElementById('truthAnswersWrap');
  const preConfirmRow = document.getElementById('preConfirmRow');
  const promptNavRow = document.getElementById('promptNavRow');
  const rerollPrompt = document.getElementById('rerollPrompt');
  const confirmDoneBtn = document.getElementById('confirmDoneBtn');
  const confirmWaitLabel = document.getElementById('confirmWaitLabel');
  const newRoundBtn = document.getElementById('newRoundBtn');
  const modeSoftBtn = document.getElementById('modeSoftBtn');
  const modeHardBtn = document.getElementById('modeHardBtn');

  const DIE_SIDES = [
    {position:'front',value:1},
    {position:'top',value:2},
    {position:'right',value:3},
    {position:'left',value:4},
    {position:'bottom',value:5},
    {position:'back',value:6}
  ];
  const DIE_ROTATIONS = {
    1:[0,0],
    2:[-90,0],
    3:[0,-90],
    4:[0,90],
    5:[90,0],
    6:[0,180]
  };

  function getDieCube(wrap){
    let cube = wrap.querySelector('.dice-cube');
    if(cube) return cube;
    cube = document.createElement('div');
    cube.className = 'dice-cube';
    cube.setAttribute('aria-hidden','true');
    DIE_SIDES.forEach(side => {
      const face = document.createElement('div');
      face.className = `die-face ${side.position}`;
      face.dataset.value = String(side.value);
      for(let pip = 1; pip <= 9; pip++){
        const dot = document.createElement('span');
        dot.className = `pip p${pip}`;
        face.appendChild(dot);
      }
      cube.appendChild(face);
    });
    wrap.replaceChildren(cube);
    return cube;
  }

  function setDieValue(wrap, value){
    const shownValue = value || 1;
    const cube = getDieCube(wrap);
    const [x,y] = DIE_ROTATIONS[shownValue];
    cube.classList.remove('rolling');
    cube.style.transform = `rotateX(${x}deg) rotateY(${y}deg)`;
    wrap.setAttribute('aria-label', value == null ? 'Dé prêt à être lancé' : `Dé : ${value}`);
  }

  function loserOf(g){
    if(g.diceA == null || g.diceB == null) return null;
    if(g.diceA === g.diceB) return 'tie';
    return g.diceA < g.diceB ? 'a' : 'b';
  }

  async function patchGame(patch){
    localMutationBusy = true;
    try{
      const res = await fetch(`${API}/${encodeURIComponent(session.code)}/game`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrfToken,
        },
        body: JSON.stringify({ patch })
      });
      if(!res.ok) throw new Error('patch failed');
      const s = await res.json();
      session.game = s.game || emptyGame();
      lastGameSnapshot = JSON.stringify(session.game);
      renderGame();
    }catch(e){
      alert("Action impossible pour le moment, réessaie.");
    }finally{
      localMutationBusy = false;
    }
  }

  async function patchTtt(patch){
    localMutationBusy = true;
    try{
      const res = await fetch(`${API}/${encodeURIComponent(session.code)}/ttt`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrfToken,
        },
        body: JSON.stringify({ patch })
      });
      if(!res.ok) throw new Error('patch failed');
      const s = await res.json();
      session.ttt = s.ttt || emptyTtt();
      lastTttSnapshot = JSON.stringify(session.ttt);
      renderTtt();
    }catch(e){
      alert("Action impossible pour le moment, réessaie.");
    }finally{
      localMutationBusy = false;
    }
  }

  function animateRoll(dieWrap, finalValue, onDone){
    const cube = getDieCube(dieWrap);
    cube.classList.add('rolling');
    setTimeout(() => {
      setDieValue(dieWrap, finalValue);
      if(onDone) onDone();
    }, 1150);
  }

  async function rollMine(roleKey){
    const btn = roleKey === 'a' ? rollBtnA : rollBtnB;
    const face = roleKey === 'a' ? diceFaceA : diceFaceB;
    btn.disabled = true;
    localMutationBusy = true;
    const val = 1 + Math.floor(Math.random()*6);
    animateRoll(face, val, async () => {
      await patchGame({ [roleKey === 'a' ? 'diceA' : 'diceB']: val });
    });
  }

  rollBtnA.addEventListener('click', () => { if(myRole === 'a') rollMine('a'); });
  rollBtnB.addEventListener('click', () => { if(myRole === 'b') rollMine('b'); });

  tieRerollBtn.addEventListener('click', () => {
    if(loserOf(session.game || emptyGame()) === 'tie'){
      patchGame({ diceA:null, diceB:null });
    }
  });

  modeSoftBtn.addEventListener('click', () => { patchGame({ mode: 'soft' }); });
  modeHardBtn.addEventListener('click', () => { patchGame({ mode: 'hard' }); });

  chooseTruth.addEventListener('click', () => pickPrompt('truth'));
  chooseAction.addEventListener('click', () => pickPrompt('action'));

  let promptPicking = false;
  async function pickPrompt(type){
    if(promptPicking) return;
    promptPicking = true;
    chooseTruth.disabled = true;
    chooseAction.disabled = true;
    rerollPrompt.disabled = true;
    const mode = (session.game && session.game.mode) || 'soft';
    const g = session.game || emptyGame();
    const pools = {
      'soft:truth':TRUTHS_SOFT,
      'soft:action':ACTIONS_SOFT,
      'hard:truth':TRUTHS_HARD,
      'hard:action':ACTIONS_HARD,
    };
    const poolKey = `${mode}:${type}`;
    const usedPrompts = g.usedPrompts || {};
    const picked = pickRandom(pools[poolKey], (usedPrompts[poolKey] || []).slice());
    try{
      editingTruth.clear();
      await patchGame({
        choice:type,
        promptType:type,
        promptText:picked.text,
        confirmed:false,
        truthAnswers:{a:'', b:''},
        usedPrompts:{ ...usedPrompts, [poolKey]:picked.used }
      });
    }finally{
      promptPicking = false;
      chooseTruth.disabled = false;
      chooseAction.disabled = false;
      rerollPrompt.disabled = false;
      renderGame();
    }
  }

  rerollPrompt.addEventListener('click', () => {
    const g = session.game;
    if(g && g.promptType && !g.confirmed) pickPrompt(g.promptType);
  });

  confirmDoneBtn.addEventListener('click', () => {
    patchGame({ confirmed: true });
  });

  newRoundBtn.addEventListener('click', () => {
    const g = session.game;
    if(!g || !g.confirmed) return;
    patchGame({
      round: (g.round||0) + 1,
      diceA: null, diceB: null,
      choice: null, promptType: null, promptText: null, confirmed: false, truthAnswers:{a:'', b:''}
    });
  });

  const editingTruth = new Set();

  async function saveTruthAnswer(key, val, btn, isEdit){
    btn.disabled = true; btn.textContent = 'Envoi…';
    const current = (session.game && session.game.truthAnswers) || {a:'', b:''};
    const updated = { a: current.a || '', b: current.b || '' };
    updated[key] = val;
    await patchGame({ truthAnswers: updated });
    editingTruth.delete(key);
    btn.disabled = false; btn.textContent = isEdit ? 'Enregistrer la modification' : 'Valider ma réponse';
  }

  function buildTruthInput(slot, mine, key, isEdit){
    const taEl = document.createElement('textarea');
    taEl.rows = 7;
    taEl.placeholder = 'Ta réponse à cette vérité…';
    taEl.value = mine;
    slot.appendChild(taEl);
    enableAnswerAutoGrow(taEl);

    const row = document.createElement('div');
    row.style.display = 'flex';
    row.style.gap = '8px';
    row.style.flexWrap = 'wrap';

    const btn = document.createElement('button');
    btn.className = 'save-btn';
    btn.textContent = isEdit ? 'Enregistrer la modification' : 'Valider ma réponse';
    btn.addEventListener('click', () => {
      const val = taEl.value.trim();
      if(!val) return;
      saveTruthAnswer(key, val, btn, isEdit);
    });
    row.appendChild(btn);

    if(isEdit){
      const cancelBtn = document.createElement('button');
      cancelBtn.className = 'edit-btn';
      cancelBtn.textContent = 'Annuler';
      cancelBtn.addEventListener('click', () => {
        editingTruth.delete(key);
        renderGame();
      });
      row.appendChild(cancelBtn);
    }

    slot.appendChild(row);
  }

  function renderTruthSlot(letter, key, ta_obj, bothTruthDone){
    const slot = document.getElementById('truthSlot'+letter);
    const mine = (ta_obj && ta_obj[key]) || '';
    const isMine = key === myRole;
    const isEditing = editingTruth.has(key);

    // Même correctif que renderSlot() : truthSlotA/truthSlotB sont réutilisés
    // à chaque nouveau prompt (nouveau tour, "une autre →"...). On identifie
    // le prompt actuel par son texte pour ne préserver le <textarea> que s'il
    // appartient bien au prompt affiché.
    const currentPromptKey = (session.game && session.game.promptText) || '';
    const existingTa = slot.querySelector('textarea');
    const samePromptAsExisting = existingTa && slot.dataset.promptKey === currentPromptKey;

    if(!mine.trim() && isMine && samePromptAsExisting){
      return;
    }
    if(mine.trim() && isMine && isEditing && samePromptAsExisting){
      return;
    }

    slot.dataset.promptKey = currentPromptKey;
    slot.innerHTML = '';

    if(mine.trim()){
      if(isMine && isEditing){
        buildTruthInput(slot, mine, key, true);
        return;
      }
      const p = document.createElement('div');
      p.className = 'answer-locked';
      p.textContent = mine;
      slot.appendChild(p);

      if(isMine){
        if(!bothTruthDone){
          const veil = document.createElement('div');
          veil.className = 'veil';
          veil.textContent = `En attente de ${key==='a'?session.nameB:session.nameA}…`;
          slot.appendChild(veil);
        }
        const editBtn = document.createElement('button');
        editBtn.className = 'edit-btn';
        editBtn.textContent = 'Modifier ma réponse ✎';
        editBtn.addEventListener('click', () => {
          editingTruth.add(key);
          renderGame();
        });
        slot.appendChild(editBtn);
      } else if(!bothTruthDone){
        const veil = document.createElement('div');
        veil.className = 'veil';
        veil.textContent = `Réponse cachée jusqu'à ce que tu répondes aussi.`;
        slot.appendChild(veil);
      }
      return;
    }

    if(!isMine){
      const veil = document.createElement('div');
      veil.className = 'veil';
      veil.style.marginTop = '0';
      veil.textContent = `En attente de la réponse de ${key==='a'?session.nameA:session.nameB}…`;
      slot.appendChild(veil);
      return;
    }

    buildTruthInput(slot, mine, key, false);
  }

  function renderGame(){
    if(!session) return;
    const g = session.game || emptyGame();
    const mode = g.mode || 'soft';

    modeSoftBtn.classList.toggle('active', mode !== 'hard');
    modeHardBtn.classList.toggle('active', mode === 'hard');
    const roundInProgress = g.diceA != null || g.diceB != null;
    modeSoftBtn.disabled = roundInProgress;
    modeHardBtn.disabled = roundInProgress;

    setDieValue(diceFaceA, g.diceA);
    setDieValue(diceFaceB, g.diceB);

    const myDice = myRole === 'a' ? g.diceA : g.diceB;
    const myBtn = myRole === 'a' ? rollBtnA : rollBtnB;
    const otherBtn = myRole === 'a' ? rollBtnB : rollBtnA;
    myBtn.disabled = myDice != null;
    otherBtn.disabled = true;

    diceWaitA.textContent = g.diceA == null ? (myRole==='a' ? '' : `en attente de ${session.nameA}…`) : '';
    diceWaitB.textContent = g.diceB == null ? (myRole==='b' ? '' : `en attente de ${session.nameB}…`) : '';

    const loser = loserOf(g);
    confirmWaitLabel.textContent = '';

    if(loser === 'tie'){
      diceResult.textContent = `Égalité (${g.diceA} - ${g.diceA}), relancez les dés !`;
      choiceRow.style.display = 'none';
      tieRerollRow.style.display = 'flex';
      promptCard.style.display = 'none';
      preConfirmRow.style.display = 'none';
      promptNavRow.style.display = 'none';
      return;
    }

    if(!loser){
      diceResult.textContent = '';
      choiceRow.style.display = 'none';
      tieRerollRow.style.display = 'none';
      promptCard.style.display = 'none';
      preConfirmRow.style.display = 'none';
      promptNavRow.style.display = 'none';
      return;
    }

    tieRerollRow.style.display = 'none';
    const loserName = loser === 'a' ? session.nameA : session.nameB;
    diceResult.textContent = `${loserName} a le score le plus bas (${Math.min(g.diceA,g.diceB)} contre ${Math.max(g.diceA,g.diceB)}), action ou vérité ?`;

    if(!g.promptType){
      if(myRole === loser){
        choiceRow.style.display = 'flex';
      } else {
        choiceRow.style.display = 'none';
        diceResult.textContent += ` En attente du choix de ${loserName}…`;
      }
      promptCard.style.display = 'none';
      preConfirmRow.style.display = 'none';
      promptNavRow.style.display = 'none';
      return;
    }

    choiceRow.style.display = 'none';
    promptLabel.textContent = (g.promptType === 'truth' ? 'Vérité' : 'Action') + ' · ' + (mode === 'hard' ? 'Hard 🔥' : 'Soft');
    promptText.textContent = g.promptText;
    promptCard.classList.remove('fade'); void promptCard.offsetWidth; promptCard.classList.add('fade');
    promptCard.style.display = 'block';

    const isTruth = g.promptType === 'truth';
    let bothTruthDone = false;

    if(isTruth){
      truthAnswersWrap.style.display = 'block';
      const ta = g.truthAnswers || {a:'', b:''};
      bothTruthDone = !!(ta.a && ta.a.trim() && ta.b && ta.b.trim());
      setAnswerCardState('truthSlotA','a',ta.a,bothTruthDone);
      setAnswerCardState('truthSlotB','b',ta.b,bothTruthDone);
      renderTruthSlot('A', 'a', ta, bothTruthDone);
      renderTruthSlot('B', 'b', ta, bothTruthDone);
      document.getElementById('truthStatusA').textContent = ta.a && ta.a.trim() ? (bothTruthDone ? '✓ partagée' : '✓ enregistrée') : '';
      document.getElementById('truthStatusA').classList.toggle('done', !!(ta.a && ta.a.trim()));
      document.getElementById('truthStatusB').textContent = ta.b && ta.b.trim() ? (bothTruthDone ? '✓ partagée' : '✓ enregistrée') : '';
      document.getElementById('truthStatusB').classList.toggle('done', !!(ta.b && ta.b.trim()));
    } else {
      truthAnswersWrap.style.display = 'none';
    }

    const readyToConfirm = isTruth ? bothTruthDone : true;

    if(!g.confirmed){
      promptNavRow.style.display = 'none';
      if(!readyToConfirm){
        preConfirmRow.style.display = 'none';
        confirmWaitLabel.textContent = `En attente que ${session.nameA} et ${session.nameB} répondent tous les deux…`;
      } else if(myRole === loser){
        preConfirmRow.style.display = 'flex';
      } else {
        preConfirmRow.style.display = 'none';
        confirmWaitLabel.textContent = `En attente que ${loserName} confirme avoir terminé…`;
      }
    } else {
      preConfirmRow.style.display = 'none';
      promptNavRow.style.display = 'flex';
      confirmWaitLabel.textContent = 'Tour terminé, prêt·e pour la suite.';
    }
  }

  // ---------- Morpion (synchronisé, taille variable 3×3 / 4×4 / 5×5) ----------
  const tttBoardEl = document.getElementById('tttBoard');
  const tttTurnEl = document.getElementById('tttTurn');
  const tttScoreEl = document.getElementById('tttScore');
  const tttSeriesEl = document.getElementById('tttSeries');
  const tttStealRowEl = document.getElementById('tttStealRow');
  const tttToastEl = document.getElementById('tttToast');
  const tttTimerEl = document.getElementById('tttTimer');
  const tttWinnerChoiceEl = document.getElementById('tttWinnerChoice');
  const tttWinnerChoiceLabelEl = document.getElementById('tttWinnerChoiceLabel');
  const tttPickThemeBtn = document.getElementById('tttPickThemeBtn');
  const tttPickHardBtn = document.getElementById('tttPickHardBtn');
  const tttPickSoftBtn = document.getElementById('tttPickSoftBtn');
  const tttResetBtn = document.getElementById('tttResetBtn');
  const tttSize3Btn = document.getElementById('tttSize3Btn');
  const tttSize4Btn = document.getElementById('tttSize4Btn');
  const tttSize5Btn = document.getElementById('tttSize5Btn');
  const tttBo3Btn = document.getElementById('tttBo3Btn');
  const tttBo5Btn = document.getElementById('tttBo5Btn');
  const tttNormalBtn = document.getElementById('tttNormalBtn');
  const tttSuddenBtn = document.getElementById('tttSuddenBtn');

  function winLength(n, sudden){
    if(sudden) return 3;
    return n <= 3 ? 3 : 4;
  }

  function generateAllLines(n, k){
    const lines = [];
    for(let r=0; r<n; r++){
      const row = []; for(let c=0; c<n; c++) row.push(r*n+c);
      lines.push(row);
    }
    for(let c=0; c<n; c++){
      const col = []; for(let r=0; r<n; r++) col.push(r*n+c);
      lines.push(col);
    }
    for(let d = -(n-k); d <= (n-k); d++){
      const diag = [];
      for(let r=0; r<n; r++){
        const c = r + d;
        if(c >= 0 && c < n) diag.push(r*n+c);
      }
      if(diag.length >= k) lines.push(diag);
    }
    for(let s = (k-1); s <= (2*n-k); s++){
      const diag = [];
      for(let r=0; r<n; r++){
        const c = s - r;
        if(c >= 0 && c < n) diag.push(r*n+c);
      }
      if(diag.length >= k) lines.push(diag);
    }
    return lines;
  }

  function checkTttWinner(board, n, sudden){
    const k = winLength(n, sudden);
    const lines = generateAllLines(n, k);
    for(const line of lines){
      for(let i=0; i + k <= line.length; i++){
        const window = line.slice(i, i+k);
        const first = board[window[0]];
        if(first && window.every(idx => board[idx] === first)){
          return { winner:first, line:window };
        }
      }
    }
    if(board.every(cell => cell)) return { winner:'tie', line:null };
    return null;
  }

  function buildTttBoard(n){
    tttBoardEl.innerHTML = '';
    tttBoardEl.style.gridTemplateColumns = `repeat(${n}, 1fr)`;
    const fontSize = n === 3 ? 'clamp(28px,8vw,40px)' : n === 4 ? 'clamp(20px,6vw,30px)' : 'clamp(16px,4.5vw,24px)';
    for(let i=0;i<n*n;i++){
      const cell = document.createElement('button');
      cell.className = 'ttt-cell';
      cell.style.fontSize = fontSize;
      cell.dataset.idx = i;
      cell.addEventListener('click', () => onTttCellClick(i));
      tttBoardEl.appendChild(cell);
    }
  }

  const STEAL_CHANCE = 0.22;

  function seriesTarget(bestOf){ return Math.ceil((bestOf||3)/2); }

  async function onTttCellClick(i){
    const t = session.ttt || emptyTtt();
    if(t.winner) return;
    if(t.seriesWinner) return;
    if(t.turn !== myRole) return;
    if(t.board[i]) return;

    const n = t.size || 3;
    const board = t.board.slice();
    const mySymbol = myRole === 'a' ? 'X' : 'O';
    board[i] = mySymbol;
    const result = checkTttWinner(board, n, t.sudden);
    const nextTurn = myRole === 'a' ? 'b' : 'a';
    const patch = { board, turn: nextTurn, lastToast: null };

    if(!result && Math.random() < STEAL_CHANCE){
      if(myRole === 'a') patch.stealsA = (t.stealsA||0) + 1;
      else patch.stealsB = (t.stealsB||0) + 1;
      patch.lastToast = `${myRole==='a'?session.nameA:session.nameB} gagne une charge de vol 🔓 !`;
    }

    if(result){
      patch.winner = result.winner;
      patch.line = result.line;
      let seriesA = t.seriesA||0, seriesB = t.seriesB||0;
      if(result.winner === 'X'){ patch.scoreA = (t.scoreA||0) + 1; seriesA++; }
      else if(result.winner === 'O'){ patch.scoreB = (t.scoreB||0) + 1; seriesB++; }
      else { patch.scoreTie = (t.scoreTie||0) + 1; }
      patch.seriesA = seriesA;
      patch.seriesB = seriesB;
      const target = seriesTarget(t.bestOf);
      if(seriesA >= target || seriesB >= target){
        patch.seriesWinner = seriesA >= target ? 'a' : 'b';
      }
    }
    await patchTtt(patch);
  }

  async function stealTurn(){
    const t = session.ttt || emptyTtt();
    if(t.winner || t.seriesWinner) return;
    const myCharges = myRole === 'a' ? (t.stealsA||0) : (t.stealsB||0);
    if(myCharges <= 0) return;
    if(t.turn === myRole) return;
    const patch = { turn: myRole, lastToast: `${myRole==='a'?session.nameA:session.nameB} vole le tour ! 🕵️` };
    if(myRole === 'a') patch.stealsA = myCharges - 1;
    else patch.stealsB = myCharges - 1;
    await patchTtt(patch);
  }

  tttResetBtn.addEventListener('click', () => {
    const t = session.ttt || emptyTtt();
    const n = t.size || 3;
    patchTtt({
      board: Array(n*n).fill(null), winner:null, line:null, turn: 'a',
      scoreA:0, scoreB:0, scoreTie:0,
      seriesA:0, seriesB:0, seriesWinner:null, seriesRound:1,
      stealsA:0, stealsB:0, lastToast:null, winnerChoiceDone:false
    });
  });

  function changeTttSize(newSize){
    const t = session.ttt || emptyTtt();
    if(t.board.some(c=>c) || t.seriesA || t.seriesB) return;
    patchTtt({
      size: newSize,
      board: Array(newSize*newSize).fill(null),
      winner:null, line:null, turn:'a',
      scoreA:0, scoreB:0, scoreTie:0
    });
  }
  tttSize3Btn.addEventListener('click', () => changeTttSize(3));
  tttSize4Btn.addEventListener('click', () => changeTttSize(4));
  tttSize5Btn.addEventListener('click', () => changeTttSize(5));

  function changeBestOf(n){
    const t = session.ttt || emptyTtt();
    if(t.seriesA || t.seriesB) return;
    patchTtt({ bestOf:n });
  }
  tttBo3Btn.addEventListener('click', () => changeBestOf(3));
  tttBo5Btn.addEventListener('click', () => changeBestOf(5));

  function toggleSudden(on){
    const t = session.ttt || emptyTtt();
    if(t.board.some(c=>c)) return;
    patchTtt({ sudden: on });
  }
  tttNormalBtn.addEventListener('click', () => toggleSudden(false));
  tttSuddenBtn.addEventListener('click', () => toggleSudden(true));

  tttPickThemeBtn.addEventListener('click', () => {
    activateAppMode('questions');
    patchTtt({ winnerChoiceDone:true });
  });
  tttPickHardBtn.addEventListener('click', () => {
    patchGame({ mode:'hard' });
    patchTtt({ winnerChoiceDone:true });
  });
  tttPickSoftBtn.addEventListener('click', () => {
    patchGame({ mode:'soft' });
    patchTtt({ winnerChoiceDone:true });
  });

  let lastBuiltTttSize = null;
  let suddenTimerHandle = null;
  let suddenTimerDeadline = null;
  const SUDDEN_MOVE_SECONDS = 8;

  function clearSuddenTimer(){
    if(suddenTimerHandle){ clearInterval(suddenTimerHandle); suddenTimerHandle = null; }
    suddenTimerDeadline = null;
    tttTimerEl.textContent = '';
  }

  function startSuddenTimerIfNeeded(t){
    if(!t.sudden || t.winner || t.seriesWinner){ clearSuddenTimer(); return; }
    if(t.turn !== myRole){ clearSuddenTimer(); return; }
    if(suddenTimerHandle) return;
    suddenTimerDeadline = Date.now() + SUDDEN_MOVE_SECONDS*1000;
    suddenTimerHandle = setInterval(() => {
      const remaining = Math.max(0, Math.ceil((suddenTimerDeadline - Date.now())/1000));
      tttTimerEl.textContent = `⚡ ${remaining}s pour jouer`;
      if(remaining <= 0){
        clearSuddenTimer();
        const cur = session.ttt || emptyTtt();
        if(!cur.winner && !cur.seriesWinner && cur.turn === myRole){
          patchTtt({ turn: myRole === 'a' ? 'b' : 'a', lastToast: `${myRole==='a'?session.nameA:session.nameB} a manqué de temps ⏱️` });
        }
      }
    }, 250);
  }

  function renderTtt(){
    if(!session) return;
    const t = session.ttt || emptyTtt();
    const n = t.size || 3;

    if(lastBuiltTttSize !== n){
      buildTttBoard(n);
      lastBuiltTttSize = n;
    }

    const inProgress = t.board.some(c => c);
    const seriesStarted = (t.seriesA||0) > 0 || (t.seriesB||0) > 0;

    tttSize3Btn.classList.toggle('active', n === 3);
    tttSize4Btn.classList.toggle('active', n === 4);
    tttSize5Btn.classList.toggle('active', n === 5);
    tttSize3Btn.disabled = inProgress || seriesStarted;
    tttSize4Btn.disabled = inProgress || seriesStarted;
    tttSize5Btn.disabled = inProgress || seriesStarted;

    const bestOf = t.bestOf || 3;
    tttBo3Btn.classList.toggle('active', bestOf === 3);
    tttBo5Btn.classList.toggle('active', bestOf === 5);
    tttBo3Btn.disabled = seriesStarted;
    tttBo5Btn.disabled = seriesStarted;

    tttNormalBtn.classList.toggle('active', !t.sudden);
    tttSuddenBtn.classList.toggle('active', !!t.sudden);
    tttNormalBtn.disabled = inProgress;
    tttSuddenBtn.disabled = inProgress;

    const target = seriesTarget(bestOf);
    tttSeriesEl.innerHTML = `Série (Bo${bestOf}), manche ${(t.seriesA||0)+(t.seriesB||0)+1} · il faut <strong>${target}</strong> victoire(s)`;

    tttScoreEl.innerHTML = `<strong>${session.nameA}</strong> (❌) ${t.seriesA||0}, ${t.seriesB||0} <strong>${session.nameB}</strong> (⭕) · ${t.scoreTie||0} égalité(s) au total`;

    tttStealRowEl.innerHTML = '';
    const chipA = document.createElement('div');
    chipA.className = 'ttt-steal-chip' + (myRole==='a' ? ' mine' : '');
    chipA.textContent = `${session.nameA} : ${t.stealsA||0} vol(s) 🔓`;
    tttStealRowEl.appendChild(chipA);
    const chipB = document.createElement('div');
    chipB.className = 'ttt-steal-chip' + (myRole==='b' ? ' mine' : '');
    chipB.textContent = `${session.nameB} : ${t.stealsB||0} vol(s) 🔓`;
    tttStealRowEl.appendChild(chipB);

    const myCharges = myRole === 'a' ? (t.stealsA||0) : (t.stealsB||0);
    if(!t.winner && !t.seriesWinner && myCharges > 0 && t.turn !== myRole){
      const stealBtn = document.createElement('button');
      stealBtn.className = 'ttt-steal-btn';
      stealBtn.textContent = `Voler ce tour (${myCharges} dispo)`;
      stealBtn.addEventListener('click', stealTurn);
      tttStealRowEl.appendChild(stealBtn);
    }

    tttToastEl.textContent = t.lastToast || '';

    const cells = tttBoardEl.querySelectorAll('.ttt-cell');
    cells.forEach((cell, i) => {
      const val = t.board[i];
      cell.textContent = val || '';
      cell.classList.toggle('filled', !!val);
      cell.classList.toggle('x', val === 'X');
      cell.classList.toggle('o', val === 'O');
      cell.classList.toggle('win', !!(t.line && t.line.includes(i)));
      const myTurn = !t.winner && !t.seriesWinner && t.turn === myRole && !val;
      cell.classList.toggle('disabled', !myTurn);
    });

    if(t.seriesWinner){
      clearSuddenTimer();
      const winnerName = t.seriesWinner === 'a' ? session.nameA : session.nameB;
      tttTurnEl.textContent = `${winnerName} remporte la série ${Math.max(t.seriesA,t.seriesB)} - ${Math.min(t.seriesA,t.seriesB)} 🏆`;
      if(!t.winnerChoiceDone){
        tttWinnerChoiceEl.style.display = 'block';
        tttWinnerChoiceLabelEl.textContent = myRole === t.seriesWinner
          ? `Bravo ! À toi de décider la suite :`
          : `${winnerName} a gagné la série et choisit la suite…`;
        tttPickThemeBtn.style.display = myRole === t.seriesWinner ? '' : 'none';
        tttPickHardBtn.style.display = myRole === t.seriesWinner ? '' : 'none';
        tttPickSoftBtn.style.display = myRole === t.seriesWinner ? '' : 'none';
      } else {
        tttWinnerChoiceEl.style.display = 'none';
      }
    } else if(t.winner === 'tie'){
      clearSuddenTimer();
      tttWinnerChoiceEl.style.display = 'none';
      tttTurnEl.textContent = "Match nul, personne ne gagne cette manche.";
    } else if(t.winner === 'X' || t.winner === 'O'){
      clearSuddenTimer();
      tttWinnerChoiceEl.style.display = 'none';
      const wname = t.winner === 'X' ? session.nameA : session.nameB;
      tttTurnEl.textContent = `${wname} gagne cette manche ! 🎉 (${(t.seriesA||0)} - ${(t.seriesB||0)})`;
    } else {
      tttWinnerChoiceEl.style.display = 'none';
      const turnName = t.turn === 'a' ? session.nameA : session.nameB;
      tttTurnEl.textContent = t.turn === myRole
        ? `À toi de jouer, ${turnName} !`
        : `Au tour de ${turnName}…`;
      startSuddenTimerIfNeeded(t);
      if(t.turn !== myRole || !t.sudden) clearSuddenTimer();
    }
  }

  (async function tryResume(){
    const l = local.get();
    if(l.code && l.role){
      try{
        const s = await loadSession(l.code);
        if(s){
          session = s;
          myRole = l.role;
          boot();
        }
      }catch(e){ /* fall back to setup screen */ }
    }
  })();
})();
</script>

</body>
</html>