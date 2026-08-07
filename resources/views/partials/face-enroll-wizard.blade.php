{{--
  FACE ENROLLMENT WIZARD — 5 foto variasi kecil
  Props yang diperlukan saat include:
    enrollUserId   : int    — ID user
    enrollRoute    : string — 'attendances.face-enroll-multi' | 'attendances.face-self-enroll-multi'
--}}
@php
    $routeUrl = ($enrollRoute === 'attendances.face-self-enroll-multi')
        ? route('attendances.face-self-enroll-multi')
        : route('attendances.face-enroll-multi', ['user' => $enrollUserId]);
    $ewSteps = [
        1 => ['label' => 'Wajah Lurus',         'icon' => '😐', 'desc' => 'Tatap lurus ke kamera, ekspresi netral.'],
        2 => ['label' => 'Sedikit ke Kanan',     'icon' => '↗️',  'desc' => 'Putar kepala ringan ~15° ke kanan.'],
        3 => ['label' => 'Sedikit ke Kiri',      'icon' => '↖️',  'desc' => 'Putar kepala ringan ~15° ke kiri.'],
        4 => ['label' => 'Ekspresi Senyum',      'icon' => '😊', 'desc' => 'Tatap lurus, senyum ringan.'],
        5 => ['label' => 'Jarak Lebih Dekat',    'icon' => '🔍', 'desc' => 'Majukan wajah sedikit, isi oval lebih penuh.'],
    ];
@endphp
<style>
/* ═══════════════════════════════════════════════════════
   FACE ENROLLMENT WIZARD STYLES
═══════════════════════════════════════════════════════ */
.ew-backdrop {
    position: fixed; inset: 0;
    background: rgba(15, 23, 42, 0.75);
    backdrop-filter: blur(4px);
    display: none; align-items: center; justify-content: center;
    z-index: 9999; opacity: 0;
    transition: opacity 0.3s ease;
}
.ew-backdrop.open { display: flex; opacity: 1; }

.ew-modal {
    background: #ffffff; border-radius: 20px;
    width: 820px; max-width: 95vw;
    display: grid; grid-template-columns: 320px 1fr;
    overflow: hidden;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    transform: scale(0.95);
    transition: transform 0.3s ease;
}
.ew-backdrop.open .ew-modal { transform: scale(1); }

/* Left panel (camera) */
.ew-cam-panel {
    background: #0f172a;
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    gap: 15px; padding: 24px;
}
.ew-vwrap {
    position: relative; width: 250px; height: 250px;
    border-radius: 12px; overflow: hidden;
    border: 3px solid rgba(255, 255, 255, 0.1);
}
.ew-vwrap video {
    width: 100%; height: 100%;
    object-fit: cover; transform: scaleX(-1); display: block;
}
.ew-oval {
    position: absolute; top: 50%; left: 50%;
    transform: translate(-50%, -50%);
    width: 145px; height: 200px;
    border: 2px dashed #3b82f6;
    border-radius: 50%; pointer-events: none;
    box-shadow: 0 0 0 9999px rgba(15, 23, 42, 0.4);
}
.ew-scan-line {
    position: absolute; left: 0; right: 0; height: 2px;
    background: linear-gradient(90deg, transparent, #3b82f6, transparent);
    pointer-events: none; top: 0; opacity: 0;
    animation: ewScan 2.2s linear infinite;
}
.ew-vwrap.scanning .ew-scan-line { opacity: 0.8; }
@keyframes ewScan { 0% { top: 0%; } 100% { top: 100%; } }

.ew-shutter {
    width: 52px; height: 52px; border-radius: 50%;
    border: 3px solid #ffffff; background: rgba(255, 255, 255, 0.15);
    cursor: pointer; display: flex; align-items: center; justify-content: center;
    font-size: 1.3rem; color: #ffffff; transition: all 0.2s;
}
.ew-shutter:hover:not(:disabled) { background: rgba(255, 255, 255, 0.3); transform: scale(1.08); }
.ew-shutter:disabled { opacity: 0.3; cursor: not-allowed; transform: none; }
.ew-cam-status { font-size: 0.72rem; color: rgba(255, 255, 255, 0.6); text-align: center; min-height: 16px; }

/* Right panel */
.ew-panel {
    padding: 24px; display: flex; flex-direction: column; gap: 14px;
    background: #ffffff;
}
.ew-top { display: flex; justify-content: space-between; align-items: flex-start; }
.ew-title { font-size: 1rem; font-weight: 800; color: #0f172a; }
.ew-subtitle { font-size: 0.7rem; color: #64748b; margin-top: 2px; }
.ew-close { border: none; background: none; cursor: pointer; font-size: 1.1rem; color: #94a3b8; transition: color 0.2s; }
.ew-close:hover { color: #0f172a; }

.ew-steps-list { display: flex; flex-direction: column; gap: 6px; flex: 1; }
.ew-step { display: flex; align-items: center; gap: 10px; padding: 8px 12px; border-radius: 8px; border: 1.5px solid #e2e8f0; background: #f8fafc; transition: all 0.2s; }
.ew-step.ew-active { border-color: #2563eb; background: #dbeafe; }
.ew-step.ew-done { border-color: #16a34a; background: #dcfce7; }
.ew-step.ew-pending { opacity: 0.5; }
.ew-snum { width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.7rem; font-weight: 700; background: #e2e8f0; color: #64748b; flex-shrink: 0; }
.ew-step.ew-active .ew-snum { background: #2563eb; color: #ffffff; }
.ew-step.ew-done .ew-snum { background: #16a34a; color: #ffffff; }
.ew-sicon { font-size: 1rem; }
.ew-sinfo { flex: 1; text-align: left; }
.ew-slabel { font-size: 0.78rem; font-weight: 700; color: #0f172a; }
.ew-sdesc { font-size: 0.65rem; color: #64748b; }
.ew-scheck { font-size: 0.8rem; color: #16a34a; font-weight: 700; opacity: 0; }
.ew-step.ew-done .ew-scheck { opacity: 1; }

.ew-callout {
    background: linear-gradient(135deg, #2563eb, #4f46e5);
    border-radius: 10px; padding: 12px;
    color: #ffffff; display: flex; align-items: center; gap: 10px;
    text-align: left;
}
.ew-callout-icon { font-size: 1.8rem; }
.ew-callout-title { font-size: 0.82rem; font-weight: 700; }
.ew-callout-desc { font-size: 0.68rem; opacity: 0.85; margin-top: 2px; }

.ew-progwrap { background: #e2e8f0; border-radius: 99px; height: 5px; overflow: hidden; }
.ew-progbar { height: 100%; border-radius: 99px; background: #16a34a; transition: width 0.4s; }
.ew-progtext { font-size: 0.68rem; color: #64748b; font-weight: 600; }

.ew-done {
    background: #dcfce7; border: 1.5px solid #86efac;
    border-radius: 10px; padding: 12px;
    color: #15803d; font-size: 0.78rem; font-weight: 600;
    display: none; text-align: center; line-height: 1.5;
}
</style>

<div class="ew-backdrop" id="ew-backdrop-{{ $enrollUserId }}">
<div class="ew-modal">
    <div class="ew-cam-panel">
        <div class="ew-vwrap scanning" id="ew-vwrap-{{ $enrollUserId }}">
            <video id="ew-video-{{ $enrollUserId }}" autoplay playsinline muted></video>
            <div class="ew-oval"></div>
            <div class="ew-scan-line"></div>
        </div>
        <canvas id="ew-canvas-{{ $enrollUserId }}" style="display:none"></canvas>
        <button class="ew-shutter" id="ew-shutter-{{ $enrollUserId }}" onclick="ewCapture({{ $enrollUserId }})">📸</button>
        <div class="ew-cam-status" id="ew-cam-status-{{ $enrollUserId }}">Arahkan wajah ke dalam oval, lalu klik 📸</div>
    </div>
    <div class="ew-panel">
        <div class="ew-top">
            <div><div class="ew-title">📷 Pendaftaran Wajah — 5 Pose</div><div class="ew-subtitle">Ikuti panduan setiap langkah</div></div>
            <button class="ew-close" onclick="ewClose({{ $enrollUserId }})">✕</button>
        </div>
        <div class="ew-steps-list">
            @foreach($ewSteps as $n => $s)
            <div class="ew-step {{ $n===1?'ew-active':'ew-pending' }}" id="ew-step-{{ $enrollUserId }}-{{ $n }}">
                <div class="ew-snum">{{ $n }}</div>
                <div class="ew-sicon">{{ $s['icon'] }}</div>
                <div class="ew-sinfo"><div class="ew-slabel">{{ $s['label'] }}</div><div class="ew-sdesc">{{ $s['desc'] }}</div></div>
                <div class="ew-scheck">✓</div>
            </div>
            @endforeach
        </div>
        <div class="ew-callout" id="ew-callout-{{ $enrollUserId }}">
            <div class="ew-callout-icon" id="ewci-{{ $enrollUserId }}">😐</div>
            <div><div class="ew-callout-title" id="ewct-{{ $enrollUserId }}">Pose 1: Wajah Lurus</div><div class="ew-callout-desc" id="ewcd-{{ $enrollUserId }}">Tatap lurus ke kamera, ekspresi netral.</div></div>
        </div>
        <div>
            <div class="ew-progwrap"><div class="ew-progbar" id="ew-progbar-{{ $enrollUserId }}" style="width:0%"></div></div>
            <div style="display:flex;justify-content:space-between;margin-top:6px;">
                <span class="ew-progtext" id="ew-progtext-{{ $enrollUserId }}">0 / 5 foto diambil</span>
                <span style="font-size:.68rem;color:#94a3b8;">Foto tersimpan otomatis</span>
            </div>
        </div>
        <div class="ew-done" id="ew-done-{{ $enrollUserId }}">✅ Semua 5 foto berhasil disimpan!<br>Model wajah telah dilatih ulang otomatis.<br><small>Karyawan ini sekarang dapat melakukan absensi.</small></div>
    </div>
</div>
</div>
<script>
(function(){
    const UID=parseInt('{{ $enrollUserId }}');
    const URL='{{ $routeUrl }}';
    const CSRF=document.querySelector('meta[name="csrf-token"]').content;
    const STEPS={
        1:{icon:'😐',title:'Pose 1: Wajah Lurus',        desc:'Tatap lurus ke kamera, ekspresi netral.'},
        2:{icon:'↗️', title:'Pose 2: Sedikit ke Kanan',   desc:'Putar kepala ringan ~15° ke kanan.'},
        3:{icon:'↖️', title:'Pose 3: Sedikit ke Kiri',    desc:'Putar kepala ringan ~15° ke kiri.'},
        4:{icon:'😊',title:'Pose 4: Ekspresi Senyum',     desc:'Tatap lurus, senyum ringan.'},
        5:{icon:'🔍',title:'Pose 5: Jarak Lebih Dekat',   desc:'Majukan wajah sedikit, isi oval lebih penuh.'},
    };
    let stream=null,step=1,busy=false;
    window['ewOpen'+(UID)]=function(){step=1;busy=false;updateUI();document.getElementById('ew-backdrop-'+UID).classList.add('open');startCam();};
    window.ewClose=window.ewClose||{};
    window['ewClose'+(UID)]=function(){document.getElementById('ew-backdrop-'+UID).classList.remove('open');stopCam();};
    function ewClose(u){if(window['ewClose'+u])window['ewClose'+u]();};
    window.ewClose=ewClose;
    function ewOpen(u){if(window['ewOpen'+u])window['ewOpen'+u]();}
    window.ewOpen=ewOpen;
    async function startCam(){const v=document.getElementById('ew-video-'+UID);try{stream=await navigator.mediaDevices.getUserMedia({video:{width:1280,height:720,facingMode:'user'}});v.srcObject=stream;setStatus('Kamera aktif — arahkan wajah ke oval');}catch(e){setStatus('❌ Kamera tidak dapat dibuka');}}
    function stopCam(){if(stream){stream.getTracks().forEach(t=>t.stop());stream=null;}}
    window.ewCapture=window.ewCapture||function(uid){};
    window.ewCapture=async function(uid){
        if(uid!==UID||busy||step>5)return;
        busy=true;
        const v=document.getElementById('ew-video-'+UID);
        const c=document.getElementById('ew-canvas-'+UID);
        c.width=v.videoWidth||640;c.height=v.videoHeight||480;
        const ctx=c.getContext('2d');
        ctx.drawImage(v,0,0,c.width,c.height);
        const img=c.toDataURL('image/png');
        setStatus('⏳ Menyimpan foto '+step+'/5...');
        document.getElementById('ew-shutter-'+UID).disabled=true;
        try{
            const body={image:img,sample_index:step};
            const r=await fetch(URL,{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF,'Accept':'application/json'},body:JSON.stringify(body)});
            const d=await r.json();
            if(d.success){markDone(step);step++;updateUI();if(step>5){showDone();}else{setStatus('✅ Tersimpan! Sekarang pose '+step);document.getElementById('ew-shutter-'+UID).disabled=false;}}
            else{setStatus('❌ '+(d.message||'Error'));document.getElementById('ew-shutter-'+UID).disabled=false;}
        }catch(e){setStatus('❌ Koneksi gagal');document.getElementById('ew-shutter-'+UID).disabled=false;}
        busy=false;
    };
    function markDone(s){const el=document.getElementById('ew-step-'+UID+'-'+s);if(el)el.className='ew-step ew-done';}
    function updateUI(){
        const done=step-1;
        document.getElementById('ew-progbar-'+UID).style.width=(done/5*100)+'%';
        document.getElementById('ew-progtext-'+UID).textContent=done+' / 5 foto diambil';
        for(let i=1;i<=5;i++){const el=document.getElementById('ew-step-'+UID+'-'+i);if(el)el.className='ew-step '+(i<step?'ew-done':i===step?'ew-active':'ew-pending');}
        if(step<=5&&STEPS[step]){const s=STEPS[step];document.getElementById('ewci-'+UID).textContent=s.icon;document.getElementById('ewct-'+UID).textContent=s.title;document.getElementById('ewcd-'+UID).textContent=s.desc;}
    }
    function setStatus(m){document.getElementById('ew-cam-status-'+UID).textContent=m;}
    function showDone(){document.getElementById('ew-done-'+UID).style.display='block';document.getElementById('ew-callout-'+UID).style.display='none';document.getElementById('ew-shutter-'+UID).disabled=true;document.getElementById('ew-progtext-'+UID).textContent='5 / 5 foto diambil ✅';document.getElementById('ew-progbar-'+UID).style.width='100%';setStatus('✅ Pendaftaran selesai!');stopCam();}
})();
</script>
