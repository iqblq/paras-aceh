<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'SI-PANTAS' }}</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
    @livewireStyles
</head>
@php
    $latarLogin     = \App\Models\PengaturanApp::get('latar_login', 'jaringan-partikel');
    $latarLoginMode = \App\Models\PengaturanApp::get('latar_login_mode', 'dark');
    $latarCuacaMode = \App\Models\PengaturanApp::get('latar_cuaca_mode', 'cerah');
    $latarJamMode   = \App\Models\PengaturanApp::get('latar_jam_mode', 'auto');
    $latarTampilJam = \App\Models\PengaturanApp::get('latar_tampil_jam', '1') === '1';
    $bodyBg         = $latarLogin === 'cuaca'
                        ? '#050a14'
                        : ($latarLoginMode === 'light' ? '#f0f4ff' : '#06091a');
@endphp
<body class="min-h-screen overflow-x-hidden flex items-center justify-center p-5"
      style="background-color: {{ $bodyBg }};">

    @persist('auth-bg')
    <div id="auth-bg-host">
    {{-- ── Latar: Jaringan Partikel ───────────────────────────────── --}}
    @if ($latarLogin === 'jaringan-partikel')
        <canvas id="bg-canvas" class="fixed inset-0 w-full h-full pointer-events-none" style="z-index:0;" aria-hidden="true"></canvas>
        <script>
        (function () {
            const MODE   = '{{ $latarLoginMode }}';
            const canvas = document.getElementById('bg-canvas');
            const ctx    = canvas.getContext('2d');
            const COUNT  = 55;
            const DIST   = 140;
            let W, H, pts = [];

            const DARK  = { dot: [147,197,253], line: [96,165,250],  bg: '#06091a', lineA: 0.22, dotM: 1.0 };
            const LIGHT = { dot: [29, 78, 216], line: [59,130,246], bg: '#f0f4ff', lineA: 0.50, dotM: 2.2 };

            let useDark;
            if      (MODE === 'dark')  useDark = true;
            else if (MODE === 'light') useDark = false;
            else                       useDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

            function applyBg() {
                document.body.style.backgroundColor = useDark ? DARK.bg : LIGHT.bg;
            }

            if (MODE === 'auto') {
                window.matchMedia('(prefers-color-scheme: dark)')
                    .addEventListener('change', e => { useDark = e.matches; applyBg(); });
            }

            function resize() {
                W = canvas.width  = window.innerWidth;
                H = canvas.height = window.innerHeight;
            }

            function Dot() {
                this.x  = Math.random() * W;
                this.y  = Math.random() * H;
                this.vx = (Math.random() - 0.5) * 0.45;
                this.vy = (Math.random() - 0.5) * 0.45;
                this.r  = Math.random() * 1.6 + 0.8;
                this.a  = Math.random() * 0.45 + 0.2;
            }

            Dot.prototype.step = function () {
                this.x += this.vx;
                this.y += this.vy;
                if (this.x < 0 || this.x > W) this.vx *= -1;
                if (this.y < 0 || this.y > H) this.vy *= -1;
            };

            function init() {
                resize();
                pts = Array.from({ length: COUNT }, () => new Dot());
            }

            function frame() {
                const c = useDark ? DARK : LIGHT;
                ctx.clearRect(0, 0, W, H);

                for (let i = 0; i < pts.length; i++) {
                    for (let j = i + 1; j < pts.length; j++) {
                        const dx   = pts[i].x - pts[j].x;
                        const dy   = pts[i].y - pts[j].y;
                        const dist = Math.sqrt(dx * dx + dy * dy);
                        if (dist < DIST) {
                            const a = (1 - dist / DIST) * c.lineA;
                            ctx.beginPath();
                            ctx.strokeStyle = `rgba(${c.line[0]},${c.line[1]},${c.line[2]},${a})`;
                            ctx.lineWidth   = 0.7;
                            ctx.moveTo(pts[i].x, pts[i].y);
                            ctx.lineTo(pts[j].x, pts[j].y);
                            ctx.stroke();
                        }
                    }
                }

                pts.forEach(p => {
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                    ctx.fillStyle = `rgba(${c.dot[0]},${c.dot[1]},${c.dot[2]},${Math.min(p.a * c.dotM, 1)})`;
                    ctx.fill();
                    p.step();
                });

                requestAnimationFrame(frame);
            }

            window.addEventListener('resize', resize);
            applyBg();
            init();
            frame();
        })();
        </script>

    @elseif ($latarLogin === 'gelombang')
        <canvas id="bg-canvas" class="fixed inset-0 w-full h-full pointer-events-none" style="z-index:0;" aria-hidden="true"></canvas>
        <script>
        (function () {
            const MODE   = '{{ $latarLoginMode }}';
            const canvas = document.getElementById('bg-canvas');
            const ctx    = canvas.getContext('2d');

            const DARK  = { wave: [59,130,246],  bg: '#06091a', aScale: 1.0 };
            const LIGHT = { wave: [29, 78, 216],  bg: '#f0f4ff', aScale: 1.8 };

            let useDark;
            if      (MODE === 'dark')  useDark = true;
            else if (MODE === 'light') useDark = false;
            else                       useDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

            function applyBg() {
                document.body.style.backgroundColor = useDark ? DARK.bg : LIGHT.bg;
            }

            if (MODE === 'auto') {
                window.matchMedia('(prefers-color-scheme: dark)')
                    .addEventListener('change', e => { useDark = e.matches; applyBg(); });
            }

            let W, H;
            function resize() {
                W = canvas.width  = window.innerWidth;
                H = canvas.height = window.innerHeight;
            }

            const waves = [
                { amp: 0.07, freq: 1.2, phase: 0,   speed: 0.006, yOff: 0.42, a: 0.13 },
                { amp: 0.05, freq: 2.3, phase: 1.5, speed: 0.009, yOff: 0.55, a: 0.10 },
                { amp: 0.09, freq: 0.8, phase: 2.8, speed: 0.004, yOff: 0.63, a: 0.14 },
                { amp: 0.04, freq: 3.8, phase: 0.5, speed: 0.014, yOff: 0.48, a: 0.07 },
                { amp: 0.11, freq: 0.6, phase: 1.1, speed: 0.003, yOff: 0.72, a: 0.16 },
            ];

            function frame() {
                const c = useDark ? DARK : LIGHT;
                ctx.clearRect(0, 0, W, H);
                waves.forEach(w => {
                    w.phase += w.speed;
                    ctx.beginPath();
                    ctx.moveTo(0, H);
                    for (let x = 0; x <= W; x += 4) {
                        ctx.lineTo(x, H * w.yOff + Math.sin(x * w.freq * 2 * Math.PI / W + w.phase) * H * w.amp);
                    }
                    ctx.lineTo(W, H);
                    ctx.closePath();
                    ctx.fillStyle = `rgba(${c.wave[0]},${c.wave[1]},${c.wave[2]},${w.a * c.aScale})`;
                    ctx.fill();
                });
                requestAnimationFrame(frame);
            }

            window.addEventListener('resize', resize);
            applyBg();
            resize();
            frame();
        })();
        </script>

    @elseif ($latarLogin === 'geometri')
        <canvas id="bg-canvas" class="fixed inset-0 w-full h-full pointer-events-none" style="z-index:0;" aria-hidden="true"></canvas>
        <script>
        (function () {
            const MODE   = '{{ $latarLoginMode }}';
            const canvas = document.getElementById('bg-canvas');
            const ctx    = canvas.getContext('2d');

            const DARK  = { shape: [59,130,246], bg: '#06091a', aScale: 1.0 };
            const LIGHT = { shape: [29, 78,216], bg: '#f0f4ff', aScale: 1.8 };

            let useDark;
            if      (MODE === 'dark')  useDark = true;
            else if (MODE === 'light') useDark = false;
            else                       useDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

            function applyBg() {
                document.body.style.backgroundColor = useDark ? DARK.bg : LIGHT.bg;
            }

            if (MODE === 'auto') {
                window.matchMedia('(prefers-color-scheme: dark)')
                    .addEventListener('change', e => { useDark = e.matches; applyBg(); });
            }

            let W, H, shapes = [];

            function resize() {
                W = canvas.width  = window.innerWidth;
                H = canvas.height = window.innerHeight;
            }

            function makeShape() {
                return {
                    x:        Math.random() * W,
                    y:        Math.random() * H,
                    vx:       (Math.random() - 0.5) * 0.4,
                    vy:       (Math.random() - 0.5) * 0.4,
                    size:     Math.random() * 60 + 20,
                    angle:    Math.random() * Math.PI * 2,
                    rotSpeed: (Math.random() - 0.5) * 0.004,
                    sides:    [3,3,4,5,6][Math.floor(Math.random() * 5)],
                    opacity:  Math.random() * 0.28 + 0.14,
                };
            }

            function polygon(x, y, r, sides, angle) {
                ctx.beginPath();
                for (let i = 0; i < sides; i++) {
                    const a = angle + i * (Math.PI * 2 / sides) - Math.PI / 2;
                    ctx.lineTo(x + r * Math.cos(a), y + r * Math.sin(a));
                }
                ctx.closePath();
            }

            function init() {
                resize();
                shapes = Array.from({ length: 22 }, makeShape);
            }

            function frame() {
                const c = useDark ? DARK : LIGHT;
                ctx.clearRect(0, 0, W, H);
                shapes.forEach(s => {
                    s.angle += s.rotSpeed;
                    s.x += s.vx; s.y += s.vy;
                    const pad = s.size;
                    if (s.x < -pad) s.x = W + pad; else if (s.x > W + pad) s.x = -pad;
                    if (s.y < -pad) s.y = H + pad; else if (s.y > H + pad) s.y = -pad;
                    polygon(s.x, s.y, s.size, s.sides, s.angle);
                    const sa = s.opacity * c.aScale;
                    ctx.fillStyle   = `rgba(${c.shape[0]},${c.shape[1]},${c.shape[2]},${sa * 0.18})`;
                    ctx.fill();
                    ctx.strokeStyle = `rgba(${c.shape[0]},${c.shape[1]},${c.shape[2]},${sa})`;
                    ctx.lineWidth   = 1.1;
                    ctx.stroke();
                });
                requestAnimationFrame(frame);
            }

            window.addEventListener('resize', resize);
            applyBg();
            init();
            frame();
        })();
        </script>

    @elseif ($latarLogin === 'cuaca')
        <canvas id="bg-canvas" class="fixed inset-0 w-full h-full pointer-events-none" style="z-index:0;" aria-hidden="true"></canvas>

        {{-- ── Clock DOM ───────────────────────────────────────────── --}}
        @if ($latarTampilJam)
        <div id="lp-clock"
             class="fixed top-5 right-6 z-20 pointer-events-none select-none
                    font-mono font-bold text-white tabular-nums"
             style="font-size:clamp(1.6rem,2.8vw,2.4rem);letter-spacing:0.12em;
                    text-shadow:0 0 12px rgba(0,0,0,1),0 0 24px rgba(0,0,0,0.9),
                    2px 2px 6px rgba(0,0,0,0.95),-1px -1px 4px rgba(0,0,0,0.9);"></div>
        @endif

        <script>
        (function () {
            const CUACA_MODE = '{{ $latarCuacaMode }}';
            const JAM_MODE   = '{{ $latarJamMode }}';
            const TAMPIL_JAM = {{ $latarTampilJam ? 'true' : 'false' }};
            const WIND       = 0.18;

            const canvas = document.getElementById('bg-canvas');
            const ctx    = canvas.getContext('2d');

            let isRainy = CUACA_MODE === 'hujan';
            if (CUACA_MODE === 'auto' && navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(async pos => {
                    try {
                        const r = await fetch('https://api.open-meteo.com/v1/forecast?latitude='
                            + pos.coords.latitude + '&longitude=' + pos.coords.longitude + '&current=weathercode');
                        const d = await r.json();
                        isRainy = d.current.weathercode >= 51;
                    } catch(e) {}
                }, () => {});
            }

            const SKY = [
                {h:0, t:[8,8,32],      b:[15,15,60]   }, {h:5, t:[50,25,85],    b:[120,55,85]  },
                {h:6, t:[120,75,155],  b:[255,150,75] }, {h:7, t:[200,140,60],  b:[255,210,100]},
                {h:9, t:[65,140,220],  b:[195,220,255]}, {h:12,t:[30,110,215],  b:[140,195,255]},
                {h:16,t:[45,120,215],  b:[155,205,255]}, {h:18,t:[205,115,55],  b:[255,175,75] },
                {h:19,t:[165,70,50],   b:[205,95,70]  }, {h:20,t:[55,25,95],    b:[115,40,95]  },
                {h:21,t:[20,12,60],    b:[40,22,80]   }, {h:24,t:[8,8,32],      b:[15,15,60]   },
            ];
            function getSky(h) {
                let p=SKY[0],n=SKY[SKY.length-1];
                for(let i=0;i<SKY.length-1;i++){if(h>=SKY[i].h&&h<SKY[i+1].h){p=SKY[i];n=SKY[i+1];break;}}
                const t=(h-p.h)/(n.h-p.h),li=(a,b)=>Math.round(a+(b-a)*t);
                return {top:p.t.map((v,i)=>li(v,n.t[i])),bot:p.b.map((v,i)=>li(v,n.b[i]))};
            }
            function nightFactor(h){
                if(h>=8&&h<=17)return 0;if(h<5||h>=21)return 1;
                if(h<8)return 1-(h-5)/3; return (h-17)/4;
            }

            const STARS = Array.from({length:100},()=>({
                x:Math.random(), y:Math.random()*0.65,
                r:Math.random()*1.0+0.25, tw:Math.random()*Math.PI*2, ts:Math.random()*0.01+0.003
            }));

            let W,H,HORIZON,buildings=[],clouds=[],drops=[],lAlpha=0,lNext=360;

            function buildCity() {
                buildings=[];
                let bx=-W*0.01;
                while(bx<W*1.02){
                    // Bangunan lebih ramping & rapat — silhouette kota dari kejauhan
                    const bw=W*(0.006+Math.random()*0.014);
                    const rng=Math.random();
                    const bh=rng<0.45?H*(0.018+Math.random()*0.028)   // rendah
                            :rng<0.82?H*(0.040+Math.random()*0.060)   // sedang
                            :         H*(0.090+Math.random()*0.075);  // tinggi (jarang)
                    const by=HORIZON-bh;
                    const b={x:bx,y:by,w:bw,h:bh,colorType:Math.floor(Math.random()*4),wins:[]};
                    const cols=Math.max(1,Math.round(bw/(W*0.003)));
                    const rows=Math.max(1,Math.round(bh/(H*0.035)));
                    for(let c=0;c<cols;c++) for(let r=0;r<rows;r++){
                        if(Math.random()>0.42) b.wins.push({
                            x:bx+(c+0.20)*(bw/cols), y:by+(r+0.20)*(bh/rows)+H*0.004,
                            ww:bw/cols*0.52, wh:bh/rows*0.36, lit:Math.random()>0.38
                        });
                    }
                    buildings.push(b);
                    bx+=bw*(0.50+Math.random()*0.50); // rapat
                }
            }

            function buildClouds() {
                clouds=Array.from({length:10},()=>({
                    x:Math.random()*W*1.2-W*0.1,
                    fy:0.06+Math.random()*0.26,
                    fw:0.08+Math.random()*0.12,
                    fh:0.30+Math.random()*0.24,
                    speed:0.08+Math.random()*0.15,
                    baseOp:0.52+Math.random()*0.36,
                }));
            }

            function drawClouds(h,rain) {
                const dayF=Math.max(0,1-nightFactor(h));
                const opScale=dayF*(1-rain*0.45);
                if(opScale<0.04) return;
                const cr=rain>0.35?148:255, cg=rain>0.35?158:255, cb=rain>0.35?175:255;
                clouds.forEach(c=>{
                    c.x+=c.speed;
                    const cw=c.fw*W;
                    if(c.x>W+cw) c.x=-cw;
                    const cy=c.fy*HORIZON;
                    if(cy>HORIZON-H*0.06) return;
                    const ch=cw*c.fh, op=c.baseOp*opScale;
                    if(op<0.04) return;
                    // Awan fluffy: dasar lebar + benjolan berlapis
                    ctx.fillStyle=`rgba(${cr},${cg},${cb},${op})`;
                    ctx.beginPath();ctx.ellipse(c.x,cy+ch*0.22,cw*0.50,ch*0.30,0,0,Math.PI*2);ctx.fill();
                    ctx.beginPath();ctx.ellipse(c.x,cy,cw*0.38,ch*0.50,0,0,Math.PI*2);ctx.fill();
                    ctx.beginPath();ctx.ellipse(c.x-cw*0.28,cy+ch*0.10,cw*0.26,ch*0.38,0,0,Math.PI*2);ctx.fill();
                    ctx.beginPath();ctx.ellipse(c.x+cw*0.28,cy+ch*0.10,cw*0.28,ch*0.38,0,0,Math.PI*2);ctx.fill();
                    ctx.beginPath();ctx.ellipse(c.x-cw*0.14,cy-ch*0.12,cw*0.20,ch*0.28,0,0,Math.PI*2);ctx.fill();
                    ctx.beginPath();ctx.ellipse(c.x+cw*0.15,cy-ch*0.15,cw*0.22,ch*0.30,0,0,Math.PI*2);ctx.fill();
                    // Bayangan bawah untuk kesan volume
                    ctx.fillStyle=`rgba(${Math.round(cr*0.78)},${Math.round(cg*0.78)},${Math.round(cb*0.80)},${op*0.50})`;
                    ctx.beginPath();ctx.ellipse(c.x,cy+ch*0.30,cw*0.46,ch*0.18,0,0,Math.PI*2);ctx.fill();
                });
            }

            function drawCity(nf,rain) {
                const dayF=1-nf;
                const darkBase=Math.round(8+dayF*30);

                // Tiap gedung punya warna berbeda (kaca, beton, baja, beige)
                buildings.forEach(b=>{
                    const bright=Math.round(darkBase+dayF*84);
                    let r,g,bv;
                    switch(b.colorType){
                        case 0: r=bright-14;g=bright+6; bv=bright+40;break; // kaca biru
                        case 1: r=bright+15;g=bright+11;bv=bright+5; break; // beton hangat
                        case 2: r=bright-5; g=bright+2; bv=bright+22;break; // baja abu-biru
                        default:r=bright+25;g=bright+17;bv=bright-2; break; // krem/beige
                    }
                    ctx.fillStyle=`rgb(${Math.max(0,Math.min(255,r))},${Math.max(0,Math.min(255,g))},${Math.max(0,Math.min(255,bv))})`;
                    ctx.fillRect(b.x,b.y,b.w,H-b.y);
                });

                // Jendela malam: lampu kuning hangat
                if(nf>0.18){
                    buildings.forEach(b=>b.wins.forEach(w=>{
                        if(!w.lit)return;
                        const wa=Math.min(1,(nf-0.18)/0.82*0.88*(1-rain*0.5));
                        if(wa<0.02)return;
                        ctx.fillStyle=`rgba(255,238,160,${wa})`;
                        ctx.fillRect(w.x,w.y,w.ww,w.wh);
                    }));
                }
                // Jendela siang: refleksi kaca langit biru
                if(dayF>0.18){
                    const glassA=dayF*0.44*(1-rain*0.65);
                    if(glassA>0.02) buildings.forEach(b=>b.wins.forEach(w=>{
                        if(!w.lit)return;
                        const rc=Math.round(115+dayF*75);
                        ctx.fillStyle=`rgba(${rc},${rc+28},${rc+72},${glassA})`;
                        ctx.fillRect(w.x,w.y,w.ww,w.wh);
                    }));
                }

                // Glow kota malam di horizon
                if(nf>0.25){
                    const glow=ctx.createLinearGradient(0,HORIZON-H*0.06,0,HORIZON+H*0.02);
                    glow.addColorStop(0,`rgba(255,200,100,${nf*0.14*(1-rain*0.5)})`);
                    glow.addColorStop(1,'rgba(255,150,50,0)');
                    ctx.fillStyle=glow;ctx.fillRect(0,HORIZON-H*0.06,W,H*0.08);
                }
                const gBase=Math.round(darkBase);
                ctx.fillStyle=`rgb(${gBase},${gBase+3},${gBase+15})`;
                ctx.fillRect(0,HORIZON,W,H-HORIZON);
            }

            function drawMoon(h,nf,rain) {
                if(nf<0.1||rain>0.85) return;
                let prog;
                // Bulan terbit dari KIRI (timur) saat matahari terbenam di kanan (barat)
                if(h>=18) prog=(h-18)/12;
                else if(h<6) prog=(h+6)/12;
                else return;
                const mx=W*(0.08+prog*0.84);          // kiri → kanan
                const my=HORIZON-H*0.04-Math.sin(prog*Math.PI)*H*0.68;
                if(my<H*0.02||my>HORIZON-H*0.04) return;
                const mR=Math.min(W,H)*0.042;
                const alpha=Math.min(1,nf)*(1-rain*0.7);
                const mg=ctx.createRadialGradient(mx,my,mR*0.4,mx,my,mR*3);
                mg.addColorStop(0,`rgba(240,240,200,${alpha*0.22})`);
                mg.addColorStop(1,'rgba(240,240,200,0)');
                ctx.beginPath();ctx.arc(mx,my,mR*3,0,Math.PI*2);ctx.fillStyle=mg;ctx.fill();
                ctx.save();
                ctx.beginPath();ctx.arc(mx,my,mR,0,Math.PI*2);ctx.clip();
                ctx.fillStyle=`rgba(255,252,225,${alpha*0.95})`;ctx.fill();
                const sky=getSky(h),mid=sky.top.map((v,i)=>Math.round((v+sky.bot[i])/2));
                ctx.beginPath();ctx.arc(mx+mR*0.52,my-mR*0.05,mR*0.88,0,Math.PI*2);
                ctx.fillStyle=`rgb(${mid[0]},${mid[1]},${mid[2]})`;ctx.fill();
                ctx.restore();
            }

            function resize() {
                W=canvas.width=window.innerWidth;
                H=canvas.height=window.innerHeight;
                HORIZON=H*0.82;  // kota di bawah, langit mengisi 82%
                buildCity();
                buildClouds();
                drops=Array.from({length:200},()=>({x:Math.random()*W,y:Math.random()*H,sp:Math.random()*7+5,ln:Math.random()*16+10}));
            }

            if(TAMPIL_JAM){
                const el=document.getElementById('lp-clock');
                function tickClock(){const n=new Date();if(el)el.textContent=String(n.getHours()).padStart(2,'0')+':'+String(n.getMinutes()).padStart(2,'0');}
                tickClock(); setInterval(tickClock,1000);
            }

            function frame() {
                const now=new Date();
                const h=JAM_MODE==='auto'?now.getHours()+now.getMinutes()/60:parseFloat(JAM_MODE);
                const sky=getSky(h),nf=nightFactor(h),rain=isRainy?1:0;
                const gr=[45,52,68];
                function mixC(c){return c.map((v,i)=>Math.round(v*(1-rain*0.60)+gr[i]*rain*0.60));}
                const top=mixC(sky.top),bot=mixC(sky.bot);

                const grd=ctx.createLinearGradient(0,0,0,H);
                grd.addColorStop(0,`rgb(${top[0]},${top[1]},${top[2]})`);
                grd.addColorStop(1,`rgb(${bot[0]},${bot[1]},${bot[2]})`);
                ctx.fillStyle=grd; ctx.fillRect(0,0,W,H);

                // Bintang (malam)
                if(nf>0.05&&!isRainy){
                    STARS.forEach(s=>{s.tw+=s.ts;const a=nf*(0.45+0.3*Math.sin(s.tw));
                    ctx.beginPath();ctx.arc(s.x*W,s.y*HORIZON*0.90,s.r,0,Math.PI*2);ctx.fillStyle=`rgba(255,255,255,${a})`;ctx.fill();});
                }

                // Bulan (malam, dari kiri ke kanan)
                drawMoon(h,nf,rain);

                // Matahari (siang)
                if(rain<0.4&&h>=5.5&&h<=18.5){
                    const t=(h-5.5)/13;
                    const sx=W*(0.07+t*0.86);
                    const sy=HORIZON-H*0.04-Math.sin(t*Math.PI)*H*0.72;
                    if(sy>H*0.04&&sy<HORIZON-H*0.03){
                        const sunR=Math.min(W,H)*0.19;
                        const sg=ctx.createRadialGradient(sx,sy,0,sx,sy,sunR);
                        const sa=1-rain*2;
                        sg.addColorStop(0,`rgba(255,248,180,${0.82*sa})`);sg.addColorStop(0.15,`rgba(255,230,100,${0.42*sa})`);
                        sg.addColorStop(0.40,`rgba(255,200,60,${0.18*sa})`);sg.addColorStop(1,'rgba(255,160,40,0)');
                        ctx.beginPath();ctx.arc(sx,sy,sunR,0,Math.PI*2);ctx.fillStyle=sg;ctx.fill();
                        ctx.beginPath();ctx.arc(sx,sy,sunR*0.12,0,Math.PI*2);ctx.fillStyle=`rgba(255,255,230,${0.95*sa})`;ctx.fill();
                    }
                }

                // Awan (siang & sore)
                drawClouds(h,rain);

                // Kota (di depan langit, di belakang hujan)
                drawCity(nf,rain);

                // Hujan
                if(isRainy){
                    ctx.strokeStyle='rgba(190,215,250,0.55)';ctx.lineWidth=0.8;ctx.beginPath();
                    drops.forEach(r=>{r.y+=r.sp;r.x+=WIND*r.sp;if(r.y>H+r.ln){r.y=-r.ln;r.x=Math.random()*W;}
                    ctx.moveTo(r.x,r.y);ctx.lineTo(r.x-WIND*r.ln,r.y-r.ln);});
                    ctx.stroke();
                    lNext--;if(lNext<=0){lAlpha=0.45;lNext=Math.floor(Math.random()*500+300);}
                    if(lAlpha>0){ctx.fillStyle=`rgba(220,235,255,${lAlpha})`;ctx.fillRect(0,0,W,H);lAlpha=Math.max(0,lAlpha-0.04);}
                }

                requestAnimationFrame(frame);
            }

            window.addEventListener('resize', resize);
            resize();
            frame();
        })();
        </script>
    @endif
    </div>
    @endpersist

    @php
        $loginSlides = \App\Models\AuthSlide::where('is_active', true)->orderBy('urutan')->get();
        $slideCount  = $loginSlides->count();
    @endphp

    {{-- ── Card utama ────────────────────────────────────────────── --}}
    <div class="relative z-10 w-full max-w-4xl flex rounded-2xl shadow-2xl overflow-hidden lg:h-[704px]"
         style="box-shadow: 0 25px 60px rgba(0,0,0,0.6), 0 0 0 1px rgba(255,255,255,0.06); zoom: 0.9;">

        {{-- ── PANEL KIRI: Logo + Form ──────────────────────────── --}}
        <div class="w-full lg:w-[430px] lg:shrink-0 flex flex-col bg-white p-7 lg:p-9 overflow-y-auto min-h-0 auth-scroll">

            {{-- Logo animasi --}}
            <div class="text-center mb-7">
                <div class="relative inline-block mb-4">
                    {{-- Icon box --}}
                    <div class="relative w-14 h-14 rounded-[18px] flex items-center justify-center overflow-hidden"
                         style="background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 60%, #1e3a8a 100%);">

                        @php
                            $logoMap     = \App\Models\LogoPeta::untukLoginPage()?->gambar ?? 'aceh-map.png';
                            $animasiLogo = \App\Models\PengaturanApp::get('animasi_logo', 'radar');
                        @endphp
                        <img src="{{ asset('images/' . $logoMap) }}"
                             class="absolute inset-0 w-full h-full object-contain p-2 pointer-events-none select-none"
                             style="opacity: 0.28; -webkit-user-drag: none; user-drag: none;"
                             draggable="false"
                             alt="">

                        @if ($animasiLogo === 'radar')
                            <svg class="relative w-9 h-9" viewBox="0 0 40 40" fill="none">
                                <line x1="1" y1="20" x2="39" y2="20" stroke="rgba(255,255,255,0.10)" stroke-width="0.6"/>
                                <line x1="20" y1="1" x2="20" y2="39" stroke="rgba(255,255,255,0.10)" stroke-width="0.6"/>
                                <circle cx="20" cy="20" r="6"  fill="none" stroke="rgba(255,255,255,0.25)" stroke-width="0.9"/>
                                <circle cx="20" cy="20" r="12" fill="none" stroke="rgba(255,255,255,0.16)" stroke-width="0.9"/>
                                <circle cx="20" cy="20" r="18" fill="none" stroke="rgba(255,255,255,0.09)" stroke-width="0.9"/>
                                <g class="radar-sweep">
                                    <line x1="20" y1="20" x2="20" y2="2" stroke="rgba(255,255,255,0.09)" stroke-width="10" stroke-linecap="round"/>
                                    <line x1="20" y1="20" x2="20" y2="2" stroke="rgba(255,255,255,0.90)" stroke-width="1.5" stroke-linecap="round"/>
                                </g>
                                <circle cx="12" cy="10" r="2.0" fill="#93c5fd" class="blip-1"/>
                                <circle cx="24" cy="13" r="1.6" fill="#bfdbfe" class="blip-2"/>
                                <circle cx="20" cy="20" r="2.2" fill="white" opacity="0.95"/>
                                <circle cx="20" cy="20" r="3.5" fill="none" stroke="rgba(255,255,255,0.55)" stroke-width="0.9" class="pulse-ring"/>
                            </svg>

                        @elseif ($animasiLogo === 'denyut')
                            <svg class="relative w-9 h-9" viewBox="0 0 40 40" fill="none">
                                <circle cx="20" cy="20" r="17" fill="none" stroke="rgba(255,255,255,0.85)" stroke-width="1.8" class="denyut-r1"/>
                                <circle cx="20" cy="20" r="17" fill="none" stroke="rgba(255,255,255,0.65)" stroke-width="1.4" class="denyut-r2"/>
                                <circle cx="20" cy="20" r="17" fill="none" stroke="rgba(255,255,255,0.45)" stroke-width="1.0" class="denyut-r3"/>
                                <circle cx="20" cy="20" r="2.2" fill="white" opacity="0.95"/>
                                <circle cx="20" cy="20" r="3.5" fill="none" stroke="rgba(255,255,255,0.55)" stroke-width="0.9" class="pulse-ring"/>
                            </svg>

                        @elseif ($animasiLogo === 'jaringan')
                            <svg class="relative w-9 h-9" viewBox="0 0 40 40" fill="none">
                                <line x1="20" y1="20" x2="20" y2="5"  stroke="rgba(255,255,255,0.25)" stroke-width="0.9" class="net-l1"/>
                                <line x1="20" y1="20" x2="34" y2="11" stroke="rgba(255,255,255,0.25)" stroke-width="0.9" class="net-l2"/>
                                <line x1="20" y1="20" x2="32" y2="30" stroke="rgba(255,255,255,0.25)" stroke-width="0.9" class="net-l3"/>
                                <line x1="20" y1="20" x2="8"  y2="30" stroke="rgba(255,255,255,0.25)" stroke-width="0.9" class="net-l4"/>
                                <line x1="20" y1="20" x2="6"  y2="11" stroke="rgba(255,255,255,0.25)" stroke-width="0.9" class="net-l5"/>
                                <circle cx="20" cy="5"  r="2.2" fill="#93c5fd" class="net-n1"/>
                                <circle cx="34" cy="11" r="2.2" fill="#93c5fd" class="net-n2"/>
                                <circle cx="32" cy="30" r="2.2" fill="#93c5fd" class="net-n3"/>
                                <circle cx="8"  cy="30" r="2.2" fill="#93c5fd" class="net-n4"/>
                                <circle cx="6"  cy="11" r="2.2" fill="#93c5fd" class="net-n5"/>
                                <circle cx="20" cy="20" r="3"   fill="white"   opacity="0.9"/>
                            </svg>

                        @elseif ($animasiLogo === 'siaran')
                            <svg class="relative w-9 h-9" viewBox="0 0 40 40" fill="none">
                                <path d="M 14,21 A 6 6 0 0 1 26,21"  fill="none" stroke="white" stroke-width="1.8" stroke-linecap="round" class="siaran-w1"/>
                                <path d="M 9,21 A 11 11 0 0 1 31,21" fill="none" stroke="white" stroke-width="1.5" stroke-linecap="round" class="siaran-w2"/>
                                <path d="M 4,21 A 16 16 0 0 1 36,21" fill="none" stroke="white" stroke-width="1.2" stroke-linecap="round" class="siaran-w3"/>
                                <line x1="20" y1="26" x2="20" y2="21" stroke="rgba(255,255,255,0.6)" stroke-width="1.5" stroke-linecap="round"/>
                                <circle cx="20" cy="29" r="2.5" fill="white" opacity="0.9"/>
                            </svg>
                        @endif
                    </div>
                </div>

                <h1 class="text-2xl font-bold text-slate-800 tracking-wide">SI-PANTAS</h1>
                <p class="text-xs text-slate-400 mt-1 leading-relaxed">
                    Sistem Pemantauan Terintegrasi &amp; Notifikasi Supervisi
                </p>
            </div>

            {{-- Konten halaman (form) --}}
            <div class="flex-1" id="auth-slot">
                {{ $slot }}
            </div>

            {{-- Footer --}}
            <div class="text-center mt-6 space-y-1.5">
                <div>
                    <a href="{{ route('pantau.dashboard') }}"
                       class="inline-flex items-center gap-1.5 text-xs font-medium text-blue-600 hover:text-blue-800 transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        <span>Kembali ke Pantau Anggaran (SIPANTAS)</span>
                    </a>
                </div>
                <p class="text-xs text-slate-400">
                    &copy; {{ date('Y') }} SI-PANTAS &mdash; Kanwil DJPb Provinsi Aceh
                </p>
                <p class="text-[10px] text-slate-300 font-mono">{{ \App\Models\AppVersion::currentString() }}</p>
            </div>

        </div>
        {{-- ── END PANEL KIRI ───────────────────────────────────── --}}

        {{-- ── PANEL KANAN: Slideshow (desktop only) ───────────── --}}
        <div class="hidden lg:flex flex-1 relative overflow-hidden bg-blue-900">

            @if ($loginSlides->isEmpty())
                {{-- Branding default --}}
                <div class="flex flex-col items-center justify-center w-full h-full px-10 text-center"
                     style="background: linear-gradient(145deg, #1e3a8a 0%, #1d4ed8 40%, #1e40af 70%, #0f172a 100%);">

                    {{-- Decorative grid overlay --}}
                    <div class="absolute inset-0 opacity-10"
                         style="background-image: linear-gradient(rgba(255,255,255,0.15) 1px, transparent 1px),
                                                   linear-gradient(90deg, rgba(255,255,255,0.15) 1px, transparent 1px);
                                background-size: 36px 36px;"></div>

                    {{-- Decorative circles --}}
                    <div class="absolute top-10 right-10 w-32 h-32 rounded-full border border-white/10"></div>
                    <div class="absolute top-16 right-16 w-20 h-20 rounded-full border border-white/10"></div>
                    <div class="absolute bottom-16 left-10 w-24 h-24 rounded-full border border-white/10"></div>

                    <div class="relative z-10">
                        <div class="w-20 h-20 rounded-2xl bg-white/10 border border-white/20 flex items-center justify-center mx-auto mb-6 backdrop-blur-sm">
                            <svg class="w-11 h-11 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold text-white mb-2">SI-PANTAS</h2>
                        <p class="text-blue-200 text-sm mb-10 leading-relaxed max-w-xs mx-auto">
                            Sistem Pemantauan Terintegrasi &amp; Notifikasi Supervisi
                        </p>

                        <div class="flex flex-col gap-3 w-full max-w-xs mx-auto">
                            <div class="bg-white/8 border border-white/15 backdrop-blur-sm rounded-xl px-4 py-3 flex items-center gap-3 text-left">
                                <svg class="w-5 h-5 text-blue-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                                <p class="text-blue-100 text-sm">Monitoring Data Terintegrasi</p>
                            </div>
                            <div class="bg-white/8 border border-white/15 backdrop-blur-sm rounded-xl px-4 py-3 flex items-center gap-3 text-left">
                                <svg class="w-5 h-5 text-blue-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <p class="text-blue-100 text-sm">Pengelolaan Laporan Digital</p>
                            </div>
                            <div class="bg-white/8 border border-white/15 backdrop-blur-sm rounded-xl px-4 py-3 flex items-center gap-3 text-left">
                                <svg class="w-5 h-5 text-blue-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>
                                <p class="text-blue-100 text-sm">Notifikasi Supervisi Real-time</p>
                            </div>
                        </div>
                    </div>
                </div>

            @else
                {{-- Slideshow Alpine.js --}}
                <div
                    x-data="{
                        current: 0,
                        total: {{ $slideCount }},
                        timer: null,
                        init() {
                            if (this.total > 1) {
                                this.timer = setInterval(() => {
                                    this.current = (this.current + 1) % this.total;
                                }, 5000);
                            }
                        },
                        goTo(i) {
                            this.current = i;
                            clearInterval(this.timer);
                            if (this.total > 1) {
                                this.timer = setInterval(() => {
                                    this.current = (this.current + 1) % this.total;
                                }, 5000);
                            }
                        }
                    }"
                    class="relative w-full h-full"
                >
                    @foreach ($loginSlides as $i => $slide)
                        <div
                            x-show="current === {{ $i }}"
                            x-transition:enter="transition-opacity ease-in-out duration-1000"
                            x-transition:enter-start="opacity-0"
                            x-transition:enter-end="opacity-100"
                            x-transition:leave="transition-opacity ease-in-out duration-700"
                            x-transition:leave-start="opacity-100"
                            x-transition:leave-end="opacity-0"
                            :class="current === {{ $i }} ? 'z-10' : 'z-0'"
                            class="absolute inset-0"
                            style="display: none"
                        >
                            <img
                                src="{{ asset('images/slides/' . $slide->gambar) }}"
                                alt="{{ $slide->judul ?? '' }}"
                                class="w-full h-full object-cover"
                            >
                            @if ($slide->judul)
                                <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent px-8 py-6">
                                    <p class="text-white font-semibold text-sm">{{ $slide->judul }}</p>
                                </div>
                            @endif
                        </div>
                    @endforeach

                    @if ($slideCount > 1)
                        <div class="absolute bottom-5 inset-x-0 flex justify-center gap-2 z-20">
                            @foreach ($loginSlides as $i => $slide)
                                <button
                                    @click="goTo({{ $i }})"
                                    :class="current === {{ $i }} ? 'bg-white w-5' : 'bg-white/50 w-2'"
                                    class="h-2 rounded-full transition-all duration-300 cursor-pointer"
                                ></button>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif

        </div>
        {{-- ── END PANEL KANAN ──────────────────────────────────── --}}

    </div>

    {{-- Leaflet.js --}}
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

    @livewireScripts
</body>
</html>
