(globalThis.TURBOPACK||(globalThis.TURBOPACK=[])).push(["object"==typeof document?document.currentScript:void 0,96256,e=>{"use strict";var t=e.i(43476),n=e.i(71645),o=e.i(22016);let i=`
  [data-navbar-bg],
  .site-footer,
  #center,
  .flow-section,
  #news,
  .mobile-news,
  .mobile-home,
  .mobile-about
`;function r(e){for(;e;){let t=getComputedStyle(e).backgroundColor.match(/[\d.]+/g);if(t){let[e,n,o,i=1]=t.map(Number);if(i>.5)return[e,n,o]}e=e.parentElement}return[255,255,255]}e.s(["default",0,function(){let[e,a]=(0,n.useState)(!1),[l,s]=(0,n.useState)(!1),[u,c]=(0,n.useState)(!1),[m,d]=(0,n.useState)(!1),[f,g]=(0,n.useState)(!1),[h,p]=(0,n.useState)("fr"),[b,w]=(0,n.useState)(!1),[v,S]=(0,n.useState)(!0),[y,C]=(0,n.useState)(!0),x=(0,n.useRef)(null);(0,n.useEffect)(()=>{function e(){w(window.scrollY>20)}return e(),window.addEventListener("scroll",e,{passive:!0}),()=>{window.removeEventListener("scroll",e)}},[]),(0,n.useEffect)(()=>{let e,t="",n=null,o=null;return!function a(){let l=x.current;if(l){let e,a,m=l.getBoundingClientRect(),d=.5*window.innerWidth,f=Math.min(m.bottom+1,window.innerHeight-1),g=function(e){if(window.matchMedia("(max-width: 1400px)").matches){let t=document.querySelector(".mobile-home");if(!t)return!1;let n=t.getBoundingClientRect();return n.top<=1&&n.bottom>e.offsetHeight}let t=document.querySelector(".scenes"),n=document.querySelector(".stage");if(!t||!n)return!1;let o=t.getBoundingClientRect(),i=.8*n.offsetHeight;return o.top<=1&&-o.top<i&&o.bottom>0}(l),h=document.querySelector("#center"),p=h?.getBoundingClientRect(),b=p&&p.top<=f&&p.bottom>f;if(g)e="transparent",a=!0;else if(b){let t=getComputedStyle(h).backgroundImage,n=Math.min(0,p.top-m.top);e=t&&"none"!==t?`
              ${t}
              0px ${n}px /
              100% ${Math.max(p.height,m.height)}px
              no-repeat
              #FFE0D4
            `.trim():"#FFE0D4",a=!1}else{var s,u,c;let t,n,o=(s=l,u=d,c=f,(n=(t=document.elementsFromPoint(u,c).filter(e=>!s.contains(e)&&e!==s)).map(e=>e.closest(i)).find(Boolean))?n.matches("#center")?[246,232,243]:n.matches(".flow-section")?function(e){let t=r(e),n=e.querySelector(".flow-section__color");if(!n)return t;let o=getComputedStyle(n),i=function(e){if(!e)return[255,255,255];let t=getComputedStyle(e).backgroundColor.match(/[\d.]+/g);return t?t.slice(0,3).map(Number):[255,255,255]}(n),a=Math.min(1,Math.max(0,parseFloat(o.opacity)||0));return t.map((e,t)=>Math.round(e*(1-a)+i[t]*a))}(n):n.matches("#news, .mobile-news")?r(n.querySelector(".news-sequence__stage")||n):r(n):window.innerWidth>1400&&t[0]?r(t[0]):r(document.body));e=`rgb(${o.join(", ")})`,a=function([e,t,n]){return(.299*e+.587*t+.114*n)/255<.5}(o)}e!==t&&(l.style.setProperty("--nav-bg",e),t=e),a!==n&&(n=a,C(a)),g!==o&&(o=g,S(g))}e=requestAnimationFrame(a)}(),()=>{cancelAnimationFrame(e),x.current?.style.removeProperty("--nav-bg")}},[]);let F=y?"#ffffff":"#5E2273";return(0,t.jsx)("nav",{ref:x,className:`
        main-nav
        ${b?"is-scrolled":""}
        ${v?"is-home":""}
        ${e?"menu-open":""}
      `,id:"main-nav","aria-label":"Navigation principale",style:{"--nav-fg-left":F,"--nav-fg-center":F,"--nav-fg-right":F},children:(0,t.jsx)(o.default,{className:"site-header__brand",href:"/","aria-label":"Fondation Ali Zaoua – Accueil",onClick:function(){a(!1),s(!1),c(!1),d(!1),g(!1)},children:(0,t.jsx)("img",{className:"site-header__logo",src:y?"/assets/icons/navbar/Logo_white.svg":"/assets/icons/navbar/logo_faz.svg",alt:"Logo de la Fondation Ali Zaoua",width:160,height:60})})})}])}]);