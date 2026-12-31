{{-- O que o site e o painel têm em comum no <head>. O tema é escolhido antes do CSS, para a página não piscar. --}}
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<meta name="theme-color" content="#162a47">
<link rel="icon" href="{{ asset('icone.svg') }}" type="image/svg+xml">
<script nonce="{{ Vite::cspNonce() }}">(()=>{let t;try{t=localStorage.getItem('tema')}catch{}t=t||(matchMedia('(prefers-color-scheme:dark)').matches?'escuro':'claro');document.documentElement.dataset.tema=t;if(t==='escuro')document.querySelector('meta[name=theme-color]').content='#0f1a2b'})()</script>
