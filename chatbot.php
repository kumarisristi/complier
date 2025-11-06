<?php
/*
Plugin Name: Urban Cruise Slide-in Chatbot
Plugin URI:  https://example.com/
Description: Adds a slide-in chat widget (bottom-right) — simple rule-based demo. Single-file plugin you can drop into wp-content/plugins and activate.
Version:     1.0
Author:      Urban Cruise Dev
Author URI:  https://example.com/
License:     GPLv2 or later
Text Domain: uc-chat
*/

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

final class UC_Slidein_Chatbot {

	/** Plugin init */
	public function __construct() {
		add_action( 'wp_enqueue_scripts', [ $this, 'register_assets' ] );
		add_action( 'wp_footer', [ $this, 'print_widget_html' ], 999 ); // print in footer
	}

	/** Register an (empty) style and script handle so we can safely add inline CSS/JS */
	public function register_assets() {
		if ( is_admin() ) {
			return; // only front-end
		}

		// Register empty handles so wp_add_inline_style/script works portably
		wp_register_style( 'uc-chat-style', false );
		wp_enqueue_style( 'uc-chat-style' );

		wp_register_script( 'uc-chat-script', false, [], false, true );
		wp_enqueue_script( 'uc-chat-script' );

		// Inline CSS (from your snippet). If you wish to customize, change variables below.
		$css = "
:root{
  --uc-primary:#0d6efd;
  --uc-bg:#ffffff;
  --uc-text:#111827;
  --uc-muted:#6b7280;
  --uc-max-width:360px;
}
#uc-chat-widget{font-family: system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;}
#uc-chat-toggle{
  position:fixed; right:20px; bottom:40px; z-index:99999; width:56px; height:56px; border-radius:50%;
  background:var(--uc-primary); color:#fff; border:none; box-shadow:0 6px 18px rgba(13,110,253,0.28);
  display:flex; align-items:center; justify-content:center; cursor:pointer;
}
#uc-chat-toggle:focus{outline:3px solid rgba(13,110,253,0.18)}
#uc-chat-panel{
  position:fixed; right:20px; bottom:110px; z-index:99999; width:var(--uc-max-width); max-height:72vh;
  background:var(--uc-bg); border-radius:12px; box-shadow:0 12px 40px rgba(2,6,23,0.3);
  transform:translateY(20px) translateX(20px) scale(0.98); opacity:0; pointer-events:none; transition:all 220ms ease;
  display:flex; flex-direction:column; overflow:hidden;
}
#uc-chat-panel.open{transform:none; opacity:1; pointer-events:auto}
#uc-chat-header{display:flex; align-items:center; justify-content:space-between; padding:12px 14px; border-bottom:1px solid #eee}
.uc-chat-title{font-weight:600; color:var(--uc-text)}
#uc-chat-close{background:transparent; border:none; font-size:18px; cursor:pointer}
#uc-chat-body{padding:12px; overflow:auto; flex:1; display:flex; flex-direction:column; gap:10px}
.uc-msg{max-width:78%; padding:10px 12px; border-radius:10px; line-height:1.3}
.uc-msg.user{align-self:flex-end; background:var(--uc-primary); color:#fff; border-bottom-right-radius:4px}
.uc-msg.bot{align-self:flex-start; background:#f3f4f6; color:var(--uc-text)}
.uc-msg .meta{display:block; font-size:11px; color:var(--uc-muted); margin-top:6px}
#uc-chat-form{display:flex; gap:8px; padding:12px; border-top:1px solid #eee}
#uc-chat-input{flex:1; padding:10px 12px; border-radius:999px; border:1px solid #e6e6e6}
#uc-chat-input:focus{outline:2px solid rgba(13,110,253,0.12)}
#uc-chat-send{background:var(--uc-primary); color:#fff; border:none; padding:10px 14px; border-radius:999px; cursor:pointer}
#uc-chat-footer{font-size:11px; padding:8px 12px; color:var(--uc-muted); border-top:1px solid #fafafa}
@media (max-width:640px){
  #uc-chat-panel{left:10px; right:10px; bottom:34px; width:auto; max-height:78vh}
  #uc-chat-toggle{right:14px; bottom:34px}
}
";
		wp_add_inline_style( 'uc-chat-style', $css );

		// Inline JS (from your snippet)
		$js = "(function(){\n" .
		"  if ( typeof window === 'undefined' ) return;\n" .
		"  const toggle = document.getElementById('uc-chat-toggle');\n" .
		"  const panel = document.getElementById('uc-chat-panel');\n" .
		"  const closeBtn = document.getElementById('uc-chat-close');\n" .
		"  const form = document.getElementById('uc-chat-form');\n" .
		"  const input = document.getElementById('uc-chat-input');\n" .
		"  const body = document.getElementById('uc-chat-body');\n" .
		"  let lastFocused;\n" .
		"  function openChat(){ lastFocused = document.activeElement; panel.classList.add('open'); panel.setAttribute('aria-hidden','false'); input.focus(); }\n" .
		"  function closeChat(){ panel.classList.remove('open'); panel.setAttribute('aria-hidden','true'); if(lastFocused && lastFocused.focus) lastFocused.focus(); }\n" .
		"  toggle && toggle.addEventListener('click', ()=>{ if(panel.classList.contains('open')) closeChat(); else openChat(); });\n" .
		"  closeBtn && closeBtn.addEventListener('click', closeChat);\n" .
		"  document.addEventListener('keydown',(e)=>{ if(e.key==='Escape') closeChat(); });\n" .
		"  function appendBotMessage(text){ const el=document.createElement('div'); el.className='uc-msg bot'; el.innerHTML=text; body.appendChild(el); body.scrollTop = body.scrollHeight; }\n" .
		"  function appendUserMessage(text){ const el=document.createElement('div'); el.className='uc-msg user'; el.textContent=text; body.appendChild(el); body.scrollTop = body.scrollHeight; }\n" .
		"  function getBotReply(userText){ const t=userText.trim().toLowerCase(); if(!t) return 'Kuch likhiye — main help karunga.'; if(t.includes('hello')||t.includes('hi')||t.includes('namaste')) return 'Namaste! Kaise madad kar sakta hoon? Aapko car, bus ya tempo traveller chahiye?'; if(t.includes('rent')||t.includes('hire')||t.includes('book')||t.includes('booking')) return 'Aap ka location aur date bataiye — main availability check karke bata dunga.'; if(t.includes('tempo')||t.includes('tempo traveller')) return 'Tempo Traveller rental ke liye humare paas multiple options hain. Kitne log chaleinge?'; if(t.includes('thanks')||t.includes('thank')) return 'Aapka swagat hai! Agar kuch aur chahiye to bataiye.'; return 'Main aapko yeh bata sakta hoon: booking, rates, vehicles. Ya phir \"agent\" likhiye real agent se baat karne ke liye.'; }\n" .
		"  form && form.addEventListener('submit', function(e){ e.preventDefault(); const text = input.value.trim(); if(!text) return; appendUserMessage(text); input.value=''; const typing = document.createElement('div'); typing.className='uc-msg bot'; typing.id='uc-typing'; typing.textContent='Typing...'; body.appendChild(typing); body.scrollTop = body.scrollHeight; setTimeout(()=>{ const reply = getBotReply(text); const typingEl = document.getElementById('uc-typing'); if(typingEl) typingEl.remove(); appendBotMessage(reply); }, 700); });\n" .
		"  document.addEventListener('click', (e)=>{ if(!panel.classList.contains('open')) return; const withinPanel = panel.contains(e.target) || toggle.contains(e.target); if(!withinPanel) closeChat(); });\n" .
		"  try{ const hist = sessionStorage.getItem('uc_chat_hist'); if(!hist) { appendBotMessage('Namaste! Main Urban Cruise chatbot hoon. Aap kaise madad chahiye?'); } else { JSON.parse(hist).forEach(item=>{ if(item.type==='user') appendUserMessage(item.text); else appendBotMessage(item.text); }); } } catch(e){ appendBotMessage('Namaste! Main Urban Cruise chatbot hoon. Aap kaise madad chahiye?'); }\n" .
		"  const observer = new MutationObserver(()=>{ const nodes = Array.from(body.children).map(n=>({type: n.classList.contains('user')? 'user':'bot', text: n.textContent})); sessionStorage.setItem('uc_chat_hist', JSON.stringify(nodes.slice(-30))); }); observer.observe(body, {childList:true, subtree:false});\n" .
		"})();\n";
		wp_add_inline_script( 'uc-chat-script', $js );
	}

	/** Print the widget HTML in footer */
	public function print_widget_html() {
		if ( is_admin() ) {
			return;
		}
		// Use nowdoc for raw HTML. Escape nothing here because markup is fixed.
		echo <<<'HTML'
<div id="uc-chat-widget" aria-hidden="true">
  <button id="uc-chat-toggle" aria-label="Open chat">
    <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true"><path d="M12 3C7 3 3 6.58 3 11c0 1.86.77 3.57 2.12 4.86L5 21l5.28-1.4C11.08 19.8 11.54 19.83 12 19.83c5 0 9-3.58 9-8.83S17 3 12 3z"></path></svg>
  </button>

  <aside id="uc-chat-panel" role="dialog" aria-modal="false" aria-label="Chat with us">
    <header id="uc-chat-header">
      <div class="uc-chat-title">CodeCompiler Support</div>
      <button id="uc-chat-close" aria-label="Close chat">✕</button>
    </header>

    <div id="uc-chat-body" role="log" aria-live="polite"></div>

    <form id="uc-chat-form" autocomplete="off">
      <input id="uc-chat-input" name="message" type="text" placeholder="Type your message..." aria-label="Message" required />
      <button id="uc-chat-send" type="submit" aria-label="Send">Send</button>
    </form>

    <footer id="uc-chat-footer">Powered by Urban Cruise — demo bot</footer>
  </aside>
</div>
HTML;
	}
}

new UC_Slidein_Chatbot();
