<div>

    {{-- ── Header ──────────────────────────────────────────────────── --}}
    <div class="mb-6">
        <h1 class="text-xl font-bold text-slate-800">Latar Halaman Login</h1>
        <p class="mt-0.5 text-sm text-slate-500">Pilih animasi latar belakang halaman login.</p>
    </div>

    {{-- ════════════════════════════════════════════════════════════ --}}
    {{-- BASIC                                                         --}}
    {{-- ════════════════════════════════════════════════════════════ --}}
    <div class="mb-8">
        <div class="flex items-center gap-2 mb-3">
            <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-bold text-slate-500 uppercase tracking-widest">Basic</span>
            <span class="text-xs text-slate-400">Animasi partikel dan bentuk ringan</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

            @foreach (collect(\App\Livewire\Admin\KelolaLatarLogin::LATAR_LIST)->where('kategori', 'basic') as $latar)

            <div
                x-data="{
                    mode: @js($latarLoginMode),
                    isActive: @js($latarAktif === $latar['id']),
                    animId: null,
                    previewTimer: null,

                    setMode(m) {
                        if (this.mode === m) return;
                        this.mode = m;
                        $wire.setMode(m);
                        this.startCanvas();
                        window.dispatchEvent(new CustomEvent('latar-mode-change', { detail: { mode: m } }));
                    },

                    startCanvas() {
                        cancelAnimationFrame(this.animId);
                        clearInterval(this.previewTimer);
                        this.animId = null;
                        this.$nextTick(() => {
                            const canvas = this.$refs.previewCanvas;
                            if (!canvas) return;
                            // Pakai parent untuk dimensi yang akurat setelah Livewire re-render
                            const _par = canvas.parentElement;
                            const W = (_par ? _par.clientWidth  : canvas.offsetWidth)  || 300;
                            const H = (_par ? _par.clientHeight : canvas.offsetHeight) || 160;
                            if (!W || !H) { this.$nextTick(() => this.startCanvas()); return; }
                            canvas.width = W; canvas.height = H;
                            const ctx = canvas.getContext('2d');
                            const L  = (a,b,t) => a + (b-a)*t;
                            const LA = (a,b,t) => [Math.round(L(a[0],b[0],t)),Math.round(L(a[1],b[1],t)),Math.round(L(a[2],b[2],t))];
                            let t = this.mode === 'light' ? 1 : 0, targetT = t;
                            if (this.mode === 'auto') {
                                let toDark = false;
                                this.previewTimer = setInterval(() => { toDark = !toDark; targetT = toDark ? 0 : 1; }, 5000);
                            }
                            const SPEED = 0.011, self = this;

                            @if ($latar['id'] === 'jaringan-partikel')
                            const DC={bg:[6,9,26],dot:[147,197,253],line:[96,165,250],lineA:0.22,dotM:1.0};
                            const LC={bg:[240,244,255],dot:[29,78,216],line:[59,130,246],lineA:0.50,dotM:2.2};
                            const SCALE=Math.sqrt((W*H)/(1920*1080));
                            const COUNT=Math.max(8,Math.round(55*SCALE*2.5));
                            const DIST=Math.round(140*Math.sqrt(SCALE)*2.2);
                            const pts=Array.from({length:COUNT},()=>({x:Math.random()*W,y:Math.random()*H,vx:(Math.random()-0.5)*0.45,vy:(Math.random()-0.5)*0.45,r:Math.random()*0.4+0.4,a:Math.random()*0.45+0.2}));
                            const frame=function(){
                                const diff=targetT-t;t=Math.abs(diff)<SPEED?targetT:t+Math.sign(diff)*SPEED;
                                const bg=LA(DC.bg,LC.bg,t),dot=LA(DC.dot,LC.dot,t),line=LA(DC.line,LC.line,t);
                                const lineA=L(DC.lineA,LC.lineA,t),dotM=L(DC.dotM,LC.dotM,t);
                                ctx.fillStyle=`rgb(${bg[0]},${bg[1]},${bg[2]})`;ctx.fillRect(0,0,W,H);
                                for(let i=0;i<pts.length;i++)for(let j=i+1;j<pts.length;j++){const dx=pts[i].x-pts[j].x,dy=pts[i].y-pts[j].y,d=Math.sqrt(dx*dx+dy*dy);if(d<DIST){ctx.beginPath();ctx.strokeStyle=`rgba(${line[0]},${line[1]},${line[2]},${(1-d/DIST)*lineA})`;ctx.lineWidth=0.5;ctx.moveTo(pts[i].x,pts[i].y);ctx.lineTo(pts[j].x,pts[j].y);ctx.stroke();}}
                                pts.forEach(p=>{ctx.beginPath();ctx.arc(p.x,p.y,p.r,0,Math.PI*2);ctx.fillStyle=`rgba(${dot[0]},${dot[1]},${dot[2]},${Math.min(p.a*dotM,1)})`;ctx.fill();p.x+=p.vx;p.y+=p.vy;if(p.x<0||p.x>W)p.vx*=-1;if(p.y<0||p.y>H)p.vy*=-1;});
                                self.animId=requestAnimationFrame(frame);
                            };

                            @elseif ($latar['id'] === 'gelombang')
                            const DC={bg:[6,9,26],wave:[59,130,246],aScale:1.0};
                            const LC={bg:[240,244,255],wave:[29,78,216],aScale:1.8};
                            const waves=[{amp:0.07,freq:1.2,phase:0,speed:0.006,yOff:0.42,a:0.13},{amp:0.05,freq:2.3,phase:1.5,speed:0.009,yOff:0.55,a:0.10},{amp:0.09,freq:0.8,phase:2.8,speed:0.004,yOff:0.63,a:0.14},{amp:0.04,freq:3.8,phase:0.5,speed:0.014,yOff:0.48,a:0.07},{amp:0.11,freq:0.6,phase:1.1,speed:0.003,yOff:0.72,a:0.16}];
                            const frame=function(){
                                const diff=targetT-t;t=Math.abs(diff)<SPEED?targetT:t+Math.sign(diff)*SPEED;
                                const bg=LA(DC.bg,LC.bg,t),wave=LA(DC.wave,LC.wave,t),aScale=L(DC.aScale,LC.aScale,t);
                                ctx.fillStyle=`rgb(${bg[0]},${bg[1]},${bg[2]})`;ctx.fillRect(0,0,W,H);
                                waves.forEach(w=>{w.phase+=w.speed;ctx.beginPath();ctx.moveTo(0,H);for(let x=0;x<=W;x+=2)ctx.lineTo(x,H*w.yOff+Math.sin(x*w.freq*2*Math.PI/W+w.phase)*H*w.amp);ctx.lineTo(W,H);ctx.closePath();ctx.fillStyle=`rgba(${wave[0]},${wave[1]},${wave[2]},${w.a*aScale})`;ctx.fill();});
                                self.animId=requestAnimationFrame(frame);
                            };

                            @elseif ($latar['id'] === 'geometri')
                            const DC={bg:[6,9,26],shape:[59,130,246],aScale:1.0};
                            const LC={bg:[240,244,255],shape:[29,78,216],aScale:1.8};
                            const shapes=Array.from({length:10},()=>({x:Math.random()*W,y:Math.random()*H,vx:(Math.random()-0.5)*0.4,vy:(Math.random()-0.5)*0.4,size:Math.random()*14+6,angle:Math.random()*Math.PI*2,rotSpeed:(Math.random()-0.5)*0.006,sides:[3,3,4,5][Math.floor(Math.random()*4)],opacity:Math.random()*0.28+0.14}));
                            const polygon=(x,y,r,sides,angle)=>{ctx.beginPath();for(let i=0;i<sides;i++){const a=angle+i*(Math.PI*2/sides)-Math.PI/2;ctx.lineTo(x+r*Math.cos(a),y+r*Math.sin(a));}ctx.closePath();};
                            const frame=function(){
                                const diff=targetT-t;t=Math.abs(diff)<SPEED?targetT:t+Math.sign(diff)*SPEED;
                                const bg=LA(DC.bg,LC.bg,t),shape=LA(DC.shape,LC.shape,t),aScale=L(DC.aScale,LC.aScale,t);
                                ctx.fillStyle=`rgb(${bg[0]},${bg[1]},${bg[2]})`;ctx.fillRect(0,0,W,H);
                                shapes.forEach(s=>{s.angle+=s.rotSpeed;s.x+=s.vx;s.y+=s.vy;const pad=s.size;if(s.x<-pad)s.x=W+pad;else if(s.x>W+pad)s.x=-pad;if(s.y<-pad)s.y=H+pad;else if(s.y>H+pad)s.y=-pad;polygon(s.x,s.y,s.size,s.sides,s.angle);const sa=s.opacity*aScale;ctx.fillStyle=`rgba(${shape[0]},${shape[1]},${shape[2]},${sa*0.18})`;ctx.fill();ctx.strokeStyle=`rgba(${shape[0]},${shape[1]},${shape[2]},${sa})`;ctx.lineWidth=0.8;ctx.stroke();});
                                self.animId=requestAnimationFrame(frame);
                            };
                            @endif

                            frame();
                        });
                    }
                }"
                x-init="$nextTick(() => startCanvas())"
                x-on:latar-mode-change.window="if (mode !== $event.detail.mode) { mode = $event.detail.mode; startCanvas(); }"
                x-on:latar-aktif-change.window="isActive = ($event.detail.latarId === '{{ $latar['id'] }}')"
                class="rounded-2xl border-2 overflow-hidden transition"
                :class="isActive ? 'border-blue-500 shadow-md shadow-blue-100' : 'border-slate-200 hover:border-slate-300'"
            >
                <div class="relative h-40 overflow-hidden">
                    <canvas x-ref="previewCanvas" class="absolute inset-0 w-full h-full"></canvas>
                    <div x-show="isActive" style="display:none"
                         class="absolute top-2.5 left-2.5 flex items-center gap-1.5 rounded-full bg-blue-600 px-2.5 py-1 shadow-lg z-10">
                        <svg class="h-3 w-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        <span class="text-[10px] font-semibold text-white">Aktif</span>
                    </div>
                    <div class="absolute top-2.5 right-2.5 z-10">
                        <span x-text="mode==='light'?'Light':mode==='dark'?'Dark':'Auto'"
                              :class="mode==='light'?'bg-amber-100 text-amber-700':mode==='dark'?'bg-slate-800 text-slate-200':'bg-purple-100 text-purple-700'"
                              class="rounded-full px-2 py-0.5 text-[9px] font-bold tracking-wide uppercase"></span>
                    </div>
                </div>

                <div class="px-4 py-3 bg-white">
                    <p class="font-semibold text-sm" :class="isActive ? 'text-blue-700' : 'text-slate-800'">{{ $latar['nama'] }}</p>
                    <p class="mt-0.5 text-xs text-slate-400 leading-snug">{{ $latar['deskripsi'] }}</p>
                    <div class="mt-3 flex items-center justify-between">
                        <span x-show="isActive" style="display:none"
                              class="inline-flex items-center gap-1.5 rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-medium text-blue-700">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            Sedang Digunakan
                        </span>
                        <button x-show="!isActive" wire:click="aktifkan('{{ $latar['id'] }}')"
                            class="rounded-lg border border-blue-300 px-3 py-1.5 text-xs font-medium text-blue-700 hover:bg-blue-50 transition">Gunakan</button>
                        <div class="flex items-center gap-0.5 rounded-xl border border-slate-200 bg-slate-50 p-1">
                            <button @click="setMode('light')" :style="mode==='light'?'filter:drop-shadow(0 0 6px #fbbf24)':''" class="rounded-lg p-1.5 transition" title="Light">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" :stroke="mode==='light'?'#f59e0b':'#94a3b8'">
                                    <circle cx="12" cy="12" r="4" :fill="mode==='light'?'#fde68a':'none'"/>
                                    <line x1="12" y1="2" x2="12" y2="5"/><line x1="12" y1="19" x2="12" y2="22"/>
                                    <line x1="2" y1="12" x2="5" y2="12"/><line x1="19" y1="12" x2="22" y2="12"/>
                                    <line x1="4.93" y1="4.93" x2="7.05" y2="7.05"/><line x1="16.95" y1="16.95" x2="19.07" y2="19.07"/>
                                    <line x1="4.93" y1="19.07" x2="7.05" y2="16.95"/><line x1="16.95" y1="7.05" x2="19.07" y2="4.93"/>
                                </svg>
                            </button>
                            <button @click="setMode('auto')" class="rounded-lg p-1.5 transition" title="Auto">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <defs>
                                        <clipPath id="lcp-l-{{ $loop->index }}"><rect x="0" y="0" width="12" height="24"/></clipPath>
                                        <clipPath id="lcp-r-{{ $loop->index }}"><rect x="12" y="0" width="12" height="24"/></clipPath>
                                    </defs>
                                    <g :clip-path="'url(#lcp-l-{{ $loop->index }})'" stroke-width="2" :stroke="mode==='auto'?'#f59e0b':'#94a3b8'" :style="mode==='auto'?'filter:drop-shadow(0 0 3px #fbbf24)':''">
                                        <circle cx="12" cy="12" r="4" :fill="mode==='auto'?'#fde68a50':'none'"/>
                                        <line x1="12" y1="2" x2="12" y2="5"/><line x1="2" y1="12" x2="5" y2="12"/>
                                        <line x1="4.93" y1="4.93" x2="7.05" y2="7.05"/><line x1="4.93" y1="19.07" x2="7.05" y2="16.95"/>
                                    </g>
                                    <g :clip-path="'url(#lcp-r-{{ $loop->index }})'" stroke-width="2" :stroke="mode==='auto'?'#93c5fd':'#94a3b8'" :style="mode==='auto'?'filter:drop-shadow(0 0 3px #93c5fd)':''">
                                        <path d="M20 14.5A8 8 0 0 1 12 21" :fill="mode==='auto'?'#bfdbfe30':'none'"/>
                                        <line x1="12" y1="19" x2="12" y2="22"/><line x1="19" y1="12" x2="22" y2="12"/>
                                        <line x1="16.95" y1="16.95" x2="19.07" y2="19.07"/><line x1="16.95" y1="7.05" x2="19.07" y2="4.93"/>
                                    </g>
                                    <line x1="12" y1="3" x2="12" y2="21" :stroke="mode==='auto'?'#d1d5db':'#e2e8f0'" stroke-width="0.6"/>
                                </svg>
                            </button>
                            <button @click="setMode('dark')" :style="mode==='dark'?'filter:drop-shadow(0 0 6px #93c5fd)':''" class="rounded-lg p-1.5 transition" title="Dark">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" :stroke="mode==='dark'?'#93c5fd':'#94a3b8'">
                                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" :fill="mode==='dark'?'#bfdbfe40':'none'"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            @endforeach

            <div class="rounded-2xl border-2 border-dashed border-slate-200 overflow-hidden">
                <div class="h-40 bg-slate-50 flex items-center justify-center">
                    <svg class="h-8 w-8 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v16m8-8H4"/></svg>
                </div>
                <div class="px-4 py-3 bg-white"><p class="text-sm font-medium text-slate-300">Latar baru segera hadir</p></div>
            </div>

        </div>
    </div>

    {{-- ════════════════════════════════════════════════════════════ --}}
    {{-- EPIC                                                          --}}
    {{-- ════════════════════════════════════════════════════════════ --}}
    <div>
        <div class="flex items-center gap-2 mb-3">
            <span class="rounded-full bg-gradient-to-r from-violet-500 to-indigo-500 px-2.5 py-0.5 text-xs font-bold text-white uppercase tracking-widest shadow-sm">Epic</span>
            <span class="text-xs text-slate-400">Animasi lingkungan dinamis dengan data nyata</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

            {{-- ── Cuaca Card ────────────────────────────────────────── --}}
            @php
                $cuacaLatar  = collect(\App\Livewire\Admin\KelolaLatarLogin::LATAR_LIST)->firstWhere('id','cuaca');
                $initSlider  = $latarJamMode === 'auto' ? 12 : (int)$latarJamMode;
            @endphp
            <div
                x-data="{
                    cuacaMode:  @js($latarCuacaMode),
                    jamMode:    @js($latarJamMode),
                    tampilJam:  @js($latarTampilJam === '1'),
                    sliderHour: @js($initSlider),
                    dispH:      @js((float)$initSlider),
                    weatherT:   @js($latarCuacaMode === 'hujan' ? 1 : 0),
                    targetWx:   @js($latarCuacaMode === 'hujan' ? 1 : 0),
                    isActive:   @js($latarAktif === 'cuaca'),
                    animId:     null,

                    get isAutoJam() { return this.jamMode === 'auto'; },

                    setCuacaMode(m) {
                        this.cuacaMode = m;
                        $wire.setCuacaMode(m);
                        if (m === 'cerah') this.targetWx = 0;
                        else if (m === 'hujan') this.targetWx = 1;
                        else this.fetchWeather();
                    },

                    fetchWeather() {
                        const self = this;
                        if (!navigator.geolocation) return;
                        navigator.geolocation.getCurrentPosition(async pos => {
                            try {
                                const r = await fetch('https://api.open-meteo.com/v1/forecast?latitude='
                                    + pos.coords.latitude + '&longitude=' + pos.coords.longitude + '&current=weathercode');
                                const d = await r.json();
                                self.targetWx = d.current.weathercode >= 51 ? 1 : 0;
                            } catch(e) {}
                        }, () => {});
                    },

                    setJamAuto()  { this.jamMode = 'auto'; $wire.setJamMode('auto'); },
                    setJamFixed() { this.jamMode = String(this.sliderHour); $wire.setJamMode(String(this.sliderHour)); },
                    toggleTampilJam() { this.tampilJam = !this.tampilJam; $wire.toggleTampilJam(); },

                    startCanvas() {
                        cancelAnimationFrame(this.animId);
                        this.animId = null;
                        this.$nextTick(() => {
                            const canvas = this.$refs.previewCanvas;
                            if (!canvas) return;
                            const _par = canvas.parentElement;
                            const W = (_par ? _par.clientWidth  : canvas.offsetWidth)  || 300;
                            const H = (_par ? _par.clientHeight : canvas.offsetHeight) || 208;
                            if (!W || !H) { this.$nextTick(() => this.startCanvas()); return; }
                            canvas.width = W; canvas.height = H;
                            const ctx = canvas.getContext('2d');
                            const HORIZON = H * 0.82; // kota di bawah
                            const WIND = 0.18;

                            const SKY = [
                                {h:0,t:[8,8,32],b:[15,15,60]},{h:5,t:[50,25,85],b:[120,55,85]},
                                {h:6,t:[120,75,155],b:[255,150,75]},{h:7,t:[200,140,60],b:[255,210,100]},
                                {h:9,t:[65,140,220],b:[195,220,255]},{h:12,t:[30,110,215],b:[140,195,255]},
                                {h:16,t:[45,120,215],b:[155,205,255]},{h:18,t:[205,115,55],b:[255,175,75]},
                                {h:19,t:[165,70,50],b:[205,95,70]},{h:20,t:[55,25,95],b:[115,40,95]},
                                {h:21,t:[20,12,60],b:[40,22,80]},{h:24,t:[8,8,32],b:[15,15,60]},
                            ];
                            function getSky(h){let p=SKY[0],n=SKY[SKY.length-1];for(let i=0;i<SKY.length-1;i++){if(h>=SKY[i].h&&h<SKY[i+1].h){p=SKY[i];n=SKY[i+1];break;}}const t=(h-p.h)/(n.h-p.h),li=(a,b)=>Math.round(a+(b-a)*t);return{top:p.t.map((v,i)=>li(v,n.t[i])),bot:p.b.map((v,i)=>li(v,n.b[i]))};}
                            function nf(h){if(h>=8&&h<=17)return 0;if(h<5||h>=21)return 1;if(h<8)return 1-(h-5)/3;return(h-17)/4;}

                            const STARS=Array.from({length:50},()=>({x:Math.random(),y:Math.random()*0.70,r:Math.random()*0.8+0.2,tw:Math.random()*Math.PI*2,ts:Math.random()*0.012+0.004}));

                            // Kota: bangunan ramping & rapat di bagian bawah
                            const buildings=[];
                            {let bx=-W*0.01;while(bx<W*1.02){
                                const bw=W*(0.007+Math.random()*0.013);
                                const rng=Math.random();
                                const bh=rng<0.45?H*(0.018+Math.random()*0.022):rng<0.82?H*(0.040+Math.random()*0.055):H*(0.085+Math.random()*0.065);
                                buildings.push({x:bx,y:HORIZON-bh,w:bw,h:bh,colorType:Math.floor(Math.random()*4),wins:[]});
                                bx+=bw*(0.50+Math.random()*0.48);}
                            buildings.forEach(b=>{const cols=Math.max(1,Math.round(b.w/(W*0.004)));const rows=Math.max(1,Math.round(b.h/(H*0.045)));for(let c=0;c<cols;c++)for(let r=0;r<rows;r++){if(Math.random()>0.45)b.wins.push({x:b.x+(c+0.20)*(b.w/cols),y:b.y+(r+0.20)*(b.h/rows),ww:b.w/cols*0.52,wh:b.h/rows*0.36,lit:Math.random()>0.38});}});}

                            const clouds=Array.from({length:7},()=>({x:Math.random()*W*1.1-W*0.05,fy:0.06+Math.random()*0.26,fw:0.07+Math.random()*0.10,fh:0.30+Math.random()*0.24,speed:0.07+Math.random()*0.11,baseOp:0.50+Math.random()*0.36}));
                            const drops=Array.from({length:70},()=>({x:Math.random()*W,y:Math.random()*H,sp:Math.random()*4+3,ln:Math.random()*10+6}));
                            let lAlpha=0,lNext=350;

                            function drawClouds(h,rain){
                                const dayF=Math.max(0,1-nf(h)),opScale=dayF*(1-rain*0.45);
                                if(opScale<0.04)return;
                                const cr=rain>0.35?148:255,cg=rain>0.35?158:255,cb=rain>0.35?175:255;
                                clouds.forEach(c=>{c.x+=c.speed;const cw=c.fw*W;if(c.x>W+cw)c.x=-cw;
                                    const cy=c.fy*HORIZON;if(cy>HORIZON-H*0.05)return;
                                    const ch=cw*c.fh,op=c.baseOp*opScale;if(op<0.04)return;
                                    // Awan fluffy berlapis
                                    ctx.fillStyle=`rgba(${cr},${cg},${cb},${op})`;
                                    ctx.beginPath();ctx.ellipse(c.x,cy+ch*0.22,cw*0.50,ch*0.30,0,0,Math.PI*2);ctx.fill();
                                    ctx.beginPath();ctx.ellipse(c.x,cy,cw*0.38,ch*0.50,0,0,Math.PI*2);ctx.fill();
                                    ctx.beginPath();ctx.ellipse(c.x-cw*0.28,cy+ch*0.10,cw*0.26,ch*0.38,0,0,Math.PI*2);ctx.fill();
                                    ctx.beginPath();ctx.ellipse(c.x+cw*0.28,cy+ch*0.10,cw*0.28,ch*0.38,0,0,Math.PI*2);ctx.fill();
                                    ctx.beginPath();ctx.ellipse(c.x-cw*0.14,cy-ch*0.12,cw*0.20,ch*0.28,0,0,Math.PI*2);ctx.fill();
                                    ctx.beginPath();ctx.ellipse(c.x+cw*0.15,cy-ch*0.15,cw*0.22,ch*0.30,0,0,Math.PI*2);ctx.fill();
                                    ctx.fillStyle=`rgba(${Math.round(cr*0.78)},${Math.round(cg*0.78)},${Math.round(cb*0.80)},${op*0.50})`;
                                    ctx.beginPath();ctx.ellipse(c.x,cy+ch*0.30,cw*0.46,ch*0.18,0,0,Math.PI*2);ctx.fill();
                                });
                            }

                            function drawCity(nightF,rain){
                                const dayF=1-nightF,darkBase=Math.round(8+dayF*30);
                                buildings.forEach(b=>{
                                    const bright=Math.round(darkBase+dayF*84);
                                    let r,g,bv;
                                    switch(b.colorType){
                                        case 0:r=bright-14;g=bright+6; bv=bright+40;break;
                                        case 1:r=bright+15;g=bright+11;bv=bright+5; break;
                                        case 2:r=bright-5; g=bright+2; bv=bright+22;break;
                                        default:r=bright+25;g=bright+17;bv=bright-2;break;
                                    }
                                    ctx.fillStyle=`rgb(${Math.max(0,Math.min(255,r))},${Math.max(0,Math.min(255,g))},${Math.max(0,Math.min(255,bv))})`;
                                    ctx.fillRect(b.x,b.y,b.w,H-b.y);
                                });
                                if(nightF>0.18){buildings.forEach(b=>b.wins.forEach(w=>{if(!w.lit)return;const wa=Math.min(1,(nightF-0.18)/0.82*0.88*(1-rain*0.5));if(wa<0.02)return;ctx.fillStyle=`rgba(255,238,160,${wa})`;ctx.fillRect(w.x,w.y,w.ww,w.wh);}));}
                                if(dayF>0.18){const glassA=dayF*0.44*(1-rain*0.65);if(glassA>0.02)buildings.forEach(b=>b.wins.forEach(w=>{if(!w.lit)return;const rc=Math.round(115+dayF*75);ctx.fillStyle=`rgba(${rc},${rc+28},${rc+72},${glassA})`;ctx.fillRect(w.x,w.y,w.ww,w.wh);}));}
                                if(nightF>0.25){const glow=ctx.createLinearGradient(0,HORIZON-H*0.05,0,HORIZON+H*0.02);glow.addColorStop(0,`rgba(255,200,100,${nightF*0.14*(1-rain*0.5)})`);glow.addColorStop(1,'rgba(255,150,50,0)');ctx.fillStyle=glow;ctx.fillRect(0,HORIZON-H*0.05,W,H*0.07);}
                                const gB=Math.round(darkBase);ctx.fillStyle=`rgb(${gB},${gB+3},${gB+15})`;ctx.fillRect(0,HORIZON,W,H-HORIZON);
                            }

                            function drawMoon(h,nightF,rain){
                                if(nightF<0.1||rain>0.85)return;
                                let prog;if(h>=18)prog=(h-18)/12;else if(h<6)prog=(h+6)/12;else return;
                                // Bulan terbit dari KIRI (timur) → kanan (barat)
                                const mx=W*(0.08+prog*0.84);
                                const my=HORIZON-H*0.04-Math.sin(prog*Math.PI)*H*0.72;
                                if(my<H*0.02||my>HORIZON-H*0.04)return;
                                const mR=Math.min(W,H)*0.050,alpha=Math.min(1,nightF)*(1-rain*0.7);
                                const mg=ctx.createRadialGradient(mx,my,mR*0.4,mx,my,mR*3);
                                mg.addColorStop(0,`rgba(240,240,200,${alpha*0.20})`);mg.addColorStop(1,'rgba(240,240,200,0)');
                                ctx.beginPath();ctx.arc(mx,my,mR*3,0,Math.PI*2);ctx.fillStyle=mg;ctx.fill();
                                ctx.save();ctx.beginPath();ctx.arc(mx,my,mR,0,Math.PI*2);ctx.clip();
                                ctx.fillStyle=`rgba(255,252,225,${alpha*0.95})`;ctx.fill();
                                const sky=getSky(h),mid=sky.top.map((v,i)=>Math.round((v+sky.bot[i])/2));
                                ctx.beginPath();ctx.arc(mx+mR*0.52,my-mR*0.05,mR*0.88,0,Math.PI*2);
                                ctx.fillStyle=`rgb(${mid[0]},${mid[1]},${mid[2]})`;ctx.fill();ctx.restore();
                            }

                            function drawClock(h,m){
                                const txt=String(h).padStart(2,'0')+':'+String(m).padStart(2,'0');
                                ctx.save();
                                ctx.textAlign='right';ctx.textBaseline='top';
                                const fs=Math.max(12,Math.round(H*0.090));
                                ctx.font=`bold ${fs}px monospace`;
                                ctx.letterSpacing='0.10em';
                                // Shadow glow kuat agar terbaca di latar apapun
                                ctx.shadowColor='rgba(0,0,0,0.98)';
                                ctx.shadowBlur=10;
                                ctx.fillStyle='white';
                                ctx.fillText(txt,W-8,6);
                                // Render ulang tanpa shadow untuk teks bersih di atas
                                ctx.shadowBlur=0;
                                ctx.fillStyle='rgba(255,255,255,0.96)';
                                ctx.fillText(txt,W-8,6);
                                ctx.restore();
                            }

                            if (this.cuacaMode === 'auto') this.fetchWeather();

                            const self = this;
                            const frame = function() {
                                const now = new Date();

                                // Jam: langsung dari slider (manual) atau lerp pelan (auto)
                                if (self.jamMode === 'auto') {
                                    const th = now.getHours() + now.getMinutes()/60;
                                    let diff = th - self.dispH;
                                    if (diff > 12) diff -= 24; else if (diff < -12) diff += 24;
                                    self.dispH = (((self.dispH + diff * 0.02) % 24) + 24) % 24;
                                } else {
                                    self.dispH = self.sliderHour;
                                }

                                self.weatherT += (self.targetWx - self.weatherT) * 0.008;
                                const rain = self.weatherT;
                                const h = self.dispH;
                                const nightF = nf(h);
                                const sky = getSky(h);
                                const gr = [45,52,68];
                                function mixC(c){return c.map((v,i)=>Math.round(v*(1-rain*0.60)+gr[i]*rain*0.60));}
                                const top=mixC(sky.top),bot=mixC(sky.bot);

                                const grd=ctx.createLinearGradient(0,0,0,H);
                                grd.addColorStop(0,`rgb(${top[0]},${top[1]},${top[2]})`);
                                grd.addColorStop(1,`rgb(${bot[0]},${bot[1]},${bot[2]})`);
                                ctx.fillStyle=grd;ctx.fillRect(0,0,W,H);

                                // Bintang
                                if(nightF>0.05&&rain<0.5){STARS.forEach(s=>{s.tw+=s.ts;const a=nightF*(1-rain*2)*(0.45+0.3*Math.sin(s.tw));if(a>0){ctx.beginPath();ctx.arc(s.x*W,s.y*HORIZON*0.90,s.r,0,Math.PI*2);ctx.fillStyle=`rgba(255,255,255,${a})`;ctx.fill();}});}

                                // Bulan (kiri→kanan)
                                drawMoon(h,nightF,rain);

                                // Matahari
                                if(rain<0.3&&h>=5.5&&h<=18.5){
                                    const st=(h-5.5)/13,sx=W*(0.07+st*0.86);
                                    const sy=HORIZON-H*0.04-Math.sin(st*Math.PI)*H*0.72;
                                    if(sy>H*0.03&&sy<HORIZON-H*0.03){
                                        const sunR=Math.min(W,H)*0.16,sa=1-rain*2;
                                        const sg=ctx.createRadialGradient(sx,sy,0,sx,sy,sunR);
                                        sg.addColorStop(0,`rgba(255,248,180,${0.82*sa})`);sg.addColorStop(0.15,`rgba(255,230,100,${0.40*sa})`);
                                        sg.addColorStop(0.40,`rgba(255,200,60,${0.18*sa})`);sg.addColorStop(1,'rgba(255,160,40,0)');
                                        ctx.beginPath();ctx.arc(sx,sy,sunR,0,Math.PI*2);ctx.fillStyle=sg;ctx.fill();
                                        ctx.beginPath();ctx.arc(sx,sy,sunR*0.12,0,Math.PI*2);ctx.fillStyle=`rgba(255,255,230,${0.95*sa})`;ctx.fill();
                                    }
                                }

                                // Awan
                                drawClouds(h,rain);

                                // Kota
                                drawCity(nightF,rain);

                                // Hujan
                                if(rain>0.05){
                                    ctx.globalAlpha=Math.min(1,rain);ctx.strokeStyle='rgba(190,215,250,0.60)';ctx.lineWidth=0.6;ctx.beginPath();
                                    drops.forEach(r=>{r.y+=r.sp;r.x+=WIND*r.sp;if(r.y>H+r.ln){r.y=-r.ln;r.x=Math.random()*W;}ctx.moveTo(r.x,r.y);ctx.lineTo(r.x-WIND*r.ln,r.y-r.ln);});
                                    ctx.stroke();ctx.globalAlpha=1;
                                    lNext--;if(lNext<=0){lAlpha=0.50;lNext=Math.floor(Math.random()*500+300);}
                                    if(lAlpha>0){ctx.fillStyle=`rgba(220,235,255,${lAlpha*rain})`;ctx.fillRect(0,0,W,H);lAlpha=Math.max(0,lAlpha-0.05);}
                                }

                                if(self.tampilJam) drawClock(now.getHours(),now.getMinutes());

                                self.animId = requestAnimationFrame(frame);
                            };
                            frame();
                        });
                    }
                }"
                x-init="$nextTick(() => startCanvas())"
                x-on:latar-aktif-change.window="isActive = ($event.detail.latarId === 'cuaca')"
                class="rounded-2xl border-2 overflow-hidden transition"
                :class="isActive ? 'border-violet-500 shadow-md shadow-violet-100' : 'border-slate-200 hover:border-slate-300'"
            >
                <div class="relative h-52 overflow-hidden">
                    <canvas x-ref="previewCanvas" class="absolute inset-0 w-full h-full"></canvas>
                    <div x-show="isActive" style="display:none"
                         class="absolute top-2.5 left-2.5 flex items-center gap-1.5 rounded-full bg-violet-600 px-2.5 py-1 shadow-lg z-10">
                        <svg class="h-3 w-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        <span class="text-[10px] font-semibold text-white">Aktif</span>
                    </div>
                </div>

                <div class="px-4 pt-3 pb-4 bg-white space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="font-semibold text-sm" :class="isActive ? 'text-violet-700' : 'text-slate-800'">
                                {{ $cuacaLatar['nama'] }}
                                <span class="ml-1 rounded-full bg-gradient-to-r from-violet-500 to-indigo-500 px-1.5 py-0.5 text-[9px] font-bold text-white">EPIC</span>
                            </p>
                            <p class="mt-0.5 text-xs text-slate-400 leading-snug">{{ $cuacaLatar['deskripsi'] }}</p>
                        </div>
                        <span x-show="isActive" style="display:none"
                              class="shrink-0 inline-flex items-center gap-1 rounded-lg bg-violet-50 px-2.5 py-1.5 text-xs font-medium text-violet-700">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            Digunakan
                        </span>
                        <button x-show="!isActive" wire:click="aktifkan('cuaca')"
                            class="shrink-0 rounded-lg border border-violet-300 px-3 py-1.5 text-xs font-medium text-violet-700 hover:bg-violet-50 transition">Gunakan</button>
                    </div>

                    {{-- Kondisi Cuaca --}}
                    <div>
                        <p class="mb-1.5 text-xs font-semibold text-slate-500">Kondisi Cuaca</p>
                        <div class="inline-flex rounded-xl border border-slate-200 bg-slate-50 p-1 gap-0.5">
                            <button @click="setCuacaMode('cerah')"
                                :class="cuacaMode==='cerah'?'bg-white shadow-sm text-amber-600':'text-slate-400 hover:text-slate-600'"
                                class="flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-medium transition">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                    <circle cx="12" cy="12" r="4"/><line x1="12" y1="2" x2="12" y2="5"/><line x1="12" y1="19" x2="12" y2="22"/>
                                    <line x1="2" y1="12" x2="5" y2="12"/><line x1="19" y1="12" x2="22" y2="12"/>
                                    <line x1="4.93" y1="4.93" x2="7.05" y2="7.05"/><line x1="16.95" y1="16.95" x2="19.07" y2="19.07"/>
                                </svg>Cerah
                            </button>
                            <button @click="setCuacaMode('auto')"
                                :class="cuacaMode==='auto'?'bg-white shadow-sm text-emerald-600':'text-slate-400 hover:text-slate-600'"
                                class="flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-medium transition">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                    <circle cx="12" cy="12" r="3"/><path d="M12 2v3m0 14v3M2 12h3m14 0h3"/>
                                </svg>Otomatis
                            </button>
                            <button @click="setCuacaMode('hujan')"
                                :class="cuacaMode==='hujan'?'bg-white shadow-sm text-blue-600':'text-slate-400 hover:text-slate-600'"
                                class="flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-medium transition">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                    <path d="M20 17.58A5 5 0 0 0 18 8h-1.26A8 8 0 1 0 4 16.25"/>
                                    <line x1="8" y1="19" x2="8" y2="21"/><line x1="16" y1="19" x2="16" y2="21"/><line x1="12" y1="21" x2="12" y2="23"/>
                                </svg>Hujan
                            </button>
                        </div>
                        <p x-show="cuacaMode==='auto'" class="mt-1 text-[10px] text-emerald-600 italic">Menyesuaikan cuaca dari lokasi perangkat</p>
                    </div>

                    {{-- Tampilan Waktu --}}
                    <div>
                        <p class="mb-1.5 text-xs font-semibold text-slate-500">Tampilan Waktu</p>
                        <div class="flex flex-wrap items-center gap-2">
                            <div class="inline-flex rounded-xl border border-slate-200 bg-slate-50 p-1">
                                <button @click="setJamAuto()"
                                    :class="isAutoJam?'bg-white shadow-sm text-blue-700':'text-slate-400 hover:text-slate-600'"
                                    class="rounded-lg px-3 py-1.5 text-xs font-medium transition">Otomatis</button>
                                <button @click="setJamFixed()"
                                    :class="!isAutoJam?'bg-white shadow-sm text-blue-700':'text-slate-400 hover:text-slate-600'"
                                    class="rounded-lg px-3 py-1.5 text-xs font-medium transition">Pilih Jam</button>
                            </div>
                            <div x-show="!isAutoJam" class="flex items-center gap-2 flex-1 min-w-0">
                                <input type="range" min="0" max="23" step="1"
                                    x-model.number="sliderHour"
                                    @change="setJamFixed()"
                                    class="flex-1 accent-violet-600 min-w-0">
                                <span class="shrink-0 text-xs font-mono font-semibold text-slate-600 w-14 text-right"
                                      x-text="'Pkl '+String(sliderHour).padStart(2,'0')+':00'"></span>
                            </div>
                            <p x-show="isAutoJam" class="text-[10px] text-blue-600 italic">Langit mengikuti waktu nyata laptop</p>
                        </div>
                    </div>

                    {{-- Tampilkan Jam --}}
                    <div class="flex items-center justify-between pt-1 border-t border-slate-100">
                        <div>
                            <p class="text-xs font-semibold text-slate-700">Tampilkan Jam Digital</p>
                            <p class="text-[10px] text-slate-400">Jam &amp; menit berjalan di halaman login</p>
                        </div>
                        <button @click="toggleTampilJam()"
                            :class="tampilJam?'bg-blue-600':'bg-slate-200'"
                            class="relative inline-flex h-5 w-9 items-center rounded-full transition shrink-0">
                            <span :class="tampilJam?'translate-x-4':'translate-x-1'"
                                  class="inline-block h-3.5 w-3.5 transform rounded-full bg-white shadow transition"></span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Placeholder epic --}}
            <div class="rounded-2xl border-2 border-dashed border-slate-200 overflow-hidden">
                <div class="h-52 bg-slate-50 flex flex-col items-center justify-center gap-2">
                    <svg class="h-8 w-8 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v16m8-8H4"/></svg>
                    <p class="text-xs text-slate-200 font-medium">Epic baru segera hadir</p>
                </div>
                <div class="px-4 py-3 bg-white">
                    <p class="text-sm font-medium text-slate-300">Lebih banyak efek lingkungan</p>
                    <p class="mt-0.5 text-xs text-slate-200 leading-snug">Musim, kabut, salju, dan lainnya</p>
                </div>
            </div>

        </div>
    </div>

</div>
